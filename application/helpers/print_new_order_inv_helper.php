<?php


function invoice_header($rowsv=[], $customer=[]) {
    $invoiceHeader = '<section>
            <div class="">
                <div class="set_logo_col setTop">
                    <img src="'.SITE_LINK.'assets/img/dashboard_icon.jpg" class="img-circle" alt="User Image" />
                </div>                
                <div class="set_main_title1 setTop1">
                    <h1 class="set_report_heading">'.REPORT_MAIN_TITLE.'</h1>
                    <div>
                        <span>Add: Peshawar Road Charsada</span><br>
                        <span>PH: '.CONTACT_NO.'</span><br>
                    </div>
                </div>
                <div class="clear"></div>
            </div>
            <div class="clear"></div><br>
            <div class="detail_row print_inv">
                <div class="detail_cols set_label_width"><b>Customer:</b></div>
                <div class="detail_cols">'.$customer['full_name'] . '-' . $customer['customer_code'].'</div>
                <div class="clear"></div>
                <div class="detail_cols set_label_width"><b>Order Date:</b></div>
                <div class="detail_cols">'.set_date($rowsv['sales_date'], 'd-M-Y').'</div>
                <div class="clear"></div>
                <div class="detail_cols set_label_width"><b>Invoice #:</b></div>
                <div class="detail_cols">'.$rowsv['invoice_numb'].'</div>
                <div class="clear"></div>
            </div>
            <div class="clear"></div>
        </section>';
    
    return $invoiceHeader;
}