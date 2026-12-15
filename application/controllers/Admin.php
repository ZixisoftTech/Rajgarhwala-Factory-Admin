<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\IOFactory;

class Admin extends CI_Controller
{
	public $benchmark; // Declare the property to avoid dynamic assignment.
	public $hooks; // Declare the property to avoid dynamic assignment.
	public $config; // Declare the property explicitly.
	public $log; // Declare the property explicitly.
	public $utf8; // Declare the property explicitly.
	public $uri; // Declare the property explicitly.
	public $router; // Declare the property explicitly.
	public function __construct()
	{
		parent::__construct();
		$this->load->library('email');
		$this->load->database();
		$this->load->library('session');
		$this->load->helper('url');
		$openMethods = ['scan_qr_api'];

		if (!in_array($this->router->fetch_method(), $openMethods)) {
			if (!$this->session->userdata('id')) {
				redirect(base_url());
			}
		}
	}

	public function employee()
	{
		if ($this->session->userdata('role') != 'superadmin') {
			redirect(base_url('admin/add_product'));
		}
		$query = $this->db->get('users');
		$userdata = $query->result_array();
		$num_rows = $query->num_rows();
		$data['user'] = $userdata;
		// $this->load->view('admin_deshktop',$data);

		// $data['css'] = array(
		// );
		// $data['js'] = array(
		// );
		$this->load->view('web/header', $data);
		$this->load->view('web/employee/list', $data);
		$this->load->view('web/footer', $data);
	}


	public function index()
	{
		$data['js'] = array(
			'assets/js/employee.js'
		);
		$data['css'] = array(
			'assets/css/employee.css'
		);
		$data['uid'] = '';
		$data['process'] = 'register';
		$this->load->view('web/header', $data);
		$this->load->view('web/employee/add', $data);
		$this->load->view('web/footer', $data);
	}

	public function add()
	{
		$data['js'] = array(
			'assets/js/employee.js'
		);
		$data['css'] = array(
			'assets/css/employee.css'
		);
		$data['uid'] = '';
		$data['process'] = 'register';
		$this->load->view('web/header', $data);
		$this->load->view('web/employee/add', $data);
		$this->load->view('web/footer', $data);
	}
	public function add_user()
	{
		$role = $this->input->post('role');
		$name = $this->input->post('name');
		$email = $this->input->post('email');
		$number = $this->input->post('number');
		$password = $this->input->post('password');
		$userdata = array(
			'role' => $role,
			'name' => $name,
			'email' => $email,
			'phone' => $number,
			'password' => md5($password)
		);
		$this->db->insert('users', $userdata);
		$type = 0;
		$msg = "Employee Added successfully.";
		$msg = get_message($msg, $type);
		$this->session->set_flashdata('message', $msg);
		redirect(base_url('admin/employee'));
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('users');

		$type = 0;
		$msg = "Employee deleted successfully.";
		$msg = get_message($msg, $type);
		$this->session->set_flashdata('message', $msg);
		redirect('/admin/employee', 'location');

	}
	public function update($id)
	{
		$role = $this->input->post('role');
		$name = $this->input->post('name');
		$email = $this->input->post('email');
		$number = $this->input->post('number');
		$password = $this->input->post('update_pass');
		$old_pass = $this->input->post('hidden_pass');
		if ($this->input->post('update_pass') != '' && $this->input->post('update_cpass') != '') {
			if ($this->input->post('hidden_pass') != $this->input->post('update_pass')) {
				$data['password'] = $password;
			}
		} else {

			$data['password'] = $old_pass;
		}
		$userdata = array(
			'role' => $role,
			'name' => $name,
			'email' => $email,
			'phone' => $number,
			'password' => md5($password)
		);
		$this->db->where('id', $id);
		$this->db->update('users', $userdata);
		$type = 0;
		$msg = "Employee updated successfully.";
		$msg = get_message($msg, $type);
		$this->session->set_flashdata('message', $msg);
		redirect('/admin/employee');

	}
	public function get_product_history()
	{
		$product_id = $this->input->post('product_id');

		$this->db->where('product_id', $product_id);
		$this->db->select('ph.*, u.name as username, u.email as useremail');
		$this->db->from('product_history ph');
		$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
		$query = $this->db->get();
		$product_historydata = $query->result_array();
		if ($product_historydata) {
			foreach ($product_historydata as $key => $val) {
				$this->db->where('product_code', $product_id);
				$this->db->where('user_id', $val['user_id']);
				$instock_status = $this->db->get('stock_status');
				$instock_statusarray = $instock_status->row_array();
				$product_historydata[$key]['bill_no'] = @$instock_statusarray['bill_no'] ? @$instock_statusarray['bill_no'] : '';

				$check_assign = explode(' ', $val['title']);
				$product_historydata[$key]['delivery_boy'] = '';
				if ($check_assign[0] == 'Assign') {
					$this->db->where('product_code', $product_id);
					$this->db->select('u.name as delivery_boy');
					$this->db->from('assigned_product ap');
					$this->db->join('users u', 'ap.user_id = u.id', 'left');
					$assignedquery = $this->db->get();
					$assigneddata = $assignedquery->row_array();
					$product_historydata[$key]['delivery_boy'] = $assigneddata ? $assigneddata['delivery_boy'] : '';
				}
			}
		}
		$data = array(
			'status' => 200,
			'data' => $product_historydata,
			'message' => 'User Added successfully.'
		);
		echo json_encode($data);
	}

	public function get_product_details()
	{
		$product_id = $this->input->post('product_id');

		$this->db->where('barcode_code', $product_id);
		$this->db->select('*');
		$this->db->from('product');
		$query = $this->db->get();
		$product_data = $query->row_array();

		$html = '';
		$date_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'product_date', 'view');
		if ($date_per == 1) {
			$production_date = '';
			if ($product_data['production_date'] != '0000-00-00') {
				$production_date = date('d-m-Y', strtotime($product_data['production_date']));
			}
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Production Date:</strong></div>
                <div class="col-8" id="product_name">' . $production_date . '</div>
            </div>';
		}
		$name_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'product_name', 'view');
		if ($name_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Name:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['name'] . '</div>
            </div>';
		}
		$code_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'code', 'view');
		if ($code_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Code:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['product_code'] . '</div>
            </div>';
		}
		$size_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'size', 'view');
		if ($size_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Size:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['product_size'] . '</div>
            </div>';
		}
		$type_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'type', 'view');
		if ($type_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Type:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['type'] . '</div>
            </div>';
		}
		$qty_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'qty', 'view');
		if ($qty_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Quantity:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['product_qty'] . '</div>
            </div>';
		}
		$prt_qty_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'prt_qty', 'view');
		if ($prt_qty_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Parts Quantity:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['product_parts_qty'] . '</div>
            </div>';
		}
		$cs_no_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'cs_no', 'view');
		if ($cs_no_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>CS No:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['cs_no'] . '</div>
            </div>';
		}
		$barcode_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'barcode', 'view');
		if ($barcode_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Barcode:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['barcode_code'] . '</div>
            </div>';
		}
		// $zero_one_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'zero_one', 'view');
		// if($zero_one_per == 1){
		// 	$html .= '<div class="row mb-2">
		//         <div class="col-4 font-weight-bold"><strong>Name:</strong></div>
		//         <div class="col-8" id="product_name">'. $product_data['name'].'</div>
		//     </div>';
		// }
		$mrp_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'mrp', 'view');
		if ($mrp_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>MRP:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['mrp'] . '</div>
            </div>';

			// Fetch price tags securely using the CRM database connection
			$base_price = (float) $product_data['mrp'];
			$discount = 0;
			$new_percentage = 0;

			$crm_db = $this->load->database('factory_new_crm', TRUE);
			if ($crm_db && $crm_db->conn_id) {
				$crm_db->select('discount, new_price_percentage');
				$crm_db->where('product_id', $product_data['id']);
				$price_tag_query = $crm_db->get('price_tags');

				if ($price_tag_query) { // Avoid fatal error if query fails
					$price_tag_data = $price_tag_query->row_array();
					$discount = isset($price_tag_data['discount']) ? (float) $price_tag_data['discount'] : 0;
					$new_percentage = isset($price_tag_data['new_price_percentage']) ? (float) $price_tag_data['new_price_percentage'] : 0;
				}
				$crm_db->close();
			}

			$final_price = $base_price;
			if ($base_price > 0 && $new_percentage > 0) {
				$final_price = $base_price + ($base_price * $new_percentage / 100);
			}
			$html .= '<div class="row mb-2">
	                <div class="col-4 font-weight-bold"><strong>New Price:</strong></div>
	                <div class="col-8" id="new_price">' . number_format($final_price, 2) . '</div>
	            </div>';
		}
		$make_per = $this->Commonmodel->check_permission($this->session->userdata('id'), 'make', 'view');
		if ($make_per == 1) {
			$html .= '<div class="row mb-2">
                <div class="col-4 font-weight-bold"><strong>Make:</strong></div>
                <div class="col-8" id="product_name">' . $product_data['make'] . '</div>
            </div>';
		}
		$data = array(
			'status' => 200,
			'data' => $html,
			'message' => 'Get product details successfully.'
		);
		echo json_encode($data);
	}

	public function edit($id)
	{
		$this->db->where('id', $id);
		$query = $this->db->get('users');
		$userdata = $query->row_array();
		$num_rows = $query->num_rows();

		$data['user_data'] = $userdata;

		$data['js'] = array(
			'assets/js/employee.js'
		);
		$data['css'] = array(
			'assets/css/employee.css'
		);
		$data['uid'] = $id;
		// $data['process'] = 'register';
		$this->load->view('web/header', $data);
		$this->load->view('web/employee/add', $data);
		$this->load->view('web/footer', $data);
	}

	public function product_list()
	{
		// // $query  = $this->db->get('product');
		// // $productdata = $query->result_array();
		// // $num_rows=$query->num_rows();
		// $this->db->order_by('created_at', 'DESC'); // or 'DESC' for descending order
		// // $this->db->limit(10);
		// $query  = $this->db->get('product'); 
		// $productdata = $query->result_array();
		// $num_rows = $query->num_rows();
		// foreach($productdata as $key => $productdataval){
		// 	$this->db->where('product_id', $productdataval['barcode_code']);

		// 	$this->db->select('ph.*, u.name as user_name, u.email as useremail');
		// 	$this->db->from('product_history ph');
		// 	$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
		// 	$this->db->order_by('ph.id', 'DESC');  // Order by latest entry (change 'id' to 'created_at' if available)
		// 	$this->db->limit(1);  // Get only the latest row
		// 	$latest_historyquery  = $this->db->get();
		// 	$latest_historydata = $latest_historyquery->row_array();
		// 	$num_rows=$latest_historyquery->num_rows();
		// 	$productdata[$key]['pickup_location'] = (!empty($latest_historydata['pickup_location']))?$latest_historydata['pickup_location']:'';
		// 	$productdata[$key]['drop_location'] = (!empty($latest_historydata['drop_location']))?$latest_historydata['drop_location']:'';
		// 	$productdata[$key]['user_name'] = (!empty($latest_historydata['user_name']))?$latest_historydata['user_name']:'';
		// 	$productdata[$key]['front_img'] = (!empty($latest_historydata['front_img']))?$latest_historydata['front_img']:'';
		// 	$this->db->where('product_id', $productdataval['barcode_code']);
		// 	$query  = $this->db->get('product_history');
		// 	$product_historydata = $query->result_array();
		// 	$num_rows=$query->num_rows();

		// $this->db->where('product_code', $productdataval['barcode_code']);
		// 	$num_rows=$query->num_rows();
		// }

		$data['list_for'] = 'product';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users');
		$users = $users->result_array();
		//echo '<pre>'; print_r($this->db->last_query()); exit;
		$data['users'] = $users;
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function get_product_list()
	{
		$page = $this->input->post('page') ?? 1;
		//echo '<pre>'; print_r($this->input->post()); exit;
		$limit = 20;
		$offset = ($page - 1) * $limit;
		$searchValue = $this->input->post('search');
		$list_for = $this->input->post('list_for');
		$f_date = $this->input->post('f_date');
		$t_date = $this->input->post('t_date');
		$p_type = $this->input->post('p_type');
		$c_location = $this->input->post('c_location');
		$c_by = $this->input->post('c_by');
		$total_records = 0;
		if ($list_for == 'product') {
			if ($c_location != '') {
				$this->db->start_cache();
				$this->db->from('product p');
				$this->db->join("
					(
						SELECT ph1.*
						FROM product_history ph1
						INNER JOIN (
							SELECT product_id, MAX(created_at) AS max_created_at
							FROM product_history
							GROUP BY product_id
						) ph2 ON ph1.product_id = ph2.product_id AND ph1.created_at = ph2.max_created_at
					) AS ph_last", 'ph_last.product_id = p.barcode_code', 'left');
				$this->db->where('p.is_deleted', 0);
				if (!empty($searchValue)) {
					$this->db->group_start();
					$this->db->like('p.name', $searchValue);
					$this->db->or_like('p.product_code', $searchValue);
					$this->db->or_like('p.barcode_code', $searchValue);
					$this->db->group_end();
				}
				if (!empty($p_type)) {
					$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
					$this->db->where('p.product_type', $type);
				}
				if (!empty($f_date) && !empty($t_date)) {
					$f_date = date('Y-m-d', strtotime($f_date));
					$t_date = date('Y-m-d', strtotime($t_date));
					$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
				}
				if (!empty($c_by)) {
					$this->db->where('p.created_by', $c_by);
				}
				$this->db->where("(CASE WHEN ph_last.drop_location IS NOT NULL AND ph_last.drop_location != '' THEN ph_last.drop_location ELSE ph_last.pickup_location END) = '$c_location'", NULL, FALSE);
				$this->db->where('p.import_status', 'active');
				$total_records = $this->db->count_all_results();
				$this->db->stop_cache();
				$this->db->select('p.*, ph_last.drop_location as current_location');
				$this->db->order_by('p.id', 'DESC');
				$this->db->limit($limit, $offset);
				$query = $this->db->get();
				$productdata = $query->result_array();
				$this->db->flush_cache();
			} else {
				$this->db->start_cache();
				$this->db->from('product');
				$this->db->where('is_deleted', 0);
				if (!empty($searchValue)) {
					$this->db->group_start();
					$this->db->like('name', $searchValue);
					$this->db->or_like('product_code', $searchValue);
					$this->db->or_like('barcode_code', $searchValue);
					$this->db->group_end();
				}
				if (!empty($p_type)) {
					$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
					$this->db->where('product_type', $type);
				}
				if (!empty($f_date) && !empty($t_date)) {
					$f_date = date('Y-m-d', strtotime($f_date));
					$t_date = date('Y-m-d', strtotime($t_date));
					$this->db->where("DATE(created_at) BETWEEN '$f_date' AND '$t_date'");
				}
				if (!empty($c_by)) {
					$this->db->where('created_by', $c_by);
				}
				$this->db->where('import_status', 'active');
				$total_records = $this->db->count_all_results();
				$this->db->stop_cache();
				$this->db->order_by('id', 'DESC');
				$this->db->limit($limit, $offset);
				$query = $this->db->get();
				$productdata = $query->result_array();
				$this->db->flush_cache();
			}
		} else if ($list_for == 'instock') {
			$user_ids_only = [];
			$this->db->select('id');
			if ($this->session->userdata('role') == 'showroom') {
				$this->db->where_in('role', ['showroom']);
			} else {
				$this->db->where_in('role', ['factory', 'admin', 'superadmin']);
			}
			$user_ids = $this->db->get('users')->result_array();
			if (!empty($user_ids)) {
				$user_ids_only = array_column($user_ids, 'id');
			}
			$this->db->start_cache();
			$this->db->from('product');
			$this->db->join('stock_status', 'stock_status.product_code = product.barcode_code', 'inner');
			$this->db->where('stock_status.stock_status', 'instock');
			if (!empty($user_ids_only)) {
				$this->db->where_in('stock_status.user_id', $user_ids_only);
			} else {
				$this->db->where('stock_status.user_id', -1);
			}
			$this->db->where('product.is_deleted', 0);
			$this->db->where('product.import_status', 'active');
			if (!empty($searchValue)) {
				$this->db->group_start();
				$this->db->like('product.name', $searchValue);
				$this->db->or_like('product.product_code', $searchValue);
				$this->db->or_like('product.barcode_code', $searchValue);
				$this->db->or_like('product.cs_no', $searchValue);
				$this->db->group_end();
			}
			if (!empty($p_type)) {
				$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
				$this->db->where('product.product_type', $type);
			}
			if (!empty($f_date) && !empty($t_date)) {
				$f_date = date('Y-m-d', strtotime($f_date));
				$t_date = date('Y-m-d', strtotime($t_date));
				$this->db->where("DATE(product.created_at) BETWEEN '$f_date' AND '$t_date'");
			}
			if (!empty($c_by)) {
				$this->db->where('product.created_by', $c_by);
			}
			$this->db->group_by('product.id');
			// For COUNT with group_by, we must use a subquery or get the number of rows directly
			// It's safer to just execute the query and get num_rows() to avoid CodeIgniter bug
			$count_query = $this->db->get();
			$total_records = $count_query ? $count_query->num_rows() : 0;
			$this->db->stop_cache();
			$this->db->select('product.*');
			$this->db->order_by('product.updated_at', 'DESC');
			$this->db->limit($limit, $offset);
			// We must manually re-add the select since we flushed the cache or used get() earlier
			// Wait, stop_cache keeps where clauses, but get() consumes them unless we use get('', false).
			$this->db->flush_cache();

			// Run query again for data with limit
			if ($total_records > 0) {
				$this->db->select('product.*, MAX(stock_status.created_at) as latest_scan_time');
				$this->db->from('product');
				$this->db->join('stock_status', 'stock_status.product_code = product.barcode_code', 'inner');
				$this->db->where('stock_status.stock_status', 'instock');
				if (!empty($user_ids_only)) {
					$this->db->where_in('stock_status.user_id', $user_ids_only);
				} else {
					$this->db->where('stock_status.user_id', -1);
				}
				$this->db->where('product.is_deleted', 0);
				$this->db->where('product.import_status', 'active');
				if (!empty($searchValue)) {
					$this->db->group_start();
					$this->db->like('product.name', $searchValue);
					$this->db->or_like('product.product_code', $searchValue);
					$this->db->or_like('product.barcode_code', $searchValue);
					$this->db->or_like('product.cs_no', $searchValue);
					$this->db->group_end();
				}
				if (!empty($p_type)) {
					$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
					$this->db->where('product.product_type', $type);
				}
				if (!empty($f_date) && !empty($t_date)) {
					$f_date = date('Y-m-d', strtotime($f_date));
					$t_date = date('Y-m-d', strtotime($t_date));
					$this->db->where("DATE(product.created_at) BETWEEN '$f_date' AND '$t_date'");
				}
				if (!empty($c_by)) {
					$this->db->where('product.created_by', $c_by);
				}
				$this->db->group_by('product.id');
				$this->db->order_by('latest_scan_time', 'DESC');
				$this->db->limit($limit, $offset);
				$query = $this->db->get();
				$productdata = $query->result_array();
			} else {
				$productdata = [];
			}
			$data['instock'] = 1;
		} else if ($list_for == 'outstock') {
			$user_ids_only = [];
			$this->db->select('id');
			if ($this->session->userdata('role') == 'showroom') {
				$this->db->where_in('role', ['showroom']);
			} else {
				$this->db->where_in('role', ['factory', 'admin', 'superadmin']);
			}
			$user_ids = $this->db->get('users')->result_array();
			if (!empty($user_ids)) {
				$user_ids_only = array_column($user_ids, 'id');
			}
			$latestHistorySubquery = "(
					SELECT ph1.*
					FROM product_history ph1
					INNER JOIN (
						SELECT product_id, MAX(created_at) AS max_created_at
						FROM product_history
						GROUP BY product_id
					) ph2 ON ph1.product_id = ph2.product_id AND ph1.created_at = ph2.max_created_at
				) AS ph_last";
			$this->db->from('product p');
			$this->db->join('stock_status', 'stock_status.product_code = p.barcode_code', 'inner');
			$this->db->where('stock_status.stock_status', 'outstock');
			if (!empty($user_ids_only)) {
				$this->db->where_in('stock_status.user_id', $user_ids_only);
			} else {
				$this->db->where('stock_status.user_id', -1);
			}
			if ($c_location != '') {
				$this->db->join($latestHistorySubquery, 'ph_last.product_id = p.barcode_code', 'left');
				$this->db->where("(CASE WHEN ph_last.drop_location IS NOT NULL AND ph_last.drop_location != '' THEN ph_last.drop_location ELSE ph_last.pickup_location END) = '$c_location'", NULL, FALSE);
			}
			$this->db->where('p.is_deleted', 0);
			$this->db->where('p.import_status', 'active');
			if (!empty($searchValue)) {
				$this->db->group_start();
				$this->db->like('p.name', $searchValue);
				$this->db->or_like('p.product_code', $searchValue);
				$this->db->or_like('p.barcode_code', $searchValue);
				$this->db->group_end();
			}
			if (!empty($p_type)) {
				$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
				$this->db->where('p.product_type', $type);
			}
			if (!empty($f_date) && !empty($t_date)) {
				$f_date = date('Y-m-d', strtotime($f_date));
				$t_date = date('Y-m-d', strtotime($t_date));
				$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
			}
			if (!empty($c_by)) {
				$this->db->where('p.created_by', $c_by);
			}
			$this->db->group_by('p.id');
			$count_query = $this->db->get();
			$total_records = $count_query ? $count_query->num_rows() : 0;

			if ($total_records > 0) {
				$this->db->select('p.*, MAX(stock_status.created_at) as latest_scan_time' . ($c_location != '' ? ', ph_last.drop_location as current_location' : ''));
				$this->db->from('product p');
				$this->db->join('stock_status', 'stock_status.product_code = p.barcode_code', 'inner');
				$this->db->where('stock_status.stock_status', 'outstock');
				if (!empty($user_ids_only)) {
					$this->db->where_in('stock_status.user_id', $user_ids_only);
				} else {
					$this->db->where('stock_status.user_id', -1);
				}
				if ($c_location != '') {
					$this->db->join($latestHistorySubquery, 'ph_last.product_id = p.barcode_code', 'left');
					$this->db->where("(CASE WHEN ph_last.drop_location IS NOT NULL AND ph_last.drop_location != '' THEN ph_last.drop_location ELSE ph_last.pickup_location END) = '$c_location'", NULL, FALSE);
				}
				$this->db->where('p.is_deleted', 0);
				$this->db->where('p.import_status', 'active');
				if (!empty($searchValue)) {
					$this->db->group_start();
					$this->db->like('p.name', $searchValue);
					$this->db->or_like('p.product_code', $searchValue);
					$this->db->or_like('p.barcode_code', $searchValue);
					$this->db->group_end();
				}
				if (!empty($p_type)) {
					$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
					$this->db->where('p.product_type', $type);
				}
				if (!empty($f_date) && !empty($t_date)) {
					$f_date = date('Y-m-d', strtotime($f_date));
					$t_date = date('Y-m-d', strtotime($t_date));
					$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
				}
				if (!empty($c_by)) {
					$this->db->where('p.created_by', $c_by);
				}
				$this->db->group_by('p.id');
				$this->db->order_by('latest_scan_time', 'DESC');
				$this->db->limit($limit, $offset);
				$query = $this->db->get();
				$productdata = $query->result_array();
			} else {
				$productdata = [];
			}
			// END REPLACEMENT
		} else if ($list_for == 'assigned') {
			$this->db->where('ap.assigned_by', $this->session->userdata('id'));
			$this->db->where('ap.is_pickup', 0);
			if (!empty($searchValue)) {
				$this->db->group_start();
				$this->db->like('p.name', $searchValue);
				$this->db->or_like('p.product_code', $searchValue);
				$this->db->or_like('p.barcode_code', $searchValue);
				$this->db->group_end();
			}

			if (!empty($p_type)) {
				if ($p_type == 'in') {
					$this->db->where('p.product_type', 'inhouse');
				} elseif ($p_type == 'sofa') {
					$this->db->where('p.product_type', 'sofa');
				} elseif ($p_type == 'chair') {
					$this->db->where('p.product_type', 'chair');
				} else {
					$this->db->where('p.product_type', 'readymade');
				}
			}

			if (!empty($f_date) && !empty($t_date)) {
				$f_date = date('Y-m-d', strtotime($f_date));
				$t_date = date('Y-m-d', strtotime($t_date));

				// Add time if using DATETIME
				$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
			}

			if (!empty($c_by)) {
				$this->db->where('p.created_by', $c_by);
			}

			$this->db->select('p.id,p.name, p.product_code, p.barcode_code, p.product_cat, p.product_img, p.product_details, p.product_type, p.cs_no, p.type, p.production_date, p.product_size, p.product_qty, p.product_parts_qty, u.name as assigned_to, ap.bill_no, ap.address');
			$this->db->from('assigned_product ap');
			$this->db->join('product p', 'ap.product_code = p.barcode_code', 'left');
			$this->db->join('users u', 'ap.user_id = u.id', 'left');

			$this->db->where('p.import_status', 'active');
			$this->db->where('p.is_deleted', 0);
			$this->db->order_by('p.updated_at', 'DESC');
			$this->db->limit($limit, $offset);
			$assignedquery = $this->db->get();
			$total_records = $assignedquery->result_array();
			$total_records = count($total_records);

			$productdata = [];
			$this->db->where('ap.assigned_by', $this->session->userdata('id'));
			$this->db->where('ap.is_pickup', 0);
			$this->db->select('p.id,p.name, p.product_code, p.barcode_code, p.product_cat, p.product_img, p.product_details, p.product_type, p.cs_no, p.type, p.production_date, p.product_size, p.product_qty, p.product_parts_qty, u.name as assigned_to, ap.bill_no, ap.address');
			$this->db->from('assigned_product ap');
			$this->db->join('product p', 'ap.product_code = p.barcode_code', 'left');
			$this->db->join('users u', 'ap.user_id = u.id', 'left');
			$this->db->where('p.is_deleted', 0);
			$assignedquery = $this->db->get();
			$assigneddata = $assignedquery->result_array();
			if ($assigneddata) {
				$productdata = $assigneddata;
			}
			$data['assigned'] = 1;
		} else if ($list_for == 'deleted') {
			// $this->db->where('ap.assigned_by', $this->session->userdata('id'));
			// $this->db->where('ap.is_pickup', 0);
			if (!empty($searchValue)) {
				$this->db->group_start();
				$this->db->like('p.name', $searchValue);
				$this->db->or_like('p.product_code', $searchValue);
				$this->db->or_like('p.barcode_code', $searchValue);
				$this->db->group_end();
			}

			if (!empty($p_type)) {
				if ($p_type == 'in') {
					$this->db->where('p.product_type', 'inhouse');
				} elseif ($p_type == 'sofa') {
					$this->db->where('p.product_type', 'sofa');
				} elseif ($p_type == 'chair') {
					$this->db->where('p.product_type', 'chair');
				} else {
					$this->db->where('p.product_type', 'readymade');
				}
			}

			if (!empty($f_date) && !empty($t_date)) {
				$f_date = date('Y-m-d', strtotime($f_date));
				$t_date = date('Y-m-d', strtotime($t_date));

				// Add time if using DATETIME
				$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
			}

			if (!empty($c_by)) {
				$this->db->where('p.created_by', $c_by);
			}

			$this->db->select('p.id,p.name, p.product_code, p.barcode_code, p.product_cat, p.product_img, p.product_details, p.product_type, p.cs_no, p.type, p.production_date, p.product_size, p.product_qty, p.product_parts_qty');
			$this->db->from('product p');
			// $this->db->join('product p', 'ap.product_code = p.barcode_code', 'left');
			// $this->db->join('users u', 'ap.user_id = u.id', 'left');
			$this->db->where('p.is_deleted', 1);
			$this->db->order_by('p.created_at', 'DESC');
			$this->db->limit($limit, $offset);
			$assignedquery = $this->db->get();
			$total_records = $assignedquery->result_array();
			$total_records = count($total_records);

			$productdata = [];
			// $this->db->where('ap.assigned_by', $this->session->userdata('id'));
			// $this->db->where('ap.is_pickup', 0);
			$this->db->select('p.id,p.name, p.product_code, p.barcode_code, p.product_cat, p.product_img, p.product_details, p.product_type, p.cs_no, p.type, p.production_date, p.product_size, p.product_qty, p.product_parts_qty');
			$this->db->from('product p');
			// $this->db->join('product p', 'ap.product_code = p.barcode_code', 'left');
			// $this->db->join('users u', 'ap.user_id = u.id', 'left');

			$this->db->where('p.import_status', 'active');
			$this->db->where('p.is_deleted', 1);
			$assignedquery = $this->db->get();
			$assigneddata = $assignedquery->result_array();
			if ($assigneddata) {
				$productdata = $assigneddata;
			}
			$data['deleted'] = 1;
		} else if ($list_for == 'completed') {
			$this->db->start_cache();
			$this->db->from('product p');
			$this->db->where('p.is_deleted', 2);
			$this->db->where('p.import_status', 'active');

			if (!empty($searchValue)) {
				$this->db->group_start();
				$this->db->like('p.name', $searchValue);
				$this->db->or_like('p.product_code', $searchValue);
				$this->db->or_like('p.barcode_code', $searchValue);
				$this->db->group_end();
			}

			if (!empty($p_type)) {
				if ($p_type == 'in') {
					$this->db->where('p.product_type', 'inhouse');
				} elseif ($p_type == 'sofa') {
					$this->db->where('p.product_type', 'sofa');
				} elseif ($p_type == 'chair') {
					$this->db->where('p.product_type', 'chair');
				} else {
					$this->db->where('p.product_type', 'readymade');
				}
			}

			if (!empty($f_date) && !empty($t_date)) {
				$f_date = date('Y-m-d', strtotime($f_date));
				$t_date = date('Y-m-d', strtotime($t_date));
				$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
			}

			if (!empty($c_by)) {
				$this->db->where('p.created_by', $c_by);
			}

			$total_records = $this->db->count_all_results();
			$this->db->stop_cache();

			$this->db->select('p.id,p.name, p.product_code, p.barcode_code, p.product_cat, p.product_img, p.product_details, p.product_type, p.cs_no, p.type, p.production_date, p.product_size, p.product_qty, p.product_parts_qty');
			$this->db->order_by('p.updated_at', 'DESC');
			$this->db->limit($limit, $offset);
			$assignedquery = $this->db->get();
			$productdata = $assignedquery->result_array();
			
			$this->db->flush_cache();
			
			$data['completed'] = 1;
		} else if ($list_for == 'showroom_in') {
			$latestHistorySubquery = "(
					SELECT ph1.*
					FROM product_history ph1
					INNER JOIN (
						SELECT product_id, MAX(created_at) AS max_created_at
						FROM product_history
						GROUP BY product_id
					) ph2 ON ph1.product_id = ph2.product_id AND ph1.created_at = ph2.max_created_at
				) AS ph_last";

			if (!empty($searchValue)) {
				$this->db->group_start();
				$this->db->like('p.name', $searchValue);
				$this->db->or_like('p.product_code', $searchValue);
				$this->db->or_like('p.barcode_code', $searchValue);
				$this->db->group_end();
			}

			if (!empty($p_type)) {
				$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
				$this->db->where('p.product_type', $type);
			}

			if (!empty($f_date) && !empty($t_date)) {
				$f_date = date('Y-m-d', strtotime($f_date));
				$t_date = date('Y-m-d', strtotime($t_date));
				$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
			}

			if (!empty($c_by)) {
				$this->db->where('p.created_by', $c_by);
			}

			$this->db->select('p.id');
			$this->db->from('product p');
			$this->db->join($latestHistorySubquery, 'ph_last.product_id = p.barcode_code', 'inner');
			$this->db->where('ph_last.drop_location', 'Showroom');
			$this->db->where('p.is_deleted !=', 2);
			$count_query = $this->db->get();
			$total_records = $count_query ? $count_query->num_rows() : 0;

			$productdata = [];
			if ($total_records > 0) {
				$this->db->select('p.*');
				$this->db->from('product p');
				$this->db->join($latestHistorySubquery, 'ph_last.product_id = p.barcode_code', 'inner');
				$this->db->where('ph_last.drop_location', 'Showroom');
				$this->db->where('p.is_deleted !=', 2);
				if (!empty($searchValue)) {
					$this->db->group_start();
					$this->db->like('p.name', $searchValue);
					$this->db->or_like('p.product_code', $searchValue);
					$this->db->or_like('p.barcode_code', $searchValue);
					$this->db->group_end();
				}
				if (!empty($p_type)) {
					$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
					$this->db->where('p.product_type', $type);
				}
				if (!empty($f_date) && !empty($t_date)) {
					$f_date = date('Y-m-d', strtotime($f_date));
					$t_date = date('Y-m-d', strtotime($t_date));
					$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
				}
				if (!empty($c_by)) {
					$this->db->where('p.created_by', $c_by);
				}
				$this->db->order_by('ph_last.created_at', 'DESC');
				$this->db->limit($limit, $offset);
				$assignedquery = $this->db->get();
				$productdata = $assignedquery->result_array();
			}
			$data['showroom_in'] = 1;
		} else if ($list_for == 'showroom_out') {
			$latestHistorySubquery = "(
					SELECT ph1.*
					FROM product_history ph1
					INNER JOIN (
						SELECT product_id, MAX(created_at) AS max_created_at
						FROM product_history
						GROUP BY product_id
					) ph2 ON ph1.product_id = ph2.product_id AND ph1.created_at = ph2.max_created_at
				) AS ph_last";

			if (!empty($searchValue)) {
				$this->db->group_start();
				$this->db->like('p.name', $searchValue);
				$this->db->or_like('p.product_code', $searchValue);
				$this->db->or_like('p.barcode_code', $searchValue);
				$this->db->group_end();
			}

			if (!empty($p_type)) {
				$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
				$this->db->where('p.product_type', $type);
			}

			if (!empty($f_date) && !empty($t_date)) {
				$f_date = date('Y-m-d', strtotime($f_date));
				$t_date = date('Y-m-d', strtotime($t_date));
				$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
			}

			if (!empty($c_by)) {
				$this->db->where('p.created_by', $c_by);
			}

			$this->db->select('p.id');
			$this->db->from('product p');
			$this->db->join($latestHistorySubquery, 'ph_last.product_id = p.barcode_code', 'inner');
			$this->db->where('ph_last.pickup_location', 'Showroom');
			$this->db->where('p.is_deleted !=', 2);
			$count_query = $this->db->get();
			$total_records = $count_query ? $count_query->num_rows() : 0;

			$productdata = [];
			if ($total_records > 0) {
				$this->db->select('p.*');
				$this->db->from('product p');
				$this->db->join($latestHistorySubquery, 'ph_last.product_id = p.barcode_code', 'inner');
				$this->db->where('ph_last.pickup_location', 'Showroom');
				$this->db->where('p.is_deleted !=', 2);
				if (!empty($searchValue)) {
					$this->db->group_start();
					$this->db->like('p.name', $searchValue);
					$this->db->or_like('p.product_code', $searchValue);
					$this->db->or_like('p.barcode_code', $searchValue);
					$this->db->group_end();
				}
				if (!empty($p_type)) {
					$type = ($p_type == 'in') ? 'inhouse' : (($p_type == 'chair') ? 'chair' : (($p_type == 'sofa') ? 'sofa' : 'readymade'));
					$this->db->where('p.product_type', $type);
				}
				if (!empty($f_date) && !empty($t_date)) {
					$f_date = date('Y-m-d', strtotime($f_date));
					$t_date = date('Y-m-d', strtotime($t_date));
					$this->db->where("DATE(p.created_at) BETWEEN '$f_date' AND '$t_date'");
				}
				if (!empty($c_by)) {
					$this->db->where('p.created_by', $c_by);
				}
				$this->db->order_by('ph_last.created_at', 'DESC');
				$this->db->limit($limit, $offset);
				$assignedquery = $this->db->get();
				$productdata = $assignedquery->result_array();
			}
			$data['showroom_out'] = 1;
		}
		if ($productdata) {
			foreach ($productdata as $key => $productdataval) {
				$this->db->where('product_id', $productdataval['barcode_code']);

				$this->db->select('ph.*, u.name as user_name, u.email as useremail');
				$this->db->from('product_history ph');
				$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
				$this->db->order_by('ph.id', 'DESC');  // Order by latest entry (change 'id' to 'created_at' if available)
				$this->db->limit(1);  // Get only the latest row
				$latest_historyquery = $this->db->get();
				$latest_historydata = $latest_historyquery->row_array();
				$num_rows = $latest_historyquery->num_rows();
				$productdata[$key]['pickup_location'] = (!empty($latest_historydata['pickup_location'])) ? $latest_historydata['pickup_location'] : '';
				$productdata[$key]['drop_location'] = (!empty($latest_historydata['drop_location'])) ? $latest_historydata['drop_location'] : '';
				$productdata[$key]['user_name'] = (!empty($latest_historydata['user_name'])) ? $latest_historydata['user_name'] : '';
				$productdata[$key]['front_img'] = (!empty($latest_historydata['front_img'])) ? $latest_historydata['front_img'] : '';
			}
		}
		$data['productdata'] = $productdata;
		// echo '<Pre>'; print_r($productdata); exit;
		$html = $this->load->view('web/product_list_data', $data, true);

		$pagination_html = $nextDisable = $preDisable = '';
		$total_pages = ceil($total_records / $limit);
		if ($page == 1) {
			$preDisable = "disabled";
		}

		if ($page == 1) {
			$preDisable = "disabled";
		}
		$pagination_html .= '<button class="btn btn-primary" onclick="loadData(' . ($page - 1) . ')" ' . $preDisable . '><</button>';

		if ($page > 1) {
			$pagination_html .= '<button class="btn btn-secondary" onclick="loadData(' . ($page - 1) . ')">' . ($page - 1) . '</button>';
		}

		$pagination_html .= '<button class="btn btn-info">' . $page . '</button>';

		if ($page < $total_pages) {
			$pagination_html .= '<button class="btn btn-secondary" onclick="loadData(' . ($page + 1) . ')">' . ($page + 1) . '</button>';
		}

		if ($page >= $total_pages) {
			$nextDisable = "disabled";
		}

		$pagination_html .= '<button class="btn btn-primary" onclick="loadData(' . ($page + 1) . ')" ' . $nextDisable . '>></button>';
		$output = array(
			'html' => $html,
			'total_pages' => ceil($total_records / $limit),
			'current_page' => (int) $page,
			'pagination_html' => $pagination_html
		);
		//echo "<pre>";print_r($output);die();
		echo json_encode($output);
		exit();
	}

	public function permission($id)
	{

		$this->db->where('id', $id);
		$query = $this->db->get('users');
		$userdata = $query->row_array();
		$num_rows = $query->num_rows();
		$data['user'] = $userdata;

		$this->db->where('user_id', $id);
		$query = $this->db->get('permissions');
		$permissions = $query->result_array();
		$result = array();

		foreach ($permissions as $permission) {
			if (!isset($result[$permission['module']])) {
				$result[$permission['module']] = array();
			}
			$result[$permission['module']][] = $permission['permission_type'];
		}
		$data['permissions'] = $result;
		$this->load->view('web/header', $data);
		$this->load->view('web/employee/permissions', $data);
		$this->load->view('web/footer', $data);

		// $this->load->view('permissions',$data);
	}

	public function save_permissions()
	{

		$target_user_id = $this->input->post('user_id');
		$permissions_data = $this->input->post('permissions');

		$permissions = array();

		if (!empty($permissions_data)) {
			foreach ($permissions_data as $module => $actions) {
				foreach ($actions as $action => $value) {
					if ($value == 1) {
						$permissions[] = array(
							'user_id' => $target_user_id,
							'module' => $module,
							'permission_type' => $action
						);
					}
				}
			}
		}
		$this->db->where('user_id', $target_user_id);
		$this->db->delete('permissions');
		if (!empty($permissions)) {
			$this->db->insert_batch('permissions', $permissions);
		}

		// $result = $this->user_admin_model->save_permissions($target_user_id, $permissions);

		// if ($result) {
		//     $this->session->set_flashdata('message', '<div class="alert alert-success">Permissions updated successfully.</div>');
		// } else {
		//     $this->session->set_flashdata('message', '<div class="alert alert-danger">Failed to update permissions.</div>');
		// }
		$type = 0;
		$msg = "Employee permissions updated successfully.";
		$msg = get_message($msg, $type);
		$this->session->set_flashdata('message', $msg);
		redirect('admin/employee');
	}

	public function add_product()
	{
		if ($this->session->userdata('role') == 'showroom') {
			redirect(base_url('admin/assign_product'));
		}
		$data['js'] = array();
		$data['css'] = array(
			'assets/css/employee.css'
		);
		$this->load->view('web/header', $data);
		$this->load->view('web/add_product', $data);
		$this->load->view('web/footer', $data);
	}

	public function edit_image($id)
	{
		if ($this->session->userdata('role') == 'showroom') {
			redirect(base_url('admin/in_stock'));
		}
		$barcode = base64_decode(strtr($id, '-_', '+/'));
		$this->db->select('*');
		$this->db->where('barcode_code', $barcode);
		$query = $this->db->get('product');
		$data['productdata'] = $query->row_array();
		$data['js'] = array();
		$data['css'] = array(
			'assets/css/employee.css'
		);
		$this->load->view('web/header', $data);
		$this->load->view('web/edit_product', $data);
		$this->load->view('web/footer', $data);
	}

	public function in_stock()
	{
		$is_permission = $this->Commonmodel->check_permission($this->session->userdata('id'), 'in_stock_product', 'view');
		if ($is_permission == 0) {
			redirect(base_url('admin/add_product'));
		}
		$data['list_for'] = 'instock';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users');
		$users = $users->result_array();
		$data['users'] = $users;
		//print_r($data['users']);die();
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function out_stock()
	{
		$is_permission = $this->Commonmodel->check_permission($this->session->userdata('id'), 'out_stock_product', 'view');
		if ($is_permission == 0) {
			redirect(base_url('admin/add_product'));
		}

		$data['list_for'] = 'outstock';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users');
		$users = $users->result_array();
		$data['users'] = $users;
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function showroom_in()
	{
		$data['list_for'] = 'showroom_in';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users')->result_array();
		$data['users'] = $users;
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function showroom_out()
	{
		$data['list_for'] = 'showroom_out';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users')->result_array();
		$data['users'] = $users;
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function deleted_products()
	{
		// $is_permission = $this->Commonmodel->check_permission($this->session->userdata('id'), 'out_stock_product', 'view');
		// if($is_permission == 0) {
		// 	redirect(base_url('admin/add_product'));
		// }

		$data['list_for'] = 'deleted';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users');
		$users = $users->result_array();
		$data['users'] = $users;
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function completed_products()
	{
		// $is_permission = $this->Commonmodel->check_permission($this->session->userdata('id'), 'out_stock_product', 'view');
		// if($is_permission == 0) {
		// 	redirect(base_url('admin/add_product'));
		// }

		$data['list_for'] = 'completed';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users');
		$users = $users->result_array();
		$data['users'] = $users;
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function history()
	{
		$history = $this->producthostory();
		$data['historydata'] = $history['data'];
		$this->load->view('web/header');
		$this->load->view('web/product_history', $data);
		$this->load->view('web/footer');
	}

	public function checkAuthWeb($id)
	{
		if (isset($id)) {
			$this->db->where('id', $id);
			$query = $this->db->get('users');
			$userdata = $query->result_array();

			$num_rows = $query->num_rows();
			if ($num_rows > 0) {
				$data = array(
					'status' => true,
					'data' => $userdata
				);
				return $data;
			} else {
				$data = array(
					'status' => false
				);
				return $data;
			}
		} else {
			$data = array(
				'status' => false
			);
			return $data;
		}

	}

	public function producthostory()
	{
		$authentication = $this->session->userdata('id');

		$checkAuth = $this->checkAuthWeb($authentication);
		// $this->details();
		if ($checkAuth['status']) {
			if ($checkAuth['data'][0]['role'] == 'delivery') {
				$this->db->where('ph.user_id', $checkAuth['data'][0]['id']);
				$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
				$this->db->from('product_history ph');
				$this->db->join('product p', 'ph.product_id = p.barcode_code', 'left');  // Join users table
				$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
				$query = $this->db->get();
				$product_history = $query->result_array();
				$product_history = $product_history;
			} else {
				$this->db->where('ph.pickup_location', $checkAuth['data'][0]['role']);
				$this->db->or_where('ph.drop_location', $checkAuth['data'][0]['role']);
				$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
				$this->db->from('product_history ph');
				$this->db->join('product p', 'ph.product_id = p.barcode_code', 'left');  // Join users table
				$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
				$query = $this->db->get();
				$product_history = $query->result_array();

				$this->db->where('ph.drop_location', $checkAuth['data'][0]['role']);
				$this->db->select('ph.*, u.name as user_name, u.email as useremail, p.name as product_name');
				$this->db->from('product_history ph');
				$this->db->join('product p', 'ph.product_id = p.barcode_code', 'left');  // Join users table
				$this->db->join('users u', 'ph.user_id = u.id', 'left');  // Join users table
				$query = $this->db->get();
				$productdrop_history = $query->result_array();

				$add_attributes = array_merge($product_history, $productdrop_history);

				$product_history = $add_attributes;
			}
			foreach ($product_history as $key => $product_historyval) {
				$product_history[$key]['back_img'] = (!empty($product_historyval['back_img'])) ? base_url('uploads/') . $product_historyval['back_img'] : '';
			}

			$data = array(
				'status' => 200,
				'data' => $product_history
			);
			return $data;
		} else {
			$data = array(
				'status' => 401,
				'message' => 'Invalid User.'
			);
			return $data;
		}
	}

	public function assign_product()
	{
		if ($this->session->userdata('role') != 'showroom') {
			redirect(base_url('admin/add_product'));
		}

		$data['js'] = array();
		$data['css'] = array(
			'assets/css/employee.css'
		);
		$this->db->where('role', 'delivery');
		$this->db->select('id,name,email,role,phone');
		$delivertquery = $this->db->get('users');
		$data['delivery_boys'] = $delivertquery->result_array();
		$this->load->view('web/header', $data);
		$this->load->view('web/assign_product', $data);
		$this->load->view('web/footer', $data);
	}

	public function reassign($id)
	{
		if ($this->session->userdata('role') != 'showroom') {
			redirect(base_url('admin/add_product'));
		}
		$barcode = base64_decode(strtr($id, '-_', '+/'));
		$this->db->select('*');
		$this->db->where('product_code', $barcode);
		$query = $this->db->get('assigned_product');
		$data['assign_data'] = $query->row_array();
		// echo '<pre>'; print_r($data['productdata']); exit;
		$this->db->where('role', 'delivery');
		$this->db->select('id,name,email,role,phone');
		$delivertquery = $this->db->get('users');
		$data['delivery_boys'] = $delivertquery->result_array();
		$data['js'] = array();
		$data['css'] = array(
			'assets/css/employee.css'
		);
		$this->load->view('web/header', $data);
		$this->load->view('web/reassign_product', $data);
		$this->load->view('web/footer', $data);
	}

	public function assigned_products()
	{
		if ($this->session->userdata('role') != 'showroom') {
			redirect(base_url('admin/add_product'));
		}
		$data['list_for'] = 'assigned';
		$this->db->where('role !=', 'delivery');
		$users = $this->db->get('users');
		$users = $users->result_array();
		$data['users'] = $users;
		$this->load->view('web/header');
		$this->load->view('web/admin_product', $data);
		$this->load->view('web/footer');
	}

	public function delete_bulk_products()
	{
		$ids = $this->input->post('ids');
		// echo '<Pre>'; print_r($ids); exit;
		if (!empty($ids)) {
			// Delete from product_history and product table (if needed)
			foreach ($ids as $id) {
				$this->db->where('barcode_code', $id);
				$this->db->delete('product');

				$this->db->where('product_id', $id);
				$this->db->delete('product_history');

				$this->db->where('product_code', $id);
				$this->db->delete('stock_status');

				$this->db->where('product_code', $id);
				$this->db->delete('stock_status');

				$this->db->where('qr_image', 'qr_' . $id . '.png');
				$this->db->delete('qr_codes');


				// $data = array(
				// 	'is_deleted' => 1,
				// 	'deleted_at' => date('Y-m-d H:i:s')
				// );
				// $this->db->where('barcode_code', $id);
				// $this->db->update('product',$data);

				// $this->db->where('product_id',$id);
				// $this->db->order_by('created_at', 'DESC');
				// $this->db->limit(1);
				// $this->db->select('*');
				// $this->db->from('product_history');
				// $query  = $this->db->get();
				// $product_historydata = $query->row_array();

				// $product_title = 'Deleted By '. $this->session->userdata('name');
				// $data = array(
				// 	'pickup_location' => $product_historydata['pickup_location'],
				// 	'product_id' =>  $id,
				// 	'title' => $product_title,
				// 	'front_img' => $product_historydata['front_img'],
				// 	'back_img' => '',
				// 	'left_img' => '',
				// 	'right_img' => '',
				// 	'user_id' => $this->session->userdata('id')
				// );
				// $this->db->insert('product_history',$data);
			}
			$type = 0;
			$msg = "Selected products deleted successfully.";
			$msg = get_message($msg, $type);
			$this->session->set_flashdata('message', $msg);
			echo json_encode(['status' => 'success', 'message' => 'Selected products deleted successfully.']);
		} else {
			$type = 1;
			$msg = "No products selected.";
			$msg = get_message($msg, $type);
			$this->session->set_flashdata('message', $msg);
			echo json_encode(['status' => 'error', 'message' => 'No products selected.']);
		}
	}

	public function complete_product()
	{
		$barcode = $this->input->post('barcode');
		if ($barcode) {
			$data = array(
				'is_deleted' => 2
			);
			$this->db->where('barcode_code', $barcode);
			$this->db->update('product', $data);

			$this->db->where('product_id', $barcode);
			$this->db->order_by('created_at', 'DESC');
			$this->db->limit(1);
			$this->db->select('*');
			$this->db->from('product_history');
			$query = $this->db->get();
			$product_historydata = $query->row_array();

			$product_title = 'Completed By ' . $this->session->userdata('name');
			$data = array(
				'pickup_location' => $product_historydata['pickup_location'],
				'product_id' => $barcode,
				'title' => $product_title,
				'front_img' => $product_historydata['front_img'],
				'back_img' => '',
				'left_img' => '',
				'right_img' => '',
				'user_id' => $this->session->userdata('id')
			);
			$this->db->insert('product_history', $data);

			echo json_encode(['status' => 'success', 'message' => $barcode]);
		}
	}

	public function generate_pdf_thermal($id)
	{

		$qr = $this->db->get_where('qr_codes', ['id' => $id])->row_array();


		// $product = $apiData['data'];
		require_once FCPATH . 'mpdf/vendor/autoload.php';
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'utf-8',
			'format' => [38, 50],
			'margin_left' => 0,
			'margin_right' => 0,
			'margin_top' => 0,
			'margin_bottom' => 0,
			'default_font' => 'sans-serif',
			'dpi' => 300,                 // ✅ increase DPI
			'img_dpi' => 300              // ✅ important for images 
		]);

		$mpdf->showImageErrors = true;

		// ==== LOAD VIEW =====
		$html = $this->load->view('pdf/thermal_label', [
			'product' => $qr
		], true);
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML($html);
		$mpdf->Output('label_' . $id . '.pdf', 'I');

	}
	public function create_qr($type = "all")
	{
		if ($this->session->userdata('role') != 'superadmin') {
			redirect(base_url('admin/add_product'));
		}

		// Load pagination library
		$this->load->library('pagination');

		// Detect category based on URL
		$type = $this->input->get('type') ?? "all";

		$category = "";
		if ($type == "readymade")
			$category = "readymade";
		if ($type == "inhouse")
			$category = "inhouse";
		if ($type == "sofa")
			$category = "sofa";
		if ($type == "chair")
			$category = "chair";

		// Search text
		$limit = $this->input->get('limit') ?: 10;
		$search = $this->input->get('search') ?: '';

		// Per page handling
		$perPage = ($limit === "all") ? 'all' : (int) $limit;

		// Safety check
		if ($perPage !== 'all' && $perPage <= 0) {
			$perPage = 10;
		}

		// Base query
		$this->db->from('qr_codes');

		// Exclude deleted or non-existent products
		// $this->db->where("EXISTS (
		//     SELECT 1 FROM product 
		//     WHERE CONCAT('qr_', product.barcode_code, '.png') COLLATE utf8mb4_general_ci = qr_codes.qr_image COLLATE utf8mb4_general_ci
		//     AND product.is_deleted = 0
		// )", NULL, FALSE);

		// Filter by category
		if ($category !== "") {
			$this->db->where('category', $category);
		}

		// Search filter
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('qr_code', $search);
			$this->db->or_like('unique_id', $search);
			$this->db->or_like('category', $search);
			$this->db->group_end();
		}

		// Count total rows
		$total_rows = $this->db->count_all_results('', FALSE);

		// Pagination config
		$config = [];
		$config['base_url'] = current_url();
		$config['total_rows'] = $total_rows;

		// FIXED HERE
		$config['per_page'] = ($perPage === 'all') ? $total_rows : $perPage;

		$config['page_query_string'] = TRUE;
		$config['query_string_segment'] = 'page';
		$config['reuse_query_string'] = TRUE;
		$config['enable_query_strings'] = TRUE;

		// Initialize pagination ONLY ONCE
		$this->pagination->initialize($config);

		// Current page
		$page = $this->input->get('page');
		$page = (is_numeric($page) && $page >= 0) ? intval($page) : 0;

		// Apply limit only if not all
		if ($perPage !== 'all') {
			$this->db->limit($perPage, $page);
		}

		// Order
		$this->db->order_by('id', 'DESC');

		// Get data
		$data['qrdata'] = $this->db->get()->result_array();

		// Pagination links
		$data['pagination'] = ($perPage !== 'all') ?? $this->pagination->create_links();

		// Extra data
		$data['search'] = $search;
		$data['category'] = $category;
		$data['perPage'] = $perPage;

		// Current page & total pages
		$data['currentPage'] = ($perPage === 'all')
			? 1
			: floor($page / $config['per_page']) + 1;

		$data['totalPages'] = ($perPage === 'all')
			? 1
			: ceil($total_rows / $config['per_page']);

		// Load views
		$this->load->view('web/header', $data);
		$this->load->view('web/create_qr', $data);
		$this->load->view('web/footer', $data);
	}



	public function oldcreate_qr_process()
	{
		$this->load->library('Qr');

		// ================= INPUT =================
		$qrText = trim($this->input->post('qr_text'));
		$category = $this->input->post('category');

		if ($qrText === '') {
			$this->session->set_flashdata('error', 'Please enter QR Text.');
			redirect($_SERVER['HTTP_REFERER']);
			return;
		}

		// ================= DUPLICATE CHECK =================
		$filename = 'qr_' . $qrText . '.png';
		$exists = $this->db->get_where('qr_codes', ['qr_image' => $filename])->row();

		if (!empty($exists)) {
			$this->session->set_flashdata('error', 'QR with this name already exists!');
			redirect($_SERVER['HTTP_REFERER']);
			return;
		}

		// ================= PATH =================
		$path = FCPATH . 'assets/img/qr/';
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// ================= QR CONTENT (SCAN URL) =================
		$qrCodeContent = base_url('product/' . $qrText);
		$filePath = $path . $filename;

		// ================= GENERATE QR (HIGH ERROR CORRECTION) =================
		$this->qr->generate($qrCodeContent, $filePath);


		// ================= ADD LOGO (SAFE RECTANGLE) =================
		$logoPath = FCPATH . 'image/logoraaj.png';

		if (file_exists($logoPath)) {

			$qrImg = imagecreatefrompng($filePath);
			$qrW = imagesx($qrImg);
			$qrH = imagesy($qrImg);

			$logoImg = imagecreatefrompng($logoPath);
			$logoW = imagesx($logoImg);
			$logoH = imagesy($logoImg);

			// ✔ SCAN SAFE SIZE
			$newLogoW = $qrW * 0.22;     // max 22%
			$newLogoH = $newLogoW * 0.50; // rectangle

			$posX = ($qrW - $newLogoW) / 2;
			$posY = ($qrH - $newLogoH) / 2;

			imagecopyresampled(
				$qrImg,
				$logoImg,
				$posX,
				$posY,
				0,
				0,
				$newLogoW,
				$newLogoH,
				$logoW,
				$logoH
			);

			imagepng($qrImg, $filePath);

			imagedestroy($logoImg);
			imagedestroy($qrImg);
		}

		// ================= ADD QR TEXT BELOW (NO QR DAMAGE) =================
		//$fontFile = APPPATH . 'fonts/Roboto-VariableFont_wdth,wght.ttf';
		$fontFile = APPPATH . 'fonts/Roboto-VariableFont_wdth,wght.ttf';

		if (file_exists($fontFile)) {

			$im = imagecreatefrompng($filePath);
			$qrW = imagesx($im);
			$qrH = imagesy($im);

			$extraHeight = 35;
			$newImg = imagecreatetruecolor($qrW, $qrH + $extraHeight);

			$white = imagecolorallocate($newImg, 255, 255, 255);
			imagefill($newImg, 0, 0, $white);

			// QR untouched
			imagecopy($newImg, $im, 0, 0, 0, 0, $qrW, $qrH);

			$black = imagecolorallocate($newImg, 0, 0, 0);
			$fontSize = 35;

			$bbox = imagettfbbox($fontSize, 0, $fontFile, $qrText);
			$textWidth = $bbox[2] - $bbox[0];
			$x = ($qrW - $textWidth) / 2;
			$y = $qrH + 25;

			imagettftext($newImg, $fontSize, 0, $x, $y, $black, $fontFile, $qrText);

			imagepng($newImg, $filePath);

			imagedestroy($im);
			imagedestroy($newImg);
		}

		// ================= DB INSERT =================
		$this->db->insert('qr_codes', [
			'qr_code' => $qrCodeContent,
			'qr_image' => $filename,
			'unique_id' => strtoupper(substr(md5(uniqid()), 0, 8)),
			'category' => $category,
			'created_by' => $this->session->userdata('role'),
			'created_at' => date('Y-m-d H:i:s')
		]);

		$this->session->set_flashdata('success', 'QR Generated Successfully!');
		redirect($_SERVER['HTTP_REFERER']);
	}

	public function create_qr_process()
	{
		$this->load->library('Qr');

		// ================= 1. INPUT & VALIDATION =================
		$qrText = trim($this->input->post('qr_text'));
		$category = $this->input->post('category');

		if ($qrText === '') {
			$this->session->set_flashdata('error', 'Please enter QR Text.');
			redirect($_SERVER['HTTP_REFERER']);
			return;
		}

		// ================= 2. DUPLICATE CHECK & PATHS =================
		$filename = 'qr_' . $qrText . '.png';
		$path = FCPATH . 'assets/img/qr/';
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}
		$filePath = $path . $filename;

		// ================= 3. GENERATE PLAIN QR =================
		// Removed logo logic entirely. This generates a solid QR code.
		$qrCodeContent = base_url('product/' . $qrText);
		$this->qr->generate($qrCodeContent, $filePath);

		// ================= 4. IMAGE COMPOSITION =================
		// $fontFile = APPPATH . 'fonts/Roboto-VariableFont_wdth,wght.ttf';
		$fontFile = APPPATH . 'fonts/static/Roboto-Bold.ttf';
		if (!file_exists($fontFile)) {
			die('Font file not found.');
		}

		// Load the fresh QR image
		$im = imagecreatefrompng($filePath);
		$qrW = imagesx($im);
		$qrH = imagesy($im);

		// Define Layout Spacing
		$topSpace = 80;
		$bottomSpace = 100;
		$rightSpace = 120; // Extra room for vertical text
		$padding = 20;

		// Create Canvas
		$canvasW = $qrW + $rightSpace + ($padding * 2);
		$canvasH = $qrH + $topSpace + $bottomSpace;
		$newImg = imagecreatetruecolor($canvasW, $canvasH);

		$white = imagecolorallocate($newImg, 255, 255, 255);
		$black = imagecolorallocate($newImg, 0, 0, 0);
		imagefill($newImg, 0, 0, $white);

		// A. Position QR Code
		imagecopy($newImg, $im, $padding, $topSpace, 0, 0, $qrW, $qrH);

		// B. Add Top Text ("Rajgarhwala")
		$fontSizeMain = 55;
		// $fontSizeMain = 45;
		$bboxTop = imagettfbbox($fontSizeMain, 0, $fontFile, "Rajgarhwala");
		$xTop = ($qrW + $padding * 3 - ($bboxTop[2] - $bboxTop[0])) / 2;
		// imagettftext($newImg, $fontSizeMain, 0, $xTop, 65, $black, $fontFile, "Rajgarhwala");
		for ($i = 0; $i < 3; $i++) {
			imagettftext($newImg, $fontSizeMain, 0, $xTop + $i, 65, $black, $fontFile, "Rajgarhwala");
		}

		// C. Add Bottom Text ("Furniture")
		$bboxBottom = imagettfbbox($fontSizeMain, 0, $fontFile, "Furniture");
		$xBottom = ($qrW + $padding * 3 - ($bboxBottom[2] - $bboxBottom[0])) / 2;
		imagettftext($newImg, $fontSizeMain, 0, $xBottom, $canvasH - 30, $black, $fontFile, "Furniture");

		// ======================================================
		// D. ADD VERTICAL "Scan Here"
		// ======================================================

		$scanText = "Scan Here";

		$fontSizeScan = 48;

		$bboxScan = imagettfbbox($fontSizeScan, 90, $fontFile, $scanText);

		// Height of rotated text
		$textHeight = abs($bboxScan[0] - $bboxScan[6]);

		// Position LEFT side of QR
		$xScan = 50;

		// Center vertically with QR
		$yScan = $topSpace + ($qrH / 2) + ($textHeight / 2) + 140;

		// Draw text
		imagettftext(
			$newImg,
			$fontSizeScan,
			90,
			$xScan,
			$yScan,
			$black,
			$fontFile,
			$scanText
		);

		// e. Add Vertical Side Text (The QR Text/ID)
		$fontSizeSide = 45;
		// $fontSizeSide = 35;
		$bboxSide = imagettfbbox($fontSizeSide, 0, $fontFile, $qrText);
		$textLength = abs($bboxSide[2] - $bboxSide[0]);

		$xSide = $qrW + $padding + 70; // Position to the right of QR
		$ySide = $topSpace + $textLength + 50; // Aligned to top of QR

		imagettftext($newImg, $fontSizeSide, 90, $xSide, $ySide, $black, $fontFile, $qrText);

		imagefilter($newImg, IMG_FILTER_CONTRAST, -50);
		imagefilter($newImg, IMG_FILTER_BRIGHTNESS, -10);
		// ================= 5. SAVE & CLEANUP =================
		// imagepng($newImg, $filePath);
		imagepng($newImg, $filePath, 0);
		imagedestroy($im);
		imagedestroy($newImg);

		// ================= 6. DB INSERT =================
		$this->db->insert('qr_codes', [
			'qr_code' => $qrCodeContent,
			'qr_image' => $filename,
			'unique_id' => strtoupper(substr(md5(uniqid()), 0, 8)),
			'category' => $category,
			'created_by' => $this->session->userdata('role'),
			'created_at' => date('Y-m-d H:i:s')
		]);

		$this->session->set_flashdata('success', 'QR Generated Successfully!');
		redirect($_SERVER['HTTP_REFERER']);
	}

	public function bulk_upload_qr()
	{
		$this->load->library('Qr');
		require APPPATH . 'third_party/PhpSpreadsheet/vendor/autoload.php';

		if (empty($_FILES['excel_file']['name'])) {
			$this->session->set_flashdata('error', 'Please upload Excel file.');
			redirect($_SERVER['HTTP_REFERER']);
			return;
		}

		$category = $this->input->post('category');

		$spreadsheet = IOFactory::load($_FILES['excel_file']['tmp_name']);
		$sheetData = $spreadsheet->getActiveSheet()->toArray();

		$path = FCPATH . 'assets/img/qr/';
		if (!is_dir($path))
			mkdir($path, 0777, true);

		// $fontFile = APPPATH . 'fonts/Roboto-VariableFont_wdth,wght.ttf';
		$fontFile = APPPATH . 'fonts/static/Roboto-Bold.ttf';
		$logoPath = FCPATH . 'image/logoraaj.png';

		$inserted = 0;
		$skipped = 0;

		foreach ($sheetData as $key => $row) {

			if ($key == 0)
				continue;

			$qrText = trim($row[1]);
			if ($qrText == '')
				continue;

			$filename = 'qr_' . $qrText . '.png';

			if ($this->db->get_where('qr_codes', ['qr_image' => $filename])->row()) {
				$skipped++;
				continue;
			}

			$qrContent = base_url('product/' . $qrText);
			$filePath = $path . $filename;

			// ========= GENERATE QR =========
			$this->qr->generate($qrContent, $filePath);

			// Load the fresh QR image
			$im = imagecreatefrompng($filePath);
			$qrW = imagesx($im);
			$qrH = imagesy($im);

			// Define Layout Spacing
			$topSpace = 80;
			$bottomSpace = 100;
			$rightSpace = 120; // Extra room for vertical text
			$padding = 20;

			// Create Canvas
			$canvasW = $qrW + $rightSpace + ($padding * 2);
			$canvasH = $qrH + $topSpace + $bottomSpace;
			$newImg = imagecreatetruecolor($canvasW, $canvasH);

			$white = imagecolorallocate($newImg, 255, 255, 255);
			$black = imagecolorallocate($newImg, 0, 0, 0);
			imagefill($newImg, 0, 0, $white);

			// A. Position QR Code
			imagecopy($newImg, $im, $padding, $topSpace, 0, 0, $qrW, $qrH);

			// B. Add Top Text ("Rajgarhwala")
			$fontSizeMain = 55;
			// $fontSizeMain = 45;
			$bboxTop = imagettfbbox($fontSizeMain, 0, $fontFile, "Rajgarhwala");
			$xTop = ($qrW + $padding * 2 - ($bboxTop[2] - $bboxTop[0])) / 2;
			// imagettftext($newImg, $fontSizeMain, 0, $xTop, 65, $black, $fontFile, "Rajgarhwala");
			for ($i = 0; $i < 3; $i++) {
				imagettftext($newImg, $fontSizeMain, 0, $xTop + $i, 65, $black, $fontFile, "Rajgarhwala");
			}

			// C. Add Bottom Text ("Furniture")
			$bboxBottom = imagettfbbox($fontSizeMain, 0, $fontFile, "Furniture");
			$xBottom = ($qrW + $padding * 2 - ($bboxBottom[2] - $bboxBottom[0])) / 2;
			imagettftext($newImg, $fontSizeMain, 0, $xBottom, $canvasH - 30, $black, $fontFile, "Furniture");

			// ======================================================
			// D. ADD VERTICAL "Scan Here"
			// ======================================================

			$scanText = "Scan Here";

			$fontSizeScan = 48;

			$bboxScan = imagettfbbox($fontSizeScan, 90, $fontFile, $scanText);

			// Height of rotated text
			$textHeight = abs($bboxScan[0] - $bboxScan[6]);

			// Position LEFT side of QR
			$xScan = 35;

			// Center vertically with QR
			$yScan = $topSpace + ($qrH / 2) + ($textHeight / 2) + 90;

			// Draw text
			imagettftext(
				$newImg,
				$fontSizeScan,
				90,
				$xScan,
				$yScan,
				$black,
				$fontFile,
				$scanText
			);

			// E. Add Vertical Side Text (The QR Text/ID)
			$fontSizeSide = 45;
			// $fontSizeSide = 35;
			$bboxSide = imagettfbbox($fontSizeSide, 0, $fontFile, $qrText);
			$textLength = abs($bboxSide[2] - $bboxSide[0]);

			$xSide = $qrW + $padding + 70; // Position to the right of QR
			$ySide = $topSpace + $textLength; // Aligned to top of QR

			imagettftext($newImg, $fontSizeSide, 90, $xSide, $ySide, $black, $fontFile, $qrText);

			imagefilter($newImg, IMG_FILTER_CONTRAST, -50);
			imagefilter($newImg, IMG_FILTER_BRIGHTNESS, -10);
			// ================= 5. SAVE & CLEANUP =================
			// imagepng($newImg, $filePath);
			imagepng($newImg, $filePath, 0);
			imagedestroy($im);
			imagedestroy($newImg);

			// ========= DB =========
			$this->db->insert('qr_codes', [
				'qr_code' => $qrContent,
				'qr_image' => $filename,
				'unique_id' => strtoupper(substr(md5(uniqid()), 0, 8)),
				'category' => $category,
				'created_by' => $this->session->userdata('role'),
				'created_at' => date('Y-m-d H:i:s'),
				'status' => 'unused'
			]);

			$inserted++;
		}

		$this->session->set_flashdata(
			'success',
			"$inserted QR Created, $skipped Skipped"
		);

		redirect($_SERVER['HTTP_REFERER']);
	}


	public function OLDbulk_upload_qr()
	{
		$this->load->library('Qr');
		require APPPATH . 'third_party/PhpSpreadsheet/vendor/autoload.php';

		if (empty($_FILES['excel_file']['name'])) {
			$this->session->set_flashdata('error', 'Please upload Excel file.');
			redirect($_SERVER['HTTP_REFERER']);
			return;
		}

		$category = $this->input->post('category');

		$spreadsheet = IOFactory::load($_FILES['excel_file']['tmp_name']);
		$sheetData = $spreadsheet->getActiveSheet()->toArray();

		$path = FCPATH . 'assets/img/qr/';
		if (!is_dir($path))
			mkdir($path, 0777, true);

		$fontFile = APPPATH . 'fonts/Roboto-VariableFont_wdth,wght.ttf';
		$logoPath = FCPATH . 'image/logoraaj.png';

		$inserted = 0;
		$skipped = 0;

		foreach ($sheetData as $key => $row) {

			if ($key == 0)
				continue;

			$qrText = trim($row[1]);
			if ($qrText == '')
				continue;

			$filename = 'qr_' . $qrText . '.png';

			if ($this->db->get_where('qr_codes', ['qr_image' => $filename])->row()) {
				$skipped++;
				continue;
			}

			$qrContent = base_url('product/' . $qrText);
			$filePath = $path . $filename;

			// ========= GENERATE QR =========
			$this->qr->generate($qrContent, $filePath);

			// ========= LOAD QR =========
			$qrImg = imagecreatefrompng($filePath);
			imagesavealpha($qrImg, true);

			$qrW = imagesx($qrImg);
			$qrH = imagesy($qrImg);

			// ========= ADD LOGO (FIXED) =========
			if (file_exists($logoPath)) {

				$logoData = file_get_contents($logoPath);
				$logoImg = imagecreatefromstring($logoData); // 🔥 FIX
				imagesavealpha($logoImg, true);

				$logoW = imagesx($logoImg);
				$logoH = imagesy($logoImg);

				$newLogoW = $qrW * 0.22;
				$newLogoH = $newLogoW * 0.45;

				$x = ($qrW - $newLogoW) / 2;
				$y = ($qrH - $newLogoH) / 2;

				imagecopyresampled(
					$qrImg,
					$logoImg,
					$x,
					$y,
					0,
					0,
					$newLogoW,
					$newLogoH,
					$logoW,
					$logoH
				);

				imagedestroy($logoImg);
			}

			// ========= ADD TEXT =========
			$extraHeight = 60;
			$finalImg = imagecreatetruecolor($qrW, $qrH + $extraHeight);

			$white = imagecolorallocate($finalImg, 255, 255, 255);
			imagefill($finalImg, 0, 0, $white);

			imagecopy($finalImg, $qrImg, 0, 0, 0, 0, $qrW, $qrH);

			$black = imagecolorallocate($finalImg, 0, 0, 0);
			$fontSize = 20;

			$bbox = imagettfbbox($fontSize, 0, $fontFile, $qrText);
			$textWidth = $bbox[2] - $bbox[0];

			$x = ($qrW - $textWidth) / 2;
			$y = $qrH + 45;

			imagettftext($finalImg, $fontSize, 0, $x, $y, $black, $fontFile, $qrText);

			imagepng($finalImg, $filePath);

			imagedestroy($qrImg);
			imagedestroy($finalImg);

			// ========= DB =========
			$this->db->insert('qr_codes', [
				'qr_code' => $qrContent,
				'qr_image' => $filename,
				'unique_id' => strtoupper(substr(md5(uniqid()), 0, 8)),
				'category' => $category,
				'created_by' => $this->session->userdata('role'),
				'created_at' => date('Y-m-d H:i:s'),
				'status' => 'unused'
			]);

			$inserted++;
		}

		$this->session->set_flashdata(
			'success',
			"$inserted QR Created, $skipped Skipped"
		);

		redirect($_SERVER['HTTP_REFERER']);
	}











	public function assign_qr_page()
	{
		if ($this->session->userdata('role') != 'superadmin') {
			redirect(base_url('admin/add_product'));
		}
		// Unassigned QR Codes
		$data['qr_list'] = $this->db->get_where('qr_codes', ['status' => 'unused'])->result_array();

		// Products list
		$data['products'] = $this->db->get('product')->result_array();

		// View Load
		//$this->load->view('admin/assign_qr', $data);
		$this->load->view('web/header', $data);
		$this->load->view('web/assign_qr', $data);
		$this->load->view('web/footer', $data);
	}

	public function assign_qr_process()
	{
		$product_id = $this->input->post('product_id');
		$qr_id = $this->input->post('qr_id');

		// Get QR details
		$qr = $this->db->get_where('qr_codes', ['id' => $qr_id])->row_array();
		if (!$qr) {
			$this->session->set_flashdata('error', 'Invalid QR Code');
			redirect('admin/assign_qr_page');
		}

		// Update product table (add qr_code)
		$this->db->where('id', $product_id);
		$this->db->update('product', [
			'qr_code' => $qr['qr_code']
		]);

		// Update qr_codes table (mark assigned)
		$this->db->where('id', $qr_id);
		$this->db->update('qr_codes', [
			'assigned_product_id' => $product_id,
			'status' => 'assigned'
		]);

		$this->session->set_flashdata('success', 'QR Assigned Successfully!');
		redirect('admin/assign_qr_page');
	}

	public function delete_multiple_qr()
	{
		$post = json_decode(file_get_contents("php://input"), true);
		$ids = $post['ids'];

		if (!empty($ids)) {
			$this->db->where_in('id', $ids);
			$this->db->delete('qr_codes');

			echo json_encode(["status" => true, "message" => "Selected QR codes deleted!"]);
		} else {
			echo json_encode(["status" => false, "message" => "No items selected"]);
		}
	}

	public function download_multiple_qr()
	{
		$ids = $this->input->get('ids');

		if (empty($ids)) {
			show_error('No QR selected');
			return;
		}

		$ids_array = explode(',', $ids);
		$ids_array = array_filter(array_map('trim', $ids_array));

		if (empty($ids_array)) {
			show_error('No valid QR selected');
			return;
		}

		$this->load->database();

		$this->db->where_in('id', $ids_array);
		$qrs = $this->db->get('qr_codes')->result_array();

		if (empty($qrs)) {
			show_error('No QR codes found');
			return;
		}

		// Create temp ZIP
		$zipFile = FCPATH . 'qr_codes_' . time() . '.zip';

		$zip = new ZipArchive();

		if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
			show_error('Unable to create ZIP file');
			return;
		}

		foreach ($qrs as $qr) {

			$filePath = FCPATH . 'assets/img/qr/' . $qr['qr_image'];

			if (file_exists($filePath)) {

				// Use QR code as filename if available
				if (!empty($qr['qr_code'])) {
					$fileName = preg_replace('/[^A-Za-z0-9_-]/', '_', $qr['qr_code']) . '.png';
				} else {
					$fileName = basename($filePath);
				}

				$zip->addFile($filePath, $fileName);
			}
		}

		$zip->close();

		if (!file_exists($zipFile)) {
			show_error('ZIP file was not created');
			return;
		}

		header('Content-Type: application/zip');
		header('Content-Disposition: attachment; filename="QR_Codes_' . date('Ymd_His') . '.zip"');
		header('Content-Length: ' . filesize($zipFile));
		header('Pragma: no-cache');
		header('Expires: 0');

		readfile($zipFile);

		unlink($zipFile);

		exit;
	}
	public function download_multiple_qrold()
	{
		// Get IDs
		$ids = $this->input->get('ids');

		if (empty($ids)) {
			echo "No QR selected";
			return;
		}

		// Convert to array
		$ids_array = explode(",", $ids);
		$ids_array = array_filter(array_map('trim', $ids_array));

		if (empty($ids_array)) {
			echo "No valid QR selected";
			return;
		}

		// Load database
		$this->load->database();

		// Get QR data
		$this->db->where_in('id', $ids_array);
		$qrs = $this->db->get('qr_codes')->result_array();

		if (empty($qrs)) {
			echo "No QR codes found";
			return;
		}

		// Collect valid image paths
		$image_paths = [];
		foreach ($qrs as $qr) {
			$filepath = FCPATH . "assets/img/qr/" . $qr['qr_image'];
			if (file_exists($filepath)) {
				$image_paths[] = $filepath;
			}
		}

		if (empty($image_paths)) {
			echo "No image files found";
			return;
		}

		// Create COMBINED single image

		// Assume all QR images are same size (e.g., 200x200)
		$qr_size = 200; // pixels
		$spacing = 20; // space between QRs

		// Calculate grid layout
		$total_qrs = count($image_paths);

		// Decide grid based on number of QRs
		if ($total_qrs <= 3) {
			$cols = $total_qrs;
			$rows = 1;
		} elseif ($total_qrs <= 6) {
			$cols = 3;
			$rows = ceil($total_qrs / 3);
		} else {
			$cols = 4;
			$rows = ceil($total_qrs / 4);
		}

		// Calculate final image dimensions
		$final_width = ($cols * $qr_size) + (($cols - 1) * $spacing);
		$final_height = ($rows * $qr_size) + (($rows - 1) * $spacing);

		// Create final image with white background
		$final_image = imagecreatetruecolor($final_width, $final_height);
		$white = imagecolorallocate($final_image, 255, 255, 255);
		imagefill($final_image, 0, 0, $white);

		// Place each QR in grid
		$index = 0;
		for ($row = 0; $row < $rows; $row++) {
			for ($col = 0; $col < $cols; $col++) {
				if ($index >= $total_qrs)
					break;

				// Load QR image
				$qr_image = imagecreatefrompng($image_paths[$index]);

				// Calculate position
				$x = $col * ($qr_size + $spacing);
				$y = $row * ($qr_size + $spacing);

				// Copy QR to final image
				imagecopyresampled(
					$final_image,
					$qr_image,
					$x,
					$y,
					0,
					0,
					$qr_size,
					$qr_size,
					imagesx($qr_image),
					imagesy($qr_image)
				);

				imagedestroy($qr_image);
				$index++;
			}
		}

		// Add border around final image
		$black = imagecolorallocate($final_image, 0, 0, 0);
		imagerectangle($final_image, 0, 0, $final_width - 1, $final_height - 1, $black);

		// Output as single PNG file
		header('Content-Type: image/png');
		header('Content-Disposition: attachment; filename="combined_qr_codes_' . date('Y-m-d_H-i') . '.png"');

		imagepng($final_image);
		imagedestroy($final_image);
		exit;
	}

	private function create_combined_qr_image($image_paths)
	{
		// QR image size (assume all are same size)
		$qr_width = 200;  // Adjust based on your QR size
		$qr_height = 200; // Adjust based on your QR size

		// Calculate grid layout
		$count = count($image_paths);
		$cols = ceil(sqrt($count));
		$rows = ceil($count / $cols);

		// Create final image
		$final_width = $cols * $qr_width;
		$final_height = $rows * $qr_height;

		$final_image = imagecreatetruecolor($final_width, $final_height);

		// White background
		$white = imagecolorallocate($final_image, 255, 255, 255);
		imagefill($final_image, 0, 0, $white);

		// Place each QR on grid
		$index = 0;
		for ($row = 0; $row < $rows; $row++) {
			for ($col = 0; $col < $cols; $col++) {
				if ($index >= $count)
					break;

				$current_image = imagecreatefrompng($image_paths[$index]);

				$x = $col * $qr_width;
				$y = $row * $qr_height;

				imagecopy($final_image, $current_image, $x, $y, 0, 0, $qr_width, $qr_height);
				imagedestroy($current_image);

				$index++;
			}
		}

		return $final_image;
	}


	public function get_instock_api()
	{
		header('Content-Type: application/json');
		header("Access-Control-Allow-Origin: *");

		$page = $this->input->get('page') ?? 1;
		$limit = $this->input->get('limit') ?? 200;
		$offset = ($page - 1) * $limit;
		$search = trim($this->input->get('search'));

		/* ===============================
		   TOTAL COUNT
		=============================== */
		$this->db->from('product p');
		$this->db->join(
			'stock_status ss',
			'ss.product_code = p.barcode_code AND ss.stock_status = "instock"',
			'INNER'
		);
		$this->db->where('p.is_deleted', 0);

		if ($search != '') {
			$this->db->group_start()
				->like('p.name', $search)
				->or_like('p.product_code', $search)
				->or_like('p.barcode_code', $search)
				->group_end();
		}

		$total_records = $this->db->count_all_results();

		/* ===============================
		   DATA QUERY
		=============================== */
		$this->db->select('
        p.barcode_code,
        p.name,
        p.product_cat,
        p.mrp,
        p.product_img
    ');
		$this->db->from('product p');
		$this->db->join(
			'stock_status ss',
			'ss.product_code = p.barcode_code AND ss.stock_status = "instock"',
			'INNER'
		);
		$this->db->where('p.is_deleted', 0);

		if ($search != '') {
			$this->db->group_start()
				->like('p.name', $search)
				->or_like('p.product_code', $search)
				->or_like('p.barcode_code', $search)
				->group_end();
		}

		$this->db->order_by('p.updated_at', 'DESC');
		$this->db->limit($limit, $offset);
		$products = $this->db->get()->result_array();

		/* ===============================
		   LATEST LOCATION
		=============================== */
		foreach ($products as &$row) {

			$this->db->select('pickup_location, drop_location, front_img');
			$this->db->where('product_id', $row['barcode_code']);
			$this->db->order_by('created_at', 'DESC');
			$this->db->limit(1);
			$history = $this->db->get('product_history')->row_array();

			$row['current_location'] =
				!empty($history['drop_location'])
				? $history['drop_location']
				: ($history['pickup_location'] ?? '');

			$row['last_status'] = 'instock';

			$row['image'] = !empty($row['product_img'])
				? base_url('assets/uploads/products/' . $row['product_img'])
				: '';

			unset($row['product_img']);
		}

		echo json_encode([
			'success' => true,
			'message' => 'Instock products only',
			'data' => $products,
			'pagination' => [
				'current_page' => (int) $page,
				'total_pages' => ceil($total_records / $limit),
				'total_records' => (int) $total_records
			]
		]);
		exit;
	}



	public function get_products_api()
	{
		header('Content-Type: application/json');
		header("Access-Control-Allow-Origin: *");
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
		header("Access-Control-Allow-Headers: Content-Type, Authorization");

		try {
			// Get parameters
			$page = $this->input->post('page') ?? $this->input->get('page') ?? 1;
			$limit = $this->input->post('limit') ?? $this->input->get('limit') ?? 20;
			$offset = ($page - 1) * $limit;

			$searchValue = $this->input->post('search') ?? $this->input->get('search') ?? '';
			$list_for = $this->input->post('list_for') ?? $this->input->get('list_for') ?? 'instock'; // instock, outstock, product, assigned, etc.
			$f_date = $this->input->post('f_date') ?? $this->input->get('f_date') ?? '';
			$t_date = $this->input->post('t_date') ?? $this->input->get('t_date') ?? '';
			$p_type = $this->input->post('p_type') ?? $this->input->get('p_type') ?? '';
			$c_location = $this->input->post('c_location') ?? $this->input->get('c_location') ?? '';
			$c_by = $this->input->post('c_by') ?? $this->input->get('c_by') ?? '';

			// Call your existing function logic
			// Instead of duplicating code, we'll reuse your get_product_list logic
			// But return JSON instead of HTML

			// Set post data to simulate your existing function
			$_POST['page'] = $page;
			$_POST['limit'] = $limit;
			$_POST['search'] = $searchValue;
			$_POST['list_for'] = $list_for;
			$_POST['f_date'] = $f_date;
			$_POST['t_date'] = $t_date;
			$_POST['p_type'] = $p_type;
			$_POST['c_location'] = $c_location;
			$_POST['c_by'] = $c_by;

			// Get the data using your existing logic
			// We'll call the method internally
			ob_start();
			$this->get_product_list_internal();
			$output = ob_get_clean();

			// Parse the JSON output from your existing function
			$result = json_decode($output, true);

			if ($result) {
				// Transform to mobile-friendly format
				$response = [
					'success' => true,
					'message' => 'Products retrieved successfully',
					'list_type' => $list_for,
					'data' => $result['productdata'] ?? [],
					'pagination' => [
						'current_page' => $result['current_page'] ?? (int) $page,
						'total_pages' => $result['total_pages'] ?? 1,
						'total_records' => isset($result['total_pages']) ? ($result['total_pages'] * $limit) : 0,
						'per_page' => (int) $limit
					]
				];

				// Add image URLs
				if (!empty($response['data'])) {
					foreach ($response['data'] as &$product) {
						if (!empty($product['product_img'])) {
							$product['product_img_url'] = base_url('assets/uploads/products/' . $product['product_img']);
						}
						if (!empty($product['front_img'])) {
							$product['front_img_url'] = base_url('assets/uploads/history/' . $product['front_img']);
						}
					}
				}

				echo json_encode($response);
			} else {
				echo json_encode([
					'success' => false,
					'message' => 'Failed to retrieve products',
					'data' => []
				]);
			}

			exit();

		} catch (Exception $e) {
			echo json_encode([
				'success' => false,
				'message' => 'Error: ' . $e->getMessage()
			]);
			exit();
		}
	}

	/**
	 * Helper method: Internal call to get_product_list logic
	 * (Modified to return array instead of JSON)
	 */
	private function get_product_list_internal()
	{
		// Copy your get_product_list logic here but remove the final json_encode
		// OR better: modify your existing get_product_list to accept a parameter
		// Let me show you a better approach:

		// For now, we'll use this simple approach
		$page = $this->input->post('page') ?? 1;
		$limit = 20;
		$offset = ($page - 1) * $limit;
		$searchValue = $this->input->post('search');
		$list_for = $this->input->post('list_for');
		$f_date = $this->input->post('f_date');
		$t_date = $this->input->post('t_date');
		$p_type = $this->input->post('p_type');
		$c_location = $this->input->post('c_location');
		$c_by = $this->input->post('c_by');
		$total_records = 0;

		// Your existing logic here...
		// But instead of echo json_encode at the end, return the data

		// This is simplified - you need to copy your actual logic
		$data = []; // Your product data

		return $data;
	}

	/**
	 * Mobile App API: Test endpoint
	 * URL: https://rakkahf.com/factory-app/admin/mobile_test
	 */
	public function mobile_test()
	{
		header('Content-Type: application/json');
		header("Access-Control-Allow-Origin: *");

		$response = [
			'success' => true,
			'message' => 'Mobile API is working',
			'timestamp' => date('Y-m-d H:i:s'),
			'endpoints' => [
				'instock_products' => 'POST/GET: /admin/get_instock_api',
				'all_products' => 'POST/GET: /admin/get_products_api',
				'test' => 'GET: /admin/mobile_test'
			],
			'parameters' => [
				'get_instock_api' => [
					'page',
					'limit',
					'search',
					'p_type',
					'f_date',
					't_date',
					'c_location',
					'c_by',
					'user_id',
					'user_role'
				]
			]
		];

		echo json_encode($response);
		exit();
	}

	public function scan_qr_api()
	{
		header('Content-Type: application/json');

		$qrText = $this->input->post('qr_text');

		if (!$qrText) {
			echo json_encode([
				'status' => false,
				'message' => 'QR text is required',
				'data' => null
			]);
			return;
		}

		// ===== URL QR FIX =====
		if (filter_var($qrText, FILTER_VALIDATE_URL)) {
			$parts = explode('/', rtrim($qrText, '/'));
			$qrText = end($parts);
		}

		// ===== PRODUCT =====
		$product = $this->db
			->where('barcode_code', $qrText)
			->where('is_deleted', 0)
			->get('product')
			->row_array();

		if (!$product) {
			echo json_encode([
				'status' => false,
				'message' => 'Product not found for this QR',
				'data' => null
			]);
			return;
		}

		// ===== PRODUCT IMAGE =====
		if (!empty($product['product_img'])) {
			$product['product_img'] = base_url('uploads/products/' . $product['product_img']);
		}
		$discountDB = $this->load->database('factory_new_crm', TRUE);

		$priceTag = $discountDB
			->select('discount')
			->where('product_id', $product['id'])
			->get('price_tags')
			->row_array();

		$product['discount'] = $priceTag['discount'] ?? 0;

		// ===== FIXED HISTORY (BARCODE BASED) =====
		$history = $this->db
			->where('product_id', $product['barcode_code']) // 🔥 FIX
			->order_by('created_at', 'DESC')
			->get('product_history')
			->result_array();

		// ===== HISTORY IMAGE URL =====
		foreach ($history as &$row) {
			foreach (['front_img', 'back_img', 'left_img', 'right_img'] as $img) {
				if (!empty($row[$img])) {
					$row[$img] = base_url('uploads/' . $row[$img]);
				}
			}
			if (!empty($row['created_by'])) {
				$user = $this->db
					->select('name')
					->where('id', $row['created_by'])
					->get('users')
					->row_array();
			}
			$latest_historydata = !empty($history) ? $history[0] : [];
			$product['created_by_name'] = $user['name'] ?? '';
			$product['created_by_id'] = $user['created_by'] ?? '';
			$product['current_location'] = $latest_historydata['current_location'] ?? '';
			$product['pickup_location'] = $latest_historydata['pickup_location'] ?? '';
			$product['drop_location'] = $latest_historydata['drop_location'] ?? '';
			$product['user_name'] = $latest_historydata['user_name'] ?? '';
			if (!empty($latest_historydata['front_img'])) {
				$product['front_img'] = $latest_historydata['front_img'];
			}
		}

		// Use oldest history (creation time) image or product image
		$oldest_historydata = !empty($history) ? end($history) : [];
		if (!empty($oldest_historydata['front_img'])) {
			$product['front_img'] = $oldest_historydata['front_img'];
		} elseif (!empty($product['product_img'])) {
			$product['front_img'] = $product['product_img'];
		}

		echo json_encode([
			'status' => true,
			'message' => 'Product & history fetched successfully',
			'data' => [
				'product' => $product,
				'history' => $history
			]
		]);
	}



	public function submit_bypass()
	{
		if ($this->input->post()) {
			// Suppress deprecation warnings that break JSON output (like finfo_close in Upload.php on PHP 8+)
			error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

			$product_code = $this->input->post('product_code');
			$product_name = $this->input->post('product_name');
			$pickup_from = $this->input->post('pickup_from');
			$delivery_boy = $this->input->post('delivery_boy');
			$drop_location = $this->input->post('drop_location');
			$customer_address = $this->input->post('customer_address');
			$bill_number = $this->input->post('bill_number');

			file_put_contents('bypass_debug.txt', "Variables set\n", FILE_APPEND);

			// Check if already bypassed to prevent duplicate entries
			$this->db->where('product_code', $product_code);
			$existing = $this->db->get('bypassed_products')->row_array();
			if ($existing) {
				echo json_encode(['status' => 'error', 'message' => 'Product already bypassed']);
				return;
			}

			$photo_name = null;
			if (isset($_FILES['photo']['name']) && $_FILES['photo']['name'] != '') {
				$config['upload_path'] = './uploads/';
				$config['allowed_types'] = 'gif|jpg|jpeg|png';
				$config['max_size'] = 5000;
				$config['encrypt_name'] = TRUE;
				$this->load->library('upload', $config);
				if ($this->upload->do_upload('photo')) {
					$uploadData = $this->upload->data();
					$photo_name = $uploadData['file_name'];
				}
			}

			$data = array(
				'product_code' => $product_code,
				'product_name' => $product_name,
				'pickup_from' => $pickup_from,
				'delivery_boy' => $delivery_boy,
				'drop_location' => $drop_location,
				'photo' => $photo_name,
				'customer_address' => $customer_address,
				'bill_number' => $bill_number,
				'added_by' => (int) $this->session->userdata('id'),
				'added_on' => date('Y-m-d H:i:s')
			);

			$this->db->insert('bypassed_products', $data);

			// Mark as complete in product table only if dropped to Customer
			$is_deleted = ($drop_location == 'Showroom') ? 0 : 2;
			$product_data = array(
				'is_deleted' => $is_deleted
			);
			$this->db->where('barcode_code', $product_code);
			$this->db->update('product', $product_data);

			// Add to product_history
			$this->db->where('product_id', $product_code);
			$this->db->order_by('created_at', 'DESC');
			$this->db->limit(1);
			$query = $this->db->get('product_history');
			if (!$query) {
				echo json_encode(['status' => 'error', 'message' => 'DB get error: ' . $this->db->last_query()]);
				return;
			}
			$product_historydata = $query->row_array();

			$action_text = ($drop_location == 'Showroom') ? 'Dropped at Showroom' : 'Completed';
			$product_title = 'Bypassed & ' . $action_text . ' By ' . $this->session->userdata('name');
			
			$history_data = array(
				'pickup_location' => isset($product_historydata['pickup_location']) ? $product_historydata['pickup_location'] : '',
				'drop_location' => $drop_location,
				'product_id' => $product_code,
				'title' => $product_title,
				'front_img' => isset($product_historydata['front_img']) ? $product_historydata['front_img'] : '',
				'back_img' => '',
				'left_img' => '',
				'right_img' => '',
				'user_id' => (int) $this->session->userdata('id')
			);
			
			$res = $this->db->insert('product_history', $history_data);
			if (!$res) {
				echo json_encode(['status' => 'error', 'message' => 'DB insert error: ' . $this->db->last_query()]);
				return;
			}

			echo json_encode(['status' => 'success', 'message' => 'Bypass submitted successfully.']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Authorization header missing or invalid token.']);
		}
	}

	public function bypassed_products()
	{
		$this->db->where('role !=', 'customer');
		$data['users'] = $this->db->get('users')->result_array();

		$f_date = $this->input->get('f_date');
		$t_date = $this->input->get('t_date');
		$c_location = $this->input->get('c_location');
		$c_by = $this->input->get('c_by');
		$search = $this->input->get('search');

		if (!empty($f_date) && !empty($t_date)) {
			$f_date = date('Y-m-d', strtotime($f_date));
			$t_date = date('Y-m-d', strtotime($t_date));
			$this->db->where("DATE(created_at) BETWEEN '$f_date' AND '$t_date'");
		}
		if (!empty($c_location)) {
			$this->db->group_start();
			$this->db->where('pickup_from', $c_location);
			$this->db->or_where('drop_location', $c_location);
			$this->db->group_end();
		}
		if (!empty($c_by)) {
			$this->db->where('added_by', $c_by);
		}
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('product_name', $search);
			$this->db->or_like('product_code', $search);
			$this->db->group_end();
		}

		$this->db->order_by('created_at', 'DESC');
		$data['bypassed_products'] = $this->db->get('bypassed_products')->result_array();
		$this->load->view('web/header');
		$this->load->view('web/bypassed_products', $data);
		$this->load->view('web/footer');
	}

	public function delete_bypassed_product($id)
	{
		// Fetch record to restore product table status before deleting
		$this->db->where('id', $id);
		$record = $this->db->get('bypassed_products')->row_array();

		if ($record) {
			// Optional: Revert product status in main table if you want it back in In-Stock
			$this->db->where('barcode_code', $record['product_code']);
			$this->db->update('product', array('is_deleted' => 0));

			// Delete from bypassed products
			$this->db->where('id', $id);
			$this->db->delete('bypassed_products');

			echo json_encode(['status' => 'success']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Record not found']);
		}
	}

	public function check_bypassed_product($barcode_code)
	{
		$this->db->where('product_code', $barcode_code);
		$record = $this->db->get('bypassed_products')->row_array();
		if ($record) {
			echo json_encode(['status' => 'found', 'data' => $record]);
		} else {
			echo json_encode(['status' => 'not_found']);
		}
	}

}
