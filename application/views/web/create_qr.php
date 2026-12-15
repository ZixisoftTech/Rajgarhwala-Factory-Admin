<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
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
    <h3>Manually Add QR Code</h3>
        <!-- SEARCH -->
        <div class="row">
            <div class="col-md-4">
                <form method="get" action="">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search QR / Unique ID / Category"
                           value="<?= $search ?>">
                </form>
            </div>
        </div>
        <br>

        <div class="row mt-3">

            <!-- Single QR Form -->
            <div class="col-md-5 p-3" style="border:1px solid #ddd; border-radius:8px;">
                <h4>📝 Create Single QR</h4>

                <form action="<?= base_url('admin/create_qr_process'); ?>" method="post">
                    <label class="mt-2 fw-bold">Enter QR Text</label>
                    <input type="text" name="qr_text" class="form-control" required>
                    <label class="mt-2 fw-bold">Select Type</label>
                    <select name="category" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        <option value="readymade">Readymade</option>
                        <option value="inhouse">In House</option>
                        <option value="sofa">Sofa</option>
                        <option value="chair">Chair</option>
                    </select>

                    <!-- <input type="hidden" name="category" value="<?= $category; ?>"> -->

                    <button type="submit" class="btn btn-primary mt-3 w-100">
                        Generate QR
                    </button>
                </form>
            </div>

            <!-- Upload Excel Form -->
            <div class="col-md-6 offset-md-1 p-3" style="border:1px solid #ddd; border-radius:8px;">
                <h4>📤 Bulk Upload QR (Excel)</h4>

                <form action="<?= base_url('admin/bulk_upload_qr'); ?>" method="post" enctype="multipart/form-data">

                    <label class="fw-bold mt-2">Choose Excel File</label>
                    <input type="file" name="excel_file" class="form-control" required accept=".xls,.xlsx">
                    <label class="mt-2 fw-bold">Select Type</label>
                     <select name="category" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        <option value="readymade">Readymade</option>
                        <option value="inhouse">In House</option>
                        <option value="sofa">Sofa</option>
                        <option value="chair">Chair</option>
                    </select>

                    <button type="submit" class="btn btn-success mt-3 w-100">
                        Upload Excel
                    </button>
                </form>
            </div>

        </div>





        <br><br>

        <!-- LISTING START -->
        <!-- BULK ACTION BUTTONS -->
<div class="row mb-3">
    <div class="col-md-10">
        <button id="delete-selected" class="btn btn-danger btn-sm">
            Delete Selected
        </button>

        <button id="download-selected" class="btn btn-success btn-sm">
            Download Selected (ZIP)
        </button>
    </div>
    <div class="col-md-4">
    <form method="get" action="" class="d-flex align-items-end gap-2">

        <div>
            <label class="fw-bold">Limit</label>
            <select name="limit" class="form-control" onchange="this.form.submit()">
                <option value="10"  <?= ($perPage == 10) ? 'selected' : '' ?>>10</option>
                <option value="20"  <?= ($perPage == 20) ? 'selected' : '' ?>>20</option>
                <option value="30"  <?= ($perPage == 30) ? 'selected' : '' ?>>30</option>
                <option value="40"  <?= ($perPage == 40) ? 'selected' : '' ?>>40</option>
                <option value="50"  <?= ($perPage == 50) ? 'selected' : '' ?>>50</option>
                <option value="all" <?= ($perPage == 'all') ? 'selected' : '' ?>>ALL</option>
            </select>
        </div>

        <div>
            <label class="fw-bold">Type</label>
            <select name="type" class="form-control" onchange="this.form.submit()">
                <option value="">All</option>
                <option value="readymade" <?= ($category == 'readymade') ? 'selected' : '' ?>>Readymade</option>
                <option value="inhouse" <?= ($category == 'inhouse') ? 'selected' : '' ?>>In House</option>
                <option value="sofa" <?= ($category == 'sofa') ? 'selected' : '' ?>>Sofa</option>
                <option value="chair" <?= ($category == 'chair') ? 'selected' : '' ?>>Chair</option>
            </select>
        </div>

        <input type="hidden" name="search" value="<?= $search ?>">
    </form>
</div>

</div>
<!-- PER PAGE FILTER -->
 


<!-- SELECT ALL -->
<div class="row">
    <div class="col-md-12">
        <input type="checkbox" id="select-all"> Select All
    </div>
</div>
<br>

<!-- LISTING START -->
<div class="row">
    <?php foreach ($qrdata as $qr) { ?>
        <div class="product-list" data-id="<?= $qr['id']; ?>">
            <div class="product-card">

                <!-- CHECKBOX -->
                <input type="checkbox" class="select-item" 
                       value="<?= $qr['id']; ?>" 
                       style="transform: scale(1.4); margin-bottom:10px;">

                <!-- QR IMAGE -->
                <img src="<?= base_url('assets/img/qr/'.$qr['qr_image']); ?>" 
                     alt="<?= $qr['qr_code']; ?>"
                     style="width:150px; height:150px; object-fit:contain; margin:auto;">

                <div class="product-info">

                    <div class="d-flex m-2">
                        <h3 style="font-weight: bold;">
                            <?= $qr['qr_code']; ?>
                        </h3>
                        <a href="<?= base_url('product/'.$qr['qr_code']); ?>" 
                           class="view-details-btn" 
                           style="color:green; margin-left:10px;">
                            <!-- <i class="la la-info-circle" style="font-size:30px;"></i> -->
                        </a>

                        <a href="<?= base_url('assets/img/qr/'.$qr['qr_image']); ?>"
                           download
                           class="btn btn-primary"
                           style="margin-left:10px;">
                            <i class="la la-download"></i>
                        </a>

                        <a href="<?= base_url('admin/generate_pdf_thermal/'.$qr['id'])  ?>"
                           
                           class="btn btn-sm btn-success"
                           style="margin-left:10px;">
                            <i class="icon-qrcode"></i> QR / PDF Thermal
                        </a>
                    </div>

                    <p>
                        <span class="last-update">
                            Generated By: <?= $qr['created_by']; ?>
                        </span>
                    </p>

                </div>
            </div>
        </div>
    <?php } ?>
</div>

        <!-- LISTING END -->

        <br>

        <!-- PAGINATION -->
        <div class="row">
            <?php if ($totalPages > 1) { ?>
                <div id="pagination" class="text-end">

                    <!-- Prev Button -->
                    <button class="btn btn-primary"
                        onclick="loadData(<?= ($currentPage-2)*$perPage ?>)"
                        <?= ($currentPage == 1) ? 'disabled' : '' ?>>
                        &lt;
                    </button>

                    <!-- Page Buttons -->
                    <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                        <button class="btn <?= ($i == $currentPage) ? 'btn-info' : 'btn-secondary'; ?>"
                            onclick="loadData(<?= ($i-1)*$perPage ?>)">
                            <?= $i ?>
                        </button>
                    <?php } ?>

                    <!-- Next Button -->
                    <button class="btn btn-primary"
                        onclick="loadData(<?= ($currentPage)*$perPage ?>)"
                        <?= ($currentPage == $totalPages) ? 'disabled' : '' ?>>
                        &gt;
                    </button>

                </div>
            <?php } ?>
        </div>

   
</main>

<script>
function loadData(page) {
    let search = document.querySelector("input[name='search']").value;
    let limit = "<?= $perPage ?>";
    let url = "?page=" + page + "&search=" + encodeURIComponent(search) + "&limit=" + limit;
    window.location.href = url;
}

</script>

<script>
    // Select All
    document.getElementById('select-all').addEventListener('click', function() {
        let all = document.querySelectorAll('.select-item');
        all.forEach(ch => ch.checked = this.checked);
    });

    // Get all selected IDs
    function getSelectedIds() {
        let ids = [];
        document.querySelectorAll('.select-item:checked').forEach(function(chk) {
            ids.push(chk.value);
        });
        return ids;
    }

    // Bulk Delete
    document.getElementById('delete-selected').addEventListener('click', function() {
        let ids = getSelectedIds();
        if (ids.length === 0) {
            alert("Please select at least one item.");
            return;
        }

        if (!confirm("Are you sure you want to delete selected QR codes?")) return;

        fetch("<?= base_url('admin/delete_multiple_qr'); ?>", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ ids: ids })
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            location.reload();
        });
    });

    // Bulk Download ZIP
    document.getElementById('download-selected').addEventListener('click', function() {
    let ids = getSelectedIds();
    if (ids.length === 0) {
        alert("Please select at least one item.");
        return;
    }

    // Correct way to construct URL
    let baseUrl = "<?= base_url('admin/download_multiple_qr'); ?>";
    window.location.href = baseUrl + "?ids=" + ids.join(",");
});
</script>

