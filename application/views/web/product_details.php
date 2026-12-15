<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { 
            font-family: Arial; 
            background:#f5f5f5; 
            padding:15px; 
        }

        .logo-box {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo-box img {
            width: 120px;
        }

        .card {
            max-width:600px; 
            margin:0 auto; 
            background:#fff; 
            padding:20px;
            border-radius:10px; 
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .card img { 
            width:100%; 
            border-radius:8px; 
            margin-bottom:15px; 
        }

        table { width:100%; border-collapse:collapse; }

        table th, table td {
            text-align:left; 
            padding:10px; 
            border-bottom:1px solid #ddd;
        }

        th { width:40%; font-weight:bold; }
    </style>
</head>

<body>

<div class="logo-box">
    <img src="<?= base_url('image/logorajgarhwala.png'); ?>">
</div>

<div class="card">

    <h2 style="text-align:center; margin-bottom:20px;">
        Product Details
    </h2>

    <?php if(!empty($product['product_img'])) { ?>
        <img src="<?= base_url('uploads/'.$product['product_img']); ?>">
    <?php } ?>

    <table>

        <tr><th>Product Name</th><td><?= $product['name']; ?></td></tr>
        <tr><th>Product Code</th><td><?= $product['product_code']; ?></td></tr>
        <tr><th>QR Code</th><td><?= $product['barcode_code']; ?></td></tr>
        <tr><th>Config & SIze</th><td><?= $product['product_size']; ?></td></tr>
        <!-- <tr><th>Category</th><td><?= $product['product_cat']; ?></td></tr>
        <tr><th>Description</th><td><?= $product['product_details']; ?></td></tr>
        <tr><th>Location</th><td><?= $product['current_location']; ?></td></tr> -->
        <!-- <tr><th>Created By</th><td><?= $product['created_by']; ?></td></tr>
        <tr><th>Status</th><td><?= $product['status']; ?></td></tr> -->

    </table>

</div>

<div class="spin-container" id="spinContainer" style="display:none; text-align:center; margin-top:20px; background: linear-gradient(135deg, #ffffff 0%, #f1f1f1 100%); padding:20px; border-radius:15px; box-shadow:0 10px 20px rgba(0,0,0,0.15), inset 0 2px 0 rgba(255,255,255,0.8); max-width:320px; margin-left:auto; margin-right:auto; border: 1px solid #ddd;">
    <h3 style="margin-top:0;">Spin & Win!</h3>
    <div id="prizeMessage" style="font-size:18px; font-weight:bold; color:#28a745; margin-bottom:15px; display:none;"></div>
    
    <div style="position:relative; width: 220px; height: 220px; margin: 10px auto;">
        <!-- Pointer Arrow -->
        <div style="position:absolute; top: -10px; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 12px solid transparent; border-right: 12px solid transparent; border-top: 22px solid #d9534f; z-index:10; filter: drop-shadow(0px 3px 2px rgba(0,0,0,0.4));"></div>
        
        <canvas id="canvas" width="440" height="440" style="width: 220px; height: 220px; border-radius: 50%; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
            Canvas not supported, use another browser.
        </canvas>
        
        <!-- Center Spin Button -->
        <div id="center_spin_button" onclick="startSpin();" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:60px; height:60px; background:linear-gradient(to bottom, #ffffff, #f1f1f1); border-radius:50%; box-shadow:0 4px 10px rgba(0,0,0,0.3), inset 0 2px 2px rgba(255,255,255,1); display:flex; align-items:center; justify-content:center; cursor:pointer; font-weight:900; font-size:16px; color:#d9534f; border: 3px solid #eee; z-index:20; transition: transform 0.1s;" onmousedown="this.style.transform='translate(-50%, -46%)';" onmouseup="this.style.transform='translate(-50%, -50%)';">
            SPIN
        </div>
    </div>
    
    <p style="color:#666; font-size:12px; font-weight:500; margin-top:15px; margin-bottom:0;">Note: Only applicable on product purchases of ₹5000 and above.</p>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.9.1/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/zarocknz/javascript-winwheel@2.8.0/Winwheel.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('spinContainer').style.display = 'block';
    });

    let theWheel = new Winwheel({
        'numSegments'  : 5,
        'outerRadius'  : 215,
        'innerRadius'  : 60,
        'textFontSize' : 32,
        'textFillStyle': '#ffffff',
        'strokeStyle'  : '#ffffff',
        'lineWidth'    : 5,
        'segments'     :
        [
           {'fillStyle' : '#f1c40f', 'text' : '100'},
           {'fillStyle' : '#2ecc71', 'text' : '200'},
           {'fillStyle' : '#3498db', 'text' : '300'},
           {'fillStyle' : '#e74c3c', 'text' : '400'},
           {'fillStyle' : '#9b59b6', 'text' : '500'}
        ],
        'animation' :
        {
            'type'     : 'spinToStop',
            'duration' : 5,
            'spins'    : 8,
            'callbackFinished' : alertPrize
        }
    });

    let wheelSpinning = false;
    let hasSpunOnce = false;
    function startSpin() {
        if (wheelSpinning == false && hasSpunOnce == false) {
            theWheel.startAnimation();
            wheelSpinning = true;
            document.getElementById('center_spin_button').style.background = '#ccc';
            document.getElementById('center_spin_button').style.color = '#777';
            document.getElementById('center_spin_button').innerText = "...";
        }
    }

    function alertPrize(indicatedSegment) {
        confetti({
            particleCount: 150,
            spread: 70,
            origin: { y: 0.6 },
            zIndex: 9999
        });
        
        let msgDiv = document.getElementById('prizeMessage');
        msgDiv.innerHTML = "Congratulations! You won ₹" + indicatedSegment.text + " Off!";
        msgDiv.style.display = "block";
        
        hasSpunOnce = true;
        wheelSpinning = false;
        document.getElementById('center_spin_button').style.background = '#eee';
        document.getElementById('center_spin_button').innerText = "DONE";
        document.getElementById('center_spin_button').style.cursor = "not-allowed";
    }
</script>

</body>
</html>
