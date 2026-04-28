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
                <p>Product Price has deleted Successfully!</p>
            </div><br>';
    } elseif( $message == 'duplicate' ) { 
        $msg_view = '<div class="callout callout-danger set_msg_bg">
                <p>Product Price has already added</p>
            </div><br>';
    }
    elseif( $message == 'edited' || $message == 'added' ) 
    {
    $msg_view = '<div class="callout callout-success set_msg_bg">
                    <p>Product Price has '.$message.' successfully!</p>
                </div><br>';
    } else {
        $msg_view = '';
    }
?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1><?php echo $title; ?></h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Product Management</a></li>
        <li><a href="#"> <?php echo $title; ?></a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title"><?php echo $title; ?></h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>product_mgmt/product_category"><i class="add_plus_ic"></i> Add Product Item</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form class="form-horizontal" name="customer-form" method="post" action="">  
                <table class="table table-bordered">
                <tr>
                  <th style="width:150px;">Product Item <span class="set_req1">*</span></th>
                  <th style="width:150px;">Bags Weight <span class="set_req1">*</span></th>
                  <th style="width:150px;">Product Price <span class="set_req1">*</span></th>
                  <th style="width:150px;"></th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control" name="product_id" required="">
                            <option value="">Select Product Item</option>
                            <?php
                              $product_item = '';
                              if ( count($product_results) > 0 ) {
                                foreach ($product_results as $rowproduct) {
                                  $selected_id = isSelected($rowproduct['id'], $product_id);
                                  $product_item .= '<option value="'.$rowproduct['id'].'" '.$selected_id.'>'.$rowproduct['category_name'].'</option>';
                                }
                              }
                              echo $product_item;
                            ?>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="bags_id" required="">
                            <option value="">Select Bags Weight</option>
                            <?php
                              $bags_weight = '';
                              if ( count($bags_results) > 0 ) {
                                foreach ($bags_results as $bagrow) {
                                  $bags_selected_id = isSelected($bagrow['id'], $bags_id);
                                  $bags_weight .= '<option value="'.$bagrow['id'].'" '.$bags_selected_id.'>'.$bagrow['bags_weight'].'</option>';
                                }
                              }
                              echo $bags_weight;
                            ?>
                        </select>
                    </td>
                    <td>
                      <input type="number" required="" class="form-control" value="<?php echo $product_price; ?>" name="product_price" placeholder="Enter Product Price">
                    </td>
                  <td class="set_center_btn">
                      <input type="hidden" name="price_id" value="<?php echo $price_id; ?>" />
                      <button type="submit" class="btn btn-block btn-primary set_btn_width" name="submit_btn" value="Submit">Submit</button>
                  </td>
                </tr>
              </table>
               </form>
              <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">#</th>
                  <th style="width: 200px;">Product Name</th>
                  <th style="width: 150px;">Bags Weight</th>
                  <th style="width: 150px;">Product Price (Rs.)</th>
                  <th style="width: 50px" class="text-center">Action</th>
                </tr>
                <?php
                  $prices_row = '';
                  $i = 1;

                  if ( count($prices_result) ) {
                    foreach ($prices_result as $row) 
                    {
                      $edit_link   = SITE_LINK . 'product_mgmt/set_product_price/' . $row['id'] . '/' . 'edit';
                      $delete_link = SITE_LINK . 'product_mgmt/set_product_price/' . $row['id'] . '/' . 'delete';
                      $prices_row .= '<tr>
                                        <td>'.$i.'</td>
                                        <td>'.$row['category_name'].'</td>
                                        <td>'.$row['bags_weight'].' kg</td>
                                        <td>'.$row['price'].'</td>
                                        <td class="action_icons"><a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="del_icon_img" /></a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a></td>
                                      </tr>';
                    }
                  } else {
                    $prices_row .= '<tr><td colspan="5"><div class="set_no_record">No Prices added Yet</div></td></tr>';
                  }
                  echo $prices_row;
                ?>
              </table>
            </div>
            <!-- /.box-body -->
<!--            <div class="box-footer clearfix">
              <ul class="pagination pagination-sm no-margin pull-right">
                <li><a href="#">&laquo;</a></li>
                <li><a href="#">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">&raquo;</a></li>
              </ul>
            </div>-->
          </div>
            <?php echo $msg_view; ?>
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