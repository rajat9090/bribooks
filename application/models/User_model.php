<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function find_by_email($email)
    {
        return $this->db->where('email', $email)->get('users')->row_array();
    }

    public function find($id)
    {
        return $this->db->where('id', (int) $id)->get('users')->row_array();
    }
}
