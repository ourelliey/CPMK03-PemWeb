<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Alumni_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index() {
        $data['alumni'] = $this->Alumni_model->get_all();
        $data['title'] = 'Data Alumni';
        $this->load->view('templates/header', $data);
        $this->load->view('alumni/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $data['title'] = 'Tambah Alumni';
        $this->load->view('templates/header', $data);
        $this->load->view('alumni/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('angkatan', 'Angkatan', 'required');
        $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
        } else {
            $data = array(
                'nim'        => $this->input->post('nim'),
                'nama'       => $this->input->post('nama'),
                'angkatan'   => $this->input->post('angkatan'),
                'jurusan'    => $this->input->post('jurusan'),
                'no_hp'      => $this->input->post('no_hp'),
                'email'      => $this->input->post('email'),
                'pekerjaan'  => $this->input->post('pekerjaan'),
                'perusahaan' => $this->input->post('perusahaan'),
            );
            $this->Alumni_model->insert($data);
            $this->session->set_flashdata('success', 'Data alumni berhasil ditambahkan!');
            redirect('alumni');
        }
    }

    public function edit($id) {
        $data['alumni'] = $this->Alumni_model->get_by_id($id);
        $data['title'] = 'Edit Alumni';
        $this->load->view('templates/header', $data);
        $this->load->view('alumni/form_edit', $data);
        $this->load->view('templates/footer');
    }

    public function update($id) {
        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('angkatan', 'Angkatan', 'required');
        $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
        } else {
            $data = array(
                'nim'        => $this->input->post('nim'),
                'nama'       => $this->input->post('nama'),
                'angkatan'   => $this->input->post('angkatan'),
                'jurusan'    => $this->input->post('jurusan'),
                'no_hp'      => $this->input->post('no_hp'),
                'email'      => $this->input->post('email'),
                'pekerjaan'  => $this->input->post('pekerjaan'),
                'perusahaan' => $this->input->post('perusahaan'),
            );
            $this->Alumni_model->update($id, $data);
            $this->session->set_flashdata('success', 'Data alumni berhasil diupdate!');
            redirect('alumni');
        }
    }

    public function hapus($id) {
        $this->Alumni_model->delete($id);
        $this->session->set_flashdata('success', 'Data alumni berhasil dihapus!');
        redirect('alumni');
    }
}