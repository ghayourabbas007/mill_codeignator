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
        Production Section
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Production Section</a></li>
        <li> Add Stock</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
      <!-- Default box -->
      <div class="box set_page_box">
          <div id="print_here"></div>
        <div class="box-body">
            <form class="form-horizontal" name="new_order_form" id="new_order_form" method="post" action="">
                <div class="set_table_align setBkWidth">
                    <h2 class="set_form_heading">Today Production Records - Date : <?php echo date('Y-m-d'); ?></h2><br>
                    <table class="table table-bordered production_table">
                      <tbody>
                        <tr>
                          <th class="left_text">Time</th>
                          <th>Wheat</th>
                          <th>Flour (Kg)</th>
                          <th>Super (Kg)</th>
                          <th>Fine (Kg)</th>
                          <th>Suji (Kg)</th>
                          <th>Meda (Kg)</th>
                        </tr>
    <?php 
        $j = 0;
        $k = 0;
        $l = 0;
        $fields_rows = '';
        $current_hour = date('H');
        
        for($i=1; $i <= 17; $i++) { 
            $start_time = 7 + $j;
            $end_time = 7 + $i;
            $startTime = ( $start_time > 12 ? 1 + $k++ : $start_time );
            $endTime = ( $end_time > 12 ? 1 + $l++ : $end_time );
            $prod_time = $startTime . ' - ' . $endTime;
            $time_status = ( $end_time > 12 ? 'PM' : 'AM' );
            $onKeyUpFunc = 'calc_production_qty(\''.$i.'\')';
            $sr = $this->production_lib->add_stock_rows_values( $i );
            $active_hour = ( $current_hour == $start_time ? 'active_row' : '' );
            
        $fields_rows .= '<tr class="'.$active_hour.'">
                <td>
                    <input type="hidden" value="'.$i.'" name="rowID[]" />
                    <input type="hidden" value="'.$time_status.'" id="process_status'.$i.'" />
                    <input type="text" class="form-control" disabled value="'.$prod_time.'" id="prod_time'.$i.'" name="price_pbag[]" onkeyup="calc_item_price()" />
                </td>
                <td>
                    <input type="text" class="form-control" tabindex="" value="'.$sr['wheat_weight'].'" id="wheat_qty'.$i.'" name="wheat_qty[]" onkeyup="'.$onKeyUpFunc.'" />
                </td>
                <td>
                    <input type="text" class="form-control" tabindex="" value="'.$sr['flour_item'].'" name="flour_item[]" id="flour_item'.$i.'" onkeyup="'.$onKeyUpFunc.'" />
                </td>
                <td>
                    <input type="text" class="form-control" tabindex="" value="'.$sr['super_item'].'" name="super_item[]" id="super_item'.$i.'" onkeyup="'.$onKeyUpFunc.'" />
                </td>
                <td>
                    <input type="text" class="form-control" tabindex="" value="'.$sr['fine_item'].'" name="fine_item[]" id="fine_item'.$i.'" onkeyup="'.$onKeyUpFunc.'" />
                </td>
                <td>
                    <input type="text" class="form-control" tabindex="" value="'.$sr['suji_item'].'" name="suji_item[]" id="suji_item'.$i.'" onkeyup="'.$onKeyUpFunc.'" />
                </td>
                <td>
                    <input type="text" class="form-control" tabindex="" value="'.$sr['meda_item'].'" name="meda_item[]" id="meda_item'.$i.'" onkeyup="'.$onKeyUpFunc.'" />
                </td>
            </tr>';
        
            if( $start_time > 14 && $start_time <= 15 ) {
                $fields_rows .= '<tr>
                                    <th colspan="10" class="left_text">Evening Shift</th>
                                  </tr>';
                $fields_rows .= '<tr>
                          <th class="left_text">Time</th>
                          <th>Wheat</th>
                          <th>Flour</th>
                          <th>Super</th>
                          <th>Fine</th>
                          <th>Suji</th>
                          <th>Meda</th>
                        </tr>';
            }        
            $j++;
        }
        $fields_rows .= '<tr>
                            <th>Total :</th>
                            <th><div id="total_wheat">'.$stock_total['wheat_weight'].'</div></th>
                            <th><div id="tt_flour_item">'.$stock_total['flour_item'].'</div></th>
                            <th><div id="tt_super_item">'.$stock_total['super_item'].'</div></th>
                            <th><div id="tt_fine_item">'.$stock_total['fine_item'].'</div></th>
                            <th><div id="tt_suji_item">'.$stock_total['suji_item'].'</div></th>
                            <th><div id="tt_meda_item">'.$stock_total['meda_item'].'</div></th>
                          </tr>';
        
        echo $fields_rows;
    ?>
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