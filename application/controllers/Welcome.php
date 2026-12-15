<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/../../vendor/autoload.php';
use Google\Client;
use Google\Service\Sheets;
class Welcome extends CI_Controller {
	public $benchmark; // Declare the property to avoid dynamic assignment.
	public $hooks; // Declare the property to avoid dynamic assignment.
	public $config; // Declare the property explicitly.
	public $log; // Declare the property explicitly.
	public $utf8; // Declare the property explicitly.
	public $uri; // Declare the property explicitly.
	public $router; // Declare the property explicitly.
    public function __construct() {
        parent::__construct();
        // Additional initialization if necessar
         $this->load->library('email');
		$this->load->database();
		$this->load->helper('url');
    }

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

	public function details()
	{
		$client = new \Google_Client();

		$client->setApplicationName('Google Sheets and PHP');

		$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);

	//	$client->setDeveloperKey('AIzaSyCpV-Z5UukZJ_riKh4cr3YJaB5A82Mu9Ow');
	
	    $client->setDeveloperKey('AIzaSyBOUmw_9-Yf0k3o4mZfl1joqnzJXE9Vf78');

		// $client->setAuthConfig(__DIR__ . '/../../credentials.json');

		$service = new Google_Service_Sheets($client);
	//	$spreadsheetId = "1AgQrdb6AAFpp9SdVWYfCfMcdwg7MokUfO67giIi6LK8"; //It is present in your URL
    	$spreadsheetId = "1b4vHy_18QPncT7T5Pv4bBr3cTZHJafvgSPgp4F-X3Ng"; //It is present in your URL
		$get_range = "Sheet1!A1:Z100"; // Adjust based on your sheet size
		$response = $service->spreadsheets_values->get($spreadsheetId, $get_range);

       	$productvalues = $response->getValues();
        //     $productdata = [];
   //     foreach ($productvalues as $key => $value) {
   //     	if($key != 0){
   //     		$productdata[]['barcode_code'] = $value[0];
   //     		$productdata[]['product_code'] = $value[1];
   //     		$productdata[]['product_cat'] = $value[2];
   //     		$productdata[]['name'] = $value[4];
   //     		$productdata[]['price'] = $value[5];
   //     		$productdata[]['color'] = $value[7];
   //     		$product_data = array(
			// 	'barcode_code' => $value[0],
			// 	'product_code' => $value[1],
			// 	'product_cat' => $value[2],
			// 	'name' => $value[4],
			// 	'price' => $value[5],
			// 	'color' => $value[7],
			// );
   //     		$this->db->where('product_code',$value[1]);
			// $query  = $this->db->get('product');
			// $productdatacheck = $query->result_array();
			// $num_rows=$query->num_rows();
			// if($num_rows > 0){
			// 	$this->db->where('product_code',$value[1]);
			// 	$this->db->update('product',$product_data);
			// }else{
			// 	$this->db->insert('product',$product_data);
			// }
   //     	}
       		
   //     }
   		$productdata = [];
       foreach ($productvalues as $key => $value) {
       	if($key != 0){
       		$productdata[]['barcode_code'] = $value[10];
       		$productdata[]['cs_no'] = $value[9];
       		$productdata[]['production_date'] = $value[1];
       		$productdata[]['product_code'] = $value[4];
       		$productdata[]['product_size'] = $value[5];
       		$productdata[]['name'] = $value[3];
       		$productdata[]['type'] = $value[6];
       		$productdata[]['product_qty'] = $value[7];
       		$product_data = array(
				'barcode_code' => $value[10],
	       		'cs_no' => $value[9],
	       		'production_date' => $value[1],
	       		'product_code' => $value[4],
	       		'product_size' => $value[5],
	       		'name' => $value[3],
	       		'type' => $value[6],
	       		'product_qty' => $value[7],
			);
       		$this->db->where('product_code',$value[4]);
       		$this->db->where('barcode_code',$value[10]);
			$query  = $this->db->get('product');
			$productdatacheck = $query->result_array();
			$num_rows=$query->num_rows();
			if($num_rows > 0){
				$this->db->where('product_code',$value[4]);
				$this->db->where('barcode_code',$value[10]);
				$this->db->update('product',$product_data);
			}else{
				$this->db->insert('product',$product_data);
			}
       	}
       		
       }

	   
		// $service = new Google_Service_Sheets($client);
		// $spreadsheetId = "1qy5HSWYr1_gatzLkrbtGPipNufvcKnQyXu6dS1Oe2cc"; //It is present in your URL
		// $get_range = "Sheet1!A1:Z100"; // Adjust based on your sheet size
		// $response = $service->spreadsheets_values->get($spreadsheetId, $get_range);

  //      	$productvalues = $response->getValues();
  //      $productdata = [];
  //      foreach ($productvalues as $key => $value) {
  //      	if($key != 0){
  //      		$productdata[]['barcode_code'] = $value[0];
  //      		$productdata[]['product_code'] = $value[1];
  //      		$productdata[]['product_cat'] = $value[2];
  //      		$productdata[]['name'] = $value[4];
  //      		$productdata[]['price'] = $value[5];
  //      		$productdata[]['color'] = $value[7];
  //      		$product_data = array(
		// 		'barcode_code' => $value[0],
		// 		'product_code' => $value[1],
		// 		'product_cat' => $value[2],
		// 		'name' => $value[4],
		// 		'price' => $value[5],
		// 		'color' => $value[7],
		// 	);
  //      		$this->db->where('product_code',$value[1]);
		// 	$query  = $this->db->get('product');
		// 	$productdatacheck = $query->result_array();
		// 	$num_rows=$query->num_rows();
		// 	if($num_rows > 0){
		// 		$this->db->where('product_code',$value[1]);
		// 		$this->db->update('product',$product_data);
		// 	}else{
		// 		$this->db->insert('product',$product_data);
		// 	}
  //      	}
       		
  //      }
         // print_r($productdata);
	}
	public function pushData() {
				// $client = new \Google_Client();
		$client = new \Google_Client();
		$client->setApplicationName('Google Sheets and PHP');
		$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);
	//	$client->setDeveloperKey('AIzaSyCqPNGZbvVR2hN9XdK5F7wvuvAS54wEQy0');
		$client->setDeveloperKey('AIzaSyBOUmw_9-Yf0k3o4mZfl1joqnzJXE9Vf78');

		$service = new Google_Service_Sheets($client);

	//	$spreadsheetId = "1AgQrdb6AAFpp9SdVWYfCfMcdwg7MokUfO67giIi6LK8"; // Your Google Sheet ID
		$spreadsheetId = "1b4vHy_18QPncT7T5Pv4bBr3cTZHJafvgSPgp4F-X3Ng"; // Your Google Sheet ID
		$range = "Sheet1!A1:Z100"; // Where to insert data
		$response = $service->spreadsheets_values->get($spreadsheetId, $range);

       	$productvalues = $response->getValues();
       
		// Data to insert (must be a 2D array)
		$values = [
		    ["Product Name", "Price", "Stock"], // Column Headers (Optional)
		    ["Product 1", "100", "50"],
		    ["Product 2", "200", "30"],
		];

		$body = new Google_Service_Sheets_ValueRange([
		    'values' => $values
		]);
	
		$params = [
		    'valueInputOption' => 'RAW' // or 'USER_ENTERED' for auto-formatting
		];

		$insert = $service->spreadsheets_values->update($spreadsheetId, $range, $body,$params);
print_r($insert);
		die();
		if ($insert) {
		    echo "Data inserted successfully!";
		} else {
		    echo "Error inserting data.";
		}

	
    }
	public function index()
	{
		$this->load->view('welcome_message');
	}
	
	public function term_and_condition()
{
    $data['title'] = 'Term and Condition';

    // Load the view file (terms_and_conditions.php)
    //$this->load->view('templates/header', $data);
    $this->load->view('term_and_condition', $data);
   // $this->load->view('templates/footer');
}
}
