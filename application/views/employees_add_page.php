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
        <?php echo $action_title; ?> Employee
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Users Management</a></li>
        <li class="active"><?php echo $action_title; ?> Employee</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="col-md-8">
          <div class="box box-primary">
            <div class="box-header">
              <h3 class="box-title"><?php echo $action_title; ?> Employee Info</h3>
            </div>
              <form class="form-horizontal" name="employee-form" method="post" action="">
            <div class="box-body">
                <div class="form-group">
                  <label for="full_name" class="col-sm-2 control-label">Full Name <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $full_name; ?>" id="full_name" name="full_name" placeholder="Full Name">
                  </div>
                </div>
                <div class="form-group">
                  <label for="desingation_id" class="col-sm-2 control-label">Designation <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <select class="form-control" name="desingation_id" id="desingation_id" required="">
                            <option value="">Select Designation</option>
                            <?php echo $design_options; ?>
                      </select>
                  </div>
                </div>
                <div class="form-group">
                  <label for="email_address" class="col-sm-2 control-label">Email Address <i class="set_req">*</i></label>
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
              <div class="form-group">
                <label for="datepicker" class="col-sm-2 control-label">Date of Birth</label>
                <div class="col-sm-10">
                <div class="input-group date">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                    <input type="text" name="date_of_birth" class="form-control pull-right" value="<?php echo $date_of_birth; ?>" id="datepicker">
                </div>
                </div>
              </div>
              <div class="form-group">
                <label for="datepicker1" class="col-sm-2 control-label">Joining Date <i class="set_req">*</i></label>
                <div class="col-sm-10">
                <div class="input-group date">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                    <input type="text" name="joining_date" class="form-control pull-right" value="<?php echo $joining_date; ?>" required="" id="datepicker1">
                </div>
                </div>
              </div>
              <div class="form-group">
                  <label for="qualification_id" class="col-sm-2 control-label">Qualification <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <select class="form-control" name="qualification_id" id="qualification_id" required="">
                            <option value="">Select Qualification</option>
                            <?php echo $qualification_opt; ?>
                      </select>
                  </div>
                </div>
              <div class="form-group">
                  <label for="years_of_exp" class="col-sm-2 control-label">Years of Exp. <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <select class="form-control" name="years_of_exp" id="years_of_exp" required="">
                            <option value="">Select Years of Experience</option>
                            <?php
                                $exp_ptions = '';                            
                                for($i=0; $i <= 30; $i++ ) {
                                    $option_value = ( $i == 0 ? 'Fresh' : $i );
                                    $exp_ptions .= '<option value="'.$i.'" '.isSelected($i, $years_of_exp).'>'.$option_value.'</option>';
                                }
                                echo $exp_ptions;
                            ?>
                      </select>
                  </div>
                </div>
<!--              <div class="form-group">
                  <label for="customer_notes" class="col-sm-2 control-label">Exp. Detail</label>
                  <div class="col-sm-10">
                      <textarea class="form-control" id="customer_notes" name="customer_notes" rows="5" placeholder="Experience Details..."><?php echo $notes_message; ?></textarea>
                  </div>
                </div>-->
                <div class="form-group">
                  <label for="city_name" class="col-sm-2 control-label">Basic Pay</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $basic_pay; ?>" name="basic_pay" placeholder="Basic Salary">
                  </div>
                </div>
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
                  <label for="perm_address" class="col-sm-2 control-label">Permanent Address <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" value="<?php echo $perm_address; ?>" id="perm_address" name="perm_address" placeholder="Permanent Address">
                  </div>
                </div>
              <div class="form-group">
                  <label for="profile_detail" class="col-sm-2 control-label">Profile Detail</label>
                  <div class="col-sm-10">
                      <textarea class="form-control" id="profile_detail" name="profile_detail" rows="5" placeholder="Profile Details..."><?php echo $profile_detail; ?></textarea>
                  </div>
                </div>
              <!-- /.form group -->

            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <input type="hidden" name="employee_id" value="<?php echo $employee_id; ?>" />
                <button type="reset" class="btn btn-default">Reset Form</button>
                <button type="submit" name="submit_btn" value="Submit" class="btn btn-primary pull-right">Submit Form</button>
              </div>
             <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          
        </div>
        <div class="clear"></div>
        <?php if( !empty($message) && $message == 'added' ) {
          echo '<div class="callout callout-success set_msg_bg setTop">
                <p>Employee records has '.$message.' successfully!</p>
            </div><br>';  
        }
        ?>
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