<?php
class Banks_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    function save_banks_data($post=[], $id=0, $action='') {
        $data_list = array(
            'full_name' => $post['full_name'],
            'account_no' => $post['account_no'],
            'branch_address' => $post['branch_address'],
            'contact_no' => $post['contact_no']
        );

        $returns = $this->common_model->insert_update_detele('banks_section', $data_list, $id, $action, 'id', '');

        return $returns;
    }
    
    function banks_results($sort='', $order_by='DESC') {
        $sql = "SELECT * FROM banks_section";

        if ( empty($sort) ) {
            $sql .= " ORDER BY id $order_by";
        } else {
            $sql .= " ORDER BY full_name ASC";
        }
        
        $query = $this->db->query($sql);
        
        return $query->result_array();
    }

    function getBankName($bank_id=0)
    {
        $bank_name = '';
        if ( $bank_id > 0 ) {
            $row = $this->common_model->select_table_row('banks_section', 'id', $bank_id);
            $bank_name = $row['full_name'];
        }
        return $bank_name;
    }
}