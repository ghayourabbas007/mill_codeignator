<?php
if( $order_id > 0 ) {
    echo '<script>window.open("'.SITE_LINK.'sales_mgmt/print_new_order/'.$order_id.'")</script>';
    
    //redirect('sales_mgmt/sales_voucher');
}

?>
<link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
<div class="wrapper">
  <?php //require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <?php
        $message_view = '';
        $messageOpt = array('saved', 'added', 'edited');
        if( in_array($message, $messageOpt) ) {
            $message_view = '<br><div class="callout callout-success set_msg_bg setTop">
                                <p>New Order has '.$message.' successfully!</p>
                            </div>';
        }
        if( $message == 'deleted' ) {
            $message_view = '<br><div class="callout callout-danger set_msg_bg setTop">
                                <p>New Order has deleted successfully!</p>
                            </div>';
        }
    ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        New Order
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Sales Management</a></li>
        <li><a href="#"> New Order</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content set_content_bk">
      <!-- Default box -->
      <div class="box set_page_box">
        <div class="box-body">
            <form class="form-horizontal" name="new_order_form" id="new_order_form" method="post" action="">
                <div class="set_table_align">
                    <h2 class="set_form_heading">New Order Form - Date : <?php echo date('Y-m-d'); ?></h2><br>
                    <div id="set_error_msg"></div>
                    <div class="col-sm-8">
                        <table class="table table-bordered">
                      <tbody>
                        <tr>
                          <th style="width:200px;">Item Name</th>
                          <th style="width:150px;">Weight</th>
                          <th style="width:230px;">Price Per Bag <i class="set_req1">*</i></th>
                          <th style="width:100px;">Quantity <i class="set_req1">*</i></th>
                          <th style="width:230px;">Total Price (Rs.)</th>
                        </tr>
                      <?php echo $sales_items_list; ?>
                      </tbody>
                </table>
                    </div>
                    <div class="col-sm-4">
                        <table class="table table-bordered">
                            <tbody>
                              <tr>
                                <th colspan="2" style="width:230px;">Date <i class="set_req1">*</i></th>
                                <th style="width:130px;">Order No.</th>
                              </tr>
                              <tr>
                                <td colspan="2">
                            	<div class="input-group date">
				                  <div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
                                    <input type="text" name="sales_date" accesskey="t" value="<?php echo $sales_date; ?>" class="form-control pull-right" value="" id="datepicker">
				                </div>
                            </td>
                            <td><input type="text" class="form-control" name="order_no" readonly="" value="<?php echo $order_no; ?>" /></td>
                              </tr>
                              <tr>
                                <td colspan="3">
                                    <div class="set_cust_field">
                                        <select class="form-control select2" required="" onchange="getCustomerPreBalance(this.value)" id="customerID" name="customer_id" tabindex="0" accesskey="c">
                                        <option value="">Select Customer</option>
                                        <?php echo $customer_list; ?>
                                    </select>
                                </div>
                                <div class="set_add_link">
                                    <a href="#javascript" data-toggle="modal" data-target="#modal-default">+</a>
                                </div>
                                <div class="clear"></div>
                                </td>
                              </tr>
                        <tr>
                            <th colspan="2" class="text-right">Previous Balance :</th>
                            <th class="text-center"><div id="cust_prev_balance"><?php echo $previous_receivable; ?></div></th>
                        </tr>
                        <tr>
                            <th colspan="2" class="text-right">Net Total Amount :</th>
                            <th class="text-center"><div id="itemNetPrice"><?php echo $sv_total_price; ?></div></th>
                        </tr>
                        <!-- <tr>
                            <th colspan="2" class="text-right">Total Receivable :</th>
                            <th class="text-center"><div id="tt_receivable"><?php echo $total_receivable; ?></div></th>
                        </tr> -->
                        <tr>
                            <th colspan="2" class="text-right">Received Amount :</th>
                            <td>
                                <input type="number" class="form-control" accesskey="r" value="<?php echo $received_amount; ?>" tabindex="2" name="received_amount" id="received_amount" onkeyup="setPaidAmount()" step="1" min="0">
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" class="text-right">Remaining Amount :</th>
                            <td>
                                <input type="number" class="form-control" required="" id="remain_amount" value="<?php echo $remaining_amount; ?>" name="remain_amount" readonly="" step="0.01">
                            </td>
                        </tr>
                        <tr>
                            <td><button type="reset" accesskey="z" class="btn btn-block btn-primary">Reset</button></td>
                <td>
                    <input type="hidden" value="<?php //echo $detail_p_id; ?>" name="detail_p_id" />
                    <input type="hidden" value="<?php echo $sales_id; ?>" name="sales_id" />
                    <input type="hidden" value="<?php echo $previous_receivable; ?>" name="previous_balance" id="previous_balance" />
                    <input type="hidden" value="<?php echo $total_receivable; ?>" name="total_receivable" id="total_receivable" />
                    <input type="hidden" value="<?php echo $sv_total_price; ?>" name="order_total_amount" id="order_total_amount" />
                    <input type="hidden" value="" name="save_voucher" id="save_voucher" />
                    <input type="hidden" value="REC" name="amount_type" />
                    <button type="submit" accesskey="s" onclick="set_remaining_amt()" name="submit_btn" tabindex="5" value="Submit" class="btn btn-block btn-success"><?php echo $action_title; ?> Order</button>
                </td>
                <td>
                    <?php echo $print_link; ?>
                </td>
                        </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="clear"></div>
                </div>
                </form>
            <br>
            <div class="set_sub_heading">Today Order Lists <?php echo date('d/m/Y'); ?> :</div>
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th style="width: 30px">Sr#</th>
                  <th style="width:140px;">Customer Name</th>
                  <th style="width:120px;">Order Number</th>
                  <th style="width:100px;">Total Amount</th>
                  <th style="width:100px;" class="text-center">Order Date</th>
                  <th style="width:100px;" class="text-center">Order Status</th>
                  <th class="text-center" style="width:120px;">Action</th>
                </tr>
                </thead>
                <tbody>
                    <?php echo $new_orders_rows; ?>
                </tbody>
              </table>
            <br><br>
            <div class="clear"></div>
            <br>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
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
    <div class="modal fade" id="modal-default">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><b>Add Customer</b></h4>
            <div id="return_msg"></div>
        </div>
        <div class="modal-body">
            <form class="form-horizontal" name="customer-form" id="customer_form" method="post" action="#">
            <div class="box-body">
                <div class="form-group">
                  <label for="full_name" class="col-sm-2 control-label">Name <i class="set_req">*</i></label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" required="" id="full_name" name="full_name" placeholder="Full Name">
                  </div>
                </div>
                <div class="form-group">
                  <label for="email_address" class="col-sm-2 control-label">Email</label>
                  <div class="col-sm-10">
                      <input type="email" class="form-control" id="email_address" name="email_address" placeholder="Email Address">
                  </div>
                </div>
                <div class="form-group">
                  <label for="contact_no" class="col-sm-2 control-label">Contact #</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" id="contact_no" name="contact_no" placeholder="Contact Numnber" />
                  </div>
                </div>
                <div class="form-group">
                  <label for="cust_gender" class="col-sm-2 control-label">Gender</label>
                  <div class="col-sm-10">
                      <select class="form-control" name="cust_gender" id="cust_gender">
                        <option>Male</option>
                        <option>Female</option>
                      </select>
                  </div>
                </div>
              <div class="form-group">
                  <label for="cust_province" class="col-sm-2 control-label">Province</label>
                  <div class="col-sm-10">
                    <select class="form-control" name="cust_province" id="cust_province">
                        <?php 
                            $pronice_list = array('Punjab', 'Sindh', 'Balochistan', 'Gilgit-Baltistan', 'Khyber Pakhtunkhwa');
                            $pronice_opt = '';
                            foreach ( $pronice_list as $prov ) {
                                $pronice_opt .= '<option>'.$prov.'</option>';
                            }
                            echo $pronice_opt;
                        ?>
                      </select>
                  </div>
                </div>
              <div class="form-group">
                  <label for="city_name" class="col-sm-2 control-label">City Name</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" id="city_name" name="city_name" placeholder="City Name">
                      <input type="hidden" value="<?php echo $customer_code; ?>" id="customer_code" name="customer_code" />
                  </div>
                </div>
              <div class="form-group">
                  <label for="resident_address" class="col-sm-2 control-label">Address</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" id="resident_address" name="resident_address" placeholder="Resident Address">
                  </div>
                </div>
              <!-- /.form group -->

            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <!-- <button type="reset" class="btn btn-default">Reset Form</button>-->
                <button type="button" name="customer_submit" value="Submit" class="btn btn-primary pull-right" onclick="saveCustomerInfo()">Save Customer</button>
              </div>
             <!-- /.box-footer -->
            </form>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->