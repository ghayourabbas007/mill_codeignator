<?php

function get_item_bags($item_id=0, $order_id=0, $bags_weight=0) {
    $CI = & get_instance();
    $bags = $CI->common_model->getBagsQty($item_id, $order_id, $bags_weight);
    
    return $bags;
}