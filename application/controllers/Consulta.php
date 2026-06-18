<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Consulta extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Consulta_model');
    }

    /**
     * Consulta 1: Clientes con su cantidad de proyectos
     */
    public function consulta1() {
        $data['resultados'] = $this->Consulta_model->clientes_con_proyectos();

        $this->load->view('layout/header');
        $this->load->view('consulta/consulta1', $data);
        $this->load->view('layout/footer');
    }

    /**
     * Consulta 2: Tareas agrupadas por proyecto
     */
    public function consulta2() {
        $data['resultados'] = $this->Consulta_model->tareas_por_proyecto();

        $this->load->view('layout/header');
        $this->load->view('consulta/consulta2', $data);
        $this->load->view('layout/footer');
    }
}
