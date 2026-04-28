
function saveCustomerInfo() {
    var full_name = $("#full_name").val();
    var email_address = $("#email_address").val();
    var contact_no = $("#contact_no").val();
    var cust_gender = $("#cust_gender").val();
    var cust_province = $("#cust_province").val();
    var city_name = $("#city_name").val();
    var resident_address = $("#resident_address").val();
    var customer_code = $("#customer_code").val();
    
    if( full_name == '' ) {
        $("#full_name").focus();
        $('#return_msg').html('Plz enter the Customer Name!');
        return false;
    }
    
     var url_link = BASE_LINK + 'customer_mgmt/saveCustomerInfo';
     
    $.ajax({
        url : url_link,
        type : 'post',
        dataType : "text",
        data : {'full_name' : full_name, 'email_address' : email_address, 'contact_no' : contact_no, 'cust_gender':cust_gender, 'cust_province':cust_province, 'city_name' : city_name, 'resident_address':resident_address, 'submit_btn': 'Submit', 'customer_code': customer_code, 'customer_notes': '' },
        success: function(res) {
                $('#return_msg').html('New Customer has added successfully!');
                window.location = BASE_LINK + 'sales_mgmt/sales_voucher/0/view/0/' + res;
                //$('#view_veh_list').show();
                //$('#view_veh_list').html( res );
            },
        error: function(obj, status, error) {
            $('#return_msg').html( obj.responseText + status + error );
        }
    });
}

function savePartyInfo() {
    var full_name = $("#full_name").val();
    var email_address = $("#email_address").val();
    var contact_no = $("#contact_no").val();
    var cust_gender = $("#cust_gender").val();
    var cust_province = $("#cust_province").val();
    var city_name = $("#city_name").val();
    var resident_address = $("#resident_address").val();
    var vendor_code = $("#vendor_code").val();
    
    if( full_name === '' ) {
        $("#full_name").focus();
        $('#return_msg').html('Plz enter the Party Name!');
        return false;
    }
    
     var url_link = BASE_LINK + 'vendors_mgmt/savePartyInfo';
     
    $.ajax({
        method : 'POST',
        url : url_link,
        data : {'full_name' : full_name, 'email_address' : email_address, 'contact_no' : contact_no, 'cust_gender':cust_gender, 'cust_province':cust_province, 'city_name' : city_name, 'resident_address':resident_address, 'submit_btn': 'Submit', 'vendor_code': vendor_code, 'customer_notes': '' },
        success: function(res) {
                $('#return_msg').html('New Party has added successfully!');
                window.location = BASE_LINK + 'purchase_wheat/add/0/' + res;
            },
        error: function(obj, status, error) {
            $('#return_msg').html( obj.responseText + status + error );
        }
    });
}