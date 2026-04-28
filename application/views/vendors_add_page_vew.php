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
        <?php echo $action_title; ?> Vendors
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Users Management</a></li>
        <li class="active"><?php echo $action_title; ?> Vendors</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="col-md-8">
          <div class="box box-primary">
            <div class="box-header">
              <h3 class="box-title"><?php echo $action_title; ?> Vendor Info</h3>
            </div>
              <form class="form-horizontal" name="vendor-form" method="post" action="">
            <div class="box-body">
                <div class="form-group">
                  <label for="vendor_code" class="col-sm-2 control-label">Vendor Code</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" readonly="" value="<?php echo $vendor_code; ?>" id="vendor_code" name="vendor_code" />
                  </div>
                </div>
                <div class="form-group">
                  <label for="full_name" class="col-sm-2 control-label">Full Name <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $full_name; ?>" id="full_name" name="full_name" placeholder="Full Name">
                  </div>
                </div>
                <div class="form-group">
                  <label for="email_address" class="col-sm-2 control-label">Email <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="email" class="form-control" required="" value="<?php echo $email_address; ?>" id="email_address" name="email_address" placeholder="Email Address">
                  </div>
                </div>
                <div class="form-group">
                  <label for="contact_no" class="col-sm-2 control-label">Contact No.</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" id="contact_no" value="<?php echo $contact_no; ?>" name="contact_no" placeholder="Contact Numnber" />
                  </div>
                </div>
                <div class="form-group">
                  <label for="cust_gender" class="col-sm-2 control-label">Gender</label>
                  <div class="col-sm-10">
                      <select class="form-control" name="cust_gender" id="cust_gender">
                        <option <?php echo isSelected('Male', $gender); ?>>Male</option>
                        <option <?php echo isSelected('Female', $gender); ?>>Female</option>
                      </select>
                  </div>
                </div>
              <!-- Date -->
<!--              <div class="form-group">
                <label for="datepicker" class="col-sm-2 control-label">Date of Birth</label>
                <div class="col-sm-10">
                <div class="input-group date">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                    <input type="text" name="date_of_birth" class="form-control pull-right" id="datepicker">
                </div>
                </div>
              </div>-->
              <div class="form-group">
                  <label for="cust_province" class="col-sm-2 control-label">Province</label>
                  <div class="col-sm-10">
                    <select class="form-control" name="cust_province" id="cust_province">
                        <?php 
                            $province_list = province_list();  // common_function helper lists
                            $province_opt = '';
                            foreach ( $province_list as $prov ) {
                                $province_opt .= '<option '.isSelected($prov, $province).'>'.$prov.'</option>';
                            }
                            echo $province_opt;
                        ?>
                      </select>
                  </div>
                </div>
              <div class="form-group">
                  <label for="city_name" class="col-sm-2 control-label">City Name</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" id="city_name" value="<?php echo $city_name; ?>" name="city_name" placeholder="City Name">
                  </div>
                </div>
              <div class="form-group">
                  <label for="resident_address" class="col-sm-2 control-label">Address <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $resident_address; ?>" id="resident_address" name="resident_address" placeholder="Resident Address">
                  </div>
                </div>
              <div class="form-group">
                  <label for="customer_notes" class="col-sm-2 control-label">Notes</label>
                  <div class="col-sm-10">
                      <textarea class="form-control" id="customer_notes" name="customer_notes" rows="5" placeholder="Enter Notes..."><?php echo $notes_message; ?></textarea>
                  </div>
                </div>
                <!-- <div class="form-group">
                  <label for="previous_balance" class="col-sm-2 control-label">Prev. Balance</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" value="<?php echo $previous_balance; ?>" id="previous_balance" name="previous_balance" placeholder="Previous Balance">
                  </div>
                </div> -->
              <!-- /.form group -->

            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <input type="hidden" name="vendor_id" value="<?php echo $vendor_id; ?>" />
                <input type="hidden" id="previous_balance" name="previous_balance" value="<?php echo $previous_balance; ?>" />
                <button type="reset" class="btn btn-default">Reset Form</button>
                <button type="submit" name="submit_btn" value="Submit" class="btn btn-primary pull-right">Submit Form</button>
              </div>
             <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          <?php if( !empty($action) && $action == 'added' ) {
          echo '<div class="callout callout-success set_msg_bg">
                <p>Vendor record has added successfully!</p>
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