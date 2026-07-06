<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $tabel = 'user';

    public function get_all() {
        return $this->db->order_by('id_user', 'ASC')->get($this->tabel)->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->tabel, ['id_user' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert($this->tabel, $data);
    }

    public function update($id, $data) {
        return $this->db->update($this->tabel, $data, ['id_user' => $id]);
    }

    public function delete($id) {
        return $this->db->delete($this->tabel, ['id_user' => $id]);
    }
}