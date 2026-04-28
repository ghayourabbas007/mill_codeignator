<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_wheat_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('pur_wheat_model', 'pw');
    }
    
    public function purchase_wheat_rows()
    {
        $cust_result = $this->CI->pur_wheat_model->pwheat_results('date_wise');
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $bagsQty = $this->CI->pur_wheat_model->sumWheatColsValue('bags_qty', $rows['id']);
                $bori_qty = $this->CI->pur_wheat_model->sumWheatColsValue('bori_qty', $rows['id']);
                $weight = $this->CI->pur_wheat_model->sumWheatColsValue('weight', $rows['id']);
                $total_weight = $this->CI->pur_wheat_model->sumWheatColsValue('total_weight', $rows['id']);
                
                $edit_link = SITE_LINK . 'purchase_wheat/add/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'purchase_wheat/add/' . $rows['id'] . '/' . 'delete';
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$vendor_name.'</td>
                                    <td>'.$bagsQty.'</td>
                                    <td>'.$bori_qty.'</td>
                                    <td>'.$weight.'</td>
                                    <td>'.$total_weight.'</td>
                                    <td class="text-center">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                        <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> &nbsp;&nbsp;| &nbsp;
                                        <a href="'.$edit_link.'" title="Edit Row">'
                                        . '<img src="'.EDIT_ICON.'" alt="Edit" class="del_icon" /></a> &nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="#javascript" title="Print Invoice"><img src="'.PRINT_ICON.'" alt="Print" class="del_icon" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="11">No Purchase Wheat added yet!</td></tr>';
        }
        
        return $table_rows;
    }

    public function purchase_machinery_table_rows()
    {
        $cust_result = $this->CI->pur_wheat_model->pwheat_results('date_wise');
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $bagsQty = $this->CI->pur_wheat_model->sumWheatColsValue('bags_qty', $rows['id']);
                $bori_qty = $this->CI->pur_wheat_model->sumWheatColsValue('bori_qty', $rows['id']);
                $weight = $this->CI->pur_wheat_model->sumWheatColsValue('weight', $rows['id']);
                $total_weight = $this->CI->pur_wheat_model->sumWheatColsValue('total_weight', $rows['id']);
                
                $edit_link = SITE_LINK . 'purchase_wheat/add/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'purchase_wheat/add/' . $rows['id'] . '/' . 'delete';
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$vendor_name.'</td>
                                    <td>'.$bagsQty.'</td>
                                    <td>'.$bori_qty.'</td>
                                    <td>'.$weight.'</td>
                                    <td>'.$total_weight.'</td>
                                    <td>'.$total_weight.'</td>
                                    <td class="text-center">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                        <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> &nbsp;&nbsp;| &nbsp;
                                        <a href="'.$edit_link.'" title="Edit Row">'
                                        . '<img src="'.EDIT_ICON.'" alt="Edit" class="del_icon" /></a> &nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="#javascript" title="Print Invoice"><img src="'.PRINT_ICON.'" alt="Print" class="del_icon" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="11">No Purchase Machinery added yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    public function print_purchase_wheat($post=[])
    {
        $bags_qty = 0;
        $bori_qty = 0;
        $net_weight = 0;
        $total_weight = 0;
            
        $results = $this->CI->pur_wheat_model->pwheat_list_results($post);
        $table_row = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $edit_link = SITE_LINK . 'purchase_wheat/add/' . $rows['id'] . '/edit/list';
                $delete_link = SITE_LINK . 'purchase_wheat/lists/' . $rows['id'] . '/' . 'delete';
                $bagsQty = $this->CI->pur_wheat_model->sumWheatColsValue('bags_qty', $rows['id']);
                $bori_qty = $this->CI->pur_wheat_model->sumWheatColsValue('bori_qty', $rows['id']);
                $weight = $this->CI->pur_wheat_model->sumWheatColsValue('weight', $rows['id']);
                $total_weight = $this->CI->pur_wheat_model->sumWheatColsValue('total_weight', $rows['id']);
                $bags_qty = $bags_qty + $bagsQty;
                $bori_qty = $bori_qty + $bori_qty;
                $net_weight = $net_weight + $weight;
                $total_weight = $total_weight + $total_weight;
                
                $table_row .= '<tr>
                                <td>'.$i.'</td>
                                <td>'.$vendor_name.'</td>
                                <td>'.$bagsQty.'</td>
                                <td>'.$bori_qty.'</td>
                                <td>'.$weight.'</td>
                                <td>'.$total_weight.'</td>
                                <td class="text-center">'.$rows['purchase_date'].'</td>
                                <td class="text-center">'.set_date($rows['add_date'], 'Y-m-d').'</td>
                              </tr>';
                $i++;
            }
        } else {
            $table_row .= '<tr><td colspan="8">No Purchase Wheat added yet!</td></tr>';
        }
        
        $returns['table_rows'] = $table_row;
        $returns['bags_qty'] = $bags_qty;
        $returns['bori_qty'] = $bori_qty;
        $returns['net_weight'] = $net_weight;
        $returns['total_weight'] = $total_weight;
        
        return $returns;
    }
    
    public function purchase_wheat_list_rows($get=[])
    {
        $results = $this->CI->pur_wheat_model->purchase_wheat_results($get);
        $table_row = '';
        $bags_qty = 0;
        $bori_qty = 0;
        $weight_val = 0;
        $total_weight = 0;
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $edit_link = SITE_LINK . 'purchase_wheat/add/' . $rows['id'] . '/edit/list';
                $delete_link = SITE_LINK . 'purchase_wheat/lists/' . $rows['id'] . '/' . 'delete';
                //$bagsQty = $this->CI->pur_wheat_model->sumWheatColsValue('bags_qty', $rows['id']);
                //$bori_qty = $this->CI->pur_wheat_model->sumWheatColsValue('bori_qty', $rows['id']);
                //$weight = $this->CI->pur_wheat_model->sumWheatColsValue('weight', $rows['id']);
                //$total_weight = $this->CI->pur_wheat_model->sumWheatColsValue('total_weight', $rows['id']);
                $total_100kg_qty = ($rows['weight'] > 0 ? ($rows['weight']/100) : 0);
                
                $table_row .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$vendor_name.'</td>
                                    <td>'.$rows['gari_no'].'</td>
                                    <td>'.$rows['cotla_no'].'</td>
                                    <td>'.$rows['weight'].'</td>
                                    <td>'.$total_100kg_qty.'</td>
                                    <td class="text-center">'.set_date($rows['purchase_date']).'</td>
                                    <td class="action_icons">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
                
                $bags_qty = $bags_qty + $rows['bags_qty'];
                $bori_qty = $bori_qty + $rows['bori_qty'];
                $weight_val = $weight_val + $rows['weight'];
                $total_weight = $total_weight + $rows['total_weight'];
            }
        } else {
            $table_row .= '<tr><td colspan="10">No Purchase voucher added yet!</td></tr>';
        }
        
        $returns['table_rows'] = $table_row;
        $returns['bags_qty'] = $bags_qty;
        $returns['bori_qty'] = $bori_qty;
        $returns['weight'] = $weight_val;
        $returns['total_100kg_qty'] = ($weight_val > 0 ? ($weight_val / 100) : 0);
        $returns['total_weight']    = $total_weight;
        
        return $returns;
    }
    
    public function purchase_wheat_list($post=[])
    {
        $results = $this->CI->pur_wheat_model->pwheat_list_results($post);
        $table_row = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $edit_link = SITE_LINK . 'purchase_wheat/add/' . $rows['id'] . '/edit/list';
                $delete_link = SITE_LINK . 'purchase_wheat/lists/' . $rows['id'] . '/' . 'delete';
                $bagsQty = $this->CI->pur_wheat_model->sumWheatColsValue('bags_qty', $rows['id']);
                $bori_qty = $this->CI->pur_wheat_model->sumWheatColsValue('bori_qty', $rows['id']);
                $weight = $this->CI->pur_wheat_model->sumWheatColsValue('weight', $rows['id']);
                $total_weight = $this->CI->pur_wheat_model->sumWheatColsValue('total_weight', $rows['id']);
                
                $table_row .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$vendor_name.'</td>
                                    <td>'.$bagsQty.'</td>
                                    <td>'.$bori_qty.'</td>
                                    <td>'.$weight.'</td>
                                    <td>'.$total_weight.'</td>
                                    <td class="text-center">'.$rows['purchase_date'].'</td>
                                    <td class="text-center">'.set_date($rows['add_date'], 'Y-m-d').'</td>
                                    <td class="action_icons">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="del_icon" />
                                        </a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_row .= '<tr><td colspan="10">No Purchase voucher added yet!</td></tr>';
        }
        
        return $table_row;
    }
    
    public function pvoucher_print_inv($pid=0)
    {
        $cust_result = $this->CI->pur_wheat_model->p_vdetail_results( $pid );
        $table_rows = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $vendor_name = $this->CI->common_model->select_table_field('vendors_record', 'full_name', $rows['vendor_id']);
                $cate_item_name = $this->CI->common_model->select_table_field('categories', 'category_name', $rows['category_id']);
                
                $edit_link = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $rows['voucher_id'] . '/' . 'edit/' . $rows['id'];
                $delete_link = SITE_LINK . 'purchase_mgmt/purchase_voucher/' . $rows['voucher_id'] . '/' . 'delete/' . $rows['id'];
                $table_rows .= '<tr>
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
            $table_rows .= '<tr><td colspan="7">No Purchase voucher detail found yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    public function purchase_wheat_edit_rows($id)
    {
        $results = $this->CI->pur_wheat_model->pwheat_detail_results($id);
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 101;
            foreach( $results as $rows ) {
                $purchase_net_amount = (($rows['weight'] * $rows['price_per_kg']) - $rows['rent_expense']);
                $table_rows .= '<tr>
                            <td>
                                <div class="set_vendor_veh">
                                    <div>
                                        <input type="text" class="form-control" name="vehicle_no[]" tabindex="1" value="'.$rows['gari_no'].'" autocomplete="off" onkeyup="get_vehicleno_list()" id="vehicle_no" />
                                    </div>
                                    <div class="set_veh_list" id="view_veh_list" style="display: none;">
                                    </div>
                                </div>                                
                            </td>
                            <td><input type="text" class="form-control" id="cotla_no_'.$i.'" name="cotla_no[]" tabindex="1" value="'.$rows['cotla_no'].'" /></td>
                            <td><input type="text" onkeyup="calc_weights('.$i.')" class="form-control" id="weight_'.$i.'" 
                                    name="weight[]" readonly="" value="'.$rows['weight'].'" /></td>
                            <td><input type="text" class="form-control" id="price_per_kg_'.$i.'" name="price_per_kg[]" tabindex="1" value="'.$rows['price_per_kg'].'" /></td>
                            <td><input type="text" onkeyup="calc_price_perkg('.$i.')" class="form-control" id="total_price_'.$i.'" 
                                    name="total_price[]" tabindex="1" value="'.$rows['total_price'].'" /></td>
                            <td><input type="text" class="form-control" id="rent_expense_'.$i.'" name="rent_expense[]" tabindex="1" value="'.$rows['rent_expense'].'" /></td>
                            <td><input type="text" class="form-control" id="net_amount_'.$i.'" name="net_amount[]" tabindex="1" value="'.$purchase_net_amount.'" /></td>
                            <td>
                                <input type="hidden" onkeyup="calc_50kg_tokg('.$i.')" id="bags_qty_'.$i.'" name="bags_qty[]" value="'.$rows['bags_qty'].'" />
                                <input type="hidden" onkeyup="calc_100kg_tokg('.$i.')" id="bori_qty_'.$i.'" name="bori_qty[]" value="'.$rows['bori_qty'].'" />
                                <input type="hidden" id="kanta_expense_'.$i.'" name="kanta_expense[]" value="'.$rows['kanta_expense'].'" />
                                <div class="set_plus_icon">
                                    <a href="#javascript" onclick="addNewRowsInPurchase()">+</a>
                                </div>
                            </td>
                        </tr>';
                $i++;
            }
        }
        
        return $table_rows;
    }

    public function purchase_wheat_detail_view($purchase_id=0)
    {
        $results = $this->CI->sales_model->s_vdetail_results( $id );
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $cate_item_name = $this->CI->common_model->select_table_field('categories', 'category_name', $rows['category_id']);
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$cate_item_name.'</td>
                                    <td>'.$rows['bags_weight'].' kg</td>
                                    <td>'._nf($rows['price_per_bag']).'</td>
                                    <td>'.$rows['sales_qty'].'</td>
                                    <td>'._nf($rows['total_amount']).'</td>
                                </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="6">No New Order detail Found yet!</td></tr>';
        }
        
        return $table_rows;
    }
}