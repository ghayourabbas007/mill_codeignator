function confirm_delete(link) {
    if( confirm("Are you sure you want to delete this record!") ) {
        window.location = link;
    }
}
function confirm_ddelete(link) {
    if( confirm("Are you sure you want to delete related data records!") ) {
        window.location = link;
    }
}
function redirect_page(url) {
    window.location = BASE_LINK + url;
}

function submitForm(form_id) {
    $("#"+form_id).submit();
}

function calc_pv_total_price() {
    var price_pkg = $("#price_pkg").val();
    var p_qty = $("#purchase_qty").val();
    var disc = $("#disc_percent").val();
    var price_per_kg = ( price_pkg > 0 ? price_pkg : 1 );
    var purchase_qty = ( p_qty > 0 ? p_qty : 1 );
    var total_price = parseFloat( price_per_kg ) * parseFloat( purchase_qty );
    var disc_amount, net_amount;
    
    if( disc > 0 ) {
        disc_amount = parseFloat(total_price) * parseFloat( disc / 100 );
        net_amount = parseFloat(total_price) - parseFloat(disc_amount);
    } else {
        net_amount = total_price;
    }
    
    $('#total_pprice').val( total_price );
    $('#net_total').val( net_amount );
}

function submit_form(formID) {
    $('#' + formID).submit();
}
function submit_v_form(formID) {
    $('#save_voucher').val('saved');
    var payable_amt = $('#net_payable_amt').val();
    var paid_amount = $('#paid_amount').val();
    if( paid_amount > payable_amt || paid_amount <= 0 ) {
        $('#check_payable_pr').html('Paid Amount must be equal or less then to Payable Amount');
        return false;
    } else {
        $('#' + formID).submit();
    }    
}

function submit_order_form() {
    $('#save_voucher').val('saved');
    var received_amount = $('#received_amount').val();
    var customerID = $('#customerID').val();
    //if( customerID == '' || received_amount <= 0 ) {
    if( received_amount == 0 ) {
        $('#remain_amount').val( $('#tt_receivable').html() );
    }
    
    if( customerID == '' ) {
        $('#customerID').focus();
        $('#set_error_msg').html('Plz fill the order form first');
        return false;
    } else {
        $('#new_order_form').submit();
    }    
}

function set_remaining_amt() {
    var received_amount = $('#received_amount').val();
    if( received_amount == 0 ) {
        $('#remain_amount').val( $('#tt_receivable').html() );
    }
}

function calc_disc_amount() {
    var net_disc = $("#net_disc").val();
    var ntotal_amount = $("#ntotal_amount").val();
    var s_charges = $("#s_charges").val();
    var net_total = parseFloat(ntotal_amount) - parseFloat(net_disc);
    var final_total = parseFloat(s_charges) + parseFloat(net_total);
    
    $('#net_p_amount').val( net_total );
    $('#net_payable_amt').val( ( final_total ) );
    $('#paid_amount').val( ( final_total ) );
    
}

function set_paid_amount() {
    var payable_amt = $('#net_payable_amt').val();
    var paid_amt = $('#paid_amount').val();
    var remaining_amt = parseFloat(payable_amt) - parseFloat(paid_amt);
    
    $('#remain_amnt').val( remaining_amt );
}

function set_remaining_wheat() {
    var avail_wheat = $('#available_wheat').val();
    var process_wheat = $('#wheat_process').val();
    var remaining_wheat = parseFloat(avail_wheat) - parseFloat(process_wheat);
    if( remaining_wheat < 0 ) {
        alert('Plz entered the processing wheat within stock limit!');
        return false;
    }
    
    $('#remain_wheat').val( remaining_wheat );
}

function get_item_price(item_id) {
    var url_link = BASE_LINK + 'product_mgmt/getProductPrice/' + item_id;
    $.ajax({
        method : 'POST',
        url : url_link
    }).done(function(res) {
        $('#price_pkg').val( res );
    });
}

function get_vehicleno_list(id) {
    var vehicle_no = $('#vehicle_no' + id).val();
    var vendor_id = $('#vendor_id').val();
    
    var url_link = BASE_LINK + 'purchase_mgmt/getVehicleLists/' + vendor_id;
    $.ajax({
        method : 'POST',
        url : url_link,
        data : {'vehicle_no' : vehicle_no }
    }).done(function(res) {
        //$('#view_veh_list').show();
        //$('#view_veh_list').html( res );
    });
}

function showChildOptions(id) {
    
    var url_link = BASE_LINK + 'users_mgmt/getChildOptions/' + id;
    $.ajax({
        method : 'POST',
        url : url_link
    }).done(function(res) {
    	if( res != '' ) {
			$('#child_id').html( '<option value="">Select Child Menu</option>' + res);
		} else {
			$('#child_id').html('<option value="">No Child Menu Found</option>');
		}        
    });
}

function set_vehicle_no(v_no) {
    $('#vehicle_no').val( v_no );
    $('#view_veh_list').hide();
}

function setChangedUserID(user_id) {
    window.location = BASE_LINK + 'users_mgmt/user_permissions/' + user_id;
}

function showOrderDetailBlock(order_id) {
    $(".order_detail_" + order_id).toggle();
}