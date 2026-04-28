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
        Add Salaries
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Payroll Section</a></li>
        <li><a href="#"> Add Salaries</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
            <div id="salary_value"></div>
        <div class="col-md-12">
            <form method="post" action="" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
                  <th style="width:20%;">Employee Designation</th>
                  <th style="width:20%;">Salary Month</th>
                  <th style="width:20%;">Paid Date</th>
                  <th style="width:40%;"></th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control" name="desingation_id" id="desingation_id" required="">
                            <option value="">Select Designation</option>
                            <?php echo $design_options; ?>
                      </select>
                    </td>
                    <td>
                        <select class="form-control" name="salary_month" id="salary_month" required="">
                            <option value="">Select Salary Month</option>
                            <?php echo $moth_options; ?>
                      </select>
                    </td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" name="paid_date" class="form-control pull-right" value="<?php echo $paid_date; ?>" id="datepicker">
                      </div>
                    </td>
                    <td>
                        <button type="submit" name="search_btn" value="Search" class="btn btn-block btn-info set_btn_width">Submit</button>
                    </td>
                </tr>
              </table>                
            </form>
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Add Salaries</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>employees_mgmt/add_employee"><i class="add_plus_ic"></i> Add Employee</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th style="width: 50px">#</th>
                  <th style="width:200px;">Employee Name</th>
                  <th style="width:100px;" class="text-center">Basic Pay</th>
                  <th style="width:100px;">Overtime</th>
                  <th style="width:120px;">Bonus</th>
                  <th style="width:130px;">Allowances</th>
                  <th style="width:100px;">Fine</th>
                  <th style="width:100px;">Deduction</th>
                  <th style="width:140px;">Total</th>
                  <th style="width:100px;">Paid</th>
                </tr>
                <?php echo $employee_list_rows; ?>
              </table>
            </div>
            <!-- /.box-body -->
<!--            <div class="box-footer clearfix">
              <ul class="pagination pagination-sm no-margin pull-right">
                <li><a href="#">&laquo;</a></li>
                <li><a href="#">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">&raquo;</a></li>
              </ul>
            </div>-->
          </div>
      </div>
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