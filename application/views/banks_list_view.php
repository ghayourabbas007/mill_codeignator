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
                <p>Product Item has deleted Successfully!</p>
            </div><br>';
    } elseif( $message == 'notdel' ) { 
        $msg_view = '<div class="callout callout-danger set_msg_bg">
                <p>Please first delete its parent records!</p>
            </div><br>';
    }
    elseif( $message == 'edited' || $message == 'added' ) 
    {
    $msg_view = '<div class="callout callout-success set_msg_bg">
                    <p>Product Item has '.$message.' successfully!</p>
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
        Banks Management
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Bank List</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Bank List</h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form role="form" name="customer_form" method="post" action="" class="set_form_group">
                <table class="table table-bordered">
                <tr>
                  <th>Bank Name</th>
                  <th>Account #</th>
                  <th>Branch Contact</th>
                  <th>Full Address</th>
                  <th></th>
                </tr>
                <tr>
                  <td>
                    <input type="text" name="full_name" id="full_name" value="<?php echo $rows['full_name']; ?>" class="form-control" required="" placeholder="Enter Bank Name">
                  </td>
                  <td>
                    <input type="text" name="account_no" value="<?php echo $rows['account_no']; ?>" class="form-control" placeholder="Enter Account Number">
                  </td>
                  <td>
                    <input type="text" name="contact_no" value="<?php echo $rows['contact_no']; ?>" class="form-control" placeholder="Enter Contact Number">
                  </td>
                  <td>
                    <input type="text" name="branch_address" required="" value="<?php echo $rows['branch_address']; ?>" class="form-control" placeholder="Enter Branch Address">
                  </td>
                  <td>
                    <input type="hidden" name="customer_id" value="<?php echo $bank_id; ?>">
                    <button type="submit" name="submit_btn" value="Submit" class="btn btn-block btn-success">Submit</button>
                  </td>
                </tr>
              </table>
               </form>
              <table id="example1" class="table table-bordered table-hover set_table_borders">
                  <thead>
                  <tr>
                    <th width="5%">Sr#</th>
                    <th width="25%">Bank Name</th>
                    <th width="20%">Account #</th>
                    <th width="20%">Branch Contact</th>
                    <th width="25%">Branch Address</th>
                    <th width="20%" class="text-center">Action</th>
                  </tr>
                  </thead>
                    <?php echo $table_rows; ?>
                </table>
            </div>
            <!-- /.box-body -->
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