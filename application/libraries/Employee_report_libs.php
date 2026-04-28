<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_report_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
        $this->CI->load->model('customer_model');
        $this->CI->load->model('employee_salary_model', 'employee_salary');
    }
    
    public function employee_report_rows($post=[])
    {
        $results = $this->CI->employees_model->employee_results( $post );
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $designation_title = $this->CI->common_model->select_table_field('emp_designation', 'designation_title', $rows['designation_id']);
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['full_name'].'</td>
                                    <td>'.$designation_title.'</td>
                                    <td>'.$rows['gender'].'</td>
                                    <td>'.$rows['contact_no'].'</td>
                                    <td>'.$rows['email_address'].'</td>
                                    <td>'.$rows['permanent_address'].'</td>
                                    <td>'.date('F j, Y', strtotime($rows['joining_date'])).'</td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="9">No Employee List Found!</td></tr>';
        }
        $returns['table_rows'] = $table_rows;
        $returns['total_rows'] = count($results);
        
        return $returns;
    }
    
    public function employee_salary_rows($post=[])
    {
        $results = $this->CI->employee_salary->employee_salary_result($post);
        $table_rows = '';
        $total_paid = 0;
        
        if( count($results) ) {
            $i = 1;
            foreach( $results as $rows ) {
                $rowemp = $this->CI->common_model->select_table_row('employees_record', 'id', $rows['employee_id']);
                $designation_title = $this->CI->common_model->select_table_field('emp_designation', 'designation_title', $rowemp['designation_id']);
                
                if( $rows['paid_status'] == 'YES' ) {
                    $total_paid = $total_paid + $rows['net_salary'];
                }
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rowemp['full_name'].'</td>
                                    <td>'.$designation_title.'</td>
                                    <td>'.$rows['basic_salary'].'</td>    
                                    <td>'.$rows['over_time'].'</td>    
                                    <td>'.$rows['bonus'].'</td>    
                                    <td>'.$rows['allowences'].'</td>    
                                    <td>'.$rows['fine_amount'].'</td>    
                                    <td>'.$rows['deduction_amount'].'</td>    
                                    <td>'.$rows['net_salary'].'</td>    
                                    <td>'.$rows['paid_status'].'</td>    
                                    <td>'.$rows['salary_month'].'</td>    
                                    <td>'.$rows['paid_date'].'</td>    
                                    </td>
                              </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="13">No Employees Record Found!</td></tr>';
        }
        $returns['table_rows'] = $table_rows;
        $returns['total_paid'] = $total_paid;
        $returns['total_rows'] = count($results);
        
        return $returns;
    }
}