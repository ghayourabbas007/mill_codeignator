
function product_price_input(row_id) 
{
    var product_id = $('#item_id_'+row_id).val();
    var bags_id    = $('#bages_weight_'+row_id).val();
    var url_link   = BASE_LINK + 'product_mgmt/getProductBagsPrice/'+product_id+'/'+bags_id;
     //console.log(url_link);

    $.ajax({
        method : 'POST',
        url : url_link
    }).done(function(res) {
        if ( res != '' ) {
           $('#price_pbag_'+row_id).val(res); 
       }        
    });
}