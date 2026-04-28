<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_reports extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('reports_section_model', 'report_model');
        $this->load->library('production_report_libs');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function daily_production() {
        $data = array();
        $data['title'] = 'Daily Production Report';
        $data['header_files'] = '';
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
       
        $date_from = $this->input->post('date_from', TRUE);
        if( !empty($date_from) ) {
            $data['date_from'] = $date_from;
            $data['date_to'] = $this->input->post('date_to', TRUE);
        } else {
            $data['date_from'] = date('m/d/Y');
            $data['date_to'] = date('m/d/Y');
        }        
        
        $search_fields = $this->set_search_fields( $_POST );
        $data['daily_report'] = $this->production_report_libs->dailyProdReport($search_fields);
         
        detail_page_view('production_report/daily_production_report_view', $data, $this);
    }
    
    function print_daily_production($id=0) {
        $data = array();
        $data['title'] = 'Print Daily Production Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->production_report_libs->dailyProdPrintRows($id);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['rowdetail'] = $this->common_model->select_table_row('total_daily_production', 'date_id', $id);
                
        $this->load->view('production_report/print_daily_production_report', $data, $this);
    }
    
    function print_report_summary() {
        $data = array();
        $data['title'] = 'Print Report Summary';
        $data['header_files'] = '';
        $fields['date_from'] = $this->session->userdata('date_from');
        $fields['date_to'] = $this->session->userdata('date_to');
        
        $data['date_range'] = set_date($fields['date_from'], 'd-M-Y') . ' To ' . set_date($fields['date_to'], 'd-M-Y');
        
        $data['report_detail'] = $this->production_report_libs->printReportSummary( $fields );
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
                
        $this->load->view('production_report/print_report_summary_view', $data, $this);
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
