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
                    <h1 class="set_report_heading">Report Title: Purchase Wheat Report</h1>
            </div>
            <div class="clear"></div><br><br>
            <div class="detail_row">
                <div class="detail_cols"><b>Total Bags:</b></div>
                <div class="detail_cols"><?php echo $report_detail['bags_qty']; ?></div>
                <div class="detail_cols"><b>Total Bori:</b></div>
                <div class="detail_cols"><?php echo $report_detail['bori_qty']; ?></div>
                <div class="detail_cols"><b>Net Weight:</b></div>
                <div class="detail_cols"><?php echo $report_detail['net_weight']; ?></div>
                <div class="detail_cols"><b>Total Weight:</b></div>
                <div class="detail_cols"><?php echo $report_detail['total_weight']; ?></div>
                <div class="detail_cols"><b>Report Date:</b></div>
                <div class="detail_cols"><?php echo $report_date; ?></div>
                <?php echo $date_range; ?>
                <div class="clear"></div>
            </div>
            <div class="clear"></div>
        </header>
        <div class="report_heading">Report Summary</div>
        <table class="report_table">
            <tr>
                <th style="width: 30px">#</th>
                  <th style="width:190px;">Party Name</th>
                  <th style="width:120px;">Bags (50KG)</th>
                  <th style="width:120px;">Bori (100KG)</th>
                  <th style="width:120px;">Weight</th>
                  <th style="width:140px;">Total Weight</th>
                  <th style="width:140px;">Purchase Date</th>
                  <th style="width:100px;" class="text-center">Add Date</th>
            </tr>
            <?php echo $report_detail['table_rows']; ?>
        </table>
    </div>
</body>
</html>