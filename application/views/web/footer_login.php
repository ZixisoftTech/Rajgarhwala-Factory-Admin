<script src="<?php echo base_url(); ?>assets/js/jquery-3.6.0.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/app.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script type="text/javascript">
$("#login_form").validate({
		rules: {
			user_email: {
		  		required: true,
				email: true
			},
			pass: "required",
			confirm_pass:"required",
		},
		messages: {
			user_email: {
		  		required: "Please enter Email ID.",
		 		email: "Please enter valid Email ID..!"
			},
			pass: "Enter your Password",
			confirm_pass:"Enter your Confirm Password"
		},
		errorClass: 'help-block',
        errorElement: 'span',
        highlight: function(element, errorClass, validClass) {
            $(element).parents('#form_signin').removeClass('has-success').addClass('has-error');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).parents('#form_signin').removeClass('has-error').addClass('has-success');
        }
	});
</script>