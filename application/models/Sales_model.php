<?php
class Sales_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('sales_voucher_libs');
        $this->load->model('customer_khata_model', 'khata_model');
    }
    
    function manipulate_svoucher_record($post=[], $id=0, $action='') {
        $totalAmount = $post['order_total_amount'];
        $total_receivable = $totalAmount; //$totalAmount + $post['previous_balance'];
        $inv_numb = $post['order_no']; //sales_invoice_n($max_id); /// common_function helper
        
        $dataList = array(
            'customer_id' => $post['customer_id'],
            'invoice_numb' => $inv_numb,
            'total_amount' => $totalAmount,
            'net_discount' => 0,
            'net_disc_amount' => 0,
            'service_charges' => 0,
            'total_receivable' => $total_receivable,
            'received_amount' => $post['received_amount'],
            'remain_amount' => ($total_receivable - $post['received_amount']),
            'previous_receivable' => $post['previous_balance'],
            'sales_status' => 'Y',
            'sales_date' => _db_date($post['sales_date'])
        );

        if ( $action == 'edit' ) {
            $data_list = $dataList;
        } else {
            $data_list = array_merge($dataList, ['add_date' => date('Y-m-d H:i:s')]);
        }
        
        
            if( $id == 0 ) {
                $this->db->insert('sales_vouchers', $data_list);
                $s_id = $this->db->insert_id();
                $actionType = 'added';
            } else {
                $this->db->query("DELETE FROM sales_detail_voucher WHERE voucher_id = '{$id}'");
                $this->db->update('sales_vouchers', $data_list, array('id' => $id));
                $s_id = $id;
                $actionType = 'edited';
            }
        
            if( $post['previous_balance'] > 0 ) {
                $balance_update = "UPDATE `sales_vouchers` SET `previous_remaining` = `remain_amount`, `remain_amount` = 0";
                $balance_update .= " WHERE `customer_id` = '{$post['customer_id']}' AND `id` < '{$s_id}' AND `remain_amount` > 0";
                $balance_update .= " ORDER BY `id` DESC LIMIT 1";
                $this->db->query( $balance_update );
            }
        
        
        if ( !empty($total_receivable) ) { //print_ar($customer_khata);
            $khata_id = $this->khata_model->getCustomerKhataID($s_id, $actionType);
            $customer_khata = $this->customerKhataDataFields($s_id, $post);
            $this->account_model->saveCustomerKhataDetail($customer_khata, $khata_id, $action);
        }        

        $item_id_rows = $post['item_id'];
        $i = 0;
        $sales_detail = array();
        
        if ( !empty($item_id_rows) ) {
            foreach( $item_id_rows as $id_value ) {
                $price_pbag = $post['price_pbag'][$i];
                
                if( !empty($price_pbag) && $id_value > 0 && $post['bags_qty'][$i] > 0 && $post['price_pbag'][$i] > 0 ) {
                    $sales_detail[] = array(
                        'voucher_id' => $s_id,
                        'category_id' => $id_value,
                        'bags_id' => $post['bags_id'][$i],
                        'price_per_bag' => $post['price_pbag'][$i],
                        'sales_qty' => $post['bags_qty'][$i],
                        'total_amount' => $post['total_price'][$i],
                        'receivable_amount' => $post['total_price'][$i],
                        'add_date' => date('Y-m-d')
                    );
                } 
                $i++;
            }
        }
        
        if( count($sales_detail) > 0 ) {
            $this->db->query("DELETE FROM sales_detail_voucher WHERE voucher_id = '{$id}'");
            foreach( $sales_detail as $salesDeatil ) {
                $this->db->insert('sales_detail_voucher', $salesDeatil);
            }
        }
        
        //$this->common_model->maintain_wheat_stock($post['sales_qty']);
        $returns['id'] = $s_id;
        $returns['action'] = $actionType;
        
        return $returns;
    }

    public function customerKhataDataFields($s_id=0, $post=[])
    {
        $customer_khata['order_id']             = $s_id;
        $customer_khata['customer_id']          = $post['customer_id'];
        $customer_khata['bank_id']              = 0;
        $customer_khata['rece_remaining']       = $post['received_amount'];
        $customer_khata['received_mode']        = 'RC';
        $customer_khata['cheque_no']            = 0;
        $customer_khata['amount_type']          = $post['amount_type'];
        $customer_khata['transaction_comments'] = 'Khata added during new order';
        $customer_khata['received_date']        = _db_date($post['sales_date']);

        return $customer_khata;
    }

    public function get_sales_detail_vouchers_editrow($sales_id=0)
    {
        $sql = "SELECT * FROM `sales_detail_voucher` WHERE `voucher_id` = '{$sales_id}'";
        return $this->db->query($sql)->result_array();
    }
    
    function cateItemResults() {
        $sql = "SELECT * FROM categories WHERE `id` != '5' ORDER BY `category_name`";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function itemBagsResults($c_id=0) {
        $sql = "SELECT * FROM bags_weight_tbl WHERE `category_id` = '{$c_id}' ORDER BY `bags_weight`";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function s_vdetail_results($v_id=0) {
        $sql = "SELECT v.*, bags.bags_weight FROM sales_detail_voucher v INNER JOIN bags_weight_tbl bags";
        $sql .= " ON v.bags_id = bags.id WHERE v.voucher_id = '{$v_id}' ORDER BY v.voucher_id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function sales_items_result() {
        $sql = "SELECT c.category_name, count(*) total_count FROM categories c INNER JOIN bags_weight_tbl bw ON c.id = bw.category_id";
        $sql .= " WHERE c.id != 5 GROUP BY bw.category_id ORDER by c.category_name ASC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function sales_items_weight() {
        $sql = "SELECT bw.category_id, bw.bags_weight FROM categories c INNER JOIN bags_weight_tbl bw ON c.id = bw.category_id";
        $sql .= " WHERE c.id != 5 ORDER by c.category_name ASC, bw.bags_weight";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function salesVoucherResults($id=0) {
        $toDate = date('Y-m-d');
        
        $sql = "SELECT * FROM sales_vouchers WHERE 1=1";
        
        if( $id > 0 ) {
            $sql .= " AND `id` = '{$id}'";
        } else{
            $sql .= " AND `add_date` LIKE '%{$toDate}%'";
        }
        
        $sql .= " ORDER BY id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function s_voucher_results($order_id=0) {
        $sql = "SELECT * FROM sales_vouchers WHERE 1 = 1";
        if ( $order_id > 0 ) {
            $sql .= " AND id = '{$order_id}'";
        }

        $sql .= " ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function new_order_search_results($post=[], $c_id=0, $today='', $id=0) {
        $customer_id = (!empty($id) ? $id : $c_id);
        $sql = "SELECT sv.* FROM `sales_vouchers` sv INNER JOIN `sales_detail_voucher` dt ON sv.id = dt.voucher_id WHERE 1 = 1";
        
        if( !empty($post['order_no']) ) {
            $sql .= " AND sv.`invoice_numb` = '{$post['order_no']}'";
        }
        if( !empty($post['customer_name']) ) {
            $sql .= " AND sv.`customer_id` IN (SELECT `id` FROM `customers` WHERE `full_name` LIKE '%{$post['customer_name']}%')";
        }
        if( !empty($post['date_from']) ) {
            $date_from = _db_date( $post['date_from'] );
            $sql .= " AND sv.`sales_date` >= '{$date_from}'";
        }
        if( !empty($post['date_to']) ) {
            $date_to = _db_date( $post['date_to'] );
            $sql .= " AND sv.`sales_date` <= '{$date_to}'";
        }
        
        if( !empty($customer_id) ) {
            $sql .= " AND sv.`customer_id` = '{$customer_id}'";
        }
        if( !empty($today) ) {
            $current_month = date('Y-m');
            if ( $today == 'monthly' ) {
                $sql .= " AND sv.sales_date LIKE '%{$current_month}%'";
            } else {
                $sql .= " AND sv.`sales_date` = '{$today}'";
            }
        }
        
        $sql .= " GROUP BY dt.voucher_id ORDER BY sv.`id` ASC"; //echo $sql; exit;
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    } 
    
    function getCustomerKahataResult($c_id=0, $order_id=0) {
        $sql = "SELECT * FROM `customer_khata` WHERE `order_id` = '{$order_id}' AND `customer_id` = '{$c_id}' ORDER BY `id`";
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        
        return $results;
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
    function sales_detail_row($item_id=0, $order_id=0) {
        $sql = "SELECT * FROM sales_detail_voucher WHERE `category_id` = '{$item_id}' AND `voucher_id` = '{$order_id}'";
        $results = $this->common_model->selectTableRow($sql);
        if( !empty($results) ) {
            $data['category_id'] = $results['category_id'];
            $data['bags_weight'] = $results['bags_weight'];
            $data['price_per_bag'] = $results['price_per_bag'];
            $data['sales_qty'] = $results['sales_qty'];
            $data['total_amount'] = $results['total_amount'];
        } else {
            $data['category_id'] = '';
            $data['bags_weight'] = '';
            $data['price_per_bag'] = '';
            $data['sales_qty'] = '';
            $data['total_amount'] = '';
        }
        return $data;
    }
    
    function get_product_results() {
        $sql = "SELECT id, category_name FROM `categories` ORDER BY category_name ASC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }

    function setItemResults() {
        $sql = "SELECT c.id item_id, c.category_name item_name FROM `categories` c INNER JOIN bags_weight_tbl bw";
        $sql .= " ON c.id = bw.category_id group by c.id ORDER BY category_name";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
   function setBagsResutls() {
    $sql = "SELECT MIN(id) AS id, `bags_weight` 
            FROM `bags_weight_tbl` 
            GROUP BY `bags_weight` 
            ORDER BY `bags_weight`";
    
    $query = $this->db->query($sql);
    return $query->result_array();
}

    
    function updateOrderStatus($id=0, $status='No') {
        $this->db->query("UPDATE `sales_vouchers` set `issue_status` = '{$status}' WHERE `id` = '{$id}'");
    }

    function getCustomerSalesVouchers($customer_id=0)
    {
        $sql = "SELECT * FROM `sales_vouchers` WHERE `customer_id` = '{$customer_id}' ORDER BY id ASC";
        return $this->db->query($sql)->result_array();
    }

    public function getOrderInvoiceNo($order_id=0)
    {
        $invoice_no = '';
        if ( $order_id > 0 ) {
            $row = $this->common_model->select_table_row('sales_vouchers', 'id', $order_id);
            $invoice_no = (!empty($row) ? $row['invoice_numb'] : '');
        }

        return $invoice_no;
    }
}