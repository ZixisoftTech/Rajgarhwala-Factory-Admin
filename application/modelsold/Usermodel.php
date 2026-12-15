<?php  
class Usermodel extends CI_Model { 
    public $db; // Declare the database property explicitly.
    public function __construct() 
     {
           parent::__construct(); 
        //    $this->load->database();
     }
      
    public function getUsers() {     
      //SELECT * FROM `city` WHERE id = 1   
      $query  = $this->db->get('tw_users');
      return $query->row_array();
    //   print_r($query->row_array());
        //   print_r($data->result_array()); 
    } 
         
} 
?> 