<!-- jQuery 3 -->
<script src="<?php echo SITE_LINK; ?>bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?php echo SITE_LINK; ?>assets/js/common_js_func.js"></script>
<script src="<?php echo SITE_LINK; ?>assets/js/sales_order_lib.js"></script>
<script src="<?php echo SITE_LINK; ?>assets/js/customer_account_library.js"></script>
<script src="<?php echo SITE_LINK; ?>assets/js/calc_js_function.js"></script>
<?php echo ( isset($footer_js_files) ? $footer_js_files : '' ); ?>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo SITE_LINK; ?>bower_components/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo SITE_LINK; ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Morris.js charts -->
<script src="<?php echo SITE_LINK; ?>bower_components/raphael/raphael.min.js"></script>
<script src="<?php echo SITE_LINK; ?>bower_components/morris.js/morris.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo SITE_LINK; ?>bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="<?php echo SITE_LINK; ?>plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="<?php echo SITE_LINK; ?>plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo SITE_LINK; ?>bower_components/jquery-knob/dist/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo SITE_LINK; ?>bower_components/moment/min/moment.min.js"></script>
<script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="<?php echo SITE_LINK; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?php echo SITE_LINK; ?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- iCheck 1.0.1 -->
<script src="<?php echo SITE_LINK; ?>plugins/iCheck/icheck.min.js"></script>
<!-- DataTables -->
<script src="<?php echo SITE_LINK; ?>bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo SITE_LINK; ?>bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- Slimscroll -->
<script src="<?php echo SITE_LINK; ?>bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?php echo SITE_LINK; ?>bower_components/fastclick/lib/fastclick.js"></script>
<!-- Select2 -->
<script src="<?php echo SITE_LINK; ?>bower_components/select2/dist/js/select2.full.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo SITE_LINK; ?>dist/js/adminlte.min.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?php echo SITE_LINK; ?>dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo SITE_LINK; ?>dist/js/demo.js"></script>
<script>
    $(function () {
        $('#purchase_wheat').dataTable( {
            "pageLength": 50
          } );
        $('#example1').DataTable({
          "pageLength": 50
        })
        $('#example2').DataTable({
          'paging'      : true,
          'lengthChange': false,
          'searching'   : false,
          'ordering'    : true,
          'info'        : true,
          'autoWidth'   : false
        })
  });  
  $(function () {
    //Date picker
    $('#datepicker, #datepicker1').datepicker({
      autoclose: true,
      format: 'dd-mm-yyyy'
    });
    $('.select2').select2();
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
      checkboxClass: 'icheckbox_minimal-blue',
      radioClass   : 'iradio_minimal-blue'
    });
    $("#select_all").change(function(){ alert('here');  //"select all" change 
            $(".custCB").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
        });
  });
  $(document).ready(function(){
        $("#expense_table").on('click', '.setBgRed', function () {
            $(this).closest('tr').remove();
        });
    });
    
    function select_all_cb() { alert('demo check');
        $(".custCB").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    }
        
</script>
<script src="<?php echo SITE_LINK; ?>plugins/input-mask/jquery.inputmask.js"></script>
<script src="<?php echo SITE_LINK; ?>plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="<?php echo SITE_LINK; ?>plugins/input-mask/jquery.inputmask.extensions.js"></script>
<script>
  $(function () {
    $('[data-mask]').inputmask()
  });
</script>
</body>
</html>