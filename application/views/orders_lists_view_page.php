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
  <?php
        $message_view = '';
        $messageOpt = array('saved', 'added', 'edited');
        if( in_array($message, $messageOpt) ) {
            $message_view = '<div class="callout callout-success set_msg_bg setTop">
                                <p>Order Record has '.$message.' successfully!</p>
                            </div>';
        }
        if( $message == 'deleted' ) {
            $message_view = '<div class="callout callout-danger set_msg_bg setTop">
                                <p>Order Record has deleted successfully!</p>
                            </div>';
        }
    ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Order List
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Sales Management</a></li>
        <li><a href="#"> Order List</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Order List</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>sales_mgmt/sales_voucher"><i class="add_plus_ic"></i> Add New</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th style="width: 30px">#</th>
                  <th style="width:100px;">Order #</th>
                  <th style="width:200px;">Customer Name</th>
                  <th style="width:130px;">Total Amount (Rs.)</th>
                  <th style="width:120px;">Order Date</th>
                  <th style="width:100px;">Order Issue</th>
                  <th style="width: 140px" class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                    <?php echo $s_voucher_lists; ?>
                </tbody>
              </table>
            </div>
          </div>
      </div>
    </div>
        <div class="clear"></div>
        <?php echo $message_view; ?>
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