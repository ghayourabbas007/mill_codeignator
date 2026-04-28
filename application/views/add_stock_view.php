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
                    <h2 class="set_form_heading">Today Production Records - Date : <?php echo date('d/m/Y'); ?></h2><br>
                    <table class="table table-bordered new_production_table">
                      <tbody>
                        <tr>
                          <th width="40%">Production Time</th>
                          <th colspan="2">Production Date</th>
                        </tr>
                        <tr>
                          <th width="40%">
                            <!-- <input type="text" name="production_time" value="<?php echo $production_time; ?>" data-inputmask='"mask": "99 - 99"' data-mask> -->
                            <select name="production_time" class="form-control" required="">
                              <?php
                                echo setProductionTimeList($production_time); // production_section_helper
                              ?>
                            </select>
                          </th>
                          <td colspan="2">
                            <div class="input-group date">
                              <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                              </div>
                                <input type="text" name="production_date" required="" accesskey="t" value="<?php echo $production_date; ?>" class="form-control pull-right" id="datepicker">
                              </div>
                          </td>
                        </tr>
                        <!-- <tr>
                          <th width="40%">Wheat Consum</th>
                          <td colspan="2">
                            <input type="number" class="form-control" required="" tabindex="" value="<?php echo $wheat_consum; ?>" name="wheat_consume">
                            <input type="hidden" value="<?php echo $stock_id; ?>" name="stock_id">
                          </td>
                        </tr> -->
        </tbody>
      </table>
      <br>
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
                    $prod_col_row .= '<td><input type="tel" class="form-control" tabindex="" maxlength="4" value="'.$production_qty.'" name="production_qty'.$field_id.'">';
                    $prod_col_row .= '<input type="hidden" value="'.$bagrow['id'].'" name="bags_id['.$rowprod['id'].'][]"></td>';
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
  <div>
    <input type="hidden" value="<?php //echo $wheat_consum; ?>1" name="wheat_consume">
    <button type="button" accesskey="s" name="submit_btn" onclick="submitForm('production_form')" class="btn btn-success set_submit_btn">
      <?php echo $btn_label; ?> Production
    </button>
  </div>
  </form>
            <div class="clear"></div>
            <br>
    <div class="set_sub_heading">Today Productions List <?php echo date('d/m/Y'); ?> :</div>
    <table id="example1" class="table table-bordered table-striped">
        <thead>
        <tr>
          <th style="width: 30px">Sr#</th>
          <th style="width:120px;">Production Date</th>
          <th style="width:140px;">Production Time</th>
          <th style="width:100px;">Wheat Consumed</th>
          <th style="width:100px;" class="text-center">Entery Date</th>
          <th class="text-center" style="width:120px;">Action</th>
        </tr>
        </thead>
        <tbody>
            <?php
              $productions = $this->prmodel->getProductionStockResults('todate');
              $table_rows = '';
              $i = 1;
              if ( !empty($productions) ) {
                foreach ($productions as $row) {
                  $edit_link   = SITE_LINK.'production_section/add_stock/'.$row['id'].'/edit';
                  $delete_link = SITE_LINK.'production_section/add_stock/'.$row['id'].'/delete';
                  $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.set_date($row['production_date']).'</td>
                                    <td>'.$row['production_time'].'</td>
                                    <td>'.$row['wheat_consum'].'</td>
                                    <td class="text-center">'.set_date($row['created_date']).'</td>
                                    <td class="action_icons">
                                      <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="del_icon_img" /></a> <span class="set_line">|</span> 
                                      <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                    $i++;
                }
              }
              echo $table_rows;
            ?>
        </tbody>
      </table>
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