<?php
$details_permission = $this->Commonmodel->check_permission($this->session->userdata('id'), 'product_details', 'view');

foreach ($productdata as $productdataval) { ?>
    <div class="product-list" data-id="<?= $productdataval['barcode_code']; ?>">
        <div class="product-card">
            <?php if (!empty($productdataval['front_img'])) { ?>
                <img src="<?php echo base_url() ?>uploads/<?php echo $productdataval['front_img']; ?>" alt="Chair">
            <?php } else { ?>
                <img src="<?php echo base_url() ?>uploads/noimage.png" alt="Chair">
            <?php } ?>

            <div class="product-info">
                <div class="d-flex m-2">
                    <?php if ($productdataval['name']) { ?>
                        <h3><?php echo $productdataval['name']; ?> </h3> <?php } ?>
                    <?php if (@$deleted != 1 && @$completed != 1) {
                        if (@$instock == 1) { ?>
                            <a href="<?= base_url() ?>admin/edit_image/<?php echo rtrim(strtr(base64_encode($productdataval['barcode_code']), '+/', '-_'), '='); ?>"
                                class="btn btn-primary" style="margin-left: 10px;" id="edit_image" name="edit_image"
                                type="button"><i class="la la-edit"></i></a>
                        <?php }
                        if (@$assigned == 1) { ?>
                            <a href="<?= base_url() ?>admin/reassign/<?php echo rtrim(strtr(base64_encode($productdataval['barcode_code']), '+/', '-_'), '='); ?>"
                                class="btn btn-primary" style="margin-left: 10px;" id="edit_image" name="edit_image"
                                type="button"><i class="la la-edit"></i></a>
                        <?php }
                    }
                    if ($details_permission == 1) {
                        ?>
                        <a href="javascript:void(0)" class="view-details-btn" style="color:green; margin-left: 10px;" data-id="<?=$productdataval['barcode_code'];?>" id="view_details_<?=$productdataval['barcode_code'];?>" name="view_details" type="button"><i class="la la-info-circle" style="font-size: 30px;"></i></a>
                    <?php }
                    if (@$deleted != 1 && @$completed != 1) { ?>
                        <?php if ($this->session->userdata('role') == 'superadmin' || $this->session->userdata('role') == 'admin') { ?>
                            <input type="checkbox" name="remove_product[]" class="remove-product"
                                value="<?= $productdataval['barcode_code']; ?>" style="margin-left: 10px; width:25px; height:35px;">
                            <input type="button" name="complete_product" class="btn btn-secondary complete-product" value="Complete"
                                data-id="<?= $productdataval['barcode_code']; ?>" style="margin-left: 10px;">
                            <?php if (@$instock == 1 && $this->session->userdata('role') == 'superadmin') { ?>
                                <button type="button" class="btn btn-warning bypass-product-btn"
                                    data-id="<?= $productdataval['barcode_code']; ?>" data-name="<?= $productdataval['name']; ?>"
                                    style="margin-left: 10px; color: #fff;">Bypass</button>
                            <?php } ?>
                        <?php }
                    } ?>
                </div>
                <p>
                    <span class="product-scan">
                        <img src="<?php echo base_url() ?>image/product_scan.png" class="product-scan-img">
                        <?php echo $productdataval['product_code']; ?>
                    </span>
                    <span class="product-barcode badge">
                        <img src="<?php echo base_url() ?>image/barcode.png" class="product-scan-img">
                        <?php echo $productdataval['barcode_code']; ?>
                    </span>
                    <?php if (!empty($productdataval['product_cat'])) { ?> <span class="product-type badge green"><img
                                src="<?php echo base_url() ?>image/box_open_icon.png" class="product-scan-img">
                            <?php echo $productdataval['product_cat']; ?></span><?php } ?>
                </p>
                <p>
                    <?php if (!empty($productdataval['pickup_location'])) { ?><span class="location"><img
                                src="<?php echo base_url() ?>image/Vector.png" class="product-location-img"
                                style="width: 10px !important; height: 13px !important;"> <span
                                class="location-tab"><?php if (!empty($productdataval['pickup_location'])) {
                                    echo $productdataval['pickup_location'];
                                } ?></span></span>
                    <?php } ?>
                    <?php if (!empty($productdataval['drop_location'])) { ?><span class="location"><span
                                style="color: #5080fe;">--------</span><img src="<?php echo base_url() ?>image/Vector.png"
                                class="product-location-img" style="width: 10px !important; height: 13px !important;"> <span
                                class="location-tab"><?php echo $productdataval['drop_location']; ?></span></span><?php } ?>
                    <span class="last-update">Last Update By: <?php echo $productdataval['user_name']; ?></span>
                </p>
            </div>
        </div>
    </div>
<?php } ?>