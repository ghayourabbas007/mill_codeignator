<?php

function detail_page_view($filePage='dashboard_view', $data=[], $obj='') {
    $obj->load->view('main_templates/header_view', $data);
    $obj->load->view($filePage, $data);
    $obj->load->view('main_templates/footer_view', $data);
}
function print_ar($array=[]) {
    echo '<pre>';
    print_r ($array);
    echo '</pre>'; exit;
}
function v_dump($array=[]) {
    echo '<pre>';
    var_dump ($array);
    echo '</pre>'; exit;
}
function isSelected($id1=0, $id2=0) {
    return ( $id1 == $id2 ? 'selected=""' : '' );
}
function cb_checked($id1=0, $id2=0) {
    return ( $id1 == $id2 ? 'checked="checked"' : '' );
}
function _nf($price=0, $dec=0) {
    return number_format($price, $dec);
}
function ck_empty($value='', $empty_value='') {
    return ( !empty($value) ? $value : $empty_value );
}

function check_login_session($obj) {
    $user_id = $obj->session->userdata('user_id');
    if( empty($user_id) ) {
        redirect("/logins", "refresh");
    }
    checkPagePermission();
}
function main_menu_open($page_link='', $index='main', $arr_list=[]) {
    $CI = & get_instance();
    $class_name = $CI->router->fetch_class();
    
    $return['main_menu'] = '';
    $return['sub_menu'] = 'style="display:none';
    
    if( $page_link === $class_name || in_array($class_name, $arr_list) ) {
        $return['main'] = 'menu-open';
        $return['sub'] = 'style="display:block"';
        return $return[$index];
    } else {
        return;
    }
}
function province_list() {
    $provinces = array('Punjab', 'Sindh', 'Balochistan', 'Gilgit-Baltistan', 'Khyber Pakhtunkhwa');
    
    return $provinces;
}
function _db_date($date='') {
    $date_value = (!empty($date) ? str_replace('/', '-', $date) : '');
    return date('Y-m-d', strtotime( $date_value ));
}
function field_date($date='') {
    return date('d/m/Y', strtotime( $date ));
}
function set_date($date='', $formate='d-m-Y') {
    return date($formate, strtotime($date));
}
function set_date_format($date='', $format='d-m-Y')
{
    $date_value = (!empty($date) ? str_replace('/', '-', $date) : '');
    return set_date($date_value, $format);
}
function purchase_invoice_n($maxID=0) {
    return date('Y').( $maxID + 471 );
}
function sales_invoice_n($maxID=0) {
    return date('Y').( $maxID + 478 );
}
function item_bags_weights() {
    $item_begs = array(20, 40, 80, 100);
    
    return $item_begs;
}
function bags_opt_list($weight=0) {
    $begs_weights = item_bags_weights(); // same file
    $weight_opt = '';
    foreach ( $begs_weights as $begWeight ) {
        $weight_opt .= '<option value="'.$begWeight.'" '.isSelected($begWeight, $weight).'>'.$begWeight.' Kg Bag</option>';
    }
    
    return $weight_opt;
}

function _ck_empty($field_value='', $default='') {
    //$field = ( ( isset($field_value) && !empty($field_value) ) ? $field_value : $default );
    $field = ( isset($field_value) ? $field_value : $default );
    return $field;
}

function month_list($month_id='') {
    $month_list = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
    $options = '';
    $mothID = ( empty($month_id) ? date('F') : $month_id );
    
    foreach( $month_list as $months ) {
        $options .= '<option '.isSelected($months, $mothID).'>'.$months.'</option>';
    }
    
    return $options;
}

    function getOptionListResult($results=[], $id=0, $pk_id='id', $field_name='full_name', $label='') {
        $viewOptions = '';

            if( count($results) > 0 ) {
                foreach( $results as $rows ) {
                    $viewOptions .= '<option value="'.$rows[$pk_id].'" '.isSelected($rows[$pk_id], $id).'>'.$rows[$field_name].$label.'</option>';
                }
            }

            return $viewOptions;
    }
    
    function checkPagePermission() {
        
        $msg_option = array('logout', 'notallowed');  
        $CI = & get_instance();
        $className = $CI->router->fetch_class();
        $type_id = $CI->session->userdata('type_id');
        //$method = $CI->router->fetch_method();
        //$url_string = $className . '/' . $method;
        $check_menu = $CI->common_model->checkMenuLink( $className );
        
        $msg = $CI->input->get('msg');
        
        if( empty($msg) && !in_array($msg, $msg_option) && $check_menu == 0 && $className != 'dashboard' && $type_id != 3 ) {
            echo '<script>window.location="'.SITE_LINK.'logins?msg=notallowed"</script>';
        }        
    }
    
    function setSearchFields($post='') {
        $CI = & get_instance();
        $CI->session->set_userdata('order_no', $post['order_no']);
        $CI->session->set_userdata('date_from', $post['date_from']);
        $CI->session->set_userdata('date_to', $post['date_to']);
        
        $returns['order_no'] = $CI->session->userdata('order_no');
        $returns['date_from'] = $CI->session->userdata('date_from');
        $returns['date_to'] = $CI->session->userdata('date_to');
        
        return $returns;
        
    }

    function setCustomerKhataModes($mode_index='', $cash_type='Received')
    {
        $receiving_modes = ['RC' => $cash_type.' Cash', 'VB' => 'Via Bank'];
        //$receiving_modes = ['RC' => $cash_type.' Cash', 'VB' => 'Via Bank', 'VC' => 'Via Cheque'];
        return (!empty($mode_index) ? $receiving_modes[$mode_index] : $receiving_modes);
    }

    function vendor_khata_payment_modes($mode_index='', $cash_type='Received')
    {
        $receiving_modes = ['PC' => $cash_type.' Cash', 'VB' => 'Via Bank'];
        //$receiving_modes = ['RC' => $cash_type.' Cash', 'VB' => 'Via Bank', 'VC' => 'Via Cheque'];
        return (!empty($mode_index) ? $receiving_modes[$mode_index] : $receiving_modes);
    }

    function getDateOfCurrentWeekDay($day) {
        $weekDays = array(
          'Sunday',
          'Monday',
          'Tuesday',
          'Wednesday',
          'Thursday',
          'Friday',
          'Saturday',
        );

        $dayNumber = array_search($day, $weekDays);
        $currentDayNumber =  date('w', strtotime('today'));

        if ($dayNumber > $currentDayNumber) {
          return date('Y-m-d', strtotime($day));
        } else {
          return date('Y-m-d', strtotime($day));
        }
  }