<div class="wrapper">
  <?php require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3><?php echo $total_orders; ?></h3>

              <p>New Orders</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo SITE_LINK; ?>sales_mgmt/sales_voucher" class="small-box-footer">Add New <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>Stock<sup style="font-size: 20px">&nbsp;</sup></h3>

              <p>Stock Balance</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo SITE_LINK; ?>production_section/stock_balance" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><?php echo $total_customers; ?></h3>

              <p>Total Customers</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="<?php echo SITE_LINK; ?>customer_mgmt/lists" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>Kg</h3>

              <p>Purchase Wheat</p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <a href="<?php echo SITE_LINK; ?>purchase_wheat/add" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div><br>
        <!-- <h1 class="set_dashboard_heading">Welcome to Flour Mills Management System</h1> -->
        <div class="dashboard_summary">
          <div class="dashboard_sub_heading">Sales Summary</div>
          <table class="dashboard_summary_table">
            <tbody>
              <tr>
                <th width="150">Today Sales Total (Rs.)</th>
                <!-- <th width="150">Current Week Total (Rs.)</th> -->
                <th width="150">Current Month Total (Rs.)</th>
                <th width="150">Current Month Expenses</th>
                <th width="150">Wheat Stock Available</th>
              </tr>
              <tr>
                <td><a href="<?php echo SITE_LINK; ?>sales_reports/daily_report"><?php echo _nf($today_total_sales); ?></a></td>
                <!-- <td><?php echo _nf($sales_product['total_amount']); ?></td> -->
                <td><a href="<?php echo SITE_LINK; ?>sales_reports/monthly_report"><?php echo _nf($monthly_total_sales); ?></a></td>
                <td><a href="<?php echo SITE_LINK; ?>expense_sections/expense_lists"><?php echo _nf($monthly_total_expense); ?></a></td>
                <td><?php echo ($wheat_stock_available > 0 ? $wheat_stock_available : 0); ?> KG</td>
              </tr>
            </tbody>
          </table><br>
          <table class="dashboard_summary_table">
            <tbody>
              <tr>
                <th width="150">Total Receivable</th>
                <th width="150">Cash Received</th>
                <th width="150">Remaing Cash Receivable (Rs.)</th>
                <th width="150">Wheat Purchased in <?php echo date('F'); ?></th>
              </tr>
              <tr>
                <td><?php echo _nf($balance['total_cash_receivable']); ?></td>
                <td><?php echo _nf($balance['total_cash_received']); ?></td>
                <td><?php echo _nf($balance['total_receivable_remaining']); ?></td>                
                <td><a href="<?php echo SITE_LINK; ?>purchase_wheat/lists?date_from=<?php echo date('Y-m'); ?>-01&date_to=<?php echo date('Y-m'); ?>-31">
                  <?php echo ($total_wheat_purchased > 0 ? $total_wheat_purchased : 0); ?> KG</a></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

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