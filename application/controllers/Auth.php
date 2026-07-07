<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    // Halaman login
    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Dashboard'));
        }
        $this->load->view('auth/login');
    }

    // Proses login
    public function proses_login() {
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));

        $user = $this->Auth_model->cek_login($username, $password);

        if ($user) {
            $this->session->set_userdata([
                'logged_in'    => TRUE,
                'id_user'      => $user->id_user,
                'username'     => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'alamat'       => $user->alamat,
                'no_hp'        => $user->no_hp,
                'foto_profil'  => $user->foto_profil,
                'level'        => $user->level,
            ]);
            // Dipakai sekali di halaman Dashboard untuk menandai sessionStorage
            // bahwa tab ini baru saja login secara sah (lihat templates/scripts.php)
            $this->session->set_flashdata('just_logged_in', TRUE);
            redirect(base_url('index.php/Dashboard'));
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect(base_url('index.php/Auth'));
        }
    }

    // Logout
    public function logout() {
        $this->session->sess_destroy();
        redirect(base_url('index.php/Auth'));
    }

    // Halaman ganti password
    public function ganti_password() {
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }
        $this->load->view('auth/ganti_password');
    }

    // Proses ganti password
    public function proses_ganti_password() {
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }

        $password_lama_plain = $this->input->post('password_lama');
        $password_baru_plain = $this->input->post('password_baru');

        $password_lama = md5($password_lama_plain);
        $password_baru = md5($password_baru_plain);
        $konfirmasi    = md5($this->input->post('konfirmasi'));
        $id_user       = $this->session->userdata('id_user');

        // Cek dulu apakah password baru sama dengan yang diketik di kolom
        // password lama -- ini murni bandingkan isi form, tidak perlu ke
        // database, jadi harus dicek PALING AWAL. Kalau tidak, orang yang
        // asal mengetik password sama di dua kolom akan melihat pesan
        // "Password lama salah" padahal masalah sebenarnya beda.
        if ($password_baru_plain === $password_lama_plain) {
            $this->session->set_flashdata('error', 'Password baru tidak boleh sama dengan password lama!');
            redirect(base_url('index.php/Auth/ganti_password'));
            return;
        }

        $cek = $this->db->get_where('user', [
            'id_user'  => $id_user,
            'password' => $password_lama
        ])->row();

        if (!$cek) {
            $this->session->set_flashdata('error', 'Password lama salah!');
            redirect(base_url('index.php/Auth/ganti_password'));
            return;
        }

        if ($password_baru !== $konfirmasi) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok!');
            redirect(base_url('index.php/Auth/ganti_password'));
            return;
        }

        $this->db->update('user', ['password' => $password_baru], ['id_user' => $id_user]);
        $this->session->sess_destroy();
        redirect(base_url('index.php/Auth?pw=changed'));
    }
}