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
            <div class="detail_row print_label_row">
                <div class="detail_cols report_inner_label">
                  <span><b>Report Date:</b></span>
                  <span class="label_set_value">
                    <?php
                      $report_date = $date_from . (!empty($date_to) ? ' &nbsp;To&nbsp; ' . $date_to : '');
                      echo $report_date;
                    ?>
                  </span>
                </div>
                <div class="clear"></div>
            </div>
            <div class="clear"></div>
        </header>
        <div class="report_heading">Report Summary</div>
        <table class="table table-bordered">
                <tr>
                  <th style="width:200px;">Payment / Receipt Detail</th>
                  <th style="width:200px;">Total Amount (Rs.)</th>
                </tr>
                <tr>
                  <td>Total Wheat Purchase Price</td>
                  <td><?php echo _nf($purchase_wheat['total_price']); ?></td>
                </tr>
                <tr>
                  <td>Rent Expense</td>
                  <td><?php echo _nf($purchase_wheat['rent_expense']); ?></td>
                </tr>
                <tr>
                  <td>Kanta Expense</td>
                  <td><?php echo _nf($purchase_wheat['kanta_expense']); ?></td>
                </tr>
                <tr>
                  <td><div class="set_total_label">Total Paid During Wheat Purchased (Rs.):</div></td>
                  <td>
                    <?php
                      $total_wheat_purchased = $purchase_wheat['total_price'] + $purchase_wheat['rent_expense'] + $purchase_wheat['kanta_expense'];
                      echo _nf($total_wheat_purchased);
                    ?>
                  </td>
                </tr>
                <tr>
                  <td>Total Sales Amount</td>
                  <td><?php echo _nf($sales_product['total_amount']); ?></td>
                </tr>
                <tr>
                  <td>Total Cash Received</td>
                  <td><?php echo _nf($sales_product['received_amount']); ?></td>
                </tr>
                <tr>
                  <td><div class="set_total_label">Total Receivable Remaining (Rs.):</div></td>
                  <td><?php echo _nf($sales_product['total_amount'] - $sales_product['received_amount']); ?></td>
                </tr>
                <tr>
                  <td>Total Salaries Paid</td>
                  <td><?php echo _nf($paid_salaries); ?></td>
                </tr>
                <tr>
                  <td>Total Expenses Amount</td>
                  <td><?php echo _nf($paid_total_exp); ?></td>
                </tr>
                <tr>
                  <td><div class="set_total_label">Total Salaries + Expenses (Rs.);</div></td>
                  <td>
                    <?php
                      $total_salaries_expense = $paid_salaries + $paid_total_exp;
                      echo _nf($total_salaries_expense);
                    ?>
                  </td>
                </tr>
              </table>
    </div>
</body>
</html>