<style>
    .product-list {
        margin-top: 20px;
        cursor: pointer;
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
        background: #E0E9FF;
        /*padding: 8px 15px 8px 7px;*/
        color: #5080FE;
        margin-right: 10px;
    }

    .badge.green {
        background: #C2F4E9;
        color: #1BA788;
    }

    .location {
        /* margin-right: 10px; */
    }

    .product-scan-img {
        width: 20px !important;
        height: 20px !important;
        /*padding: 8px 15px 8px 7px;*/
        background: #FFEDD1;
        color: #DA8B14;
        border-radius: 5px;
        font-size: 12px;
    }

    .product-filter-img {
        background: 0;
    }

    .location-tab {
        background: #FFF3E0;
        padding: 10px;
        border-radius: 20px;
    }

    .last-update {
        margin-left: 15px;
    }


    /* Modal Background */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        overflow: scroll;
    }

    /* Modal Content */
    .modal-content {
        overflow: auto;
        background-color: white;
        margin: 5% auto;
        padding: 20px;
        width: 50%;
        border-radius: 10px;
        position: relative;
    }

    /* Close Button */
    .close {
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 25px;
        cursor: pointer;
    }

    .timeline-head {
        display: flex;
        align-items: center;
        gap: 15px;
        /* Space between elements */
    }

    .icon {
        width: 20px;
        /* Adjust icon size */
        height: 20px;
    }

    .date-time {
        display: flex;
        flex-direction: column;
        font-size: 14px;
        color: gray;
    }

    .title {
        font-weight: bold;
        font-size: 16px;
        color: #007BFF;
        /* Blue color */
    }

    .timeline-item {
        display: flex;
        align-items: center;
        gap: 10px;
        /* Space between elements */
    }

    .timeline-line {
        width: 2px;
        height: 30px;
        margin-left: 8px;
        background: repeating-linear-gradient(to bottom,
                #007BFF,
                #007BFF 2px,
                transparent 2px,
                transparent 4px);
    }

    .timeline .timeline-head .icon {
        width: 28px;
        /* Adjust icon size */
        height: 28px;
    }

    .text {
        font-size: 14px;
        color: gray;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .modal-content {
            width: 80%;
        }
    }
</style>
<main class="content">
    <?php //echo '<Pre>'; print_r($_SESSION); exit;
    if ($this->session->flashdata('message')) { ?>
        <?= $this->session->flashdata('message'); ?>
    <?php } ?>
    <div class="row">
        <div class="col-3">
            <label>From Date</label>
            <input type="date" class="form-control" id="f_date" name="f_date">
        </div>
        <div class="col-3">
            <label>To Date</label>
            <input type="date" class="form-control" id="t_date" name="t_date">
        </div>
        <div class="col-3">
            <label>Product Type</label>
            <select class="form-control" id="p_type" name="p_type">
                <option value="">Select Type</option>
                <option value="sofa">Sofa</option>
                <option value="chair">Chair</option>
                <option value="in">In House</option>
                <option value="ready">Readymade</option>
            </select>
        </div>
        <?php if ($list_for != 'instock' && $list_for != 'completed' && $list_for != 'assigned') { ?>
            <div class="col-3">
                <label>Current Location</label>
                <select class="form-control" id="c_location" name="c_location">
                    <option value="">Select Location</option>
                    <option value="factory">Factory</option>
                    <option value="showroom">Showroom</option>
                    <option value="customer">Customer</option>
                </select>
            </div>
        <?php } ?>
    </div>
    <div class="row mt-2">
        <div class="col-3">
            <label>Created By</label>
            <select class="form-control" id="c_by" name="c_by">
                <option value="">Select Created By</option>
                <?php if ($users) {
                    foreach ($users as $user) { ?>
                        <option value="<?= $user['id']; ?>"><?= $user['name']; ?></option>
                    <?php }
                } ?>
            </select>
        </div>
        <div class="col-3">
            <label>Search</label>
            <input type="text" class="form-control" id="search" name="search" placeholder="Search....">
        </div>
        <div class="col-2 d-flex align-items-end">
            <input type="button" class="btn btn-success mt-2" id="applyfilter" value="Submit">
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-2">
            <input type="button" class="btn btn-danger" id="bulkDeleteBtn" value="Delete" style="display: none;">
        </div>
    </div>
    <div id="products_list"></div>
    <div id="pagination" class="text-end"></div>
</main>


</div>
<div class="modal" id="bypassModal" style="display: none; position: fixed; z-index: 1050; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
    <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 20px; border: 1px solid #888; width: 50%; border-radius: 8px;">
        <span class="close-bypass" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        <h4 class="mb-4">Bypass Product</h4>
        <form id="bypassForm" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Barcode</label>
                <input type="text" class="form-control" name="product_code" id="bypass_product_code" readonly required>
            </div>
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" class="form-control" name="product_name" id="bypass_product_name" readonly required>
            </div>
            <div class="mb-3">
                <label>Pickup From</label>
                <input type="text" class="form-control" name="pickup_from" value="Factory" readonly required>
            </div>
            <div class="mb-3">
                <label>Delivery Boy</label>
                <input type="text" class="form-control" name="delivery_boy" value="Insystem" readonly required>
            </div>
            <div class="mb-3">
                <label>Drop Location</label>
                <select class="form-control" name="drop_location" id="bypass_drop_location" required>
                    <option value="">Select Drop Location</option>
                    <option value="Showroom">Showroom</option>
                    <option value="Customer">Customer</option>
                </select>
            </div>
            <div class="mb-3" id="bypass_photo_div" style="display:none;">
                <label>Upload Photo</label>
                <input type="file" class="form-control" name="photo" id="bypass_photo">
            </div>
            <div class="mb-3" id="bypass_customer_div" style="display:none;">
                <label>Customer Address</label>
                <textarea class="form-control" name="customer_address" id="bypass_customer_address"></textarea>
                <label class="mt-2">Bill Number</label>
                <input type="text" class="form-control" name="bill_number" id="bypass_bill_number">
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">Submit Bypass</button>
            </div>
        </form>
    </div>
</div>
<div class="modal" id="timelineModal">
    <div class="modal-content">
        <span class="close">&times;</span>

        <div class="timeline">
            <div class="timeline-head">
                <img src="<?php echo base_url() ?>image/deliver_delivery_package_product_icon.png" alt="Icon"
                    class="icon"> <!-- Replace with your actual icon -->
                <div class="date-time">
                    <div class="date" style="font-size: 12px;">01 Dec</div>
                    <div class="time" style="font-size: 12px;">12:30 PM</div>
                </div>
                <div class="title">Showroom In Sourabh</div>
            </div>
            <div class="timeline-item">
                <div class="timeline-line"></div>
                <span style="padding-right: 80px;"></span>
                <span class="text"><img src="<?php echo base_url() ?>image/Vector.png" class="product-location-img"
                        style="width: 10px !important; height: 13px !important;"> Showroom In</span>
            </div>
            <div class="timeline-item">
                <div class="timeline-line"></div>
                <span style="padding-right: 80px;"></span>
                <span class="text">
                    <img src="<?php echo base_url() ?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                    <img src="<?php echo base_url() ?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                    <img src="<?php echo base_url() ?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                    <img src="<?php echo base_url() ?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                </span>
            </div>

            <div class="timeline-head">
                <img src="<?php echo base_url() ?>image/truck_fill_icon.png" alt="Icon" class="icon">
                <!-- Replace with your actual icon -->
                <div class="date-time">
                    <div class="date" style="font-size: 12px;">01 Dec</div>
                    <div class="time" style="font-size: 12px;">12:30 PM</div>
                </div>
                <div class="title">Showroom In Sourabh</div>
            </div>
            <!-- <div>
                    <div class="timeline-icon"><img src="<?php echo base_url() ?>image/deliver_delivery_package_product_icon.png" ></div>
                    <p class="time">01 Dec 12:30 PM</p>
                        <h3>Showroom In Sourabh</h3>
                </div> -->
            <!-- Timeline Item -->


        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="detailsModal">
    <div class="modal-content"
        style="width: 600px; max-width: 90%; background: #fff; border-radius: 8px; padding: 20px; margin: 50px auto; position: relative; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
        <!-- Modal Header -->
        <div id="modal-header" class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
            <h2 class="mb-0">Product Details</h2>
            <h2 class="closedetails" style="cursor: pointer;">×</h2>
        </div>

        <!-- Modal Body -->
        <div class="product-details">
        </div>
    </div>
</div>

<script>

    function loadData(page = 1) {
        // $('#products_list').html('');
        var search = $('#search').val();
        var f_date = $('#f_date').val();
        var t_date = $('#t_date').val();
        var p_type = $('#p_type').val();
        var c_location = $('#c_location').val();
        var c_by = $('#c_by').val();
        var list_for = "<?= $list_for; ?>";
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url('admin/get_product_list'); ?>",
            data: {
                list_for: list_for,
                search: search,
                f_date: f_date,
                t_date: t_date,
                p_type: p_type,
                c_location: c_location,
                c_by: c_by,
                page: page
            },
            dataType: 'json',
            success: function (response) {
                $('#products_list').html('');
                $('#pagination').html('');
                if (response.html != '') {
                    $('#products_list').html(response.html);
                    $('#pagination').html(response.pagination_html);
                } else {
                    $('#products_list').html('<h3 style="">No Product Found.</h3>');
                }
            },
            error: function (err) {
                console.log(err)
            }
        });
    }

    $(document).on('click', '#applyfilter', function () {
        loadData();
    });

    $(document).on('click', '.remove-product', function (e) {
        e.stopPropagation(); // This prevents the modal trigger on parent
        $('#bulkDeleteBtn').show();
        var selected = [];
        $('.remove-product:checked').each(function () {
            selected.push($(this).val());
        });
        $('#bulkDeleteBtn').hide();
        if (selected.length != 0) {
            $('#bulkDeleteBtn').show();
        }
    });

    $(document).on('click', '#bulkDeleteBtn', function (e) {
        e.preventDefault();

        var selected = [];
        $('.remove-product:checked').each(function () {
            selected.push($(this).val());
        });

        if (selected.length === 0) {
            alert('Please select at least one product to delete.');
            return;
        }

        if (!confirm("Are you sure you want to delete the selected products?")) {
            return;
        }

        $.ajax({
            url: '<?= base_url('admin/delete_bulk_products') ?>',
            type: 'POST',
            data: { ids: selected },
            dataType: 'json',
            success: function (response) {
                // if (response.status === 'success') {
                // alert(response.message);
                location.reload(); // or remove items from DOM manually
                // } else {
                //     alert(response.message);
                // }
            },
            error: function () {
                alert('Something went wrong.');
            }
        });
    });

    $(document).on('click', '.complete-product', function (e) {
        e.stopPropagation();

        var barcode = $(this).data('id');
        if (barcode) {
            $.ajax({
                url: '<?= base_url('admin/complete_product') ?>',
                type: 'POST',
                data: { barcode: barcode },
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    // if (response.status === 'success') {
                    // alert(response.message);
                    // location.reload(); // or remove items from DOM manually
                    // } else {
                    //     alert(response.message);
                    // }
                },
                error: function () {
                    alert('Something went wrong.');
                }
            });
        }
    });


    $(document).on('click', '.view-details-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        var id = $(this).data('id');
        openDetailsModal(id);
    });

    $(document).on('click', '.bypass-product-btn', function (e) {
        e.stopPropagation();
        var id = $(this).data('id');
        var name = $(this).data('name');
        
        // Reset form
        $('#bypass_product_code').val(id);
        $('#bypass_product_name').val(name);
        $('#bypass_drop_location').val('');
        $('#bypass_photo_div').hide();
        $('#bypass_customer_div').hide();
        $('#bypassed_img_preview').remove();
        $('#bypass_photo').val('');
        $('#bypass_customer_address').val('');
        $('#bypass_bill_number').val('');
        $('#bypassForm button[type="submit"]').show();
        $('#bypass_drop_location, #bypass_customer_address, #bypass_bill_number').prop('disabled', false);

        // Check if already bypassed
        $.ajax({
            url: "<?= base_url('admin/check_bypassed_product/') ?>" + id,
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.status === 'found') {
                    // Populate data and make read-only
                    var data = response.data;
                    $('#bypass_drop_location').val(data.drop_location).prop('disabled', true);
                    
                    if (data.drop_location == 'Showroom') {
                        $('#bypass_photo_div').show();
                        // Instead of file input, show image or text
                        if (data.photo) {
                            var imgUrl = "<?= base_url('uploads/') ?>" + data.photo;
                            $('#bypass_photo_div').append('<div id="bypassed_img_preview"><br><img src="'+imgUrl+'" width="100"></div>');
                        }
                    } else if (data.drop_location == 'Customer') {
                        $('#bypass_customer_div').show();
                        $('#bypass_customer_address').val(data.customer_address).prop('disabled', true);
                        $('#bypass_bill_number').val(data.bill_number).prop('disabled', true);
                    }
                    
                    $('#bypassForm button[type="submit"]').hide();
                } else {
                    $('#bypassed_img_preview').remove();
                }
                document.getElementById("bypassModal").style.display = "block";
            }
        });
    });

    $(document).on('change', '#bypass_drop_location', function() {
        var loc = $(this).val();
        if (loc == 'Showroom') {
            $('#bypass_photo_div').show();
            $('#bypass_customer_div').hide();
        } else if (loc == 'Customer') {
            $('#bypass_photo_div').show();
            $('#bypass_customer_div').show();
        } else {
            $('#bypass_photo_div').hide();
            $('#bypass_customer_div').hide();
        }
    });

    $('.close-bypass').click(function () {
        document.getElementById("bypassModal").style.display = "none";
    });

    $('#bypassForm').on('submit', function(e) {
        e.preventDefault();
        var loc = $('#bypass_drop_location').val();
        if(loc == 'Customer') {
            if($('#bypass_customer_address').val() == '' || $('#bypass_bill_number').val() == '') {
                alert('Please enter Customer Address and Bill Number');
                return false;
            }
        }
        var formData = new FormData(this);
        $.ajax({
            url: '<?= base_url('admin/submit_bypass') ?>',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    alert('Bypass submitted successfully.');
                    document.getElementById("bypassModal").style.display = "none";
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function () {
                alert('Something went wrong.');
            }
        });
    });

    $(document).on('click', '.product-list', function (e) {
        var id = $(this).data('id');
        openmodal(id)
    });

    function openDetailsModal(id) {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('admin/get_product_details'); ?>",
            data: {
                product_id: id
            },
            dataType: "json",
            cache: false,
            success: function (response) {
                console.log(response);
                $('.product-details').html('');
                const modal = document.getElementById("detailsModal");
                modal.style.display = "block";
                $('.product-details').html(response.data);
            }
        });
    }

    function openmodal(id) {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('admin/get_product_history'); ?>",
            data: {
                product_id: id
            },
            dataType: "json",
            cache: false,
            success: function (response) {
                const modal = document.getElementById("timelineModal");
                modal.style.display = "block";
                let content = ""; // Declare the variable outside the loop
                $.each(response.data, function (key, val) {
                    let inputDate = val.created_at; // Example input date
                    let formattedDate = new Date(inputDate).toLocaleDateString(
                        "en-GB", {
                        day: '2-digit',
                        month: 'short'
                    });
                    var dateObj = new Date(inputDate.replace(" ",
                        "T")); // Convert to Date object
                    var formattedtime = dateObj.toLocaleString("en-US", {
                        hour: "numeric",
                        minute: "numeric",
                        hour12: true,
                    });
                    var back_img = 'noimage.png';
                    if (val.back_img) {
                        var back_img = val.back_img;
                    }

                    var front_img = 'noimage.png';
                    if (val.front_img) {
                        var front_img = val.front_img;
                    }

                    var left_img = 'noimage.png';
                    if (val.left_img) {
                        var left_img = val.left_img;
                    }

                    var right_img = 'noimage.png';
                    if (val.right_img) {
                        var right_img = val.right_img;
                    }
                    var droplocation = '';
                    if (val.drop_location && val.drop_location != null) {
                        var droplocation =
                            `<span class="location"><span style="color: #5080fe;">--------</span><img src="<?php echo base_url() ?>image/Vector.png" class="product-location-img" style="width: 10px !important; height: 13px !important;"> <span class="location-tab">` +
                            val.drop_location + `</span></span>`;
                    }
                    var resone = '';
                    if (val.reason && val.reason != null) {
                        var resone = val.reason;
                    }

                    var pickup_dropdown_value = '';
                    if (val.pickup_dropdown_value && val.pickup_dropdown_value !=
                        null) {
                        var pickup_dropdown_value = val.pickup_dropdown_value;
                    }
                    var drop_dropdown_value = '';
                    if (val.drop_dropdown_value && val.drop_dropdown_value != null) {
                        var drop_dropdown_value = val.drop_dropdown_value;
                    }

                    var pickup_location = '';
                    if (val.delivery_type == 'pickup' && val.pickup_location && val.pickup_location != null) {
                        pickup_location = `<div class="timeline-item"><div class="timeline-line"></div><span style="padding-right: 80px;"></span><span class="location">Pickup Location: ` + val.pickup_location + `</span></div>`;
                    }

                    var drop_location = '';
                    if (val.delivery_type == 'drop' && val.drop_location && val.drop_location != null) {
                        if (val.drop_dropdown_value && val.drop_dropdown_value != null) {
                            drop_location = `<div class="timeline-item"><div class="timeline-line"></div><span style="padding-right: 80px;"></span><span class="location">Drop Location: ` + val.drop_dropdown_value + `</span></div>`;
                        } else {
                            drop_location = `<div class="timeline-item"><div class="timeline-line"></div><span style="padding-right: 80px;"></span><span class="location">Drop Location: ` + val.drop_location + `</span></div>`;
                        }
                    }

                    var view_location = '';
                    if (val.latitude != null && val.longitude != null) {
                        view_location = `<div class="timeline-item"><div class="timeline-line"></div><span style="padding-right: 80px;"></span><span class="location"><a href="https://www.google.com/maps?q=` + val.latitude + `,` + val.longitude + `" target="_blank" style="color: #5080fe;">View Location</a></span></div>`;
                    }

                    var bill_no = '';
                    if (val.bill_no) {
                        bill_no = `<div class="timeline-item"><div class="timeline-line"></div><span style="padding-right: 80px;"></span><span class="location">Bill No: ` + val.bill_no + `</span></div>`;
                    }

                    var assigned_to = '';
                    if (val.delivery_boy) {
                        assigned_to = `<div class="timeline-item"><div class="timeline-line"></div><span style="padding-right: 80px;"></span><span class="location">Delivery Boy Name: ` + val.delivery_boy + `</span></div>`;
                    }

                    content += `<div class="timeline-head">
                <img src="<?php echo base_url() ?>image/deliver_delivery_package_product_icon.png" alt="Icon" class="icon">  <!-- Replace with your actual icon -->
                <div class="date-time">
                    <div class="date" style="font-size: 12px;">` + formattedDate + `</div>
                    <div class="time" style="font-size: 12px;">` + formattedtime + `</div>
                </div>
                <div class="title">` + val.title + `</div>
            </div>
            `+ pickup_location + `
            `+ drop_location + `
            `+ assigned_to + `
            `+ view_location + `
            `+ bill_no + `
            <div class="timeline-item">
                <div class="timeline-line"></div>
                <span style="padding-right: 80px;"></span>
                <span class="text">
                    
                    <a href="<?php echo base_url() ?>uploads/` + front_img +
                        `" target="_blank"><img src="<?php echo base_url() ?>uploads/` +
                        front_img + `" class="product-location-img" style="width: 55px !important; height: 60px !important;"></a>
                </span>
              
            </div> 
            <div  class="timeline-item"> 
              <span class="text">` + resone + `</span>
              </div>`;
                });
                $('.timeline').html(content);
                // console.log(content);
                // location.reload();
                // const modal = document.getElementById("timelineModal");
                // const openBtn = document.getElementById("openModal");
                // const closeBtn = document.querySelector(".close");

                // openBtn.onclick = function () {
                //     modal.style.display = "block";
                // };

                // closeBtn.onclick = function () {
                //     modal.style.display = "none";
                // };

                // window.onclick = function (event) {
                //     if (event.target === modal) {
                //         modal.style.display = "none";
                //     }
                // };
            }
        });
    }

    $(document).ready(function () {
        loadData();
    });
    $('.close').click(function () {
        const modal = document.getElementById("timelineModal");
        modal.style.display = "none";
    });

    $('.closedetails').click(function () {
        const modal = document.getElementById("detailsModal");
        modal.style.display = "none";
    });

    // document.addEventListener("DOMContentLoaded", function () {

    //     $.ajax({
    //         type: "POST",
    //         url: "<?php echo base_url('admin/get_product_history'); ?>",
    //         data: {},
    //         contentType: false,
    //         processData: false,
    //         success: function(response) {
    //             const content  = '<div class="date-time"><div class="date" style="font-size: 12px;">01 Dec</div><div class="time" style="font-size: 12px;">12:30 PM</div></div><div class="title">Showroom In Sourabh</div>';
    //             // location.reload();
    //             const modal = document.getElementById("timelineModal");
    //             const openBtn = document.getElementById("openModal");
    //             const closeBtn = document.querySelector(".close");

    //             openBtn.onclick = function () {
    //                 modal.style.display = "block";
    //             };

    //             closeBtn.onclick = function () {
    //                 modal.style.display = "none";
    //             };

    //             window.onclick = function (event) {
    //                 if (event.target === modal) {
    //                     modal.style.display = "none";
    //                 }
    //             };
    //         }
    //     });

    // });
</script>
</body>

</html>