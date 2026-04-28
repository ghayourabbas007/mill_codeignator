<?php
class Sales_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('sales_voucher_libs');
    }
    
    function manipulate_svoucher_record($post=[], $id=0, $action='', $p_detail_id=0) {
//        $total_amount = ( !empty($post['net_total_amount']) ? $post['net_total_amount'] : $post['net_total'] );
//        $receivable_amount = ( !empty($post['net_payable_amt']) ? $post['net_payable_amt'] : $post['net_total'] );
//        $received_amount = ( !empty($post['received_amount']) ? $post['received_amount'] : $post['net_total'] );
        //$max_id = $this->common_model->set_table_max_id('sales_vouchers');
        $inv_numb = $post['order_no']; //sales_invoice_n($max_id); /// common_function helper
        
        $data_list = array(
            'invoice_numb' => $inv_numb,
            'total_amount' => $post['net_disc'],
            'net_discount' => $post['net_disc'],
            'net_disc_amount' => $post['net_p_amount'],
            'service_charges' => $post['service_charges'],
            'receivable_amount' => $receivable_amount,
            'received_amount' => $received_amount,
            'remain_amount' => $post['remaining_amount'],
            'sales_status' => 'Y',
            'sales_date' => _db_date($post['sales_date'])
        );
        
        $sales_detail = array(
            'customer_id' => $post['customer_id'],
            'category_id' => $post['item_cate'],
            'sales_qty' => $post['sales_qty'],
            'price_per_kg' => $post['price_pkg'],
            'discount' => $post['disc_percent'],
            'total_amount' => $post['total_pprice'],
            'receivable_amount' => $post['net_total']
        );
        
        if( empty($action) || ( $p_detail_id == 0 && empty($post['save_voucher']) ) ) {
            if( $id == 0 ) {
                $this->db->insert('sales_vouchers', $data_list);
                $s_id = $this->db->insert_id();            
            } else {
                $s_id = $id;
            }            
            $this->db->insert('sales_detail_voucher', array_merge( $sales_detail, array( 'voucher_id' => $s_id ) )); 
            $returns['p_id'] = $s_id;
            $returns['action'] = 'added';
        } else {
            
            if( !empty($post['customer_id']) ) {
                $this->db->update('sales_detail_voucher', $sales_detail, array('id' => $p_detail_id));
                 $returns['action'] = 'edited';
            } else {                
                $returns['action'] = 'saved';
            }         
            $returns['p_id'] = $id;
        }
        if( $id > 0 ) {
            $sv_data_list = $this->sales_voucher_libs->sales_voucher_update_fields($id, $post['net_total'], $received_amount, $post);
            //print_ar($sv_data_list);
            $this->db->update('sales_vouchers', $sv_data_list, array('id' => $id));
        }
        
        $this->common_model->maintain_wheat_stock($post['sales_qty']);
        
        return $returns;
    }
    
    function cateItemResults() {
        $sql = "SELECT * FROM categories WHERE `id` != '5' ORDER BY `category_name`";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function s_vdetail_results($v_id=0) {
        $sql = "SELECT * FROM sales_detail_voucher WHERE voucher_id = '{$v_id}' ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function s_voucher_results() {
        $sql = "SELECT * FROM sales_vouchers ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function sv_total_price($v_id=0) {
        $sql = "SELECT sum(receivable_amount) sv_total_price FROM sales_detail_voucher WHERE voucher_id = '{$v_id}'";
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        
        return $results[0]['sv_total_price'];
    }
    
    function sum_cols_value($column_name='sales_qty', $v_id=0) {
        $sql = "SELECT sum($column_name) totalValue FROM sales_detail_voucher WHERE voucher_id = '{$v_id}'";
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        
        return $results[0]['totalValue'];
    }
    
    function salesInvNo() {
        $sql = "SELECT max(id) + 1 max_no FROM sales_vouchers LIMIT 1";
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        $invoiceNo = sales_invoice_n( $results[0]['max_no'] ); // common_function helper
        
        return $invoiceNo;
    }
    
    function customer_option_list($id=0) {
        $sql = "SELECT id, customer_code, full_name FROM customers ORDER BY full_name ASC";
        $query = $this->db->query($sql);
        $results = $query->result_array();
        $option_view = '';
        
        if(count($results) > 0 ) {
            foreach( $results as $rows ) {
                $full_name = $rows['full_name'] . ' - ' . $rows['customer_code'];
                $option_view .= '<option value="'.$rows['id'].'" '.isSelected($rows['id'], $id).'>'.$full_name.'</option>';
            }
        }
        return $option_view;
    }
}