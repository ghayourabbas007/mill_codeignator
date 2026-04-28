<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('purchase_model');
        $this->load->library('purchase_voucher_lib');
        $this->load->model('pur_wheat_model');
        $this->load->library('purchase_wheat_lib');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function print_invoice($id=0) {
        $data = array();
        $data['title'] = 'Purchase Voucher Print Invoice';
        $data['header_files'] = '';
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['rowpv'] = $this->common_model->select_table_row('purchase_vouchers', 'id', $id);
        $data['pv_detail_rows'] = $this->purchase_voucher_lib->pvoucher_print_inv( $id );
        $data['pv_total_price'] = $this->purchase_model->pv_total_price( $id );
        $data['final_total_price'] = ( ( $data['pv_total_price'] - $data['rowpv']['net_discount'] ) + $data['rowpv']['service_charges'] );
        
        $this->load->view('purchase_invoice_print', $data);
    }
    
    function machinery($id=0, $action='') {
        $data = array();
        $data['title'] = 'Purchase Machinery';
        
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $purchase_id = $this->input->post('purchase_id', TRUE);
        
        $data['purchase_id'] = ( $purchase_id > 0 ? $purchase_id : $id );
        $data_pv = ''; //$this->purchase_voucher_cols( $id, $action );
        
        $data['vendor_list'] = $this->pur_wheat_model->vendor_option_list( $data_pv['vendor_id'] );
        $data['purchase_machinery_rows'] = $this->purchase_wheat_lib->purchase_machinery_table_rows();
        $data['pwheat_edit_rows'] = $this->purchase_wheat_lib->purchase_wheat_edit_rows( $id );
        
        $data['message'] = '';
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $purchase_id > 0 ) {
            $return_id = $this->pur_wheat_model->manipulate_pwheat_record($_POST, $data['purchase_id'], $action);            
            if( empty($type) ) {
                redirect('purchase_wheat/add/0/'.$return_id['action']);
            } else {
                redirect('purchase_wheat/lists/0/edited');
            }            
        }
        
        if( $purchase_id > 0 ) {
            redirect('customer_mgmt/lists/0/edited', 'refresh');
        }
        
        if( $action == 'delete' && $id > 0 ) {
            $this->common_model->delete_table_row('purchase_wheat', 'id', $id);
            $this->common_model->delete_table_row('purchase_wheat_detail', 'purchase_id', $id);
            redirect('purchase_wheat/add/0/deleted');
        }        
        
        $data['vendor_code'] = $this->common_model->table_max_id('vendors_record', 'id', 'VD');
        $data['header_files'] = '<script src="'.SITE_LINK.'assets/js/form_submit_func.js"></script>';
        $data['message'] = $action;  //print_ar($data);
        $data['footer_js_files'] = '<script src="'.SITE_LINK.'assets/js/purchase_items_rows.js"></script>';
        //$data_list = array_merge($data, $data_pv);
        detail_page_view('purchase_machinery_mgmt', $data, $this);  /// common_function helper
    }
    
    function lists($id=0, $action='') {
        $data = array();
        $data['title'] = 'Purchase Voucher List';
        $data['header_files'] = '';
        $data['p_voucher_lists'] = $this->purchase_voucher_lib->purchase_vouchers_list( );
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('purchase_vouchers', 'id', $id);
            $this->common_model->delete_table_row('purchase_detail_voucher', 'voucher_id', $id);
            redirect('purchase_mgmt/lists/0/deleted');
        }
         $data['message'] = $action;
         
        detail_page_view('purchase_voucher_lists', $data, $this);
    }
    
    public function purchase_voucher($id=0, $action='', $v_id=0)
    {
        $data = array();
        $data['title'] = 'Purchase Vouchers';
        $data['header_files'] = '';
        $data['p_voucher_detail'] = $this->purchase_voucher_lib->purchase_voucher_detail( $id );
        
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $purchase_id = $this->input->post('purchase_id', TRUE);
        $detail_p_id = $this->input->post('detail_p_id', TRUE);
        
        $data['purchase_id'] = ( $purchase_id > 0 ? $purchase_id : $id );
        $data['detail_p_id'] = ( $detail_p_id > 0 ? $detail_p_id : $v_id );
        $data_pv = $this->purchase_voucher_cols( $id );
        $data_dpv = $this->purchase_vdetail_cols( $v_id );
        
        $data['category_list'] = $this->common_model->options_list('categories', 'id', 'category_name', 'ASC', $data_dpv['item_cate']);
        $data['vendor_list']   = $this->purchase_model->verndor_option_list( $data_dpv['vendor_id'] );
        $data['bags_weight']   = bags_opt_list($data_dpv['bag_weight']);  //// common_function helper
        
        $data['message'] = '';
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $purchase_id > 0 ) {
            $return_id = $this->purchase_model->manipulate_pvoucher_record($_POST, $data['purchase_id'], $action, $data['detail_p_id']);
            redirect('purchase_mgmt/purchase_voucher/'.$return_id['p_id'].'/'.$return_id['action']);
        }
        if( $purchase_id > 0 ) {
            redirect('customer_mgmt/lists/0/edited', 'refresh');
        }
        
        if( $action == 'delete' && $v_id > 0 ) {
            $this->common_model->delete_table_row('purchase_detail_voucher', 'id', $v_id);
            redirect('purchase_mgmt/purchase_voucher/'.$id.'/deleted');
        }
        if( $action == 'del' && $id > 0 ) {
            $this->common_model->delete_table_row('purchase_vouchers', 'id', $id);
            $this->common_model->delete_table_row('purchase_detail_voucher', 'voucher_id', $id);
            redirect('purchase_mgmt/purchase_voucher/0/deleted');
        }        
        
        $data['message'] = $action;  //print_ar($data);
        $data['footer_js_files'] = '<script src="'.SITE_LINK.'assets/js/purchase_items_rows.js"></script>';
        $data_list = array_merge($data, $data_pv, $data_dpv);
        detail_page_view('purchase_voucher_view', $data_list, $this);  /// common_function helper
    }
    
    function purchase_voucher_cols($id=0) {
        if( $id > 0 ) {
            $pv_total_price = $this->purchase_model->pv_total_price( $id );
            $data['pv_total_price'] = $pv_total_price;
            $rowmain = $this->common_model->select_table_row('purchase_vouchers', 'id', $id);
            //$data['net_total_amount'] = $rowmain['total_amount'];
            $data['net_disc']     = $rowmain['net_discount'];
            $data['net_p_amount'] = ( $rowmain['net_disc_amount'] > 0 ? $rowmain['net_disc_amount'] : $pv_total_price );
            $data['npayable_amount'] = ( $rowmain['payable_amount'] > 0 ? $rowmain['payable_amount'] : $pv_total_price );
            $data['service_charges'] = $rowmain['service_charges'];
            //$data['p_net_amount'] = $rowmain[''];
            $data['paid_amount']  = ( $rowmain['paid_amount'] > 0 ? $rowmain['paid_amount'] : $pv_total_price );
            $data['remaining_amount'] = $rowmain['remain_amount'];
            $voucher_del = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $id . '/' . 'del';
            $data['voucher_del'] = "confirm_delete('".$voucher_del."')";
            $data['pvoucher_form'] = "submit_v_form('pvoucher_form')";
            $data['purchase_date'] = set_date( $rowmain['purchase_date'] ); // common func helper
            $printLink = SITE_LINK . 'purchase_mgmt/print_invoice/' . $id;
            $data['print_link'] = '<a href="'.$printLink.'" target="_blank" class="btn btn-block btn-info">Print</a>';
        } else {
            $data['pv_total_price'] = 0;
            //$data['net_total_amount'] = '';
            $data['net_disc']     = '';
            $data['net_p_amount'] = '';
            $data['service_charges'] = 0;
            $data['p_net_amount'] = '';
            $data['paid_amount']  = '';
            $data['remaining_amount'] = 0;
            $data['voucher_del'] = '';
            $data['pvoucher_form'] = '';
            $data['npayable_amount'] = '';
            $data['purchase_date'] = date('m/d/Y');
            $data['print_link'] = '<a href="#" class="btn btn-block btn-info">Print</a>';
        }
        return $data;
    }
    
    function purchase_vdetail_cols($v_id=0) {
        if( $v_id > 0  ){
            $row = $this->common_model->select_table_row('purchase_detail_voucher', 'id', $v_id);
            $data['vendor_id'] = $row['vendor_id'];
            $data['item_cate'] = $row['category_id'];
            $data['purchased_qty'] = $row['purchased_qty'];
            $data['price_per_kg'] = $row['price_per_kg'];
            $data['dt_discount'] = $row['discount'];
            $data['dt_total_amount'] = $row['total_amount'];
            $data['dt_payable_amount'] = $row['payable_amount'];
            $data['bag_weight'] = $row['bag_weight'];
            $data['price_per_bag'] = $row['price_per_bag'];
            $data['purchaseDate'] = $row['purchaseDate'];
            $data['purchase_time'] = $row['purchase_time'];
            $data['action_title'] = 'Edit';
        } else {
            $data['vendor_id'] = '';
            $data['item_cate'] = 5;
            $data['purchased_qty'] = '';
            $data['price_per_kg'] = '';
            $data['dt_discount'] = '';
            $data['dt_total_amount'] = '';
            $data['dt_payable_amount'] = '';
            $data['bag_weight'] = '';
            $data['price_per_bag'] = '';
            $data['purchaseDate'] = date('Y-m-d');
            $data['purchase_time'] = strtoupper( date('h:i a') );
            $data['action_title'] = 'Add';
        }
        return $data;
    }
    
    public function manage_vendors($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Customer Management';
        $data['header_files'] = '';
        $data['customer_lists'] = $this->customer_lib->customer_lists_views();
        
        if( $action == 'delete' && $id > 0 ) {
            $this->common_model->delete_table_row('customers', 'id', $id);
            redirect('customer_mgmt/lists/0/deleted');
        }
        $data['message'] = $action;
        detail_page_view('vendors_mgmt_views', $data, $this);  /// common_function helper
    }
    
    public function vendors_add($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Add Customer';
        $data['header_files'] = '';
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $customer_id = $this->input->post('customer_id', TRUE);
        $data['cutomer_id'] = ( $customer_id > 0 ? $customer_id : $id );
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('customers', 'id', $id);
            $data['full_name'] = $row['full_name'];
            $data['email_address'] = $row['email_address'];
            $data['contact_no'] = $row['contact_no'];
            $data['gender'] = $row['gender'];
            $data['province'] = $row['province'];
            $data['city_name'] = $row['city_name'];
            $data['resident_address'] = $row['resident_address'];
            $data['notes_message'] = $row['notes_message'];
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
            $data['action_title'] = 'Add';
        }
        
        $data['message'] = '';
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $customer_id > 0 ) {
            $data['message'] = $this->customer_model->manipulate_customer_record($_POST, $data['cutomer_id'], $action);
        }
        if( $customer_id > 0 ) {
            redirect('customer_mgmt/lists/0/edited', 'refresh');
        }
        
        detail_page_view('customer_add_page', $data, $this);  /// common_function helper
    }
    
    function getVehicleLists($v_id=0) {
        $vehicle_no = $this->input->post('vehicle_no');
        $results = $this->purchase_model->getVehicleResult( $vehicle_no, $v_id );
        $veh_no_list = '';
        
        if( !empty($results) ) {
            $veh_no_list .= '<ul>';
            foreach ( $results as $row ) {
                $veh_no_list .= '<li onclick="set_vehicle_no(\''.$row['vehicle_no'].'\')">'.$row['vehicle_no'].'</li>';
            }
            $veh_no_list .= '</ul>';
        }
        echo $veh_no_list;
    }
}
