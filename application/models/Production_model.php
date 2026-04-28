<?php
class Production_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function manipulate_stock_record($post=[], $id=0, $action='') {
        $dataList = array(
            'wheat_consum' => $post['wheat_consume'],
            'production_time' => $post['production_time'],
            'production_date' => _db_date( $post['production_date'] ),
            'updated_date' => date('Y-m-d H:i:s')
        );

        if ( $action == 'edit' ) {
            $data_list = $dataList;
        } else {
            $data_list = array_merge($dataList, ['created_date' => date('Y-m-d H:i:s')]);
        }
        
        
        $stock = $this->common_model->insert_update_detele('production_stock', $data_list, $id, $action, 'id');
        $total_wheat_consumed = 0;

        if ( $stock['insert_id'] > 0 && !empty($post['product_id']) ) {
            foreach ($post['product_id'] as $prod_id) {
                if ( !empty($post['bags_id'][$prod_id]) ) {
                    foreach ($post['bags_id'][$prod_id] as $bags_id) {
                        $production_qty = $post['production_qty'.$prod_id.'_'.$bags_id];
                        $bags = $this->common_model->select_table_row('bags_weight_tbl', 'id', $bags_id);
                        $bags_weight = ($bags['bags_weight'] > 0 ? $bags['bags_weight'] : 1);
                       $total_wheat_consumed = floatval($total_wheat_consumed) + (floatval($bags_weight) * floatval($production_qty));


                        if ( !empty($production_qty) && $production_qty > 0 ) {
                            $data_detail = array(
                                            'production_stock_id' => $stock['insert_id'],
                                            'product_id' => $prod_id,
                                            'bags_id' => $bags_id,
                                            'production_qty' => $production_qty
                                        );
        
                            $this->common_model->insert_update_detele('proudction_stock_detail', $data_detail, $id, $action, 'id');
                        }
                    }
                }
            }
        }
        if ( $total_wheat_consumed > 0 ) {
            // update total wheat consumed during productions time
            $this->common_model->insert_update_detele('production_stock', 
                    ['wheat_consum' => $total_wheat_consumed], $stock['insert_id'], 'edit', 'id');

        }

        return $stock['insert_id'];
    }

    public function getProductionStockResults($today_date='')
    {
        $sql = "SELECT pd.* FROM production_stock pd INNER JOIN proudction_stock_detail dt";
        $sql .= " ON pd.id = dt.production_stock_id";

        if ( !empty($today_date) ) {
            $to_date = date('Y-m-d');
            $sql .= " AND DATE(pd.created_date) = '{$to_date}'";
        }

        $sql .= " GROUP BY dt.production_stock_id ORDER BY id DESC";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getProductionEditRow($stock_id=0, $prod_id=0, $bags_id=0)
    {
        $sql = "SELECT * FROM proudction_stock_detail WHERE `production_stock_id` = '{$stock_id}'";
        $sql .= " AND `product_id` = '{$prod_id}' AND `bags_id` = '{$bags_id}' ORDER BY id DESC LIMIT 1";
        $row = $this->common_model->selectTableRow($sql);

        return $row;
    }
    
    function manipulate_process_wheat_record($post=[], $id=0, $action='') {
        $data_list = array(
            'available_wheat' => $post['available_wheat'],
            'processed_wheat' => $post['wheat_process'],
            'remaining_wheat' => $post['remaining_wheat'],
            'processing_date' => _db_date( $post['process_date'] )
        );
        
        $this->common_model->maintain_wheat_stock(0, $post['wheat_process']); // wheat_process: how much quantity of wheat is processed
        
        $return = $this->common_model->insert_update_detele('wheat_processed', $data_list, $id, $action, 'Wheat');
        
        return $return;
    }
    
    function stock_results() {
        $sql = "SELECT * FROM maintain_stock ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function save_production_qunatity($post=[], $row_id=0, $time_status='') {
        $dateID = date('Ymd');
        $toDate = date('Y-m-d');
        $query_where = " WHERE `row_id` = '{$row_id}' AND `date_id` = '{$dateID}'";
        
        $sql_check = "SELECT count(*) total_count FROM `daily_production`" . $query_where;
        $checkRow = $this->common_model->selectTableRow($sql_check);
        
        $insert_qry = " `row_id` = '{$row_id}', `date_id` = '{$dateID}', `process_time` = '{$post['prod_time']}', `time_status` = '{$time_status}'";
        $insert_qry .= ", `add_date` = '{$toDate}', `wheat_weight` = '{$post['wheat_qty']}', `flour_item` = '{$post['flour_item']}'";
        $insert_qry .= ", `super_item` = '{$post['super_item']}'";
        $insert_qry .= ", `fine_item` = '{$post['fine_item']}', `suji_item` = '{$post['suji_item']}'";
        $insert_qry .= ", `meda_item` = '{$post['meda_item']}'";
        
        if( $checkRow['total_count'] == 0 ) {
            $sql = "INSERT INTO `daily_production` SET" . $insert_qry;
        } else {
            $sql = "UPDATE `daily_production` SET" . $insert_qry . $query_where;
        }
        
        $this->db->query( $sql );
        
        /// update today total stocks
        $this->db->query( "DELETE FROM `total_daily_production` WHERE `add_date` = '{$toDate}'" );
        $sql_1 = "INSERT INTO total_daily_production (wheat_weight, flour_item, super_item, fine_item, suji_item, meda_item, date_id, add_date) (SELECT sum(wheat_weight) wheat_weight, sum(flour_item) flour_item, sum(super_item) super_item, sum(fine_item) fine_item, sum(suji_item) suji_item, sum(meda_item) meda_item, date_id, add_date FROM daily_production WHERE add_date = '{$toDate}');";
        
        $this->db->query( $sql_1 );
    }
    
    function wheatProcessedResult() {
        $sql = "SELECT * FROM wheat_processed ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function getTotalProductionRecord($post=[], $summary='') {
        $date_id = date('Ymd');
        $dateFrom = _db_date($post['date_from']);
        $dateTo = _db_date($post['date_to']);
        
        $sql = "SELECT * FROM total_daily_production WHERE 1 = 1";
        if( !empty($post['date_from']) && !empty($post['date_to']) ) {
            $sql .= " AND add_date BETWEEN '{$dateFrom}' AND '{$dateTo}'";
        } else {
            if( empty($summary) ) {
                $sql .= " AND date_id = '{$date_id}'";
            }            
        }
        
        $sql .= " ORDER BY date_id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function getDailyProductionDetail($date_id=0) {
                
        $sql = "SELECT * FROM daily_production WHERE 1 = 1";
        if( !empty($date_id) ) {
            $sql .= " AND date_id = '{$date_id}'";
        } else {
            $sql .= " AND date_id = 'NA'";
        }
        
        $sql .= " ORDER BY id";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function getAddedStockRow($rowID=1) {
        $toDate = date('Ymd');        
        $sql = "SELECT * FROM daily_production WHERE `row_id` = '{$rowID}' AND `date_id` = '{$toDate}' ORDER BY id DESC";
        $results = $this->common_model->selectTableRow( $sql );
        
        return $results;
    }
    
    function getTotalAvailableWheat() {
        $row = $this->common_model->select_table_row('m_wheat_stock', 'wgrains_stock_id', 1);
        
        return $row['available_stock'];
    }
    
    function getProductionBalance($date_id='', $today='') {
        $toDate = date('Ymd');
        $sql = "SELECT sum(`wheat_weight`) wheat, sum(`flour_item`) flour_item, sum(`super_item`) super_item";
        $sql .= ", sum(`fine_item`) fine_item, sum(`suji_item`) suji_item";
        $sql .= ", sum(`meda_item`) meda_item FROM `total_daily_production` WHERE 1 = 1";
        
        if( !empty($date_id) && $date_id != 'today' ) {
            $sql .= " AND `date_id` <> '{$toDate}'";
        }
        if( !empty($today) ) {
            $sql .= " AND `date_id` = '{$toDate}'";
        }
        //echo $sql; exit;
        $row = $this->common_model->selectTableRow($sql);
        
        if( $row['flour_item'] > 0 ) {
            $data['wheat'] = $row['wheat'];
            $data['flour_item'] = $row['flour_item'];
            $data['super_item'] = $row['super_item'];
            $data['fine_item'] = $row['fine_item'];
            $data['suji_item'] = $row['suji_item'];
            $data['meda_item'] = $row['meda_item'];
        } else {
            $data['wheat'] = 0;
            $data['flour_item'] = 0;
            $data['super_item'] = 0;
            $data['fine_item'] = 0;
            $data['suji_item'] = 0;
            $data['meda_item'] = 0;
        }
        
        return $data;
    }
    
    function getIssueItemsTotal($item_id='6', $bags_weight='20', $date_id='') {
        $toDate = date('Y-m-d');
        $sql = "SELECT sum(sales_qty) total_sold FROM `sales_detail_voucher` WHERE `category_id` = '{$item_id}' AND `bags_weight` = '{$bags_weight}'";
        
        if( !empty($date_id) ) {
            $sql .= " AND `add_date` = '{$toDate}'";
        }
        $sql .= " LIMIT 1";
        
        $row = $this->common_model->selectTableRow($sql);
        
        if( $row['total_sold'] > 0 ) {
            $total = $row['total_sold'];
        } else {
            $total = 0;
        }
        
        return $total;
    }

    public function totalWheatConsumedDuringProduction()
    {
        $sql = "SELECT sum(wheat_consum) wheat_consum FROM `production_stock`";  
        $row = $this->common_model->selectTableRow( $sql );
        return (!empty($row) ? $row['wheat_consum'] : 0);
    }

    public function getProductionQty($production_date='', $production_time='', $prod_id=0, $bags_id=0)
    {
        $sql = "SELECT production_qty FROM production_stock stock INNER JOIN proudction_stock_detail detail";
        $sql .= " ON stock.id = detail.production_stock_id WHERE stock.production_date = '{$production_date}'";
        $sql .= " AND stock.production_time = '{$production_time}' AND detail.product_id = '{$prod_id}'";
        $sql .= " AND detail.bags_id = '{$bags_id}' ORDER BY detail.id DESC LIMIT 1";

        $row = $this->common_model->selectTableRow($sql); //echo $sql; exit;
        return (!empty($row) ? $row['production_qty'] : 0);
    }

    public function getTotalWheatConsumedInProduction($production_date='', $production_time='')
    {
        $sql = "SELECT wheat_consum FROM `production_stock` WHERE production_date = '{$production_date}'";
        $sql .= " AND production_time = '{$production_time}'";  
        $row = $this->common_model->selectTableRow( $sql );
        return (!empty($row) ? $row['wheat_consum'] : 0);
    }

    public function get_total_production($dateFrom='', $dateTo='')
    {
        $date_from = _db_date($dateFrom);
        $date_to   = _db_date($dateTo);

        $sql = "SELECT sum(wheat_consum) total_production FROM production_stock";
        $sql .= " WHERE production_date BETWEEN '{$date_from}' AND '{$date_to}'";

        $row = $this->common_model->selectTableRow($sql);
        return ((!empty($row) && $row['total_production'] > 0) ? $row['total_production'] : 0);
    }
}