<style>
    .product-list {
        margin-top: 20px;
        /* cursor: pointer; */
    }

    .product-card {
        display: flex;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 15px;
        padding: 15px;
    }

    .product-location-img {
        width: 10px !important;
        height: 13px !important;
        margin-right: 5px !important;
    }

    .product-card img {
        width: 163px;
        height: 180px;
        border-radius: 8px;
        margin-right: 15px;
        background: 0;
    }

    .product-scan {
        padding: 9px 10px;
        margin-right: 10px;
        background: #FFEDD1;
        color: #DA8B14;
        border-radius: 5px;
        font-size: 12px;
    }

    .badge {
        padding: 5px 10px;
        background: #f4a261;
        color: white;
        border-radius: 5px;
        font-size: 12px;
    }

    .product-barcode {
        background: #E0E9FF;
        color: #5080FE;
        margin-right: 10px;
    }

    .badge.green {
        background: #C2F4E9;
        color: #1BA788;
    }

    .product-scan-img {
        width: 20px !important;
        height: 20px !important;
        background: #FFEDD1;
        color: #DA8B14;
        border-radius: 5px;
        font-size: 12px;
    }

    .location-tab {
        background: #FFF3E0;
        padding: 10px;
        border-radius: 20px;
    }

    .last-update {
        margin-left: 15px;
    }
</style>
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Bypassed Products List</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="<?= base_url('admin/bypassed_products') ?>">
                            <div class="row">
                                <div class="col-3">
                                    <label>From Date</label>
                                    <input type="date" class="form-control" id="f_date" name="f_date" value="<?= $this->input->get('f_date') ?>">
                                </div>
                                <div class="col-3">
                                    <label>To Date</label>
                                    <input type="date" class="form-control" id="t_date" name="t_date" value="<?= $this->input->get('t_date') ?>">
                                </div>
                                <div class="col-3">
                                    <label>Product Type</label>
                                    <select class="form-control" id="p_type" name="p_type">
                                        <option value="">Select Type</option>
                                        <option value="sofa" <?= $this->input->get('p_type') == 'sofa' ? 'selected' : '' ?>>Sofa</option>
                                        <option value="chair" <?= $this->input->get('p_type') == 'chair' ? 'selected' : '' ?>>Chair</option>
                                        <option value="in" <?= $this->input->get('p_type') == 'in' ? 'selected' : '' ?>>In House</option>
                                        <option value="ready" <?= $this->input->get('p_type') == 'ready' ? 'selected' : '' ?>>Readymade</option>
                                    </select>
                                </div>
                                <div class="col-3">
                                    <label>Current Location</label>
                                    <select class="form-control" id="c_location" name="c_location">
                                        <option value="">Select Location</option>
                                        <option value="factory" <?= $this->input->get('c_location') == 'factory' ? 'selected' : '' ?>>Factory</option>
                                        <option value="showroom" <?= $this->input->get('c_location') == 'showroom' ? 'selected' : '' ?>>Showroom</option>
                                        <option value="customer" <?= $this->input->get('c_location') == 'customer' ? 'selected' : '' ?>>Customer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2 mb-4">
                                <div class="col-3">
                                    <label>Created By</label>
                                    <select class="form-control" id="c_by" name="c_by">
                                        <option value="">Select Created By</option>
                                        <?php if (!empty($users)) {
                                            foreach ($users as $user) { ?>
                                                <option value="<?= $user['id']; ?>" <?= $this->input->get('c_by') == $user['id'] ? 'selected' : '' ?>><?= $user['name']; ?></option>
                                            <?php }
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-3">
                                    <label>Search</label>
                                    <input type="text" class="form-control" id="search" name="search" placeholder="Search...." value="<?= $this->input->get('search') ?>">
                                </div>
                                <div class="col-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success mt-2">Submit</button>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-12">
                                <?php if (!empty($bypassed_products)) {
                                    foreach ($bypassed_products as $row) { ?>
                                        <div class="product-list" data-id="<?= $row['id']; ?>">
                                            <div class="product-card">
                                                <?php if (!empty($row['photo'])) { ?>
                                                    <img src="<?= base_url('uploads/' . $row['photo']) ?>" alt="Product Image">
                                                <?php } else { ?>
                                                    <img src="<?= base_url('uploads/noimage.png') ?>" alt="No Image">
                                                <?php } ?>

                                                <div class="product-info">
                                                    <div class="d-flex m-2">
                                                        <?php if ($row['product_name']) { ?>
                                                            <h3><?= $row['product_name']; ?></h3>
                                                        <?php } ?>
                                                        
                                                        <button type="button" name="delete_product" class="btn btn-danger btn-sm" onclick="deleteBypassedProduct(<?= $row['id'] ?>)" style="margin-left: 10px; height: 35px;">Delete</button>
                                                    </div>
                                                    <p>
                                                        <span class="product-barcode badge">
                                                            <img src="<?= base_url() ?>image/barcode.png" class="product-scan-img">
                                                            <?= $row['product_code']; ?>
                                                        </span>
                                                        <?php if (!empty($row['bill_number'])) { ?>
                                                            <span class="product-type badge green" style="background-color: #17a2b8;">
                                                                <i class="la la-file-invoice" style="font-size: 16px;"></i> Bill No: <?= $row['bill_number']; ?>
                                                            </span>
                                                        <?php } ?>
                                                    </p>
                                                    <p>
                                                        <?php if (!empty($row['pickup_from'])) { ?>
                                                            <span class="location">
                                                                <img src="<?= base_url() ?>image/Vector.png" class="product-location-img" style="width: 10px !important; height: 13px !important;"> 
                                                                <span class="location-tab"><?= $row['pickup_from']; ?></span>
                                                            </span>
                                                        <?php } ?>
                                                        <?php if (!empty($row['drop_location'])) { ?>
                                                            <span class="location">
                                                                <span style="color: #5080fe;">--------</span>
                                                                <img src="<?= base_url() ?>image/Vector.png" class="product-location-img" style="width: 10px !important; height: 13px !important;"> 
                                                                <span class="location-tab"><?= $row['drop_location']; ?></span>
                                                            </span>
                                                        <?php } ?>
                                                        <span class="last-update">By: <?= !empty($row['added_by_name']) ? $row['added_by_name'] : $row['delivery_boy']; ?></span>
                                                        <span class="last-update" style="margin-left: 10px;"><?= date('d M Y h:i A', strtotime($row['created_at'])); ?></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }
                                } else { ?>
                                    <div class="text-center" style="padding: 20px;">
                                        <h4>No Bypassed Products Found</h4>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function deleteBypassedProduct(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "<?= base_url('admin/delete_bypassed_product/') ?>" + id,
                type: "POST",
                dataType: "json",
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire('Deleted!', 'Record has been deleted.', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                }
            });
        }
    });
}
</script>
</div>
