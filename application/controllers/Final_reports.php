<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Final_reports extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('sales_model');
        $this->load->library('sales_voucher_libs');
        $this->load->helper('print_new_order_inv');
        
        check_login_session($this);  /// common_function helper
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }

    function profit_loss_statement() {
        $data = array();
        $data['title'] = 'Profit and Loss Report';
        $data['header_files'] = '';
        $data['d_sales_rpt_view'] = ''; //$this->report_section_libs->sales_report_rows($_POST);
        $data['row'] = $this->common_model->select_table_row('admin_user', 'id', $_SESSION['user_id']);
        $data['order_no'] = $this->input->post('order_no', TRUE);
        $data['customer_name'] = $this->input->post('customer_name', TRUE);
        $data['date_from'] = $this->input->post('date_from', TRUE);
        $data['date_to'] = $this->input->post('date_to', TRUE);
        $data['purchase_wheat'] = $this->common_model->getTotalWheatPurchaseCost($data['date_from'], $data['date_to']);
        $data['sales_product']  = $this->common_model->getTotalProductSalesAmount($data['date_from'], $data['date_to']);
        $data['paid_salaries']  = $this->common_model->getTotalPaidSalariesAmount($data['date_from'], $data['date_to']);
        $data['paid_total_exp'] = $this->common_model->getTotalPaidExpensesAmount($data['date_from'], $data['date_to']);
        $data['report_print_link'] = 'date_from='.$data['date_from'].'&date_to='.$data['date_to'];
         
        detail_page_view('reports_files/profit_and_loss_report', $data, $this);
    }
    
    function final_report_print($id=0) {
        $data = array();
        $data['title'] = 'Proft &amp; Loss Statement';
        $data['date_from'] = $this->input->get('date_from', TRUE);
        $data['date_to'] = $this->input->get('date_to', TRUE);
        $data['purchase_wheat'] = $this->common_model->getTotalWheatPurchaseCost($data['date_from'], $data['date_to']);
        $data['sales_product']  = $this->common_model->getTotalProductSalesAmount($data['date_from'], $data['date_to']);
        $data['paid_salaries']  = $this->common_model->getTotalPaidSalariesAmount($data['date_from'], $data['date_to']);
        $data['paid_total_exp'] = $this->common_model->getTotalPaidExpensesAmount($data['date_from'], $data['date_to']);
        $data['report_print_link'] = 'date_from='.$data['date_from'].'&date_to='.$data['date_to'];
        
        $this->load->view('reports_files/print_files/print_profit_loss_statement_report', $data, $this);
    }
}
