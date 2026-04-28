<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_report_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
        $this->CI->load->model('customer_model');
        $this->CI->load->model('reports_section_model', 'report_model');
    }
    
    public function print_sales_report($post=[], $type='')
    {
        $toDate = ( empty($type) ? date('Y-m-d') : '' );
        $cust_result = $this->CI->sales_model->new_order_search_results( $post, 0, $toDate );
        $table_rows = '';
        $total_received = 0;
        $total_amount = 0;
        $total_remaining = 0;
        $prev_balance = 0;
        $order_amount = 0;
            
        if( count($cust_result) > 0 ) {
            $i = 1;
            
            foreach( $cust_result as $rows ) {
                
                $customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                $issue_status = ( $rows['issue_status'] == 'Yes' ? '<span class="status_yes">Yes</span>' : '<span class="status_no">No</span>' );
                $total_received = $total_received + $rows['received_amount'];
                $total_amount = $total_amount + $rows['total_amount'];
                $total_remaining = $total_remaining + $rows['remain_amount'];
                $prev_balance = $prev_balance + $rows['previous_receivable'];
                $order_amount = $order_amount + $rows['total_amount'];
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['invoice_numb'].'</td>
                                    <td>'.$customer_name.'</td>
                                    <td>'.set_date($rows['sales_date'], 'd-M-Y').'</td>
                                    <td>'._nf($rows['previous_receivable']).'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'._nf($rows['total_receivable']).'</td>
                                    <td>'._nf($rows['received_amount']).'</td>
                                    <td>'._nf($rows['remain_amount']).'</td>
                                    <td class="text_center">'.$issue_status.'</td>
                                </tr>';
                $i++;
            }
            $table_rows .= '<tr>
                                <th colspan="4" class="set_total_text">Total Amount (PKR):</th>
                                <th>'._nf($prev_balance).'</th>
                                <th>'._nf($order_amount).'</th>
                                <th>'._nf($total_amount).'</th>
                                <th>'._nf($total_received).'</th>
                                <th>'._nf($total_remaining).'</th>
                                <th></th>
                              </tr>';
        } else {
            $table_rows .= '<tr><td colspan="10">No Sales Record Found yet!</td></tr>';
        }
        
        $returns['table_rows'] = $table_rows;
        $returns['total_received'] = $total_received;
        $returns['total_amount'] = $total_amount;
        $returns['total_remaining'] = $total_remaining;
        $returns['order_date'] = set_date($toDate, 'M d, Y');
        
        return $returns;
    }
    
    public function printCustomerKhataSummary($id=0, $post=[], $type='')
    {
        $toDate = '';
        $cust_result = $this->CI->sales_model->new_order_search_results( $post, 0, $toDate, $id );
        $table_rows = '';
        $total_received = 0;
        $total_amount = 0;
        $total_remaining = 0;
        $prev_balance = 0;
        $order_amount = 0;
            
        if( count($cust_result) > 0 ) {
            $i = 1;
            
            foreach( $cust_result as $rows ) {
                $khata_rs = $this->CI->sales_model->getCustomerKahataResult( $id, $rows['id'] );
                //$customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                $issue_status = ( $rows['issue_status'] == 'Yes' ? '<span class="status_yes">Yes</span>' : '<span class="status_no">No</span>' );
                $total_received = $total_received + $rows['received_amount'];
                $total_amount = $total_amount + $rows['total_amount'];
                $total_remaining = $total_remaining + $rows['remain_amount'];
                $prev_balance = $prev_balance + $rows['previous_receivable'];
                $order_amount = $order_amount + $rows['total_amount'];
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['invoice_numb'].'</td>
                                    <td>'.set_date($rows['sales_date'], 'd-M-Y').'</td>
                                    <td>'._nf($rows['previous_receivable']).'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'._nf($rows['total_receivable']).'</td>
                                    <td>'._nf($rows['received_amount']).'</td>
                                    <td>'._nf($rows['remain_amount']).'</td>
                                    <td class="text_center">'.$issue_status.'</td>
                                </tr>';
                
                if( count($khata_rs) > 0 ) {
                    $table_rows .= '<tr><td colspan="9"><h2 class="print_heading">Customer Khata Summary:</h2>';
                    $table_rows .= '<table class="report_table summary_table">
                                    <tr>
                                        <th style="width: 80px;">Order #</th>
                                        <th style="width: 130px;">Order Amount</th>
                                        <th style="width: 120px;">Received Amount</th>
                                        <th style="width: 150px;">Reminaing Amount</th>
                                        <th style="width: 150px;">Reminaing Received</th>
                                        <th style="width: 120px;">Rec. Date</th>
                                    </tr>';
                    foreach( $khata_rs as $khata ) {
                        $table_rows .= '<tr>
                                            <td>'.$rows['invoice_numb'].'</td>
                                            <td>'._nf($khata['order_amount']).'</td>
                                            <td>'._nf($khata['received_amount']).'</td>
                                            <td>'._nf($khata['remaining_amount']).'</td>
                                            <td>'._nf($khata['remaining_received']).'</td>
                                            <td>'.$khata['received_date'].'</td>
                                        </tr>';
                    }
                    $table_rows .= '</table>';
                    $table_rows .= '</td></tr>';
                }                
                
                $i++;
            }
            $table_rows .= '<tr>
                                <th colspan="3" class="set_total_text">Total Amount (PKR):</th>
                                <th>'._nf($prev_balance).'</th>
                                <th>'._nf($order_amount).'</th>
                                <th>'._nf($total_amount).'</th>
                                <th>'._nf($total_received).'</th>
                                <th>'._nf($total_remaining).'</th>
                                <th></th>
                              </tr>';
        } else {
            $table_rows .= '<tr><td colspan="9">No Order Record Found yet!</td></tr>';
        }
        
        $returns['table_rows'] = $table_rows;
        $returns['total_received'] = $total_received;
        $returns['total_amount'] = $total_amount;
        $returns['total_remaining'] = $total_remaining;
        $returns['order_date'] = set_date($toDate, 'M d, Y');
        
        return $returns;
    }
}