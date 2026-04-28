function calc_total_salary( emp_id, row_id ) {
    
    //var rowId = emp_id + '_' + row_id;
    var basic_pay = amount_field('basic_pay', emp_id);
    var over_time = amount_field('over_time', emp_id);
    var bonus = amount_field('bonus', emp_id);
    var allowences = amount_field('allowences', emp_id);
    var fine = amount_field('fine', emp_id);
    var deduction = amount_field('deduction', emp_id);
    
    var total_salary;
    
    //alert(basic_pay);
    
    total_salary = parseFloat(basic_pay) + parseFloat(over_time) + parseFloat(bonus) + parseFloat(allowences) - parseFloat(fine) - parseFloat(deduction);
    
    $("#total" + emp_id).val( total_salary );    
    save_emp_salary_indb(emp_id, total_salary);
}

function save_emp_salary_indb(empID, net_salary) {
    var salary_month = $("#salary_month").val();
    var paid_date = $("#datepicker").val();
    var desingation_id = $("#desingation_id").val();
    var basic_pay = $("#basic_pay" + empID).val();
    var over_time = $("#over_time" + empID).val();
    var bonus = $("#bonus" + empID).val();
    var allowences = $("#allowences" + empID).val();
    var fine = $("#fine" + empID).val();
    var deduction = $("#deduction" + empID).val();
    var salary_status = $("#salary_status" + empID).val();
    var url_link = BASE_LINK + 'employee_salaries/save_salry_indb/'+ empID + '/' + salary_status;
    
    $.ajax({
        method : 'POST',
        url : url_link,
        data : {'basic_pay' : basic_pay, 'over_time' : over_time, 'bonus' : bonus, 'allowences':allowences, 'fine':fine, 'deduction' : deduction, 'net_salary' : net_salary, 'salary_month' : salary_month, 'paid_date' : paid_date, 'desingation_id' : desingation_id }
    }).done(function(res) {
        $('#salary_value').html(res);
    });
}

function amount_field(field_name, row_id) {
    var price_field = $("#" + field_name + row_id).val();
    
    return ( price_field > 0 ? price_field : 0 );
}

function calc_input_ars(field_name, value_ID) {
    var net_tt_price=0, itemPrice;
    
    $('input[name^="'+field_name+'"]').each(function() {
        itemPrice = $(this).val();
        if( itemPrice > 0 ) {
            net_tt_price = parseFloat(net_tt_price) + parseFloat(itemPrice);
        }
    });
    
    $('#' + value_ID).html( net_tt_price );
}