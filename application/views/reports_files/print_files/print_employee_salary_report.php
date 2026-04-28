<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo ( !empty($title) ? $title . ' - ' . SYSTEM_TITLE : 'Welcome to ' . SYSTEM_TITLE ); ?></title>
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
                    <h1 class="set_report_heading">Report Title: Employee Salary Report</h1>
            </div>
            <div class="clear"></div><br><br>
            <div class="detail_row">
                <div class="detail_cols"><b>Total Employees:</b></div>
                <div class="detail_cols"><?php echo $report_detail['total_rows']; ?></div>
                <div class="detail_cols"><b>Report Date:</b></div>
                <div class="detail_cols"><?php echo $report_date; ?></div>
                <div class="detail_cols"><b>Total Paid:</b></div>
                <div class="detail_cols">Rs. <?php echo _nf($report_detail['total_paid']); ?></div>
                <div class="detail_cols">&nbsp;</div>
                <div class="detail_cols">&nbsp;</div>
                <?php echo $date_range; ?>
                <div class="clear"></div>
            </div>
            <div class="clear"></div>
        </header>
        <div class="report_heading">Report Summary</div>
        <table class="report_table">
            <tr>
                  <th style="width: 40px">Sr#</th>
                  <th style="width:200px;">Name</th>
                  <th style="width:100px;" class="text-center">Designation</th>
                  <th style="width:100px;" class="text-center">Basic</th>
                  <th style="width:60px;">Overtime</th>
                  <th style="width:60px;">Bonus</th>
                  <th style="width:100px;">Allowances</th>
                  <th style="width:80px;">Fine</th>
                  <th style="width:100px;">Deduction</th>
                  <th style="width:19px;">Total</th>
                  <th style="width:90px;">Paid</th>
                  <th style="width:110px;">Month</th>
                  <th style="width:100px;">Paid Date</th>
                </tr>
            <?php echo $report_detail['table_rows']; ?>
        </table>
    </div>
</body>
</html>