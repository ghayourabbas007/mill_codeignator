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
        Utility Bills
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Expense Sections</a></li>
        <li><a href="#"> Utility Bills</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Manage Utility Bills</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>expense_sections/add_bills"><i class="add_plus_ic"></i> Add Bills</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th style="width:190px;">Bill Title</th>
                  <th style="width:160px;">Bill Amount</th>
                  <th style="width:130px;">Fine</th>
                  <th style="width:120px;">Total Bill</th>
                  <th style="width:140px;">Due Date</th>
                  <th style="width:100px;">Paid Date</th>
                </tr>
                <tr>
                  <td>Electricity Bill</td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                </tr>
                <tr>
                  <td>Suigas Bill</td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                </tr>
                <tr>
                  <td>WASA Bill</td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                  <td><input type="text" class="form-control" tabindex="" value="" id="wheat_qty1" name="wheat_qty[]" onkeyup="calc_production_qty('1')"></td>
                </tr>
              </table>
            </div>
            <?php echo $message_view; ?>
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