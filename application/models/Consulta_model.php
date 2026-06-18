<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Consulta_model extends CI_Model {

    /**
     * Consulta 1: Cantidad de proyectos por cliente
     */
    public function clientes_con_proyectos() {
        $this->db->select('clientes.nombre as cliente, COUNT(proyectos.id) as total_proyectos');
        $this->db->from('clientes');
        $this->db->join('proyectos', 'proyectos.cliente_id = clientes.id', 'left');
        $this->db->group_by('clientes.id');
        $this->db->order_by('total_proyectos', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Consulta 2: Tareas agrupadas con su proyecto
     */
    public function tareas_por_proyecto() {
        $this->db->select('proyectos.nombre as proyecto, tareas.nombre as tarea, tareas.asignado_a, tareas.fecha_entrega, estadosproyecto.nombre as estado_tarea');
        $this->db->from('tareas');
        $this->db->join('proyectos', 'proyectos.id = tareas.proyecto_id', 'left');
        $this->db->join('estadosproyecto', 'estadosproyecto.id = tareas.estado_id', 'left');
        $this->db->order_by('proyectos.nombre', 'ASC');
        return $this->db->get()->result();
    }
}
