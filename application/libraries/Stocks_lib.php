<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stocks_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('stocks_model');
    }
    
    public function sales_stock_listview()
    {
        $cust_result = $this->CI->stocks_model->sales_stock_results();
        $rows_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                
                $rows_view .= '<tr>
                                    <td>'.$rows['cate_name'].'</td>
                                    <td><b>'.$rows['total_stock'].' (Kilogram)</b></td>
                                  </tr>';
                $i++;
            }
        } else {
            $rows_view .= '<tr><td colspan="2">No Stock for sales is added yet!</td></tr>';
        }
        
        return $rows_view;
    }
}