<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('vendor_model');
    }
    
    public function vendor_lists_views()
    {
        $cust_result = $this->CI->vendor_model->vendor_results();
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'vendors_mgmt/vendors_add/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'vendors_mgmt/lists/' . $rows['id'] . '/' . 'delete';
                $vendor_pmt_link = SITE_LINK . 'account_mgmt/vendor_payment_mgmt/'.$rows['id'];
                $customer_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td><a href="'.$vendor_pmt_link.'">'.$rows['full_name'].'</a></td>
                                    <td>'.$rows['vendor_code'].'</td>
                                    <td>'.$rows['contact_no'].'</td>
                                    <td>'.$rows['email_address'].'</td>
                                    <td>'.$rows['resident_address'].'</td>
                                    <!-- <td>'.date('M j, Y', strtotime($rows['add_date'])).'</td>-->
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
            $customer_view .= '<tr><td colspan="8">No Vendor Record Found!</td></tr>';
        }
        
        return $customer_view;
    }
}