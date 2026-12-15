<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/../../vendor/autoload.php';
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
        // Additional initialization if necessary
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

		$client->setDeveloperKey('AIzaSyCpV-Z5UukZJ_riKh4cr3YJaB5A82Mu9Ow');

		// $client->setAuthConfig(__DIR__ . '/../../credentials.json');

		$service = new Google_Service_Sheets($client);
		$spreadsheetId = "1JCzlX-yPsjKFPyQeLQiXBti5ZzHTKzBHSebLF-XNb5I"; //It is present in your URL
		$get_range = "Sheet1!A1:Z100"; // Adjust based on your sheet size
		$response = $service->spreadsheets_values->get($spreadsheetId, $get_range);

       	$productvalues = $response->getValues();
       $productdata = [];
       foreach ($productvalues as $key => $value) {
       		$productdata[]['barcode_code'] = $value[0];
       		$productdata[]['product_code'] = $value[1];
       		$productdata[]['product_cat'] = $value[2];
       		$productdata[]['name'] = $value[4];
       		$productdata[]['price'] = $value[5];
       		$productdata[]['color'] = $value[7];
       }
         print_r($productdata);
	}
	public function index()
	{
		$this->load->view('welcome_message');
	}
}
