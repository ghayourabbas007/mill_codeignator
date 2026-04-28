<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prints_sales extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('reports_section_model', 'report_model');
        $this->load->model('sales_model');
        $this->load->model('customer_model');
        $this->load->model('customer_khata_model');
        $this->load->library('sales_report_libs');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function daily_sales() {
        $data = array();
        $data['title'] = 'Print Daily Sales Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->sales_report_libs->print_sales_report($_POST);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
                
        $this->load->view('sales_reports/print_daily_sale_report', $data, $this);
    }
    
    function weekly_sales() {
        $data = array();
        $data['title'] = 'Print Weekly Sales Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->sales_report_libs->print_sales_report($_SESSION, 'weekly');
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( !empty($_SESSION['date_from']) && !empty($_SESSION['date_to']) ) {
            $data['report_date'] = set_date($_SESSION['date_from'], 'M d, Y') . ' &nbsp;&nbsp; To &nbsp;&nbsp;' . set_date($_SESSION['date_to'], 'M d, Y');
        } else {
            $data['report_date'] = $data['report_detail']['order_date'];
        }        
        
        $this->load->view('sales_reports/print_weekly_sale_report', $data, $this);
    }
    
    function monthly_sales() {
        $data = array();
        $data['title'] = 'Print Monthly Sales Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->sales_report_libs->print_sales_report($_SESSION, 'weekly');
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( !empty($_SESSION['date_from']) && !empty($_SESSION['date_to']) ) {
            $data['report_date'] = set_date($_SESSION['date_from'], 'M d, Y') . ' &nbsp;&nbsp; To &nbsp;&nbsp;' . set_date($_SESSION['date_to'], 'M d, Y');
        } else {
            $data['report_date'] = $data['report_detail']['order_date'];
        }        
        
        $this->load->view('sales_reports/print_monthly_sale_report', $data, $this);
    }

    function order_details($customer_id, $order_id=0) {
        $data = array();
        $data['title'] = 'Customer Order Details';
        $data['header_files'] = '';
        $data['customer_id'] = $customer_id;
        $data['customer'] = $this->common_model->select_table_row('customers', 'id', $customer_id);
        //$data['results']  = $this->sales_model->s_voucher_results($order_id);
        $data['khata_results'] = $this->customer_model->getCustomerKhataResults($customer_id, $order_id);
        $data['results'] = $this->customer_khata_model->getCustomerKhataResults($customer_id);
                
        $this->load->view('sales_reports/sales_order_details_print_view', $data, $this);
    }
}
