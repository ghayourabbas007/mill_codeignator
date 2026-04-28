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
            $message_view = '<br><div class="callout callout-success set_msg_bg">
                                <p>Purchase Wheat has '.$message.' successfully!</p>
                            </div>';
        }
        if( $message == 'deleted' ) {
            $message_view = '<br><div class="callout callout-danger set_msg_bg">
                                <p>Purchase Wheat has deleted successfully!</p>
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
    <section class="content-header set_content_bk">
      <h1>
        Purchase Wheat
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Purchase Management</a></li>
        <li><a href="#"> Purchase Wheat</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <!-- Default box -->
      <div class="box set_page_box">
        <div class="box-body">
            <form class="form-horizontal" name="pvoucher_form" id="pvoucher_form" method="post" action="">
                <table class="table table-bordered form_table">
                      <tbody id="new_rows">
                        <tr>
                          <th style="width:130px;">Date</th>
                          <th colspan="2" style="width:160px;">Party Name</th>
                          <th colspan="4"></th>
                        </tr>
                        <tr>
                            <td><input type="text" class="form-control" name="purchaseDate" value="<?php echo $purchaseDate; ?>" /></td>
                            <td colspan="2">
                                <select class="form-control" name="vendor_id" id="vendor_id" tabindex="0" required="">
                                  <option value="">Select Party Name</option>
                                  <?php echo $vendor_list; ?>
                                </select>
                            </td>
                            <td colspan="4"></td>
                        </tr>
                        <tr>
                          <th>Gari No. <i class="set_req1">*</i></th>
                          <th>Bags Quantity</th>
                          <th>Bori Quantity</th>
                          <th>Cotla No. <i class="set_req1">*</i></th>
                          <th>Weight</th>
                          <th class="">Total Weight</th>
                          <th></th>
                        </tr>
                        <tr>
                            <td>
                                <div class="set_vendor_veh">
                                    <div>
                                        <input type="text" class="form-control" name="vehicle_no" autocomplete="off" onkeyup="get_vehicleno_list()" id="vehicle_no" />
                                    </div>
                                    <div class="set_veh_list" id="view_veh_list" style="display: none;">
                                    </div>
                                </div>                                
                            </td>
                            <td><input type="text" class="form-control" name="bags_qty[]" value="<?php //echo $purchase_time; ?>" /></td>
                            <td><input type="text" class="form-control" name="bori_qty[]" value="<?php //echo $purchase_time; ?>" /></td>
                            <td><input type="text" class="form-control" name="cotla_no[]" value="<?php //echo $purchase_time; ?>" /></td>
                            <td><input type="text" class="form-control" name="weight[]" value="<?php //echo $purchase_time; ?>" /></td>
                            <td><input type="text" class="form-control" name="total_weight[]" value="<?php //echo $purchase_time; ?>" /></td>
                            <td>
                                <div class="set_plus_icon">
                                    <a href="#javascript" onclick="addNewRowsInPurchase()">+</a>
                                </div>
                            </td>
                        </tr>
                      </tbody>
                      <tfoot>
                          <tr>
                            <td colspan="5"></td>
                            <td colspan="2">
                              <input type="hidden" value="<?php echo $detail_p_id; ?>" name="detail_p_id" />
                              <input type="hidden" value="<?php echo $purchase_id; ?>" name="purchase_id" />
                              <input type="hidden" value="" name="save_voucher" id="save_voucher" />
                              <input type="hidden" value="1" id="counter_id" />
                              <button type="submit" name="submit_btn" tabindex="5" value="Submit" class="btn btn-block btn-success">Save Record<?php //echo $action_title; ?></button>
                            </td>
                        </tr>
                      </tfoot>
                </table>
            <br>
<!--            <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">Sr#</th>
                  <th>Vendor Name</th>
                  <th>Item Name</th>
                  <th>Bags Weight</th>
                  <th>Price per bag</th>
                  <th style="width:100px;">Price Per KG</th>
                  <th style="width:100px;">Quantity</th>
                  <th style="width:130px;">Total Price</th>
                  <th style="width:100px;">Disc. Amount</th>
                  <th style="width:130px;">Net Price</th>
                  <th class="text-center" style="width:100px;">Action</th>
                </tr>
                <?php echo $p_voucher_detail; ?>
              </table>-->
            <br><br>
            <div class="clear"></div>
            <br>
             </form>
            <?php echo $message_view; ?>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->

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