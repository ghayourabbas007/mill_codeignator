<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_reports extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('reports_section_model', 'report_model');
        $this->load->library('report_section_libs');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function daily_report() {
        $data = array();
        $data['title'] = 'Daily Sales Report';
        $data['header_files'] = '';
        $data['d_sales_rpt_view'] = $this->report_section_libs->sales_report_rows($_POST);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['order_no'] = $this->input->post('order_no', TRUE);
        $data['customer_name'] = $this->input->post('customer_name', TRUE);
        $data['date_from'] = $this->input->post('date_from', TRUE);
        $data['date_to'] = $this->input->post('date_to', TRUE);
         
        detail_page_view('sales_reports/daily_sales_report_view', $data, $this);
    }
    
    function weekly_report() {
        $data = array();
        $data['title'] = 'Weekly Sales Report';
        $data['header_files'] = '';
        $search_fields = $this->set_search_fields( $_POST );
        
        $data['sales_report_rows'] = $this->report_section_libs->sales_report_rows($search_fields, 'weekly');
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['order_no'] = $this->input->post('order_no', TRUE);
        $data['customer_name'] = $this->input->post('customer_name', TRUE);
        $data['date_from'] = $this->input->post('date_from', TRUE);
        $data['date_to'] = $this->input->post('date_to', TRUE);
         
        detail_page_view('sales_reports/weekly_sales_report_view', $data, $this);
    }
    
    function monthly_report() {
        $data = array();
        $data['title'] = 'Monthly Sales Report';
        $data['header_files'] = '';
        $search_fields = $this->set_search_fields( $_POST );
        
        $data['sales_report_rows'] = $this->report_section_libs->sales_report_rows($search_fields, 'monthly');
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['order_no'] = $this->input->post('order_no', TRUE);
        $data['customer_name'] = $this->input->post('customer_name', TRUE);
        $data['date_from'] = $this->input->post('date_from', TRUE);
        $data['date_to'] = $this->input->post('date_to', TRUE);
         
        detail_page_view('sales_reports/monthly_order_sales_report', $data, $this);
    }
    
    function set_search_fields($post='') {
        
        $this->session->set_userdata('order_no', $post['order_no']);
        $this->session->set_userdata('customer_name', $post['customer_name']);
        $this->session->set_userdata('date_from', $post['date_from']);
        $this->session->set_userdata('date_to', $post['date_to']);
        
        $returns['order_no'] = $this->session->userdata('order_no');
        $returns['customer_name'] = $this->session->userdata('customer_name');
        $returns['date_from'] = $this->session->userdata('date_from');
        $returns['date_to'] = $this->session->userdata('date_to');
        
        return $returns;
        
    }
}
