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
                    <h1 class="set_report_heading">Report Title: Customer Khata Summary</h1>
            </div>
            <div class="clear"></div><br><br>
            <div class="detail_row">
                <div class="detail_cols"><b>Customer Name:</b></div>
                <div class="detail_cols"><?php echo $customer['customer_code'] . '-' . $customer['full_name']; ?></div>
                <div class="detail_cols"><b>Print Date:</b></div>
                <div class="detail_cols"><?php echo date('d-M-Y'); ?></div>
                <div class="detail_cols"><b>Total Order:</b></div>
                <div class="detail_cols">Rs. <?php echo _nf($report_detail['total_amount']); ?></div>
                <div class="detail_cols"><b>&nbsp;</b></div>
                <div class="detail_cols">&nbsp;<?php //echo $report_detail['order_date']; ?></div>
                <div class="detail_cols"><b>Cash Received:</b></div>
                <div class="detail_cols">Rs. <?php echo _nf($report_detail['total_received']); ?></div>
                <div class="detail_cols"><b>Remaining:</b></div>
                <div class="detail_cols">Rs. <?php echo _nf($report_detail['total_remaining']); ?></div>
                <div class="clear"></div>
            </div>
            <div class="clear"></div>
        </header>
        <div class="report_heading">Report Summary</div>
        <table class="report_table">
            <tr>
                <th style="width: 50px;">Sr#</th>
                <th style="width: 80px;">Order #</th>
                <th style="width: 130px;">Order Date</th>
                <th style="width: 120px;">Prev. Balance</th>
                <th style="width: 150px;">Order Amount</th>
                <th style="width: 120px;">Total Amount</th>
                <th style="width: 90px;">Received</th>
                <th style="width: 90px;">Remaining</th>
                <th style="width: 30px;" class="text_center">Status</th>
            </tr>
            <?php echo $report_detail['table_rows']; ?>
        </table><br>
    </div>
</body>
</html>