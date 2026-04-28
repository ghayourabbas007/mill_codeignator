<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employees_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('employees_model');
    }
    
    public function employees_lists_views($post=[])
    {
        $cust_result = $this->CI->employees_model->employee_results( $post );
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'employees_mgmt/add_employee/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'employees_mgmt/lists/' . $rows['id'] . '/' . 'delete';
                $designation_title = $this->CI->common_model->select_table_field('emp_designation', 'designation_title', $rows['designation_id']);
                
                $customer_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['full_name'].'</td>
                                    <td>'.$designation_title.'</td>
                                    <td>'.$rows['gender'].'</td>
                                    <td>'.$rows['contact_no'].'</td>
                                    <td>'.$rows['email_address'].'</td>
                                    <td>'.$rows['permanent_address'].'</td>
                                    <td>'.date('F j, Y', strtotime($rows['joining_date'])).'</td>
                                    <td class="action_icons">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $customer_view .= '<tr><td colspan="9">No Employee List Found!</td></tr>';
        }
        
        return $customer_view;
    }
    
    public function deisngation_lists_views()
    {
        $cust_result = $this->CI->employees_model->designation_results();
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'employees_mgmt/employee_desig/' . $rows['id'] . '/' . 'edit';
                //$delete_link = SITE_LINK . 'employees_mgmt/employee_desig/' . $rows['id'] . '/' . 'delete';
                $customer_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['designation_title'].'</td>
                                    <td class="text-center">
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $customer_view .= '<tr><td colspan="7">No Designation List Found!</td></tr>';
        }
        
        return $customer_view;
    }
}