<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_reports extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('employee_salary_model', 'employee_salary');
        $this->load->library('employee_report_libs');
        $this->load->library('employees_lib');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function save_salry_indb($empID=0, $salary_status='NO') {
        $save_indb = $this->employee_salary->saveSalaryInDB($_POST, $empID, $salary_status);
        echo '';
    }
    
    function list_report() {
        $data = array();
        $data['title'] = 'Employee List Report';
        $data['header_files'] = '';
        $data['employee_list_rows'] = $this->employees_lib->employees_lists_views($_POST);
        $search_btn = $this->input->post('search_btn', TRUE);
        $this->set_search_fields($_POST);
        
        if( isset($search_btn)  && !empty($search_btn) ) {
            $desingation_id = $this->input->post('desingation_id', TRUE);
            $data['employee_name'] = $this->input->post('employee_name', TRUE);
            $data['join_from'] = $this->input->post('join_from', TRUE);
            $data['join_to'] = $this->input->post('join_to', TRUE);
        } else {
            $desingation_id = '';
            $data['employee_name'] = $this->input->post('employee_name', TRUE);
            $data['join_from'] = $this->input->post('join_from', TRUE);
            $data['join_to'] = $this->input->post('join_to', TRUE);
        }        
        
        $data['design_options'] = $this->common_model->options_list('emp_designation', 'id', 'designation_title', 'ASC', $desingation_id);
        $data['footer_js_files'] = '';
        detail_page_view('reports_files/employee_list_report', $data, $this);
    }
    
    function salary_report() {
        $data = array();
        $data['title'] = 'Employee Salary Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->employee_report_libs->employee_salary_rows($_POST);
        $search_btn = $this->input->post('search_btn', TRUE);
        $this->set_search_fields($_POST);
        
        if( isset($search_btn)  && !empty($search_btn) ) {
            $desingation_id = $this->input->post('desingation_id', TRUE);
            $salary_month = $this->input->post('salary_month', TRUE);
            $data['paid_date'] = $this->input->post('paid_date', TRUE);
            $data['employee_name'] = $this->input->post('employee_name', TRUE);
        } else {
            $desingation_id = '';
            $salary_month = '';
            $data['employee_name'] = '';
            $data['paid_date'] = $this->input->post('paid_date', TRUE);
        }        
        $data['month_options'] = month_list( $salary_month );
        $data['design_options'] = $this->common_model->options_list('emp_designation', 'id', 'designation_title', 'ASC', $desingation_id);
        $data['footer_js_files'] = '';
        detail_page_view('reports_files/employee_salary_report', $data, $this);
    }
    
    function print_salary() {
        $data = array();
        $data['title'] = 'Print Employee Salary Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->employee_report_libs->employee_salary_rows($_SESSION);
        $data['report_date'] = date('M d, Y');
        $paid_date = $this->session->userdata('paid_date');
        $salary_month = $this->session->userdata('salary_month');
        
        if( !empty($paid_date) && !empty($salary_month) ) {
            $date_range = set_date($date_from, 'M d, Y') . ' &nbsp;&nbsp;To&nbsp;&nbsp; ' . set_date($date_to, 'M d, Y');
            $data['date_range'] = '<div class="detail_cols"><b>Salary Month:</b></div>
                                    <div class="detail_cols">'.$salary_month.'</div>'
                                    . '<div class="detail_cols">Paid Date:</div>
                                       <div class="detail_cols">'.$paid_date.'</div>';
        } else {
            $data['date_range'] = '<div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>';
        }        
                
        $this->load->view('reports_files/print_files/print_employee_salary_report', $data, $this);
    }
    
    function print_list() {
        $data = array();
        $data['title'] = 'Print Employee List Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->employee_report_libs->employee_report_rows($_SESSION);
        $data['report_date'] = date('M d, Y');
        $date_from = $this->session->userdata('join_from');
        $date_to = $this->session->userdata('join_to');
        
        if( !empty($date_from) && !empty($date_to) ) {
            $date_range = set_date($date_from, 'M d, Y') . ' &nbsp;&nbsp;To&nbsp;&nbsp; ' . set_date($date_to, 'M d, Y');
            $data['date_range'] = '<div class="detail_cols"><b>Date Range:</b></div>
                                    <div class="detail_cols">'.$date_range.'</div>'
                                    . '<div class="detail_cols">&nbsp;</div>
                                                    <div class="detail_cols">&nbsp;</div>';
        } else {
            $data['date_range'] = '<div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>';
        }        
                
        $this->load->view('reports_files/print_files/print_employee_list_report', $data, $this);
    }
    
    function set_search_fields($post='') {
        
        $this->session->set_userdata('desingation_id', $post['desingation_id']);
        $this->session->set_userdata('employee_name', $post['employee_name']);
        $this->session->set_userdata('salary_month', $post['salary_month']);
        $this->session->set_userdata('paid_date', $post['paid_date']);
        $this->session->set_userdata('join_from', $post['join_from']);
        $this->session->set_userdata('join_to', $post['join_to']);
        
        $returns['desingation_id'] = $this->session->userdata('desingation_id');
        $returns['employee_name'] = $this->session->userdata('employee_name');
        $returns['join_from'] = $this->session->userdata('join_from');
        $returns['join_to'] = $this->session->userdata('join_to');
        
        return $returns;
        
    }
}
