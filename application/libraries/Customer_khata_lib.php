<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_khata_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('sales_model');
        $this->CI->load->model('banks_model');
        $this->CI->load->model('customer_model');
    }

    public function getBankListResult($bank_id=0)
    {
        $results = $this->CI->banks_model->banks_results();
        $option_list = '';

        if ( !empty($results) ) {
            foreach ($results as $row) {
                $option_list .= '<option value="'.$row['id'].'" '.isSelected($bank_id, $row['id']).'>'.$row['full_name'].'</option>';
            }
        }

        return $option_list;
    }

    public function getCustomerOrderList($customer_id=0, $order_id=0)
    {
        $results = $this->CI->sales_model->getCustomerSalesVouchers($customer_id);
        $option_list = '';

        if ( !empty($results) ) {
            foreach ($results as $row) {
                $order_no = $row['invoice_numb'] . ' ('.set_date($row['sales_date'], 'd-M-Y').')';
                $option_list .= '<option value="'.$row['id'].'" '.isSelected($order_id, $row['id']).'>'.$order_no.'</option>';
            }
        }

        return $option_list;
    }

    public function getCustomerKhataRows($customer_id=0)
    {
        $results = $this->CI->customer_model->getCustomerKhataResults($customer_id);
        $khata_row = '';
        $i = 1;
        if ( count($results) > 0 ) {
            foreach ($results as $row) {
                $khata_mode = setCustomerKhataModes($row['received_mode']);
                $bank_name = $this->CI->banks_model->getBankName($row['bank_id']);
                $edit_link = SITE_LINK . 'account_mgmt/customer_payment_received/'.$customer_id.'/'.'edit/'.$row['id'];
                $delete_link = SITE_LINK . 'account_mgmt/customer_payment_received/'.$customer_id.'/delete/' . $row['id'];
                $invoice_no = $this->CI->sales_model->getOrderInvoiceNo($row['order_id']);
                $khata_row .= '<tr>
                                  <td>'.$i.'</td>
                                  <td>'.$invoice_no.'</td>';
                if ( $row['amount_type'] == 'REC' ) {
                      $khata_row .= '<td>'.$row['received_amount'].'</td>
                                     <td>'.$row['transaction_comments'].'</td>';
                  } else {
                      $khata_row .= '<td>-'.$row['return_amount'].'</td>
                                     <td>Cash Return '.$row['transaction_comments'].'</td>';
                  }

                $khata_row .= '<td>'.set_date($row['received_date'], 'd-m-Y').'</td>
                               <td>'.$khata_mode.'</td>
                               <td>'.$bank_name.'</td>
                               <td>'.$row['cheque_no'].'</td>
                               <td class="action_icons">';
                    if ( $row['order_id'] == 0 ) {
                        $khata_row .= '<a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="" /></a>';
                    } else {
                        $khata_row .= '<img src="'.NOT_DELETE_ICON.'" alt="Delete" class="del_icon_img">';
                    }
                    $khata_row .= ' <!--<span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>-->
                                    </td>
                                </tr>';
                $i++;
            }
        }
        return $khata_row;
    }
}