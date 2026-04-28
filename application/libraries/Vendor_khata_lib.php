<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_khata_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
        $this->CI->load->model('banks_model');
        $this->CI->load->model('vendor_model');
    }

    // public function getBankListResult($bank_id=0)
    // {
    //     $results = $this->CI->banks_model->banks_results();
    //     $option_list = '';

    //     if ( !empty($results) ) {
    //         foreach ($results as $row) {
    //             $option_list .= '<option value="'.$row['id'].'" '.isSelected($bank_id, $row['id']).'>'.$row['full_name'].'</option>';
    //         }
    //     }

    //     return $option_list;
    // }

    // public function getCustomerOrderList($customer_id=0, $order_id=0)
    // {
    //     $results = $this->CI->sales_model->getCustomerSalesVouchers($customer_id);
    //     $option_list = '';

    //     if ( !empty($results) ) {
    //         foreach ($results as $row) {
    //             $order_no = $row['invoice_numb'] . ' ('.set_date($row['sales_date'], 'd-M-Y').')';
    //             $option_list .= '<option value="'.$row['id'].'" '.isSelected($order_id, $row['id']).'>'.$order_no.'</option>';
    //         }
    //     }

    //     return $option_list;
    // }

    public function getVendorKhataRows($vendor_id=0)
    {
        $results = $this->CI->vendor_model->getVendorKhataResults($vendor_id);
        $khata_row = '';
        $i = 1;
        if ( count($results) > 0 ) {
            foreach ($results as $row) {
                $khata_mode = setCustomerKhataModes($row['paid_mode']);
                $bank_name = $this->CI->banks_model->getBankName($row['bank_id']);
                $edit_link = SITE_LINK . 'account_mgmt/vendor_payment_mgmt/'.$vendor_id.'/'.'edit/'.$row['id'];
                $delete_link = SITE_LINK . 'account_mgmt/vendor_payment_mgmt/'.$vendor_id.'/delete/' . $row['id'];
                $khata_row .= '<tr>
                                  <td>'.$i.'</td>
                                  <td>'.$row['paid_amount'].'</td>
                                  <td>'.set_date($row['paid_date'], 'd-m-Y').'</td>
                                  <td>'.$row['transaction_comments'].'</td>
                                  <td>'.$khata_mode.'</td>
                                  <td>'.$bank_name.'</td>
                                  <td>'.$row['cheque_no'].'</td>
                                  <td class="action_icons">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> <!--<span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>-->
                                    </td>
                                </tr>';
                $i++;
            }
        }
        return $khata_row;
    }

    public function vendor_purchase_wheat_khata_details($purchase_id=0)
    {
        $results = $this->CI->pur_wheat_model->pwheat_detail_results($purchase_id);
        $table_rows = '';
        $total_weight = 0;
        $total_amount = 0;
        $total_rent_exp = 0;
        $total_kanta_exp = 0;
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $total_weight      = $total_weight + $rows['weight'];
                $total_amount      = $total_amount + $rows['total_price'];
                $total_rent_exp    = $total_rent_exp + $rows['rent_expense'];
                $total_kanta_exp   = $total_kanta_exp + $rows['kanta_expense'];
                $i++;
            }

            $net_price_perkg = $total_amount / $total_weight;
            $total_100kg_bori = ($total_weight / 100);

            $table_rows .= '<tr>
                                <td>1</td>
                                <td>Purchase Wheat</td>
                                <td>'.$total_weight.' <br>KG</td>
                                <td>'._nf($net_price_perkg, 2).'</td>
                                <td>'.$total_100kg_bori.'</td>
                                <td>'.$total_amount.'</td>
                            </tr>';
            $table_rows .= '<tr>
                                <td>2</td>
                                <td>Karaya/Rent</td>
                                <td>'.$total_rent_exp.'</td>
                                <td></td>
                                <td>1</td>
                                <td>'.($total_amount - $total_rent_exp).'</td>
                            </tr>';
            $table_rows .= '<tr>
                                <td>3</td>
                                <td>Kanta</td>
                                <td>'.$total_kanta_exp.'</td>
                                <td></td>
                                <td>1</td>
                                <td>'.$total_kanta_exp.'</td>
                            </tr>';
            $table_rows .= '<tr>
                                <td>4</td>
                                <td>Others/Disc/Cut</td>
                                <td>0</td>
                                <td></td>
                                <td>1</td>
                                <td>0</td>
                            </tr>';
        } else {
            $table_rows .= '<tr><td colspan="6">No Purchase detail Found yet!</td></tr>';
        }
        
        return $table_rows;
    }
}