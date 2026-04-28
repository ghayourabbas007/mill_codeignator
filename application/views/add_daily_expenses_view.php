  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo SITE_LINK; ?>plugins/iCheck/all.css">
  <script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
  <script type="text/javascript">
        
        function addExpenseRow() {
            //$('.add').live('click',function(){
                        //$(this).val('Delete');
                        //$(this).attr('class','del');
                        var appendTxt;
                        appendTxt = "<tr>";
                        appendTxt += '<td><input type="text" class="form-control" placeholder="Expense Detail" tabindex="" value="" name="exp_detail[]"></td>';
                        appendTxt += '<td><input type="number" class="form-control" tabindex="" placeholder="Expense Amount" name="exp_amount[]"></td>';
                        appendTxt += '<td><input type="text" class="form-control" tabindex="" placeholder="Paid Daid" value="<?php echo date('Y-m-d'); ?>" name="paid_date[]"></td>';
                        appendTxt += '<td><input type="text" class="form-control" tabindex="" placeholder="Expense Comments" name="exp_comments[]"></td>';
                        appendTxt += '<td><a href="#javascript" class="addExpRow setBgRed">x</a></td>';
                        appendTxt += "</tr>";
                        $(".expense_table tbody tr:last").after(appendTxt);			
                //});
        }
    </script>
    
  <?php
    $message_view = '';
    $messageOpt = array('saved', 'added', 'edited');
    if( in_array($message, $messageOpt) ) {
        $message_view = '<div class="callout callout-success set_msg_bg setTop1">
                            <p>Expense Detail has '.$message.' successfully!</p>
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
        Add Daily Expenses
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#"> Expense Sections</a></li>
        <li><a href="#"> Add Daily Expenses</a></li>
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
                        <select class="form-control" name="expense_month" required="">
                            <option value="">Select Expense Month</option>
                            <?php echo $month_options; ?>
                        </select>
                    </td>
                    <td>
                        <div class="input-group date">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                          <input type="text" name="expense_date" class="form-control pull-right" value="<?php echo $add_date; ?>" id="datepicker">
                      </div>
                    </td>
                    <td>
                        <button type="submit" name="search_btn" value="Search" class="btn btn-block btn-info set_btn_width">Submit</button>
                    </td>
                </tr>
              </table>                
            </form>
          <div class="box">
            <div class="box-header with-border set_link_color">
              <h3 class="box-title">Manage Daily Expenses</h3>
              <h3 class="box-title pull-right">
                  <a href="<?php echo SITE_LINK; ?>expense_sections/expense_lists"><i class="add_plus_ic"></i> Expense List</a>
              </h3>
              <div class="clear"></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form name="expense_form" method="post" action="">  
              <table class="table table-bordered expense_table" id="expense_table">
                <tr>
                  <th style="width:160px;">Expense Detail</th>
                  <th style="width:160px;">Total Amount</th>
                  <th style="width:130px;">Paid Date</th>
                  <th style="width:190px;">Comments</th>
                  <th style="width:20px;">
                      <a href="#javascript" onclick="addExpenseRow()" class="addExpRow">+</a>
                  </th>
                </tr>
                <tbody>
                    <?php echo $expense['table_rows']; ?>
                    <tr>
                      <td><input type="text" class="form-control" placeholder="Expense Detail" tabindex="" name="exp_detail[]"></td>
                      <td><input type="number" class="form-control" tabindex="" placeholder="Expense Amount" name="exp_amount[]" onkeyup=""></td>
                      <td><input type="text" class="form-control" tabindex="" placeholder="Paid Daid" value="<?php echo date('Y-m-d'); ?>" name="paid_date[]"></td>
                      <td><input type="text" class="form-control" tabindex="" placeholder="Expense Comments" value="" name="exp_comments[]"></td>
                      <td><a href="#javascript" class="addExpRow setBgRed">x</a></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">
                            <div class="pull-right">
                                <input type="hidden" name="exp_month" value="<?php echo $salary_month; ?>" />
                                <input type="hidden" name="add_date" value="<?php echo $add_date; ?>" />
                                <input type="hidden" name="expense_id" value="<?php echo $expense['expense_id']; ?>" />
                                <input type="hidden" name="page_action" value="<?php echo $message; ?>" />
                                <button type="submit" name="submit_btn" value="Save" class="btn btn-block btn-success set_btn_width">Save Expenses</button>
                            </div>
                            <div class="clear"></div>
                        </td>
                    </tr>
                </tfoot>
              </table>
            </form>                    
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