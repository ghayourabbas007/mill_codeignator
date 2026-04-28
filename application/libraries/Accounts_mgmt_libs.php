<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accounts_mgmt_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
        $this->CI->load->model('customer_model');
        $this->CI->load->model('accounts_mgmt_model', 'account_model');
    }
    
    public function new_orders_results()
    {
        $results = $this->CI->sales_model->salesVoucherResults();
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                
                //$svoucher = $this->CI->common_model->select_table_row('sales_detail_voucher', 'voucher_id', $rows['id']);
                $customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                
                $edit_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['id'] . '/' . 'delete/' . $rows['id'];
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$customer_name.'</td>
                                    <td>'.$rows['invoice_numb'].'</td>
                                    <td>Rs. '._nf($rows['total_receivable']).'</td>
                                    <td class="text-center">'.$rows['sales_date'].'</td>
                                    <td class="text-center">'.set_date($rows['add_date'], 'Y-m-d').'</td>
                                    <td class="text-center"><b>Active</b></td>
                                    <td class="text-center">
                                        <a href="#javascript" title="Delete Row" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                        <img src="'.DELETE_ICON.'" alt="Delete" class="del_icon" />
                                        </a> &nbsp;&nbsp;| &nbsp;
                                        <a href="'.$edit_link.'" title="Edit Row">'
                                        . '<img src="'.EDIT_ICON.'" alt="Edit" class="del_icon" /></a> &nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="#javascript" title="Print Invoice"><img src="'.PRINT_ICON.'" alt="Print" class="del_icon" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="10">No New Order added yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    public function sales_print_inv($pid=0)
    {
        $cust_result = $this->CI->sales_model->s_vdetail_results( $pid );
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                $cate_item_name = $this->CI->common_model->select_table_field('categories', 'category_name', $rows['category_id']);
                
                $edit_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['voucher_id'] . '/' . 'edit/' . $rows['id'];
                $delete_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['voucher_id'] . '/' . 'delete/' . $rows['id'];
                $table_rows .= '<tr>
                                    <td>'.$customer_name.'</td>
                                    <td>'.$cate_item_name.'</td>
                                    <td>'.$rows['price_per_kg'].'</td>
                                    <td>'.$rows['sales_qty'].'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'.$rows['discount'].'</td>
                                    <td>'._nf($rows['receivable_amount']).'</td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="7">No Sales voucher detail found yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    public function accountSlaesVoucherLists($post=[], $customer_id=0)
    {
        $cust_result = $this->CI->sales_model->new_order_search_results( $post, $customer_id );
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                
                $detail_link = SITE_LINK . 'account_mgmt/customer_payment_received/' . $rows['customer_id'] . '/?order_id='.$rows['id'];
                //$detail_link = SITE_LINK . 'account_mgmt/payment_received/' . $rows['id'] . '/edit/0/list';
                //$total_pur_qty = $this->CI->sales_model->sum_cols_value( 'sales_qty', $rows['id'] );
                $customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                //$issue_status = ( $rows['issue_status'] == 'Yes' ? '<span class="status_yes">Yes</span>' : '<span class="status_no">No</span>' );
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['invoice_numb'].'</td>
                                    <td>'.$customer_name.'</td>
                                    <td>'._nf($rows['previous_receivable']).'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'._nf($rows['total_receivable']).'</td>
                                    <td>'._nf($rows['received_amount']).'</td>
                                    <td>'._nf($rows['remain_amount']).'</td>
                                    <td>'.set_date($rows['sales_date'], 'd-M-Y').'</td>
                                    <td class="text-center">
                                        <a href="'.$detail_link.'" title="Detail Row"">
                                        <img src="'.PAYMENT_ICON.'" alt="Detail" class="del_icon" />
                                        </a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="10">No Sales voucher added yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    public function customer_khata_rows_list($post=[])
    {
        $cust_result = $this->CI->account_model->ordered_customers_results( $post );
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                //$rowamount = $this->CI->account_model->customer_payments_detail( $rows['customer_id'] );
                //$detail_link = SITE_LINK . 'account_mgmt/customer_order_list/' . $rows['customer_id'];
                $detail_link = SITE_LINK . 'account_mgmt/customer_payment_received/' . $rows['customer_id'];
                //$balance = $this->CI->customer_model->getCustomerBalanceDetail( $rows['customer_id'] );
                $total_balance = $this->CI->customer_model->getCustomerRemainingBalance($rows['customer_id']);
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['customer_code'].'</td>
                                    <td>'.$rows['full_name'].'</td>
                                    <td>'.$rows['contact_no'].'</td>
                                    <td>'._nf($total_balance).'</td>
                                    <td class="text-center">
                                        <a href="'.$detail_link.'" title="View Detail"">
                                        <img src="'.VIEW_DETAIL.'" alt="View Detail" class="" />
                                        </a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="10">No Sales voucher added yet!</td></tr>';
        }
        
        return $table_rows;
    }
    function sales_voucher_update_fields($id=0, $receivable_amount=0, $received_amount=0, $post=[]) {
        $sv_row = $this->CI->common_model->select_table_row('sales_vouchers', 'id', $id);
        $sv_total_amount = $sv_row['total_amount'] + $receivable_amount;
        $sv_net_disc = ( $post['net_disc'] > 0 ? $post['net_disc'] : 0 );
        $sv_disc_amount = $sv_total_amount - $sv_net_disc;
        $service_charges = $post['service_charges'];
        $rec_able_amount = $sv_disc_amount + $service_charges;
        //$receiv_able_amount = ( $post['net_payable_amt'] > 0 ? $post['net_payable_amt'] : $rec_able_amount );
        $receivedAmount = $received_amount;
        
        $service_ch = array(
            'total_amount' => $sv_total_amount,
            'net_discount' => $sv_net_disc,
            'net_disc_amount' => $sv_disc_amount,
            'service_charges' => $service_charges,
            'receivable_amount' => $rec_able_amount,
            'received_amount' => $rec_able_amount,
            'remain_amount' => $post['remaining_amount'],
            'sales_status' => 'Y'
        );
        
        return $service_ch;
    }
    
    function sales_items_list($ov_id=0) {
        $results = $this->CI->sales_model->cateItemResults();
        $item_rows = '';        
        if( count($results) > 0 ) {
            foreach( $results as $rows ) {
                $detail = $this->CI->sales_model->sales_detail_row($rows['id'], $ov_id);
                $bags_weight = bags_opt_list( $detail['bags_weight'] ); // common_function helper
                
                $calc_price = 'calc_item_price(\''.$rows['id'].'\')';
                $item_rows .= '<tr>
                          <th>
                              '.$rows['category_name'].'
                              <input type="hidden" name="item_id[]" value="'.$rows['id'].'" />
                          </th>
                          <td>
                              <select class="form-control" name="bags_weight[]" tabindex="2" id="bages_weight_'.$rows['id'].'" onchange="'.$calc_price.'" tabindex="1" />
                                  '.$bags_weight.'
                              </select>
                          </td>
                          <td><input type="number" class="form-control" tabindex="2" value="'.$detail['price_per_bag'].'" name="price_pbag[]" id="price_pbag_'.$rows['id'].'" onkeyup="'.$calc_price.'" step="0.01" /></td>
                          <td><input type="number" class="form-control" tabindex="2" value="'.$detail['sales_qty'].'" name="bags_qty[]" id="bags_qty_'.$rows['id'].'" onkeyup="'.$calc_price.'" step="0.01" /></td>
                          <td><input type="number" class="form-control" value="'.$detail['total_amount'].'" name="total_price[]" id="total_price_'.$rows['id'].'" step="0.01" readonly="" /></td>
                        </tr>';
            }
        }
        return $item_rows;
    }
    
    public function today_issues_order_rows($id=0)
    {
        $results = $this->CI->sales_model->salesVoucherResults($id);
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                
                //$svoucher = $this->CI->common_model->select_table_row('sales_detail_voucher', 'voucher_id', $rows['id']);
                $customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                
                //$edit_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['id'] . '/' . 'edit/' . $rows['id'];
                //$delete_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['id'] . '/' . 'delete/' . $rows['id'];
                $customerName = ( strlen($customer_name) > 18 ? substr($customer_name, 0, 18) . '...' : $customer_name );
                
                $table_rows .= '<tr>
                      <th>'.$rows['invoice_numb'].'</th>
                      <td>'.$customerName.'</td>
                      <th>'.get_item_bags(10, $rows['id'], 20).'</th>
                      <th>'.get_item_bags(10, $rows['id'], 40).'</th>
                      <th>'.get_item_bags(10, $rows['id'], 80).'</th>
                      <th>'.get_item_bags(8, $rows['id'], 20).'</th>
                      <th>'.get_item_bags(8, $rows['id'], 40).'</th>
                      <th>'.get_item_bags(8, $rows['id'], 80).'</th>
                      <th>'.get_item_bags(9, $rows['id'], 20).'</th>
                      <th>'.get_item_bags(9, $rows['id'], 40).'</th>
                      <th>'.get_item_bags(9, $rows['id'], 80).'</th>
                      <th>'.get_item_bags(6, $rows['id'], 20).'</th>
                      <th>'.get_item_bags(6, $rows['id'], 40).'</th>
                      <th>'.get_item_bags(6, $rows['id'], 80).'</th>
                      <th>'.get_item_bags(7, $rows['id'], 20).'</th>
                      <th>'.get_item_bags(7, $rows['id'], 40).'</th>
                      <th>'.get_item_bags(7, $rows['id'], 80).'</th>
                      <th>
                          <select name="bags_weight[]" onChange="updateOrderStatus(this.value, \''.$rows['id'].'\')">
                                  <option value="No" '.isSelected('No', $rows['issue_status']).'>No</option>
                                  <option value="Yes" '.isSelected('Yes', $rows['issue_status']).'>Yes</option>
                              </select>
                      </th>
                    </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="18">No Order has Issued Today yet!</td></tr>';
        }
        
        return $table_rows;
    }
}