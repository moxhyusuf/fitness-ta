<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

    private $tabel_header = 'transaksi_penjualan';
    private $tabel_detail = 'detail_transaksi';

    public function get_all() {
        return $this->db->order_by('tgl_transaksi', 'DESC')->get($this->tabel_header)->result();
    }

    public function get_hari_ini_by_kasir($id_user) {
        $hari_ini = date('Y-m-d');
        return $this->db
            ->where('tgl_transaksi', $hari_ini)
            ->where('id_user', $id_user)
            ->order_by('id_transaksi', 'DESC')
            ->get($this->tabel_header)->result();
    }

    public function get_by_tanggal($dari, $sampai) {
        return $this->db
            ->where('tgl_transaksi >=', $dari)
            ->where('tgl_transaksi <=', $sampai)
            ->order_by('tgl_transaksi', 'DESC')
            ->order_by('id_transaksi', 'DESC')
            ->get($this->tabel_header)->result();
    }

    public function get_by_id($id) {
        return $this->db
            ->select('tp.*, u.username, dm.nm_member, dm.jatuh_tempo')
            ->from($this->tabel_header . ' tp')
            ->join('user u', 'u.id_user = tp.id_user', 'left')
            ->join('data_member dm', 'dm.kd_member = tp.kd_member', 'left')
            ->where('tp.id_transaksi', $id)
            ->get()->row();
    }

    public function get_detail($id) {
        return $this->db->get_where($this->tabel_detail, ['id_transaksi' => $id])->result();
    }

    public function generate_kode() {
        $tgl = date('Ymd');
        $row = $this->db
            ->select_max('kd_transaksi')
            ->like('kd_transaksi', 'TRX-' . $tgl, 'after')
            ->get($this->tabel_header)
            ->row();

        $nomor = 1;
        if ($row && $row->kd_transaksi) {
            $parts = explode('-', $row->kd_transaksi);
            $nomor = isset($parts[2]) ? (int)$parts[2] + 1 : 1;
        }
        return 'TRX-' . $tgl . '-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }

    public function insert_header($data) {
        $this->db->insert($this->tabel_header, $data);
        return $this->db->insert_id();
    }

    public function insert_detail($data) {
        // $data harus berisi: id_transaksi, nm_item, jumlah, harga_satuan, total, jenis (optional)
        // jenis = 'produk' atau 'layanan'
        return $this->db->insert($this->tabel_detail, $data);
    }

    public function update($id, $data) {
        return $this->db->update($this->tabel_header, $data, ['id_transaksi' => $id]);
    }

    public function update_kd_member($id_transaksi, $kd_member) {
        return $this->db->update($this->tabel_header, ['kd_member' => $kd_member], ['id_transaksi' => $id_transaksi]);
    }

    public function hapus($id) {
        $this->db->delete($this->tabel_detail, ['id_transaksi' => $id]);
        $this->db->delete($this->tabel_header, ['id_transaksi' => $id]);
    }

    public function get_summary_by_jenis($dari, $sampai) {
        // Untuk laporan: summary berdasarkan jenis (produk/layanan)
        return $this->db
            ->select('jenis, COUNT(*) as jumlah_item, SUM(total) as total_jenis')
            ->where('DATE(d.tgl_transaksi) >=', $dari)
            ->where('DATE(d.tgl_transaksi) <=', $sampai)
            ->from($this->tabel_detail . ' dt')
            ->join($this->tabel_header . ' d', 'dt.id_transaksi = d.id_transaksi')
            ->group_by('dt.jenis')
            ->get()
            ->result();
    }
}