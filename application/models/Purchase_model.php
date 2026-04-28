<?php
class Purchase_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function manipulate_pvoucher_record($post=[], $id=0, $action='', $p_detail_id=0) {
        $total_amount = ( !empty($post['net_total_amount']) ? $post['net_total_amount'] : $post['net_total'] );
        $payable_amount = ( !empty($post['net_payable_amt']) ? $post['net_payable_amt'] : $post['net_total'] );
        $paid_amount = ( !empty($post['paid_amount']) ? $post['paid_amount'] : $post['net_total'] );
        $max_id = $this->common_model->set_table_max_id('purchase_vouchers');
        $inv_numb = purchase_invoice_n($max_id); /// common_function helper
        $vehicle_id = $this->save_vendor_vehicle($post['vendor_id'], $post['vehicle_no']);
        
        $data_list = array(
            'invoice_numb' => $inv_numb,
            'total_amount' => $total_amount,
            'net_discount' => $post['net_disc'],
            'net_disc_amount' => $post['net_p_amount'],
            'service_charges' => $post['service_charges'],
            'payable_amount' => $payable_amount,
            'paid_amount' => $paid_amount,
            'remain_amount' => $post['remaining_amount'],
            'purchase_status' => 'Y',
            'purchase_date' => _db_date($post['purchase_date'])
        );
        
        $purchase_detail = array(
            'vendor_id' => $post['vendor_id'],
            'category_id' => $post['item_cate'],
            'vehicle_id' => $vehicle_id,
            'bag_weight' => $post['bags_weight'],
            'purchased_qty' => $post['bags_qty'],
            'price_per_kg' => $post['price_pkg'],
            'price_per_bag' => $post['price_pbag'],
            'discount' => $post['disc_amount'],
            'total_amount' => $post['total_amount'],
            'payable_amount' => $post['net_total'],
            'purchaseDate' => $post['purchaseDate'],
            'purchase_time' => $post['purchaseTime']
        );
        
        if( empty($action) || ( $p_detail_id == 0 && empty($post['save_voucher']) ) ) {
            if( $id == 0 ) {
                $this->db->insert('purchase_vouchers', $data_list);
                $p_id = $this->db->insert_id();            
            } else {
                $p_id = $id;
            }            
            $this->db->insert('purchase_detail_voucher', array_merge( $purchase_detail, array( 'voucher_id' => $p_id ) )); 
            $returns['p_id'] = $p_id;
            $returns['action'] = 'added';
        } else {
            $this->db->update('purchase_vouchers', $data_list, array('id' => $id));
            
            if( !empty($post['vendor_id']) ) {
                $this->db->update('purchase_detail_voucher', $purchase_detail, array('id' => $p_detail_id));
                 $returns['action'] = 'edited';
            } else {                
                $returns['action'] = 'saved';
            }         
            $returns['p_id'] = $id;
        }
        
        $this->common_model->maintain_wheat_stock($post['purchase_qty']);
        
        return $returns;
    }
    
    function p_vdetail_results($v_id=0) {
        $sql = "SELECT * FROM purchase_detail_voucher WHERE voucher_id = '{$v_id}' ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function p_voucher_results() {
        $sql = "SELECT * FROM purchase_vouchers ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function pv_total_price($v_id=0) {
        $sql = "SELECT sum(payable_amount) pv_total_price FROM purchase_detail_voucher WHERE voucher_id = '{$v_id}'";
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        
        return $results[0]['pv_total_price'];
    }
    
    function sum_cols_value($column_name='purchased_qty', $v_id=0) {
        $sql = "SELECT sum($column_name) totalValue FROM purchase_detail_voucher WHERE voucher_id = '{$v_id}'";
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        
        return $results[0]['totalValue'];
    }
    
    function save_vendor_vehicle($vendor_id=0, $vehicleNo='') {
        $vehicle_id = 0;
        if( $vendor_id > 0 && !empty($vehicleNo) ) {
            $veh_id = $this->select_vehicle_id($vendor_id, $vehicleNo);
        
            if( empty($veh_id) ) {
                $this->db->query("INSERT INTO `vendors_vehicles` (`vendor_id`, `vehicle_no`) VALUES ('{$vendor_id}', '{$vehicleNo}')");
                $vehicle_id = $this->db->insert_id();
            } else {
                $vehicle_id = $veh_id;
            }
        } 
        return $vehicle_id;
    }
    
    function getVehicleResult($vehicle_no='', $v_id=0) {
        $results = array();
        
        if( !empty($vehicle_no) ) {
            $sql = "SELECT * FROM `vendors_vehicles` WHERE 1 = 1";
            $sql .= " AND `vehicle_no` LIKE '%".  trim($vehicle_no) ."%'";
            
            if( !empty($v_id) ) {
                $sql .= " AND `vendor_id` = '{$v_id}'";
            }
            //echo $sql;
            $query = $this->db->query( $sql );
            $results = $query->result_array();
        }
        
        return $results;
    }
    
    function select_vehicle_id($vendor_id=0, $v_no=0) {
        $results = array();
        if( $vendor_id > 0 && !empty($v_no) ) {
            $sql = "SELECT `id` FROM `vendors_vehicles` WHERE `vendor_id` = '{$vendor_id}' AND `vehicle_no` = '{$v_no}'";
            $query = $this->db->query($sql);
            $results = $query->result_array();    
        } 
        
        return ( !empty($results) ? $results[0]['id'] : 0 );
    }
    
    function verndor_option_list($id=0) {
        $sql = "SELECT id, vendor_code, full_name FROM vendors_record ORDER BY full_name ASC";
        $query = $this->db->query($sql);
        $results = $query->result_array();
        $option_view = '';
        
        if(count($results) > 0 ) {
            foreach( $results as $rows ) {
                $vendor_name = $rows['full_name'] . ' - ' . $rows['vendor_code'];
                $option_view .= '<option value="'.$rows['id'].'" '.isSelected($rows['id'], $id).'>'.$vendor_name.'</option>';
            }
        }
        return $option_view;
    }
}