<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('stocks_model');
        $this->load->library('stocks_lib');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    public function stock_for_sales()
    {
        $data = array();
        $data['title'] = 'Stock for Sale';
        $data['header_files'] = '';
        
        $data['sales_sotck_list'] = $this->stocks_lib->sales_stock_listview();
        
        detail_page_view('stocks_for_saleview', $data, $this);  /// common_function helper
    }
    
    public function wheat_processed($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Wheat Processed';
        $data['header_files'] = '';
        $data['process_wheat_list'] = $this->production_lib->process_wheat_listings();
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $process_id = $this->input->post('process_id', TRUE);
        $data['process_id'] = ( $process_id > 0 ? $process_id : $id );
        
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('wheat_processed', 'id', $id);
            $data['available_wheat'] = $row['available_wheat'];
            $data['processed_wheat'] = $row['processed_wheat'];
            $data['remaining_wheat'] = $row['remaining_wheat'];
            $data['processing_date'] = set_date( $row['processing_date'] );
            $data['action_title'] = 'Edit';
        } else {
            $data['available_wheat'] = $this->production_model->getTotalAvailableWheat();
            $data['processed_wheat'] = '';
            $data['remaining_wheat'] = '';
            $data['processing_date'] = date('m/d/Y');
            $data['action_title'] = 'Add';
        }
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $process_id > 0 ) {
            $data['message'] = $this->production_model->manipulate_process_wheat_record($_POST, $data['process_id'], $action);
            if( $action == 'edit' ) {
                redirect('production_section/wheat_processed/0/edited');
            } else {
                redirect('production_section/wheat_processed/0/added');
            }
        }
        
        if( $action == 'delete' && $id > 0 ) {
            $this->common_model->revert_wheat_stock( $id );
            $this->common_model->delete_table_row('wheat_processed', 'id', $id);
            redirect('production_section/wheat_processed/0/deleted');
        }
        $data['message'] = $action;
        detail_page_view('wheat_processed_view', $data, $this);  /// common_function helper
    }
    
    public function manage_products($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Product Category';
        $data['header_files'] = '';
        $data['product_lists'] = $this->production_lib->product_list_views();
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $product_id = $this->input->post('product_id', TRUE);
        $data['product_id'] = ( $product_id > 0 ? $product_id : $id );
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('products', 'id', $id);
            $data['prod_code'] = $row['product_code'];
            $data['prod_name'] = $row['product_name'];
            $data['category_id'] = $row['category_id'];
            $data['action_title'] = 'Edit';
        } else {
            $data['prod_code'] = '';
            $data['prod_name'] = '';
            $data['category_id'] = '';
            $data['action_title'] = 'Add';
        }
        $data['category_options'] = $this->common_model->options_list('categories', 'id', 'category_name', 'ASC', $data['category_id']);
        
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $product_id > 0 ) {
            $data['message'] = $this->production_model->manipulate_prod_record($_POST, $data['product_id'], $action);
            if( $action == 'edit' ) {
                redirect('product_mgmt/manage_products/0/edited');
            } else {
                redirect('product_mgmt/manage_products/0/added');
            }
        }
        
        if( $action == 'delete' && $id > 0 ) {
            $this->common_model->delete_table_row('products', 'id', $id);
            redirect('product_mgmt/manage_products/0/deleted');
        }
        $data['message'] = $action;
        
        detail_page_view('product_mgmt_view', $data, $this);  /// common_function helper
    }
}
