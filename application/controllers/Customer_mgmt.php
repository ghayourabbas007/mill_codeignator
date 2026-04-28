<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('customer_model');
        $this->load->library('customer_lib');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    public function lists($id=0, $action='')
    {
        $data = array(); //print_ar($_POST);
        $data['title'] = 'Customer Management';
        $data['header_files'] = '';
        $data['customer_lists'] = $this->customer_lib->customer_lists_views();        
        
        $this->delete_customer_row($action, $id); /// delete row
        
        $customersID = $this->input->post('customer_cb'); /// bulk deletion
        
        if( isset($customersID) && count($customersID) > 0 ) {
            foreach( $customersID as $c_id ) {
                $this->deleteCustomerOrder('nddelete', $c_id);
                $this->common_model->delete_table_row('customers', 'id', $c_id);
            }
            redirect('customer_mgmt/lists/0/bdelete');
        }
        
        $data['message'] = $action;
        detail_page_view('customer_mgmt_view', $data, $this);  /// common_function helper
    }

    public function test_store_production_details()
    {
        echo 'here';
        print_ar($_POST);
    }
    
    function delete_customer_row($action='', $id=0) {
        if( $action == 'delete' && $id > 0 ) {
            $rec_check = $this->customer_model->customer_rec_check( $id );
            if( $rec_check == 0 ) {
                $this->common_model->delete_table_row('customers', 'id', $id);
                $mesage = 'deleted';
            } else {
                $mesage = 'notdel';
            }           
            redirect('customer_mgmt/lists/0/' . $mesage);
        }
        
        $this->deleteCustomerOrder($action, $id);        
    }
    
    function deleteCustomerOrder($action='', $id=0, $type='') {
        if( $action == 'ddelete' && $id > 0 ) {
            $results = $this->common_model->select_table_results('sales_vouchers', 'customer_id', $id);
            $status = 'nddelete';
            if( count($results) > 0 ) {
                $this->db->query("INSERT INTO sales_vbackup SELECT * FROM sales_vouchers WHERE customer_id = '{$id}'");
                
                foreach( $results as $rows ) {
                    if( $rows['id'] > 0 ) {                        
                        $this->db->query("INSERT INTO sales_dv_backup SELECT * FROM sales_detail_voucher WHERE voucher_id = '{$rows['id']}'");
                        $this->common_model->delete_table_row('sales_detail_voucher', 'voucher_id', $rows['id']);
                    }                    
                }
                $this->common_model->delete_table_row('sales_vouchers', 'customer_id', $id);
                $status = 'ddelete';
            }
            if( empty($type) ) {
             redirect('customer_mgmt/lists/0/' . $status);   
            }
        }
    }
    
    function saveCustomerInfo() {
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $id = 0;
        
        if( isset($submit_btn) && !empty($submit_btn) ) {
            $id = $this->customer_model->manipulate_customer_record($_POST, 0, '', 'last_id');
        }      
        echo $id;
    }
    
    function getCustomerPreBalance($id) {
        $customer_remaining_balance = $this->customer_model->getCustomerRemainingBalance($id);
         
        echo $customer_remaining_balance;
    }
    
    public function customer_add($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Add Customer';
        $data['header_files'] = '';
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $customer_id = $this->input->post('customer_id', TRUE);
        $data['cutomer_id'] = ( $customer_id > 0 ? $customer_id : $id );
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('customers', 'id', $id);
            $data['previous_status'] = $this->customer_model->prevBalanceCheck($id);;
            $data['full_name'] = $row['full_name'];
            $data['email_address'] = $row['email_address'];
            $data['contact_no'] = $row['contact_no'];
            $data['gender'] = $row['gender'];
            $data['province'] = $row['province'];
            $data['city_name'] = $row['city_name'];
            $data['resident_address'] = $row['resident_address'];
            $data['notes_message'] = $row['notes_message'];
            $data['customer_code'] = $row['customer_code'];
            $data['previous_balance'] = $row['previous_balance'];
            $data['prev_order_date'] = ( $row['previous_balance'] > 0 ? set_date( $row['prev_order_date'] ) : date('m/d/Y') );
            $data['action_title'] = 'Edit';
        } else {
            $data['previous_status'] = '';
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
            $data['prev_order_date'] = date('m/d/Y');
            $data['customer_code'] = $this->common_model->table_max_id('customers', 'id', 'CS', 385);
        }
        
        $data['message'] = '';
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $customer_id > 0 ) {
            $data['message'] = $this->customer_model->manipulate_customer_record($_POST, $data['cutomer_id'], $action);
            if( $customer_id == 0 ) {
                redirect('customer_mgmt/customer_add/0/added');
            }            
        }
        if( $customer_id > 0 ) {
            redirect('customer_mgmt/lists/0/edited');
        }
        $data['message'] = $action;
        
        detail_page_view('customer_add_page', $data, $this);  /// common_function helper
    }
}
