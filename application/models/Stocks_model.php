<?php
class Stocks_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function sales_stock_results() {
        $sql = "SELECT ct.category_name cate_name, sum(ms.total_weight) total_stock FROM maintain_stock ms INNER JOIN categories ct ON ms.category_id = ct.id  GROUP BY ms.category_id ORDER BY ct.category_name ASC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function product_results() {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
}