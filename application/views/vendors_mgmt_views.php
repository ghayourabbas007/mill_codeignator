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
        if( $message == 'deleted' ) { 
            $msg_view = '<div class="callout callout-danger set_msg_bg">
                    <p>Vendor Record has deleted Successfully!</p>
                </div><br>';
        } elseif( $message == 'notdel' ) { 
            $msg_view = '<div class="callout callout-danger set_msg_bg">
                    <p>Please first delete its parent records!</p>
                </div><br>';
        } 
        elseif( $message == 'edited' ) 
        {
        $msg_view = '<div class="callout callout-success set_msg_bg">
                        <p>Vendor Record has edited successfully!</p>
                    </div><br>';
        } else {
            $msg_view = '';
        }
    ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Vendors Management
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Users Management</a></li>
        <li><a href="#"> Vendors Management</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Vendors List</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>vendors_mgmt/vendors_add"><i class="add_plus_ic"></i> Add Vendors</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th style="width: 30px">#</th>
                      <th width="200">Vendor Name</th>
                      <th width="100">Vendor Code</th>
                      <th width="80">Contact No.</th>
                      <th width="120">Email Address</th>
                      <th width="100">Address</th>
                      <!-- <th width="80">Add Date</th> -->
                      <th width="80" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php echo $vendor_lists; ?>
                </tbody>
              </table>
            </div>
          </div>
            <?php echo $msg_view; ?>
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