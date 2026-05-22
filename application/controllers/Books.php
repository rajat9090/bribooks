<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Books extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        if (!$this->session->userdata('jwt_token')) {
            redirect('auth/login');
        }

        $this->load->view('books/index', array(
            'token' => $this->session->userdata('jwt_token'),
            'user_name' => $this->session->userdata('user_name')
        ));
    }

    public function list()
    {
        $this->load_book_dependencies();

        if (!$this->auth_user()) {
            return;
        }

        return $this->json(array('status' => true, 'data' => $this->Book_model->all()));
    }

    public function save()
    {
        $this->load_book_dependencies();

        if (!$this->auth_user()) {
            return;
        }

        $this->book_rules();
        if (!$this->form_validation->run()) {
            return $this->json(array(
                'status' => false,
                'message' => 'Please fix the highlighted errors.',
                'errors' => $this->validation_errors_array()
            ), 422);
        }

        $id = (int) $this->input->post('id');
        $isbn = $this->input->post('isbn', true);
        $duplicate = $this->db
            ->where('isbn', $isbn)
            ->where('id !=', $id)
            ->where('deleted_at', null)
            ->get('books')
            ->row_array();

        if ($duplicate) {
            return $this->json(array(
                'status' => false,
                'message' => 'Please fix the highlighted errors.',
                'errors' => array('isbn' => 'The ISBN field must contain a unique value.')
            ), 422);
        }

        $data = array(
            'title' => $this->input->post('title', true),
            'author' => $this->input->post('author', true),
            'isbn' => $isbn,
            'price' => (float) $this->input->post('price'),
            'published_date' => $this->input->post('published_date', true),
            'description' => $this->input->post('description', true)
        );

        $upload = $this->upload_cover_image();
        if ($upload['status'] === false) {
            return $this->json(array(
                'status' => false,
                'message' => 'Please fix the highlighted errors.',
                'errors' => array('cover_image' => $upload['message'])
            ), 422);
        }

        if (!empty($upload['file_name'])) {
            $data['cover_image'] = $upload['file_name'];
        }

        if ($id > 0) {
            $this->Book_model->update($id, $data);
            return $this->json(array('status' => true, 'message' => 'Book updated successfully.'));
        }

        $this->Book_model->create($data);
        return $this->json(array('status' => true, 'message' => 'Book added successfully.'));
    }

    public function show($id)
    {
        $this->load_book_dependencies();

        if (!$this->auth_user()) {
            return;
        }

        $book = $this->Book_model->find($id);
        if (!$book) {
            return $this->json(array('status' => false, 'message' => 'Book not found.'), 404);
        }

        return $this->json(array('status' => true, 'data' => $book));
    }

    public function remove($id)
    {
        $this->load_book_dependencies();

        if (!$this->auth_user()) {
            return;
        }

        $book = $this->Book_model->find($id);
        if (!$book) {
            return $this->json(array('status' => false, 'message' => 'Book not found.'), 404);
        }

        $this->Book_model->soft_delete($id);
        return $this->json(array('status' => true, 'message' => 'Book deleted successfully.'));
    }

    private function book_rules()
    {
        $this->form_validation->set_rules('title', 'Title', 'required|min_length[2]|max_length[150]');
        $this->form_validation->set_rules('author', 'Author', 'required|min_length[2]|max_length[120]');
        $this->form_validation->set_rules('isbn', 'ISBN', 'required|max_length[30]');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('published_date', 'Published Date', 'required');
        $this->form_validation->set_rules('description', 'Description', 'max_length[1000]');
    }

    private function load_book_dependencies()
    {
        $this->load->database();
        $this->load->model('Book_model');
    }

    private function upload_cover_image()
    {
        if (empty($_FILES['cover_image']['name'])) {
            return array('status' => true, 'file_name' => '');
        }

        $upload_path = FCPATH.'uploads/books/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $config = array(
            'upload_path' => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 2048,
            'encrypt_name' => true
        );

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('cover_image')) {
            return array(
                'status' => false,
                'message' => strip_tags($this->upload->display_errors('', ''))
            );
        }

        $file = $this->upload->data();
        return array('status' => true, 'file_name' => 'uploads/books/'.$file['file_name']);
    }
}
