<?php
class Customer_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();        
        $this->load->model('accounts_mgmt_model', 'account_model');
    }
    
    function manipulate_customer_record($post=[], $id=0, $action='', $lastID='') {
                
        $data_list['customer_code'] = $post['customer_code'];
        $data_list['full_name'] = $post['full_name'];
        $data_list['email_address'] = $post['email_address'];
        $data_list['contact_no'] = $post['contact_no'];
        $data_list['gender'] = $post['cust_gender'];
        $data_list['province'] = $post['cust_province'];
        $data_list['city_name'] = $post['city_name'];
        $data_list['prev_order_date'] = _db_date( $post['prev_order_date'] );
        $data_list['resident_address'] = $post['resident_address'];
        if( !empty($post['previous_balance']) ) {
            $data_list['previous_balance'] = $post['previous_balance'];
        }        
        $data_list['notes_message'] = $post['customer_notes'];
        
        $return = $this->common_model->insert_update_detele('customers', $data_list, $id, $action, 'id', 'Customer');
        
        // if( $post['previous_balance'] > 0 ) {
        //     $this->savePreviousBalance($return['insert_id'], $post, $post['customer_id']);
        // }        
        
        return $return;
    }
    
 //    function savePreviousBalance($customer_id=0, $post=0, $id=0) {
 //    	$toDate = date('Y-m-d'); 
 //        $receiveable_amount = $post['previous_balance'];
 //        $prev_order_date = _db_date($post['prev_order_date']);
 //        $data_list['customer_id'] = $customer_id;
 //        if( $receiveable_amount > 0 ) {
 //            $data_list['total_amount'] = $receiveable_amount;
 //            $data_list['previous_receivable'] = $receiveable_amount;
 //            $data_list['total_receivable'] = $receiveable_amount;
 //            $data_list['remain_amount'] = $receiveable_amount;
 //        }        
 //        $data_list['description'] = 'Previous balance that is added during customer addition';
 //        $data_list['invoice_type'] = 'Previous';
 //        $data_list['add_date'] = $toDate;
 //        $data_list['sales_date'] = $prev_order_date;
        
 //        $data_list1 = array( 'invoice_numb' =>time() );
 //        $data_list2 = array_merge( $data_list, $data_list1 );
 //        $sql = "SELECT id FROM sales_vouchers WHERE customer_id = '{$customer_id}' AND invoice_type = 'Previous' ORDER BY id DESC LIMIT 1";
 //        $row = $this->common_model->selectTableRow($sql);
 //        $voucher_id = $row['id'];
                
 //        if( $voucher_id == 0 ) {
 //            $this->db->insert('sales_vouchers', $data_list2);
 //            $voucher_id = $this->db->insert_id();
 //        } else {
 //            $this->db->update( 'sales_vouchers', $data_list, array('id' => $voucher_id, 'invoice_type' => 'Previous' ) );
 //        }
        
 //        $sales_detail['voucher_id'] = $voucher_id;
 //        if( $receiveable_amount > 0 ) {
 //            $sales_detail['total_amount'] = $receiveable_amount;
 //            $sales_detail['receivable_amount'] = $receiveable_amount;
 //        }        
 //        $sales_detail['add_date'] = $toDate;
        	
 //            if( $voucher_id == 0 ) {
 //                $this->db->insert('sales_detail_voucher', $sales_detail);
 //            } else {
 //                $this->db->update('sales_detail_voucher', $sales_detail, array('voucher_id' => $voucher_id ));
 //            }   	
	// }
    
    function customer_results() {
        $sql = "SELECT * FROM customers WHERE 1 = 1";        
        $sql .= " ORDER BY full_name ASC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function customer_rec_check($id=0) {
        $sql = "SELECT count(*) rows_found FROM sales_vouchers sv INNER JOIN customers c ON sv.customer_id = c.id WHERE c.id = '{$id}' LIMIT 1";
        $rowcheck = $this->common_model->table_rec_check( $sql );
        
        return $rowcheck;
    }
    
    function customer_remain_amount($id='') {
        $balace = $this->getCustomerBalanceDetail($id);        
        return $balace['total_cash_remaining'];
    }

    public function getCustomerBalanceDetail($id=0)
    {
        $row = $this->common_model->select_table_row('customers', 'id', $id);

        if ( !empty($row) ) {
            $total_order_amount   = $this->account_model->getCustomerTotalOrderAmount($id);
            $order_cash_received  = $this->account_model->getCustomerTotalOrderAmount($id, 'received_amount');
            $customer_khata_rec   = $this->account_model->getCustomerKhataTotalReceivedAmount($id);
            $ret['net_total_receivable'] = $total_order_amount + $row['previous_balance'];
            $ret['total_cash_received']  = $order_cash_received + $customer_khata_rec;
            $ret['total_cash_remaining'] = $ret['net_total_receivable'] - $ret['total_cash_received'];
        } else {
            $ret['net_total_receivable'] = 0;
            $ret['total_cash_received']  = 0;
            $ret['total_cash_remaining'] = 0;
        }

        return $ret;        
    }
    
    function prevBalanceCheck($id=0) {
		$sql = "SELECT previous_balance_status AS prevBalanceStatus FROM sales_vouchers WHERE customer_id = '{$id}'";
		$sql .= " AND invoice_type = 'Previous'";
		$rowcheck = $this->common_model->selectTableRow( $sql );
		
		return $rowcheck['prevBalanceStatus'];
	}

    function getCustomerKhataResults($cid=0, $order_id=0)
    {
        $sql = "SELECT * FROM customer_khata WHERE customer_id = '{$cid}'";
        if ( $order_id > 0 ) {
            $sql .= " AND order_id = '{$order_id}'";
        }
        $sql .= " ORDER BY id ASC";
        
        return $this->db->query($sql)->result_array();
    }

    public function getCustomerRemainingBalance($customer_id=0)
    {
        $sql = "SELECT sum(total_amount) total_amount FROM `sales_vouchers`";
        $sql .= " WHERE `customer_id` = '{$customer_id}' GROUP BY customer_id";
        $order = $this->common_model->selectTableRow($sql);

        $sql2 = "SELECT sum(received_amount) received_amount, sum(return_amount) return_amount FROM `customer_khata`";
        $sql2 .= " WHERE `customer_id` = '{$customer_id}' GROUP BY customer_id";
        $rec = $this->common_model->selectTableRow($sql2);

        $total_order = ((!empty($order) && $order['total_amount']) > 0 ? $order['total_amount'] : 0);

        if ( !empty($rec) ) {
            $total_received = ($rec['received_amount'] > 0 ? $rec['received_amount'] : 0);
            $total_return   = ($rec['return_amount'] > 0 ? $rec['return_amount'] : 0);
        } else {
            $total_received = 0;
            $total_return = 0;
        }

        return (($total_order + $total_return) - $total_received);
    }
}