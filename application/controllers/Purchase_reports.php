<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_reports extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('reports_section_model', 'report_model');
        $this->load->model('pur_wheat_model');
        $this->load->library('report_section_libs');
        $this->load->library('purchase_wheat_lib');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    function purchase_wheat() {
        $data = array();
        $data['title'] = 'Purchase Wheat Report';
        $data['header_files'] = '';
        $fields = $this->set_search_fields( $_POST );
        $data['p_wheat_lists'] = $this->purchase_wheat_lib->purchase_wheat_list($fields);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['party_name'] = $this->input->post('party_name', TRUE);
        $data['date_from'] = $this->input->post('date_from', TRUE);
        $data['date_to'] = $this->input->post('date_to', TRUE);
         
        detail_page_view('purchase_reports/purchase_wheat_report_view', $data, $this);
    }
    
    function set_search_fields($post='') {
        
        $this->session->set_userdata('party_name', $post['party_name']);
        $this->session->set_userdata('date_from', $post['date_from']);
        $this->session->set_userdata('date_to', $post['date_to']);
        
        $returns['party_name'] = $this->session->userdata('party_name');
        $returns['date_from'] = $this->session->userdata('date_from');
        $returns['date_to'] = $this->session->userdata('date_to');
        
        return $returns;
        
    }
}
