<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tarea_model extends CI_Model {
    public function insert($data) {
        return $this->db->insert('tareas', $data);
    }
    
    public function get_by_proyecto($proyecto_id) {
        $this->db->select('tareas.*, estadosproyecto.nombre as estado_nombre');
        $this->db->from('tareas');
        $this->db->join('estadosproyecto', 'estadosproyecto.id = tareas.estado_id', 'left');
        $this->db->where('tareas.proyecto_id', $proyecto_id);
        return $this->db->get()->result();
    }

    public function get_all() {
        $this->db->select('tareas.*, proyectos.nombre as proyecto_nombre, estadosproyecto.nombre as estado_nombre');
        $this->db->from('tareas');
        $this->db->join('proyectos', 'proyectos.id = tareas.proyecto_id', 'left');
        $this->db->join('estadosproyecto', 'estadosproyecto.id = tareas.estado_id', 'left');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('tareas', ['id' => $id])->row();
    }
    
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tareas', $data);
    }
    
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tareas');
    }
}
