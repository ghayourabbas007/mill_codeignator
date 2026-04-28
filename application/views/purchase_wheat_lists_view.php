  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
  <?php
    $message_view = '';
    $messageOpt = array('saved', 'added', 'edited');
    if( in_array($message, $messageOpt) ) {
        $message_view = '<div class="callout callout-success set_msg_bg">
                            <p>Purchase Wheat has '.$message.' successfully!</p>
                        </div>';
    }
    if( $message == 'deleted' ) {
        $message_view = '<div class="callout callout-danger set_msg_bg">
                            <p>Purchase voucher has deleted successfully!</p>
                        </div>';
    }
 ?>
<div class="wrapper">
  <?php require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Purchase Management
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Purchase Management</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
         <form method="GET" action="" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
<!--                  <th style="width:20%;">Party Name</th>-->
                  <th style="width:20%;">Purchase From</th>
                  <th style="width:20%;">Purchase To</th>
                  <th style="width:40%;"></th>
                </tr>
                <tr>
<!--                    <td>
                        <select class="form-control select2" name="vendor_id">
                            <option value="">Select Party Name</option>
                            <?php echo $vendor_list; ?>
                      </select>
                    </td>-->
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
                    <td>
                        <button type="submit" name="search_btn" value="Search" class="btn btn-block btn-info set_btn_width">Submit</button>
                    </td>
                </tr>
              </table>              
            </form>   
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Purchase Wheat List</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>purchase_wheat/add"><i class="add_plus_ic"></i> Add New</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="purchase_wheat" class="table table-bordered">
                <thead>
                    <tr>
                      <th style="width: 30px">#</th>
                      <th style="width:210px;">Party Name</th>
                      <th style="width:100px;">Gari No.</th>
                      <th style="width:100px;">Cotla No.</th>
                      <th style="width:100px;">Weight in KG</th>
                      <th style="width:100px;">100KG Qty</th>
                      <th style="width:130px;">Purchase Date</th>
                      <th style="width: 90px" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php echo $purchase_list['table_rows']; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-right">Total Values:</th>
                        <th><?php echo $purchase_list['weight']; ?></th>
                        <th colspan="3"><?php echo $purchase_list['total_100kg_qty']; ?></th>
                    </tr>
                </tfoot>
              </table>
            </div>
            <?php echo $message_view; ?>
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