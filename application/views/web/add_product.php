<!-- Page Content -->
<div class="content container-fluid">
	<!-- Page Header -->
	<div class="page-header">
		<div class="row align-items-center">
			<div class="col">
					<h3>Add Product</h3>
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
								<form action="<?php echo base_url('api/addStockWeb'); ?>" method="post" enctype="multipart/form-data" id="form_add_product" >
									<div id="product_wrapper">
										<div class="product_block border p-3 mb-3">
											<div class="row">
												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Product Type</label>
													<select class="form-control" id="product_type"  name="product_type[]">
														<option value="">Select Role</option>
														<option value="inhouse">In House</option>
														<option value="readymade">Readymade</option>
														<option value="sofa">Sofa</option>
														<option value="chair">Chair</option>
													</select>
												</div>

												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">QR Code</label>
													<input type="text" class="form-control" id="barcode_code" name="barcode_code[]" value="">
												</div>

												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Product Name</label>
													<input type="text" class="form-control" id="product_name" name="product_name[]" value="">
												</div>

												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Quantity</label>
													<input type="number" class="form-control" id="quentity" name="quentity[]" value="">
												</div>

												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Part Quantity</label>
													<input type="number" class="form-control" id="product_parts_qty" name="product_parts_qty[]" value="">
												</div>
												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Code</label>
													<input type="text" class="form-control" id="part_code" name="part_code[]" placeholder="Enter Code">
												</div>
											
												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Size & Configuration</label>
													<input type="text" class="form-control" id="part_size_config" name="part_size_config[]" placeholder="Eg: 10x20, 4GB RAM">
												</div>
											
												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Type</label>
													<input type="text" class="form-control" id="part_type" name="part_type[]" placeholder="Eg: Electrical, Mechanical">
												</div>
												
												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="">CS Number</label>
													<input type="text" class="form-control" id="cs_no" name="cs_no[]" value="">
												</div>

												<div class="col-sm-12 col-lg-6 col-md-6 mb-3">
													<label class="required">Image</label>
													<input type="file" class="form-control" id="front_img" name="front_img[]" value="">
												</div>
												 <div class="col-md-12 text-end">
													<button type="button" class="btn btn-danger remove_block">
														Remove
													</button>
												</div>

											</div>
										</div>
									</div>
									<div class="text-end mb-3">
										<button type="button" class="btn btn-success" id="add_more">➕ Add More</button>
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
			product_type : {
				required: true,
			},
			barcode_code: {
                required: true,
            },
			quentity: {
				required: true,
				// check_email: true
			},
			product_parts_qty: {
				required: true,
			},
			front_img:{
				required: true,
			}
		},
		messages : {
			product_type: {
				required: "Please select product type."
			},
			barcode_code: {
				required: "Please enter barcode."
			},
			quentity: {
				required: "Please enter quantity.",
				// email: "Please enter valid Email Address."
			},
			product_parts_qty: {
				required: "Please enter product parts quantity."
			},
			front_img:{
				required: "Please select product image.",
			}
		}
	});
});
// document.addEventListener('DOMContentLoaded', function () {

//     const wrapper = document.getElementById('product_wrapper');
//     const addMoreBtn = document.getElementById('add_more');

//     const firstBlock = wrapper.querySelector('.product_block');
//     const removeBtnFirst = firstBlock.querySelector('.remove_block');
//     if (removeBtnFirst) removeBtnFirst.style.display = 'none';

//     // ✅ Validate first block
//     function validateFirstBlock() {
//         const inputs = firstBlock.querySelectorAll('input, select');
//         let allFilled = true;

//         inputs.forEach(input => {
//             if (input.type === 'file') {
//                 if (input.files.length === 0) allFilled = false;
//             } else if (input.value.trim() === '') {
//                 allFilled = false;
//             }
//         });

//         if (!allFilled) {
//             alert("Please fill in all the fields in the Product block first.");
//             return false;
//         }

//         for (let field of firstBlock.querySelectorAll('[required]')) {
//             if (!field.checkValidity()) {
//                 field.reportValidity();
//                 return false;
//             }
//         }

//         return true;
//     }

//     // ✅ Add More Click
//     addMoreBtn.addEventListener('click', function () {

//         if (!validateFirstBlock()) return;

//         const clone = firstBlock.cloneNode(true);

//         const firstInputs = firstBlock.querySelectorAll('input, select');
//         const cloneInputs = clone.querySelectorAll('input, select');

//         firstInputs.forEach((el, index) => {
//             const cloneEl = cloneInputs[index];

//             // 🔥 File and Barcode blank rahenge
//             if (el.type === 'file' || el.name === 'barcode_code[]') {
//                 cloneEl.value = '';
//             } 
//             // ✅ Baaki sab copy
//             else {
//                 cloneEl.value = el.value;
//             }
//         });

//         // ✅ Remove required from clone
//         clone.querySelectorAll('[required]').forEach(el => {
//             el.removeAttribute('required');
//         });

//         // Sirf barcode required
//         const qr = clone.querySelector('[name="barcode_code[]"]');
//         if (qr) qr.setAttribute('required', 'required');

//         // ✅ Show remove button
//         const removeBtnClone = clone.querySelector('.remove_block');
//         if (removeBtnClone) removeBtnClone.style.display = 'inline-block';

//         wrapper.appendChild(clone);
//     });

//     // ✅ Remove block
//     document.addEventListener('click', function (e) {
//         if (e.target.classList.contains('remove_block')) {
//             e.target.closest('.product_block').remove();
//         }
//     });

// });

document.addEventListener('DOMContentLoaded', function () {

    const wrapper = document.getElementById('product_wrapper');
    const addMoreBtn = document.getElementById('add_more');

    const firstBlock = wrapper.querySelector('.product_block');
    const removeBtnFirst = firstBlock.querySelector('.remove_block');

    // First block remove button hide
    if (removeBtnFirst) removeBtnFirst.style.display = 'none';

    // ================= VALIDATE FIRST BLOCK =================
    function validateFirstBlock() {
        const inputs = firstBlock.querySelectorAll('input, select, textarea');
        let allFilled = true;

        inputs.forEach(input => {
            if (input.type === 'file') {
                if (input.files.length === 0) allFilled = false;
            } else if (input.value.trim() === '') {
                allFilled = false;
            }
        });

        if (!allFilled) {
            alert("Please fill in all the fields in the Product block first.");
            return false;
        }

        for (let field of firstBlock.querySelectorAll('[required]')) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }

        return true;
    }

    // ================= ADD MORE CLICK =================
    addMoreBtn.addEventListener('click', function () {

        if (!validateFirstBlock()) return;

        const clone = firstBlock.cloneNode(true);

        const firstInputs = firstBlock.querySelectorAll('input, select, textarea');
        const cloneInputs = clone.querySelectorAll('input, select, textarea');

        // Copy values but clear barcode & file
        firstInputs.forEach((el, index) => {
            const cloneEl = cloneInputs[index];

            if (el.type === 'file' || el.name === 'barcode_code[]') {
                cloneEl.value = '';
            } else {
                cloneEl.value = el.value;
            }
        });

        // ================= HIDE ALL FIELDS EXCEPT BARCODE =================
        clone.querySelectorAll('input, select, textarea').forEach(field => {

            if (field.name !== 'barcode_code[]') {

                const parentGroup = field.closest('.form-group') || field.parentElement;
                if (parentGroup) parentGroup.style.display = 'none';
            }
        });

        // ================= REMOVE REQUIRED =================
        clone.querySelectorAll('[required]').forEach(el => {
            el.removeAttribute('required');
        });

        // Only barcode required
        const barcodeField = clone.querySelector('[name="barcode_code[]"]');
        if (barcodeField) {
            barcodeField.setAttribute('required', 'required');

            const barcodeGroup = barcodeField.closest('.form-group') || barcodeField.parentElement;
            if (barcodeGroup) barcodeGroup.style.display = 'block';
        }

        // Show remove button
        const removeBtnClone = clone.querySelector('.remove_block');
        if (removeBtnClone) removeBtnClone.style.display = 'inline-block';

        wrapper.appendChild(clone);
    });

    // ================= REMOVE BLOCK =================
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove_block')) {
            const block = e.target.closest('.product_block');
            if (block) block.remove();
        }
    });

});

</script>
