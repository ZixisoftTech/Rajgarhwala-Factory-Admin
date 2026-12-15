<?php 
include('admin_header.php');
?>
 <!-- Sidebar -->

 <?php 
include('asidebar.php');
?>
        <!-- Main Content -->
        <main class="content">
             <section class="
             header-section">

             </section>
            <!-- Employee Form -->
            <section class="form-section">
                
                <div class="form-content">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="role">Employee Role</label>
                                <input type="text" class="form-control" id="role" name="role">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="role">Employee Name</label>
                                <input type="text" class="form-control" id="name" name="name">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="number">Contact No.</label>
                                <input type="email" class="form-control" id="number" name="number">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="confirmpassword">Confirm Password</label>
                                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword">
                            </div>
                        </div>
                        <div class="col-sm-3">

                        </div>
                        <div class="col-sm-3">
                            
                        </div>
                    </div>
                    <!-- <div class="form-group">
                        <input type="text" placeholder="Employee Role">
                        <input type="text" placeholder="Employee Name">
                        <input type="email" placeholder="Email">
                        <input type="text" placeholder="Contact No.">
                    </div> -->
                    <!-- <div class="form-group">
                        <input type="password" placeholder="Password">
                        <input type="password" placeholder="Confirm Password">
                    </div> -->
                    <div class="w-100 form-submit-btn"><button class="submit-btn">Submit</button></div>
                </div>
                
            </section>

            <!-- Employee Table -->
            <section class="table-section">
                <table>
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Created Date</th>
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
                            <td><?php if(!empty($users['created_at']) && $users['created_at'] != null) { echo date('d-m-Y',strtotime($users['created_at'])); }  ?></td>
                            <td><?php echo $users['name'] ?></td>
                            <td><?php echo $users['email'] ?></td>
                            <td><?php echo $users['phone'] ?></td>
                            <td></td>
                            <td>
                                <button class="toggle-btn">✔</button>
                                <button class="edit-btn">✏️</button>
                                <button class="delete-btn">🗑️</button>
                            </td>
                        </tr>
                       <?php
                        $i++;
                        }
                        ?>
                        
                        <!-- More rows as needed -->
                    </tbody>
                </table>
            </section>
        </main>

        </div>
</body>
</html>