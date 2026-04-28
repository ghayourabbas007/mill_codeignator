<aside class="main-sidebar">
    <div class="set_system_title"><?php echo MAIN_TITLE; ?></div>
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="<?php echo SITE_LINK; ?>assets/img/dashboard_icon.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?php echo $_SESSION['full_name']; ?></p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- search form -->
      <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
          <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form>
      <?php
        $users_menus = array('customer_mgmt', 'vendors_mgmt', 'employees_mgmt', 'users_mgmt');
        $report_main = array('sales_reports', 'purchase_reports', 'employee_reports', 'expense_reports');
        $report_menu = array('sales_reports');
        $empReports = array('employee_reports');
        $acc_menus = array('account_mgmt');
        $prod_section = array('production_section');
        $emp_salary = array('employee_salaries');
        $purchase = array('purchase_wheat', 'purchase_mgmt');
        $expnense = array('expense_sections');
      ?>
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
        <li class="active"><a href="<?php echo SITE_LINK; ?>"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
        <li class="treeview <?php echo main_menu_open('', 'main', $users_menus); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Users Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $users_menus); ?>>
            <li><a href="<?php echo SITE_LINK; ?>customer_mgmt/lists"><i class="fa fa-circle-o"></i> Customer Management</a></li>
            <li><a href="<?php echo SITE_LINK; ?>vendors_mgmt/lists"><i class="fa fa-circle-o"></i> Vendors Management</a></li>
            <li><a href="<?php echo SITE_LINK; ?>employees_mgmt/lists"><i class="fa fa-circle-o"></i> Employees Management</a></li>
            <li><a href="<?php echo SITE_LINK; ?>users_mgmt/lists"><i class="fa fa-circle-o"></i> Admin Users</a></li>
            <li><a href="<?php echo SITE_LINK; ?>users_mgmt/user_permissions"><i class="fa fa-circle-o"></i> User Permissions</a></li>
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('product_mgmt', 'main'); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Product Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('product_mgmt', 'sub'); ?>>
            <li><a href="<?php echo SITE_LINK; ?>product_mgmt/product_category"><i class="fa fa-circle-o"></i> Product Items</a></li>
            <li><a href="<?php echo SITE_LINK; ?>product_mgmt/product_bags"><i class="fa fa-circle-o"></i> Product Bags</a></li>
<!--            <li><a href="<?php echo SITE_LINK; ?>product_mgmt/manage_products"><i class="fa fa-circle-o"></i> Manage Product</a></li>-->
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('', 'main', $purchase); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Purchase Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $purchase); ?>>
            <li><a href="<?php echo SITE_LINK; ?>purchase_wheat/add"><i class="fa fa-circle-o"></i> Purchase Wheat</a></li>
            <li><a href="<?php echo SITE_LINK; ?>purchase_wheat/lists"><i class="fa fa-circle-o"></i> Purchase Wheat List</a></li>
            <li><a href="<?php echo SITE_LINK; ?>purchase_mgmt/machinery"><i class="fa fa-circle-o"></i> Purchase Machinery</a></li>
<!--            <li><a href="#"><i class="fa fa-circle-o"></i> Return Flour</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Purchase of Bandana</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Other Items</a></li>-->
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('', 'main', $prod_section); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Production Section</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $prod_section); ?>>
            <li><a href="<?php echo SITE_LINK; ?>production_section/add_stock"><i class="fa fa-circle-o"></i> Add Stock</a></li>
            <li><a href="<?php echo SITE_LINK; ?>production_section/stock_balance"><i class="fa fa-circle-o"></i> Stock Balance</a></li>
<!--            <li><a href="<?php echo SITE_LINK; ?>production_section/stock_balance_list"><i class="fa fa-circle-o"></i> Stock Balance List</a></li>-->
<!--            <li><a href="<?php echo SITE_LINK; ?>production_section/wheat_processed"><i class="fa fa-circle-o"></i> Wheat Processed</a></li>-->
<!--            <li><a href="#"><i class="fa fa-circle-o"></i> Flour Types</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Cleaning Section</a></li>-->
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('sales_mgmt', 'main'); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Sales Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('sales_mgmt', 'sub'); ?>>
            <li><a href="<?php echo SITE_LINK; ?>sales_mgmt/sales_voucher"><i class="fa fa-circle-o"></i> New Order</a></li>
            <li><a href="<?php echo SITE_LINK; ?>sales_mgmt/issued_order_page"><i class="fa fa-circle-o"></i> Issue Order</a></li>
            <li><a href="<?php echo SITE_LINK; ?>sales_mgmt/order_list"><i class="fa fa-circle-o"></i> Orders List</a></li>
<!--            <li><a href="#"><i class="fa fa-circle-o"></i> Return Flour</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Purchase of Bandana</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Other Items</a></li>-->
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('stock_mgmt', 'main'); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Stock Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('stock_mgmt', 'sub'); ?>>
            <li><a href="<?php echo SITE_LINK; ?>stock_mgmt/stock_for_sales"><i class="fa fa-circle-o"></i> Stock for Sale</a></li>
<!--            <li><a href="#"><i class="fa fa-circle-o"></i> Purchased Stock</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Sale Stock</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Current</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Stock Report</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Value of Stock</a></li>-->
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('', 'main', $acc_menus); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Accounts Section</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $acc_menus); ?>>
            <li><a href="<?php echo SITE_LINK; ?>account_mgmt/account_receivable"><i class="fa fa-circle-o"></i> Accounts Receivable</a></li>
            <li><a href="<?php echo SITE_LINK; ?>account_mgmt/customer_khata"><i class="fa fa-circle-o"></i> Customer Khata</a></li>
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('', 'main', $emp_salary); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Payrol Section</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $emp_salary); ?>>
            <li><a href="<?php echo SITE_LINK; ?>employee_salaries/add"><i class="fa fa-circle-o"></i> Add Salaries</a></li>
            <li><a href="<?php echo SITE_LINK; ?>employee_salaries/records"><i class="fa fa-circle-o"></i> Salaries Records</a></li>
          </ul>
        </li>
        <li class="treeview <?php echo main_menu_open('', 'main', $expnense); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Expense Section</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $expnense); ?>>
            <li><a href="<?php echo SITE_LINK; ?>expense_sections/add_expenses/0/add"><i class="fa fa-circle-o"></i> Add Daily Expenses</a></li>
            <li><a href="<?php echo SITE_LINK; ?>expense_sections/expense_lists"><i class="fa fa-circle-o"></i> Expense List</a></li>
          </ul>
        </li>
<!--        <li class="treeview">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Reports</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="#"><i class="fa fa-circle-o"></i> Daily Report</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Weekly Report</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Sales Report</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Purchase Report</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Inventory Report</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> Account Report</a></li>
          </ul>
        </li>-->
        <li class="treeview <?php echo main_menu_open('', 'main', $report_main); ?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Reports Section</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $report_main); ?>>
            <li class="treeview">
              <a href="#"><i class="fa fa-circle-o"></i> Sales Reports
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $report_menu); ?>>
                <li><a href="<?php echo SITE_LINK; ?>sales_reports/daily_report"><i class="fa fa-circle-o"></i> Daily Sales</a></li>
                <li><a href="<?php echo SITE_LINK; ?>sales_reports/weekly_report"><i class="fa fa-circle-o"></i> Weekly Sales</a></li>
                <li><a href="<?php echo SITE_LINK; ?>sales_reports/monthly_report"><i class="fa fa-circle-o"></i> Monthly Sales</a></li>
                <li><a href="#"><i class="fa fa-circle-o"></i> Annual Sales</a></li>
              </ul>
            </li>
            <li><a href="<?php echo SITE_LINK; ?>purchase_reports/purchase_wheat"><i class="fa fa-circle-o"></i> Purchase Wheat</a></li>
             <li class="treeview">
              <a href="#"><i class="fa fa-circle-o"></i> Employee Reports
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu" <?php echo main_menu_open('', 'sub', $empReports); ?>>
                <li><a href="<?php echo SITE_LINK; ?>employee_reports/list_report"><i class="fa fa-circle-o"></i> Employee List</a></li>
                <li><a href="<?php echo SITE_LINK; ?>employee_reports/salary_report"><i class="fa fa-circle-o"></i> Employee Salary</a></li>
              </ul>
            </li>
            <li><a href="<?php echo SITE_LINK; ?>expense_reports/reports"><i class="fa fa-circle-o"></i> Expense Reports</a></li>
          </ul>
        </li>
        <li class=""><a href="<?php echo SITE_LINK; ?>logins/logout"><i class="fa fa-sign-out"></i> <span>Logout</span></a></li>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>