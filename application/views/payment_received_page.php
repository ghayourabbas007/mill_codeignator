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
                                <p>Order Payment has updated Successfully!</p>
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
                    <h2 class="set_form_heading">Payment Received Form</h2><br>
                    <div class="error_color" id="check_amount"></div>
                    <table class="table table-bordered">
                      <tbody>
                          <tr>
                              <th class="set_label_text">Order No.</th>
                              <td><?php echo $row['invoice_numb']; ?></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Customer Name</th>
                              <td><?php echo $customer_name; ?></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Order Date</th>
                              <td><?php echo set_date($row['sales_date'], 'd-M-Y'); ?></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Receivable Amount</th>
                              <td><input type="number" readonly="" id="receivable_amount" name="receivable_amount" value="<?php echo $row['total_receivable']; ?>" class="form-control" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Received Amount</th>
                              <td><input type="number" name="received_amount" readonly="" id="received_amount" onkeyup="calc_remaining_amt()" value="<?php echo $row['received_amount']; ?>" class="form-control" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Remaining Amount</th>
                              <td><input type="number" readonly="" name="remaining_amount" id="remaining_amount" value="<?php echo $row['remain_amount']; ?>" class="form-control" /></td>
                          </tr>
                          <?php if( $row['remain_amount'] > 0 ) { ?>
                          <tr>
                              <th class="set_label_text">Received Remaining</th>
                              <td><input type="number" name="rece_remaining" id="rece_remaining" value="<?php //echo $row['remain_amount']; ?>" class="form-control" onkeyup="calcRemAmount()" /></td>
                          </tr>
                          <tr>
                              <th class="set_label_text">Received Date</th>
                              <td>
                                  <div class="input-group date">
                                    <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                    </div>
                                      <input type="text" name="received_date" value="<?php echo date('m/d/Y'); ?>" class="form-control pull-right" id="datepicker">
                                  </div>
                              </td>
                          </tr>
                          <?php } ?>
                          <tr>
                              <th class="set_label_text">Order Issued</th>
                              <td>
                                  <select class="form-control" name="issue_status" tabindex="0" required="">
                                        <?php echo $issue_status; ?>
                                    </select>
                              </td>
                          </tr>
                        <tr>
                            <td></td>
                <td>
                    <input type="hidden" value="<?php echo $sales_id; ?>" name="sales_id" />
                    <input type="hidden" value="<?php echo $row['received_amount']; ?>" name="receivedAmount" id="receivedAmount" />
                    <input type="hidden" value="<?php echo $row['remain_amount']; ?>" name="remainingdAmount" id="remainingdAmount" />
                    <input type="hidden" value="<?php echo $row['customer_id']; ?>" name="customer_id" id="customer_id" />
                    <input type="hidden" value="" name="save_voucher" id="save_voucher" />
                    <button type="reset" class="btn btn-block btn-default">Reset</button>
                    <button type="submit" name="submit_btn" tabindex="5" value="Submit" class="btn btn-block btn-success">Submit</button>
                </td>
                        </tr>
                      </tbody>
                </table>
                </div>
                </form>
            <br>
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