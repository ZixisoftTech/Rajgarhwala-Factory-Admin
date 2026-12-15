<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	public $benchmark; // Declare the property to avoid dynamic assignment.
	public $hooks; // Declare the property to avoid dynamic assignment.
	public $config; // Declare the property explicitly.
	public $log; // Declare the property explicitly.
	public $utf8; // Declare the property explicitly.
	public $uri; // Declare the property explicitly.
	public $router; // Declare the property explicitly.
    public function __construct() {
        parent::__construct();
        // $this->load->library('email');
		$this->load->database();
 		// $this->load->library('session'); 
		// $this->load->helper('url');
        // Additional initialization if necessary
    }

	public function index()
	{
        if($this->session->userdata('id')){
            redirect(base_url('admin/employee'));
        }
        
		// $this->load->view('login');
		$this->load->view('web/header_login');
		$this->load->view('web/login');
		$this->load->view('web/footer_login');
	}

    public function loginprocess() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        if (!empty($email) && !empty($password)) {
            $this->db->where('email', $email);
            $query = $this->db->get('users');
            $userdata = $query->row_array();
			if($userdata && $userdata['role'] != 'delivery') {
				if ($userdata && $userdata['password'] == md5($password)) {
					$this->session->set_userdata($userdata); // ✅ Set session data
					if($this->session->userdata('role') == 'admin'){
						redirect(base_url('admin/employee'));
					} else {
						redirect(base_url('admin/add_product'));
					}
				} else {
					$type = 1;
					$msg = "Email or password does not match";
					$msg = get_message($msg, $type);
					$this->session->set_flashdata('message', $msg);
					redirect(base_url());
				}
			} else {
				$type = 1;
				$msg = "You don't have access to login.";
				$msg = get_message($msg, $type);
				$this->session->set_flashdata('message', $msg);
				redirect(base_url());
			}
        } else {
			$type = 1;
				$msg = "Please enter email and password";
				$msg = get_message($msg, $type);
				$this->session->set_flashdata('message', $msg);
				redirect(base_url());
        }
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect(base_url());
	}	
}