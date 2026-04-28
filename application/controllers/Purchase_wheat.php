<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_wheat extends CI_Controller {
    
    function __construct() {
        parent::__construct();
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
        $data['rowpv'] = $this->common_model->select_table_row('purchase_wheat', 'id', $id);
        $data['pv_detail_rows'] = $this->purchase_wheat_lib->pvoucher_print_inv( $id );
        $data['pv_total_price'] = $this->pur_wheat_model->pv_total_price( $id );
        $data['final_total_price'] = ( ( $data['pv_total_price'] - $data['rowpv']['net_discount'] ) + $data['rowpv']['service_charges'] );
        
        $this->load->view('purchase_invoice_print', $data);
    }
    
    function lists($id=0, $action='') {
        $data = array();
        $data['title'] = 'Purchase Wheat List';
        $data['header_files'] = '';
        $data['purchase_list'] = $this->purchase_wheat_lib->purchase_wheat_list_rows( $_GET );
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        
        if( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('vendor_khata', 'order_id', $id);
            $this->common_model->delete_table_row('purchase_wheat', 'id', $id);
            $this->common_model->delete_table_row('purchase_wheat_detail', 'purchase_id', $id);
            redirect('purchase_wheat/lists/0/deleted');
        }
        $data['message'] = $action;
        $dateFrom = $this->input->get('date_from', TRUE);
        $dateTo = $this->input->get('date_to', TRUE);
        $data['date_from'] = ( !empty($dateFrom) ? $dateFrom : date('m/d/Y') );
        $data['date_to'] = ( !empty($dateTo) ? $dateTo : date('m/d/Y') );
        //$data['vendor_list'] = $this->pur_wheat_model->verndor_option_list(  );
         
        detail_page_view('purchase_wheat_lists_view', $data, $this);
    }
    
    public function add($id=0, $action='', $type='')
    {
        $data = array();
        $data['title'] = 'Purchase Wheat';
        
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $purchase_id = $this->input->post('purchase_id', TRUE);
        
        $data['purchase_id'] = ( $purchase_id > 0 ? $purchase_id : $id );
        $data_pv = $this->purchase_voucher_cols( $id, $action );
        
        $data['vendor_list'] = $this->pur_wheat_model->verndor_option_list( $data_pv['vendor_id'] );
        $data['purchase_wheat_rows'] = $this->purchase_wheat_lib->purchase_wheat_rows();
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
            $this->common_model->delete_table_row('vendor_khata', 'order_id', $id);
            $this->common_model->delete_table_row('purchase_wheat', 'id', $id);
            $this->common_model->delete_table_row('purchase_wheat_detail', 'purchase_id', $id);
            redirect('purchase_wheat/add/0/deleted');
        }        
        
        $data['vendor_code'] = $this->common_model->table_max_id('vendors_record', 'id', 'VD');
        $data['header_files'] = '<script src="'.SITE_LINK.'assets/js/form_submit_func.js"></script>';
        $data['message'] = $action;  //print_ar($data);
        $data['footer_js_files'] = '<script src="'.SITE_LINK.'assets/js/purchase_items_rows.js"></script>';
        $data_list = array_merge($data, $data_pv);
        detail_page_view('purchase_wheat_add_view', $data_list, $this);  /// common_function helper
    }
    
    function purchase_voucher_cols($id=0, $party_id=0) {
        if( $id > 0 ) {
            $rowmain = $this->common_model->select_table_row('purchase_wheat', 'id', $id);
            $data['vendor_id']    = $rowmain['vendor_id'];
            $data['purchaseDate'] = set_date($rowmain['purchase_date']);
        } else {
            $data['vendor_id']    = $party_id;
            $data['purchaseDate'] = date('d/m/Y');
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
        $results = $this->pur_wheat_model->getVehicleResult( $vehicle_no, $v_id );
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
