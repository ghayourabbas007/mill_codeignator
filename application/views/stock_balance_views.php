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
        <div class="box-body production_block">
            <form class="form-horizontal" name="new_order_form" id="production_form" method="post" action="">
                <div class="">
                    <h2 class="set_form_heading">Stock Balance Records Till Today - Date : <?php echo date('Y-m-d'); ?></h2><br>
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
                  foreach ($bagresults as $bagrow) {
                    $rowedit = $this->prmodel->getProductionEditRow($stock_id, $rowprod['id'], $bagrow['id']);
                    $production_qty = ( !empty($rowedit['production_qty']) ? $rowedit['production_qty'] : '' );
                    $field_id = $rowprod['id'].'_'.$bagrow['id'];
                    $stock_available = $this->common_model->getSingleProdcutFinalStock($rowprod['id'], $bagrow['id']);
                    $prod_col_row .= '<td>'.$stock_available.'</td>';
                  }
                  $prod_col_row .= '</tr>';
                }
              }
              $prod_col_row .= setAddStockMainHeader($bagresults); // production_section helper
              echo $prod_col_row;
          ?>
        </tbody>
      </table>
  </div>
  </form>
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