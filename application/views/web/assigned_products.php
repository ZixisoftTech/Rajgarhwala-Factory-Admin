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
    overflow: scroll;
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
    <?php if($this->session->flashdata('message')){ ?>
        <?= $this->session->flashdata('message'); ?>
    <?php } ?>
    <?php foreach($productdata as $productdataval) { ?>
    <div class="product-list" onclick="openmodal('<?php echo $productdataval['barcode_code']; ?>')">
        <div class="product-card">
            <?php if(!empty($productdataval['front_img'])) { ?>
            <img src="<?php echo base_url()?>uploads/<?php echo $productdataval['front_img'];?>" alt="Chair">
            <?php }else{ ?>
            <img src="<?php echo base_url()?>uploads/noimage.png" alt="Chair">
            <?php } ?>

            <div class="product-info">
                <div class="d-flex m-2">
                    <?php if($productdataval['name']) { ?><h3><?php echo $productdataval['name'];?> </h3> <?php } ?>
                    <?php //if(@$instock == 1){ ?>
                        <!-- <a href="<?=base_url()?>admin/reassign/<?php echo base64_encode($productdataval['barcode_code']); ?>" class="btn btn-primary" style="margin-left: 10px;" id="edit_image" name="edit_image" type="button"><i class="la la-edit"></i></a> -->
                    <?php //} ?>
                </div>
                <p>
                    <span class="product-scan">
                        <img src="<?php echo base_url()?>image/product_scan.png" class="product-scan-img">
                        <?php echo $productdataval['product_code'];?>
                    </span>
                    <span class="product-barcode badge">
                        <img src="<?php echo base_url()?>image/barcode.png" class="product-scan-img">
                        <?php echo $productdataval['barcode_code'];?>
                    </span>
                    <?php if(!empty($productdataval['product_cat'])){?> <span class="product-type badge green"><img
                            src="<?php echo base_url()?>image/box_open_icon.png" class="product-scan-img">
                        <?php echo $productdataval['product_cat'];?></span><?php } ?>
                </p>
                <p>
                    <?php if(!empty($productdataval['pickup_location'])){ ?><span class="location"><img
                            src="<?php echo base_url()?>image/Vector.png" class="product-location-img"
                            style="width: 10px !important; height: 13px !important;"> <span
                            class="location-tab"><?php if(!empty($productdataval['pickup_location'])){ echo $productdataval['pickup_location']; }?></span></span>
                    <?php } ?>
                    <?php if(!empty($productdataval['drop_location'])){ ?><span class="location"><span
                            style="color: #5080fe;">--------</span><img src="<?php echo base_url()?>image/Vector.png"
                            class="product-location-img" style="width: 10px !important; height: 13px !important;"> <span
                            class="location-tab"><?php echo $productdataval['drop_location']; ?></span></span><?php } ?>
                    <span class="last-update">Last Update By: <?php echo $productdataval['user_name'];?></span>
                </p>
            </div>
        </div>
    </div>
    <?php
            } ?>

</main>


</div>
<div class="modal" id="timelineModal">
    <div class="modal-content">
        <span class="close">&times;</span>

        <div class="timeline">
            <div class="timeline-head">
                <img src="<?php echo base_url()?>image/deliver_delivery_package_product_icon.png" alt="Icon"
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
                <span class="text"><img src="<?php echo base_url()?>image/Vector.png" class="product-location-img"
                        style="width: 10px !important; height: 13px !important;"> Showroom In</span>
            </div>
            <div class="timeline-item">
                <div class="timeline-line"></div>
                <span style="padding-right: 80px;"></span>
                <span class="text">
                    <img src="<?php echo base_url()?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                    <img src="<?php echo base_url()?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                    <img src="<?php echo base_url()?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                    <img src="<?php echo base_url()?>image/chair.png" class="product-location-img"
                        style="width: 30px !important; height: 35px !important;">
                </span>
            </div>

            <div class="timeline-head">
                <img src="<?php echo base_url()?>image/truck_fill_icon.png" alt="Icon" class="icon">
                <!-- Replace with your actual icon -->
                <div class="date-time">
                    <div class="date" style="font-size: 12px;">01 Dec</div>
                    <div class="time" style="font-size: 12px;">12:30 PM</div>
                </div>
                <div class="title">Showroom In Sourabh</div>
            </div>
            <!-- <div>
                    <div class="timeline-icon"><img src="<?php echo base_url()?>image/deliver_delivery_package_product_icon.png" ></div>
                    <p class="time">01 Dec 12:30 PM</p>
                        <h3>Showroom In Sourabh</h3>
                </div> -->
            <!-- Timeline Item -->


        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    window.openmodal = function(id) {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('admin/get_product_history'); ?>",
            data: {
                product_id: id
            },
            dataType: "json",
            cache: false,
            success: function(response) {
                const modal = document.getElementById("timelineModal");
                modal.style.display = "block";
                let content = ""; // Declare the variable outside the loop
                $.each(response.data, function(key, val) {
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
                            `<span class="location"><span style="color: #5080fe;">--------</span><img src="<?php echo base_url()?>image/Vector.png" class="product-location-img" style="width: 10px !important; height: 13px !important;"> <span class="location-tab">` +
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


                    content += `<div class="timeline-head">
                    <img src="<?php echo base_url()?>image/deliver_delivery_package_product_icon.png" alt="Icon" class="icon">  <!-- Replace with your actual icon -->
                    <div class="date-time">
                        <div class="date" style="font-size: 12px;">` + formattedDate + `</div>
                        <div class="time" style="font-size: 12px;">` + formattedtime + `</div>
                    </div>
                    <div class="title">` + val.title + `</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-line"></div>
                    <span style="padding-right: 80px;"></span>
                   <span  class="location">` + pickup_dropdown_value + `</span>
                    <span class="location">` + drop_dropdown_value +
                        `</span>
                </div>
                 <div class="timeline-item">
                    <div class="timeline-line"></div>
                    <span style="padding-right: 80px;"></span>
                    <span  class="location"><img src="<?php echo base_url()?>image/Vector.png" class="product-location-img" style="width: 10px !important; height: 13px !important;">  ` +
                        val.pickup_location + `</span>
                    ` + droplocation + `
                </div>
                <div class="timeline-item">
                    <div class="timeline-line"></div>
                    <span style="padding-right: 80px;"></span>
                    <span class="text">
                        
                        <a href="<?php echo base_url()?>uploads/` + front_img +
                        `" target="_blank"><img src="<?php echo base_url()?>uploads/` +
                        front_img + `" class="product-location-img" style="width: 55px !important; height: 60px !important;"></a>
                    </span>
                  
                </div> 
                <div  class="timeline-item"> 
                  <span class="text">` + resone + `</span>
                  </div>`;
                });
                $('.timeline').html(content);
            }
        });
    };
});
$('.close').click(function() {
    const modal = document.getElementById("timelineModal");
    modal.style.display = "none";
});
</script>
</body>

</html>