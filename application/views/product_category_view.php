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
                <p>Product Item has deleted Successfully!</p>
            </div><br>';
    } elseif( $message == 'notdel' ) { 
        $msg_view = '<div class="callout callout-danger set_msg_bg">
                <p>Please first delete its parent records!</p>
            </div><br>';
    }
    elseif( $message == 'edited' || $message == 'added' ) 
    {
    $msg_view = '<div class="callout callout-success set_msg_bg">
                    <p>Product Item has '.$message.' successfully!</p>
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
        Product Management
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Product Management</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Product Items</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>product_mgmt/product_bags"><i class="add_plus_ic"></i> Add Item Bags</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form class="form-horizontal" name="customer-form" method="post" action="">  
                <table class="table table-bordered">
                <tr>
                  <th>Item Name</th>
<!--                  <th>Sale Price / kg</th>-->
                  <th>Item Code</th>
                  <th style="width:100px;"></th>
                </tr>
                <tr>
                    <td><input type="text" class="form-control" required="" value="<?php echo $cate_name; ?>" name="cate_name" placeholder="Item Name"></td>
                    <td><input type="text" class="form-control" value="<?php echo $cate_code; ?>" name="cate_code" placeholder="Category Code"></td>
                  <td>
                      <input type="hidden" name="category_id" value="<?php echo $category_id; ?>" />
                      <button type="submit" class="btn btn-block btn-primary" name="submit_btn" value="Submit">Submit</button>
                  </td>
                </tr>
              </table>
               </form>
              <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">#</th>
                  <th style="width: 300px;">Item Name</th>
<!--                  <th style="width: 300px;">Sale Price Per KG</th>-->
                  <th style="width: 300px;">Item Code</th>
                  <th style="width: 50px" class="text-center">Action</th>
                </tr>
                <?php echo $cate_lists; ?>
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