<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        $this->load->model('Member_model');
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }
        if (!in_array($this->session->userdata('level'), ['kasir', 'owner'])) {
            redirect(base_url('index.php/Dashboard'));
        }
    }

    public function index() {
        $this->Member_model->update_status_otomatis();

        $data['members']          = $this->Member_model->get_all();
        $data['arsip']            = $this->Member_model->get_arsip();
        $data['absensi_hari_ini'] = $this->Member_model->get_absensi_hari_ini();
        $data['username']         = $this->session->userdata('username');
        $data['level']            = $this->session->userdata('level');
        $data['active_menu']      = 'member';
        $data['page_title']       = 'Keanggotaan Member';
        $data['page_breadcrumb']  = 'Manajemen Member';
        $this->load->view('member/index', $data);
    }

    public function tambah() {
        $kd_member   = $this->Member_model->generate_kode();
        $tgl_daftar  = $this->input->post('tgl_daftar');
        $durasi      = intval($this->input->post('durasi'));
        $jatuh_tempo = date('Y-m-d', strtotime($tgl_daftar . ' +' . $durasi . ' months'));

        $this->Member_model->insert([
            'kd_member'    => $kd_member,
            'nm_member'    => $this->input->post('nm_member'),
            'jns_kelamin'  => $this->input->post('jns_kelamin'),
            'no_hp'        => $this->input->post('no_hp'),
            'alamat'       => $this->input->post('alamat'),
            'tgl_daftar'   => $tgl_daftar,
            'jatuh_tempo'  => $jatuh_tempo,
            'status'       => 'aktif',
            'deleted_at'   => null,
        ]);
        $this->session->set_flashdata('sukses', 'Member ' . $kd_member . ' berhasil didaftarkan!');
        redirect(base_url('index.php/Member'));
    }

    public function edit() {
        $id = $this->input->post('id_member');
        $this->Member_model->update($id, [
            'nm_member'   => $this->input->post('nm_member'),
            'jns_kelamin' => $this->input->post('jns_kelamin'),
            'no_hp'       => $this->input->post('no_hp'),
            'alamat'      => $this->input->post('alamat'),
        ]);
        $this->session->set_flashdata('sukses', 'Data member berhasil diupdate!');
        redirect(base_url('index.php/Member'));
    }

    public function perpanjang() {
        $id     = $this->input->post('id_member');
        $member = $this->Member_model->get_by_id($id);
        $durasi = intval($this->input->post('durasi'));

        $mulai       = ($member->status === 'aktif' && $member->jatuh_tempo >= date('Y-m-d'))
                        ? $member->jatuh_tempo : date('Y-m-d');
        $jatuh_tempo = date('Y-m-d', strtotime($mulai . ' +' . $durasi . ' months'));

        $this->Member_model->update($id, [
            'jatuh_tempo' => $jatuh_tempo,
            'status'      => 'aktif',
        ]);
        $this->session->set_flashdata('sukses', 'Keanggotaan ' . $member->nm_member . ' berhasil diperpanjang!');
        redirect(base_url('index.php/Member'));
    }

    // ─── Arsipkan member (soft delete) — hanya member nonaktif ────────────
    public function arsipkan($id) {
        $member = $this->Member_model->get_by_id($id);
        if (!$member) {
            $this->session->set_flashdata('error', 'Member tidak ditemukan!');
            redirect(base_url('index.php/Member'));
        }
        if ($member->status === 'aktif') {
            $this->session->set_flashdata('error', 'Member aktif tidak bisa diarsipkan!');
            redirect(base_url('index.php/Member'));
        }
        $this->Member_model->arsipkan($id);
        $this->session->set_flashdata('sukses', 'Member ' . $member->nm_member . ' berhasil diarsipkan. Data masih bisa dipulihkan kapan saja.');
        redirect(base_url('index.php/Member'));
    }

    // ─── Pulihkan dari arsip ───────────────────────────────────────────────
    public function pulihkan($id) {
        $member = $this->Member_model->get_by_id($id);
        if (!$member) {
            $this->session->set_flashdata('error', 'Member tidak ditemukan!');
            redirect(base_url('index.php/Member'));
        }
        $this->Member_model->pulihkan($id);
        $this->session->set_flashdata('sukses', 'Member ' . $member->nm_member . ' berhasil dipulihkan ke daftar aktif!');
        redirect(base_url('index.php/Member'));
    }

    public function absen_get($kd_member) {
        $member = $this->Member_model->get_by_kode($kd_member);
        if (!$member) {
            $this->session->set_flashdata('error', 'Member tidak ditemukan!');
        } elseif ($member->status !== 'aktif') {
            $this->session->set_flashdata('error', 'Member tidak aktif!');
        } elseif ($this->Member_model->cek_sudah_absen($kd_member)) {
            $this->session->set_flashdata('error', $member->nm_member . ' sudah absen hari ini!');
        } else {
            $this->Member_model->insert_absensi([
                'id_user'     => $this->session->userdata('id_user'),
                'kd_member'   => $kd_member,
                'nm_member'   => $member->nm_member,
                'tgl_masuk'   => date('Y-m-d'),
                'jam_masuk'   => date('H:i:s'),
            ]);
            $this->session->set_flashdata('sukses', $member->nm_member . ' berhasil diabsen!');
        }
        redirect(base_url('index.php/Member'));
    }

    public function batal_absen($kd_member) {
        $member = $this->Member_model->get_by_kode($kd_member);
        if (!$member) {
            $this->session->set_flashdata('error', 'Member tidak ditemukan!');
        } elseif (!$this->Member_model->cek_sudah_absen($kd_member)) {
            $this->session->set_flashdata('error', $member->nm_member . ' belum absen hari ini!');
        } else {
            $this->Member_model->hapus_absensi_hari_ini($kd_member);
            $this->session->set_flashdata('sukses', 'Absensi ' . $member->nm_member . ' hari ini berhasil dibatalkan!');
        }
        redirect(base_url('index.php/Member'));
    }

    public function riwayat_absensi($kd_member) {
        $data = $this->Member_model->get_riwayat_absensi($kd_member);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($data));
    }
}