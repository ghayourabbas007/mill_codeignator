<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('production_model');
    }
    
    public function stock_list_view()
    {
        $cust_result = $this->CI->production_model->stock_results();
        $rows_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'production_section/add_stock/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'production_section/add_stock/' . $rows['id'] . '/' . 'delete';
                $category_name = $this->CI->common_model->select_table_field('categories', 'category_name', $rows['category_id']);
                
                $rows_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$category_name.'</td>
                                    <td>'.$rows['total_weight'].'</td>
                                    <td>'.set_date( $rows['production_date'], 'F j, Y' ).'</td>
                                    <td>
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')">Delete</a> | 
                                        <a href="'.$edit_link.'">Edit</a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $rows_view .= '<tr><td colspan="7">No Stock Record Found!</td></tr>';
        }
        
        return $rows_view;
    }
    
    public function process_wheat_listings()
    {
        $cust_result = $this->CI->production_model->wheatProcessedResult();
        $rows_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                //$edit_link = SITE_LINK . 'production_section/wheat_processed/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'production_section/wheat_processed/' . $rows['id'] . '/' . 'delete';
                
                $rows_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['available_wheat'].'</td>
                                    <td>'.$rows['processed_wheat'].'</td>
                                    <td>'.$rows['remaining_wheat'].'</td>
                                    <td>'.set_date( $rows['processing_date'], 'F j, Y' ).'</td>
                                    <td>'.set_date( $rows['add_date'], 'F j, Y' ).'</td>
                                   <!-- <td class="text-center">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')">Delete</a>
                                    </td> -->
                                  </tr>';
                $i++;
            }
        } else {
            $rows_view .= '<tr><td colspan="7">No Processed Wheat Record has Found!</td></tr>';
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
    
    function add_stock_rows_values($rowid=1) {
        $sr = $this->CI->production_model->getAddedStockRow( $rowid );
        
        if( !empty($sr) ) {
            $data['wheat_weight'] = $sr['wheat_weight'];
            $data['flour_item'] = $sr['flour_item'];
            $data['flour_40'] = $sr['flour_40'];
            $data['super_item'] = $sr['super_item'];
            $data['super_40'] = $sr['super_40'];
            $data['fine_item'] = $sr['fine_item'];
            $data['fine_40'] = $sr['fine_40'];
            $data['suji_item'] = $sr['suji_item'];
            $data['meda_item'] = $sr['meda_item'];
        } else {
            $data['wheat_weight'] = '';
            $data['flour_item'] = '';
            $data['flour_40'] = '';
            $data['super_item'] = '';
            $data['super_40'] = '';
            $data['fine_item'] = '';
            $data['fine_40'] = '';
            $data['suji_item'] = '';
            $data['meda_item'] = '';
        }
        
        return $data;
    }
    
    function stock_total_rows() {
        $rows = $this->CI->common_model->select_table_row('total_daily_production', 'date_id', date('Ymd'));
        
        if( !empty($rows) ) {
            $data['wheat_weight'] = $rows['wheat_weight'];
            $data['flour_item'] = $rows['flour_item'];
            $data['flour_40'] = $rows['flour_40'];
            $data['super_item'] = $rows['super_item'];
            $data['super_40'] = $rows['super_40'];
            $data['fine_item'] = $rows['fine_item'];
            $data['fine_40'] = $rows['fine_40'];
            $data['suji_item'] = $rows['suji_item'];
            $data['meda_item'] = $rows['meda_item'];
        } else {
            $data['wheat_weight'] = 0;
            $data['flour_item'] = 0;
            $data['flour_40'] = 0;
            $data['super_item'] = 0;
            $data['super_40'] = 0;
            $data['fine_item'] = 0;
            $data['fine_40'] = 0;
            $data['suji_item'] = 0;
            $data['meda_item'] = 0;
        }
        return $data;
    }
}