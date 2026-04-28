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
            $msg_view = '<div class="callout callout-danger set_msg_bg setTop">
                    <p>User Record has deleted Successfully!</p>
                </div><br>';
        } 
        elseif( $message == 'saved' ) 
        {
        $msg_view = '<div class="callout callout-success set_msg_bg setTop">
                        <p>Menu Record has saved successfully!</p>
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
        User Permission Page
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Users Management</a></li>
        <li><a href="#"> User Permissions</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Select User Rights</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>users_mgmt/add_menu_links"><i class="add_plus_ic"></i> Add Menu Links</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
            <div class=""><br>
                <form class="form-horizontal" name="customer-form" method="post" action="">
                <table class="table table-bordered">
                <tr>
                  <th>Select Username <i class="set_req1">*</i></th>
                  <th style="width:100px;"></th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control" onchange="setChangedUserID(this.value)" required="" name="user_id">
                            <option value="">Select User Name</option>
                            <?php echo $user_options; ?>
                        </select>
                    </td>
                  <td>
                      <button type="submit" class="btn btn-block btn-primary" name="submit_btn" value="Submit">Submit</button>
                  </td>
                </tr>
                <tr>
                    <td colspan="2" class="item_rows_block">
                     <h3>Checked Main Left Menu Links</h3>   
                     <ul>
                        <?php echo $menu_links; ?>	            		
                    </ul>
                  </td>
                </tr>
              </table> 
            </form>
            </div>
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