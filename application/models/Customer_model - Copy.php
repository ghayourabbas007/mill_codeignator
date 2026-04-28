<?php
class Customer_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function manipulate_customer_record($post=[], $id=0, $action='', $lastID='') {
        $data_list = array(
            'customer_code' => $post['customer_code'],
            'full_name' => $post['full_name'],
            'email_address' => $post['email_address'],
            'contact_no' => $post['contact_no'],
            'gender' => $post['cust_gender'],
            'province' => $post['cust_province'],
            'city_name' => $post['city_name'],
            'resident_address' => $post['resident_address'],
            'previous_balance' => $post['previous_balance'],
            'notes_message' => $post['customer_notes']
        );
        
        $data_list['customer_code'] = $post['customer_code'];
        $data_list['full_name'] = $post['full_name'];
        $data_list['email_address'] = $post['email_address'];
        $data_list['contact_no'] = $post['contact_no'];
        $data_list['gender'] = $post['cust_gender'];
        $data_list['province'] = $post['cust_province'];
        $data_list['city_name'] = $post['city_name'];
        $data_list['resident_address'] = $post['resident_address'];
        if( !empty($post['previous_balance']) ) {
            $data_list['previous_balance'] = $post['previous_balance'];
        }        
        $data_list['notes_message'] = $post['customer_notes'];
        
        $return = $this->common_model->insert_update_detele('customers', $data_list, $id, $action, 'Customer');
        
        $this->savePreviousBalance($return, $post['previous_balance'], $post['customer_id']);
        
        return $return;
    }
    
    function savePreviousBalance($customer_id=0, $receiveable_amount=0, $id=0) {
    	$toDate = date('Y-m-d');
    	
		$data_list = array(
            'customer_id' => $customer_id,
            'total_amount' =>$receiveable_amount,
            'previous_receivable' =>$receiveable_amount,
            'total_receivable' => $receiveable_amount,
            'remain_amount' => $receiveable_amount,
            'description' => 'Previous balance that is added during customer addition',
            'invoice_type' => 'Previous',
            'add_date' => $toDate
        );
        
        $data_list1 = array( 'invoice_numb' =>time() );
        $data_list2 = array_merge( $data_list, $data_list1 );
        
        if( $id == 0 ) {
			$this->db->insert('sales_vouchers', $data_list2);
        	$voucher_id = $this->db->insert_id();
		} else {
			$sql = "SELECT id FROM sales_vouchers WHERE customer_id = '{$customer_id}' AND invoice_type = 'Previous' ORDER BY id DESC LIMIT 1";
			$row = $this->common_model->selectTableRow($sql);
			$voucher_id = $row['id'];
			
			$this->db->update( 'sales_vouchers', $data_list, array('id' => $voucher_id, 'invoice_type' => 'Previous' ) );
		}
        
        
        $sales_detail = array(
        		'voucher_id' => $voucher_id,
        		'total_amount' => $receiveable_amount,
        		'receivable_amount' => $receiveable_amount,
        		'add_date' => $toDate
        	);
        	
        	if( $id == 0 ) {
        		$this->db->insert('sales_detail_voucher', $sales_detail);
        	} else {
				$this->db->update('sales_detail_voucher', array('voucher_id' => $voucher_id ));
			}
        	
	}
    
    function customer_results() {
        $sql = "SELECT * FROM customers WHERE 1 = 1";        
        $sql .= " ORDER BY id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function customer_rec_check($id=0) {
        $sql = "SELECT count(*) rows_found FROM sales_vouchers sv INNER JOIN customers c ON sv.customer_id = c.id WHERE c.id = '{$id}' LIMIT 1";
        $rowcheck = $this->common_model->table_rec_check( $sql );
        
        return $rowcheck;
    }
    
    function customer_remain_amount($id='') {
        $sql = "SELECT `remain_amount` FROM sales_vouchers WHERE `customer_id` = '{$id}' ORDER BY id DESC LIMIT 1";
        //$sql = "SELECT sum(`remain_amount`) remaining_amount FROM sales_vouchers WHERE `customer_id` = '{$id}'";
        $row = $this->common_model->selectTableRow( $sql );
        
        return ( $row['remain_amount'] > 0 ? $row['remain_amount'] : 0 );
    }
    
    function prevBalanceCheck($id=0) {
		$sql = "SELECT previous_balance_status AS prevBalanceStatus FROM sales_vouchers WHERE customer_id = '{$id}'";
		$sql .= " AND invoice_type = 'Previous'";
		$rowcheck = $this->common_model->selectTableRow( $sql );
		
		return $rowcheck['prevBalanceStatus'];
	}
}