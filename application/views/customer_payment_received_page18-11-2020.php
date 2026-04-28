  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>assets/css/report_style.css">
<div class="wrapper">
  <?php //require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <?php
        $message_view = '';
        $messageOpt = array('saved', 'added', 'edited');
        if( in_array($message, $messageOpt) ) {
            $message_view = '<br><div class="callout callout-success set_msg_bg setTop">
                                <p>Customer cash has received Successfully!</p>
                            </div>';
        }
        if( $message == 'deleted' ) {
            $message_view = '<br><div class="callout callout-danger set_msg_bg setTop">
                                <p>Customer khata entry has deleted successfully!</p>
                            </div>';
        }
    ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Payment Received
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Accounts Section</a></li>
        <li><a href="#"> Accounts Receivable</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content set_content_bk">
      <!-- Default box -->
      <div class="box set_page_box">
        <div class="box-body">
            <form class="form-horizontal" name="new_order_form" id="new_order_form" method="post" action="">
                <div class="set_table_align setTableWidth">
                    <h2 class="set_form_heading">Customer Khata Management</h2><br>
                    <div class="error_color" id="check_amount"></div>
                    <table class="table table-bordered">
                      <tbody>
                          <tr>
                              <th class="set_label_text">Customer Name</th>
                              <td><?php echo $customer['customer_code'] . ' - ' . $customer['full_name']; ?></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Order No. <span class="set_req">*</span></th>
                              <td>
                                <select class="form-control" name="order_id" tabindex="0" required="">
                                  <option value="">Select Customer Order No.</option>
                                    <?php echo $order_list; ?>
                                </select>
                              </td>
                          </tr>
                          <tr style="background: #f9f6f6;">
                              <th class="set_label_text">Amount Type:</th>
                              <td>
                                <select class="form-control" name="amount_type" tabindex="0">
                                  <option value="REC">Cash Received</option>
                                  <option value="RET">Cash Return</option>
                                </select>
                              </td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Total Receivable</th>
                              <td><input type="number" readonly="" id="receivable_amount" name="receivable_amount" value="<?php echo $total_order_amount; ?>" class="form-control" /></td>
                          </tr>
                          <!-- <tr>
                              <th class="set_label_text">Total Cash Received</th>
                              <td><input type="number" name="received_amount" readonly="" id="received_amount" onkeyup="calc_remaining_amt()" value="<?php echo $total_cash_received; ?>" class="form-control" /></td>
                          </tr> -->
                          <!-- <tr>
                              <th class="set_label_text">Remaining Amount</th>
                              <td><input type="number" readonly="" name="remaining_amount" id="remaining_amount" value="<?php echo $total_cash_remaining; ?>" class="form-control" /></td>
                          </tr> -->
                          <tr>
                              <th class="set_label_text">Received / Return</th>
                              <td><input type="text" name="rece_remaining" required="" id="rece_remaining" value="" class="form-control" onkeyup="calc_remaining_cash_amount();if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Receiving Mode:</th>
                              <td>
                                <select class="form-control" name="received_mode" onchange="setReceivingModeInput(this.value)" tabindex="0" required="">
                                  <?php
                                    $receiving_modes = setCustomerKhataModes(); // common_function helper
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
                              <th class="set_label_text">Received Date</th>
                              <td>
                                  <div class="input-group date">
                                    <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                    </div>
                                      <input type="text" name="received_date" value="<?php echo date('d-m-Y'); ?>" class="form-control pull-right" id="datepicker">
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
                    <input type="hidden" value="<?php echo $total_cash_received; ?>" name="receivedAmount" id="receivedAmount" />
                    <input type="hidden" value="<?php echo $total_cash_remaining; ?>" name="remainingdAmount" id="remainingdAmount" />
                    <input type="hidden" value="<?php echo $customer_id; ?>" name="customer_id" />
                    <input type="hidden" value="" name="save_voucher" id="save_voucher" />
                    <input type="hidden" name="received_amount" id="received_amount" onkeyup="calc_remaining_amt()" value="<?php echo $total_cash_received; ?>" />
                    <input type="hidden" name="remaining_amount" id="remaining_amount" />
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
                  <!-- <div><b>Customer Name: </b> <?php echo $customer['customer_code'] . ' - ' . $customer['full_name']; ?></div> -->
                  <div class="khata_table_block">
                    <table class="set_khata_table">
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
                    </table>
                  </div>                  
                  <div class="set_sub_heading">Customer Khata Details</div>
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
                        if( count($results) > 0 && $customer_id > 0 ) {
                            $i = 1;
                            foreach( $results as $rows ) {
                                $table_rows .= '<tr>
                                                    <td>'.$i.'</td>                                  
                                                    <td>'.set_date($rows['sales_date'], 'd-M-Y').'</td>
                                                    <td class="set_col_background"><div class="inner_order_detail">';
                                $table_rows .= '<table class="report_table">';
                                $table_rows .= '<tr>
                                                  <th style="width: 30px">#</th>
                                                  <th style="width: 130px">Item Name</th>
                                                  <th style="width: 60px">Weight</th>
                                                  <th style="width: 70px">Price</th>
                                                  <th style="width: 50px">Qty</th>
                                                  <th style="width: 90px">Total</th>
                                                </tr>';
                                $table_rows .= $this->sales_voucher_libs->newOrderPrintInvoice( $rows['id'] );
                                $table_rows .= '</table>';                    
                                $table_rows .= '</div></td>
                                                    <td>'._nf($rows['total_amount']).'</td>
                                                    <td>'._nf($rows['received_amount']).'</td>
                                                    <td>'._nf($rows['total_amount'] - $rows['received_amount']).'</td>
                                                    <td><div class="center_text"><a href="'.SITE_LINK.'prints_sales/order_details/'.$customer_id.'/'.$rows['id'].'" target="_blank" title="Print Invoice"><img src="'.PRINT_ICON.'" alt="Print" class="del_icon"></a></div></td>
                                                  </tr>';

                                    $total_order = $total_order + $rows['total_amount'];

                                    //$table_rows .= '<tr><td colspan="6"><b>Customer Khata Details</b></td></tr>';
                            $table_rows .= '<tr class="order_detail_'.$rows['id'].'" style="display:none;">
                                              <td colspan="7" class="set_col_background"><div class="inner_order_detail">
                                            <table class="report_table">';
                            $table_rows .= '<tr>
                                              <th width="20%">Date</th>
                                              <th width="50%">Comments</th>
                                              <th width="30%">Amount Received</th>
                                            </tr>';

                            $khata_results = $this->customer_model->getCustomerKhataResults($customer_id, $rows['id']);                    
                            $total_recived = 0;                  
                            $total_return  = 0;

                            if ( count($khata_results) > 0 ) {
                              foreach ($khata_results as $khata_row) {
                                $table_rows .= '<tr>
                                                  <td>'.set_date($khata_row['received_date'], 'd-M-Y').'</td>';
                                if ( $khata_row['amount_type'] == 'REC' ) {
                                  $table_rows .= '<td>'.$khata_row['transaction_comments'].'</td>
                                                <td>'._nf($khata_row['received_amount']).'</td>';
                                } else {
                                  $table_rows .= '<td>Cash Return '.$khata_row['transaction_comments'].'</td>
                                                <td>-'._nf($khata_row['return_amount']).'</td>';
                                }

                                $table_rows .= '</tr>';

                                  $total_recived = $total_recived + $khata_row['received_amount'];
                                  $total_return  = $total_return + $khata_row['return_amount'];
                              }

                              $table_rows .= '<tr>
                                                <td colspan="2" class="right_align"><b>Total Receivable:</b></td>
                                                <td>'._nf($rows['total_amount']).'</td>
                                              </tr>';
                              $table_rows .= '<tr>
                                                <td colspan="2" class="right_align"><b>Recieved Amount:</b></td>
                                                <td>'._nf($total_recived).'</td>
                                              </tr>';
                              $table_rows .= '<tr>
                                                <td colspan="2" class="right_align"><b>Return Amount:</b></td>
                                                <td>'._nf($total_return).'</td>
                                              </tr>';
                              $table_rows .= '<tr>
                                                <td colspan="2" class="right_align"><b>Remaining Amount:</b></td>
                                                <td>'._nf(($rows['total_amount'] + $total_return) - $total_recived).'</td>
                                              </tr>';
                            }
                            
                            $table_rows .= '</table></div></td></tr>';

                                $i++;
                            }
                        } else {
                            $table_rows .= '<tr><td colspan="10">No Order Details Found!</td></tr>';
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
    <!-- <script src="<?php echo SITE_LINK; ?>assets/js/jquery-1.10.2.js"></script> -->