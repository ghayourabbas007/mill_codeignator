<?php
class Product_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function manipulate_cate_record($post=[], $id=0, $action='') {
        $data_list = array(
            'category_code' => $post['cate_code'],
            'category_name' => $post['cate_name']
        );
        
        if ( !empty($post['cate_name']) ) {
            $row = $this->common_model->select_table_row('categories', 'category_name', $post['cate_name']);
            if ( !empty($row) && $row['id'] > 0 ) {
                $edit_id = $row['id'];
                $post_action = 'edit';
            } else {
                $edit_id     = $id;
                $post_action = $action;
            }

            $return = $this->common_model->insert_update_detele('categories', $data_list, $edit_id, $post_action, 'id');
            return $return;
        }
    }

    function manipulate_product_price_record($post=[], $id=0, $action='') {
        $data_list = array(
            'product_id' => $post['product_id'],
            'bags_id' => $post['bags_id'],
            'price' => $post['product_price']
        );
        
        if ( !empty($post['product_price']) ) {
            $sql = "SELECT id FROM product_prices WHERE id = '{$post['price_id']}'";
            $row = $this->common_model->selectTableRow($sql);

            if ( !empty($row) && $row['id'] > 0 ) {
                $edit_id = $row['id'];
                $post_action = 'edit';
            } else {
                $edit_id     = $id;
                $post_action = $action;
            }

            $return = $this->common_model->insert_update_detele('product_prices', $data_list, $edit_id, $post_action, 'id');
            return $return;
        }
    }
    
    function manipulate_bags_record($post=[], $id=0, $action='') {
        $data_list = array(
            'bags_weight' => $post['bags_weight']
        );
        
        $sql = "SELECT id FROM bags_weight_tbl WHERE bags_weight = '{$post['bags_weight']}' LIMIT 1";
        $row = $this->common_model->selectTableRow($sql);
        if ( !empty($row) && $row['id'] > 0 ) {
            $edit_id = $row['id'];
            $post_action = 'edit';
        } else {
            $edit_id     = $id;
            $post_action = $action;
        }
        

        $return = $this->common_model->insert_update_detele('bags_weight_tbl', $data_list, $edit_id, $post_action);
        
        return $return;
    }
    
    function manipulate_prod_record($post=[], $id=0, $action='') {
        $data_list = array(
            'category_id' => $post['category_id'],
            'product_code' => $post['prod_code'],
            'product_name' => $post['prod_name']
        );
        
        $return = $this->common_model->insert_update_detele('products', $data_list, $id, $action, 'Product');
        
        return $return;
    }
    
    function category_results() {
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function category_item_results() {
        $sql = "SELECT * FROM categories WHERE id <> 5";
        $sql .= " ORDER BY category_name ASC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function productBags() {
        $sql = "SELECT * FROM bags_weight_tbl ORDER BY bags_weight ASC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function product_results() {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function category_row_results() {
        $sql = "SELECT * FROM categories ORDER BY `category_name` ASC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function check_item_bags($bags_weight=0) {
        $sql = "SELECT count(*) rows_found FROM bags_weight_tbl bw INNER JOIN sales_detail_voucher sdv ON sdv.category_id = bw.category_id";
        $sql .= " WHERE bw.bags_weight = '{$bags_weight}'";
        
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        
        return ( $results[0]['rows_found'] > 0 ? 1 : 0 );
    }

    public function check_product_bag_id($bags_id=0)
    {
        $row1 = $this->common_model->select_table_row('sales_detail_voucher', 'bags_id', $bags_id);
        $row2 = $this->common_model->select_table_row('proudction_stock_detail', 'bags_id', $bags_id);
        $check_bags_id = 0;

        if ( !empty($row1) && $row1['bags_id'] > 0 ) {
            $check_bags_id = $row1['bags_id'];
        }
        if ( !empty($row2) && $row2['bags_id'] > 0 ) {
            $check_bags_id = $row2['bags_id'];
        }

        return $check_bags_id;
    }

    public function get_product_prices_results()
    {
        $sql = "SELECT pr.id, prod.category_name, weight.bags_weight, pr.price FROM product_prices pr";
        $sql .= " INNER JOIN categories prod ON pr.product_id = prod.id INNER JOIN bags_weight_tbl weight";
        $sql .= " ON pr.bags_id = weight.id ORDER BY prod.category_name ASC, weight.bags_weight ASC, pr.price ASC";
        $query = $this->db->query( $sql );

        return $query->result_array();
    }

    public function product_price_check($product_id=0, $bags_id=0)
    {
        $sql = "SELECT * FROM product_prices WHERE product_id = '{$product_id}'";
        $sql .= " AND bags_id = '{$bags_id}' ORDER by id DESC LIMIT 1";
        return $this->common_model->selectTableRow($sql);
    }
}