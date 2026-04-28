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
                <table class="table table-bordered">
                      <tbody>
                      <tr>
                          <td style="width:250px;">Vendor <i class="set_req1">*</i></td>
                          <td style="width:230px;">Item <i class="set_req1">*</i></td>
                          <td style="width:130px;">Price Per Kg <i class="set_req1">*</i></td>
                          <td style="width:150px;" class="set_vu_col">Quantity <i class="set_req1">*</i></td>
                          <td style="width:120px;">Total</td>
                          <td style="width:100px;">Disc. (%)</td>
                          <td style="width:150px;" class="">Net Total</td>
                          <td></td>
                        </tr>
                      <tr>
                          <td>
                              <select class="form-control" name="vendor_id" tabindex="0" required="">
                                  <option value="">Select Vendor</option>
                                  <?php echo $vendor_list; ?>
                              </select>
                          </td>
                          <td>
                              <select class="form-control" name="item_cate" onchange="get_item_price(this.value)" tabindex="1" required="">
                                  <option value="">Select Item</option>
                                  <?php echo $category_list; ?>
                              </select>
                          </td>
                          <td><input type="number" class="form-control" required="" tabindex="2" value="<?php echo $price_per_kg; ?>" name="price_pkg" id="price_pkg" onkeyup="calc_pv_total_price()" step="0.01" placeholder="Price / KG" /></td>
                          <td><input type="number" class="form-control" value="<?php echo $purchased_qty; ?>" required="" tabindex="3" name="purchase_qty" id="purchase_qty" onkeyup="calc_pv_total_price()" placeholder="Qty" /></td>
                          <td><input type="text" class="form-control" value="<?php echo $dt_total_amount; ?>" name="total_pprice" id="total_pprice" placeholder="Total" readonly="" /></td>
                          <td><input type="number" class="form-control" step="0.01" value="<?php echo $dt_discount; ?>" tabindex="4" name="disc_percent" id="disc_percent" onkeyup="calc_pv_total_price()" placeholder="Disc." /></td>
                          <td><input type="text" class="form-control" value="<?php echo $dt_payable_amount; ?>" name="net_total" id="net_total" placeholder="Net Total" readonly="" /></td>
                          <td>
                              <input type="hidden" value="<?php echo $detail_p_id; ?>" name="detail_p_id" />
                              <input type="hidden" value="<?php echo $purchase_id; ?>" name="purchase_id" />
                              <input type="hidden" value="" name="save_voucher" id="save_voucher" />
                              <button type="submit" name="submit_btn" tabindex="5" value="Submit" class="btn btn-block btn-primary"><?php echo $action_title; ?></button>
                          </td>
                        </tr>
                      </tbody>
                </table>
            <br>
            <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">Sr#</th>
                  <th>Vendor Name</th>
                  <th>Item Name</th>
                  <th style="width:100px;">Price Per KG</th>
                  <th style="width:100px;">Quantity</th>
                  <th style="width:130px;">Total Price</th>
                  <th style="width:100px;">Discount (%)</th>
                  <th style="width:130px;">Net Price</th>
                  <th class="text-center" style="width:100px;">Action</th>
                </tr>
                <?php echo $p_voucher_detail; ?>
              </table>
            <br><br>
            <div class="">
            <div class="col-sm-8 pull-right set_table_border">
                <table class="table table-bordered">
                <tr>
                    <td>Total Amount</td>
                    <td>Discount (PKR)</td>
                    <td>Net Amount</td>
                    <td>S. Charges</td>
                    <td>Payable Amount</td>
                </tr>
                <tr>
                    <td>
                        <input type="number" class="form-control" value="<?php echo $pv_total_price; ?>" name="net_total_amount" id="ntotal_amount" readonly="" />
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control" onkeyup="disc_amount()" value="<?php echo $net_disc; ?>" id="net_disc" name="net_disc" placeholder="Disc." />
                    </td>
                    <td><input type="number" class="form-control" value="<?php echo $net_p_amount; ?>" name="net_p_amount" id="net_p_amount" placeholder="Net Amount" readonly="" /></td>
                    <td>
                        <input type="number" class="form-control" onkeyup="disc_amount()" value="<?php echo $service_charges; ?>" id="s_charges" name="service_charges" />
                    </td>
                    <td>
                     <input type="number" class="form-control" name="net_payable_amt" value="<?php echo $npayable_amount; ?>" id="net_payable_amt" readonly="" />
                    </td>
                </tr>
                <tr><td colspan="5">&nbsp;</td></tr>
                <tr>
                    <td>Paid Amount</td>
                    <td>Rem. Amount</td>
                    <td>Purchase Date</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>
                        <input type="number" class="form-control" value="<?php echo $paid_amount; ?>" id="paid_amount" onkeyup="set_paid_amount()" name="paid_amount" />
                    </td>
                    <td><input type="number" class="form-control" value="<?php echo $remaining_amount; ?>" id="remain_amnt" name="remaining_amount" readonly="" /></td>
                    <td colspan="3">
                        <div class="input-group date">
                            <div class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </div>
                              <input type="text" name="purchase_date" class="form-control pull-right" value="<?php echo $purchase_date; ?>" id="datepicker">
                              <input type="hidden" name="total_qty" id="total_qty" value="" />
                          </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        <div class="errorMsg" id="check_payable_pr"></div>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td><button type="button" onclick="redirect_page('purchase_mgmt/purchase_voucher')" class="btn btn-block btn-primary">New</button></td>
                    <td><button type="button" onclick="<?php echo $voucher_del; ?>" class="btn btn-block btn-danger">Delete</button></td>
                    <td><button type="button" class="btn btn-block btn-success" onclick="<?php echo $pvoucher_form; ?>">Save</button></td>
                    <td><?php echo $print_link; ?></td>
                </tr>
              </table>
            </div>
                <div class="clear"></div>
            </div>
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