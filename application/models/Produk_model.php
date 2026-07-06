<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {

    private $tabel = 'master_produk';

    public function get_all() {
        return $this->db->order_by('jenis', 'ASC')->order_by('kode_item', 'ASC')->get($this->tabel)->result();
    }

    public function get_by_jenis($jenis) {
        return $this->db->where('jenis', $jenis)->order_by('kode_item', 'ASC')->get($this->tabel)->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->tabel, ['id_produk' => $id])->row();
    }

    // Generate kode otomatis: P-001 atau L-001
    public function generate_kode($jenis) {
        $prefix = ($jenis === 'layanan') ? 'L' : 'P';
        $row = $this->db
            ->select_max('kode_item')
            ->like('kode_item', $prefix . '-', 'after')
            ->get($this->tabel)
            ->row();

        $last_num = 0;
        if ($row && $row->kode_item) {
            $parts    = explode('-', $row->kode_item);
            $last_num = isset($parts[1]) ? (int)$parts[1] : 0;
        }
        return $prefix . '-' . str_pad($last_num + 1, 3, '0', STR_PAD_LEFT);
    }

    public function insert($data) {
        return $this->db->insert($this->tabel, $data);
    }

    public function update($id, $data) {
        return $this->db->update($this->tabel, $data, ['id_produk' => $id]);
    }

    public function delete($id) {
        return $this->db->delete($this->tabel, ['id_produk' => $id]);
    }
}