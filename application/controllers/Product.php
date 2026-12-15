<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
    }

    public function view($qr_code)
    {
        // Check QR exists in product table
       // print_r($qr_code);die();
        $product = $this->db
        ->like('barcode_code', $qr_code)
        ->get('product')
        ->row_array();
        if (!$product) {
            echo "<h2 style='text-align:center;color:red;'>Invalid QR Code</h2>";
            exit;
        }

        $data['product'] = $product;

        $this->load->view('web/product_details', $data);
    }
}
