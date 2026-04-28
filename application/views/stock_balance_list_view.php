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
                            <p>Item has deleted successfully!</p>
                        </div><br>';
        } 
        elseif( $message == 'edited' || $message == 'added' ) 
        {
        $msg_view = '<div class="callout callout-success set_msg_bg">
                        <p>Item has '.$message.' successfully!</p>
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
        Production Stock List
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Production Section</a></li>
        <li> Production Stock List</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Add Processed Wheat</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form class="form-horizontal" name="wheat_form" method="post" action="">  
                <table class="table table-bordered">
                <tr>
                  <th>Available Wheat (KG)</th>
                  <th>Wheat Processing (KG)</th>
                  <th>Remaining Wheat (KG)</th>
                  <th>Processing Date</th>
                  <th></th>
                </tr>
                <tr>
                    <td>
                        <input type="number" readonly="" class="form-control" value="<?php echo $available_wheat; ?>" name="available_wheat" id="available_wheat" placeholder="Available Wheat">
                    </td>
                    <td>
                        <input type="number" required="" tabindex="0" onkeyup="set_remaining_wheat()" class="form-control" value="<?php echo $processed_wheat; ?>" id="wheat_process" name="wheat_process" placeholder="Wheat Processing">
                    </td>
                    <td>
                        <input type="number" readonly="" class="form-control" value="<?php echo $remaining_wheat; ?>" id="remain_wheat" name="remaining_wheat" placeholder="Remaining Wheat">
                    </td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" tabindex="2" name="process_date" tabindex="1" class="form-control pull-right" value="<?php echo $processing_date; ?>" id="datepicker">
                      </div>
                    </td>
                  <td>
                      <input type="hidden" name="process_id" value="<?php echo $process_id; ?>" />
                      <button type="submit" class="btn btn-block btn-primary" tabindex="2" name="submit_btn" value="Submit">Submit</button>
                  </td>
                </tr>
              </table>
               </form>
              <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">#</th>
                  <th>Available Wheat (KG)</th>
                  <th>Wheat Processing (KG)</th>
                  <th>Remaining Wheat (KG)</th>
                  <th>Processing Date</th>
                  <th>Add Date</th>
<!--                  <th style="width: 90px" class="text-center">Action</th>-->
                </tr>
                <?php echo $process_wheat_list; ?>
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