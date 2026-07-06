<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function get_transaksi($dari, $sampai, $filter = '', $kasir = '', $jenis_item = '') {
        $this->db->select('t.*, u.username, d.nm_item, d.jumlah, d.harga_satuan,
                           COALESCE(mp.jenis, d.jenis) as jenis_item,
                           d.total as subtotal')
                 ->from('transaksi_penjualan t')
                 ->join('user u', 'u.id_user = t.id_user', 'left')
                 ->join('detail_transaksi d', 'd.id_transaksi = t.id_transaksi', 'left')
                 ->join('master_produk mp', 'mp.nm_produk = d.nm_item', 'left')
                 ->where('t.tgl_transaksi >=', $dari)
                 ->where('t.tgl_transaksi <=', $sampai);
        if ($kasir)      $this->db->where('u.username', $kasir);
        if ($jenis_item) $this->db->where("COALESCE(mp.jenis, d.jenis) = " . $this->db->escape($jenis_item), NULL, FALSE);
        return $this->db->order_by('t.tgl_transaksi', 'ASC')
                        ->order_by('t.id_transaksi', 'ASC')
                        ->get()->result();
    }

    public function get_total_transaksi($dari, $sampai, $filter = '', $kasir = '', $jenis_item = '') {
        if ($jenis_item) {
            $this->db->select('COUNT(DISTINCT t.id_transaksi) as jumlah,
                               COALESCE(SUM(d.total),0) as total_omzet')
                     ->from('transaksi_penjualan t')
                     ->join('user u', 'u.id_user = t.id_user', 'left')
                     ->join('detail_transaksi d', 'd.id_transaksi = t.id_transaksi', 'left')
                     ->join('master_produk mp', 'mp.nm_produk = d.nm_item', 'left')
                     ->where('t.tgl_transaksi >=', $dari)
                     ->where('t.tgl_transaksi <=', $sampai)
                     ->where("COALESCE(mp.jenis, d.jenis) = " . $this->db->escape($jenis_item), NULL, FALSE);
            if ($kasir) $this->db->where('u.username', $kasir);
            return $this->db->get()->row();
        }

        $this->db->where('tgl_transaksi >=', $dari)
                 ->where('tgl_transaksi <=', $sampai);
        if ($kasir) {
            $this->db->join('user u', 'u.id_user = transaksi_penjualan.id_user', 'left')
                     ->where('u.username', $kasir)
                     ->from('transaksi_penjualan');
            return $this->db->select('COUNT(DISTINCT transaksi_penjualan.id_transaksi) as jumlah, COALESCE(SUM(transaksi_penjualan.total),0) as total_omzet')
                            ->get()->row();
        }
        return $this->db->select('COUNT(*) as jumlah, COALESCE(SUM(total),0) as total_omzet')
                        ->get('transaksi_penjualan')->row();
    }

    public function get_kasir_list() {
        return $this->db->select('username')
                        ->where('level', 'kasir')
                        ->order_by('username', 'ASC')
                        ->get('user')->result();
    }

    public function get_member($dari, $sampai, $status = '') {
        $this->db->where('tgl_daftar >=', $dari)->where('tgl_daftar <=', $sampai);
        if ($status) $this->db->where('status', $status);
        return $this->db->order_by('tgl_daftar', 'ASC')->get('data_member')->result();
    }

    public function get_absensi($dari, $sampai) {
        return $this->db->where('tgl_masuk >=', $dari)
                        ->where('tgl_masuk <=', $sampai)
                        ->order_by('tgl_masuk', 'ASC')
                        ->order_by('jam_masuk', 'ASC')
                        ->get('absensi_member')->result();
    }
}