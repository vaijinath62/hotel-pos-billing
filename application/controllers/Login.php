<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('CommonModel');
    }

    public function index()
    {   
        if ($this->session->userdata('logged_in')) {
            redirect('home/bill_dashboard');
        }
        $this->load->view('login');
    }

    public function submit_login() {
        // Validate and sanitize input
        $mobile = $this->validate_post('mobile', 'mobile');
        $password = $this->input->post('password'); // Password will be hashed, don't sanitize
        
        // Validate required fields
        if (empty($mobile)) {
            $this->session->set_flashdata('error', 'Please enter a valid mobile number.');
            redirect('login');
            return;
        }
        
        if (empty($password)) {
            $this->session->set_flashdata('error', 'Please enter your password.');
            redirect('login');
            return;
        }

        $user = $this->CommonModel->validate_user($mobile, $password);
        if ($user) {
            // Regenerate session ID after successful login for security
            $this->session->sess_regenerate(TRUE);
            
            $this->session->set_userdata('logged_in', [
                'user_id' => $user['user_id'],
                'name' => $user['name'],
                'mobile' => $user['mobile'],
                'department_id' => $user['department_id']
            ]);
            redirect('home/bill_dashboard');
        } else {
            $this->session->set_flashdata('error', 'Invalid Mobile Number or Password.');
            redirect('login');
        }
    }

    public function logout() {
        $this->session->unset_userdata('logged_in');
        $this->session->set_flashdata('success', 'Logged out successfully.');
        redirect('login');
    }
    
}
