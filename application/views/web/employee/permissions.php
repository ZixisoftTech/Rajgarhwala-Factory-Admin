<!-- Page Content -->
<div class="content container-fluid">

	<!-- Page Header -->
	<div class="page-header">
		<div class="row align-items-center">
			<div class="col">
				<h3 class="page-title">Employee Permissions</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item active">Employee Permissions</li>
				</ul>
			</div>
		</div>
	</div>
	<!-- /Page Header -->	
	<span id="message_id"><?php echo $this->session->flashdata('message'); ?></span>
	<div class="row">
		<div class="col-md-12">
        <form action="<?=base_url('admin/save_permissions');?>" id="permissionsForm" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
            
            <div class="table-section">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Module</th>
                            <th class="text-center">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- In Stock Product Module -->
                        <tr>
                            <td><strong>In Stock Product</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="in_stock_product_view" name="permissions[in_stock_product][view]" value="1" <?php echo (isset($permissions['in_stock_product']) && in_array('view', $permissions['in_stock_product'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="in_stock_product_view"></label>
                                </div>
                            </td>
                        </tr>

                        <!-- Out Stock Product Module -->
                        <tr>
                            <td><strong>Out Stock Product</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="out_stock_product_view" name="permissions[out_stock_product][view]" value="1" <?php echo (isset($permissions['out_stock_product']) && in_array('view', $permissions['out_stock_product'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="out_stock_product_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Product Details</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="product_details_view" name="permissions[product_details][view]" value="1" <?php echo (isset($permissions['product_details']) && in_array('view', $permissions['product_details'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="product_details_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Production Date</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="product_date_view" name="permissions[product_date][view]" value="1" <?php echo (isset($permissions['product_date']) && in_array('view', $permissions['product_date'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="product_date_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Product Name</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="product_name_view" name="permissions[product_name][view]" value="1" <?php echo (isset($permissions['product_name']) && in_array('view', $permissions['product_name'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="product_name_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Code</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="code_view" name="permissions[code][view]" value="1" <?php echo (isset($permissions['code']) && in_array('view', $permissions['code'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="code_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Size</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="size_view" name="permissions[size][view]" value="1" <?php echo (isset($permissions['size']) && in_array('view', $permissions['size'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="size_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Type</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="type_view" name="permissions[type][view]" value="1" <?php echo (isset($permissions['type']) && in_array('view', $permissions['type'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="type_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Quantity</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="qty_view" name="permissions[qty][view]" value="1" <?php echo (isset($permissions['qty']) && in_array('view', $permissions['qty'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="qty_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Parts Quantity</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="prt_qty_view" name="permissions[prt_qty][view]" value="1" <?php echo (isset($permissions['prt_qty']) && in_array('view', $permissions['prt_qty'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="prt_qty_view"></label>
                                </div>
                            </td>
                        </tr>
                        <!-- <tr>
                            <td><strong>0.1</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="zero_one_view" name="permissions[zero_one][view]" value="1" <?php echo (isset($permissions['zero_one']) && in_array('view', $permissions['zero_one'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="zero_one_view"></label>
                                </div>
                            </td>
                        </tr> -->
                        <tr>
                            <td><strong>C.S. No</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="cs_no_view" name="permissions[cs_no][view]" value="1" <?php echo (isset($permissions['cs_no']) && in_array('view', $permissions['cs_no'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="cs_no_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Barcode</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="barcode_view" name="permissions[barcode][view]" value="1" <?php echo (isset($permissions['barcode']) && in_array('view', $permissions['barcode'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="barcode_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>MRP</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="mrp_view" name="permissions[mrp][view]" value="1" <?php echo (isset($permissions['mrp']) && in_array('view', $permissions['mrp'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="mrp_view"></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Make</strong></td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="make_view" name="permissions[make][view]" value="1" <?php echo (isset($permissions['make']) && in_array('view', $permissions['make'])) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="make_view"></label>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 w-100 form-submit-btn"><button type="submit" class="btn btn-primary">Submit</button></div>
            </form>
		</div>
	</div>
</div>

<!-- /Page Content -->