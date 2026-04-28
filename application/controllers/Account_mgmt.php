<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('accounts_mgmt_model', 'account_model');
        $this->load->model('reports_section_model', 'report_model');
        $this->load->model('customer_khata_model');
        $this->load->model('pur_wheat_model');
        $this->load->model('vendor_model');
        $this->load->library('accounts_mgmt_libs');
        $this->load->library('sales_report_libs');
        $this->load->library('customer_khata_lib');
        $this->load->library('vendor_khata_lib');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }

    public function customer_payment_received($id=0, $action='', $khata_id=0)
    {
        $data = array();
        $data['title'] = 'Payment Received Page';
        $data['header_files'] = '';
        
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $order_id   = $this->input->get('order_id', TRUE);
        $data['order_id'] = ((!empty($order_id) && $order_id > 0) ? $order_id : 0);
        $data['khata_id'] = $khata_id;
        $data['customer_id'] = $id;
        $data['customer'] = $this->common_model->select_table_row('customers', 'id', $id);
        $data['issue_status'] = $this->set_issue_status( $data['row']['issue_status'] );
        //$data['results'] = $this->sales_model->new_order_search_results($_POST, $data['customer']['id']);
        $data['results'] = $this->customer_khata_model->getCustomerKhataResults($id);
        
        if( isset($submit_btn) && !empty($submit_btn) ) {
            $return_id = $this->account_model->saveCustomerKhataDetail($_POST, $khata_id, $action);
            redirect('account_mgmt/customer_payment_received/'.$id.'/saved');           
        }

        if ( $khata_id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('customer_khata', 'id', $khata_id);
            redirect('account_mgmt/customer_payment_received/'.$id.'/deleted');
        }
        
        $data['message'] = $action;
        $data['bank_list'] = $this->customer_khata_lib->getBankListResult();
        $data['order_list'] = $this->customer_khata_lib->getCustomerOrderList($id, $data['order_id']);
        $data['customer_khata_rows'] = $this->customer_khata_lib->getCustomerKhataRows($id);
        $data['total_order_amount'] = $this->account_model->getCustomerTotalOrderAmount($id) + $data['customer']['previous_balance'];
        //$order_cash_received = $this->account_model->getCustomerTotalOrderAmount($id, 'received_amount');
        $data['total_cash_received'] = $this->account_model->getCustomerKhataTotalReceivedAmount($id);
        $data['total_cash_return']   = $this->account_model->getCustomerKhataTotalReceivedAmount($id, 'return_amount');
        $data['total_cash_remaining'] = (($data['total_order_amount'] + $data['total_cash_return']) - $data['total_cash_received']);
        //$data['khata_results'] = $this->customer_model->getCustomerKhataResults($data['customer_id']);
        $data_list = array_merge($data);
        detail_page_view('customer_payment_received_page', $data_list, $this);  /// common_function helper
    }

    public function vendor_payment_mgmt($id=0, $action='', $khata_id=0)
    {
        $data = array();
        $data['title'] = 'Vendor Payment Page';
        $data['header_files'] = '';
        
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $order_id   = $this->input->get('order_id', TRUE);
        $data['order_id'] = ((!empty($order_id) && $order_id > 0) ? $order_id : 0);
        $data['khata_id'] = $khata_id;
        $data['vendor'] = $this->common_model->select_table_row('vendors_record', 'id', $id);
        $data['results'] = $this->vendor_model->getVendorKhataResults($id);
        $khata = $this->vendor_khata_lib->vendor_purchase_wheat_khata_details(35);
        
        if( isset($submit_btn) && !empty($submit_btn) ) {
            $return_id = $this->account_model->saveVendorKhataDetail($_POST, $khata_id, $action);
            redirect('account_mgmt/vendor_payment_mgmt/'.$id.'/saved');           
        }

        if ( $khata_id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('vendor_khata', 'id', $khata_id);
            redirect('account_mgmt/vendor_payment_mgmt/'.$id.'/deleted');
        }
        
        $data['message'] = $action;
        $data['bank_list'] = $this->customer_khata_lib->getBankListResult();
        $data['order_list'] = $this->customer_khata_lib->getCustomerOrderList($id, $data['order_id']);
        $data['vendor_khata_rows'] = $this->vendor_khata_lib->getVendorKhataRows($id);
        $data['total_purhcased_wheat'] = $this->vendor_model->getPurchaseWheatVendorBalance($id) + $data['vendor']['previous_balance'];
        $data['total_paid_amount'] = $this->vendor_model->getVendorTotalPaidAmount($id);
        $data['total_cash_remaining'] = $data['total_purhcased_wheat'] - $data['total_paid_amount'];
        $data_list = array_merge($data);
        detail_page_view('vendor_payment_paid_mgmt', $data_list, $this);  /// common_function helper
    }
    
    function print_invoice($id=0) {
        $data = array();
        $data['title'] = 'New Order Print Invoice';
        $data['header_files'] = '';
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['rowsv'] = $this->common_model->select_table_row('sales_vouchers', 'id', $id);
        $data['sv_detail_rows'] = $this->sales_voucher_libs->sales_print_inv( $id );
        $data['sv_total_price'] = $this->sales_model->sv_total_price( $id );
        $data['final_total_price'] = ( ( $data['sv_total_price'] - $data['rowsv']['net_discount'] ) + $data['rowsv']['service_charges'] );
        
        $this->load->view('sales_invoice_print', $data);
    }
    
    function account_receivable() {
        $data = array();
        $data['title'] = 'Account Receivable';
        $data['header_files'] = '';
        $data['s_voucher_lists'] = $this->accounts_mgmt_libs->accountSlaesVoucherLists($_POST);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['order_no'] = $this->input->post('order_no', TRUE);
        $data['customer_name'] = $this->input->post('customer_name', TRUE);
        $data['date_from'] = $this->input->post('date_from', TRUE);
        $data['date_to'] = $this->input->post('date_to', TRUE);
         
        detail_page_view('account_receivable_view', $data, $this);
    }
    
    function customer_khata() {
        $data = array();
        $data['title'] = 'Customer Khata';
        $data['header_files'] = '';
        $data['customer_lists'] = $this->accounts_mgmt_libs->customer_khata_rows_list($_POST);
        $data['customer_no'] = $this->input->post('customer_no', TRUE);
        $data['customer_name'] = $this->input->post('customer_name', TRUE);
        $data['contact_no'] = $this->input->post('contact_no', TRUE);
        $data['email_addres'] = $this->input->post('email_addres', TRUE);
         
        detail_page_view('customer_khata_view', $data, $this);
    }
    
    function customer_order_list($c_id) {
        $data = array();
        $data['title'] = 'Cutomer Orders Detail';
        $post_fields = setSearchFields($_POST); // common_function helper
        $data['header_files'] = '';
        $data['s_voucher_lists'] = $this->accounts_mgmt_libs->accountSlaesVoucherLists($_POST, $c_id);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['order_no'] = $this->input->post('order_no', TRUE);
        $data['customer_name'] = $this->common_model->select_table_field('customers', 'full_name', $c_id);
        $date_from = $this->input->post('date_from', TRUE);
        $date_to = $this->input->post('date_to', TRUE);
        $data['date_from'] = ( isset($date_from) ? $date_from : date('m/d/Y') );
        $data['date_to'] = ( isset($date_to) ? $date_to : date('m/d/Y') );
        $data['c_id'] = $c_id;
         
        detail_page_view('customer_orders_detail_view', $data, $this);
    }
    
    function print_summary($id=0) {
        $data = array();
        $data['title'] = 'Print Customer Khata Summary';
        $data['header_files'] = '';
        $data['report_detail'] = $this->sales_report_libs->printCustomerKhataSummary($id, $_SESSION);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['customer'] = $this->common_model->select_table_row('customers', 'id', $id);
                
        $this->load->view('general_reports/print_customer_khata_summary', $data, $this);
    }
    
    public function payment_received($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Payment Received Page';
        $data['header_files'] = '';
        
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $sales_id = $this->input->post('sales_id', TRUE);
        
        $data['sales_id'] = ( $sales_id > 0 ? $sales_id : $id );
        $data['row'] = $this->common_model->select_table_row('sales_vouchers', 'id', $id);
        $data['customer_name'] = $this->common_model->select_table_field('customers', 'full_name', $data['row']['customer_id']);
        $data['issue_status'] = $this->set_issue_status( $data['row']['issue_status'] );
        
        $data['message'] = '';
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $sales_id > 0 ) {
            $return_id = $this->account_model->update_order_detail($_POST, $data['sales_id']);
            redirect('account_mgmt/payment_received/'.$id.'/saved');           
        }
        
        $data['message'] = $action;
        $data_list = array_merge($data);
        detail_page_view('payment_received_page', $data_list, $this);  /// common_function helper
    }
    
    function set_issue_status($issue_status='No') {
        $status_list = array('Yes', 'No');
        $view_status = '';
        
        foreach ( $status_list as $status ) {
            $view_status .= '<option '.isSelected($status, $issue_status).'>'.$status.'</option>';
        }
        
        return $view_status;
    }
}
