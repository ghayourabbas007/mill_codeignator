<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Banks extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('login_model');
        $this->load->model('banks_model');
        $this->load->library('banks_libs');
        check_login_session($this); /// check login page
    }
	
    public function index()
    {
       die('You are not allowed to access to this page directly!'); exit(0);
    }
    
    public function lists($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Bank List';
        $data['bank_id'] = $id;
        $data['action'] = $action;
        $data['table_rows'] = $this->banks_libs->banks_list_rows();
        $submit_btn = $this->input->post('submit_btn');

        if ( isset($submit_btn) && !empty($submit_btn) ) {
            $this->banks_model->save_banks_data( $_POST, $data['bank_id'], $action);
            $msg = ( $id > 0 ) ? 'edited' : 'added' ;
            redirect('/banks/lists/0/' . $msg);
        }

        $data['rows'] = $this->edit_fields($id);

        if ( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('banks_section', 'id', $id);
            redirect('/banks/lists/0/deleted');
        }
        
        detail_page_view('banks_list_view', $data, $this);  /// common_function helper
    }

    function edit_fields($id=0) {
        $row = $this->common_model->select_table_row('banks_section', 'id', $id);

        if ( !empty($row) ) {
            $data['full_name'] = $row['full_name'];
            $data['account_no'] = $row['account_no'];
            $data['branch_address'] = $row['branch_address'];
            $data['contact_no'] = $row['contact_no'];
        } else {
            $data['full_name'] = '';  
            $data['account_no'] = '';  
            $data['branch_address'] = '';
            $data['contact_no'] = '';
        }
        return $data;
    }   
}
