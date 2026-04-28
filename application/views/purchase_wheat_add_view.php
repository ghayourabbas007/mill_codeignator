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
        <div class="box-body set_form_table">
            <form class="form-horizontal" name="pvoucher_form" id="pvoucher_form" method="post" action="">
                <table class="table table-bordered form_table">
                      <tbody id="new_rows">
                        <tr>
                          <th colspan="2">Date</th>
                          <th colspan="3" style="width:160px;">Party Name <i class="set_req1">*</i></th>
                          <th colspan="3"></th>
                        </tr>
                        <tr>
                            <td colspan="2">
                              <div class="input-group date">
                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                <input type="text" name="purchaseDate" accesskey="t" value="<?php echo $purchaseDate; ?>" style="text-align:center;" class="form-control pull-right" value="" id="datepicker">
                              </div>
                            </td>
                            <td colspan="3">
                                <div class="set_cust_field set_width1">
                                    <select class="form-control select2" name="vendor_id" id="vendor_id" tabindex="0" required="">
                                        <option value="">Select Party Name</option>
                                        <?php echo $vendor_list; ?>
                                    </select>
                                </div>
                                <div class="set_add_link set_width2">
                                    <a href="#javascript" data-toggle="modal" data-target="#modal-default">+</a>
                                </div>
                                <div class="clear"></div>
                            </td>
                            <td colspan="3"></td>
                        </tr>
                        <tr>
                          <th>Gari No. <i class="set_req1">*</i></th>
                          <th>Cotla No. <i class="set_req1">*</i></th>
                          <th>Weight in Kg</th>
                          <th class="text-center">per kg rate</th>
                          <th class="text-center" style="width: 150px;">Total amount</th>
                          <th class="text-center">Karaya</th>
                          <th class="text-center">Net amount</th>
                          <th></th>
                        </tr>
                        <?php echo $pwheat_edit_rows; ?>
                        <tr>
                            <td>
                                <div class="set_vendor_veh">
                                    <div>
                                        <input type="text" class="form-control" name="vehicle_no[]" tabindex="1" autocomplete="off" onkeyup="get_vehicleno_list()" id="vehicle_no" />
                                    </div>
                                    <div class="set_veh_list" id="view_veh_list" style="display: none;">
                                    </div>
                                </div>                                
                            </td>
                            <td><input type="text" class="form-control" id="cotla_no_1" name="cotla_no[]" tabindex="1" value="" /></td>
                            <td><input type="text" class="form-control" id="weight_1" tabindex="1" onkeyup="calc_total_price(1)" name="weight[]" value="" /></td>
                            <td><input type="text" class="form-control" id="price_per_kg_1" tabindex="1" onkeyup="calc_total_price(1)" name="price_per_kg[]" value="" /></td>
                            <td><input type="text" class="form-control" id="total_price_1" readonly="" name="total_price[]" value="" /></td>
                            <td><input type="text" class="form-control" id="rent_expense_1" tabindex="1" onkeyup="calc_total_price(1)" name="rent_expense[]" value="" /></td>
                            <td><input type="text" class="form-control" id="net_amount_1" readonly="" name="net_amount[]" value="" /></td>
                            <td>
                              <input type="hidden" id="bags_qty_1" name="bags_qty[]" tabindex="1" onkeyup="calc_50kg_tokg(1)" value="" />
                              <input type="hidden" id="bori_qty_1" name="bori_qty[]" tabindex="1" onkeyup="calc_100kg_tokg(1)" value="" />
                              <input type="hidden" id="kanta_expense_1" tabindex="1" name="kanta_expense[]" value="" />
                                <div class="set_plus_icon">
                                    <a href="#javascript" onclick="addNewRowsInPurchase()">+</a>
                                </div>
                            </td>
                        </tr>
                      </tbody>
                      <tfoot>
                          <tr>
                            <th colspan="6"></th>
                            <th colspan="2">
                              <input type="hidden" value="<?php echo $purchase_id; ?>" name="purchase_id" />
                              <input type="hidden" value="<?php //echo $purchase_id; ?>0" name="wheat_khata_id" />
                              <input type="hidden" value="" name="save_voucher" id="save_voucher" />
                              <input type="hidden" value="1" id="counter_id" />
                              <button type="submit" name="submit_btn" tabindex="5" value="Submit" class="btn btn-block btn-success">Save Record<?php //echo $action_title; ?></button>
                            </th>
                        </tr>
                      </tfoot>
                </table>
            <br><br>
            <div class="set_sub_heading">Today Purchase Wheat Lists</div>
            <table class="table table-bordered">
                <tr>
                  <th style="width: 50px">Sr#</th>
                  <th style="width:200px;">Party Name</th>
                  <th style="width:100px;">Bags Quantity</th>
                  <th style="width:100px;">Bori Quantity</th>
                  <th style="width:100px;">Weight</th>
                  <th style="width:130px;">Total Weight</th>
                  <th class="text-center" style="width:130px;">Action</th>
                </tr>
                <?php echo $purchase_wheat_rows; ?>
              </table>
            <br>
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
<div class="modal fade" id="modal-default">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><b>Add Party Info</b></h4>
            <div id="return_msg"></div>
            <div id="return_msg"></div>
        </div>
        <div class="modal-body">
          <form class="form-horizontal" name="vendor-form" method="post" action="#">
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
                      <input type="email" class="form-control" required="" id="email_address" name="email_address" placeholder="Email Address">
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
                  </div>
                </div>
              <div class="form-group">
                  <label for="resident_address" class="col-sm-2 control-label">Address</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" id="resident_address" name="resident_address" placeholder="Present Address">
                  </div>
                </div>
              <!-- /.form group -->

            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <input type="hidden" value="<?php echo $vendor_code; ?>" id="vendor_code" name="vendor_code" />
                <button type="button" name="submit_btn" value="Submit" onclick="savePartyInfo()" class="btn btn-primary pull-right">Submit Form</button>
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