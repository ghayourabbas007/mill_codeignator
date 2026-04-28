<?php
class Employee_salary_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function update_order_detail($post=[], $id=0) {
        
        if( $id > 0 ) {
            $data_list = array(
            'total_receivable' => $post['receivable_amount'],
            'received_amount' => $post['received_amount'],
            'remain_amount' => $post['remaining_amount'],
            'issue_status' => $post['issue_status']
            );

            $this->db->update('sales_vouchers', $data_list, array('id' => $id));
        }        
        
        return TRUE;
    }
    
    function saveSalaryInDB($post=[], $emp_id=0, $salary_status='NO') {
        $sql = "SELECT `basic_salary` FROM employee_salaries WHERE `employee_id` = '{$emp_id}' AND `salary_month` = '{$post['salary_month']}'";        
        $ckrow = $this->common_model->selectTableRow( $sql );
        
        $data_list = array(
            'designation_id' => $post['desingation_id'],
            'employee_id' => $emp_id,
            'basic_salary' => $post['basic_pay'],
            'over_time' => $post['over_time'],
            'bonus' => $post['bonus'],
            'allowences' => $post['allowences'],
            'fine_amount' => $post['fine'],
            'deduction_amount' => $post['deduction'],
            'net_salary' => $post['net_salary'],
            'salary_month' => $post['salary_month'],
            'paid_status' => $salary_status,
            'paid_date' => _db_date($post['paid_date'])
            );
        
        if( empty($ckrow['basic_salary']) || $ckrow['basic_salary'] == 0 ) {
            $this->db->insert('employee_salaries', $data_list);
        } else {
            $this->db->update('employee_salaries', $data_list, array('employee_id' => $emp_id, 'salary_month' => $post['salary_month']));
        }
    }
    
    function getEmpStatus($emp_id=0, $month='') {
         $sql = "SELECT * FROM employee_salaries WHERE `employee_id` = '{$emp_id}' AND `salary_month` = '{$month}'";    
         $row = $this->common_model->selectTableRow( $sql );
         
         return $row;
    }
    
    function employee_results_list($post=[]) {
        $sql = "SELECT * FROM employees_record WHERE 1 = 1";
        
        if( !empty($post['desingation_id']) ) {
            $sql .= " AND `designation_id` = '{$post['desingation_id']}'";
        }
        
        $sql .= " ORDER BY id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function employee_salary_result($post=[]) {
        $sql = "SELECT * FROM employee_salaries WHERE 1 = 1";
        
        if( !empty($post['desingation_id']) ) {
            $sql .= " AND `designation_id` = '{$post['desingation_id']}'";
        }
        if( !empty($post['employee_name']) ) {
            $sql .= " AND `employee_id` IN (SELECT `id` FROM `employees_record` WHERE `full_name` LIKE '%{$post['employee_name']}%')";
        }
        if( !empty($post['salary_month']) ) {
            $sql .= " AND `salary_month` = '{$post['salary_month']}'";
        }
        if( !empty($post['paid_date']) ) {
            $paid_date = _db_date($post['paid_date']);
            $sql .= " AND `paid_date` = '{$paid_date}'";
        }
        
        $sql .= " ORDER BY id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
}