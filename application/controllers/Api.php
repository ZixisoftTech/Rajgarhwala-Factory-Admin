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
		 $this->load->helper(array('form', 'url'));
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
			$data = array(
				'status' => true,
				'data' => $userdata
			);
			return $data;
		}else{
			$data = array(
				'status' => false
			);
			return $data;
		}
	}
	public function productlist(){
		$authentication = $this->input->get_request_header('Authorization');
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth['status']){
			$productinstocklist = '';
			$productoutstocklist = '';
			// if($checkAuth['data'][0]['role'] == 'factory'){
				if($checkAuth['data'][0]['role'] == 'delivery'){
					
					$this->db->select('*');
					// $this->db->where('user_id',$checkAuth['data'][0]['id']);
					$this->db->where('stock_status','pickup');
					$instock_status  = $this->db->get('stock_status');
					$instock_statusarray = $instock_status->result_array();
					
					$instock_arr = array_column($instock_statusarray,"product_code");
					$this->db->select('id,name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
					$this->db->where_in('product_code',$instock_arr);
					$query  = $this->db->get('product');
					$productinstocklist = $query->result_array();
					$num_rows=$query->num_rows();

					$this->db->select('product_code');
					$this->db->where('user_id',$checkAuth['data'][0]['id']);
					$this->db->where('stock_status','drop');
					$outstock_status  = $this->db->get('stock_status');
					$outstock_statusarray = $outstock_status->result_array();
					$outstock_arr = array_column($outstock_statusarray,"product_code");
					if(!empty($outstock_arr)){
						$this->db->select('id,name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
						$this->db->where_in('product_code',$outstock_arr);
						$outquery  = $this->db->get('product');
						$productoutstocklist = $outquery->result_array();
						$num_rows=$query->num_rows();
					}else{
						$productoutstocklist = [];
					}
				}else{
					$this->db->select('product_code');
					$this->db->where('user_id',$checkAuth['data'][0]['id']);
					$this->db->where('stock_status','instock');
					$instock_status  = $this->db->get('stock_status');
					$instock_statusarray = $instock_status->result_array();
					$instock_arr = array_column($instock_statusarray,"product_code");
					$this->db->select('id,name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
					$this->db->where_in('product_code',$instock_arr);
					$query  = $this->db->get('product');
					$productinstocklist = $query->result_array();
					$num_rows=$query->num_rows();

					$this->db->select('product_code');
					$this->db->where('user_id',$checkAuth['data'][0]['id']);
					$this->db->where('stock_status','outstock');
					$outstock_status  = $this->db->get('stock_status');
					$outstock_statusarray = $outstock_status->result_array();
					$outstock_arr = array_column($outstock_statusarray,"product_code");
					if(!empty($outstock_arr)){
						$this->db->select('id,name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
						$this->db->where_in('product_code',$outstock_arr);
						$outquery  = $this->db->get('product');
						$productoutstocklist = $outquery->result_array();
						$num_rows=$query->num_rows();
					}else{
						$productoutstocklist = [];
					}
				}
				
				// foreach($productinstocklist as $productinstocklistval){
				// 	print_r($productinstocklistval);
				// 	die();
				// 	$productinstocklistval['back_img_url'] = base_url('uploads/').$productinstocklistval['back_img'];
				// 	$productinstocklistval['front_img_url'] = base_url('uploads/').$productinstocklistval['front_img'];
				// 	$productinstocklistval['left_img_url'] = base_url('uploads/').$productinstocklistval['left_img'];
				// 	$productinstocklistval['right_img_url'] = base_url('uploads/').$productinstocklistval['right_img'];
				// }

					
				// foreach($productoutstocklist as $productoutstocklistval){
				// 	$productoutstocklistval['back_img_url'] = base_url('uploads/').$productoutstocklistval['back_img'];
				// 	$productoutstocklistval['front_img_url'] = base_url('uploads/').$productoutstocklistval['front_img'];
				// 	$productoutstocklistval['left_img_url'] = base_url('uploads/').$productoutstocklistval['left_img'];
				// 	$productoutstocklistval['right_img_url'] = base_url('uploads/').$productoutstocklistval['right_img'];
				// }
			// }elseif ($checkAuth['data'][0]['role'] == 'delivery'){

			// }
			
			$data = array(
					'status' => 200,
					'in_stock' =>  $productinstocklist,
					'out_stock' =>  $productoutstocklist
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
	public function user_data(){
		$this->db->where('role !=', 'admin');
		$this->db->where('role', 'factory');
		 $this->db->select('id,name,email,role,phone');
		$factoryquery = $this->db->get('users');
		$userfactorydata = $factoryquery->result_array();

		$this->db->where('role =', 'admin');
		// $this->db->where('role', 'factory');
		 $this->db->select('id,name,email,role,phone');
		$factoryquery = $this->db->get('users');
		$useradmindata = $factoryquery->result_array();

		$this->db->where('role !=', 'admin');
		$this->db->where('role', 'delivery');
		 $this->db->select('id,name,email,role,phone');
		$deliveryquery = $this->db->get('users');
		$userdeliverydata = $deliveryquery->result_array();

		$this->db->where('role !=', 'admin');
		$this->db->where('role', 'showroom');
		 $this->db->select('id,name,email,role,phone');
		$showroomquery = $this->db->get('users');
		$usershowroomdata = $showroomquery->result_array();
		$data = array(
				'status' => 200,
				'admin_data' =>  $useradmindata,
				'factory_data' =>  $userfactorydata,
				'delivery_data' =>  $userdeliverydata,
				'showroom_data' =>  $usershowroomdata
			);
		return $this->output
					->set_status_header('200')
					->set_content_type('application/json')
					->set_output(json_encode( $data ));
	}
	public function scan_product(){
		$authentication = $this->input->get_request_header('Authorization');
		$barcode_code = $this->input->post('barcode_code');
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth['status']){
			$this->db->where('barcode_code', $barcode_code);
			$this->db->select('id,name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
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
	public function producthostory(){
		$authentication = $this->input->get_request_header('Authorization');
		$product_id = $this->input->post('product_id');
		
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth['status']){
			if($checkAuth['data'][0]['role'] == 'delivery'){
				$this->db->where('ph.user_id', $checkAuth['data'][0]['id']);
				// $this->db->where('ph.product_id', $product_id);
				// $this->db->where('ph.pickup_location', $checkAuth['data'][0]['role']);
				// $this->db->or_where('ph.drop_location', $checkAuth['data'][0]['role']);
				$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
				$this->db->from('product_history ph');
				$this->db->join('product p', 'ph.product_id = p.product_code', 'left');  // Join users table
				$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
				$query  = $this->db->get();
				// $this->db->where('pickup_location', $checkAuth['data'][0]['role']);
				// $query  = $this->db->get('product_history');
				$product_history = $query->result_array();
				$product_history = $product_history;
			}else{
			
				// $this->db->where('ph.product_id', $product_id);
				$this->db->where('ph.pickup_location', $checkAuth['data'][0]['role']);
				$this->db->or_where('ph.drop_location', $checkAuth['data'][0]['role']);
				$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
				$this->db->from('product_history ph');
				$this->db->join('product p', 'ph.product_id = p.product_code', 'left');  // Join users table
				$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
				$query  = $this->db->get();
				// $this->db->where('pickup_location', $checkAuth['data'][0]['role']);
				// $query  = $this->db->get('product_history');
				$product_history = $query->result_array();

				// $this->db->where('ph.product_id', $product_id);
				$this->db->where('ph.drop_location', $checkAuth['data'][0]['role']);
				$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
				$this->db->from('product_history ph');
				$this->db->join('product p', 'ph.product_id = p.product_code', 'left');  // Join users table
				$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
				$query  = $this->db->get();
				// $this->db->where('pickup_location', $checkAuth['data'][0]['role']);
				// $query  = $this->db->get('product_history');
				$productdrop_history = $query->result_array();

				$add_attributes = array_merge($product_history, $productdrop_history);
			
				$product_history = $add_attributes;
			}
			foreach($product_history as $key => $product_historyval){
				$product_history[$key]['back_img'] = (!empty($product_historyval['back_img']))?base_url('uploads/').$product_historyval['back_img']:'';
				$product_history[$key]['front_img'] = (!empty($product_historyval['front_img']))?base_url('uploads/').$product_historyval['front_img']:'';
				$product_history[$key]['left_img'] = (!empty($product_historyval['left_img']))?base_url('uploads/').$product_historyval['left_img']:'';
				$product_history[$key]['right_img'] = (!empty($product_historyval['right_img']))?base_url('uploads/').$product_historyval['right_img']:'';
			}

			$data = array(
					'status' => 200,
					'data' =>  $product_history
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
	public function productdetails(){
		$authentication = $this->input->get_request_header('Authorization');
		$product_id = $this->input->post('product_id');
		
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth['status']){
			$this->db->where('product_code', $product_id);
			$this->db->select('id,name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
			$query  = $this->db->get('product');
			$productdetails = $query->row_array();
			
			$this->db->where('product_id', $productdetails['product_code']);
			$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
			// $this->db->select('ph.*');
			$this->db->from('product_history ph');
			$this->db->join('product p', 'ph.product_id = p.product_code', 'left');  // Join users table
			$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
			$product_historyquery  = $this->db->get();
			// 
			// $query  = $this->db->get('product_history'); 
			$product_history = $product_historyquery->result_array();
			foreach($product_history as $key => $product_historyval){
				$product_history[$key]['front_img'] = (!empty($product_historyval['front_img']))?base_url('uploads/').$product_historyval['back_img']:'';
				$product_history[$key]['back_img'] = (!empty($product_historyval['back_img']))?base_url('uploads/').$product_historyval['front_img']:'';
				$product_history[$key]['left_img'] = (!empty($product_historyval['left_img']))?base_url('uploads/').$product_historyval['left_img']:'';
				$product_history[$key]['right_img'] = (!empty($product_historyval['right_img']))?base_url('uploads/').$product_historyval['right_img']:'';
				
			}
			
			$productdetails['product_history'] = $product_history;
			
			$data = array(
					'status' => 200,
					'data' =>  $productdetails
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

	public function productdetails(){
		$authentication = $this->input->get_request_header('Authorization');
		$product_id = $this->input->post('product_id');
		
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth['status']){
			$this->db->where('product_code', $product_id);
			$this->db->select('id,name, product_code, barcode_code, product_cat, product_img, product_details, product_type');
			$query  = $this->db->get('product');
			$productdetails = $query->row_array();
			
			$this->db->where('product_id', $productdetails['product_code']);
			$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
			// $this->db->select('ph.*');
			$this->db->from('product_history ph');
			$this->db->join('product p', 'ph.product_id = p.product_code', 'left');  // Join users table
			$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
			$product_historyquery  = $this->db->get();
			// 
			// $query  = $this->db->get('product_history'); 
			$product_history = $product_historyquery->result_array();
			foreach($product_history as $key => $product_historyval){
				$product_history[$key]['front_img'] = (!empty($product_historyval['front_img']))?base_url('uploads/').$product_historyval['back_img']:'';
				$product_history[$key]['back_img'] = (!empty($product_historyval['back_img']))?base_url('uploads/').$product_historyval['front_img']:'';
				$product_history[$key]['left_img'] = (!empty($product_historyval['left_img']))?base_url('uploads/').$product_historyval['left_img']:'';
				$product_history[$key]['right_img'] = (!empty($product_historyval['right_img']))?base_url('uploads/').$product_historyval['right_img']:'';
				
			}
			
			$productdetails['product_history'] = $product_history;
			
			$data = array(
					'status' => 200,
					'data' =>  $productdetails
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
	
	public function imageupload() {
		$config['upload_path']   = './uploads/'; // Define the upload directory
		$config['allowed_types'] = 'jpg|png|jpeg|gif'; // Allowed file types
		$config['max_size']      = 2048; // Max file size (in KB)
		$config['encrypt_name']  = TRUE; // Encrypt file name for security
	
		// Load the upload library
		$this->load->library('upload', $config);
	
		// Ensure the upload directory exists
		if (!is_dir($config['upload_path'])) {
			mkdir($config['upload_path'], 0777, true);
		}
	
		if (!$this->upload->do_upload('userfile')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$imageFileName = $uploadData['file_name'];
	
			
		}
	}
	public function addStocknew(){
		$config['upload_path']   = './uploads/'; // Define the upload directory
		$config['allowed_types'] = 'jpg|png|jpeg|gif'; // Allowed file types
		$config['max_size']      = 2048; // Max file size (in KB)
		$config['encrypt_name']  = TRUE; // Encrypt file name for security
	
		// Load the upload library
		$this->load->library('upload', $config);
	
		// Ensure the upload directory exists
		if (!is_dir($config['upload_path'])) {
			mkdir($config['upload_path'], 0777, true);
		}
	
		if (!$this->upload->do_upload('front_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$front_img = $uploadData['file_name'];
			
		}

		
		if (!$this->upload->do_upload('back_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$back_img = $uploadData['file_name'];
			
		}

		if (!$this->upload->do_upload('left_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$left_img = $uploadData['file_name'];
			
		}

		if (!$this->upload->do_upload('right_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$right_img = $uploadData['file_name'];
			
		}
	}
	public function addStock(){
		$authentication = $this->input->get_request_header('Authorization');
		
		$checkAuth = $this->checkAuth($authentication);
		if($checkAuth['status']){
			$config['upload_path']   = './uploads/'; // Define the upload directory
		$config['allowed_types'] = 'jpg|png|jpeg|gif'; // Allowed file types
		$config['max_size']      = 2048; // Max file size (in KB)
		$config['encrypt_name']  = TRUE; // Encrypt file name for security
	
		// Load the upload library
		$this->load->library('upload', $config);
	
		// Ensure the upload directory exists
		if (!is_dir($config['upload_path'])) {
			mkdir($config['upload_path'], 0777, true);
		}
	
		if (!$this->upload->do_upload('front_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$front_img = $uploadData['file_name'];
			
		}

		
		if (!$this->upload->do_upload('back_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$back_img = $uploadData['file_name'];
			
		}

		if (!$this->upload->do_upload('left_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$left_img = $uploadData['file_name'];
			
		}

		if (!$this->upload->do_upload('right_img')) {
			// If upload fails, return the error message
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			// If upload succeeds, get uploaded file info
			$uploadData = $this->upload->data();
			$right_img = $uploadData['file_name'];
			
		}
			$product_id = $this->input->post('product_unique_id');
			$barcode_code = $this->input->post('barcode_code');
			// $prickup_by = $this->input->post('prickup_by');
			// $pickup_location = $this->input->post('pickup_location');
			// $drop_location = $this->input->post('drop_location');
			// $receive_by = $this->input->post('receive_by');
			$front_img = $front_img;
			$back_img = $back_img;
			$left_img = $left_img;
			$right_img = $right_img;
			// $reason = $this->input->post('reason');
			$user_id = $checkAuth['data'][0]['id'];
			if($this->input->post('product_type') === 'readymade'){
					$data = array(
					'product_code' => $product_id,
					'barcode_code' => $barcode_code
				);
					$this->db->insert('product',$data);
					$product_title = 'Created By '. $checkAuth['data'][0]['name'];
				$data = array(
					'pickup_location' => $checkAuth['data'][0]['role'],
					'product_id' => $product_id,
					'front_img' => $front_img,
					'back_img' => $back_img,
					'left_img' => $left_img,
					'title' => $product_title;
					'right_img' => $right_img,
					'user_id' => $user_id
				);
				$this->db->insert('product_history',$data);
				$stockdata = array(
					'user_id' => $user_id,
					'stock_status' => 'instock',
					'product_code' => $product_id
				);
				$this->db->insert('stock_status',$stockdata);
				$data = array(
						'status' => 200,
						'messege' => 'product added.' 
					);
					return $this->output
							->set_status_header('200')
							->set_content_type('application/json')
							->set_output(json_encode( $data ));
			}else{
				$this->db->where('product_code', $product_id);
				$query  = $this->db->get('product');
				$product = $query->result_array();
				$num_rows=$query->num_rows();
				if ($num_rows > 0) {
					$data = array(
						'product_code' => $product_id,
						'barcode_code' => $barcode_code
					);
					$this->db->where('product_code', $product_id);
						$this->db->update('product',$data);
					$data = array(
						'pickup_location' => $checkAuth['data'][0]['role'],
						'product_id' => $product_id,
						'front_img' => $front_img,
						'back_img' => $back_img,
						'left_img' => $left_img,
						'right_img' => $right_img,
						'user_id' => $user_id
					);
					$this->db->insert('product_history',$data);
					$stockdata = array(
						'user_id' => $user_id,
						'stock_status' => 'instock',
						'product_code' => $product_id
					);
					$this->db->insert('stock_status',$stockdata);
					$data = array(
						'status' => 200,
						'messege' => 'product added.' 
					);
					return $this->output
							->set_status_header('200')
							->set_content_type('application/json')
							->set_output(json_encode( $data ));
				}else{
					$data = array(
						'status' => 404,
						'messege' => 'No product found.' 
					);
					return $this->output
							->set_status_header('404')
							->set_content_type('application/json')
							->set_output(json_encode( $data ));
						}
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
	public function status_update(){
		$authentication = $this->input->get_request_header('Authorization');
		
		$checkAuth = $this->checkAuth($authentication);
		echo $checkAuth;
				die();
		if($checkAuth['status']){
			$config['upload_path']   = './uploads/'; // Define the upload directory
			$config['allowed_types'] = 'jpg|png|jpeg|gif'; // Allowed file types
			$config['max_size']      = 2048; // Max file size (in KB)
			$config['encrypt_name']  = TRUE; // Encrypt file name for security
		
			// Load the upload library
			$this->load->library('upload', $config);
		
			// Ensure the upload directory exists
			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, true);
			}
		
			if (!$this->upload->do_upload('front_img')) {
				// If upload fails, return the error message
				echo json_encode(['error' => $this->upload->display_errors()]);
			} else {
				// If upload succeeds, get uploaded file info
				$uploadData = $this->upload->data();
				$front_img = $uploadData['file_name'];
				
			}
	
			
			if (!$this->upload->do_upload('back_img')) {
				// If upload fails, return the error message
				echo json_encode(['error' => $this->upload->display_errors()]);
			} else {
				// If upload succeeds, get uploaded file info
				$uploadData = $this->upload->data();
				$back_img = $uploadData['file_name'];
				
			}
	
			if (!$this->upload->do_upload('left_img')) {
				// If upload fails, return the error message
				echo json_encode(['error' => $this->upload->display_errors()]);
			} else {
				// If upload succeeds, get uploaded file info
				$uploadData = $this->upload->data();
				$left_img = $uploadData['file_name'];
				
			}
	
			if (!$this->upload->do_upload('right_img')) {
				// If upload fails, return the error message
				echo json_encode(['error' => $this->upload->display_errors()]);
			} else {
				// If upload succeeds, get uploaded file info
				$uploadData = $this->upload->data();
				$right_img = $uploadData['file_name'];
				
			}
			$product_id = $this->input->post('product_id');
			$barcode_code = $this->input->post('barcode_code');
			// $prickup_by = $this->input->post('prickup_by');
			$pickup_location = $this->input->post('pickup_location');
			$pickup_dropdown_value = $this->input->post('pickup_dropdown_value');
			$drop_dropdown_value = $this->input->post('drop_dropdown_value');
			$drop_location = $this->input->post('drop_location');
			// $receive_by = $this->input->post('receive_by');
			$front_img = $front_img;
			$back_img = $back_img;
			$left_img = $left_img;
			$right_img = $right_img;
			$reason = ($this->input->post('reason'))?$this->input->post('reason'):'';
			$user_id = $checkAuth['data'][0]['id'];
			if($this->input->post('delivery_status') == 'drop'){
				$stockdata = array(
					'stock_status' => 'drop'
				);
				
				$this->db->where('user_id', $user_id);
				$this->db->where('product_code', $product_id);
				$this->db->update('stock_status', $stockdata);

				$this->db->where('product_id', $product_id);
				$this->db->order_by('id', 'DESC');  // Order by latest entry (change 'id' to 'created_at' if available)
				$this->db->limit(1);  // Get only the latest row
				$productHistoryquery = $this->db->get('product_history');
				$productHistoryquerydata = $productHistoryquery->row_array();

				$this->db->where('role', $productHistoryquerydata['drop_location']);
				$showroomquery = $this->db->get('users');
				$userdata = $showroomquery->row_array();
				$stockdata = array(
					'user_id' => $userdata['id'],
					'stock_status' => 'instock',
					'product_code' => $product_id
				);
				$this->db->insert('stock_status',$stockdata);
				$product_title = 'Drop By '. $checkAuth['data'][0]['name'];
				
			}else{
				$product_title = 'Pickup By '. $checkAuth['data'][0]['name'];
				// $data = array(
				// 	'product_id' => $product_id,
				// 	'pickup_location' => $this->input->post('pickup_location'),
				// 	'drop_location' => $this->input->post('drop_location'),
				// 	'pickup_dropdown_value' => $pickup_dropdown_value,
				// 	'drop_dropdown_value' => $drop_dropdown_value,
				// 	'delivery_type' => $this->input->post('delivery_status'),
				// 	'title' => $product_title;
				// 	'front_img' => $front_img,
				// 	'back_img' => $back_img,
				// 	'left_img' => $left_img,
				// 	'right_img' => $right_img,
				// 	'reason' => $reason,
				// 	'user_id' => $user_id
				// );
				
				// $product_history= $this->db->insert('product_history',$data);
				$stockdata = array(
					'user_id' => $user_id,
					'stock_status' => 'pickup',
					'product_code' => $product_id
				);
				$stock = $this->db->insert('stock_status',$stockdata);
				// print_r($stock);
				// die();
				$this->db->where('role', $pickup_location);
				$showroomquery = $this->db->get('users');
				$userdata = $showroomquery->row_array();
				$outstockdata = array(
					'stock_status' => 'outstock'
				);
				$this->db->where('user_id', $userdata['id']);
				$this->db->where('product_code', $product_id);
				$this->db->update('stock_status', $outstockdata);
				// print_r($product_history);
			}
			$data = array(
				'product_id' => $product_id,
				'pickup_location' => $this->input->post('pickup_location'),
				'drop_location' => $this->input->post('drop_location'),
				'pickup_dropdown_value' => $pickup_dropdown_value,
				'drop_dropdown_value' => $drop_dropdown_value,
				'delivery_type' => $this->input->post('delivery_status'),
				'title' => $product_title;
				'front_img' => $front_img,
				'back_img' => $back_img,
				'left_img' => $left_img,
				'right_img' => $right_img,
				'reason' => $reason,
				'user_id' => $user_id
			);
			
			$product_history= $this->db->insert('product_history',$data);
			$data = array(
				'status' => 200,
				'messege' => 'Stock Status Update.' 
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
    
}
