  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>assets/css/report_style.css">
<div class="wrapper">
  <?php require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <?php
        $message_view = '';
        $messageOpt = array('saved', 'added', 'edited');
        if( in_array($message, $messageOpt) ) {
            $message_view = '<div class="callout callout-success set_msg_bg setTop">
                                <p>Order Record has '.$message.' successfully!</p>
                            </div>';
        }
        if( $message == 'deleted' ) {
            $message_view = '<div class="callout callout-danger set_msg_bg setTop">
                                <p>Order Record has deleted successfully!</p>
                            </div>';
        }
    ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Customer Order Details
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Sales Management</a></li>
        <li><a href="#"> Customer Order Details</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <form method="post" action="" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
                  <th style="width:400px;">Customer Name</th>
                  <!-- <th style="width:140px;">Date From</th>
                  <th style="width:120px;">Date To</th> -->
                  <th style="width:130px;"></th>
                </tr>
                <tr>
                    <td>
                      <select class="form-control select2" required="" id="customerID" name="customer_id" tabindex="0" accesskey="c">
                          <option value="">Select Customer</option>
                          <?php echo $customer_list; ?>
                        </select>
                    </td>
                    <!-- <td>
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
                    </td> -->
                    <td><button type="submit" name="search_btn" value="Search" class="btn btn-block btn-info">Search Order</button></td>
                </tr>
              </table>                
            </form>
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Customer Order Details</h3>
              <?php
                if ( $customer_id > 0 ) {
                  echo '<h3 class="box-title pull-right">
                            <a href="'.SITE_LINK.'prints_sales/order_details/'.$customer_id.'" target="_blank"><i class="print_ic"></i> Print Record</a>
                        </h3>';
                }
                ?>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th style="width: 30px">#</th>
                  <th style="width:80px;">Order #</th>
                  <th style="width:150px;">Order Amount</th>
                  <th style="width:100px;">Received</th>
                  <th style="width:100px;">Remaining</th>
                  <th style="width:140px;">Order Date</th>
                </tr>
                </thead>
                <tbody>
                    <?php 
                      $table_rows = '';
                      $total_order = 0;                     
                      $total_recived = 0;                    
                      $total_return  = 0;                    
                        if( count($results) > 0 && $customer_id > 0 ) {
                            $i = 1;
                            foreach( $results as $rows ) {
                                $table_rows .= '<tr>
                                                    <td>'.$i.'</td>
                                                    <td>'.$rows['invoice_numb'].'</td>
                                                    <td>'._nf($rows['total_amount']).'</td>
                                                    <td>'._nf($rows['received_amount']).'</td>
                                                    <td>'._nf($rows['total_amount'] - $rows['received_amount']).'</td>                                  
                                                    <td>'.set_date($rows['sales_date'], 'd-M-Y').'</td>
                                                  </tr>';

                                    $table_rows .= '<tr><td colspan="6"><div class="order_detail_block">';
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
                                    $table_rows .= '</div></td></tr>';

                                    $total_order = $total_order + $rows['total_amount'];

                                $i++;
                            }
                            $table_rows .= '<tr><td colspan="6"><b>Customer Khata Details</b></td></tr>';
                            $table_rows .= '<tr><td colspan="6"><div class="order_detail_block"><table class="report_table">';
                            $table_rows .= '<tr>
                                              <th width="20%">Date</th>
                                              <th width="50%">Comments</th>
                                              <th width="30%">Amount Received</th>
                                            </tr>';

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
                                                <td>'._nf($total_order).'</td>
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
                                                <td>'._nf($total_order - ($total_recived + $total_return)).'</td>
                                              </tr>';
                            }
                            
                            $table_rows .= '</table></div></td></tr>';
                        } else {
                            $table_rows .= '<tr><td colspan="10">No Order Details Found!</td></tr>';
                        }

                    echo $table_rows; 
                  ?>
                </tbody>
              </table>              
            </div>
          </div>
      </div>
    </div>
        <div class="clear"></div>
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