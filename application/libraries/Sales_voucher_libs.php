<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_voucher_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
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
                $print_link = SITE_LINK . 'sales_mgmt/print_new_order/' . $rows['id'];
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$customer_name.'</td>
                                    <td>'.$rows['invoice_numb'].'</td>
                                    <td>Rs. '._nf($rows['total_amount']).'</td>
                                    <td class="text-center">'.set_date($rows['sales_date']).'</td>
                                    <td class="text-center"><b>Active</b></td>
                                    <td class="text-center">
                                        <a href="#javascript" title="Delete Row" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                        <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> &nbsp;&nbsp;| &nbsp;
                                        <a href="'.$edit_link.'" title="Edit Row">'
                                        . '<img src="'.EDIT_ICON.'" alt="Edit" class="del_icon" /></a> &nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="'.$print_link.'" target="_blank" title="Print Invoice"><img src="'.PRINT_ICON.'" alt="Print" class="del_icon" /></a>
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
    
    public function newOrderPrintInvoice($id=0, $store='')
    {
        $results = $this->CI->sales_model->s_vdetail_results( $id );
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $cate_item_name = $this->CI->common_model->select_table_field('categories', 'category_name', $rows['category_id']);
                if( empty($store) ) {
                    $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$cate_item_name.'</td>
                                    <td>'.$rows['bags_weight'].' kg</td>
                                    <td>'._nf($rows['price_per_bag']).'</td>
                                    <td>'.$rows['sales_qty'].'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                </tr>';
                } else {
                    $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$cate_item_name.'</td>
                                    <td>'.$rows['bags_weight'].' kg</td>
                                    <td>'.$rows['sales_qty'].'</td>
                                </tr>';
                }
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="6">No New Order detail Found yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    public function sales_vouchers_list()
    {
        $cust_result = $this->CI->sales_model->s_voucher_results();
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                
                $edit_link = SITE_LINK . 'sales_mgmt/sales_voucher/' . $rows['id'] . '/edit/0/list';
                $issued_link = SITE_LINK . 'sales_mgmt/issued_order_page/' . $rows['id'] . '/issued';
                $delete_link = SITE_LINK . 'sales_mgmt/order_list/' . $rows['id'] . '/' . 'delete';
                $print_link = SITE_LINK . 'sales_mgmt/print_new_order/' . $rows['id'];
                //$total_pur_qty = $this->CI->sales_model->sum_cols_value( 'sales_qty', $rows['id'] );
                $customer_name = $this->CI->common_model->select_table_field('customers', 'full_name', $rows['customer_id']);
                $issue_status = ( $rows['issue_status'] == 'Yes' ? '<span class="status_yes">Yes</span>' : '<span class="status_no">No</span>' );
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['invoice_numb'].'</td>
                                    <td>'.$customer_name.'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                    <td>'.set_date($rows['sales_date']).'</td>
                                    <td>'.$issue_status.'</td>
                                    <td class="text-center">
                                        <a href="#javascript" title="Delete Row" onclick="confirm_delete(\''.$delete_link.'\')">
                                        <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> &nbsp;&nbsp;| &nbsp;
                                        <a href="'.$edit_link.'" title="Edit Row">'
                                        . '<img src="'.EDIT_ICON.'" alt="Edit" class="del_icon" /></a>&nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="'.$issued_link.'" title="Issue Order"><img src="'.ISSUE_ICON.'" alt="Issue" class="del_icon" /></a>&nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="'.$print_link.'" target="_blank" title="Print Invoice"><img src="'.PRINT_ICON.'" alt="Print" class="del_icon" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="10">No New Order added yet!</td></tr>';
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
    
    function bags_weight_options($cate_id=0, $weight=0) {
        $results = $this->CI->sales_model->itemBagsResults( $cate_id );
        $weight_opt = '';
        
        if( count($results) > 0 ) {
            foreach ( $results as $rows ) {
                $bags_weight = $rows['bags_weight'];
                $weight_opt .= '<option value="'.$bags_weight.'" '.isSelected($bags_weight, $weight).'>'.$bags_weight.' Kg Bag</option>';
            }
        }        

        return $weight_opt;
    }
    
    function item_name_options($id=0) {
        $results = $this->CI->sales_model->get_product_results();
        $select_opt = '<option value="">Select Item</option>';
        $select_opt .= getOptionListResult($results, $id, 'id', 'category_name'); // common_function helper      

        return $select_opt;
    }
    
    function getBagsWeightOptions($id=0) {
        $results = $this->CI->sales_model->setBagsResutls();
        $select_opt = '<option value="">Select Bag</option>';
        $select_opt .= getOptionListResult($results, $id, 'id', 'bags_weight', ' Kg Bag'); // common_function helper      

        return $select_opt;
    }

    function sales_items_list($sales_id=0) {
        $results = $this->CI->sales_model->cateItemResults();
        $edit_rows = $this->get_edit_sales_voucher_details($sales_id);
        $r = 1;

        $item_rows = $edit_rows['item_rows'];        
        if( count($results) > 0 ) {
        	$i = $edit_rows['row_id'];
            foreach( $results as $rows ) {
                $required = (($r == 1 && empty($edit_rows['row_id'])) ? 'required=""' : '');
                $detail = $this->CI->sales_model->sales_detail_row($rows['id'], $sales_id);
                $bags_weight = $this->getBagsWeightOptions(); // common_function helper
                $weight_options = $this->CI->sales_model->itemBagsResults( $rows['id'] );
                $item_options = $this->item_name_options();
                
                $calc_price = 'calc_item_price(\''.$rows['id'].'\')';
                //if( count( $weight_options ) > 0 ) {
                        $item_rows .= '<tr>
                          <td>
                              <select class="form-control select2" name="item_id[]" '.$required.' tabindex="0" id="item_id_'.$rows['id'].'" onchange="'.$calc_price.';product_price_input('.$rows['id'].')" />
                                  '.$item_options.'
                              </select>
                          </td>
                          <td>
                              <select class="form-control select2" name="bags_id[]" '.$required.' tabindex="0" id="bages_weight_'.$rows['id'].'" onchange="'.$calc_price.';product_price_input('.$rows['id'].')" />
                                  '.$bags_weight.'
                              </select>
                          </td>
                          <td><input type="number" class="form-control" '.$required.' tabindex="0" value="" name="price_pbag[]" id="price_pbag_'.$rows['id'].'" onkeyup="'.$calc_price.'" step="1" min="1" /></td>
                          <td><input type="number" class="form-control" tabindex="0" '.$required.' value="" name="bags_qty[]" id="bags_qty_'.$rows['id'].'" onkeyup="'.$calc_price.'" step="1" min="1" /></td>
                          <td><input type="number" class="form-control" tabindex="-1" value="" name="total_price[]" id="total_price_'.$rows['id'].'" step="0.01" readonly="" /></td>
                        </tr>';
                //} // end $weight_options if
                $i++;
                $r++;
            }
        }
        return $item_rows;
    }

    public function get_edit_sales_voucher_details($sales_id=0)
    {
        $results = $this->CI->sales_model->get_sales_detail_vouchers_editrow($sales_id);
        $item_rows = '';
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $required = ($i == 1 ? 'required=""' : '');
                $bags_weight = $this->getBagsWeightOptions($rows['bags_id']); // common_function helper
                $item_options = $this->item_name_options($rows['category_id']);
                $row_id = $rows['id'].$i;
                $calc_price = 'calc_item_price(\''.$row_id.'\')';
                $item_rows .= '<tr>
                  <td>
                      <select class="form-control select2" name="item_id[]" '.$required.' tabindex="0" id="item_id_'.$rows['id'].'" onchange="'.$calc_price.'" />
                          '.$item_options.'
                      </select>
                  </td>
                  <td>
                      <select class="form-control select2" name="bags_id[]" '.$required.' tabindex="0" id="bages_weight_'.$rows['id'].'" onchange="'.$calc_price.'" />
                          '.$bags_weight.'
                      </select>
                  </td>
                  <td><input type="number" class="form-control" tabindex="0" '.$required.' value="'.$rows['price_per_bag'].'" name="price_pbag[]" id="price_pbag_'.$row_id.'" onkeyup="'.$calc_price.'" step="1" min="1" /></td>
                  <td><input type="number" class="form-control" tabindex="0" '.$required.' value="'.$rows['sales_qty'].'" name="bags_qty[]" id="bags_qty_'.$row_id.'" onkeyup="'.$calc_price.'" step="1" min="1" /></td>
                  <td><input type="number" class="form-control" tabindex="-1" value="'.$rows['total_amount'].'" name="total_price[]" id="total_price_'.$row_id.'" step="0.01" readonly="" /></td>
                </tr>';
                $i++;
            }
        }

        $ret['row_id'] = $i;
        $ret['item_rows'] = $item_rows;
        return $ret;
    }
    
    public function today_issues_order_rows($id=0)
    {
        $results = $this->CI->sales_model->salesVoucherResults($id);
        $total_cols = count( $this->CI->sales_model->sales_items_weight() ) + 3;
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
                      <td>'.$customerName.'</td>';                
                $table_rows .= $this->getItemWeightColumns( $rows['id'] ); // same file
                $table_rows .= '<th>
                          <select name="bags_weight[]" onChange="updateOrderStatus(this.value, \''.$rows['id'].'\')">
                                  <option value="No" '.isSelected('No', $rows['issue_status']).'>No</option>
                                  <option value="Yes" '.isSelected('Yes', $rows['issue_status']).'>Yes</option>
                              </select>
                      </th>
                    </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="'.$total_cols.'">No Order has Issued Today yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    function getItemWeightColumns($order_id=0) {
        $items = $this->CI->sales_model->sales_items_weight();
        if( count($items) > 0 ) {
            foreach( $items as $item_row ) {
                $table_rows .= '<th>'.get_item_bags($item_row['category_id'], $order_id, $item_row['bags_weight']).'</th>'; // sales_function helper
            }                    
        }
        return $table_rows;
    }
    
    public function sales_items_columns()
    {
        $results = $this->CI->sales_model->sales_items_result();
        $table_cols = '';
        
        if( count($results) > 0 ) {
            foreach( $results as $rows ) {
                $table_cols .= '<th colspan="'.$rows['total_count'].'">'.$rows['category_name'].'</th>';
            }
        }
        return $table_cols;
    }
    
    public function sales_items_bags_weight()
    {
        $results = $this->CI->sales_model->sales_items_weight();
        $table_cols = '';
        
        if( count($results) > 0 ) {
            foreach( $results as $rows ) {
                $table_cols .= '<th>'.$rows['bags_weight'].'Kg</th>';
            }
        }
        return $table_cols;
    }
}