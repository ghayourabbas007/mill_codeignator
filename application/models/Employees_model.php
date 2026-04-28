<?php
class Employees_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function manipulate_employees_record($post=[], $id=0, $action='') {
        $data_list = array(
            'full_name' => $post['full_name'],
            'email_address' => $post['email_address'],
            'contact_no' => $post['contact_no'],
            'gender' => $post['cust_gender'],
            'province' => $post['cust_province'],
            'city_name' => $post['city_name'],
            'basic_pay' => $post['basic_pay'],
            'permanent_address' => $post['perm_address'],
            'designation_id' => $post['desingation_id'],
            'joining_date' => _db_date( $post['joining_date'] ),
            'date_of_birth' => _db_date( $post['date_of_birth'] ),
            'qualification_id' => $post['qualification_id'],
            'years_of_exp' => $post['years_of_exp'],
            'profile_detail' => $post['profile_detail']
        );
        
        $return = $this->common_model->insert_update_detele('employees_record', $data_list, $id, $action, 'Employee');
        
        return $return;
    }
    
    function manipulate_designat_record($post=[], $id=0, $action='') {
        $data_list = array(
            'designation_title' => $post['designat_title']
        );
        
        $return = $this->common_model->insert_update_detele('emp_designation', $data_list, $id, $action, 'Employee');
        
        return $return;
    }
    
    function employee_results($post=[]) {
        $sql = "SELECT * FROM employees_record WHERE 1 = 1";
        
        if( !empty($post['desingation_id']) ) {
            $sql .= " AND `designation_id` = '{$post['desingation_id']}'";
        }
        if( !empty($post['employee_name']) ) {
            $sql .= " AND `full_name` LIKE '%{$post['employee_name']}%'";
        }
        if( !empty($post['join_from']) && !empty($post['join_to']) ) {
            $join_from  = _db_date( $post['join_from'] );
            $join_to  = _db_date( $post['join_to'] );
            
            $sql .= " AND `joining_date` BETWEEN '{$join_from}' AND '{$join_to}'";
        }
        
        $sql .= " ORDER BY full_name ASC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function designation_results() {
        $sql = "SELECT * FROM emp_designation ORDER BY id DESC";
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function employee_rec_check($id=0) {
        $sql = "SELECT count(*) rows_found FROM employees_record er INNER JOIN employee_salaries es ON er.id = es.employee_id WHERE er.id = '{$id}' LIMIT 1";
        $rowcheck = $this->common_model->table_rec_check( $sql );
        
        return $rowcheck;
    }
}