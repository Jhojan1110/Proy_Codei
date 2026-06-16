<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tarea extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Tarea_model');
        $this->load->model('Proyecto_model');
        $this->load->model('Estado_model');
    }

    public function index() {
        $data['tareas'] = $this->Tarea_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('tarea/index', $data);
        $this->load->view('layout/footer');
    }

    public function crear() {
        if ($this->input->post()) {
            $data = array(
                'proyecto_id' => $this->input->post('proyecto_id'),
                'nombre' => $this->input->post('nombre'),
                'asignado_a' => $this->input->post('asignado_a'),
                'fecha_entrega' => $this->input->post('fecha_entrega'),
                'estado_id' => $this->input->post('estado_id')
            );
            $this->Tarea_model->insert($data);
            redirect('tarea');
        } else {
            $data['proyectos'] = $this->Proyecto_model->get_all();
            $data['estados'] = $this->Estado_model->get_all();
            
            $this->load->view('layout/header');
            $this->load->view('tarea/crear', $data);
            $this->load->view('layout/footer');
        }
    }

    public function editar($id) {
        if ($this->input->post()) {
            $data = array(
                'proyecto_id' => $this->input->post('proyecto_id'),
                'nombre' => $this->input->post('nombre'),
                'asignado_a' => $this->input->post('asignado_a'),
                'fecha_entrega' => $this->input->post('fecha_entrega'),
                'estado_id' => $this->input->post('estado_id')
            );
            $this->Tarea_model->update($id, $data);
            redirect('tarea');
        } else {
            $data['tarea'] = $this->Tarea_model->get_by_id($id);
            $data['proyectos'] = $this->Proyecto_model->get_all();
            $data['estados'] = $this->Estado_model->get_all();
            
            $this->load->view('layout/header');
            $this->load->view('tarea/editar', $data);
            $this->load->view('layout/footer');
        }
    }

    public function eliminar($id) {
        $this->Tarea_model->delete($id);
        redirect('tarea');
    }
}
