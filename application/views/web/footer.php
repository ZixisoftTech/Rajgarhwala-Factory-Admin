</div>
			<!-- /Page Wrapper -->
			
        </div>
		<!-- /Main Wrapper -->
		<!-- Datatable JS -->
		<script src="<?php echo base_url(); ?>assets/js/jquery.dataTables.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/dataTables.bootstrap4.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/select2.min.js"></script>
		<!-- Datetimepicker JS -->
		<script src="<?php echo base_url(); ?>assets/js/moment.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/bootstrap-datetimepicker.min.js"></script>
		<!-- jQuery -->
        <?php if(!empty($js)) {
			echo include_js($js);
		 } ?>
       
		<!-- Bootstrap Core JS -->
        <script src="<?php echo base_url() ?>assets/js/bootstrap.bundle.min.js"></script>
		
		<!-- Slimscroll JS -->
		<script src="<?php echo base_url() ?>assets/js/jquery.slimscroll.min.js"></script>
		
		<!-- Chart JS -->
		<script src="<?php echo base_url() ?>assets/plugins/morris/morris.min.js"></script>
		<script src="<?php echo base_url() ?>assets/plugins/raphael/raphael.min.js"></script>
		<!-- <script src="<?php echo base_url() ?>assets/js/chart.js"></script> -->
		<script src="<?php echo base_url(); ?>assets/js/jquery.validate.min.js"></script>
		<!-- Custom JS -->
		<script src="<?php echo base_url() ?>assets/js/app.js"></script>
		<script src="<?php echo base_url() ?>assets/js/sweetalert.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/jquery-ui.min.js"></script>
    </body>
</html>