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
                <div class="detail_cols"><b>Vendor Name:</b></div>
                <div class="detail_cols"><?php echo $vendor['vendor_code'] . ' ' . $vendor['full_name']; ?></div>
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
        <div class="report_heading">Purchase Wheat Detail Summary</div>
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
                                  // $order_row = $this->common_model->select_table_row('purchase_wheat', 'id', $rows['order_id']);
                                  // $purchase_amount = $order_row['total_payable'];
                                  $purchase_amount = $this->vendor_model->getPurchaseWheatVendorBalance(0, $rows['order_id']);
                                  $table_rows .= '<div class="inner_order_detail detail_table_column">
                                                <div class="center_text">Order '.$order_row['invoice_number'].'</div>
                                               <table class="report_table vendor_khata_table">';
                                  $table_rows .= '<tr>
                                                    <th width="50" style="width: 30px">#</th>
                                                    <th style="width: 100px">Items</th>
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
</body>
</html>