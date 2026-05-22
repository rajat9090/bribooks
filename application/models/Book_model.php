<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Book_model extends CI_Model
{
    public function all()
    {
        return $this->db
            ->where('deleted_at', null)
            ->order_by('id', 'DESC')
            ->get('books')
            ->result_array();
    }

    public function find($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->where('deleted_at', null)
            ->get('books')
            ->row_array();
    }

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert('books', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', (int) $id)->update('books', $data);
    }

    public function soft_delete($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->update('books', array(
                'deleted_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ));
    }
}
