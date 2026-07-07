<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        $this->load->model('Laporan_model');
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }
        if (!in_array($this->session->userdata('level'), ['owner', 'kasir'])) {
            redirect(base_url('index.php/Dashboard'));
        }
    }

    public function index() {
        $jenis      = $this->input->get('jenis')      ?: 'transaksi';
        $dari       = $this->input->get('dari')       ?: date('Y-m-01');
        $sampai     = $this->input->get('sampai')     ?: date('Y-m-t');
        $filter     = $this->input->get('filter')     ?: '';
        $kasir      = $this->input->get('kasir')      ?: '';
        $jenis_item = $this->input->get('jenis_item') ?: '';

        $data['jenis']      = $jenis;
        $data['dari']       = $dari;
        $data['sampai']     = $sampai;
        $data['filter']     = $filter;
        $data['kasir']      = $kasir;
        $data['jenis_item'] = $jenis_item;
        $data['rows']       = [];
        $data['summary']    = null;
        $data['kasir_list'] = $this->Laporan_model->get_kasir_list();

        if ($jenis === 'transaksi') {
            $data['rows']    = $this->Laporan_model->get_transaksi($dari, $sampai, $filter, $kasir, $jenis_item);
            $data['summary'] = $this->Laporan_model->get_total_transaksi($dari, $sampai, $filter, $kasir, $jenis_item);
        } elseif ($jenis === 'member') {
            $data['rows'] = $this->Laporan_model->get_member($dari, $sampai, $filter);
        } elseif ($jenis === 'absensi') {
            $data['rows'] = $this->Laporan_model->get_absensi($dari, $sampai);
        }

        $data['username']        = $this->session->userdata('username');
        $data['level']           = $this->session->userdata('level');
        $data['nama_lengkap']    = $this->session->userdata('nama_lengkap');
        $data['active_menu']     = 'laporan';
        $data['page_title']      = 'Laporan';
        $data['page_breadcrumb'] = 'Laporan';

        $this->load->view('Laporan/index', $data);
    }
}