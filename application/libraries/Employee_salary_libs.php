<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_salary_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
        $this->CI->load->model('customer_model');
        $this->CI->load->model('employee_salary_model', 'employee_salary');
    }
    
    public function employee_list_rows($post=[])
    {
        $results = $this->CI->employee_salary->employee_results_list($post);
        $table_rows = '';
        
        if( count($results) > 0 ) {
        //if( count($results) && !empty($post['desingation_id']) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $rowemp = $this->CI->employee_salary->getEmpStatus($rows['id'], $post['salary_month']);
                $onkeyup_func = 'onkeyup="calc_total_salary(\''.$rows['id'].'\', \''.$i.'\')"';
                $field_id = $rows['id'] . '_' . $i;
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['full_name'].'<input type="hidden" name="emp_id[]" value="'.$rows['id'].'" /></td>
                                    <td class="text-center">'.$rows['basic_pay'].'<input type="hidden" id="basic_pay'.$rows['id'].'" name="basic_pay_'.$field_id.'" value="'.$rows['basic_pay'].'" /></td>
                                    <td><input type="text" value="'.$rowemp['over_time'].'" class="form-control" id="over_time'.$rows['id'].'" '.$onkeyup_func.' value="" name="over_time_'.$field_id.'" /></td>
                                    <td><input type="text" value="'.$rowemp['bonus'].'" class="form-control" id="bonus'.$rows['id'].'" '.$onkeyup_func.' value="" name="bonus_'.$field_id.'" /></td>
                                    <td>
                                        <input type="text" value="'.$rowemp['allowences'].'" class="form-control" id="allowences'.$rows['id'].'" '.$onkeyup_func.' value="" name="allowences_'.$field_id.'" />
                                    </td>
                                    <td><input type="text" value="'.$rowemp['fine_amount'].'" class="form-control" id="fine'.$rows['id'].'" '.$onkeyup_func.' value="" name="fine_'.$field_id.'" /></td>
                                    <td><input type="text" value="'.$rowemp['deduction_amount'].'" class="form-control" id="deduction'.$rows['id'].'" '.$onkeyup_func.' value="" name="deduction_'.$field_id.'" /></td>
                                    <td><input type="text" value="'.$rowemp['net_salary'].'" class="form-control" id="total'.$rows['id'].'" '.$onkeyup_func.' value="" name="total_'.$field_id.'" /></td>
                                    <td class="text-center">
                                    <select class="form-control" id="salary_status'.$rows['id'].'" onchange="calc_total_salary(\''.$rows['id'].'\', \''.$i.'\')" name="salary_status">
                                        <option value="Yes" '.isSelected($rowemp['paid_status'], 'YES').'>Yes</option>
                                        <option value="NO" '.isSelected($rowemp['paid_status'], 'NO').'>No</option>
                                    </select>
                                    </td>
                              </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="10">No Employees Record Found!</td></tr>';
        }
        
        return $table_rows;
    }
}