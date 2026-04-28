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
        <table class="report_table">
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
                      $order_recived = 0;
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
                                    $order_recived = $order_recived + $rows['received_amount'];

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
                            }

                            $total_amount_received = ($total_recived > 0 ? $total_recived : $order_recived);
                            $table_rows .= '<tr>
                                                <td colspan="2" class="right_align"><b>Total Receivable:</b></td>
                                                <td>'._nf($total_order).'</td>
                                              </tr>';
                            $table_rows .= '<tr>
                                              <td colspan="2" class="right_align"><b>Recieved Amount:</b></td>
                                              <td>'._nf($total_amount_received).'</td>
                                            </tr>';
                            $table_rows .= '<tr>
                                              <td colspan="2" class="right_align"><b>Return Amount:</b></td>
                                              <td>'._nf($total_return).'</td>
                                            </tr>';
                            $table_rows .= '<tr>
                                              <td colspan="2" class="right_align"><b>Remaining Amount:</b></td>
                                              <td>'._nf(($total_order + $total_return) - $total_amount_received).'</td>
                                            </tr>';
                            
                            $table_rows .= '</table></div></td></tr>';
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