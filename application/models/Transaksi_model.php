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
        $row = $this->db
            ->select('tp.*, u.username, dm.nm_member, dm.jatuh_tempo')
            ->from($this->tabel_header . ' tp')
            ->join('user u', 'u.id_user = tp.id_user', 'left')
            ->join('data_member dm', 'dm.kd_member = tp.kd_member', 'left')
            ->where('tp.id_transaksi', $id)
            ->get()->row();

        if ($row) {
            $ids_gabungan = $this->get_gabungan_ids([$id]);
            if (in_array($id, $ids_gabungan)) {
                $row->tipe_transaksi = 'gabungan';
            }
        }
        return $row;
    }

    public function get_detail($id) {
        return $this->db->get_where($this->tabel_detail, ['id_transaksi' => $id])->result();
    }

    /**
     * Cari id_transaksi mana saja yang detail item-nya mengandung PRODUK
     * sekaligus LAYANAN. Dipakai untuk menentukan label "Gabungan" secara
     * akurat berdasarkan isi transaksi yang sebenarnya -- bukan hanya
     * mengandalkan kolom tipe_transaksi yang tersimpan (yang untuk
     * transaksi lama mungkin masih mengikuti tipe item pertama saja).
     *
     * @param array|null $ids Batasi pencarian ke id_transaksi tertentu saja (opsional)
     * @return array Daftar id_transaksi yang tergolong "gabungan"
     */
    public function get_gabungan_ids($ids = null) {
        if ($ids !== null && empty($ids)) return [];

        $this->db->select('id_transaksi, jenis')->from($this->tabel_detail);
        if ($ids !== null) $this->db->where_in('id_transaksi', $ids);
        $rows = $this->db->get()->result();

        $jenis_per_transaksi = [];
        foreach ($rows as $r) {
            $jenis_per_transaksi[$r->id_transaksi][$r->jenis] = TRUE;
        }

        $hasil = [];
        foreach ($jenis_per_transaksi as $id => $daftar_jenis) {
            if (!empty($daftar_jenis['produk']) && !empty($daftar_jenis['layanan'])) {
                $hasil[] = $id;
            }
        }
        return $hasil;
    }

    /**
     * Timpa tipe_transaksi jadi 'gabungan' pada daftar header transaksi,
     * untuk transaksi yang detailnya mengandung produk sekaligus layanan.
     * Terapkan ke hasil get_hari_ini_by_kasir() / get_by_tanggal() / get_all()
     * sebelum ditampilkan, supaya badge "Tipe" selalu akurat.
     */
    public function tandai_gabungan($daftar_transaksi) {
        if (empty($daftar_transaksi)) return $daftar_transaksi;
        $ids = array_map(function($t){ return $t->id_transaksi; }, $daftar_transaksi);
        $ids_gabungan = $this->get_gabungan_ids($ids);
        if (empty($ids_gabungan)) return $daftar_transaksi;
        foreach ($daftar_transaksi as $t) {
            if (in_array($t->id_transaksi, $ids_gabungan)) {
                $t->tipe_transaksi = 'gabungan';
            }
        }
        return $daftar_transaksi;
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