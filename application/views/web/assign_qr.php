<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container" style="margin-top:30px;">

    <h2>Assign QR Code to Product</h2>

    <?php if($this->session->flashdata('success')) { ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php } ?>

    <?php if($this->session->flashdata('error')) { ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php } ?>

    <form action="<?= base_url('admin/assign_qr_process'); ?>" method="POST" class="form">

        <div class="form-group">
            <label>Select Product</label>
            <select name="product_id" class="form-control" required>
                <option value="">-- Select Product --</option>
                <?php foreach($products as $p) { ?>
                    <option value="<?= $p['id']; ?>">
                        <?= $p['name']; ?> (<?= $p['product_code']; ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

        <br>

        <div class="form-group">
            <label>Select QR Code</label>
            <select name="qr_id" class="form-control" required>
                <option value="">-- Select Available QR --</option>
                <?php foreach($qr_list as $qr) { ?>
                    <option value="<?= $qr['id']; ?>">
                        <?= $qr['qr_code']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <br>

        <button class="btn btn-primary">Assign QR Code</button>
    </form>

    <hr>

    <h3>Already Assigned QR List</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>QR Code</th>
                <th>Product</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php 
            $assigned = $this->db->get_where('qr_codes', ['status' => 'assigned'])->result_array();
            foreach($assigned as $row) { 
                $p = $this->db->get_where('product', ['id' => $row['assigned_product_id']])->row_array();
        ?>
            <tr>
                <td><?= $row['qr_code']; ?></td>
                <td><?= $p ? $p['name'] : 'N/A'; ?></td>
                <td><span class="badge badge-success">Assigned</span></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>
