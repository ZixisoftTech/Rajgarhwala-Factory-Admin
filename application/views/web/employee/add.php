<!-- Page Content -->
<div class="content container-fluid">
	<!-- Page Header -->
	<div class="page-header">
		<div class="row align-items-center">
			<div class="col">
				<?php if(isset($uid) && $uid != NULL || $uid != ''){ ?>
					<h3>Edit User</h3>
					<ul class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?php echo base_url('admin/employee');?>">Employees</a></li>
						<li class="breadcrumb-item active">Edit User</li>
					</ul>
				<?php } else { ?>
					<h3>Add User</h3>
					<ul class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?php echo base_url('admin/employee');?>">Employees</a></li>
						<li class="breadcrumb-item active">Add User</li>
					</ul>
				<?php } ?>	
			</div>
		</div>
	</div>
	<!-- /Page Header -->
	<span id="message_id"><?php echo $this->session->flashdata('message'); ?></span>
	<div class="row">
		<div class="col-lg-12 col-md-12">
			<section class="dash-section">
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title mb-0">Employee Information</h4>
							</div>
							<div class="card-body">
							<?php 
								$uid = $uid != '' ? $uid : '';
								if(!isset($process)){
									$type = 'UPD';
									$url = base_url('admin/update/'.$uid);

								}else{ 
									$uid = '';
									$type = 'INS';
									$url = 	base_url('admin/add_user');
								}
								?>
								<form action="<?php echo $url; ?>" method="post" enctype="multipart/form-data" id="form_signup" >
									<input type="hidden" value="<?php echo $uid; ?>" name="user_id" id="user_id" >
									<div class="row">
										<div class="col-xl-6">
											<div class="form-group row">
												<label class="col-lg-3 col-form-label required">Employee Role</label>
												<div class="col-lg-9">
                                                    <select class="form-control" id="role"  name="role">
                                                        <option value="">Select Role</option>
                                                        <option value="admin"  <?php if(!empty($user_data['role']) && $user_data['role'] == 'admin') { echo "selected"; } ?> >admin</option>
                                                        <option value="factory" <?php if(!empty($user_data['role']) && $user_data['role'] == 'factory') { echo "selected"; } ?> >Factory</option>
                                                        <option value="delivery" <?php if(!empty($user_data['role']) && $user_data['role'] == 'delivery') { echo "selected"; } ?> >Delivery</option>
                                                        <option value="showroom"  <?php if(!empty($user_data['role']) && $user_data['role'] == 'showroom') { echo "selected"; } ?> >Showroom</option>
                                                    </select>
												</div>
											</div>
											
											<div class="form-group row">
												<label class="col-lg-3 col-form-label required">Email</label>
												<div class="col-lg-9">
                                                    <input type="email" class="form-control" id="email" name="email" value="<?php if(!empty($user_data['email'])){ echo $user_data['email']; } ?>">
                                                    <!-- <input type="email" value="<?php echo @$user_data->email_id; ?>" class="form-control" onblur="check_mail('<?php echo $type; ?>','<?php echo $uid ?>')" name="email" id="email"> -->
												</div>
											</div>
											
                                            <div class="form-group row">
                                                <?php if(!empty($user_data)){  ?> 
												<label class="col-lg-3 col-form-label">Password</label>
                                                <input type="hidden" value="<?php echo $user_data['password']; ?>" id="hid" name="hidden_pass" class="form-control">
												<?php } else {  ?>
												<label class="col-lg-3 col-form-label required">Password</label>
                                                <?php } ?>
												<div class="col-lg-9">
                                                    <input type="password" id="<?php $pass="password";  if(!empty($user_data)){ echo "up_pass"; } else { echo $pass;  }  ?>" name="<?php $pass="password";  if(!empty($user_data)){ echo "update_pass"; } else { echo $pass;  }  ?>" class="form-control">
												</div>
											</div>
                                            
										</div>
                                        <div class="col-xl-6">
                                            <div class="form-group row">
                                                <label class="col-lg-3 col-form-label required">Employee Name</label>
												<div class="col-lg-9">
                                                    <input type="text" class="form-control" id="name" name="name" value="<?php if(!empty($user_data['name'])){ echo $user_data['name']; } ?>">
												</div>
											</div>

                                            <div class="form-group row">
												<label class="col-lg-3 col-form-label">Contact No.</label>
												<div class="col-lg-9">
                                                    <input type="number" class="form-control" id="number" name="number" value="<?php if(!empty($user_data['phone'])){ echo $user_data['phone']; } ?>">
												</div>
											</div>

                                            <div class="form-group row">
                                                <?php if(!empty($user_data)){  ?> 
												<label class="col-lg-3 col-form-label">Confirm Password</label>
												<?php } else {  ?>
												<label class="col-lg-3 col-form-label required">Confirm Password</label>
                                                <?php } ?>
												<div class="col-lg-9">
                                                    <input type="password" class="form-control" id="confirmpassword" name="<?php $cpass="confirmpassword";  if(!empty($user_data)){ echo "update_cpass"; } else { echo $cpass;  }  ?>">
												</div>
											</div>
                                        </div>
									</div>
									<div class="text-end">
										<?php if($type == 'UPD') {?>
											<input class="btn  btn-primary" id="update" name="update"  value="Update" type="submit" />
										<?php } else {?>
											<input class="btn  btn-primary" id="submit" name="submit" type="submit">
										<?php } ?>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>
</div>
