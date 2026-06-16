<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proyecto_model extends CI_Model {
    public function get_all() {
        $this->db->select('proyectos.*, clientes.nombre as cliente_nombre, estadosproyecto.nombre as estado_nombre');
        $this->db->from('proyectos');
        $this->db->join('clientes', 'clientes.id = proyectos.cliente_id', 'left');
        $this->db->join('estadosproyecto', 'estadosproyecto.id = proyectos.estado_id', 'left');
        return $this->db->get()->result();
    }
    
    public function get_by_id($id) {
        return $this->db->get_where('proyectos', ['id' => $id])->row();
    }
    
    public function insert($data) {
        return $this->db->insert('proyectos', $data);
    }
    
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('proyectos', $data);
    }
    
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('proyectos');
    }
}
