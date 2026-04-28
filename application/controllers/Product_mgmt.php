<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_mgmt extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('product_model');
        $this->load->library('product_lib');
        $this->load->library('sales_voucher_libs');

        $this->load->model('production_model', 'prmodel');
        $this->load->model('pur_wheat_model', 'purchase');
        $this->load->library('production_lib');
        $this->load->helper('production_section');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
    
    public function product_category($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Product Category';
        $data['header_files'] = '';
        $data['cate_lists'] = $this->product_lib->product_cate_views();
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $category_id = $this->input->post('category_id', TRUE);
        $data['category_id'] = ( $category_id > 0 ? $category_id : $id );
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('categories', 'id', $id);
            $data['cate_code'] = $row['category_code'];
            $data['cate_name'] = $row['category_name'];
            $data['action_title'] = 'Edit';
        } else {
            $data['cate_code'] = '';
            $data['cate_name'] = '';
            $data['action_title'] = 'Add';
        }
        
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $category_id > 0 ) {
            $data['message'] = $this->product_model->manipulate_cate_record($_POST, $data['category_id'], $action);
            if( $action == 'edit' ) {
                redirect('product_mgmt/product_category/0/edited');
            } else {
                redirect('product_mgmt/product_category/0/added');
            }
        }
        
        $this->delete_item_cate($action, $id);  /// delete item category
        
        $data['message'] = $action;
        detail_page_view('product_category_view', $data, $this);  /// common_function helper
    }
    
    public function product_bags($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Product Bags';
        $data['header_files'] = '';
        $data['product_bags_views'] = $this->product_lib->product_bags_views();
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $bags_id = $this->input->post('bags_id', TRUE);
        $data['bags_id'] = ( $bags_id > 0 ? $bags_id : $id );
        
        if( $id > 0 ){
            $row = $this->common_model->select_table_row('bags_weight_tbl', 'id', $id);
            $data['category_id'] = $row['category_id'];
            $data['bags_weight'] = $row['bags_weight'];
            $data['action_title'] = 'Edit';
        } else {
            $data['category_id'] = '';
            $data['bags_weight'] = '';
            $data['action_title'] = 'Add';
        }
        $data['category_options'] = $this->product_lib->category_options_rows( $data['category_id'] );
        
        if( ( isset($submit_btn) && !empty($submit_btn) ) || $category_id > 0 ) {
            $data['message'] = $this->product_model->manipulate_bags_record($_POST, $data['bags_id'], $action);
            if( $action == 'edit' ) {
                redirect('product_mgmt/product_bags/0/edited');
            } else {
                redirect('product_mgmt/product_bags/0/added');
            }
        }
        
        $this->delete_item_bags($action, $id);  /// delete item category
        
        $data['message'] = $action;
        detail_page_view('product_bags_view', $data, $this);  /// common_function helper
    }

    public function set_product_price($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Product Price';
        $data['header_files'] = '';
        $data['product_results'] = $this->sales_model->get_product_results();
        $data['bags_results']    = $this->sales_model->setBagsResutls();

        $data['prices_result'] = $this->product_model->get_product_prices_results();
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $price_id = $this->input->post('price_id', TRUE);
        $data['price_id'] = ( $price_id > 0 ? $price_id : $id );
        
        if( $id > 0 && $action == 'edit' ){
            $row = $this->common_model->select_table_row('product_prices', 'id', $id);
            $data['product_id']    = $row['product_id'];
            $data['bags_id']       = $row['bags_id'];
            $data['product_price'] = $row['price'];
            $data['action_title']  = 'Edit';
        } else {
            $data['product_id']    = '';
            $data['bags_id']       = '';
            $data['product_price'] = '';
            $data['action_title'] = 'Add';
        }

        if ( $id > 0 && $action == 'delete' ) {
            $this->common_model->delete_table_row('product_prices', 'id', $id);
            redirect('product_mgmt/set_product_price/0/deleted');
        }
        
        if( ( isset($submit_btn) && !empty($submit_btn) ) ) {
            $product_price_check = $this->product_model->product_price_check($_POST['product_id'], $_POST['bags_id']);
            if ( count($product_price_check) > 0 ) 
            {
                redirect('product_mgmt/set_product_price/0/duplicate');
            } else {                
                $data['message'] = $this->product_model->manipulate_product_price_record($_POST, $data['price_id'], $action);
                if( $action == 'edit' ) {
                    redirect('product_mgmt/set_product_price/0/edited');
                } else {
                    redirect('product_mgmt/set_product_price/0/added');
                }
            }
        }
        
        //$this->delete_item_bags($action, $id);  /// delete item category
        
        $data['message'] = $action;
        detail_page_view('set_product_price_view', $data, $this);  /// common_function helper
    }
    
    function delete_item_bags($action='', $id=0) {
        if( $action == 'delete' && $id > 0 ) {
            $row = $this->common_model->select_table_row('bags_weight_tbl', 'id', $id);
            $check_row = $this->product_model->check_item_bags($row['bags_weight']);
            if( $check_row == 0 ) {
                $return = $this->common_model->delete_table_row('bags_weight_tbl', 'id', $id);
                $msg = $return;
            } else {
                $msg = 'notdel';
            }            
            redirect('product_mgmt/product_bags/0/' . $msg);
        }
    }
    
    function delete_item_cate($action='', $id=0) {
        if( $action == 'delete' && $id > 0 ) {
            $check_row = $this->common_model->check_item_cate($id);
            if( $check_row == 0 ) {
                $return = $this->common_model->delete_table_row('categories', 'id', $id);
                $msg = $return;
            } else {
                $msg = 'notdel';
            }            
            redirect('product_mgmt/product_category/0/' . $msg);
        }
    }
    
    public function manage_products($id=0, $action='')
    {
        $data = array();
        $data['title'] = 'Product Category';
        $data['header_files'] = '';
        $data['product_lists'] = $this->product_lib->product_list_views();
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
            $data['message'] = $this->product_model->manipulate_prod_record($_POST, $data['product_id'], $action);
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
    
    function getProductPrice($id) {
        $item_price = $this->common_model->select_table_field('categories', 'sale_price_pkg', $id);
        
        echo $item_price;
    }

    public function getProductBagsPrice($product_id=0, $bags_id=0)
    {
        $bags = $this->common_model->select_table_row('bags_weight_tbl', 'id', $bags_id);
        $row = $this->product_model->product_price_check($product_id, $bags['id']);
        echo (!empty($row) ? $row['price'] : '');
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
        
        
        if( ( isset($wheat_consume) && !empty($wheat_consume) ) || $stock_id > 0 ) { echo 'here'; exit;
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
    
    function demo_test() {
		
		$demo = ''; 
		if( $demo == '' ) {
			echo 'check';
		}
		
		return true;
	}
    
}
