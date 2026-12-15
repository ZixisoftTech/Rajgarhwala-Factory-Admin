<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <meta name="description" content="Smarthr - Bootstrap Admin Template">
		<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern, accounts, invoice, html5, responsive, CRM, Projects">
        <meta name="author" content="Dreamguys - Bootstrap Admin Template">
        <meta name="robots" content="noindex, nofollow">
        <title>Login</title>
    </head>
    <body class="account-page">
        <div class="main-wrapper">
			<div class="account-content">
				<div class="container">
					<div class="account-logo">
						<a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>/image/logo.png" alt=""></a>
					</div>
					<div class="account-box">
						<div class="account-wrapper">
							<h3 class="account-title">Login</h3>
							<p class="account-subtitle">Access to our dashboard</p>
							<form method="POST" action="<?php echo base_url(); ?>login/loginprocess" name="login" id="login_form">
							        <?php if($this->session->flashdata('message')){ ?>
										<?= $this->session->flashdata('message'); ?>
									<?php } ?>
								<div class="form-group">
									<label>Email Address</label>
									<input class="form-control" type="Email" name="email">
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col">
											<label>Password</label>
										</div>
										<!-- <div class="col-auto">
											<a class="text-muted" href="<?php echo base_url('forgot_password');?>">
												Forgot password?
											</a>
										</div> -->
									</div>
									<input class="form-control" type="password" name="password">
									<!-- <div class="checkbox">
									<label>
									<input Type="checkbox" name="remember_me" value="remember_me">
										Remember Me </label> 
									</div> -->
								</div>
								<div class="form-group text-center">
									<button class="btn btn-primary account-btn" type="submit" name="login">Login</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
        </div>
    </body>
</html>
