<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        $this->load->model('User_model');
        $this->load->helper('gambar');
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }
        if ($this->session->userdata('level') !== 'owner') {
            redirect(base_url('index.php/Dashboard'));
        }
    }

    public function index() {
        $data['users']           = $this->User_model->get_all();
        $data['username']        = $this->session->userdata('username');
        $data['nama_lengkap']    = $this->session->userdata('nama_lengkap');
        $data['level']           = $this->session->userdata('level');
        $data['foto_profil']     = $this->session->userdata('foto_profil');
        $data['active_menu']     = 'user';
        $data['page_title']      = 'Kelola User';
        $data['page_breadcrumb'] = 'Manajemen User';
        $this->load->view('user/index', $data);
    }

    private function _upload_foto($field_name) {
        if (empty($_FILES[$field_name]['name'])) return false;

        // Cek dulu apakah file sudah ditolak oleh PHP sendiri (misal karena
        // melebihi batas upload_max_filesize/post_max_size di server hosting)
        $error_php = cek_error_upload_php($field_name);
        if ($error_php !== null) {
            $this->session->set_flashdata('upload_error', $error_php);
            return false;
        }

        $upload_path = realpath(APPPATH . '../') . '/assets/foto_profil/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $file     = $_FILES[$field_name];
        $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ekstensi, $allowed)) {
            $this->session->set_flashdata('upload_error', 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
            return false;
        }

        // Batas dinaikkan ke 10MB, cukup untuk foto asli dari kamera HP.
        // Ukuran akhir tetap kecil karena akan dikompres otomatis di bawah.
        if ($file['size'] > 10 * 1024 * 1024) {
            $this->session->set_flashdata('upload_error', 'Ukuran file maksimal 10MB.');
            return false;
        }

        $nama_file = 'profil_' . time() . '.' . $ekstensi;
        if (move_uploaded_file($file['tmp_name'], $upload_path . $nama_file)) {
            // Perkecil & kompres foto profil supaya ukuran filenya kecil
            // dan halaman tetap cepat dibuka lewat HP
            kompres_gambar($upload_path . $nama_file, 500, 80);
            return $nama_file;
        }

        $this->session->set_flashdata('upload_error', 'Gagal menyimpan file. Cek permission folder assets/foto_profil/');
        return false;
    }

    public function simpan() {
        $username = $this->input->post('username');

        $cek = $this->db->get_where('user', ['username' => $username])->row();
        if ($cek) {
            $this->session->set_flashdata('error', 'Username sudah digunakan!');
            redirect(base_url('index.php/User'));
            return;
        }

        $foto = null;
        if (!empty($_FILES['foto_profil']['name'])) {
            $hasil = $this->_upload_foto('foto_profil');
            if ($hasil) $foto = $hasil;
        }

        $this->User_model->insert([
            'username'     => $username,
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'alamat'       => $this->input->post('alamat'),
            'no_hp'        => $this->input->post('no_hp'),
            'password'     => md5($this->input->post('password')),
            'level'        => $this->input->post('level'),
            'foto_profil'  => $foto,
        ]);

        $this->session->set_flashdata('sukses', 'User berhasil ditambahkan!');
        redirect(base_url('index.php/User'));
    }

    public function update() {
        $id        = $this->input->post('id_user');
        $user_lama = $this->User_model->get_by_id($id);

        $foto = $user_lama->foto_profil;
        if (!empty($_FILES['foto_profil']['name'])) {
            $hasil = $this->_upload_foto('foto_profil');
            if ($hasil) {
                // Hapus foto lama
                $path_lama = realpath(APPPATH . '../') . '/assets/foto_profil/' . $user_lama->foto_profil;
                if ($user_lama->foto_profil && file_exists($path_lama)) {
                    unlink($path_lama);
                }
                $foto = $hasil;
            }
        }

        // Password TIDAK bisa diubah dari edit — hanya diset saat buat user
        $data = [
            'username'     => $this->input->post('username'),
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'alamat'       => $this->input->post('alamat'),
            'no_hp'        => $this->input->post('no_hp'),
            'level'        => $this->input->post('level'),
            'foto_profil'  => $foto,
        ];

        $this->User_model->update($id, $data);

        if ($id == $this->session->userdata('id_user')) {
            $this->session->set_userdata([
                'username'     => $data['username'],
                'nama_lengkap' => $data['nama_lengkap'],
                'foto_profil'  => $foto,
            ]);
        }

        $this->session->set_flashdata('sukses', 'Data user berhasil diupdate!');
        redirect(base_url('index.php/User'));
    }

    public function hapus($id) {
        if ($id == $this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Tidak bisa menghapus akun sendiri!');
            redirect(base_url('index.php/User'));
            return;
        }
        $user = $this->User_model->get_by_id($id);
        if ($user && $user->foto_profil) {
            $path = realpath(APPPATH . '../') . '/assets/foto_profil/' . $user->foto_profil;
            if (file_exists($path)) unlink($path);
        }
        $this->User_model->delete($id);
        $this->session->set_flashdata('sukses', 'User berhasil dihapus!');
        redirect(base_url('index.php/User'));
    }
}