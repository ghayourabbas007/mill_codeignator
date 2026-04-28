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
        Account Receivable
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Accounts Management</a></li>
        <li><a href="#"> Account Receivable</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
            <form method="post" action="" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
                  <th style="width:100px;">Order #</th>
                  <th style="width:200px;">Customer Name</th>
                  <th style="width:140px;">Date From</th>
                  <th style="width:120px;">Date To</th>
                  <th style="width:130px;"></th>
                </tr>
                <tr>
                    <td><input type="text" class="form-control" value="<?php echo $order_no; ?>" name="order_no" placeholder="Order #"></td>
                    <td><input type="text" class="form-control" value="<?php echo $customer_name; ?>" name="customer_name" placeholder="Customer Name"></td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" name="date_from" class="form-control pull-right" value="<?php echo $date_from; ?>" id="datepicker">
                      </div>
                    </td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" name="date_to" class="form-control pull-right" value="<?php echo $date_to; ?>" id="datepicker1">
                      </div>
                    </td>
                    <td><button type="submit" name="search_btn" value="Search" class="btn btn-block btn-info">Search Order</button></td>
                </tr>
              </table>                
            </form>
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Account Receivable</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>sales_mgmt/sales_voucher"><i class="add_plus_ic"></i> Add New Order</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
               <thead>
                    <tr>
                      <th style="width: 30px">#</th>
                      <th style="width:90px;">Order #</th>
                      <th style="width:180px;">Customer Name</th>
                      <th style="width:150px;">Previous Recv.</th>
                      <th style="width:110px;">Order Amt.</th>
                      <th style="width:140px;">Total Receivable</th>
                      <th style="width:120px;">Recv. Amount</th>
                      <th style="width:130px;">Remaining (Rs.)</th>
                      <th style="width:100px;">Order Date</th>
                      <th style="width: 80px" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php echo $s_voucher_lists; ?>
                </tbody>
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