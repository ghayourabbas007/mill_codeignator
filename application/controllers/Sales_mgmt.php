<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('sales_model');
        $this->load->model('customer_model');
        $this->load->model('accounts_mgmt_model', 'account_model');
        $this->load->model('customer_khata_model', 'khata_model');
        $this->load->library('sales_voucher_libs');
        $this->load->helper('print_new_order_inv');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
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
    
    function print_new_order($id=0) {
        $data = array();
        $data['title'] = 'New Order Print Invoice';
        $data['header_files'] = '';
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['rowsv'] = $this->common_model->select_table_row('sales_vouchers', 'id', $id);
        $data['customer'] = $this->common_model->select_table_row('customers', 'id', $data['rowsv']['customer_id']);
        $data['order_detail_rows'] = $this->sales_voucher_libs->newOrderPrintInvoice( $id );
        $data['store_order_detail'] = $this->sales_voucher_libs->newOrderPrintInvoice( $id, 'store' );
        $data['sv_total_price'] = $this->sales_model->sv_total_price( $id );
        $data['final_total_price'] = ( ( $data['sv_total_price'] - $data['rowsv']['net_discount'] ) + $data['rowsv']['service_charges'] );
        $data['invoice_headers'] = invoice_header($data['rowsv'], $data['customer']); /// print_new_order_inv helper
        $data['remaining_balance'] = ($data['rowsv']['total_amount'] - $data['rowsv']['received_amount']);
        
        $this->load->view('print_sales_invoice_view', $data);
    }
    
    function order_list($id=0, $action='') {
        $data = array();
        $data['title'] = 'Order List';
        $data['header_files'] = '';
        $data['s_voucher_lists'] = $this->sales_voucher_libs->sales_vouchers_list( );
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('sales_vouchers', 'id', $id);
            $this->common_model->delete_table_row('sales_detail_voucher', 'voucher_id', $id);
            $this->common_model->delete_table_row('customer_khata', 'order_id', $id);
            redirect('sales_mgmt/order_list/0/deleted');
        }
         $data['message'] = $action;
         
        detail_page_view('orders_lists_view_page', $data, $this);
    }

    function customer_order_details() {
        $data = array();
        $data['title'] = 'Customer Order Details';
        $data['header_files'] = '';
        $data['customer_id']  = (!empty($_POST['customer_id']) ? $_POST['customer_id'] : 0);
        $data['results'] = $this->sales_model->new_order_search_results($_POST, $data['customer_id']);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['customer_list'] = $this->sales_model->customer_option_list($data['customer_id']);
        $data['khata_results'] = $this->customer_model->getCustomerKhataResults($data['customer_id']);
        $data['date_from'] = (!empty($_POST['date_from']) ? $_POST['date_from'] : '');
        $data['date_to']   = (!empty($_POST['date_to']) ? $_POST['date_to'] : '');
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('sales_vouchers', 'id', $id);
            $this->common_model->delete_table_row('sales_detail_voucher', 'voucher_id', $id);
            $this->common_model->delete_table_row('customer_khata', 'order_id', $id);
            redirect('sales_mgmt/order_list/0/deleted');
        }
         $data['message'] = $action;
         
        detail_page_view('customer_order_details_view', $data, $this);
    }
    
    public function sales_voucher($id=0, $action='', $c_id=0, $view_type='')
    {
        $data = array();
        $data['title'] = 'New Order';
        $data['header_files'] = '';
        $data['new_orders_rows'] = $this->sales_voucher_libs->new_orders_results();
        
        $submit_btn1 = $this->input->post('submit_btn', TRUE);
        $submit_btn2 = $this->input->post('save_voucher', TRUE);
        $submit_btn = ( ( isset($submit_btn1) && !empty($submit_btn1) ) ? $submit_btn1 : $submit_btn2 );
        $sales_id = $this->input->post('sales_id', TRUE);
        
        $data['sales_id'] = ( $sales_id > 0 ? $sales_id : $id );
        $data_pv = $this->sales_voucher_cols( $id, $c_id, $view_type );
        $data_dpv = $this->sales_vdetail_cols( $id );
        $data['sales_items_list']   = $this->sales_voucher_libs->sales_items_list($id);
        
        $data['category_list'] = $this->common_model->options_list('categories', 'id', 'category_name', 'ASC', $data_dpv['item_cate']);
        $data['customer_list']   = $this->sales_model->customer_option_list( $data_pv['customer_id'] );
        
        $data['message'] = '';
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $sales_id > 0 ) {
            $return_id = $this->sales_model->manipulate_svoucher_record($_POST, $data['sales_id'], $action); //$return_id['p_id']
            if( !empty($submit_btn2) ) {
                //$printLink = SITE_LINK . 'sales_mgmt/print_new_order/' . $return_id['id'];
                redirect('sales_mgmt/sales_voucher/0/'.$return_id['action'].'/' . $return_id['id']); exit;
            }
            if( !empty($view_type) && $view_type == 'list' ) {
                redirect('sales_mgmt/order_list/0/edited');
            } else {
                redirect('sales_mgmt/sales_voucher/0/'.$return_id['action']);
            }            
        }
        if( $sales_id > 0 ) {
            redirect('sales_mgmt/lists/0/edited', 'refresh');
        }
        
        if( $action == 'delete' && $id > 0 ) {
            $khata_id = $this->khata_model->getCustomerKhataID($id, 'deleted');
            $this->common_model->delete_table_row('sales_vouchers', 'id', $id);
            $this->common_model->delete_table_row('sales_detail_voucher', 'voucher_id', $id);
            $this->common_model->delete_table_row('customer_khata', 'id', $khata_id);
            redirect('sales_mgmt/sales_voucher/0/deleted');
        }
        $data['customer_code'] = $this->common_model->table_max_id('customers', 'id', 'CS', 385);
        $data['header_files'] = '<script src="'.SITE_LINK.'assets/js/form_submit_func.js"></script>';
        $data['order_id'] = $c_id;
        
        $data['message'] = $action;  //print_ar($data);
        $data_list = array_merge($data, $data_pv, $data_dpv);
        detail_page_view('new_order_views', $data_list, $this);  /// common_function helper
    }
    
    public function issued_order_page($id=0, $action='', $v_id=0)
    {
        $data = array();
        $data['title'] = 'Today Issue Order Detail';
        $rowsv = $this->common_model->select_table_row('sales_vouchers', 'id', $id);
        
        if( !empty($id) ) {
            $data['page_title'] = 'Issue Order Detail - Date : ' . set_date($rowsv['sales_date'], 'd-m-Y');
        } else {
            $data['page_title'] = 'Today Issue Order Detail - Date : ' . date('d-m-Y');
        }
        $data['header_files'] = '';
        $data['order_rows'] = $this->sales_voucher_libs->today_issues_order_rows($id);
        $data['item_columns'] = $this->sales_voucher_libs->sales_items_columns();
        $data['column_bweight'] = $this->sales_voucher_libs->sales_items_bags_weight();
        
        detail_page_view('issued_order_page_view', $data, $this);  /// common_function helper
    }
    
    function sales_voucher_cols($id=0, $cid=0, $new_cid=0) {
        if( $id > 0 ) {
            $sv_total_price = $this->sales_model->sv_total_price( $id );
            $data['sv_total_price'] = $sv_total_price;
            $rowmain = $this->common_model->select_table_row('sales_vouchers', 'id', $id);
            //$data['net_total_amount'] = $rowmain['total_amount'];
            $data['net_disc']     = $rowmain['net_discount'];
            $data['order_no']     = $rowmain['invoice_numb'];
            $data['net_p_amount'] = ( $rowmain['net_disc_amount'] > 0 ? $rowmain['net_disc_amount'] : $sv_total_price );
            $data['nreceivable_amount'] = ( $rowmain['receivable_amount'] > 0 ? $rowmain['receivable_amount'] : $sv_total_price );
            $data['total_receivable'] = $rowmain['total_receivable'];
            $data['order_no']     = $rowmain['invoice_numb'];
            $data['service_charges'] = $rowmain['service_charges'];
            //$data['p_net_amount'] = $rowmain[''];
            $data['received_amount']  = ( $rowmain['received_amount'] > 0 ? $rowmain['received_amount'] : 0 );
            $data['remaining_amount'] = $rowmain['remain_amount'];
            $data['previous_receivable'] = $this->customer_model->getCustomerRemainingBalance($rowmain['customer_id']);
            $voucher_del = SITE_LINK . 'sales_mgmt/sales_voucher/' . $id . '/' . 'del';
            $data['voucher_del'] = "confirm_delete('".$voucher_del."')";
            $data['pvoucher_form'] = "submit_v_form('pvoucher_form')";
            $data['sales_date'] = set_date( $rowmain['sales_date'] ); // common func helper
            $printLink = SITE_LINK . 'sales_mgmt/print_invoice/' . $id;
            $data['customer_id'] = $rowmain['customer_id'];
            //$data['print_link'] = '<a href="'.$printLink.'" accesskey="p" target="_blank" class="btn btn-block btn-info">Save & Print</a>';
            $data['print_link'] = '<a href="#javascript" accesskey="p" onclick="submit_order_form()" class="btn btn-block btn-info">Save & Print</a>';
        } else {
            $data['sv_total_price'] = 0;
            $data['received_amount'] = 0;
            $data['customer_id'] = ( $new_cid > 0 ? $new_cid : $cid );
            $data['order_no'] = $this->sales_model->salesInvNo();
            //$data['net_total_amount'] = '';
            $data['net_disc']     = '';
            $data['net_p_amount'] = '';
            $data['previous_receivable'] = 0;
            $data['total_receivable'] = 0;
            $data['service_charges'] = 0;
            $data['p_net_amount'] = '';
            $data['received_amount']  = '';
            $data['remaining_amount'] = 0;
            $data['voucher_del'] = '';
            $data['pvoucher_form'] = '';
            $data['nreceivable_amount'] = '';
            $data['sales_date'] = date('d-m-Y');
            $data['print_link'] = '<a href="#javascript" accesskey="p" onclick="submit_order_form()" class="btn btn-block btn-info">Save & Print</a>';
        }
        return $data;
    }
    
    function sales_vdetail_cols($v_id=0) {
        if( $v_id > 0  ){
            $row = $this->common_model->select_table_row('sales_detail_voucher', 'voucher_id', $v_id);
            $data['item_cate'] = $row['category_id'];
            $data['sales_qty'] = $row['sales_qty'];
            $data['price_per_bag'] = $row['price_per_bag'];
            $data['dt_discount'] = $row['discount'];
            $data['dt_total_amount'] = $row['total_amount'];
            $data['dt_receivable_amount'] = $row['receivable_amount'];
            $data['action_title'] = 'Edit';
        } else {
            $data['item_cate'] = '';
            $data['sales_qty'] = '';
            $data['price_per_bag'] = '';
            $data['dt_discount'] = '';
            $data['dt_total_amount'] = '';
            $data['dt_receivable_amount'] = '';
            $data['action_title'] = 'Add';
        }
        return $data;
    }
    
    function update_order_status($id=0, $status='No') {
        $this->sales_model->updateOrderStatus($id, $status);
    }
}
