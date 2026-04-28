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
        Stock Balance
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Production Section</a></li>
        <li> Stock Balance</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
      <!-- Default box -->
      <div class="box set_page_box">
        <div class="box-body">
            <form class="form-horizontal" name="new_order_form" id="new_order_form" method="post" action="">
                <div class="set_table_align setBkWidth">
                    <h2 class="set_form_heading">Stock Balance Records Till Today - Date : <?php echo date('Y-m-d'); ?></h2><br>
                    <table class="table table-bordered production_table">
                      <tbody>
                        <tr>
                          <th class="left_text" style="width:130px;">Section</th>
                          <th>Flour (Kg)</th>
                          <th>Super (Kg)</th>
                          <th>Fine (Kg)</th>
                          <th>Suji (Kg)</th>
                          <th>Meda (Kg)</th>
                        </tr>
                        <tr>
                          <th class="left_text">Previous</th>
                          <th><div id=""><?php echo $prv_row['flour_item']; ?></div></th>
                          <th><div id=""><?php echo $prv_row['super_item']; ?></div></th>
                          <th><div id=""><?php echo $prv_row['fine_item']; ?></div></th>
                          <th><div id=""><?php echo $prv_row['suji_item']; ?></div></th>
                          <th><div id=""><?php echo $prv_row['meda_item']; ?></div></th>
                        </tr>
                        <tr>
                          <th class="left_text">Production</th>
                          <th><div id=""><?php echo $prod_row['flour_item']; ?></div></th>
                          <th><div id=""><?php echo $prod_row['super_item']; ?></div></th>
                          <th><div id=""><?php echo $prod_row['fine_item']; ?></div></th>
                          <th><div id=""><?php echo $prod_row['suji_item']; ?></div></th>
                          <th><div id=""><?php echo $prod_row['meda_item']; ?></div></th>
                        </tr>
                        <tr>
                          <th class="left_text">Total :</th>
                          <th><div id=""><?php echo $tt_row['flour_item']; ?></div></th>
                          <th><div id=""><?php echo $tt_row['super_item']; ?></div></th>
                          <th><div id=""><?php echo $tt_row['fine_item']; ?></div></th>
                          <th><div id=""><?php echo $tt_row['suji_item']; ?></div></th>
                          <th><div id=""><?php echo $tt_row['meda_item']; ?></div></th>
                        </tr>
                        <tr>
                          <th class="left_text">Issue</th>
                          <th><div id=""><?php echo $is_flour_20; ?></div></th>
                          <th><div id=""><?php echo $is_flour_40; ?></div></th>
                          <th><div id="">0</div></th>
                          <th><div id="">0</div></th>
                          <th><div id="">0</div></th>
                        </tr>
                        <tr>
                          <th class="left_text">Remaining</th>
                          <th><div id=""><?php echo ( $tt_row['flour_20'] - $is_flour_20 ); ?></div></th>
                          <th><div id=""><?php echo ( $tt_row['flour_40'] - $is_flour_40 ); ?></div></th>
                          <th><div id="">0</div></th>
                          <th><div id="">0</div></th>
                          <th><div id="">0</div></th>
                        </tr>
                      </tbody>
                    </table>
                </div>
                </form>
            <br><br>
            <div class="clear"></div>
            <br>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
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