<?php
class Common_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    function insert_update_detele($tableName='', $data_list=[], $id=0, $action='', $pkdid='id',  $msg='Product') {
        
        if( $id == 0  ) {
            $this->db->insert($tableName, $data_list);
            $insert_id = $this->db->insert_id();
            $message = $msg . ' has added successfully!';
        } else {
            if( $action == 'delete' ) {
                $message = 'deleted';
                $this->db->query("DELETE FROM $tableName WHERE `$pkdid` = '{$id}'");
            } else {
                $this->db->update( $tableName, $data_list, array($pkdid => $id) );
                $message = $msg . ' has updated successfully!';
                $insert_id = $id;
            }
        }
        
        $returns['message'] = $message;
        $returns['insert_id'] = $insert_id;

        return $returns;
    }
    
    function select_table_row($tableName='', $pk_id='id', $id=0) {
        $sql = "SELECT * FROM $tableName WHERE $pk_id = '{$id}'";
        $query = $this->db->query($sql);
        $row = $query->row();
        
        return (array) $row;
    }
    
    function select_table_results($tableName='', $pk_id='id', $id=0) {
        $sql = "SELECT * FROM $tableName WHERE $pk_id = '{$id}'";
        $query = $this->db->query($sql);
        $result = $query->result_array();
        
        return $result;
    }
    
    function selectTableRow($sql='') {
        $query = $this->db->query($sql);
        $row = $query->result_array();
        
        return ( isset($row[0]) ? $row[0] : array() );
    }
    
    function select_table_field($tableName='', $field_name='id', $id=0, $pk_id='id') {
        $sql = "SELECT * FROM $tableName WHERE $pk_id = '{$id}'";
        $query = $this->db->query($sql);
        $row = $query->result_array();
        
        return $row[0][$field_name];
    }
    
    function delete_table_row($tableName='', $pk_id='id', $id=0) {
        $query = $this->db->query("DELETE FROM $tableName WHERE $pk_id = '{$id}'");
        try {
            if( !$query ) {
                throw new Exception('notdel');
            } else {
                $message = 'deleted';
            }
        } 
        catch (Exception $ex) {
            $message = $ex->getMessage();
        }
        //echo $message; exit;
        return $message;
    }
    
    function options_list($tableName='', $pk_id='', $fieldName='', $sort='ASC', $id_value=0, $sort_field='') {
        $sortField = ( !empty($sort_field) ? $sort_field : $fieldName );
        $sql = "SELECT $pk_id, $fieldName FROM $tableName ORDER BY $sortField $sort";
        $query = $this->db->query($sql);
        $results = $query->result_array();
        $option_view = '';
        
        if(count($results) > 0 ) {
            foreach( $results as $rows ) {
                $option_view .= '<option value="'.$rows[$pk_id].'" '.isSelected($rows[$pk_id], $id_value).'>'.$rows[$fieldName].'</option>';
            }
        }
        return $option_view;
    }
    
    function table_max_id($table='vendors_record', $pkid='id', $prefix='VD', $start=263) {
        $max_id = $this->set_table_max_id( $table, $pkid );
        
        return $prefix.'-'.date('Y').( $max_id + $start );
    }
    
    function set_table_max_id($table='vendors_record', $pkid='id') {
        $sql = "SELECT max($pkid)+1 max_id FROM $table LIMIT 1";
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        $max_id = ( !empty($results[0]['max_id']) ? $results[0]['max_id'] : 1 );        
        return $max_id;
    }
    
    function revert_wheat_stock($id=0) {
        $row = $this->select_table_row('wheat_processed', 'id', $id); print_r($row);
        $stock = $this->select_table_row('m_wheat_stock', 'wgrains_stock_id', 1);
        $process_wheat = $row['processed_wheat'];
        $remain_process = $stock['process_wheat'] - $process_wheat;
        $available_stock = $stock['available_stock'] + $process_wheat;
        $sql = "UPDATE m_wheat_stock set `process_wheat` = '{$remain_process}', `available_stock` = '{$available_stock}' WHERE `wgrains_stock_id` = '1'";
        
        $this->db->query( $sql );        
    }
    
    function maintain_wheat_stock($purchase_wheat=0, $process_wheat=0) {
        $todate = date('Y-m-d H:i:s');
        
        $row = $this->select_table_row('m_wheat_stock', 'wgrains_stock_id', 1);
        $purch_wheat = $row['purchase_wheat'] + $purchase_wheat;
        $proces_wheat = $row['process_wheat'] + $process_wheat;
        $stock = $purch_wheat - $proces_wheat;
        
        $sql = "UPDATE m_wheat_stock set `purchase_wheat` = '{$purch_wheat}', `process_wheat` = '{$proces_wheat}'";
        
        $sql .= ", `available_stock` = '{$stock}'";
        if( $purchase_wheat > 0 ) {
            $sql .= ", `purchased_update` = '{$todate}'";
        }
        
        if( $process_wheat > 0 ) {
            $sql .= ", `processed_update` = '{$todate}'";
        }
        
        $sql .= " WHERE `wgrains_stock_id` = '1'";
        
        $this->db->query( $sql );
        
    }
    function table_rec_check($sql='') {
        $query = $this->db->query( $sql );
        $results = $query->result_array();
        return ( $results[0]['rows_found'] > 0 ? 1 : 0 );
    }
    
    function check_item_cate($id=0) {
        $sql_1 = "SELECT count(*) rows_found FROM sales_detail_voucher sv INNER JOIN categories ct ON sv.category_id = ct.id WHERE ct.id = '{$id}'";
        $sql_2 = "SELECT count(*) rows_found FROM purchase_detail_voucher pv INNER JOIN categories ct ON pv.category_id = ct.id WHERE ct.id = '{$id}'";
        
        $sales_check = $this->table_rec_check( $sql_1 );
        $purchase_check = $this->table_rec_check( $sql_2 );
        
        return ( ( $sales_check > 0 || $purchase_check > 0 ) ? 1 : 0  );
    }
    
    function getBagsQty($item_id=0, $order_id=0, $bags_weight=0) {
        $sql = "SELECT * FROM sales_detail_voucher WHERE `category_id` = '{$item_id}' AND `voucher_id` = '{$order_id}' AND `bags_weight` = '{$bags_weight}'";
        $results = $this->selectTableRow($sql);
        if( !empty($results) ) {
            $bags_qty = $results['sales_qty'];
        } else {
            $bags_qty = 0;
        }
        return $bags_qty;
    }
    
    function checkMenuLink($menu_link='') {
        $userID = $this->session->userdata('user_id');
        
        $sql = "SELECT ml.id FROM `menu_pages_links` ml INNER JOIN menu_permission mp ON ml.id = mp.menu_id";
        $sql .= " WHERE mp.user_id = '{$userID}'";
        //$sql .= " AND ml.`menu_link` = '{$menu_link}'";
        $sql .= " AND ml.`menu_link` LIKE '%{$menu_link}%'";
        
        //echo $sql; exit;
        $results = $this->selectTableRow($sql);
        
        return ( $results['id'] > 0 ? $results['id'] : 0 );
    }

    public function getSingleProductTotalSalesQty($product_id=0, $bags_id=0)
    {
        $sql = "SELECT sum(sales_qty) sales_qty FROM `sales_detail_voucher` WHERE `category_id` = '{$product_id}'";
        $sql .= " AND `bags_id` = '{$bags_id}' GROUP BY category_id";
        $row = $this->selectTableRow($sql);

        return (!empty($row) ? $row['sales_qty'] : 0);
    }

    public function getSingleProductProductionQty($product_id=0, $bags_id=0)
    {
        $sql = "SELECT SUM(production_qty) AS production_qty FROM `proudction_stock_detail` WHERE `product_id` = '{$product_id}'";
        $sql .= " AND `bags_id` = '{$bags_id}' GROUP BY `product_id`";
        $row = $this->selectTableRow($sql);

        return (!empty($row) ? $row['production_qty'] : 0);
    }

    public function getSingleProdcutFinalStock($product_id=0, $bags_id=0)
    {
        $production_qty = $this->getSingleProductProductionQty($product_id, $bags_id);
        $sold_qty       = $this->getSingleProductTotalSalesQty($product_id, $bags_id);
        $total_stock_available = $production_qty - $sold_qty;

        return $total_stock_available;
    }

    public function getTotalWheatPurchaseCost($date_from='', $date_to='')
    {
        $sql = "SELECT sum(total_price) total_price, sum(rent_expense) rent_expense, sum(kanta_expense) kanta_expense";
        $sql .= " FROM purchase_wheat purchase INNER JOIN purchase_wheat_detail detail ON purchase.id = detail.purchase_id WHERE 1 = 1";
        $dateFrom = (!empty($date_from) ? _db_date($date_from) : '');
        $dateTo = (!empty($date_to) ? _db_date($date_to) : '');

        if ( !empty($dateFrom) && !empty($dateTo) ) {
            $sql .= " AND purchase.purchase_date BETWEEN '{$dateFrom}' AND '{$dateTo}'";
        } else {
            if ( !empty($dateFrom) ) {
                $sql .= " AND purchase.purchase_date = '{$dateFrom}'";
            }
            if ( !empty($dateTo) ) {
                $sql .= " AND purchase.purchase_date = '{$dateTo}'";
            }
        }
        $row = $this->selectTableRow($sql);
        if ( !empty($row) ) {
            $ret['total_price']   = $row['total_price'];
            $ret['rent_expense']  = $row['rent_expense'];
            $ret['kanta_expense'] = $row['kanta_expense'];
        } else {
            $ret['total_price']   = 0;
            $ret['rent_expense']  = 0;
            $ret['kanta_expense'] = 0;
        }

        return $ret;
    }

    public function getTotalProductSalesAmount($date_from='', $date_to='')
    {
        $sql = "SELECT sum(total_amount) total_amount, sum(received_amount) received_amount";
        $sql .= " , sum(remain_amount) remain_amount FROM `sales_vouchers` WHERE 1 = 1";
        $dateFrom = (!empty($date_from) ? _db_date($date_from) : '');
        $dateTo = (!empty($date_to) ? _db_date($date_to) : '');

        if ( !empty($dateFrom) && !empty($dateTo) ) {
            $sql .= " AND sales_date BETWEEN '{$dateFrom}' AND '{$dateTo}'";
        } else {
            if ( !empty($dateFrom) ) {
                $sql .= " AND sales_date = '{$dateFrom}'";
            }
            if ( !empty($dateTo) ) {
                $sql .= " sales_date = '{$dateTo}'";
            }
        }
        $row = $this->selectTableRow($sql);

        if ( !empty($row) ) {
            $ret['total_amount']   = $row['total_amount'];
            $ret['received_amount']  = $row['received_amount'];
            $ret['remain_amount'] = $row['remain_amount'];
        } else {
            $ret['total_amount'] = 0;
            $ret['received_amount']  = 0;
            $ret['remain_amount']    = 0;
        }

        return $ret;
    }

    public function getTodayTotalOrders()
    {
        $to_date = date('Y-m-d');
        $sql = "SELECT count(*) total_orders FROM `sales_vouchers` WHERE `sales_date` = '{$to_date}'";
        $row = $this->selectTableRow($sql);

        return (!empty($row) ? $row['total_orders'] : 0);
    }

    public function getTotalCustomers()
    {
        $sql = "SELECT count(*) total_customers FROM `customers`";
        $row = $this->selectTableRow($sql);

        return (!empty($row) ? $row['total_customers'] : 0);
    }

    public function getTotalPaidSalariesAmount($date_from='', $date_to='')
    {
        $sql = "SELECT sum(net_salary) net_salary FROM `employee_salaries` WHERE 1 = 1";
        $dateFrom = (!empty($date_from) ? _db_date($date_from) : '');
        $dateTo = (!empty($date_to) ? _db_date($date_to) : '');

        if ( !empty($dateFrom) && !empty($dateTo) ) {
            $sql .= " AND paid_date BETWEEN '{$dateFrom}' AND '{$dateTo}'";
        } else {
            if ( !empty($dateFrom) ) {
                $sql .= " AND paid_date = '{$dateFrom}'";
            }
            if ( !empty($dateTo) ) {
                $sql .= " paid_date = '{$dateTo}'";
            }
        }
        $row = $this->selectTableRow($sql);

        return (!empty($row) ? $row['net_salary'] : 0);
    }

    public function getTotalPaidExpensesAmount($date_from='', $date_to='')
    {
        $sql = "SELECT sum(total_amount) total_amount FROM `daily_expenses_detail` WHERE 1 = 1";
        $dateFrom = (!empty($date_from) ? _db_date($date_from) : '');
        $dateTo = (!empty($date_to) ? _db_date($date_to) : '');

        if ( !empty($dateFrom) && !empty($dateTo) ) {
            $sql .= " AND paid_date BETWEEN '{$dateFrom}' AND '{$dateTo}'";
        } else {
            if ( !empty($dateFrom) ) {
                $sql .= " AND paid_date = '{$dateFrom}'";
            }
            if ( !empty($dateTo) ) {
                $sql .= " paid_date = '{$dateTo}'";
            }
        }
        $row = $this->selectTableRow($sql);

        return (!empty($row) ? $row['total_amount'] : 0);
    }

    public function getTotalWheatWeight()
    {
        $sql = "SELECT sum(total_weight) total_weight FROM `purchase_wheat_detail`";
        $row = $this->selectTableRow($sql);
        return (!empty($row) ? $row['total_weight'] : 0);
    }

    public function getTotalWheatUsedDuringProduciton()
    {
        $sql = "SELECT sum(wheat_consum) wheat_consum FROM `production_stock`";
        $row = $this->selectTableRow($sql);
        return (!empty($row) ? $row['wheat_consum'] : 0);
    }

    public function getAvailableWheatStock()
    {
        $available_wheat = $this->getTotalWheatWeight();
        $wheat_used  = $this->getTotalWheatUsedDuringProduciton();
        $wheat_stock_available = $available_wheat - $wheat_used;
        
        return $wheat_stock_available;
    }
}