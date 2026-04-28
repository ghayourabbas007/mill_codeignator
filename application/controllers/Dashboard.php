<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        
        check_login_session($this);  /// common_function helper
        $this->load->model('accounts_mgmt_model');
        $this->load->model('production_model');
        $this->load->model('pur_wheat_model');
        $this->load->model('expense_models');
    }
	
    public function index()
    {
        $data = array();
        $data['title'] = '';
        $data['header_files'] = '<link rel="stylesheet" href="'.SITE_LINK.'bower_components/select2/dist/css/select2.min.css">';
        //$data['wheat_stock_available'] = $this->common_model->getAvailableWheatStock();
        $data['sales_product']  = $this->common_model->getTotalProductSalesAmount();
        $data['today_total_sales']   = $this->accounts_mgmt_model->getTodayTotalSales();
        $data['monthly_total_sales'] = $this->accounts_mgmt_model->getTodayTotalSales('monthly');
        $data['balance'] = $this->accounts_mgmt_model->getOrderAmountsDetail();
        $data['monthly_total_expense'] = $this->expense_models->getCurrentMonthTotalExpense();
        $data['total_wheat_purchased'] = $this->pur_wheat_model->getTotalPurchasedWheatStock('current_month');
        $net_wheat_purchased = $this->pur_wheat_model->getTotalPurchasedWheatStock();
        $wheat_in_production = $this->production_model->totalWheatConsumedDuringProduction();
        $data['wheat_stock_available'] = $net_wheat_purchased - $wheat_in_production;
        $data['total_orders']  = $this->common_model->getTodayTotalOrders();
        $data['total_customers'] = $this->common_model->getTotalCustomers();
        detail_page_view('dashboard_view', $data, $this);  /// common_function helper
    }
}
