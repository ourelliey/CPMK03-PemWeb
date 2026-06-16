<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function get_all() {
        return $this->db->get('alumni')->result_array();
    }

    public function get_by_id($id) {
        return $this->db->get_where('alumni', array('id' => $id))->row_array();
    }

    public function insert($data) {
        return $this->db->insert('alumni', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('alumni', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('alumni');
    }
}