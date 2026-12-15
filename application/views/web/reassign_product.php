<!-- Page Content -->
<div class="content container-fluid">
	<!-- Page Header -->
	<div class="page-header">
		<div class="row align-items-center">
			<div class="col">
					<h3>Re-Assign Product</h3>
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
								<?php 
								// echo '<pre>'; print_r($_SESSION); exit;
								?>
								<form action="<?php echo base_url('api/assignproductWeb'); ?>" method="post" enctype="multipart/form-data" id="form_add_product" >
									<div class="row">
                                        <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="required">Type</label>
                                            <select class="form-control" name="type_hid" disabled>
                                                <option value="">Select Type</option>
                                                <option value="1" selected>Assign</option>
                                                <option value="0">Display</option>
                                            </select>
                                            <input type="hidden" id="type" name="type" value="1">
                                        </div>

										<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="required">Barcode</label>
                                            <input type="text" class="form-control" id="product_id" name="product_id" value="<?=$assign_data['product_code']?>" readonly>
                                        </div>
                                    </div>

                                    <div class="assign-section">
                                        <div class="row">
                                            <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                                <label class="">Assign To</label>
                                                <select class="form-control" id="assign_to"  name="assign_to">
                                                    <?php if($delivery_boys){
                                                        foreach($delivery_boys as $val){ 
                                                            $selected = '';
                                                            if($val['id'] == $assign_data['user_id']){
                                                                $selected = 'selected';
                                                            }
                                                            ?>
                                                            <option value="<?=$val['id'];?>" <?=$selected?>><?=$val['name'];?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                            </div>
    
                                            <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                                <label class="">Bill No</label>
                                                <input type="text" class="form-control" id="bill_no" name="bill_no" value="<?=$assign_data['bill_no']?>" readonly>
                                            </div>
    
                                            <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                                <label class="">Pickup From</label>
                                                <select class="form-control" id="pickup_from"  name="pickup_from" disabled>
                                                    <option value="">Select Type</option>
                                                    <option value="Factory" <?php if($assign_data['pickup_from'] == 'Factory') { echo 'selected';} ?>>Factory</option>
                                                    <option value="Showroom" <?php if($assign_data['pickup_from'] == 'Showroom') { echo 'selected';} ?>>Showroom</option>
                                                </select>
                                            </div>
                                            <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                                <label class="">Address</label>
                                                <input type="Text" class="form-control" id="address" name="address" value="<?=$assign_data['address']?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="row">
                                        <div class="col-sm-12 col-lg-6 col-md-6 mb-3">
                                            <label class="">Image</label> 
                                            <input type="file" class="form-control" id="front_img" name="front_img" value="">
                                        </div>
									</div> -->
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
$(document).on('change', '#type', function(){
    $('.assign-section').css('display','none');
    if($(this).val() == 1){
        $('.assign-section').css('display','block');
    }
});
$(document).ready(function () {
	
    $("#form_add_product").validate({
		onfocusout:false,
		rules: {
            type: {
                required: true,
            },
			product_id : {
				required: true,
			}
		},
		messages : {
            type: {
				required: "Please select type."
			},
			product_id: {
                required: "Please enter barcode."
			}
		}
	});
});
</script>
