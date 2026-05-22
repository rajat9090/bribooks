<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected function json($data, $status = 200)
    {
        return $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    protected function auth_user()
    {
        $header = $this->input->get_request_header('Authorization', true);
        $token = '';

        if ($header && stripos($header, 'Bearer ') === 0) {
            $token = trim(substr($header, 7));
        }

        if (!$token) {
            $token = $this->session->userdata('jwt_token');
        }

        $payload = $this->jwt_lib->decode($token);
        if (!$payload || empty($payload['user_id'])) {
            $this->json(array('status' => false, 'message' => 'Unauthorized request.'), 401);
            return false;
        }

        return $payload;
    }

    protected function validation_errors_array()
    {
        $errors = array();
        foreach ($this->form_validation->error_array() as $field => $message) {
            $errors[$field] = strip_tags($message);
        }
        return $errors;
    }
}
