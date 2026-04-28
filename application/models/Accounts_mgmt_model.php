<?php
class Accounts_mgmt_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    function saveCustomerKhataDetail($post=[], $id=0, $action='')
    {
        if ( $post['amount_type'] == 'REC' ) {
            $received_amount = $post['rece_remaining'];
            $return_amount   = 0;
        } else {
            $received_amount = 0;
            $return_amount   = $post['rece_remaining'];
        }
        
        $data_list = array(
            'order_id' => $post['order_id'],
            'customer_id' => $post['customer_id'],
            'bank_id' => $post['bank_id'],
            'received_amount' => $received_amount,
            'return_amount' => $return_amount,
            'received_mode' => $post['received_mode'],
            'cheque_no' => $post['cheque_no'],
            'amount_type' => $post['amount_type'],
            'transaction_comments' => $post['transaction_comments'],
            'received_date' => _db_date( $post['received_date'] )
        );

        $returns = $this->common_model->insert_update_detele('customer_khata', $data_list, $id, $action, 'id' ,'Customer Khata');
        return $returns['insert_id'];
    }

    function saveVendorKhataDetail($post=[], $id=0, $action='')
    {
        $data_list = array(
            'order_id' => $post['order_id'],
            'vendor_id' => $post['vendor_id'],
            'bank_id' => $post['bank_id'],
            'paid_amount' => $post['cash_paid'],
            'paid_mode' => $post['paid_mode'],
            'cheque_no' => $post['cheque_no'],
            'transaction_comments' => $post['transaction_comments'],
            'paid_date' => _db_date( $post['paid_date'] )
        );

        $returns = $this->common_model->insert_update_detele('vendor_khata', $data_list, $id, $action, 'id' ,'Vendor Khata');
        return $returns['insert_id'];
    }
    
    function update_order_detail($post=[], $id=0) {
        
        if( $id > 0 ) {
            $data_list = array(
            'total_receivable' => $post['receivable_amount'],
            'received_amount' => $post['received_amount'],
            'remain_amount' => $post['remaining_amount'],
            'previous_balance_status' => 'Updated',
            'issue_status' => $post['issue_status']
            );

            $this->db->update('sales_vouchers', $data_list, array('id' => $id));
            if( $post['rece_remaining'] > 0 ) {
                $this->saveCustomerKhata($post, $id);
            }            
        }        
        
        return true;
    }
    
    function saveCustomerKhata($post=[], $order_id=0) {
        $data_list = array(
            'order_id' => $order_id,
            'customer_id' => $post['customer_id'],
            'order_amount' => $post['receivable_amount'],
            'received_amount' => $post['received_amount'],
            'remaining_amount' => $post['remaining_amount'],
            'remaining_received' => $post['rece_remaining'],
            'received_date' => _db_date( $post['received_date'] ),
        );
        
        $this->db->insert('customer_khata', $data_list);
        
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

    function getCustomerTotalOrderAmount($cid=0, $column_field='total_amount')
    {
        $sql = "SELECT sum($column_field) $column_field FROM `sales_vouchers` WHERE `invoice_type` != 'Previous'";
        if ( $cid > 0 ) {
            $sql .= " AND `customer_id` = '{$cid}'";
        }
        
        $row = $this->common_model->selectTableRow($sql);
        return (!empty($row) ? $row[$column_field] : 0);
    }

    function getCustomerKhataTotalReceivedAmount($cid=0, $db_field_name='received_amount')
    {
        $sql = "SELECT sum($db_field_name) $db_field_name FROM `customer_khata` WHERE 1 = 1";
        if ( $cid > 0 ) {
            $sql .= " AND `customer_id` = '{$cid}'";
            $sql .= " GROUP BY `customer_id`";
        }
        $row = $this->common_model->selectTableRow($sql);
        return (!empty($row) ? $row[$db_field_name] : 0);
    }

    // public function total_amount_received_remaining($customer_id=0)
    // {
    //     $sql = "SELECT sum(total_receivable) total_receivable, sum(received_amount) received_amount";
    //     $sql .= " FROM `sales_vouchers` WHERE `customer_id` = '{$customer_id}' GROUP BY `customer_id`";
    //     $row = $this->common_model->selectTableRow($sql);
    //     if ( !empty($row) ) {
    //         $data['total_order_amount']  = $row['total_receivable'];
    //         $data['total_cash_received'] = $row['received_amount'];
    //     } else {
    //         $data['total_order_amount']  = 0;
    //         $data['total_cash_received'] = 0;
    //     }
    //     return $data;
    // }

    public function getTodayTotalSales($result_type='today')
    {
        $toDate = date('Y-m-d');
        $sql = "SELECT sum(total_amount) total_sales FROM `sales_vouchers` WHERE 1 = 1";

        if ( $result_type == 'today' ) {
            $sql .= " AND sales_date = '{$toDate}'";
        }
        if ( $result_type == 'monthly' ) {
            $current_month = date('Y-m');
            $sql .= " AND sales_date LIKE '%{$current_month}%'";
        }

        $row = $this->common_model->selectTableRow($sql);
        return (!empty($row) ? $row['total_sales'] : 0);
    }

    public function customerPreviousBalanceReceivable()
    {
        $sql = "SELECT sum(previous_balance) previous_balance FROM `customers`";
        $row = $this->common_model->selectTableRow($sql);
        return (!empty($row) ? $row['previous_balance'] : 0);
    }

    public function getOrderAmountsDetail()
    {
        $total_order_amount   = $this->getCustomerTotalOrderAmount();
        $customer_pre_balance = $this->customerPreviousBalanceReceivable();
        $order_cash_received = $this->getCustomerTotalOrderAmount(0, 'received_amount');
        $customer_khata_received = $this->getCustomerKhataTotalReceivedAmount();
        $ret['total_cash_receivable'] = $total_order_amount + $customer_pre_balance;
        //$ret['total_cash_received'] = $order_cash_received + $customer_khata_received;
        $ret['total_cash_received'] = $customer_khata_received;
        $ret['total_receivable_remaining'] = $ret['total_cash_receivable'] - $ret['total_cash_received'];

        return $ret;
    }
}