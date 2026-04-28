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
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Add Stock</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form class="form-horizontal" name="customer-form" method="post" action="">  
                <table class="table table-bordered">
                <tr>
                  <th>Item Type</th>
                  <th>Total Weight (KG)</th>
                  <th>Manufacturing Date</th>
                  <th></th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control" tabindex="0" name="cate_id" required="">
                            <option value="">Select Item Type</option>
                            <?php echo $category_options; ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" required="" tabindex="1" class="form-control" value="<?php echo $total_weight; ?>" name="total_weight" placeholder="Total Weight">
                    </td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" tabindex="2" name="prod_date" class="form-control pull-right" value="<?php echo $production_date; ?>" id="datepicker">
                      </div>
                    </td>
                  <td>
                      <input type="hidden" name="stock_id" value="<?php echo $stock_id; ?>" />
                      <button type="submit" class="btn btn-block btn-primary" name="submit_btn" value="Submit">Submit</button>
                  </td>
                </tr>
              </table>
               </form>
              <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">#</th>
                  <th>Item Type</th>
                  <th>Production Weight (KG)</th>
                  <th>Production Date</th>
                  <th style="width: 90px" class="text-center">Action</th>
                </tr>
                <?php echo $stock_lists; ?>
              </table>
            </div>
            <?php echo $msg_view; ?>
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