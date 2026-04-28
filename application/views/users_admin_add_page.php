  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
<div class="wrapper">
  <?php require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <?php echo $action_title; ?> User
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Users Management</a></li>
        <li class="active"><?php echo $action_title; ?> User</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="col-md-8">
          <div class="box box-primary">
            <div class="box-header">
              <h3 class="box-title"><?php echo $action_title; ?> User Info</h3>
            </div>
              <form class="form-horizontal" name="users-form" method="post" action="">
            <div class="box-body">
                <div class="form-group">
                  <label for="full_name" class="col-sm-2 control-label">Full Name <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $full_name; ?>" id="full_name" name="full_name" placeholder="Full Name">
                  </div>
                </div>
                <div class="form-group">
                  <label for="user_type" class="col-sm-2 control-label">User Type <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <select class="form-control" required="" name="user_type_id" id="user_type" required="">
                      <option value="">Select User Type</option>
                            <?php
                                /*$type_list = array('admin' => 'Admin', 'visitor' => 'Visitor');
                                $user_type = '';
                                foreach( $type_list as $type_key => $type_value ) {
                                    $user_type .= '<option value="'.$type_key.'" '.isSelected($type_key, $users_type).'>'.$type_value.'</option>';
                                }
                                echo $user_type; */
                                echo $user_types;
                            ?>
                      </select>
                  </div>
                </div>
                <div class="form-group">
                  <label for="email_address" class="col-sm-2 control-label">Email <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="email" class="form-control" required="" value="<?php echo $email_address; ?>" id="email_address" name="email_address" placeholder="Email Address">
                  </div>
                </div>
                <div class="form-group">
                  <label for="contact_no" class="col-sm-2 control-label">Contact No.<i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $contact_no; ?>" id="contact_no" name="contact_no" placeholder="Contact Number">
                  </div>
                </div>
                <div class="form-group">
                  <label for="user_name" class="col-sm-2 control-label">Username <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $user_name; ?>" id="user_name" name="user_name" placeholder="Username">
                  </div>
                </div>
                <div class="form-group">
                  <label for="login_pass" class="col-sm-2 control-label">Password </label>
                  <div class="col-sm-10">
                      <input type="password" class="form-control" value="" id="login_pass" name="login_pass" placeholder="Login Password">
                  </div>
                </div>
<!--                <div class="form-group">
                  <label for="cust_gender" class="col-sm-2 control-label">Gender</label>
                  <div class="col-sm-10">
                      <select class="form-control" name="cust_gender" id="cust_gender">
                        <option <?php echo isSelected('Male', $gender); ?>>Male</option>
                        <option <?php echo isSelected('Female', $gender); ?>>Female</option>
                      </select>
                  </div>
                </div>-->
                <div class="form-group">
                  <label for="account_status" class="col-sm-2 control-label">Status</label>
                  <div class="col-sm-10">
                      <select class="form-control" name="account_status" id="account_status" required="">
                            <?php
                                $type_list = array('Enable', 'Disabled');
                                $account_status = '';
                                foreach( $type_list as $account_st ) {
                                    $account_status .= '<option value="'.$account_st.'" '.isSelected($account_st, $acc_status).'>'.$account_st.'</option>';
                                }
                                echo $account_status;
                            ?>
                      </select>
                  </div>
                </div>
<!--              <div class="form-group">
                  <label for="profile_detail" class="col-sm-2 control-label">Profile Detail</label>
                  <div class="col-sm-10">
                      <textarea class="form-control" id="profile_detail" name="profile_detail" rows="5" placeholder="Profile Details..."><?php echo $profile_detail; ?></textarea>
                  </div>
                </div>-->
              <!-- /.form group -->

            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>" />
                <button type="reset" class="btn btn-default">Reset Form</button>
                <button type="submit" name="submit_btn" value="Submit" class="btn btn-primary pull-right">Submit Form</button>
              </div>
             <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          <?php if( !empty($message) && $message == 'added' ) {
          echo '<div class="callout callout-success set_msg_bg">
                <p>User record has added successfully!</p>
            </div><br>';  
        }
        ?>
        </div>
        <div class="clear"></div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php require_once 'application/views/main_templates/footer_copyright.php'; ?>
  <!-- Control Sidebar -->
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->