<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login()
    {
        if ($this->session->userdata('jwt_token')) {
            redirect('books');
        }

        $this->load->view('auth/login');
    }

    public function register()
    {
        if ($this->session->userdata('jwt_token')) {
            redirect('books');
        }

        $this->load->view('auth/register');
    }

    public function sign_in()
    {
        $this->load->database();
        $this->load->model('User_model');

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if (!$this->form_validation->run()) {
            return $this->json(array(
                'status' => false,
                'message' => 'Please fix the highlighted errors.',
                'errors' => $this->validation_errors_array()
            ), 422);
        }

        $user = $this->User_model->find_by_email($this->input->post('email', true));
        if (!$user || !password_verify($this->input->post('password'), $user['password'])) {
            return $this->json(array('status' => false, 'message' => 'Invalid email or password.'), 401);
        }

        $token = $this->jwt_lib->encode(array(
            'user_id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ));

        $this->session->set_userdata(array(
            'jwt_token' => $token,
            'user_name' => $user['name']
        ));

        return $this->json(array(
            'status' => true,
            'message' => 'Login successful.',
            'token' => $token,
            'redirect' => site_url('books')
        ));
    }

    public function sign_up()
    {
        $this->load->database();
        $this->load->model('User_model');

        $this->form_validation->set_rules('name', 'Name', 'required|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

        if (!$this->form_validation->run()) {
            return $this->json(array(
                'status' => false,
                'message' => 'Please fix the highlighted errors.',
                'errors' => $this->validation_errors_array()
            ), 422);
        }

        $this->User_model->create(array(
            'name' => $this->input->post('name', true),
            'email' => $this->input->post('email', true),
            'password' => $this->input->post('password')
        ));

        return $this->json(array('status' => true, 'message' => 'Registration successful. Please login.'));
    }

    public function logout()
    {
        $this->session->unset_userdata(array('jwt_token', 'user_name'));
        redirect('auth/login');
    }
}
