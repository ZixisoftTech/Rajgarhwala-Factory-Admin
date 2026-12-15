<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Commonmodel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
      
    public function check_permission($user_id, $module, $permission_type) {
        // Admin users (role_id = 1) always have all permissions
        $this->db->select('role');
        $this->db->where('id', $user_id);
        $query = $this->db->get('users');
        $user = $query->row();
        
        if ($user && $user->role == 'superadmin') {
            return true;
        }
        
        // Check specific permission for non-admin users
        $this->db->where('user_id', $user_id);
        $this->db->where('module', $module);
        $this->db->where('permission_type', $permission_type);
        $query = $this->db->get('permissions');
        
        return ($query->num_rows() > 0);
    }
         
}