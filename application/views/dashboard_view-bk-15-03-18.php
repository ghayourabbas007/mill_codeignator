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
              <h3>150</h3>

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
              <h3>53<sup style="font-size: 20px">%</sup></h3>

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
              <h3>44</h3>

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
      </div>
<!--        <div class="set_small_boxes">
            <ul class="small_box_list">
                <li>
                    <div>Rs. 1232</div>
                    <div>Issue Cheques</div>
                </li>                
                <li>
                    <div>Rs. 1234</div>
                    <div>Received Cheques</div>
                </li>                
                <li>
                    <div>Rs. 32432</div>
                    <div>Cash in Hand</div>
                </li>                
                <li>
                    <div>Rs. 23432</div>
                    <div>Net Sales</div>
                </li>                
                <li class="net_purchase_bg">
                    <div>Rs. 3232434</div>
                    <div>Net Purchases</div>
                </li>                
                <li>
                    <div>Rs. 324334</div>
                    <div>Net Purchase Return</div>
                </li>                
                <li>
                    <div>Rs. 3432</div>
                    <div>Net Sale Return</div>
                </li>              
            </ul>
        </div>-->
      <!-- Small boxes (Stat box) -->
      <!-- /.row -->
      <!-- Main row -->
      <!-- /.row (main row) --><br>
        <div class="row">
        <div class="col-md-6">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Sales</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div>
                    <div class="col-md-6">
                    <select class="form-control select2" style="width: 100%;">
                        <option selected="selected" value="">Select Option</option>
                        </select>
                    </div>
                  <div class="col-md-6">
                      <select class="form-control select2" style="width: 100%;">
                          <option selected="selected">Select Date Range</option>
                          <option>Weekly</option>
                        </select>
                </div>
                <div class="clear"></div><br>
                </div>                
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>Sales Amount</th>
                  <th>Sales Date</th>
                  <th style="width: 40px">Status</th>
                </tr>
                <tr>
                    <td colspan="4"><b>No Record Found</b></td>
                </tr>
              </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
            <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Receipts</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div>
                    <div class="col-md-6">
                    <select class="form-control select2" style="width: 100%;">
                        <option selected="selected" value="">Select Option</option>
                        </select>
                    </div>
                  <div class="col-md-6">
                      <select class="form-control select2" style="width: 100%;">
                          <option selected="selected">Select Date Range</option>
                          <option>Weekly</option>
                        </select>
                </div>
                <div class="clear"></div><br>
                </div>
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>Receipt Amount</th>
                  <th>Receipt Date</th>
                  <th style="width: 40px">Status</th>
                </tr>
                <tr>
                    <td colspan="4"><b>No Record Found</b></td>
                </tr>
              </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Cheque Issue</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th>Date</th>
                  <th>Mature Date</th>
                  <th>Vr#</th>
                  <th>Cheque#</th>
                  <th>Party</th>
                  <th>Bank</th>
                  <th>Amount</th>
                </tr>
                <tr>
                    <td>2017-12-10</td>
                    <td>2017-12-10</td>
                    <td>3</td>
                    <td>123</td>
                    <td>Muhammad Iqbal</td>
                    <td>HBL</td>
                    <td>1234567</td>
                </tr>
              </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
        </div>
        <!-- /.col -->
        <div class="col-md-6">
            <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Purchases</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div>
                    <div class="col-md-6">
                    <select class="form-control select2" style="width: 100%;">
                        <option selected="selected" value="">Select Option</option>
                        </select>
                    </div>
                  <div class="col-md-6">
                      <select class="form-control select2" style="width: 100%;">
                          <option selected="selected">Select Date Range</option>
                          <option>Weekly</option>
                        </select>
                </div>
                <div class="clear"></div><br>
                </div>
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>Purchase Amount</th>
                  <th>Purchase Date</th>
                  <th style="width: 40px">Status</th>
                </tr>
                <tr>
                    <td colspan="4"><b>No Record Found</b></td>
                </tr>
              </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Payments</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div>
                    <div class="col-md-6">
                    <select class="form-control select2" style="width: 100%;">
                        <option selected="selected" value="">Select Option</option>
                        </select>
                    </div>
                  <div class="col-md-6">
                      <select class="form-control select2" style="width: 100%;">
                          <option selected="selected">Select Date Range</option>
                          <option>Weekly</option>
                        </select>
                </div>
                <div class="clear"></div><br>
                </div>
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>Payment Amount</th>
                  <th>Payment Date</th>
                  <th style="width: 40px">Status</th>
                </tr>
                <tr>
                    <td colspan="4"><b>No Record Found</b></td>
                </tr>
              </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Cheque Receive</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th>Date</th>
                  <th>Mature Date</th>
                  <th>Vr#</th>
                  <th>Cheque#</th>
                  <th>Party</th>
                  <th>Bank</th>
                  <th>Amount</th>
                </tr>
                <tr>
                    <td>2017-12-10</td>
                    <td>2017-12-10</td>
                    <td>3</td>
                    <td>123</td>
                    <td>Muhammad Iqbal</td>
                    <td>HBL</td>
                    <td>1234567</td>
                </tr>
              </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
        </div>
        <!-- /.col -->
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