<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employees_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('employees_model');
        $this->load->library('employees_lib');
        
        check_login_session($this);  /// common_function helper
    }
    
    function index() {
        die('You are not allowed to access this page directly'); exit;
    }
    
    public function lists($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Employee Management';
        $data['header_files'] = '';
        $data['employee_lists'] = $this->employees_lib->employees_lists_views();
        
        $this->delete_employee_row($action, $id);
        
        $data['message'] = $action;
        detail_page_view('employees_mgmt_views', $data, $this);  /// common_function helper
    }
    
    function delete_employee_row($action='', $id=0) {
        if( $action == 'delete' && $id > 0 ) {
            $rec_check = $this->employees_model->employee_rec_check( $id );
            if( $rec_check == 0 ) {
                $this->common_model->delete_table_row('employees_record', 'id', $id);
                $mesage = 'deleted';
            } else {
                $mesage = 'notdel';
            }
            redirect('employees_mgmt/lists/0/' . $mesage);
        }
    }
    
    public function employee_desig($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Employee Designation';
        $data['header_files'] = '';
        $data['desingation_lists'] = $this->employees_lib->deisngation_lists_views();
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $designat_id = $this->input->post('designat_id', TRUE);
        $data['designat_id'] = ( $designat_id > 0 ? $designat_id : $id );
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('emp_designation', 'id', $id);
            $data['designat_title'] = $row['designation_title'];
            $data['action_title'] = 'Edit';
        } else {
            $data['designat_title'] = '';
            $data['action_title'] = 'Add';
        }
        
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $designat_id > 0 ) {
            $data['message'] = $this->employees_model->manipulate_designat_record($_POST, $data['designat_id'], $action);
            if( $action == 'edit' ) {
                redirect('employees_mgmt/employee_desig/0/edited');
            } else {
                redirect('employees_mgmt/employee_desig/0/added');
            }
        }
        
        if( $action == 'delete' && $id > 0 ) {
            $this->common_model->delete_table_row('emp_designation', 'id', $id);
            redirect('employees_mgmt/employee_desig/0/deleted');
        }
        $data['message'] = $action;
        detail_page_view('employee_designation_view', $data, $this);  /// common_function helper
    }
    
    public function add_employee($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Add Employee';
        $data['header_files'] = '';
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $employee_id = $this->input->post('employee_id', TRUE);
        $data['employee_id'] = ( $employee_id > 0 ? $employee_id : $id );
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('employees_record', 'id', $id);
            $data['full_name'] = $row['full_name'];
            $data['email_address'] = $row['email_address'];
            $data['contact_no'] = $row['contact_no'];
            $data['gender'] = $row['gender'];
            $data['province'] = $row['province'];
            $data['city_name'] = $row['city_name'];
            $data['perm_address'] = $row['permanent_address'];
            $data['profile_detail'] = $row['profile_detail'];
            $data['basic_pay'] = $row['basic_pay'];
            $designation_id = $row['designation_id'];
            $q_id = $row['qualification_id'];
            $data['years_of_exp'] = $row['years_of_exp'];
            $data['date_of_birth'] = field_date($row['date_of_birth']);
            $data['joining_date'] = field_date( $row['joining_date'] );
            $data['action_title'] = 'Edit';
        } else {
            $data['full_name'] = '';
            $data['email_address'] = '';
            $data['contact_no'] = '';
            $data['gender'] = '';
            $data['province'] = '';
            $data['city_name'] = '';
            $data['perm_address'] = '';
            $data['profile_detail'] = '';
            $data['basic_pay'] = '';
            $designation_id = '';
            $q_id = '';
            $data['years_of_exp'] = '';
            $data['action_title'] = 'Add';
            $data['date_of_birth'] = '';
            $data['joining_date'] = date('m/d/Y');
        }
        $data['design_options'] = $this->common_model->options_list('emp_designation', 'id', 'designation_title', 'ASC', $designation_id);
        $data['qualification_opt'] = $this->common_model->options_list('qualification', 'id', 'qualification_name', 'DESC', $q_id, 'id');
        
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $employee_id > 0 ) {
            $data['message'] = $this->employees_model->manipulate_employees_record($_POST, $data['employee_id'], $action);
            if( $employee_id == 0 ) {
                redirect('employees_mgmt/add_employee/0/added');
            } else {
                redirect('employees_mgmt/lists/0/edited');
            }
        }
        $data['message'] = $action;
        
        detail_page_view('employees_add_page', $data, $this);  /// common_function helper
    }
}
