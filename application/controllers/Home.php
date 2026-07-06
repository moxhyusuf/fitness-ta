<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function index() {
        $this->load->model('Produk_model');
        $data['layanan_list'] = $this->Produk_model->get_by_jenis('layanan');
        $data['produk_list']  = $this->Produk_model->get_by_jenis('produk');
        $this->load->view('home/index', $data);
    }
}