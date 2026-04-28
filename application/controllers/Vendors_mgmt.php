<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendors_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('vendor_model');
        $this->load->library('vendor_lib');
        
        check_login_session($this);  /// common_function helper
    }
    
    function index() {
        die('You are not allowed to access this page directly'); exit;
    }
    
    public function lists($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Vendors Management';
        $data['header_files'] = '';
        $data['vendor_lists'] = $this->vendor_lib->vendor_lists_views();
        
        $this->delete_vendor_rec($action, $id);
        
        $data['message'] = $action;
        detail_page_view('vendors_mgmt_views', $data, $this);  /// common_function helper
    }
    
    function delete_vendor_rec($action='', $id=0) {
        if( $action == 'delete' && $id > 0 ) {
            $rec_check = $this->vendor_model->vendor_rec_check( $id );
            if( $rec_check == 0 ) {
                $this->common_model->delete_table_row('vendors_record', 'id', $id);
                $msg = 'deleted';
            } else {
                $msg = 'notdel';
            }            
            redirect('vendors_mgmt/lists/0/'.$msg);
        }
    }
    
    function savePartyInfo() {
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $id = 0;
        
        if( isset($submit_btn) && !empty($submit_btn) ) {
            $id = $this->vendor_model->manipulate_vendor_record($_POST, 0, '', 'last_id');
        }      
        echo $id;
    }
    
    public function vendors_add($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Add Vendors';
        $data['header_files'] = '';
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $vendor_id = $this->input->post('vendor_id', TRUE);
        $data['vendor_id'] = ( $vendor_id > 0 ? $vendor_id : $id );
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('vendors_record', 'id', $id);
            $data['full_name'] = $row['full_name'];
            $data['email_address'] = $row['email_address'];
            $data['contact_no'] = $row['contact_no'];
            $data['gender'] = $row['gender'];
            $data['province'] = $row['province'];
            $data['city_name'] = $row['city_name'];
            $data['resident_address'] = $row['resident_address'];
            $data['notes_message'] = $row['notes_message'];
            $data['vendor_code'] = $row['vendor_code'];
            $data['previous_balance'] = $row['previous_balance'];
            $data['action_title'] = 'Edit';
        } else {
            $data['full_name'] = '';
            $data['email_address'] = '';
            $data['contact_no'] = '';
            $data['gender'] = '';
            $data['province'] = '';
            $data['city_name'] = '';
            $data['resident_address'] = '';
            $data['notes_message'] = '';
            $data['previous_balance'] = '';
            $data['action_title'] = 'Add';
            $data['vendor_code'] = $this->common_model->table_max_id('vendors_record', 'id', 'VD');
        }
        $data['action'] = $action;
        
        $data['message'] = '';
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $vendor_id > 0 ) {
            $data['message'] = $this->vendor_model->manipulate_vendor_record($_POST, $data['vendor_id'], $action);
            if( $vendor_id == 0 ) {
                redirect('vendors_mgmt/vendors_add/0/added');
            }
        }
        if( $vendor_id > 0 ) {
            redirect('vendors_mgmt/lists/0/edited');
        }
        
        detail_page_view('vendors_add_page_vew', $data, $this);  /// common_function helper
    }
}
