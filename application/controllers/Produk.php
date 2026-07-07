<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        $this->load->model('Produk_model');
        $this->load->helper('gambar');
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }
        if ($this->session->userdata('level') !== 'owner') {
            redirect(base_url('index.php/Dashboard'));
        }
    }

    public function index() {
        $data['produk']          = $this->Produk_model->get_all();
        $data['username']        = $this->session->userdata('username');
        $data['level']           = $this->session->userdata('level');
        $data['active_menu']     = 'produk';
        $data['page_title']      = 'Master Produk & Layanan';
        $data['page_breadcrumb'] = 'Manajemen Produk & Layanan';
        $this->load->view('produk/index', $data);
    }

    public function simpan() {
        $jenis      = $this->input->post('jenis');
        $kode_item  = $this->Produk_model->generate_kode($jenis);
        $satuan     = ($jenis === 'layanan') ? 'paket' : $this->input->post('satuan');

        $foto = 'default.png';
        $upload_path = FCPATH . 'assets/img/produk/';

        // Cek dulu apakah file sudah ditolak oleh PHP sendiri (misal karena
        // melebihi batas upload_max_filesize/post_max_size di server hosting)
        $error_php = cek_error_upload_php('foto');

        if ($error_php !== null) {
            $this->session->set_flashdata('error_foto', $error_php);
        } elseif (!empty($_FILES['foto']['name'])) {
            if (!is_dir($upload_path)) mkdir($upload_path, 0755, TRUE);
            $this->load->library('upload', [
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp|gif',
                'max_size'      => 10240, // 10 MB, cukup untuk foto asli dari kamera HP
                'file_name'     => 'produk_' . time(),
                'overwrite'     => TRUE,
            ]);
            if ($this->upload->do_upload('foto')) {
                $foto      = $this->upload->data('file_name');
                $foto_path = $this->upload->data('full_path');
                // Perkecil & kompres foto supaya ukuran filenya kecil dan
                // halaman tetap cepat dibuka lewat HP
                kompres_gambar($foto_path, 1000, 80);
            } else {
                $this->session->set_flashdata('error_foto', strip_tags($this->upload->display_errors()));
            }
        }

        $this->Produk_model->insert([
            'kode_item'  => $kode_item,
            'jenis'      => $jenis,
            'nm_produk'  => $this->input->post('nm_produk'),
            'harga_jual' => $this->input->post('harga_jual'),
            'satuan'     => $satuan,
            'foto'       => $foto,
        ]);

        $label = ($jenis === 'layanan') ? 'Layanan' : 'Produk';
        $this->session->set_flashdata('sukses', $label . ' berhasil ditambahkan! Kode: ' . $kode_item);
        redirect(base_url('index.php/Produk'));
    }

    public function update() {
        $id          = $this->input->post('id_produk');
        $produk_lama = $this->Produk_model->get_by_id($id);
        $jenis       = $produk_lama->jenis; // jenis tidak bisa diubah saat edit
        $satuan      = ($jenis === 'layanan') ? 'paket' : $this->input->post('satuan');
        $upload_path = FCPATH . 'assets/img/produk/';

        $data = [
            'nm_produk'  => $this->input->post('nm_produk'),
            'harga_jual' => $this->input->post('harga_jual'),
            'satuan'     => $satuan,
        ];

        $error_php = cek_error_upload_php('foto');

        if ($error_php !== null) {
            $this->session->set_flashdata('error_foto', $error_php);
        } elseif (!empty($_FILES['foto']['name'])) {
            if (!is_dir($upload_path)) mkdir($upload_path, 0755, TRUE);
            $config = [
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp|gif',
                'max_size'      => 10240, // 10 MB, cukup untuk foto asli dari kamera HP
                'file_name'     => 'produk_' . time(),
                'overwrite'     => TRUE,
            ];
            if (isset($this->upload) && is_object($this->upload)) {
                $this->upload->initialize($config);
            } else {
                $this->load->library('upload', $config);
            }
            if ($this->upload->do_upload('foto')) {
                if ($produk_lama && !empty($produk_lama->foto) && $produk_lama->foto !== 'default.png') {
                    $file_lama = $upload_path . $produk_lama->foto;
                    if (file_exists($file_lama)) @unlink($file_lama);
                }
                $foto_path    = $this->upload->data('full_path');
                // Perkecil & kompres foto supaya ukuran filenya kecil dan
                // halaman tetap cepat dibuka lewat HP
                kompres_gambar($foto_path, 1000, 80);
                $data['foto'] = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error_foto', strip_tags($this->upload->display_errors()));
            }
        }

        $this->Produk_model->update($id, $data);
        $this->session->set_flashdata('sukses', 'Data berhasil diupdate!');
        redirect(base_url('index.php/Produk'));
    }

    public function hapus($id) {
        $upload_path = FCPATH . 'assets/img/produk/';
        $produk = $this->Produk_model->get_by_id($id);
        if ($produk && !empty($produk->foto) && $produk->foto !== 'default.png') {
            $file_path = $upload_path . $produk->foto;
            if (file_exists($file_path)) @unlink($file_path);
        }
        $this->Produk_model->delete($id);
        $this->session->set_flashdata('sukses', 'Data berhasil dihapus!');
        redirect(base_url('index.php/Produk'));
    }
}