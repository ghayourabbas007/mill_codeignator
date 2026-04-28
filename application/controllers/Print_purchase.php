<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Print_purchase extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('reports_section_model', 'report_model');
        $this->load->model('pur_wheat_model');
        $this->load->model('vendor_model');
        $this->load->library('purchase_wheat_lib');
        $this->load->library('vendor_khata_lib');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function purchase_wheat() {
        $data = array();
        $data['title'] = 'Print Purchase Wheat Report';
        $data['header_files'] = '';
        $data['report_detail'] = $this->purchase_wheat_lib->print_purchase_wheat($_SESSION);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['report_date'] = date('M d, Y');
        $date_from = $this->session->userdata('date_from');
        $date_to = $this->session->userdata('date_to');
        
        if( !empty($date_from) && !empty($date_to) ) {
            $date_range = set_date($date_from, 'M d, Y') . ' &nbsp;&nbsp;To&nbsp;&nbsp; ' . set_date($date_to, 'M d, Y');
            $data['date_range'] = '<div class="detail_cols"><b>Date Range:</b></div>
                                    <div class="detail_cols">'.$date_range.'</div>';
        } else {
            $data['date_range'] = '<div class="detail_cols">&nbsp;</div>
                                    <div class="detail_cols">&nbsp;</div>';
        }        
                
        $this->load->view('purchase_reports/print_purchase_wheat_report', $data, $this);
    }

    function wheat_details($vendor_id) {
        $data = array();
        $data['title'] = 'Purchase Wheat Khata';
        $data['header_files'] = '';
        $data['vendor'] = $this->common_model->select_table_row('vendors_record', 'id', $vendor_id);
        $data['results'] = $this->vendor_model->getVendorKhataResults($vendor_id);
                
        $this->load->view('purchase_reports/purchase_wheat_details_print_view', $data, $this);
    }
}
