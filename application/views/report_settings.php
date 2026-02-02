<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Report</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Report</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <?php if($_SESSION['sales_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url('saleReport'); ?>" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Sales Report</span>
                          <span class="info-box-number"><?php echo number_format($sale->total, 2); ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['purchase_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url('purchaseReport'); ?>" > 
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Purchase Report</span>
                          <span class="info-box-number"><?php echo number_format($purchase->total, 2); ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['journal_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>jvReports" > 
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Journal Ledger Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['stock_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>stockReport" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="fas fa-layer-group"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Stock Report</span>
                          <span class="info-box-number"><?php echo $stock->total; ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>stockDetailsReport" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="fas fa-layer-group"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Stock Details Report</span>
                          <span class="info-box-number"><?php echo $stock->total; ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['damage_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>damageStock" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="fas fa-layer-group"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Damage Report</span>
                          <span class="info-box-number"><?php echo $stock->total; ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['closing_inventory'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>closeInventory" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Closing Inventory</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['straight_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url('StraightReport'); ?>" >  
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Straight Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['reducing_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url('ReducingReport'); ?>" >
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Reducing Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['equity_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>eSMentReport" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Equity Statement Reports</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['attendance_report'] == 1){ ?>
                  <!--<div class="col-md-3 col-sm-6 col-12">-->
                  <!--  <a href="<?php echo base_url('empAReport'); ?>" > -->
                  <!--    <div class="info-box bg-info">-->
                  <!--      <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>-->
                  <!--      <div class="info-box-content">-->
                  <!--        <span class="info-box-text">Employee Attendance Report</span>-->
                  <!--        <span class="info-box-number"><?php echo $employee; ?></span>-->
                  <!--      </div>-->
                  <!--    </div>-->
                  <!--  </a>-->
                  <!--</div>-->
                  <?php } if($_SESSION['emp_pay_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url('emppReport'); ?>" >  
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Emp. Payment Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['balance_sheet'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>balanceSheet" > 
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Balance Sheet</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['profit_account'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>incomeStatement" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="fas fa-layer-group"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Profit Loss A/C</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['trail_balance'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>trailBalance" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Trail Balance</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['general_ledger'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>generalLedger" >  
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">General Ledger</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['voucher_ledger'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>voucherLedger" >
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Voucher Ledger</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['saletype_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>childSReport" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Sales Type Report</span>
                          <span class="info-box-number"><?php echo number_format($sale->total, 2); ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['bestsale_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>tsProduct" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fab fa-product-hunt"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">BEST SALE PRODUCTS</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['itemsale_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url('saleProduct'); ?>" > 
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">ITEM WISE SALE REPORT</span>
                          <span class="info-box-number"><?php echo number_format($sale->total, 2); ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } if($_SESSION['alert_report'] == 1){ ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>lowStock" > 
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">STOCK ALERT</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  <?php } ?>
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>empReport" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Employee Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>empLedger" > 
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Employee Ledger</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>custReport" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Customer Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>custLedger" > 
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Customer Ledger</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>manufacturerReport" > 
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Own Manufacturer Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>vmanufacturerReport" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Vendor Manufacturer Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>omanufacturerReport" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Others Manufacturer Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>costingReport" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Costing Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>msProduct" > 
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Monthly Product Sales Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>cusReport" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Account Receivable Report</span>
                          <span class="info-box-number"><?php echo $customer; ?></span>
                        </div>
                      </div>
                    </a>
                  </div>

                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>cusLedger" > 
                      <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="far fa-user"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Account Receivable Ledger</span>
                          <span class="info-box-number"><?php echo $customer; ?></span>
                        </div>
                      </div>
                    </a>
                  </div>

                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>supplierReport" > 
                      <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Account Payable Report</span>
                          <span class="info-box-number"><?php echo $supplier; ?></span>
                        </div>
                      </div>
                    </a>
                  </div>

                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url() ?>supplierLedger" > 
                      <div class="info-box bg-danger">
                        <span class="info-box-icon"><i class="far fa-user"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Account Payable Ledger</span>
                          <span class="info-box-number"><?php echo $supplier; ?></span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  <div class="col-md-3 col-sm-6 col-12">
                    <a href="<?php echo base_url(); ?>pdReports" > 
                      <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-chart-pie"></i></span>
                        <div class="info-box-content">
                          <span class="info-box-text">Stock Summary Report</span>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>