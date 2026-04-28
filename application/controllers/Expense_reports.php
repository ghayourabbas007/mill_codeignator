<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_reports extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('expense_models');
        $this->load->library('expense_view_libs');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function set_search_fields($post='') {
        
        $this->session->set_userdata('expnese_month', $post['expnese_month']);
        $this->session->set_userdata('date_from', $post['date_from']);
        $this->session->set_userdata('date_to', $post['date_to']);
        
        $returns['expnese_month'] = $this->session->userdata('expnese_month');
        $returns['date_from'] = $this->session->userdata('date_from');
        $returns['date_to'] = $this->session->userdata('date_to');
        
        return $returns;
        
    }
    
    function reports() {
        $data = array();
        $data['title'] = 'Expense Report';
        $data['header_files'] = '';
        $fields = $this->set_search_fields( $_POST );
        $data['expense'] = $this->expense_view_libs->expense_lists_rows($_POST);
        //$data['p_wheat_lists'] = $this->purchase_wheat_lib->purchase_wheat_list($fields);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['date_from'] = $this->input->post('date_from', TRUE);
        $data['date_to'] = $this->input->post('date_to', TRUE);
        $expense_month = $this->input->post('expnese_month', TRUE);
        $data['month_options'] = month_list( $expense_month );
        
        detail_page_view('reports_files/expense_reports_view', $data, $this);
    }
    
    function print_report() {
        $data = array();
        $data['title'] = 'Print Expense Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->expense_view_libs->expense_report_rows($_SESSION);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['report_date'] = date('M d, Y');
        $expnese_month = $this->session->userdata('expnese_month');
        $data['expnese_month'] = ( !empty($expnese_month) ? $expnese_month : 'NA' );
        $date_from = $this->session->userdata('date_from');
        $date_to = $this->session->userdata('date_to');
        
        if( !empty($date_from) && !empty($date_to) ) {
            $date_range = set_date($date_from, 'M d, Y') . ' &nbsp;&nbsp;To&nbsp;&nbsp; ' . set_date($date_to, 'M d, Y');
            $data['date_range'] = '<div class="detail_cols"><b>Date Range:</b></div>
                                    <div class="detail_cols">'.$date_range.'</div>';
        } else {
            $data['date_range'] = '<div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>';
        }        
                
        $this->load->view('reports_files/print_files/print_expense_reports_view', $data, $this);
    }
}
