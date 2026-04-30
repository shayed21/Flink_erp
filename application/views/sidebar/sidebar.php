  <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
      <li class="nav-item has-treeview">
        <a href="<?php echo base_url(); ?>Dashboard" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Dashboard'){ ?> active <?php } ?>">
          <i class="nav-icon fas fa-tachometer-alt"></i>
          <p> Dashboard</p>
        </a>
      </li>
      <?php if($_SESSION['inventory'] == 1){ ?>
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Product' || $_SERVER['REQUEST_URI'] == '/rProduct' || $_SERVER['REQUEST_URI'] == '/fProduct' || $_SERVER['REQUEST_URI'] == '/service' || $_SERVER['REQUEST_URI'] == '/Purchase' || $_SERVER['REQUEST_URI'] == '/Sale' || $_SERVER['REQUEST_URI'] == '/SalesQuotation' || strpos($_SERVER['REQUEST_URI'], 'SalesQuotation') !== false || $_SERVER['REQUEST_URI'] == '/Return' || $_SERVER['REQUEST_URI'] == '/pReturn' || $_SERVER['REQUEST_URI'] == '/Quotation' || $_SERVER['REQUEST_URI'] == '/fRequisition'){ ?> active menu-open<?php } ?>">
          <i class="nav-icon fas fa-warehouse"></i>
          <p> Inventory <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <?php if($_SESSION['product'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Product" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Product'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> All Products</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>rProduct" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/rProduct'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Raw Materials</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>fProduct" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/fProduct'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Finish Goods</p>
            </a>
          </li>
          <?php } if($_SESSION['service'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>service" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/service'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Services</p>
            </a>
          </li>
          <?php } if($_SESSION['purchase'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Purchase" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Purchase'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Purchases</p>
            </a>
          </li>
          <?php } if($_SESSION['sales'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Sale" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Sale'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Sales</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>SalesQuotation" class="nav-link <?php if(strpos($_SERVER['REQUEST_URI'], 'SalesQuotation') !== false || strpos($_SERVER['REQUEST_URI'], 'Quotation') !== false){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Sales Quotations</p>
            </a>
          </li>
          <?php } if($_SESSION['sreturn'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Return" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Return'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Sales Returns</p>
            </a>
          </li>
          <?php } if($_SESSION['preturn'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>pReturn" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/pReturn'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Purchases Returns</p>
            </a>
          </li>
          <?php } ?>
          
        </ul>
      </li>
      <?php } ?>
      <!-- Warranty Management -->
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/warrantyList' || $_SERVER['REQUEST_URI'] == '/checkWarranty' || $_SERVER['REQUEST_URI'] == '/newWarranty'){ ?> active menu-open<?php } ?>">
          <i class="nav-icon fas fa-shield-alt"></i>
          <p> Warranty <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>warrantyList" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/warrantyList'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>All Claims</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>checkWarranty" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/checkWarranty'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Check Warranty</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>newWarranty" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/newWarranty'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>New Claim</p>
            </a>
          </li>
        </ul>
      </li>
      <!-- Service Center -->
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/serviceList' || $_SERVER['REQUEST_URI'] == '/newServiceOrder'){ ?> active menu-open<?php } ?>">
          <i class="nav-icon fas fa-tools"></i>
          <p> Service Center <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>serviceList" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/serviceList'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>All Service Orders</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>newServiceOrder" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/newServiceOrder'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>New Service Order</p>
            </a>
          </li>
        </ul>
      </li>
      <?php if($_SESSION['requisition'] == 1){ ?>
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Requisition'){ ?> active menu-open<?php } ?>">
          <i class="nav-icon fas fa-warehouse"></i>
          <p> Requisition <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <?php if($_SESSION['rmrequisition'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Requisition" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Requisition'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Raw Material Requisition</p>
            </a>
          </li>
          <?php } if($_SESSION['rmdelivery'] == 1){ ?>
          <li class="nav-item">
             <a href="<?php echo base_url(); ?>delivery" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Raw Delivery</p>
              </a>
          </li>
          <?php } if($_SESSION['fgrequisition'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>fRequisition" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/fRequisition'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Finish Goods Requisition</p>
            </a>
          </li>
          <?php } if($_SESSION['fgdelivery'] == 1){ ?>
          <li class="nav-item">
             <a href="<?php echo base_url(); ?>finish_delivery" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Finish Delivery</p>
              </a>
          </li>
          <?php } if($_SESSION['squotation'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>SQuotation" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/SQuotation'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Quotations</p>
            </a>
          </li>
          <?php } ?>
        </ul>
      </li>
       <?php } if($_SESSION['manufacturer'] == 1){ ?>
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Manufacturer'){ ?> active <?php } ?>">
          <i class="nav-icon fas fa-fan"></i>
          <p>Manufacture <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <?php if($_SESSION['omanufacturer'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Manufacturer" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Manufacturer'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Own Manufacturers</p>
            </a>
          </li>
          <?php } if($_SESSION['vmanufacturer'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>VManufacturer" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/VManufacturer'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Vendor Manufacturers</p>
            </a>
          </li>
          <?php } if($_SESSION['otmanufacturer'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>OManufacturer" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/OManufacturer'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Other Manufacturers</p>
            </a>
          </li>
          <?php } if($_SESSION['vendor'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>vendor" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/vendor'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Vendor</p>
            </a>
          </li>
          <?php } if($_SESSION['rmanufacturer'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>RManufacturer" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/RManufacturer'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Receive Manufacturer</p>
            </a>
          </li>
          <?php } if($_SESSION['costing'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Quotation" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Quotation'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p> Costing</p>
            </a>
          </li>
          <?php } ?>
        </ul>
      </li>
      <?php } if($_SESSION['voucher'] == 1){ ?>
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/rVoucher' || $_SERVER['REQUEST_URI'] == '/pVoucher' || $_SERVER['REQUEST_URI'] == '/cVoucher' || $_SERVER['REQUEST_URI'] == '/jVoucher'){ ?> active <?php } ?>">
          <i class="nav-icon fa fa-folder"></i>
          <p> Voucher <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <?php if($_SESSION['rvoucher'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>rVoucher" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/rVoucher'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Receipt Voucher</p>
            </a>
          </li>
          <?php } if($_SESSION['pvoucher'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>pVoucher" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/pVoucher'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Payment Voucher</p>
            </a>
          </li>
          <?php } if($_SESSION['cvoucher'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>cVoucher" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/cVoucher'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Contra Voucher</p>
            </a>
          </li>
          <?php } if($_SESSION['jvoucher'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>jVoucher" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/jVoucher'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Journal Voucher</p>
            </a>
          </li>
          <?php } ?>
        </ul>
      </li>
      <?php } if($_SESSION['accounting'] == 1){ ?>
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/mAType' || $_SERVER['REQUEST_URI'] == '/sAType' || $_SERVER['REQUEST_URI'] == '/cAType' || $_SERVER['REQUEST_URI'] == '/coaReport' || $_SERVER['REQUEST_URI'] == '/journalEntry' || $_SERVER['REQUEST_URI'] == '/balanceSheet' || $_SERVER['REQUEST_URI'] == '/incomeStatement' || $_SERVER['REQUEST_URI'] == '/trailBalance' || $_SERVER['REQUEST_URI'] == '/generalLedger' || $_SERVER['REQUEST_URI'] == '/voucherLedger'){ ?> active <?php } ?>">
          <i class="nav-icon fas fa-balance-scale"></i>
          <p> Accounting <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <?php if($_SESSION['groups'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>mAType" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/mAType'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Groups</p>
            </a>
          </li>
          <?php } if($_SESSION['ledgers'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>sAType" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/sAType'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Ledgers</p>
            </a>
          </li>
          <?php } if($_SESSION['particulars'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>cAType" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/cAType'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Particulars</p>
            </a>
          </li>
          <?php } if($_SESSION['chart_account'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>coaReport" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/coaReport'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Chart of Accounts</p>
            </a>
          </li>
          <!--<li class="nav-item">-->
          <!--  <a href="<?php echo base_url(); ?>journalEntry" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/journalEntry'){ ?> active <?php } ?>">-->
          <!--    <i class="far fa-circle nav-icon"></i>-->
          <!--    <p>Journal Entry</p>-->
          <!--  </a>-->
          <!--</li>-->
          <?php } if($_SESSION['balance_sheet'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>balanceSheet" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/balanceSheet'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Balance Sheet</p>
            </a>
          </li>
          <?php } if($_SESSION['profit_account'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>incomeStatement" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/incomeStatement'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Profit Loss A/C</p>
            </a>
          </li>
          <?php } if($_SESSION['trail_balance'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>trailBalance" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/trailBalance'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Trial Balance</p>
            </a>
          </li>
          <?php } if($_SESSION['general_ledger'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>generalLedger" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/generalLedger'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>General Ledger</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>general2Ledger" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/general2Ledger'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>2nd General Ledger</p>
            </a>
          </li>
          <?php } if($_SESSION['voucher_ledger'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>voucherLedger" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/voucherLedger'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Voucher Ledger</p>
            </a>
          </li>
          <?php } ?>
        </ul>
      </li>
      <?php } if($_SESSION['users'] == 1){ ?>
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Employee' || $_SERVER['REQUEST_URI'] == '/User'  || $_SERVER['REQUEST_URI'] == '/deviceEmployee'){ ?> active <?php } ?>">
          <i class="nav-icon fas fa-users"></i>
          <p> Users <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <?php if($_SESSION['employee'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>Employee" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Employee'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Staff / Employees</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>deviceEmployee" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/deviceEmployee'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Employees (Device)</p>
            </a>
          </li>
          <?php } if($_SESSION['user'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>User" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/User'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Users</p>
            </a>
          </li>
          <?php } ?>
        </ul>
      </li>
      <?php } if($_SESSION['payroll'] == 1){ ?>
      <li class="nav-item">
        <a href="#" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/payroll' || $_SERVER['REQUEST_URI'] == '/sStructure' || $_SERVER['REQUEST_URI'] == '/empPayment' || $_SERVER['REQUEST_URI'] == '/nempPayment' || $_SERVER['REQUEST_URI'] == '/emppReport' || $_SERVER['REQUEST_URI'] == '/empAttend' || $_SERVER['REQUEST_URI'] == '/newempAttend' || $_SERVER['REQUEST_URI'] == '/empAttendMachine' || $_SERVER['REQUEST_URI'] == '/empAReport' || $_SERVER['REQUEST_URI'] == '/leaveDays' || $_SERVER['REQUEST_URI'] == '/lApply' || $_SERVER['REQUEST_URI'] == '/lApplylist' || $_SERVER['REQUEST_URI'] == '/fBonus' || $_SERVER['REQUEST_URI'] == '/pBonus' || $_SERVER['REQUEST_URI'] == '/workDays' || $_SERVER['REQUEST_URI'] == '/offTime'){ ?> active <?php } ?>">
          <i class=" nav-icon fas fa-money-bill-alt"></i>
          <p> Payroll <i class="fas fa-angle-left right"></i></p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>payroll" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/payroll'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <?php if($_SESSION['salarystructure'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>sStructure" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/sStructure'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Salary Structure</p>
            </a>
          </li>
          <?php } if($_SESSION['emp_payment'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>empPayment" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/empPayment' || $_SERVER['REQUEST_URI'] == '/nempPayment'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Employee Payment</p>
            </a>
          </li>
          <?php } if($_SESSION['emp_pay_report'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>emppReport" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/emppReport'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Payment Report</p>
            </a>
          </li>
          <?php } if($_SESSION['emp_attendance'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>empAttend" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/empAttend' || $_SERVER['REQUEST_URI'] == '/newempAttend' || $_SERVER['REQUEST_URI'] == '/empAttendMachine'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Employee Attendance</p>
            </a>
          </li>
          <?php } if($_SESSION['attendance_report'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>empAReport" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/empAReport'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Attendance Report</p>
            </a>
          </li>
          <?php } if($_SESSION['leave_day'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>leaveDays" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/leaveDays'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Leave Day Setup</p>
            </a>
          </li>
          <?php } if($_SESSION['leave_apply'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>lApply" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/lApply'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Leave Apply</p>
            </a>
          </li>
          <?php } if($_SESSION['leave_list'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>lApplylist" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/lApplylist'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Leave Apply List</p>
            </a>
          </li>
          <?php } if($_SESSION['festival_bonus'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>fBonus" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/fBonus'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Festival Bonus</p>
            </a>
          </li>
          <?php } if($_SESSION['performance_bonus'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>pBonus" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/pBonus'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Performance Bonus</p>
            </a>
          </li>
          <?php } if($_SESSION['working_day'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>workDays" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/workDays'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Working Days</p>
            </a>
          </li>
          <?php } if($_SESSION['office_time'] == 1){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>offTime" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/offTime'){ ?> active <?php } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Office Time</p>
            </a>
          </li>
          <?php } ?>
        </ul>
      </li>
      <?php } if($_SESSION['schedule'] == 1){ ?>
      <li class="nav-item">
        <a href="<?php echo base_url(); ?>Workschedule" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Workschedule'){ ?> active <?php } ?>">
          <i class="nav-icon fas fa-balance-scale"></i>
          <p> Work Schedule</p>
        </a>
      </li>
      <?php } if($_SESSION['reports'] == 1){ ?>
      <li class="nav-item">
        <a href="<?php echo base_url(); ?>uReport" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/uReport'){ ?> active <?php } ?>">
          <i class="nav-icon far fa-flag"></i>
          <p> Reports</p>
        </a>
      </li>
      <?php } if($_SESSION['settings'] == 1){ ?>
      <li class="nav-item">
        <a href="<?php echo base_url(); ?>Setting" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/Setting'){ ?> active <?php } ?>">
          <i class="nav-icon fas fa-cog"></i>
          <p> Settings</p>
        </a>
      </li>
      <?php } if($_SESSION['access_setup'] == 1){ ?>
      <li class="nav-item">
        <a href="<?php echo base_url(); ?>userAccess" class="nav-link <?php if($_SERVER['REQUEST_URI'] == '/userAccess'){ ?> active <?php } ?>">
          <i class="nav-icon fas fa-cog"></i>
          <p> Access Setup</p>
        </a>
      </li>
      <?php } ?>
      <li class="nav-item">
        <a href="<?php echo base_url(); ?>Login/logout" class="nav-link">
          <i class="nav-icon far fa-arrow-alt-circle-left"></i>
          <p> Logout</p>
        </a>
      </li>

    </ul>
  </nav>
