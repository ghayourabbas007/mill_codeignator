<?php
class Pur_wheat_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('accounts_mgmt_model');
    }
    
    function manipulate_pwheat_record($post=[], $id=0, $action='') {
        $max_id = $this->common_model->set_table_max_id('purchase_wheat');
        $inv_numb = purchase_invoice_n($max_id); /// common_function helper
        $vehicle_no = $post['vehicle_no'];     
        //$vehicle_id = $this->save_vendor_vehicle($post['vendor_id'], $post['vehicle_no']);
        
        $data_list = array(
            'vendor_id' => $post['vendor_id'],
            'invoice_number' => $inv_numb,
            'purchase_date' => _db_date($post['purchaseDate']),
            'date_id' => date('Ymd')
        );
        
        if( $id > 0 ) {
            $this->db->query("DELETE FROM purchase_wheat_detail WHERE purchase_id = '{$id}'");
            $this->db->update('purchase_wheat', $data_list, array('id' => $id));
            $p_id = $id;
            $returns['action'] = 'edited';
        } else {
            $this->db->insert('purchase_wheat', $data_list);
            $p_id = $this->db->insert_id();
            $returns['action'] = 'added';
        }
        $purchase_detail = array();
        $total_purchase_price = 0;
        
        if( !empty($vehicle_no) ) {
            $i = 0;
            foreach( $vehicle_no as $veh_no ) {
                if( !empty($post['vehicle_no'][$i]) && $post['total_price'][$i] > 0 ) {
                    $total_weight = (!empty($post['total_weight'][$i]) ? $post['total_weight'][$i] : $post['weight'][$i]);
                    $purchase_detail[] = array(
                            'purchase_id' => $p_id,
                            'gari_no' => $post['vehicle_no'][$i],
                            'bags_qty' => $post['bags_qty'][$i],
                            'bori_qty' => $post['bori_qty'][$i],
                            'cotla_no' => $post['cotla_no'][$i],
                            'weight' => $post['weight'][$i],
                            'total_weight' => $total_weight,
                            'price_per_kg' => $post['price_per_kg'][$i],
                            'total_price' => $post['total_price'][$i],
                            'rent_expense' => $post['rent_expense'][$i],
                            'kanta_expense' => $post['kanta_expense'][$i]
                        );


$post['total_price'][$i] = floatval($post['total_price'][$i] ?? 0);
$post['rent_expense'][$i] = floatval($post['rent_expense'][$i] ?? 0);
$post['kanta_expense'][$i] = floatval($post['kanta_expense'][$i] ?? 0);


                    $totalPurchase = $post['total_price'][$i] + $post['rent_expense'][$i] + $post['kanta_expense'][$i];
                    $total_purchase_price = $total_purchase_price + $totalPurchase;
                }
                $i++;
            }
            $this->db->update('purchase_wheat', ['total_payable' => $total_purchase_price], array('id' => $p_id));
            if ( $id == 0 ) {
                $khata_fields = get_purchase_khata_post_fields($p_id, $post['vendor_id'], $post['wheat_khata_id']); // vendor_mgmt helper
                $this->accounts_mgmt_model->saveVendorKhataDetail($khata_fields);
            }
        }
        
        if( !empty($purchase_detail) ) {
            foreach( $purchase_detail as $pdetail ) {
                $this->db->insert('purchase_wheat_detail', $pdetail);
            }
        }
        //$this->common_model->maintain_wheat_stock($post['total_weight']);
        
        return $returns;
    }
    
    function pwheat_results($to_date='') {
        $toDate = date('Ymd');
        $sql = "SELECT * FROM purchase_wheat WHERE 1 = 1";
        if( !empty($to_date) ) {
            $sql .= " AND `date_id` = '{$toDate}'";
        }
        $sql .= " ORDER BY id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function pwheat_list_results($post=[]) {
        $sql = "SELECT * FROM purchase_wheat WHERE 1 = 1";
        
        if( !empty($post['party_name']) ) {
            $sql .= " AND `vendor_id` IN (SELECT `id` FROM `vendors_record` WHERE `full_name` LIKE '%{$post['party_name']}%')";
        }
        if( !empty($post['date_from']) && !empty($post['date_to']) ) {
            $dateFrom = _db_date( $post['date_from'] );
            $dateTo = _db_date( $post['date_to'] );
            
            $sql .= " AND `purchase_date` >= '{$dateFrom}' AND `purchase_date` <= '{$dateTo}'";
        }
        
        $sql .= " ORDER BY id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function purchase_wheat_results($req=[]) {
        $sql = "SELECT * FROM purchase_wheat pw INNER JOIN purchase_wheat_detail pwd ON pw.id = pwd.purchase_id";
        
        if( !empty($req['date_from']) && !empty($req['date_to']) ) {
            $dateFrom = _db_date( urldecode($req['date_from']) );
            $dateTo = _db_date( urldecode($req['date_to']) );
            
            $sql .= " AND pw.`purchase_date` >= '{$dateFrom}' AND pw.`purchase_date` <= '{$dateTo}'";
        }
        
        $sql .= " ORDER BY pw.id DESC";
                
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function pwheat_detail_results($id) {
        $sql = "SELECT pwd.* FROM purchase_wheat pw INNER JOIN purchase_wheat_detail pwd";
        $sql .= " ON pw.id = pwd.purchase_id WHERE pwd.purchase_id = '{$id}'";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function sumWheatColsValue($column_name='bags_qty', $v_id=0) {
        $sql = "SELECT sum($column_name) totalValue FROM `purchase_wheat_detail` WHERE purchase_id = '{$v_id}'";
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

    function getTotalPurchasedWheatStock($current_month='') 
    {
        $sql = "SELECT sum(total_weight) total_weight FROM purchase_wheat wheat INNER JOIN purchase_wheat_detail detail";
        $sql .= " ON wheat.id = detail.purchase_id WHERE 1 = 1";

        if( !empty($current_month) ) {
            $current_month = date('Y-m');
            $sql .= " AND wheat.`add_date` LIKE '%{$current_month}%'";
        }
        
        $row = $this->common_model->selectTableRow( $sql );
        return (!empty($row) ? $row['total_weight'] : 0);
    }

    public function get_total_purchased_wheat($dateFrom='', $dateTo='')
    {
        $date_from = _db_date($dateFrom);
        $date_to   = _db_date($dateTo);

        $sql = "SELECT sum(detail.total_weight) total_weight FROM purchase_wheat wheat";
        $sql .= " INNER JOIN purchase_wheat_detail detail ON wheat.id = detail.purchase_id";
        $sql .= " WHERE wheat.purchase_date BETWEEN '{$date_from}' AND '{$date_to}'";

        $row = $this->common_model->selectTableRow($sql);
        return ((!empty($row) && $row['total_weight'] > 0) ? $row['total_weight'] : 0);
    }
}