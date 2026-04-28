<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('product_model');
    }
    
    public function product_cate_views()
    {
        $cust_result = $this->CI->product_model->category_results();
        $rows_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'product_mgmt/product_category/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'product_mgmt/product_category/' . $rows['id'] . '/' . 'delete';
                $check_row1 = $this->CI->common_model->select_table_row('sales_detail_voucher', 'category_id', $rows['id']);
                $check_row2 = $this->CI->common_model->select_table_row('maintain_stock', 'category_id', $rows['id']);
                $cate_id_list = array_filter([$check_row1['category_id'], $check_row2['category_id']]);
                //$sales_price_pkg = ( $rows['sale_price_pkg'] > 0 ? 'Rs. ' . $rows['sale_price_pkg'] : 'NA' );
                
                $rows_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['category_name'].'</td>
                                    <td>'.$rows['category_code'].'</td>
                                    <td class="action_icons">';
                if ( empty($cate_id_list) ) {
                    $rows_view .= '<a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="del_icon_img" />';
                } else {
                    $rows_view .= '<img src="'.NOT_DELETE_ICON.'" alt="Delete" class="del_icon_img" />';
                }
                
                $rows_view .= '</a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $rows_view .= '<tr><td colspan="7">No Category List Found!</td></tr>';
        }
        
        return $rows_view;
    }
    
    public function product_list_views()
    {
        $cust_result = $this->CI->product_model->product_results();
        $rows_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'product_mgmt/manage_products/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'product_mgmt/manage_products/' . $rows['id'] . '/' . 'delete';
                $cate_name = $this->CI->common_model->select_table_row('categories', 'id', $rows['category_id']);
                $category_name = ( count($cate_name) > 0 ? $cate_name['category_name'] : '' );
                $rows_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['product_name'].'</td>
                                    <td>'.$rows['product_code'].'</td>
                                    <td>'.$category_name.'</td>
                                    <td>
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')">Delete</a> | 
                                        <a href="'.$edit_link.'">Edit</a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $rows_view .= '<tr><td colspan="7">No Product List Found!</td></tr>';
        }
        
        return $rows_view;
    }
    
    public function product_bags_views()
    {
        $cust_result = $this->CI->product_model->productBags();
        $rows_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'product_mgmt/product_bags/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'product_mgmt/product_bags/' . $rows['id'] . '/' . 'delete';
                $check_row = $this->CI->product_model->check_product_bag_id($rows['id']);
                // $cate_name = $this->CI->common_model->select_table_row('categories', 'id', $rows['category_id']);
                // $category_name = ( count($cate_name) > 0 ? $cate_name['category_name'] : '' );
                $rows_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['bags_weight'].' kg</td>
                                    <td class="action_icons">';
                if ( $check_row == 0 ) {
                    $rows_view .= '<a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="del_icon_img" />';
                } else {
                    $rows_view .= '<img src="'.NOT_DELETE_ICON.'" alt="Delete" class="del_icon_img" />';
                }
                
                $rows_view .= '</a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $rows_view .= '<tr><td colspan="4">No Bags Weight Found!</td></tr>';
        }
        
        return $rows_view;
    }
    
    function category_options_rows($id=0) {
        $results = $this->CI->product_model->category_row_results();
        $cate_option = '';
        
        if( count($results) > 0 ) {
            foreach( $results as $rows ) {
                $cate_option .= '<option value="'.$rows['id'].'" '.isSelected($rows['id'], $id).'>'.$rows['category_name'].'</option>';
            }            
        }
        return $cate_option;
    }
}