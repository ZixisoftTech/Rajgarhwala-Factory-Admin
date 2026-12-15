<?php 
//return css
if(!function_exists('include_css')){
	function include_css($header_scripts = array() ) {
        if(!empty($header_scripts)  ) { 
            foreach($header_scripts as $script_names)
            {
                $checkjscss = explode('.',$script_names);
                $status = end($checkjscss);
                if($status == 'css')
                {
                    echo '<link rel="stylesheet" href="'.base_url().$script_names.'" > ';
                }
            }
        }
    }
}

// return js
if(!function_exists('include_js')){
	function include_js($header_scripts = array() ) { 
        if(!empty($header_scripts)  ) { 
            foreach($header_scripts as $script_names)
            {
                $checkjscss = explode('.',$script_names);
                $status = end($checkjscss);
                if($status == 'js')
                {
                    echo '<script src="'.base_url().$script_names.'"></script>';
                }
            }
        }
    }
}
if(!function_exists('header_menu')){
    function header_menu(){
        $ci =& get_instance();
        $base = base_url();
        $menu = array();
        $menu['base_url'] = $base;
        if($ci->session->userdata('role') == 'superadmin'){
        $menu = array(
            'Employees' => array(
                "Add"=>$base . "admin/add",
                "List"=> $base . "admin/employee",
            ),
            'Products' => $base . "admin/product_list",
            'Add Product' => $base . "admin/add_product",
            'Factory In' => $base . "admin/in_stock",
            'Factory Out' => $base . "admin/out_stock",
            'Showroom IN' => $base . "admin/showroom_in",
            'Showroom OUT' => $base . "admin/showroom_out",
            // 'Deleted' => $base . "admin/deleted_products",
            'Completed' => $base . "admin/completed_products",
            'Bypassed Products' => $base . "admin/bypassed_products",
            'Create  QR Code' => $base . "admin/create_qr",
            //'Create In House QR Code' => $base . "admin/create_qr_inhouse",
            //'Assign QR Code' => $base . "admin/assign_qr_page",
        );
    } else if($ci->session->userdata('role') == 'showroom'){
        $menu = array(
            'Assigned Products' => $base . "admin/assigned_products",
            'Assign Product' => $base . "admin/assign_product",
            'Factory In' => $base . "admin/in_stock",
            'Factory Out' => $base . "admin/out_stock",
            'Showroom IN' => $base . "admin/showroom_in",
            'Showroom OUT' => $base . "admin/showroom_out",
            // 'Deleted' => $base . "admin/deleted_products",
            'Completed' => $base . "admin/completed_products",
            'History' => $base . "admin/history",
        );
    } else {
        $menu = array(
            'Add Product' => $base . "admin/add_product",
            'Factory In' => $base . "admin/in_stock",
            'Factory Out' => $base . "admin/out_stock",
            'Showroom IN' => $base . "admin/showroom_in",
            'Showroom OUT' => $base . "admin/showroom_out",
            // 'Deleted' => $base . "admin/deleted_products",
            'Completed' => $base . "admin/completed_products",
            'History' => $base . "admin/history",
        );
    //     $menu = array(
    //         'Dashbord' => $base . "dashboard",
    //         'Users' => array(
    //             "List User"=> $base . "employee/user_list",
    //         ),
    //         'Client Management'=>array(
    //             "Client List"=>$base . "client_list",
    //         ),
    //         'Task Management'=>array(
    //             'Task List'=>$base . "task/list" 
    //         ),
    //         'Client Master Data' => $base . "client_master_data",
    //         'Client Wise Password' => $base . "client_password_data",
    //         'Leave'=>array(
    //             'Apply Leave'=>"$base/leave_request",
    //             'Leave Status'=>"$base/leave_status",
    //         ),
    //         'Reports'=>array(
    //             'User All Day Log'=>"$base"."all_day_log",
    //             'User All Task Log'=>"$base"."all_task_log",
    //             'Client Status'=>"$base"."client_status_log",
    //         )
    //     );   
    }
        return $menu;                                                                                                                 
    }
}
if(!function_exists('getDateFormat')){
  function getDateFormat($date, $is_time = false) {
    if ($is_time) {
      return date('d-M-Y H:i:s',strtotime($date));
    } else {
      return date('d-M-Y',strtotime($date));
    }
  }
}

if(!function_exists('getAdminUserType')){
    function getAdminUserType(){
        return 1;
    }
}
if(!function_exists('getEmployeeUserType')){
    function getEmployeeUserType(){
        return 2;
    }
}
if(!function_exists('meta_data')){
    function meta_data($user_id){
        $ci =& get_instance();
        $ci->db->select('meta_key,meta_value');
        $ci->db->from('atlas_user_meta');
        $ci->db->where(array('user_id' =>$user_id));
        $meta = $ci->db->get()->result_array();
        return $meta;                                                                                                                 
    }
}

// return time farmat 00:00:00 AM/PM
if(!function_exists('getTimeFormat')){
    function getTimeFormat($date){
        if($date != '') {
            return date('H:i:s A',strtotime($date));
        } else {
            return false;
        }
    }
}

// return time farmat 00:00:00
if(!function_exists('TimeFormat')){
    function TimeFormat($date){
        return date('H:i:s',strtotime($date));
    }
}

// convert timeformat in seconds
if(!function_exists('timeToSeconds')){
    function timeToSeconds($time) {
        $parts = explode(':', $time);
        return 3600*$parts[0] + 60*$parts[1] + $parts[2];
    }
}
// To display time in HH:MM:SS
function toTime($seconds) {
    $hours = floor($seconds/3600);
    $seconds -= $hours * 3600;
    $minutes = floor($seconds/60);
    $seconds -= $minutes * 60;
    return str_pad($hours,2,"0",STR_PAD_LEFT) . ':' . str_pad($minutes,2,"0",STR_PAD_LEFT) . ':' . str_pad($seconds,2,"0",STR_PAD_LEFT);
}

function checkUserExist($user_id)
{
    $ci =& get_instance();
    $where = "id = ".$user_id."";
    $query_menu = $ci->db->select('*')
                    ->from('users')
                    ->where($where)
                    ->get()
                    ->row();            
    if(!$query_menu){
        redirect(base_url('login/logout'));
    }              
}
?>