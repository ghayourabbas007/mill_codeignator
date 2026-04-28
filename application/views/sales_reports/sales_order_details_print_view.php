<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $title; ?> - Flour Mills Mgmt. System</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/font-awesome/css/font-awesome.min.css">
   <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>assets/css/common_style.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>assets/css/report_style.css">
  <link rel="icon" type="image/jpg" href="<?php echo SITE_LINK; ?>assets/img/favi_icon.jpg" />
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
    <!-- Google Font -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>assets/css/fonts_css.css" />
  <script>
      BASE_LINK = '<?php echo SITE_LINK; ?>';
  </script>
</head>


<body>
    <div class="report_content">
        <header>
            <div class="set_left_col">
                <div class="set_logo_col">
                    <img src="<?php echo SITE_LINK; ?>assets/img/dashboard_icon.jpg" class="img-circle" alt="User Image" />
                </div>                
                <div class="set_main_title">
                    <h1 class="set_report_heading"><?php echo REPORT_MAIN_TITLE; ?></h1>
                    <div>PH: <?php echo CONTACT_NO; ?></div>
                </div>
                <div class="clear"></div>
            </div>
            <div class="set_right_col">
                    <h1 class="set_report_heading">Report Title: <?php echo $title; ?></h1>
            </div>
            <div class="clear"></div><br><br>
            <div class="detail_row">
                <div class="detail_cols"><b>Customer:</b></div>
                <div class="detail_cols"><?php echo $customer['customer_code'] . ' ' . $customer['full_name']; ?></div>
                <div class="detail_cols"><b>Print Date:</b></div>
                <div class="detail_cols"><?php echo date('d-M-Y'); ?></div>
                <!-- <div class="detail_cols"><b>Cash Received:</b></div>
                <div class="detail_cols">Rs. <?php echo _nf($report_detail['total_received']); ?></div>
                <div class="detail_cols"><b>Remaining:</b></div>
                <div class="detail_cols">Rs. <?php echo _nf($report_detail['total_remaining']); ?></div> -->
                <div class="clear"></div>
            </div>
            <div class="clear"></div>
        </header>
        <div class="report_heading">Customer Order Detail Summary</div>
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
                      $total_pmt_rec = 0;
                        if( count($results) > 0 && $customer_id > 0 ) {
                            $i = 1;
                            foreach( $results as $rows ) {
                                $table_rows .= '<tr>
                                                    <td>'.$i.'</td>                                  
                                                    <td>'.set_date($rows['received_date']).'</td>
                                                    <td>';

                                if ( $rows['amount_type'] == 'REC' ) {
                                  $remarks_note = 'Cash Received';
                                } else {
                                  $remarks_note = 'Cash Return';
                                }

                                if ( $rows['order_id'] > 0 ) {
                                  $order_row = $this->common_model->select_table_row('sales_vouchers', 'id', $rows['order_id']);
                                  $order_amount = $order_row['total_amount'];
                                  $table_rows .= '<div class="inner_order_detail">
                                                <div class="center_text">Order '.$order_row['invoice_numb'].'</div>
                                               <table class="report_table">';
                                  $table_rows .= '<tr>
                                                    <th style="width: 30px">#</th>
                                                    <th style="width: 130px">Item Name</th>
                                                    <th style="width: 60px">Weight</th>
                                                    <th style="width: 70px">Price</th>
                                                    <th style="width: 50px">Qty</th>
                                                    <th style="width: 90px">Total</th>
                                                  </tr>';
                                  $table_rows .= $this->sales_voucher_libs->newOrderPrintInvoice( $rows['order_id'] );
                                  $table_rows .= '</table></div>'; 
                                  $remarks_note = 'Customer Order';
                                } else {
                                  $order_amount = ($rows['return_amount'] > 0 ? $rows['return_amount'] : 0);
                                  if ( !empty($rows['transaction_comments']) ) {
                                    $table_rows .= $rows['transaction_comments'];
                                  } else {
                                    $table_rows .= $remarks_note;
                                  }
                                }
                                
                                //$payment_amount = ($rows['received_amount'] > 0 ? $rows['received_amount'] : $rows['return_amount']);
                                $total_order   = $total_order + $order_amount;
                                $total_pmt_rec = $total_pmt_rec + $rows['received_amount'];
                                $remaining_balance = $total_order - $total_pmt_rec;

                                $table_rows .= '</td>
                                                    <td>'._nf($order_amount).'</td>
                                                    <td>'._nf($rows['received_amount']).'</td>
                                                    <td>'.($remaining_balance >= 0 ? $remaining_balance : '+'.abs($remaining_balance)).'</td>
                                                    <td>'.$remarks_note.'</td>
                                                  </tr>';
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
</body>
</html>