<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <meta name="description" content="Smarthr - Bootstrap Admin Template">
        <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern, accounts, invoice, html5, responsive, CRM, Projects">
        <meta name="author" content="Dreamguys - Bootstrap Admin Template">
        <meta name="robots" content="noindex, nofollow">
        <title>RAJGARHWALA</title>
        
        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url() ?>assets/img/favicon.png">
        
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
        
        <!-- Fontawesome CSS -->
        <link rel="stylesheet" href="<?php echo base_url('assets/css/font-awesome.min.css'); ?>">
        
        <!-- Lineawesome CSS -->
        <link rel="stylesheet" href="<?php echo base_url('assets/css/line-awesome.min.css'); ?>">
        
        <!-- Chart CSS -->
        <link rel="stylesheet" href="<?php echo base_url('assets/plugins/morris/morris.css'); ?>">

    
        <!-- Main CSS -->
        <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/css/common.css'); ?>">
        <script src="<?php echo base_url() ?>assets/js/jquery-3.6.0.min.js"></script>
        <link href="<?php echo base_url(); ?>assets/css/jquery-ui.css" rel="stylesheet">
        <!-- Datatable CSS -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/dataTables.bootstrap4.min.css">
        <!-- Datetimepicker CSS -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap-datetimepicker.min.css">
        <!-- Select2 CSS -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/select2.min.css">
        <?php 
        if(!empty($css)) {
            echo include_css($css);
        }
        ?>
        <script type="text/javascript">
            var BaseUrl = '<?php echo base_url(); ?>';
        </script>
    </head>
    
    <body>
        <!-- Main Wrapper -->
        <div class="main-wrapper">          
            <!-- Page Wrapper -->
            <div class="page-wrapper">

            <div class="header">
                        
                <!-- Logo -->
                <div class="header-left">
                    <a href="" class="logo">
                        <img src="<?php echo base_url() ?>/image/logorajgarhwala.png" width="200" height="40" alt="">
                    </a>
                </div>
                <!-- /Logo --> 
                
                <a id="mobile_btn" class="mobile_btn" href="#sidebar"><i class="fa fa-bars"></i></a>
               
                <!-- Header Menu -->
                <ul class="nav user-menu">
                    <li class="nav-item">
                        <a href="<?php echo base_url('login/logout'); ?>" class="nav-link" title="Logout" style="display: flex; align-items: center; gap: 5px;">
                            <i class="fa fa-power-off"></i> <span>Logout</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown has-arrow main-drop">
                        <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                            <?php 
                                 $user_image = '';
                                 $user_id = $this->session->all_userdata()['id'];
                                 $data = $this->db->query("SELECT * FROM `users` WHERE `id` = " . $user_id)->row(); 
                            ?>
                            <span class="user-img"><img src="<?php echo base_url() ?>assets/img/profiles/avatar-21.jpg" alt="">
                            <span class="status online"></span></span>
                            <span><?php echo  ucfirst($data->name); ?> </span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="<?php echo base_url('login/logout'); ?>">Logout</a>
                        </div>
                    </li>
                </ul>
                <!-- /Header Menu -->
                
                <!-- Mobile Menu -->
                <div class="dropdown mobile-user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo base_url('login/logout'); ?>">Logout</a>
                    </div>
                </div>
                <!-- /Mobile Menu -->
            </div>
            <div class="sidebar" id="sidebar">
                <div class="sidebar-inner slimscroll">
                    <div id="sidebar-menu" class="sidebar-menu">
                        <ul>
                        <?php  
                         $class = array(
                            'Employees'=>'la la-users',
                            'Products'=>"la la-list",
                            'Factory In'=>"la la-list",
                            'Factory Out'=>"la la-list",
                            'Deleted'=>"la la-list",
                            'Completed'=>"la la-list",
                            'Bypass'=>"la la-list",
                            'Bypassed Products'=>"la la-share",
                            'Showroom IN'=>"la la-sign-in",
                            'Showroom OUT'=>"la la-sign-out",
                            'Create  QR Code'=>"la la-qrcode",
                            'Create QR Code'=>"la la-qrcode",
                            'Assigned Products'=>"la la-list",
                            'Assign Product'=>"la la-user-plus",
                            'Add Product'=>"la la-plus",
                            'History'=>"la la-history",
                        );
                         $menu = header_menu();
                        foreach($menu as $mainMenuName => $innermenu){ 
                            if(is_array($innermenu)){  ?>
                                 <li class="submenu">
                                    <a href="#" class=""><i class="<?php foreach($class as $key => $value ){ if(trim($key) == trim($mainMenuName)) echo $value; } ?>"></i> <span><?php echo $mainMenuName ; ?></span> <span class="menu-arrow"></span></a>
                                    <ul style="display: none;">
                                    <?php foreach($innermenu as $submenus => $suburl){  ?>
                                        <li><a href="<?php echo $suburl ?>"><?php echo $submenus; ?></a></li>
                                        <?php } ?>
                                    </ul>
                                </li>
                                <?php }else{ 
                                    $is_permission = 1;
                                    if($mainMenuName == 'Factory In') {
                                        $is_permission = $this->Commonmodel->check_permission($this->session->userdata('id'), 'in_stock_product', 'view');
                                    }
                                    if($mainMenuName == 'Factory Out') {
                                        $is_permission = $this->Commonmodel->check_permission($this->session->userdata('id'), 'out_stock_product', 'view');
                                    }
                                    if($is_permission == 1) {
                                    ?>
                                <li class="">
                                <a href="<?php echo $innermenu ; ?>"><i class="<?php foreach($class as $key => $value ){ if(trim($key) == trim($mainMenuName)) echo $value; } ?>"></i> <span><?php echo $mainMenuName ; ?> </span></a>
                              </li>
                            <?php }
                              }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>