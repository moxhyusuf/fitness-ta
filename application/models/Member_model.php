<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member_model extends CI_Model {

    private $tbl_member  = 'data_member';
    private $tbl_absensi = 'absensi_member';

    // ─── Ambil semua member yang BELUM diarsipkan ──────────────────────────
    public function get_all() {
        return $this->db->where('deleted_at IS NULL', null, false)
                        ->order_by('id_member', 'ASC')
                        ->get($this->tbl_member)->result();
    }

    // ─── Ambil semua member yang SUDAH diarsipkan ──────────────────────────
    public function get_arsip() {
        return $this->db->where('deleted_at IS NOT NULL', null, false)
                        ->order_by('deleted_at', 'DESC')
                        ->get($this->tbl_member)->result();
    }

    public function get_all_aktif() {
        return $this->db->where('status', 'aktif')
                        ->where('deleted_at IS NULL', null, false)
                        ->order_by('nm_member', 'ASC')
                        ->get($this->tbl_member)->result();
    }

    public function cari_aktif($kata) {
        return $this->db->where('status', 'aktif')
                        ->where('deleted_at IS NULL', null, false)
                        ->group_start()
                        ->like('nm_member', $kata)
                        ->or_like('kd_member', $kata)
                        ->group_end()
                        ->order_by('nm_member', 'ASC')
                        ->limit(10)
                        ->get($this->tbl_member)->result();
    }

    public function cari_semua($kata) {
        return $this->db->where('deleted_at IS NULL', null, false)
                        ->group_start()
                        ->like('nm_member', $kata)
                        ->or_like('kd_member', $kata)
                        ->group_end()
                        ->order_by('status', 'ASC')
                        ->order_by('nm_member', 'ASC')
                        ->limit(10)
                        ->get($this->tbl_member)->result();
    }

    // ─── Cari SEMUA member termasuk yang diarsipkan (untuk fitur perpanjang) ─
    public function cari_semua_termasuk_arsip($kata) {
        return $this->db->group_start()
                        ->like('nm_member', $kata)
                        ->or_like('kd_member', $kata)
                        ->group_end()
                        ->order_by('deleted_at IS NULL', 'DESC', false) // aktif/nonaktif dulu, arsip belakang
                        ->order_by('status', 'ASC')
                        ->order_by('nm_member', 'ASC')
                        ->limit(15)
                        ->get($this->tbl_member)->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->tbl_member, ['id_member' => $id])->row();
    }

    public function get_by_kode($kd_member) {
        return $this->db->get_where($this->tbl_member, ['kd_member' => $kd_member])->row();
    }

    public function generate_kode() {
        // Termasuk yang diarsipkan supaya kode tidak bentrok
        $last  = $this->db->order_by('id_member', 'DESC')->limit(1)->get($this->tbl_member)->row();
        $nomor = $last ? intval(substr($last->kd_member, 2)) + 1 : 1;
        return 'M-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
    }

    public function insert($data) {
        return $this->db->insert($this->tbl_member, $data);
    }

    public function update($id, $data) {
        return $this->db->update($this->tbl_member, $data, ['id_member' => $id]);
    }

    // ─── Soft delete: isi deleted_at, bukan hapus fisik ───────────────────
    public function arsipkan($id) {
        return $this->db->update($this->tbl_member,
            ['deleted_at' => date('Y-m-d H:i:s'), 'status' => 'nonaktif'],
            ['id_member' => $id]
        );
    }

    // ─── Pulihkan dari arsip ───────────────────────────────────────────────
    public function pulihkan($id) {
        return $this->db->update($this->tbl_member,
            ['deleted_at' => null],
            ['id_member' => $id]
        );
    }

    public function update_status_otomatis() {
        $this->db->where('jatuh_tempo <', date('Y-m-d'))
                 ->where('status', 'aktif')
                 ->where('deleted_at IS NULL', null, false)
                 ->update($this->tbl_member, ['status' => 'nonaktif']);
    }

    public function get_absensi_hari_ini() {
        return $this->db->where('tgl_masuk', date('Y-m-d'))->get($this->tbl_absensi)->result();
    }

    public function cek_sudah_absen($kd_member) {
        return $this->db->where('kd_member', $kd_member)
                        ->where('tgl_masuk', date('Y-m-d'))
                        ->count_all_results($this->tbl_absensi) > 0;
    }

    public function insert_absensi($data) {
        return $this->db->insert($this->tbl_absensi, $data);
    }

    public function hapus_absensi_hari_ini($kd_member) {
        return $this->db->where('kd_member', $kd_member)
                        ->where('tgl_masuk', date('Y-m-d'))
                        ->delete($this->tbl_absensi);
    }

    public function get_riwayat_absensi($kd_member) {
        return $this->db->where('kd_member', $kd_member)
                        ->order_by('tgl_masuk', 'DESC')
                        ->get($this->tbl_absensi)->result();
    }
}