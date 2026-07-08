<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Transaksi_model', 'Produk_model', 'Member_model']);
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }
        if ($this->session->userdata('level') !== 'kasir') {
            redirect(base_url('index.php/Dashboard'));
        }
    }

    public function index() {
        $id_user = $this->session->userdata('id_user');
        $data['transaksi']       = $this->Transaksi_model->tandai_gabungan(
            $this->Transaksi_model->get_hari_ini_by_kasir($id_user)
        );
        $data['produk']          = $this->Produk_model->get_by_jenis('produk');
        $data['layanan']         = $this->Produk_model->get_by_jenis('layanan');
        $data['members']         = $this->Member_model->get_all_aktif();
        $data['username']        = $this->session->userdata('username');
        $data['level']           = $this->session->userdata('level');
        $data['active_menu']     = 'transaksi';
        $data['page_title']      = 'Transaksi';
        $data['page_breadcrumb'] = 'Kasir';

        // Paket perpanjang: ambil dari layanan yang namanya mengandung "bulan"
        // tapi BUKAN "harian". Dipakai oleh card Perpanjang Member manual.
        $paket_perpanjang = [];
        foreach ($data['layanan'] as $lyr) {
            $nm_lower = strtolower($lyr->nm_produk);
            if (preg_match('/(\d+)\s*bulan/i', $lyr->nm_produk, $m)
                && strpos($nm_lower, 'harian') === false) {
                $paket_perpanjang[] = [
                    'durasi' => intval($m[1]),
                    'harga'  => intval($lyr->harga_jual),
                    'label'  => intval($m[1]) . ' Bulan',
                    'nm'     => htmlspecialchars($lyr->nm_produk),
                ];
            }
        }
        // Urutkan berdasarkan durasi
        usort($paket_perpanjang, function($a, $b){ return $a['durasi'] - $b['durasi']; });
        $data['paket_perpanjang'] = $paket_perpanjang;

        $this->load->view('transaksi/index', $data);
    }

    public function simpan() {
        $items       = $this->input->post('items');
        $tipe        = $this->input->post('tipe_transaksi');
        $kd_member   = $this->input->post('kd_member') ?: '-';

        if (empty($items)) {
            $this->session->set_flashdata('error', 'Keranjang kosong!');
            redirect(base_url('index.php/Transaksi'));
            return;
        }

        $keranjang   = json_decode($items, true);
        $grand_total = 0;
        foreach ($keranjang as $item) {
            $grand_total += intval($item['jumlah']) * intval($item['harga']);
        }

        $kd_trx = $this->Transaksi_model->generate_kode();
        $id_trx = $this->Transaksi_model->insert_header([
            'kd_transaksi'   => $kd_trx,
            'kd_member'      => $kd_member,
            'id_user'        => $this->session->userdata('id_user'),
            'tgl_transaksi'  => date('Y-m-d'),
            'tipe_transaksi' => $tipe ?: 'penjualan',
            'total'          => $grand_total,
        ]);

        foreach ($keranjang as $item) {
            // Ambil jenis dari data item yang dikirim JS
            // item['jenis'] = 'layanan' atau 'produk'
            $jenis_item = isset($item['jenis']) ? $item['jenis'] : 'produk';

            $this->Transaksi_model->insert_detail([
                'id_transaksi' => $id_trx,
                'nm_item'      => $item['nama'],
                'jumlah'       => intval($item['jumlah']),
                'harga_satuan' => intval($item['harga']),
                'total'        => intval($item['jumlah']) * intval($item['harga']),
                'jenis'        => $jenis_item,
            ]);
        }

        if ($tipe === 'member_baru') {
            $nm      = $this->input->post('nm_member');
            $jk      = $this->input->post('jns_kelamin');
            $hp      = $this->input->post('no_hp');
            $alamat  = $this->input->post('alamat');
            $tgl     = date('Y-m-d');
            $durasi  = intval($this->input->post('durasi_bulan'));
            $jatuh   = date('Y-m-d', strtotime("+$durasi months"));
            $kd_baru = $this->Member_model->generate_kode();

            $this->Member_model->insert([
                'kd_member'   => $kd_baru,
                'nm_member'   => $nm,
                'jns_kelamin' => $jk,
                'no_hp'       => $hp,
                'alamat'      => $alamat,
                'tgl_daftar'  => $tgl,
                'jatuh_tempo' => $jatuh,
                'status'      => 'aktif',
            ]);

            $this->Transaksi_model->update_kd_member($id_trx, $kd_baru);
        }

        if ($tipe === 'perpanjang') {
            $id_member = $this->input->post('id_member');
            $durasi    = intval($this->input->post('durasi_bulan'));
            $member    = $this->Member_model->get_by_id($id_member);
            $tgl_bayar = date('Y-m-d');

            $mulai = ($member->status === 'aktif' && $member->jatuh_tempo >= $tgl_bayar)
                     ? $member->jatuh_tempo
                     : $tgl_bayar;

            $jatuh = date('Y-m-d', strtotime($mulai . " +$durasi months"));

            $this->Member_model->update($id_member, [
                'tgl_daftar'  => $tgl_bayar,
                'jatuh_tempo' => $jatuh,
                'status'      => 'aktif',
            ]);
        }

        $this->session->set_flashdata('sukses', 'Transaksi ' . $kd_trx . ' berhasil disimpan!');
        $this->session->set_flashdata('id_trx_baru', $id_trx);
        redirect(base_url('index.php/Transaksi'));
    }

    public function detail($id) {
        $header = $this->Transaksi_model->get_by_id($id);
        $detail = $this->Transaksi_model->get_detail($id);
        $this->output->set_content_type('application/json')
                     ->set_output(json_encode(['header' => $header, 'detail' => $detail]));
    }

    public function struk($id) {
        $data['header']   = $this->Transaksi_model->get_by_id($id);
        $data['detail']   = $this->Transaksi_model->get_detail($id);
        $data['username'] = $this->session->userdata('username');
        $this->load->view('transaksi/struk', $data);
    }

    public function hapus($id) {
        $this->Transaksi_model->hapus($id);
        $this->session->set_flashdata('sukses', 'Transaksi berhasil dihapus!');
        redirect(base_url('index.php/Transaksi'));
    }

    public function riwayat() {
        $dari   = $this->input->get('dari')   ?: date('Y-m-01');
        $sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $data['transaksi']       = $this->Transaksi_model->tandai_gabungan(
            $this->Transaksi_model->get_by_tanggal($dari, $sampai)
        );
        $data['dari']            = $dari;
        $data['sampai']          = $sampai;
        $data['username']        = $this->session->userdata('username');
        $data['level']           = $this->session->userdata('level');
        $data['active_menu']     = 'riwayat';
        $data['page_title']      = 'Riwayat Transaksi';
        $data['page_breadcrumb'] = 'Laporan Penjualan';
        $this->load->view('transaksi/riwayat', $data);
    }

    public function cari_member() {
        $kata = $this->input->get('q');
        $data = $this->Member_model->cari_aktif($kata);
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    public function cari_member_perpanjang() {
        $kata = $this->input->get('q');
        // Hanya member aktif & nonaktif — yang diarsipkan harus dipulihkan dulu
        $data = $this->Member_model->cari_semua($kata);
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }
}