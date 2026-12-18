<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    public function get_by_id($id)
    {
        return $this->db
                    ->get_where('mahasiswa', ['id' => $id])
                    ->row();
    }

    public function update_mahasiswa($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('mahasiswa', $data);
    }
}