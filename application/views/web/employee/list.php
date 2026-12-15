<!-- Page Content -->
<div class="content container-fluid">

	<!-- Page Header -->
	<div class="page-header">
		<div class="row align-items-center">
			<div class="col">
				<h3 class="page-title">Employee List</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item active">Employee List</li>
				</ul>
			</div>
			<div class="col-auto float-end ms-auto">
				<a href="<?php echo base_url('admin/add');?>" class="btn btn-primary"><i class="fa fa-plus"></i> Add Employee</a>
			</div>
		</div>
	</div>
	<!-- /Page Header -->	
	<span id="message_id"><?php echo $this->session->flashdata('message'); ?></span>
	<div class="row">
		<div class="col-md-12">
			<div class="table-responsive">
				<table id="user_list_table" class="table table-striped custom-table">
					<thead>
						<tr>
                            <th>S.No</th>
                            <th>Created Date</th>
                            <th>Role</th>
                            <th>Employee Name</th>
                            <th>Email</th>
                            <th>Contact No.</th>
                            <th>Last Update</th>
                            <th>Action</th>
						</tr>
					</thead>
					<tbody>
                        <?php 
                        $i = 1;
                        foreach($user as $users){
                            ?>
                            <tr>
                            <td><?php echo $i ?>.</td>
                            <td><?php if($users['created_at'] != null){ echo date('d-m-Y',strtotime($users['created_at'])); }  ?></td>
                            <td><?php echo $users['role'] ?></td>
                            <td><?php echo $users['name'] ?></td>
                            <td><?php echo $users['email'] ?></td>
                            <td><?php echo $users['phone'] ?></td>
                            <td></td>
                            <td class="action-button">
                                <div class="form-check form-switch">
                                  <input class="form-check-input darkmode" type="checkbox" id="mySwitch" onclick="" data-id="<?php echo $users['id']; ?>" name="darkmode"  value="yes" checked>
                                </div>
                                <a href="<?php echo base_url()?>admin/edit/<?php echo $users['id']?>"><button ><img src="<?php echo base_url()?>/image/edit_icon.png"></button></a>
                                <a href="<?php echo base_url()?>admin/permission/<?php echo $users['id']?>"><button ><img src="<?php echo base_url()?>/image/permission.png"></button></a>
                                <a href="<?php echo base_url()?>admin/delete/<?php echo $users['id']?>" onclick="return confirm('Are you sure you want to delete?')" class="confirmClick"><button ><img src="<?php echo base_url()?>/image/rubbish_trash_icon.png"></button></a>
                            </td>
                        </tr>
                       <?php
                        $i++;
                        }
                        ?>
                    </tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- /Page Content -->
<script>
    $(document).ready(function () {
        $('#user_list_table').DataTable();
    });
</script>
<style>
.table-responsive .dataTables_wrapper .dataTables_filter {
    padding: 0px 20px;
    margin-top: 25px;
    display: flex;
    justify-content: flex-end;
}
.action-button {
    display: inline-flex;
    gap: 10px;
}
</style>