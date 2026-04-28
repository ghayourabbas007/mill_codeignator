  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <style>
      
  </style>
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
            $msg_view = '<div class="callout callout-danger set_msg_bg">
                            <p>Item Stock has deleted Successfully!</p>
                        </div><br>';
        } 
        elseif( $message == 'edited' || $message == 'added' ) 
        {
        $msg_view = '<div class="callout callout-success set_msg_bg">
                        <p>Item Stock has '.$message.' successfully!</p>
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
        Production Monthly Report
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Production Section</a></li>
        <li> Monthly Report</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
      <!-- Default box -->
      <div class="box set_page_box">
          <div id="print_here"></div>
        <div class="box-body production_block">
          <form method="POST" action="" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
                  <th style="width:20%;">Date From</th>
                  <th style="width:20%;">Date To</th>
                  <th style="width:40%;"></th>
                </tr>
                <tr>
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
                    <td>
                        <button type="submit" name="search_btn" value="Search" class="btn btn-success set_btn_width">Submit</button>
                    </td>
                </tr>
              </table>              
            </form>   
      <div class="">
          <h3 class="set_sub_heading">Monthly Report Date From <?php echo set_date_format($date_from) . ' to ' . set_date_format($date_to); ?></h3><br>
      <div>
        <table class="table table-bordered production_table_detail set_production_detail">
          <tbody>
              <tr>
                <th width="33%">Product</th>
                <th width="33%">In KGs</th>
                <th width="33%">In 100 KG Bag</th>
              </tr>
              <tr>
                <td>Purchased</td>
                <td><?php echo $total_purchased_wheat; ?></td>
                <td><?php echo ($total_purchased_wheat/100); ?></td>
              </tr>
              <tr>
                <td>Products</td>
                <td><?php echo $total_production; ?></td>
                <td><?php echo ($total_production/100); ?></td>
              </tr>
              <tr>
                <td>Gain</td>
                <?php if ( $total_gain > 0 ) { ?>
                <td><?php echo $total_gain; ?></td>
                <td><?php echo ($total_gain/100); ?></td>
              <?php } else { ?>
                <td>0</td>
                <td>0</td>
              <?php } ?>
              </tr>
          </tbody>
        </table>
      </div>
  </div>
    <div class="clear"></div>
    <br><br>
    <div class="clear"></div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
      <div class="set_alert_msgbox"><?php echo $msg_view; ?></div>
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