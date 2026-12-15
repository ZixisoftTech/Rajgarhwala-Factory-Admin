<!-- Page Content -->
<div class="content container-fluid">
	<!-- Page Header -->
	<div class="page-header">
		<div class="row align-items-center">
			<div class="col">
					<h3>Edit Product</h3>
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
								<h4 class="card-title mb-0">Product Information</h4>
							</div>
							<div class="card-body">
								<form action="<?php echo base_url('api/addStockWeb'); ?>" method="post" enctype="multipart/form-data" id="form_add_product" >
                                <input type="hidden" name="edit_img" id="edit_img" value="1">
									<div class="row">
										<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="required">Barcode</label>
                                            <input type="text" class="form-control" id="barcode_code" name="barcode_code" value="<?= $productdata['barcode_code'];?>" readonly>
                                        </div>

                                        <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="required">Product Name</label>
                                            <input type="text" class="form-control" id="product_name" name="product_name" value="<?= $productdata['name'];?>" readonly>
                                        </div>

                                        <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="required">Quantity</label>
                                            <input type="number" class="form-control" id="quentity" name="quentity" value="<?= $productdata['product_qty'];?>" readonly>
                                        </div>

                                        <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="required">Part Quantity</label>
                                            <input type="number" class="form-control" id="product_parts_qty" name="product_parts_qty" value="<?= $productdata['product_parts_qty'];?>" readonly>
                                        </div>

                                        <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="required">Image</label>
                                            <input type="file" class="form-control" id="front_img" name="front_img" accept="image/*" >
                                        </div>
									</div>
									<div class="text-end">
											<input class="btn  btn-primary" id="submit" name="submit" type="submit">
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

<script>
$(document).ready(function () {
	
    $("#form_add_product").validate({
		onfocusout:false,
		rules: {
			front_img:{
				required: true,
			}
		},
		messages : {
			front_img:{
				required: "Please select product image.",
			}
		}
	});
});
</script>
