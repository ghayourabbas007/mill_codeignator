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
                                <p>Vendor Payment has saved Successfully!</p>
                            </div>';
        }
        if( $message == 'deleted' ) {
            $message_view = '<br><div class="callout callout-danger set_msg_bg setTop">
                                <p>Vendor Payment has has deleted successfully!</p>
                            </div>';
        }
    ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Wheat Khata Page
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Accounts Section</a></li>
        <li><a href="#"> Accounts Payable</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content set_content_bk">
      <!-- Default box -->
      <div class="box set_page_box">
        <div class="box-body">
            <form class="form-horizontal" name="new_order_form" id="new_order_form" method="post" action="">
                <div class="set_table_align setTableWidth">
                    <h2 class="set_form_heading">Wheat Khata Management</h2>
                    <div class="set_name_label">
                      <b>Vendor Name: </b><?php echo $vendor['vendor_code'] . ' - ' . $vendor['full_name']; ?>
                    </div>
                    <div class="error_color" id="check_amount"></div>
                    <table class="table table-bordered">
                      <tbody>
                          <!-- <tr>
                              <th class="set_label_text">Order No.</th>
                              <td>
                                <select class="form-control" name="order_id" tabindex="0">
                                  <option value="">Select Customer Order No.</option>
                                    <?php echo $order_list; ?>
                                </select>
                              </td>
                          </tr> -->
                          <tr>
                              <th class="set_label_text">Payable Amount <input type="hidden" name="order_id" /></th>
                              <td><input type="number" readonly="" id="receivable_amount" name="receivable_amount" value="<?php echo $total_purhcased_wheat; ?>" class="form-control" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Total Cash Paid</th>
                              <td><input type="text" name="received_amount" required="" id="received_amount" value="<?php echo $total_paid_amount; ?>" class="form-control" onkeyup="calc_remaining_amt();if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')" readonly></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Remaining Amount</th>
                              <td><input type="number" readonly="" name="remaining_amount" id="remaining_amount" value="<?php echo $total_cash_remaining; ?>" class="form-control" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Cash Paid</th>
                              <td><input type="number" name="cash_paid" required="" id="rece_remaining" value="" class="form-control" onkeyup="calc_remaining_cash_amount()" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Paid Mode:</th>
                              <td>
                                <select class="form-control" name="paid_mode" onchange="setReceivingModeInput(this.value)" tabindex="0" required="">
                                  <?php
                                    $receiving_modes = vendor_khata_payment_modes('', 'Paid'); // common_function helper
                                    $mode_list = '';
                                    foreach ($receiving_modes as $mode_key => $mode) {
                                      $mode_list .= '<option value="'.$mode_key.'" '.isSelected($mode_key, '').'>'.$mode.'</option>';
                                    }
                                    echo $mode_list;
                                  ?>
                                </select>
                              </td>
                          </tr>
                           <tr class="pmt_mode_row" id="row_VB" style="display: none;">
                              <th class="set_label_text">Bank Name</th>
                              <td>
                                  <select class="form-control" name="bank_id" tabindex="0">
                                    <option value="">Select Bank Name</option>
                                    <?php echo $bank_list; ?>
                                  </select>
                              </td>
                          </tr>
                          <tr class="pmt_mode_row" id="row_VC" style="display: none;">
                              <th class="set_label_text">Cheque #</th>
                              <td><input type="number" name="cheque_no" value="" class="form-control" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Paid Date <!-- <i class="set_req">*</i> --></th>
                              <td>
                                  <div class="input-group date">
                                    <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                    </div>
                                      <input type="text" name="paid_date" required="" value="<?php echo date('d-m-Y'); ?>" class="form-control pull-right" id="datepicker">
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Comments</th>
                              <td>
                                <textarea class="form-control" name="transaction_comments"></textarea>
                              </td>
                          </tr>
                        <tr>
                            <td></td>
                <td>
                    <input type="hidden" value="<?php echo $khata_id; ?>" name="khata_id" />
                    <input type="hidden" value="<?php echo $total_paid_amount; ?>" name="receivedAmount" id="receivedAmount" />
                    <input type="hidden" value="<?php echo $total_cash_remaining; ?>" name="remainingdAmount" id="remainingdAmount" />
                    <input type="hidden" value="<?php echo $vendor['id']; ?>" name="vendor_id" />
                    <input type="hidden" value="" name="save_voucher" id="save_voucher" />
                    <button type="reset" class="btn btn-block btn-default">Reset</button>
                    <button type="submit" name="submit_btn" tabindex="5" value="Submit" class="btn btn-block btn-success">Submit</button>
                </td>
                        </tr>
                      </tbody>
                </table>
                </div>
                </form>
                <div class="clear"></div>
                <div class="set_khata_block">
                  <div class="khata_table_block">
                    <!-- <table class="set_khata_table">
                      <tbody>
                        <tr>
                          <th>Total Order</th>
                          <th>Cash Received</th>
                          <th>Cash Return</th>
                          <th>Remaining Amount</th>
                        </tr>
                        <tr>
                          <td><?php echo _nf($total_order_amount); ?></td>
                          <td><?php echo _nf($total_cash_received); ?></td>
                          <td><?php echo _nf($total_cash_return); ?></td>
                          <td><?php echo _nf($total_cash_remaining); ?></td>
                        </tr>
                      </tbody>
                    </table> -->
                  </div>                  
                  <div class="set_sub_heading heading_left_label">Wheat Khata Details</div>
                  <div class="heading_right_label">
                    <a href="<?php echo SITE_LINK.'print_purchase/wheat_details/'.$vendor['id']; ?>" target="_blank">
                    <img src="<?php echo PRINT_ICON; ?>" alt="Print"> &nbsp;Print Wheat Khata</a>
                  </div>
                  <div class="clearfix"></div>
                  <table class="table table-striped set_detail_table">
                <thead>
                <tr>
                  <th style="width: 15px">Sr#</th>
                  <th style="width:80px;">Date</th>
                  <th style="width:250px;">Details</th>
                  <th style="width:80px;">Amount</th>
                  <th style="width:80px;">Payment</th>
                  <th style="width:80px;">Balance</th>
                  <th style="width:80px;"><div class="center_text">Remarks</div></th>
                </tr>
                </thead>
                <tbody>
                    <?php 
                      $table_rows = '';
                      $total_order = 0;
                      $total_pmt_paid = 0;
                        if( count($results) > 0 && $vendor['id'] > 0 ) {
                            $i = 1;
                            foreach( $results as $rows ) {
                                $table_rows .= '<tr>
                                                    <td>'.$i.'</td>                                  
                                                    <td>'.set_date($rows['paid_date']).'</td>
                                                    <td>';
                                if ( $rows['order_id'] > 0 ) {
                                  //$order_row = $this->common_model->select_table_row('purchase_wheat', 'id', $rows['order_id']);
                                  //$purchase_amount = $order_row['total_payable'];
                                  $purchase_amount = $this->vendor_model->getPurchaseWheatVendorBalance(0, $rows['order_id']);
                                  $table_rows .= '<div class="inner_order_detail detail_table_column">
                                                <div class="center_text">Order '.$order_row['invoice_number'].'</div>
                                               <table class="report_table vendor_khata_table">';
                                  $table_rows .= '<tr>
                                                    <th style="width: 30px">#</th>
                                                    <th style="width: 130px">Items</th>
                                                    <th style="width: 60px">Total Weight</th>
                                                    <th style="width: 70px">Price per Kg</th>
                                                    <th style="width: 50px">Qty 100KG</th>
                                                    <th style="width: 90px">Total</th>
                                                  </tr>';
                                  $table_rows .= $this->vendor_khata_lib->vendor_purchase_wheat_khata_details($rows['order_id']);
                                  $table_rows .= '</table></div>'; 
                                } else {
                                  $purchase_amount = 0;
                                  if ( !empty($rows['transaction_comments']) ) {
                                    $table_rows .= $rows['transaction_comments'];
                                  } else {
                                    $table_rows .= 'Cash Paid';
                                  }
                                }
                                $remarks_note = ($rows['paid_mode'] != 'NP' ? 'Cash Paid' : 'Not Paid');
                                
                                $total_order   = $total_order + $purchase_amount;
                                $total_pmt_paid = $total_pmt_paid + $rows['paid_amount'];
                                $remaining_balance = $total_order - $total_pmt_paid;

                                $table_rows .= '</td>
                                                    <td>'.$purchase_amount.'</td>
                                                    <td>'._nf($rows['paid_amount']).'</td>
                                                    <td>'.($remaining_balance >= 0 ? $remaining_balance : abs($remaining_balance)).'</td>
                                                    <td>'.$remarks_note.'</td>
                                                  </tr>';
                                $i++;
                            }
                        } else {
                            $table_rows .= '<tr><td colspan="10">No Wheat Khata Details Found!</td></tr>';
                        }

                    echo $table_rows; 
                  ?>
                </tbody>
              </table> 
                </div>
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
          <form class="form-horizontal" name="customer-form" method="post" action="#">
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
                <button type="button" name="submit_btn" value="Submit" class="btn btn-primary pull-right" onclick="saveCustomerInfo()">Save Customer</button>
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