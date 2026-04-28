<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_section extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('production_model', 'prmodel');
        $this->load->model('pur_wheat_model', 'purchase');
        $this->load->model('product_model');
        $this->load->library('production_lib');
        $this->load->helper('production_section');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    public function add_stock($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Add Stock';
        $data['header_files'] = '';
        $data['stock_lists'] = $this->production_lib->stock_list_view();        
        $data['stock_total'] = $this->production_lib->stock_total_rows();
        $wheat_consume = $this->input->post('wheat_consume', TRUE);
        $stock_id = $this->input->post('stock_id', TRUE);
        $data['stock_id'] = ( $stock_id > 0 ? $stock_id : $id );

        if ( $id > 0 ) {
            $row = $this->common_model->select_table_row('production_stock', 'id', $id);
            $data['wheat_consum']    = $row['wheat_consum'];
            $data['production_time'] = $row['production_time'];
            $data['production_date'] = set_date($row['production_date'], 'd/m/Y');
            $data['title'] = 'Edit Stock';
            $data['btn_label'] = 'Edit';
        } else {
            $data['wheat_consum']    = '';
            $data['production_time'] = '';
            $data['production_date'] = date('d/m/Y');
            $data['btn_label'] = 'Add';
        }
        
        
        if( ( isset($wheat_consume) && !empty($wheat_consume) ) || $stock_id > 0 ) {
            $data['message'] = $this->production_model->manipulate_stock_record($_POST, $data['stock_id'], $action);
            if( $action == 'edit' ) {
                redirect('production_section/add_stock/0/edited');
            } else {
                redirect('production_section/add_stock/0/added');
            }
        }
        
        if( $action == 'delete' && $id > 0 ) {
            $this->common_model->delete_table_row('proudction_stock_detail', 'production_stock_id', $id);
            $this->common_model->delete_table_row('production_stock', 'id', $id);
            redirect('production_section/add_stock/0/deleted');
        }
        $data['message'] = $action;
        detail_page_view('add_stock_view', $data, $this);  /// common_function helper
    }

    public function store_production_details()
    {
        echo 'here';
        print_ar($_POST);
    }

    public function lists($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Production Lists';
        $data['header_files'] = '';
        $data['message'] = $action;
        detail_page_view('production_lists_view', $data, $this);  /// common_function helper
    }

    public function stock_balance($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Stock Balance';
        $data['header_files'] = '';
        $data['stock_lists'] = $this->production_lib->stock_list_view();        
        $data['stock_total'] = $this->production_lib->stock_total_rows();
        $wheat_consume = $this->input->post('wheat_consume', TRUE);
        $stock_id = $this->input->post('stock_id', TRUE);
        $data['stock_id'] = ( $stock_id > 0 ? $stock_id : $id );

        if ( $id > 0 ) {
            $row = $this->common_model->select_table_row('production_stock', 'id', $id);
            $data['wheat_consum']    = $row['wheat_consum'];
            $data['production_time'] = $row['production_time'];
            $data['production_date'] = set_date($row['production_date'], 'd-m-Y');
            $data['title'] = 'Edit Stock';
            $data['btn_label'] = 'Edit';
        } else {
            $data['wheat_consum']    = '';
            $data['production_time'] = '';
            $data['production_date'] = date('d-m-Y');
            $data['btn_label'] = 'Add';
        }
        
        
        if( ( isset($wheat_consume) && !empty($wheat_consume) ) || $stock_id > 0 ) {
            $data['message'] = $this->production_model->manipulate_stock_record($_POST, $data['stock_id'], $action);
            if( $action == 'edit' ) {
                redirect('production_section/add_stock/0/edited');
            } else {
                redirect('production_section/add_stock/0/added');
            }
        }
        
        if( $action == 'delete' && $id > 0 ) {
            $this->common_model->delete_table_row('proudction_stock_detail', 'production_stock_id', $id);
            $this->common_model->delete_table_row('production_stock', 'id', $id);
            redirect('production_section/add_stock/0/deleted');
        }
        $data['message'] = $action;
        detail_page_view('stock_balance_views', $data, $this);  /// common_function helper
    }

    public function stock_history($id=0, $action='')
    {
        $data = [];
        $data['title'] = 'Production Stock History';
        $data['header_files'] = '';
        $data['date_from'] = (!empty($_POST['date_from']) ? $_POST['date_from'] : date('d/m/Y'));
        $data['production_time'] = (!empty($_POST['production_time']) ? $_POST['production_time'] : '');
        $data['production_date'] = _db_date(str_replace('/', '-', $data['date_from']));
        
        $data['message'] = $action;
        detail_page_view('production_history_stock', $data, $this);  /// common_function helper
    }

    public function monthly_report($id=0, $action='')
    {
        $data = [];
        $data['title'] = 'Production Monthly Report';
        $data['date_from'] = (!empty($_POST['date_from']) ? $_POST['date_from'] : date('d/m/Y'));
        $data['date_to']   = (!empty($_POST['date_to']) ? $_POST['date_to'] : date('d/m/Y'));
        $data['production_time'] = (!empty($_POST['production_time']) ? $_POST['production_time'] : '');
        $data['production_date'] = _db_date(str_replace('/', '-', $data['date_from']));
        $data['total_purchased_wheat'] = $this->purchase->get_total_purchased_wheat($data['date_from'], $data['date_to']);
        $data['total_production']      = $this->prmodel->get_total_production($data['date_from'], $data['date_to']);
        $data['total_gain'] = $data['total_production'] - $data['total_purchased_wheat'];
        
        $data['message'] = $action;
        detail_page_view('production_montly_report', $data, $this);  /// common_function helper
    }
    
    // public function stock_balance()
    // {
    //     $data = array();
    //     $data['title'] = 'Stock Balance';
    //     $data['header_files'] = '';
    //     $data['prv_row'] = $this->prmodel->getProductionBalance('to_date');
    //     $data['prod_row'] = $this->prmodel->getProductionBalance('today', 'todate');
    //     $data['tt_row'] = $this->prmodel->getProductionBalance();
    //     $data['is_flour_20'] = $this->prmodel->getIssueItemsTotal(6, 20, 'today');
    //     $data['is_flour_40'] = $this->prmodel->getIssueItemsTotal(6, 40, 'today');
    //     $data['is_super_20'] = $this->prmodel->getIssueItemsTotal(6, 20, 'today');
    //     $data['is_super_40'] = $this->prmodel->getIssueItemsTotal(6, 40, 'today');
    //     $data['is_fine_20'] = $this->prmodel->getIssueItemsTotal(6, 20, 'today');
    //     $data['is_fine_40'] = $this->prmodel->getIssueItemsTotal(6, 40, 'today');
    //     $data['is_suji_20'] = $this->prmodel->getIssueItemsTotal(6, 20, 'today');
    //     $data['is_suji_40'] = $this->prmodel->getIssueItemsTotal(6, 40, 'today');
        
    //     $data['message'] = '';
    //     detail_page_view('stock_balance_views', $data, $this);  /// common_function helper
    // }
    
    public function stock_balance_list($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Stock Balance List';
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
        detail_page_view('stock_balance_list_view', $data, $this);  /// common_function helper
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
    
    function saveProductionQty($row_id=0, $time_status='AM') {
        $this->production_model->save_production_qunatity($_POST, $row_id, $time_status);
    }
}
