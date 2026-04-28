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
        Production History
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Production Section</a></li>
        <li> Production History</li>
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
                  <th style="width:20%;">Production Time</th>
                  <th style="width:20%;">Production Date</th>
                  <!-- <th style="width:20%;">Purchase To</th> -->
                  <th style="width:40%;"></th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control select2" name="production_time">
                            <?php echo setProductionTimeList($production_time); // production_section_helper; ?>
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
                    <!-- <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" name="date_to" class="form-control pull-right" value="<?php echo $date_to; ?>" id="datepicker1">
                      </div>
                    </td> -->
                    <td>
                        <button type="submit" name="search_btn" value="Search" class="btn btn-success set_btn_width">Submit</button>
                    </td>
                </tr>
              </table>              
            </form>   
      <div class="">
          <!-- <h2 class="set_form_heading">Stock Balance Records Till Today - Date : <?php echo date('Y-m-d'); ?></h2><br> -->
      <div>
        <table class="table table-bordered production_table_detail set_production_detail">
          <tbody>
              <tr>
                <th width="20%">Production Date</th>
                <td width="20%"><?php echo $date_from; ?></td>
                <th width="20%">Production Time</th>
                <td width="40%"><?php echo $production_time; ?></td>
              </tr>
          </tbody>
        </table>
      </div>
      <table class="table table-bordered production_table_detail set_production_detail">
        <tbody>
            <?php
            $prodresults = $this->product_model->category_results();
            $bagresults = $this->product_model->productBags();
            $prod_col_row = setAddStockMainHeader($bagresults); // production_section helper

            if ( !empty($prodresults) ) {
                foreach ($prodresults as $rowprod) {
                  $prod_col_row .= '<tr>';
                  $prod_col_row .= '<td>'.$rowprod['category_name'].'<input type="hidden" value="'.$rowprod['id'].'" name="product_id[]"></td>';
                  foreach ($bagresults as $bagrow) 
                  {
                    $production_qty = $this->prmodel->getProductionQty($production_date, $production_time, $rowprod['id'], $bagrow['id']);
                    if ( $production_qty > 0 ) {
                      $total_bags_weight = $production_qty * $bagrow['bags_weight'];
                      $prod_col_row .= '<td>'.$production_qty.'X'.$bagrow['bags_weight'].'='.$total_bags_weight.'</td>';
                    } else {
                      $prod_col_row .= '<td>'.$production_qty.'</td>';
                    }
                  }
                  $prod_col_row .= '</tr>';
                }
              }
              echo $prod_col_row;

              $total_wheat_consumed = $this->prmodel->getTotalWheatConsumedInProduction($production_date, $production_time);
          ?>
        </tbody>
      </table>
      <div>
        <table class="table table-bordered production_table_detail set_production_detail">
          <tbody>
              <tr>
                <th width="50%">Grand Total</th>
                <th width="50%"><?php echo $total_wheat_consumed; ?></th>
              </tr>
              <tr>
                <th width="50%">Total Wheat Consume in this hour</th>
                <th width="50%">
                  <?php
                    if ( $total_wheat_consumed > 0 ) {
                      $net_wheat_consumed = $total_wheat_consumed.'/100='.($total_wheat_consumed/100);
                    } else {
                      $net_wheat_consumed = 0;
                    }
                    echo $net_wheat_consumed;                    
                  ?>  
                  </th>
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