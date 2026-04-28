<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Daily Sales Report - Flour Mills Mgmt. System</title>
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


<body onload="window.print()">
    <div class="print_content">
        <?php echo $invoice_headers; ?>
        <div class="report_heading1">Customer Invoice</div>
        <table class="report_table">
            <tr>
                <th style="width: 30px">#</th>
                  <th style="width: 130px">Item Name</th>
                  <th style="width: 60px">Weight</th>
                  <th style="width: 70px">Price</th>
                  <th style="width: 50px">Qty</th>
                  <th style="width: 90px">Total</th>
            </tr>
            <?php echo $order_detail_rows; ?>
            <tr>
                <td colspan="5" class="set_total_text">Net Total Amount:</td>
                <td><?php echo _nf($rowsv['total_amount']); ?></td>
            </tr>            
            <!-- <tr>
                <td colspan="5" class="set_total_text">Previous Balance:</td>
                <td><?php echo _nf($rowsv['previous_receivable']); ?></td>
            </tr>            
            <tr>
                <td colspan="5" class="set_total_text">Total Receivable:</td>
                <td><?php echo _nf($rowsv['total_receivable']); ?></td>
            </tr> -->            
            <tr>
                <td colspan="5" class="set_total_text">Received Amount:</td>
                <td><?php echo _nf($rowsv['received_amount']); ?></td>
            </tr>            
            <tr>
                <td colspan="5" class="set_total_text">Remaining Amount:</td>
                <td><?php echo _nf($remaining_balance); ?></td>
            </tr>
        </table>
        <br>
            <div class="clear">                    
                    <b>Propriter:</b> Haji Yousaf Hayat Khan (Late.) and Brothers
            </div>
        <div class="line_break"></div>
        <?php echo $invoice_headers; ?>
        <div class="report_heading1">Store Invoice</div>
        <table class="report_table">
            <tr>
                <th style="width: 30px">#</th>
                  <th style="width: 130px">Item Name</th>
                  <th style="width: 60px">Weight</th>
                  <th style="width: 70px">Price</th>
                  <th style="width: 50px">Qty</th>
                  <th style="width: 90px">Total</th>
            </tr>
            <?php echo $order_detail_rows; ?>
            <tr>
                <td colspan="5" class="set_total_text">Net Total Amount:</td>
                <td><?php echo _nf($rowsv['total_amount']); ?></td>
            </tr>            
            <!-- <tr>
                <td colspan="5" class="set_total_text">Previous Balance:</td>
                <td><?php echo _nf($rowsv['previous_receivable']); ?></td>
            </tr>            
            <tr>
                <td colspan="5" class="set_total_text">Total Receivable:</td>
                <td><?php echo _nf($rowsv['total_receivable']); ?></td>
            </tr> -->            
            <tr>
                <td colspan="5" class="set_total_text">Received Amount:</td>
                <td><?php echo _nf($rowsv['received_amount']); ?></td>
            </tr>            
            <tr>
                <td colspan="5" class="set_total_text">Remaining Amount:</td>
                <td><?php echo _nf($remaining_balance); ?></td>
            </tr>
        </table>
<!--        <table class="report_table">
            <tr>
                <th style="width: 30px">#</th>
                  <th style="width: 130px">Item Name</th>
                  <th style="width: 60px">Weight</th>
                  <th style="width: 50px">Qty</th>
            </tr>
            <?php echo $store_order_detail; ?>
        </table>-->
        <br>
            <div class="clear">                    
                    <b>Propriter:</b> Haji Yousaf Hayat Khan (Late.) and Brothers
            </div>
        <div class="line_break"></div>
        <?php echo $invoice_headers; ?>
        <div class="report_heading1">Gatepass Invoice</div>
        <table class="report_table">
            <tr>
                <th style="width: 30px">#</th>
                  <th style="width: 130px">Item Name</th>
                  <th style="width: 60px">Weight</th>
                  <th style="width: 70px">Price</th>
                  <th style="width: 50px">Qty</th>
                  <th style="width: 90px">Total</th>
            </tr>
            <?php echo $order_detail_rows; ?>
            <tr>
                <td colspan="5" class="set_total_text">Net Total Amount:</td>
                <td><?php echo _nf($rowsv['total_amount']); ?></td>
            </tr>            
           <!--  <tr>
                <td colspan="5" class="set_total_text">Previous Balance:</td>
                <td><?php echo _nf($rowsv['previous_receivable']); ?></td>
            </tr>            
            <tr>
                <td colspan="5" class="set_total_text">Total Receivable:</td>
                <td><?php echo _nf($rowsv['total_receivable']); ?></td>
            </tr> -->            
            <tr>
                <td colspan="5" class="set_total_text">Received Amount:</td>
                <td><?php echo _nf($rowsv['received_amount']); ?></td>
            </tr>            
            <tr>
                <td colspan="5" class="set_total_text">Remaining Amount:</td>
                <td><?php echo _nf($remaining_balance); ?></td>
            </tr>
        </table>
        <br>
            <div class="clear">                    
                    <b>Propriter:</b> Haji Yousaf Hayat Khan (Late.) and Brothers
            </div>
        <div class="line_break"></div><br>
    </div>
</body>
</html>