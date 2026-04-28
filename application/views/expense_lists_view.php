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
  <?php 
        if( $message == 'deleted' ) { 
            $msg_view = '<div class="callout callout-danger set_msg_bg setTop">
                    <p>Expense Record has deleted Successfully!</p>
                </div><br>';
        } 
        elseif( $message == 'edited' ) 
        {
        $msg_view = '<div class="callout callout-success set_msg_bg setTop">
                        <p>Expense Record has edited successfully!</p>
                    </div><br>';
        } else {
            $msg_view = '';
        }
    ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Expense List
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Expense Sections</a></li>
        <li><a href="#"> Expense List</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
            <form method="post" action="<?php echo $page_link; ?>" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
                  <th style="width:200px;">Expense Month</th>
                  <th style="width:140px;">Date From</th>
                  <th style="width:120px;">Date To</th>
                  <th style="width:130px;"></th>
                  <th style="width:130px;"></th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control" name="expnese_month" id="salary_month" required="">
                            <option value="">Select Expense Month</option>
                            <?php echo $month_options; ?>
                        </select>
                    </td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" name="date_from" class="form-control pull-right" value="<?php echo $date_from; ?>" id="datepicker">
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
                    <td><button type="submit" name="search_btn" value="Search" class="btn btn-block btn-info">Search Record</button></td>
                    <td></td>
                </tr>
              </table>                
            </form>
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Expense List</h3>
              <h3 class="box-title pull-right">
                  <a href="<?php echo SITE_LINK; ?>expense_sections/add_expenses/0/add"><i class="add_plus_ic"></i> Add Daily Expense</a>
              </h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                  <thead>
                <tr>
                  <th style="width: 30px">#</th>
                  <th style="width:150px;">Expense Month</th>
                  <th style="width:100px;">Add Date</th>
                  <th style="width:120px;">Total Expense (Rs.)</th>
                  <th style="width: 80px" class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                   <?php echo $expense['table_rows']; ?>
                </tbody>
              </table>
            </div>
          </div>
      </div>
    </div>
        <div class="clear"></div>
        <?php echo $msg_view; ?>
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