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
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <?php
            if( $message == 'deleted' ) { 
                $msg_view = '<div class="callout callout-danger set_success_msg">
                        <p>Product has deleted Successfully!</p>
                    </div>';
            } 
            elseif( $message == 'edited' || $message == 'added' ) 
            {
            $msg_view = '<div class="callout callout-success set_success_msg">
                            <p>Product has '.$message.' successfully!</p>
                        </div>';
            } else {
                $msg_view = '';
            }
            echo $msg_view;
            ?>
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Manage Products</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form class="form-horizontal" name="customer-form" method="post" action="">  
                <table class="table table-bordered">
                <tr>
                  <th>Category</th>
                  <th>Product Code</th>
                  <th>Product Name</th>
                  <th></th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control" name="category_id" required="">
                            <option value="">Select Category</option>
                            <?php echo $category_options; ?>
                        </select>
                    </td>
                    <td><input type="text" class="form-control" required="" value="<?php echo $prod_code; ?>" name="prod_code" placeholder="Product Code"></td>
                    <td><input type="text" class="form-control" required="" value="<?php echo $prod_name; ?>" name="prod_name" placeholder="Product Name"></td>
                  <td>
                      <input type="hidden" name="product_id" value="<?php echo $product_id; ?>" />
                      <button type="submit" class="btn btn-block btn-primary" name="submit_btn" value="Submit">Submit</button>
                  </td>
                </tr>
              </table>
               </form>
              <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">#</th>
                  <th>Product Name</th>
                  <th>Product Code</th>
                  <th>Category Name</th>
                  <th style="width: 90px" class="text-center">Action</th>
                </tr>
                <?php echo $product_lists; ?>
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