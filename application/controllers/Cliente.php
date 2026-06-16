<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cliente extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Cliente_model');
    }

    public function index() {
        $data['clientes'] = $this->Cliente_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('cliente/index', $data);
        $this->load->view('layout/footer');
    }

    public function crear() {
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'contacto' => $this->input->post('contacto')
            );
            $this->Cliente_model->insert($data);
            redirect('cliente');
        } else {
            $this->load->view('layout/header');
            $this->load->view('cliente/crear');
            $this->load->view('layout/footer');
        }
    }

    public function editar($id) {
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'contacto' => $this->input->post('contacto')
            );
            $this->Cliente_model->update($id, $data);
            redirect('cliente');
        } else {
            $data['cliente'] = $this->Cliente_model->get_by_id($id);
            $this->load->view('layout/header');
            $this->load->view('cliente/editar', $data);
            $this->load->view('layout/footer');
        }
    }

    public function eliminar($id) {
        $this->Cliente_model->delete($id);
        redirect('cliente');
    }
}
