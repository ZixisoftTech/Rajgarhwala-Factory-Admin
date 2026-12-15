<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Api extends CI_Controller {
	
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function __construct($config = "rest")
    {
		
		// $this->load->helper('string');
		
        parent::__construct();
		$this->load->library('email');
		$this->load->database();
    }
    public $benchmark; // Declare the property to avoid dynamic assignment.
	public $hooks; // Declare the property to avoid dynamic assignment.
	public $config; // Declare the property explicitly.
	public $log; // Declare the property explicitly.
	public $utf8; // Declare the property explicitly.
	public $uri; // Declare the property explicitly.
	public $router; // Declare the property explicitly.
	public $output; // Declare the property explicitly.
	public $security; // Declare the property explicitly.
	public $input; // Declare the property explicitly.
	public $lang; // Declare the property explicitly.  
	public $db; // Declare the property explicitly.
    public $usermodel; // Declare the property explicitly
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */

	 public function index()
	{
		$this->load->view('welcome_message');
	}
	public function login()
    {
		$key=md5(uniqid());
		$arr = array('api_token' => $key); 
		$username = $this->input->post('username');
        $password = $this->input->post('password');
		$query ='';
        if(!empty($username) && !empty($password)){
			$this->db->where('email', $username);
			// $this->db->where('password', md5($password));
        	$query  = $this->db->get('users');
			$userdata = $query->result_array();
			$num_rows=$query->num_rows();
			
			if($num_rows > 0 && $userdata[0]['password'] == md5($password)){
				$data = array(
					'api_token' => $key,
				);
				$this->db->where('id', $userdata[0]['id']);
				$this->db->update('users',$data);
				$userdata = array(
					'name' => $userdata[0]['name'],
					'email' => $userdata[0]['email'],
					'api_token' => $key,
					'role' => $userdata[0]['role'],
					'phone' => $userdata[0]['phone']
				);
				$data = array(
					'status' => 200,
					'data' => $userdata,
					'message' => 'Login successfully.'
				);
				return $this->output
						->set_status_header('200')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
			}else{
				$userdata = array(
					'messege' => 'Email or password not match.' 
				);
				return $this->output
						->set_status_header('401')
						->set_content_type('application/json')
						->set_output(json_encode( $userdata ));
			}
			

        }else{
			$userdata = array(
				'messege' => 'Please enter email and password.' 
			);
			return $this->output
					->set_status_header('400')
					->set_content_type('application/json')
					->set_output(json_encode( $userdata ));
		}
		
    //    print_r($key);
    }

	public function forgotpassword()
    {
		$email = $this->input->post('email');
		
		$this->db->where('email', $email);
		$query  = $this->db->get('users');
		$userdata = $query->result_array();
		
		$num_rows=$query->num_rows();

		if($num_rows > 0){
			$otp = mt_rand(1000, 9999);
			$data = array(
				'email_otp' => $otp,
			);
			$this->db->where('id', $userdata[0]['id']);
			$this->db->update('users',$data);
			$this->email->from('aanviinfotec@gmail.com', 'Aakash');
			$this->email->to($email);
			$this->email->subject('Email Test');
			$this->email->message('Testing the email class.');
			print_r($this->email->send());
			$this->email->send();
			$userdata = array(
				'messege' => 'Send otp to email successfully.' 
			);
			return $this->output
					->set_status_header('200')
					->set_content_type('application/json')
					->set_output(json_encode( $userdata ));
		}else{
			$userdata = array(
				'messege' => 'Please enter valid email.' 
			);
			return $this->output
					->set_status_header('404')
					->set_content_type('application/json')
					->set_output(json_encode( $userdata ));
		}
	}

	public function verifyOtp(){
		$email = $this->input->post('email');
		$otp = $this->input->post('otp');
		
		$this->db->where('email', $email);
		$query  = $this->db->get('users');
		$userdata = $query->result_array();
		
		$num_rows=$query->num_rows();
		if($num_rows > 0){
			if ($userdata[0]['email_otp'] != $otp) {
				$data = array(
					'messege' => 'Invalid OTP.' 
				);
				return $this->output
						->set_status_header('404')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
				// return response()->json(['error' => 'Invalid OTP.'], 401);
			}else{
				$data = array(
					'email_otp' => '',
				);
				$this->db->where('id', $userdata[0]['id']);
				$this->db->update('users',$data);
				$data = array(
					'messege' => 'OTP verified successfully.' 
				);
				return $this->output
						->set_status_header('200')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
			}
		}else{
			$data = array(
				'messege' => 'Please enter valid email.' 
			);
			return $this->output
					->set_status_header('404')
					->set_content_type('application/json')
					->set_output(json_encode( $data ));
		}
		

	}
	public function newpassword(){
		$email = $this->input->post('email');
		$newpassword = $this->input->post('newpassword');
		$this->db->where('email', $email);
		$query  = $this->db->get('users');
		$userdata = $query->result_array();
		
		$num_rows=$query->num_rows();
		if($num_rows > 0){
			$data = array(
					'password' => md5($newpassword),
				);
				$this->db->where('id', $userdata[0]['id']);
				$this->db->update('users',$data);
				$data = array(
					'messege' => 'New password set successfully.' 
				);
				return $this->output
						->set_status_header('200')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
		}else{
			$data = array(
				'messege' => 'Invalid User.' 
			);
			return $this->output
					->set_status_header('401')
					->set_content_type('application/json')
					->set_output(json_encode( $data ));
		}
	}
	public function checkAuth($authentication){
		$authentication = explode(' ',$authentication);
		$this->db->where('api_token', $authentication[1]);
		$query  = $this->db->get('users');
		$userdata = $query->result_array();
		
		$num_rows=$query->num_rows();
		if($num_rows > 0){
			return true;
		}else{
			return false;
		}
	}
	public function productlist(){
		$authentication = $this->input->get_request_header('Authorization');
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth){
			$this->db->select('name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
			$query  = $this->db->get('product');
			$productlist = $query->result_array();
			
			$num_rows=$query->num_rows();
			$data = array(
					'status' => 200,
					'data' =>  $productlist
				);
			return $this->output
						->set_status_header('200')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
		}else{
			$data = array(
				'status' => 401,
				'messege' => 'Invalid User.' 
			);
			return $this->output
					->set_status_header('401')
					->set_content_type('application/json')
					->set_output(json_encode( $data ));
		}
		
	}
	public function scan_product(){
		$authentication = $this->input->get_request_header('Authorization');
		$barcode_code = $this->input->post('barcode_code');
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth){
			$this->db->where('barcode_code', $barcode_code);
			$this->db->select('name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
			$query  = $this->db->get('product');
			$productdetails = $query->result_array();
			$num_rows=$query->num_rows();
			if($num_rows > 0){
				$data = array(
					'status' => 200,
					'data' =>  $productdetails[0]
				);
				return $this->output
						->set_status_header('200')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
			}else{
				$data = array(
					'status' => 404,
					'message' =>  'Product not found.'
				);
				return $this->output
						->set_status_header('404')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
			}
			
		}else{
			$data = array(
				'status' => 401,
				'messege' => 'Invalid User.' 
			);
			return $this->output
					->set_status_header('401')
					->set_content_type('application/json')
					->set_output(json_encode( $data ));
		}
	}
	public function productdetails(){
		$authentication = $this->input->get_request_header('Authorization');
		$product_id = $this->input->post('product_id');
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth){
			$this->db->where('id', $product_id);
			$this->db->select('name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
			$query  = $this->db->get('product');
			$productdetails = $query->result_array();
			
			$data = array(
					'status' => 200,
					'data' =>  $productdetails[0]
				);
			return $this->output
						->set_status_header('200')
						->set_content_type('application/json')
						->set_output(json_encode( $data ));
		}else{
			$data = array(
				'status' => 401,
				'messege' => 'Invalid User.' 
			);
			return $this->output
					->set_status_header('401')
					->set_content_type('application/json')
					->set_output(json_encode( $data ));
		}
		
	}
	public function status_update(){
		$authentication = $this->input->get_request_header('Authorization');
		$product_id = $this->input->post('product_id');
		$prickup_by = $this->input->post('prickup_by');
		$pickup_location = $this->input->post('pickup_location');
		$drop_location = $this->input->post('drop_location');
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth){

		}else{
			$data = array(
				'status' => 401,
				'messege' => 'Invalid User.' 
			);
			return $this->output
					->set_status_header('401')
					->set_content_type('application/json')
					->set_output(json_encode( $data ));
		}
	}
    
}
