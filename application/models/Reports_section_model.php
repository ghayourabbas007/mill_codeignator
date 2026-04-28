<?php
class Reports_section_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function update_order_detail($post=[], $id=0) {
        
        if( $id > 0 ) {
            $data_list = array(
            'total_receivable' => $post['receivable_amount'],
            'received_amount' => $post['received_amount'],
            'remain_amount' => $post['remaining_amount'],
            'issue_status' => $post['issue_status']
            );

            $this->db->update('sales_vouchers', $data_list, array('id' => $id));
        }        
        
        return TRUE;
    }
    
    function customer_payments_detail($c_id=0) {
        $sql = "SELECT sum(`total_amount`) totalAmount, sum(`received_amount`) receivedAmount";
        $sql .= ", (SELECT remain_amount FROM `sales_vouchers` WHERE  `customer_id` = '{$c_id}' ORDER BY `id` DESC LIMIT 1) remainingAmount";
        $sql .= " FROM `sales_vouchers` WHERE  `customer_id` = '{$c_id}'";
        $row = $this->common_model->selectTableRow( $sql );
        
        return $row;
    }
    
    function ordered_customers_results($post=[]) {
        $sql = "SELECT c.`customer_code`, c.`full_name`, sv.`customer_id`, c.`contact_no`, c.`email_address` FROM `customers` c";
        $sql .= " INNER JOIN `sales_vouchers` sv ON c.`id` = sv.`customer_id`";
        
        if( !empty($post['customer_no']) ) {
            $sql .= " AND `customer_code` = '{$post['customer_no']}'";
        }
        if( !empty($post['customer_name']) ) {
            $sql .= " AND `full_name` LIKE '%{$post['customer_name']}%'";
        }
        if( !empty($post['contact_no']) ) {
            $sql .= " AND `contact_no` = '{$post['contact_no']}'";
        }
        if( !empty($post['email_addres']) ) {
            $sql .= " AND `email_address` = '{$post['email_addres']}'";
        }
        
        $sql .= " GROUP BY `customer_id` ORDER BY c.`id` DESC";
        
        $query = $this->db->query($sql);
        $results = $query->result_array();
        
        return $results;
    }
}