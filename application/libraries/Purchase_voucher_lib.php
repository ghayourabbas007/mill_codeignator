<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_voucher_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('purchase_model');
    }
    
    public function purchase_voucher_detail($pid=0)
    {
        $cust_result = $this->CI->purchase_model->p_vdetail_results( $pid );
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $cate_item_name = $this->CI->common_model->select_table_field('categories', 'category_name', $rows['category_id']);
                
                $edit_link = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $rows['voucher_id'] . '/' . 'edit/' . $rows['id'];
                $delete_link = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $rows['voucher_id'] . '/' . 'delete/' . $rows['id'];
                $customer_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$vendor_name.'</td>
                                    <td>'.$cate_item_name.'</td>
                                    <td>'.$rows['bag_weight'].' Kg</td>
                                    <td>'.$rows['price_per_bag'].'</td>
                                    <td>'.$rows['price_per_kg'].'</td>
                                    <td>'.$rows['purchased_qty'].'</td>
                                    <td>'.$rows['total_amount'].'</td>
                                    <td>'.$rows['discount'].'</td>
                                    <td>'.$rows['payable_amount'].'</td>
                                    <td>
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')">Delete</a> | 
                                        <a href="'.$edit_link.'">Edit</a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $customer_view .= '<tr><td colspan="11">No Purchase Wheat added yet!</td></tr>';
        }
        
        return $customer_view;
    }
    
    public function pvoucher_print_inv($pid=0)
    {
        $cust_result = $this->CI->purchase_model->p_vdetail_results( $pid );
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $cate_item_name = $this->CI->common_model->select_table_field('categories', 'category_name', $rows['category_id']);
                
                $edit_link = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $rows['voucher_id'] . '/' . 'edit/' . $rows['id'];
                $delete_link = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $rows['voucher_id'] . '/' . 'delete/' . $rows['id'];
                $customer_view .= '<tr>
                                    <td>'.$vendor_name.'</td>
                                    <td>'.$cate_item_name.'</td>
                                    <td>'.$rows['price_per_kg'].'</td>
                                    <td>'.$rows['purchased_qty'].'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'.$rows['discount'].'</td>
                                    <td>'._nf($rows['payable_amount']).'</td>
                                  </tr>';
                $i++;
            }
        } else {
            $customer_view .= '<tr><td colspan="7">No Purchase voucher detail found yet!</td></tr>';
        }
        
        return $customer_view;
    }
    
    public function purchase_vouchers_list()
    {
        $cust_result = $this->CI->purchase_model->p_voucher_results();
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                
                $edit_link = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $rows['id'] . '/edit';
                $delete_link = SITE_LINK . 'purchase_mgmt/lists/' . $rows['id'] . '/' . 'delete';
                $total_pur_qty = $this->CI->purchase_model->sum_cols_value( 'purchased_qty', $rows['id'] );
                
                $customer_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>PIN-'.$rows['invoice_numb'].'</td>
                                    <td>'.$total_pur_qty.'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'.$rows['net_discount'].'</td>
                                    <td>'._nf($rows['net_disc_amount']).'</td>
                                    <td>'._nf($rows['service_charges']).'</td>
                                    <td>'._nf($rows['payable_amount']).'</td>
                                    <td>'.set_date($rows['purchase_date'], 'F j, Y').'</td>
                                    <td>
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')">Delete</a> | 
                                        <a href="'.$edit_link.'">Edit</a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $customer_view .= '<tr><td colspan="10">No Purchase voucher added yet!</td></tr>';
        }
        
        return $customer_view;
    }
}