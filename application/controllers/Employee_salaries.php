<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_salaries extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('employee_salary_model', 'employee_salary');
        $this->load->library('employee_salary_libs');
        $this->load->library('employee_report_libs');
        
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
    
    function add() {
        $data = array();
        $data['title'] = 'Add Employee Salaries';
        $data['header_files'] = '';
        $data['employee_list_rows'] = $this->employee_salary_libs->employee_list_rows($_POST);
        $search_btn = $this->input->post('search_btn', TRUE);
        
        if( isset($search_btn)  && !empty($search_btn) ) {
            $desingation_id = $this->input->post('desingation_id', TRUE);
            $salary_month = $this->input->post('salary_month', TRUE);
            $data['paid_date'] = $this->input->post('paid_date', TRUE);
        } else {
            $desingation_id = '';
            $salary_month = '';
            $data['paid_date'] = date('m/d/Y');
        }        
        
        $data['design_options'] = $this->common_model->options_list('emp_designation', 'id', 'designation_title', 'ASC', $desingation_id);
        $data['moth_options'] = month_list( $salary_month );
        $data['footer_js_files'] = '<script src="'.SITE_LINK.'assets/js/calc_emp_salary.js"></script>';
        detail_page_view('employee_salaries_add', $data, $this);
    }
    
    function records() {
        $data = array();
        $data['title'] = 'Employee Salary Records';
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
        detail_page_view('employee_salaries_record', $data, $this);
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
