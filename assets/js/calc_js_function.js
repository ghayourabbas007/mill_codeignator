
function calc_wheat_pprice() {    
    
    var price_pbag = $("#price_pbag").val();
    var bags_qty = $("#bags_qty").val();
    var price_pkg = $("#price_pkg").val();
    var bags_weight = $("#bags_weight").val();
    if( bags_qty <= 0 ) {
        $("#bags_qty").val(1);
    }
    if( price_pbag <= 0 ) {
        $("#price_pbag").val(1);
    }
    if( price_pkg <= 0 ) {
        $("#price_pkg").val(1);
    }
    
    var bagsQty = ( ( bags_qty === '' || bags_qty === 0 ) ? 1 : bags_qty );    
    var totalPrice = parseFloat(bagsQty) * parseFloat(price_pbag);
    var pricePkg = parseFloat(price_pbag) / parseFloat(bags_weight);
    
    $("#total_amount").val( totalPrice );  
    $("#net_total").val( totalPrice );  
    $("#price_pkg").val( pricePkg );
    
    calculateDiscTotal();
}

function calculateDiscTotal() {    
    
    var disc_amount = $("#disc_amount").val();
    var total_amount = $("#total_amount").val();
    
    if( disc_amount <= 0 ) {
        $("#disc_amount").val(0);
    }
    var net_amount = parseFloat(total_amount) - parseFloat(disc_amount);
    
    $("#net_total").val( net_amount );
}

function calc_item_price(id) {
    var price_pbag = $("#price_pbag_" + id).val();
    var bags_qty = $("#bags_qty_" + id).val();
    var prev_bal = $("#previous_balance").val();
    var prevBalance = ( prev_bal > 0 ? prev_bal : 0 );
    var total_receivable;
    
    if( bags_qty <= 0 ) {
        $("#bags_qty_" + id).val(1);
    }
    
    var total_price = parseFloat(price_pbag) * parseFloat(bags_qty);
    //var totalPrice = totalPrice + total_price;
    
    $("#total_price_" + id).val( total_price );
    
    var net_tt_price=0, itemPrice;
    
    $('input[name^="total_price"]').each(function() {
        itemPrice = $(this).val();
        if( itemPrice > 0 ) {
            net_tt_price = parseFloat(net_tt_price) + parseFloat(itemPrice);
        }
    });
    
    total_receivable = parseFloat(net_tt_price) + parseFloat(prevBalance);
    
    $('#itemNetPrice').html( net_tt_price );
    $('#order_total_amount').val( net_tt_price );
    $('#total_receivable').val( total_receivable );
    $('#tt_receivable').html( total_receivable );
}

function calc_production_qty( rowId ) {
    
    calc_input_ar('wheat_qty', 'total_wheat');
    calc_input_ar('flour_item', 'tt_flour_item');
    calc_input_ar('flour_40', 'tt_flour_40');
    calc_input_ar('super_item', 'tt_super_item');
    calc_input_ar('super_40', 'tt_super_40');
    calc_input_ar('fine_item', 'tt_fine_item');
    calc_input_ar('fine_40', 'tt_fine_40');
    calc_input_ar('suji_item', 'tt_suji_item');
    calc_input_ar('meda_item', 'tt_meda_item');
    
    save_production_items(rowId);
}

function calc_input_ar(field_name, value_ID) {
    var net_tt_price=0, itemPrice;
    
    $('input[name^="'+field_name+'"]').each(function() {
        itemPrice = $(this).val();
        if( itemPrice > 0 ) {
            net_tt_price = parseFloat(net_tt_price) + parseFloat(itemPrice);
        }
    });
    
    $('#' + value_ID).html( net_tt_price );
}

function save_production_items(row_id) {
    var wheat_qty = $('#wheat_qty' + row_id).val();
    var process_status = $('#process_status' + row_id).val();
    var prod_time = $('#prod_time' + row_id).val();
    var flour_item = $('#flour_item' + row_id).val();
    var flour_40 = $('#flour_40' + row_id).val();
    var super_item = $('#super_item' + row_id).val();
    var super_40 = $('#super_40' + row_id).val();
    var fine_item = $('#fine_item' + row_id).val();
    var fine_40 = $('#fine_40' + row_id).val();
    var suji_item = $('#suji_item' + row_id).val();
    var meda_item = $('#meda_item' + row_id).val();
    
    var url_link = BASE_LINK + 'production_section/saveProductionQty/'+row_id + '/' + process_status;
    $.ajax({
        method : 'POST',
        url : url_link,
        data : {'wheat_qty' : wheat_qty, 'flour_item' : flour_item, 'flour_40' : flour_40, 'super_item':super_item, 'super_40':super_40, 'fine_item' : fine_item, 'fine_40':fine_40, 'suji_item':suji_item, 'meda_item':meda_item, 'prod_time' : prod_time }
    }).done(function(res) {
        $('#print_here').html(res);
        //$('#view_veh_list').show();
        //$('#view_veh_list').html( res );
    });
}

function updateOrderStatus(order_status, order_id) {
    var url_link = BASE_LINK + 'sales_mgmt/update_order_status/'+order_id + '/' + order_status;
    
    $.ajax({
        method : 'POST',
        url : url_link
    }).done(function(res) {
        //$('#print_here').html(res);
    });
}

function calc_remaining_amt() {
    var receivable = $('#receivable_amount').val();
    var received = $('#received_amount').val();
    
//    if( received <= receivable ) {       
//        return true;
//    } else {
//         //$('#check_amount').html('Received amount shold be less then Receivable Amount');
//        $('#check_amount').html(received + '=' + receivable);
//        return false;
//    }
    
    remaining = parseFloat(receivable) - parseFloat(received);
    
    $('#remaining_amount').val(remaining);
}

function calcRemAmount() {
    var recRemaining = $('#rece_remaining').val();
    var received = $('#receivedAmount').val();
    var remainAmount = $('#remainingdAmount').val();
    var receivable_amount = $('#receivable_amount').val();
    var total_received, remining_receivable;
    
    if( recRemaining > 0 ) {
        total_received = parseFloat(received) + parseFloat(recRemaining);
        remining_receivable = remainAmount - recRemaining;
    } else {
        total_received = received;
        remining_receivable = remainAmount;
    }
    
    if( total_received > receivable_amount ) {
        $('#check_amount').html('Total Received amount should be less then or equal to ' + receivable_amount);
        return false;
    }
    
    $('#remaining_amount').val(remining_receivable);
    $('#received_amount').val(total_received);
    $('#check_amount').html('');
}

function calc_remaining_cash_amount() {
    var recRemaining = $('#rece_remaining').val();
    var received = $('#receivedAmount').val();
    var remainAmount = $('#remainingdAmount').val();
    var receivable_amount = $('#receivable_amount').val();
    var total_received, remining_receivable;
    
    if( recRemaining > 0 ) {
        total_received = parseFloat(received) + parseFloat(recRemaining);
        remining_receivable = remainAmount - recRemaining;
    } else {
        total_received = received;
        remining_receivable = remainAmount;
    }
    
    $('#remaining_amount').val(remining_receivable);
    $('#received_amount').val(total_received);
}

function setPaidAmount() {
    var received_amount = $("#received_amount").val();
    //var total_amount = $('#total_receivable').val();
    var total_amount = $('#itemNetPrice').html();
    var remain_amount = 0;
    
    if( received_amount > 0 ) {
        remain_amount = parseFloat(total_amount) - parseFloat(received_amount);
    }
    
    $("#remain_amount").val( remain_amount );
}

function getCustomerPreBalance(id) {
    var receiveable = 0;
    var order_amount = $('#itemNetPrice').html();
    
    var url_link = BASE_LINK + 'customer_mgmt/getCustomerPreBalance/'+id;
    $.ajax({
        method : 'POST',
        url : url_link,
        data : {}
    }).done(function(res) {
        $('#cust_prev_balance').html(res);
        $('#previous_balance').val(res);
        
        receiveable =  parseFloat(order_amount) + parseFloat(res);
        $('#total_receivable').val( receiveable );
        //$('#tt_receivable').html( receiveable );
        //$('#view_veh_list').show();
        //$('#view_veh_list').html( res );
    });
}