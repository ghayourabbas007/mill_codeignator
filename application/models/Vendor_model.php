<?php
class Vendor_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function manipulate_vendor_record($post=[], $id=0, $action='', $lastID='') {
        
        $data_list['vendor_code'] = $post['vendor_code'];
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
        
        $return = $this->common_model->insert_update_detele('vendors_record', $data_list, $id, $action, 'id', $lastID);
        
        return $return;
    }
    
    function vendor_results() {
        $sql = "SELECT * FROM vendors_record ORDER BY full_name ASC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function vendor_rec_check($id=0) {
        $sql = "SELECT count(*) rows_found FROM purchase_detail_voucher pv INNER JOIN vendors_record v ON pv.vendor_id = v.id WHERE v.id = '{$id}' LIMIT 1";
        $rowcheck = $this->common_model->table_rec_check( $sql );
        
        return $rowcheck;
    }

    function getVendorKhataResults($vendor_id=0)
    {
        $sql = "SELECT * FROM vendor_khata WHERE vendor_id = '{$vendor_id}'";
        $sql .= " ORDER BY paid_date ASC";
        
        return $this->db->query($sql)->result_array();
    }

    public function getVendorTotalPayable($vendor_id=0)
    {
        $sql = "SELECT sum(total_payable) AS total_paypable FROM purchase_wheat";
        $sql .= " WHERE vendor_id = '{$vendor_id}'";
        $row = $this->common_model->selectTableRow($sql);

        return (!empty($row) ? $row['total_paypable'] : 0);
    }

    public function getPurchaseWheatVendorBalance($vendor_id=0, $purchase_id=0)
    {
        $sql = "SELECT sum(wpd.total_price) total_purchase, sum(wpd.rent_expense) total_rent FROM purchase_wheat pr";
        $sql .= " INNER JOIN purchase_wheat_detail wpd ON pr.id = wpd.purchase_id WHERE 1 = 1";

        if ( $vendor_id > 0 ) {
            $sql .= " AND pr.vendor_id = '{$vendor_id}'";
        }

        if ( $purchase_id > 0 ) {
            $sql .= " AND pr.id = '{$purchase_id}'";
        }

        $row = $this->common_model->selectTableRow($sql);

        if ( !empty($row) ) {
            $total_purchase = $row['total_purchase'] - $row['total_rent'];
        } else {
            $total_purchase = 0;
        }
        

        return $total_purchase;
    }

    public function getVendorTotalPaidAmount($vendor_id=0)
    {
        $sql = "SELECT sum(paid_amount) AS paid_amount FROM `vendor_khata`";
        $sql .= " WHERE `vendor_id` = '{$vendor_id}' GROUP BY `vendor_id`";
        $row = $this->common_model->selectTableRow($sql);

        return (!empty($row) ? $row['paid_amount'] : 0);
    }
}