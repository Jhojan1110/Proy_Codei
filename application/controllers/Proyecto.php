<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proyecto extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Proyecto_model');
        $this->load->model('Cliente_model');
        $this->load->model('Estado_model');
        $this->load->model('Tarea_model');
    }

    public function index() {
        $proyectos = $this->Proyecto_model->get_all();
        foreach ($proyectos as $p) {
            $p->tareas = $this->Tarea_model->get_by_proyecto($p->id);
        }
        $data['proyectos'] = $proyectos;
        
        $this->load->view('layout/header');
        $this->load->view('proyecto/index', $data);
        $this->load->view('layout/footer');
    }

    public function crear() {
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'descripcion' =>  $this->input->post('descripcion'),
                'cliente_id' => $this->input->post('cliente_id'),
                'estado_id' => $this->input->post('estado_id')
            );
            $this->Proyecto_model->insert($data);
            redirect('proyecto');
        } else {
            $data['clientes'] = $this->Cliente_model->get_all();
            $data['estados'] = $this->Estado_model->get_all();
            
            $this->load->view('layout/header');
            $this->load->view('proyecto/crear', $data);
            $this->load->view('layout/footer');
        }
    }

    public function editar($id) {
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'descripcion' => $this->input->post('descripcion'),
                'cliente_id' => $this->input->post('cliente_id'),
                'estado_id' => $this->input->post('estado_id')
            );
            $this->Proyecto_model->update($id, $data);
            redirect('proyecto');
        } else {
            $data['proyecto'] = $this->Proyecto_model->get_by_id($id);
            $data['clientes'] = $this->Cliente_model->get_all();
            $data['estados'] = $this->Estado_model->get_all();
            
            $this->load->view('layout/header');
            $this->load->view('proyecto/editar', $data);
            $this->load->view('layout/footer');
        }
    }

    public function eliminar($id) {
        $this->Proyecto_model->delete($id);
        redirect('proyecto');
    }
}
