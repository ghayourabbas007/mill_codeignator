  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
<div class="wrapper">
  <?php require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <?php echo $title; ?>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Reports Section</a></li>
        <li><a href="#"><?php echo $title; ?></a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
            <form method="POST" action="" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
                  <th style="width:140px;">Date From</th>
                  <th style="width:120px;">Date To</th>
                  <th style="width:130px;"></th>
                  <th style="width:230px;"></th>
                </tr>
                <tr>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" required="" name="date_from" class="form-control pull-right" value="<?php echo $date_from; ?>" id="datepicker">
                      </div>
                    </td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" name="date_to" class="form-control pull-right" value="<?php echo $date_to; ?>" id="datepicker1">
                      </div>
                    </td>
                    <td><button type="submit" name="search_btn" value="Search" class="btn btn-block btn-info">Search Order</button></td>
                    <td></td>
                </tr>
              </table>                
            </form>
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title"><?php echo $title; ?></h3>
              <h3 class="box-title pull-right">
                  <a href="<?php echo SITE_LINK.'final_reports/final_report_print?'.$report_print_link; ?>" target="_blank"><i class="print_ic"></i> Print Report</a>
              </h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th style="width: 50px">#</th>
                  <th style="width:200px;">Payment / Receipt Detail</th>
                  <th style="width:200px;">Total Amount</th>
                  <th style="width: 180px" class="text-center">Action</th>
                </tr>
                <tr>
                  <td>1</td>
                  <td>Total Wheat Purchase Price</td>
                  <td><?php echo _nf($purchase_wheat['total_price']); ?></td>
                  <td></td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Rent Expense</td>
                  <td><?php echo _nf($purchase_wheat['rent_expense']); ?></td>
                  <td></td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Kanta Expense</td>
                  <td><?php echo _nf($purchase_wheat['kanta_expense']); ?></td>
                  <td></td>
                </tr>
                <tr>
                  <td>4</td>
                  <td>Total Sales Amount</td>
                  <td><?php echo _nf($sales_product['total_amount']); ?></td>
                  <td></td>
                </tr>
                <tr>
                  <td>5</td>
                  <td>Total Cash Received</td>
                  <td><?php echo _nf($sales_product['received_amount']); ?></td>
                  <td></td>
                </tr>
                <tr>
                  <td>6</td>
                  <td>Total Receivable Remaining</td>
                  <td><?php echo _nf($sales_product['total_amount'] - $sales_product['received_amount']); ?></td>
                  <td></td>
                </tr>
                <tr>
                  <td>7</td>
                  <td>Total Salaries Paid</td>
                  <td><?php echo _nf($paid_salaries); ?></td>
                  <td></td>
                </tr>
                <tr>
                  <td>8</td>
                  <td>Total Expenses Amount</td>
                  <td><?php echo _nf($paid_total_exp); ?></td>
                  <td></td>
                </tr>
                <!-- <tr>
                  <td>9</td>
                  <td>Machinery Purchased Total</td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td>10</td>
                  <td>Total Service Charges Paid</td>
                  <td></td>
                  <td></td>
                </tr> -->
              </table>
            </div>
      </div>
    </div>
        <div class="clear"></div>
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