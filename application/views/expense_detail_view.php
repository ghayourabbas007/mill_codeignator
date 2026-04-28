  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
  <?php
    $message_view = '';
    $messageOpt = array('saved', 'added', 'edited');
    if( in_array($message, $messageOpt) ) {
        $message_view = '<div class="callout callout-success set_msg_bg">
                            <p>Purchase Wheat has '.$message.' successfully!</p>
                        </div>';
    }
    if( $message == 'deleted' ) {
        $message_view = '<div class="callout callout-danger set_msg_bg">
                            <p>Purchase voucher has deleted successfully!</p>
                        </div>';
    }
 ?>
<div class="wrapper">
  <?php require_once 'application/views/main_templates/main_top_header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php require_once 'application/views/main_templates/main_left_sidebar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Expense Detail
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Expense Sections</a></li>
        <li><a href="#"> Expense Detail</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content set_content_bk">
        <div class="row">
        <div class="col-md-12">
            
            <form method="post" action="" name="search_form" autocomplete="off">
            <table class="table table-bordered set_table_bg">
                <tr>
                  <th style="width:20%;">Expense Month</th>
                  <th style="width:20%;">Add Date</th>
                  <th style="width:40%;"></th>
                </tr>
                <tr>
                    <td>
                        Feburary 2017
                    </td>
                    <td>
                       20-02-2018
                    </td>
                    <td></td>
                </tr>
              </table>                
            </form>
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Expense Detail</h3>
              <h3 class="box-title pull-right">
                  <a href="<?php echo SITE_LINK; ?>expense_sections/expense_lists"><i class="add_plus_ic"></i> Expense List</a>
              </h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th style="width:160px;">Expense Detail</th>
                  <th style="width:160px;">Total Amount</th>
                  <th style="width:130px;">Paid Date</th>
                  <th style="width:190px;">Comments</th>
                </tr>
                <?php
                    for($i=1; $i <=10; $i++) {
                ?>
                <tr>
                  <td>Purchase an Item</td>
                  <td>32,450</td>
                  <td>19-02-2018</td>
                  <td>Purchase the stationaries</td>
                </tr>
                <?php } ?>
              </table>                    
            </div>
            <?php echo $message_view; ?>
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