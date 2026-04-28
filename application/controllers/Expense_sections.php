<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_sections extends CI_Controller {
    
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
    
    function utility_bills($id=0, $action='') {
        $data = array();
        $data['title'] = 'Utility Bills';
        $data['header_files'] = '';
        //$data['p_wheat_lists'] = $this->purchase_wheat_lib->purchase_wheat_list();
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('purchase_wheat', 'id', $id);
            $this->common_model->delete_table_row('purchase_wheat_detail', 'purchase_id', $id);
            redirect('purchase_wheat/lists/0/deleted');
        }
        $data['message'] = $action;
         
        detail_page_view('utility_bills_expense_view', $data, $this);
    }
    
    function running_expenses($id=0, $action='') {
        $data = array();
        $data['title'] = 'Running Expenses';
        $data['header_files'] = '';
        //$data['p_wheat_lists'] = $this->purchase_wheat_lib->purchase_wheat_list();
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('purchase_wheat', 'id', $id);
            $this->common_model->delete_table_row('purchase_wheat_detail', 'purchase_id', $id);
            redirect('purchase_wheat/lists/0/deleted');
        }
        $data['message'] = $action;
         
        detail_page_view('running_expenses_view', $data, $this);
    }
    
    function add_expenses($id=0, $action='') {
        $this->set_exp_field($action, $_POST);  /// save month and date in session
        
        $data = array();
        $data['title'] = 'Manage Expenses';
        $data['header_files'] = '';
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['expense'] = $this->expense_view_libs->expense_details_rows($id, $_POST);
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $page_action = $this->input->post('page_action', TRUE);
        
        if( isset($submit_btn) && !empty($submit_btn) ) {
            $this->expense_models->saveExpInDB($_POST); /// save expense record in database
            
            if( isset($page_action) && $page_action == 'edit' ) {
                redirect('expense_sections/expense_lists/0/edited');
            } else {
                redirect('expense_sections/add_expenses/0/added');
            }            
        } 
        
        $data['message'] = $action;
        if( $id > 0 ) {
            $row = $this->common_model->select_table_row('daily_expenses', 'id', $id);
            $expense_month = $row['expnese_month'];
            $expense_date =  set_date($row['exp_add_date'], 'm/d/Y');
        } else {
            $expense_month = $this->session->userdata('expense_month');
            $expense_date = $this->session->userdata('expense_date');
        }
        
        $data['add_date'] = ( !empty($expense_date) ? set_date($expense_date, 'm/d/Y') : date('m/d/Y') );
        $data['salary_month'] = ( !empty($expense_month) ? $expense_month : date('F') );
        $data['month_options'] = month_list( $expense_month );
         
        detail_page_view('add_daily_expenses_view', $data, $this);
    }
    
    function set_exp_field($action='', $post=[]) {
        if( $action == 'add' ) {
            $expense_month = date('F');
            $expense_date = date('Y-m-d');
        } else {
            $expense_month = $post['expense_month'];
            $expense_date = $post['expense_date'];
        }
        
        if( !empty($expense_month) ) {
            $this->session->set_userdata('expense_month', $expense_month);
        }
        if( !empty($expense_date) ) {
            $this->session->set_userdata('expense_date', $expense_date);
        }
    }
    
    function expense_lists($id=0, $action='') {
        $data = array();
        $data['title'] = 'Expenses List';
        $data['header_files'] = '';
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['expense'] = $this->expense_view_libs->expense_lists_rows($_POST);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('daily_expenses', 'id', $id);
            $this->common_model->delete_table_row('daily_expenses_detail', 'expense_id', $id);
            redirect('expense_sections/expense_lists/0/deleted');
        }
        $data['message'] = $action;
        $data['page_link'] = SITE_LINK . 'expense_sections/expense_lists';
        $expense_month = $this->input->post('expnese_month', TRUE);
        $dateFrom = $this->input->post('date_from', TRUE);
        $dateTo = $this->input->post('date_to', TRUE);
        $data['date_from'] = ( !empty($dateFrom) ? $dateFrom : date('m/d/Y') );
        $data['date_to'] = ( !empty($dateTo) ? $dateTo : date('m/d/Y') );
        $data['add_date'] = date('m/d/Y');
        $data['month_options'] = month_list( $expense_month );
        detail_page_view('expense_lists_view', $data, $this);
    }
    
    function expense_detail($id=0, $action='') {
        $data = array();
        $data['title'] = 'Expense Detail';
        $data['header_files'] = '';
        //$data['p_wheat_lists'] = $this->purchase_wheat_lib->purchase_wheat_list();
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('purchase_wheat', 'id', $id);
            $this->common_model->delete_table_row('purchase_wheat_detail', 'purchase_id', $id);
            redirect('purchase_wheat/lists/0/deleted');
        }
        $data['message'] = $action;
        detail_page_view('expense_detail_view', $data, $this);
    }
    
    function add_bills($id=0, $action='') {
        $data = array();
        $data['title'] = 'Purchase Wheat List';
        $data['header_files'] = '';
        $data['p_wheat_lists'] = $this->purchase_wheat_lib->purchase_wheat_list();
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('purchase_wheat', 'id', $id);
            $this->common_model->delete_table_row('purchase_wheat_detail', 'purchase_id', $id);
            redirect('purchase_wheat/lists/0/deleted');
        }
        $data['message'] = $action;
         
        detail_page_view('utility_bills_expense_view', $data, $this);
    }
}
