<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $title; ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>assets/css/common_style.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>dist/css/AdminLTE.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body onload="window.print();">
<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-xs-12">
        <h2 class="page-header">
          <i class="set_print_icon"></i> <?php echo SYSTEM_TITLE; ?>
          <small class="pull-right">Date: <?php echo date('F j, Y'); ?></small>
        </h2>
      </div>
      <!-- /.col -->
    </div>
    <!-- info row -->
    <div class="row invoice-info">
      <div class="col-sm-4 invoice-col">
        From
        <address>
          <strong><?php echo COMPANY_NAME; ?></strong><br>
          Islamabad, Punjab<br>
          Pakistan<br>
          Phone: <?php echo $row['contact_no']; ?><br>
          Email: <?php echo $row['email_address']; ?>
        </address>
      </div>
      <!-- /.col -->
      <div class="col-sm-4 invoice-col">
<!--        To
        <address>
          <strong>John Doe</strong><br>
          795 Folsom Ave, Suite 600<br>
          San Francisco, CA 94107<br>
          Phone: (555) 539-1037<br>
          Email: john.doe@example.com
        </address>-->
      </div>
      <!-- /.col -->
      <div class="col-sm-4 invoice-col">
        <b>Invoice #: SVIN<?php echo $rowsv['invoice_numb']; ?></b><br>
        <br>
<!--        <b>Order ID:</b> 4F3S8J<br>-->
        <b>Sales Due:</b> <?php echo set_date($rowsv['sales_date'], 'F j, Y'); ?><br>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Table row -->
    <div class="row">
      <div class="col-xs-12 table-responsive">
        <table class="table table-striped">
          <thead>
          <tr>
            <th>Customer Name</th>
            <th>Sales Item</th>
            <th>Price Per KG</th>
            <th>Total Weight (KG)</th>
            <th>Sub Total</th>
            <th>Discount</th>
            <th>Net Total</th>
          </tr>
          </thead>
          <tbody>
          <?php echo $sv_detail_rows; ?>
          </tbody>
        </table>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->

    <div class="row">
      <!-- accepted payments column -->
      <div class="col-xs-6">
        <p class="lead">Payment Methods:</p>

        <p class="text-muted well well-sm no-shadow" style="margin-top: 10px;">
          Received Cash
        </p>
      </div>
      <!-- /.col -->
      <div class="col-xs-6">
        <p class="lead">Pyament Received Date : <?php echo date('F j, Y'); ?></p>

        <div class="table-responsive">
          <table class="table">
            <tr>
              <th style="width:50%">Subtotal:</th>
              <td>Rs. <?php echo _nf($sv_total_price); ?></td>
            </tr>
            <tr>
              <th>Discount</th>
              <td>Rs. <?php echo _nf($rowsv['net_discount']); ?></td>
            </tr>
            <tr>
              <th>Service Charges:</th>
              <td>Rs. <?php echo _nf($rowsv['service_charges']); ?></td>
            </tr>
            <tr>
              <th>Total:</th>
              <td>Rs. <?php echo _nf($final_total_price); ?></td>
            </tr>
          </table>
        </div>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>
<!-- ./wrapper -->
</body>
</html>