<?php
$qrRaw  = $product['qr_code'];
$qrData = urlencode($qrRaw);
?>

<style>
body {
    margin: 0;
    padding: 0;
}



/* CENTER CONTENT */
.inner {
    width: 100%;
    height: 100%;
    display: table;
}

.inner div {
    display: table-cell;
    vertical-align: middle;
}

/* QR */
.qr img {
     width: 24mm; 
     height: 24mm;
    image-rendering: pixelated;
    /*display: block;
    margin: auto;*/
}

/* TEXT */
.code {
    margin-top: 2mm;
    font-size: 10pt;
    font-weight: bold;
}
</style>

<div class="label">
    <div class="inner">
        <div>

            <div class="qr" style="text-align: center; padding: 2mm;">
                <img src="<?= base_url('assets/img/qr/'.$product['qr_image']); ?>">
                <div class="code">
                    <!-- <?= htmlspecialchars($product['product_code']) ?> -->
                </div>

            </div>

            
        </div>
    </div>
</div>