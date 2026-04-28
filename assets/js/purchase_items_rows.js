function addNewRowsInPurchase() {
    var counter = parseInt( $("#counter_id").val() );
    counter++;
     
    $("#new_rows").append('<tr>\n\
                            <td>\n\
                            <div class="set_vendor_veh">\n\
                            <div>\n\
                            <input type="text" class="form-control" name="vehicle_no[]" tabindex="1" autocomplete="off" onkeyup="get_vehicleno_list(\''+counter+'\')" id="vehicle_no'+counter+'">\n\
                            </div>\n\
                            <div class="set_veh_list" id="view_veh_list" style="display: none;">\n\
                            </div>\n\
                            </div>\n\
                            </td>\n\
                            <td><input type="text" class="form-control" id="cotla_no_'+counter+'" tabindex="1" name="cotla_no[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="weight_'+counter+'" tabindex="1" onkeyup="calc_total_price('+counter+')" name="weight[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="price_per_kg_'+counter+'" tabindex="1" onkeyup="calc_total_price('+counter+')" name="price_per_kg[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="total_price_'+counter+'" readonly="" name="total_price[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="rent_expense_'+counter+'" tabindex="1" onkeyup="calc_total_price('+counter+')" name="rent_expense[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="net_amount_'+counter+'" name="net_amount[]" value=""></td>\n\
                            <td>\n\
                            <input type="hidden" id="bags_qty_'+counter+'" onkeyup="calc_50kg_tokg('+counter+')" name="bags_qty[]" value="">\n\
                            <input type="hidden" id="bori_qty_'+counter+'" onkeyup="calc_100kg_tokg('+counter+')" name="bori_qty[]" value="">\n\
                            <input type="hidden" id="kanta_expense_'+counter+'" name="kanta_expense[]" value="">\n\
                            <div class="set_plus_icon">\n\
                            <a href="#javascript" onclick="addNewRowsInPurchase()">+</a>\n\
                            </div>\n\
                            </td>\n\
                            </tr>');
    
    $("#counter_id").val( counter );
}

function addNewRowsInPurchaseMachinery() {
    var counter = parseInt( $("#counter_id").val() );
    counter++;
     
    $("#new_rows").append('<tr>\n\
                            <td>\n\
                            <div class="set_vendor_veh">\n\
                            <div>\n\
                            <input type="text" class="form-control" name="vehicle_no[]" tabindex="1" autocomplete="off" onkeyup="get_vehicleno_list(\''+counter+'\')" id="vehicle_no'+counter+'">\n\
                            </div>\n\
                            <div class="set_veh_list" id="view_veh_list" style="display: none;">\n\
                            </div>\n\
                            </div>\n\
                            </td>\n\
                            <td><input type="text" class="form-control" id="bags_qty_'+counter+'" tabindex="1" onkeyup="calc_50kg_tokg('+counter+')" name="bags_qty[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="bori_qty_'+counter+'" tabindex="1" onkeyup="calc_100kg_tokg('+counter+')" name="bori_qty[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="cotla_no_'+counter+'" tabindex="1" name="cotla_no[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="weight_'+counter+'" readonly="" onkeyup="calc_weights('+counter+')" name="weight[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="total_price_'+counter+'" onkeyup="calc_price_perkg('+counter+')" tabindex="1" name="total_price[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="price_per_kg_'+counter+'" readonly="" name="price_per_kg[]" value=""></td>\n\
                            <td><input type="text" class="form-control" id="rent_expense_'+counter+'" tabindex="1" name="rent_expense[]" value=""></td>\n\
                            <td>\n\
                            <div class="set_plus_icon">\n\
                            <a href="#javascript" onclick="addNewRowsInPurchaseMachinery()">+</a>\n\
                            </div>\n\
                            </td>\n\
                            </tr>');
    
    $("#counter_id").val( counter );
}

function calc_weights(id) {
   var weight_inkg = $('#weight_' + id).val();
   var bags_50kg=0, bori_100kg=0;
    
    if( weight_inkg > 0 ) {
        bags_50kg = weight_inkg / 50;
        bori_100kg = weight_inkg / 100;
    }
    
    $('#bags_qty_' + id).val( bags_50kg );
    $('#bori_qty_' + id).val( bori_100kg );
}

function calc_price_perkg(row_id) {
    var weight_inkg = $('#weight_' + row_id).val();
    var total_price = $('#total_price_' + row_id).val();
    var net_total_weight = (weight_inkg != '' ? weight_inkg : 1);
    var net_total_price  = (total_price != '' ? total_price : 0);
    var price_per_kg = (net_total_price / net_total_weight );
    if ( net_total_price > 0 ) {
        $('#price_per_kg_' + row_id).val(price_per_kg.toFixed(2));
    }
}

function calc_50kg_tokg(id) {
   var weight_50kg = $('#bags_qty_' + id).val();
   var weight_inkg=0, bori_100kg=0;
    
    if( weight_50kg > 0 ) {
        weight_inkg = weight_50kg * 50;
        bori_100kg = weight_50kg / 2;
    }
    
    $('#weight_' + id).val( weight_inkg );
    $('#bori_qty_' + id).val( bori_100kg );
}

function calc_100kg_tokg(id) {
   var bori_100kg = $('#bori_qty_' + id).val();
   var weight_inkg=0, bags_50kg=0;
    
    if( bori_100kg > 0 ) {
        weight_inkg = bori_100kg * 100;
        bags_50kg = bori_100kg * 2;
    }
    
    $('#weight_' + id).val( weight_inkg );
    $('#bags_qty_' + id).val( bags_50kg );
}

function calc_total_price(row_id) {
    var totalWeight = $('#weight_' + row_id).val();
    var pricePerKg  = $('#price_per_kg_' + row_id).val();
    var rentExp     = $('#rent_expense_' + row_id).val();
    var total_weight = (totalWeight > 0 ? totalWeight : 1);
    var price_per_kg = (pricePerKg > 0 ? pricePerKg : 1);
    var rent_exp     = (rentExp > 0 ? rentExp : 0);

    var total_price = parseFloat(total_weight) * parseFloat(price_per_kg);
    var net_amount  = total_price - rent_exp;

    $('#total_price_' + row_id).val(total_price.toFixed(2));
    $('#net_amount_' + row_id).val(net_amount.toFixed(2));
}