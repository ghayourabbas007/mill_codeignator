<?php

function get_purchase_khata_post_fields($order_id=0, $vendor_id=0, $edit_id=0)
{
    $data_post['order_id']  = $order_id;
    $data_post['vendor_id'] = $vendor_id;
    $data_post['bank_id']   = 0;
    $data_post['cash_paid'] = 0;
    $data_post['paid_mode'] = 'NP';
    $data_post['cheque_no'] = '';
    $data_post['transaction_comments'] = 'Purchase Wheat';
    $data_post['paid_date'] = date('Y-m-d');

    return $data_post;
}