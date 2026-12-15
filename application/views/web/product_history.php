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
    <?php foreach($historydata as $productdataval) {
                ?>
    <div class="product-list">
        <div class="product-card">
            <div class="product-info">
                <p> <strong>Title: </strong><?php echo $productdataval['title'];?></p>
                <p> <strong>Product Name: </strong><?php echo $productdataval['product_name'];?></p>
                <p> <strong>Pickup: </strong><?php echo $productdataval['pickup_location'];?></p>
                <p> <strong>Drop: </strong><?php echo $productdataval['drop_location'];?></p>
                <p> <strong>Time: </strong><?php echo date('d-m-y H:i:s', strtotime($productdataval['created_at']));?></p>
            </div>
        </div>
    </div>
    <?php
            } ?>

</main>


</div>
</body>

</html>