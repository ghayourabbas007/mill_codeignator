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
                <p>Menu Link has deleted Successfully!</p>
            </div><br>';
    } elseif( $message == 'notdel' ) { 
        $msg_view = '<div class="callout callout-danger set_msg_bg">
                <p>Please first delete its parent records!</p>
            </div><br>';
    }
    elseif( $message == 'edited' || $message == 'added' ) 
    {
    $msg_view = '<div class="callout callout-success set_msg_bg">
                    <p>Menu Link has '.$message.' successfully!</p>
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
        Add Left Menu
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Users Management</a></li>
        <li><a href="#"> Add Left Menu</a></li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Add Left Menu Links</h3>
              <h3 class="box-title pull-right"><a href="<?php echo SITE_LINK; ?>users_mgmt/user_permissions"><i class="add_plus_ic"></i> Add User Permissions</a></h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form class="form-horizontal" name="customer-form" method="post" action="">  
                <table class="table table-bordered">
                <tr>
                  <th>Parnt Menu</th>
                  <th>Child Menu</th>
                  <th>Menu Name <i class="set_req1">*</i></th>
                  <th>Menu Link <i class="set_req1">*</i></th>
<!--                  <th>Show in Left Menu</th>-->
                  <th style="width:100px;"></th>
                </tr>
                <tr>
                    <td>
                    	<select class="form-control" onchange="showChildOptions(this.value)" name="parent_id">
                            <option value="">Select Parent Menu</option>
                            <?php echo $parent_menu; ?>
                    	</select>
                    </td>
                    <td>
                    	<select class="form-control" name="child_id" id="child_id">
                            <?php echo $child_cate_options; ?>
                    	</select>
                    </td>
                    <td><input type="text" required="" class="form-control" value="<?php echo $menu_title; ?>" name="menu_title" placeholder="Menu Name"></td>
                    <td><input type="text" required="" class="form-control" value="<?php echo $menu_link; ?>" name="menu_link" placeholder="Menu Link"></td>
<!--                    <td>
                        <select class="form-control" name="menu_show">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                    	</select>
                    </td>-->
                  <td>
                      <input type="hidden" name="menu_id" value="<?php echo $menu_id; ?>" />
                      <button type="submit" class="btn btn-block btn-primary" name="submit_btn" value="Submit">Submit</button>
                  </td>
                </tr>
              </table>
               </form>
              <table class="table table-bordered">
                <tr>
                  <th style="width: 30px">#</th>
                  <th style="width: 300px;">Parent Menu</th>
                  <th style="width: 300px;">Child Menu</th>
                  <th style="width: 300px;">Menu Name</th>
                  <th style="width: 300px;">Menu Link</th>
                  <th style="width: 100px" class="text-center">Action</th>
                </tr>
                <?php echo $menu_rows; ?>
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