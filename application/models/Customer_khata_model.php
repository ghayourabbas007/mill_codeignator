<?php
class Customer_khata_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function getCustomerKhataID($order_id=0, $action_type='')
    {
        $khata_id = 0;
        if ( $order_id > 0 && $action_type != 'added' ) {
            $sql = "SELECT id FROM customer_khata WHERE order_id = '{$order_id}' ORDER BY id ASC LIMIT 1";
            $row = $this->common_model->selectTableRow($sql);
            $khata_id = (!empty($row) ? $row['id'] : 0);
        }

        return $khata_id;
    }

    public function getCustomerKhataResults($customer_id=0)
    {
        $sql   = "SELECT * FROM customer_khata WHERE `customer_id` = '{$customer_id}' ORDER BY `received_date` ASC";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
}