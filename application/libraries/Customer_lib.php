<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('customer_model');
    }
    
    public function customer_lists_views()
    {
        $cust_result = $this->CI->customer_model->customer_results();
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'customer_mgmt/customer_add/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'customer_mgmt/lists/' . $rows['id'] . '/' . 'delete';
                $delete_data = SITE_LINK . 'customer_mgmt/lists/' . $rows['id'] . '/' . 'ddelete';
                $customer_pmtreceived_link = SITE_LINK . 'account_mgmt/customer_payment_received/'.$rows['id'];
                $customer_view .= '<tr>
                                    <td><label><input type="checkbox" name="customer_cb[]" value="'.$rows['id'].'" style="" class="custCB"></label></td>
                                    <td>'.$i.'</td>
                                    <td><a href="'.$customer_pmtreceived_link.'">'.$rows['full_name'].'</a></td>
                                    <td>'.$rows['contact_no'].'</td>
                                    <td>'.$rows['email_address'].'</td>
                                    <td>'.$rows['resident_address'].'</td>
                                    <!-- <td>'.date('F j, Y', strtotime($rows['add_date'])).'</td> -->
                                    <td class="action_icons">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                        <span class="set_line">|</span> 
                                        <a href="#javascript" onclick="confirm_ddelete(\''.$delete_data.'\')" title="Delete Order"><img src="'.DATA_DELETE.'" class="edit_icon" alt="Delete Order" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $customer_view .= '<tr><td colspan="7">No Customer List Found!</td></tr>';
        }
        
        return $customer_view;
    }
}