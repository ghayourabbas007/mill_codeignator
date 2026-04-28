<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_section_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
        $this->CI->load->model('customer_model');
        $this->CI->load->model('reports_section_model', 'report_model');
    }
    
    public function sales_report_rows($post=[], $type='')
    {
        $toDate = ( empty($type) ? date('Y-m-d') : '' );
        $to_date = ($type == 'monthly' ? 'monthly' : $toDate);
        $cust_result = $this->CI->sales_model->new_order_search_results( $post, 0, $to_date );
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            $total_received = 0;
            foreach( $cust_result as $rows ) {
                
                $edit_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['id'] . '/edit/0/report';
                $issued_link = SITE_LINK . 'sales_mgmt/issued_order_page/' . $rows['id'] . '/issued';
                $customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                $issue_status = ( $rows['issue_status'] == 'Yes' ? '<span class="status_yes">Yes</span>' : '<span class="status_no">No</span>' );
                $total_received = $total_received + $rows['received_amount'];
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['invoice_numb'].'</td>
                                    <td>'.$customer_name.'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'._nf($rows['remain_amount']).'</td>
                                    <td>'.set_date($rows['sales_date'], 'd-M-Y').'</td>
                                    <td class="text-center">'.$issue_status.'</td>
                                    <td>'._nf($rows['received_amount']).'</td>
                                    <td class="text-center">
                                        <a href="'.$issued_link.'" title="Issue Order"">
                                        <img src="'.ISSUE_ICON.'" alt="Issue Order" class="del_icon" />
                                        </a>&nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="'.$edit_link.'" title="Issue Order"><img src="'.EDIT_ICON.'" alt="Edit Order" class="del_icon" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
            $table_rows .= '<tr>
                                <th colspan="7" class="text-right">Total Cash Received (PKR)</th>
                                <th>Rs. '._nf($total_received).'</th>
                                <th></th>
                              </tr>';
        } else {
            $table_rows .= '<tr><td colspan="10">No Sales Record Found yet!</td></tr>';
        }
        
        return $table_rows;
    }
}