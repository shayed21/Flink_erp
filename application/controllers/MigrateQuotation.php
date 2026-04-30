<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class MigrateQuotation extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  }

public function index()
  {
  $this->run();
  }

public function run()
  {
  $results = array();
  
  // Create sales_quotations table
  $sql1 = "CREATE TABLE IF NOT EXISTS `sales_quotations` (
    `sqid` int(11) unsigned NOT NULL AUTO_INCREMENT,
    `compid` int(11) DEFAULT NULL,
    `quotation_no` varchar(50) NOT NULL,
    `sqDate` date DEFAULT NULL,
    `validUntil` date DEFAULT NULL,
    `custid` int(11) DEFAULT NULL,
    `custType` varchar(5) DEFAULT NULL,
    `sLedger` int(11) DEFAULT NULL,
    `slType` varchar(5) DEFAULT NULL,
    `sType` int(11) DEFAULT NULL,
    `eid` int(11) DEFAULT NULL,
    `tAmount` decimal(15,2) DEFAULT 0.00,
    `sdiscount` varchar(20) DEFAULT '0',
    `sdisAmount` decimal(15,2) DEFAULT 0.00,
    `delivery` decimal(15,2) DEFAULT 0.00,
    `vat` varchar(20) DEFAULT '0',
    `vAmount` decimal(15,2) DEFAULT 0.00,
    `aAmount` decimal(15,2) DEFAULT 0.00,
    `note` text DEFAULT NULL,
    `terms` text DEFAULT NULL,
    `scType` int(11) DEFAULT 1,
    `status` enum('Draft','Sent','Accepted','Rejected','Converted','Expired') DEFAULT 'Draft',
    `converted_sale_id` int(11) DEFAULT NULL,
    `converted_at` datetime DEFAULT NULL,
    `converted_by` int(11) DEFAULT NULL,
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    `regby` int(11) DEFAULT NULL,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    `upby` int(11) DEFAULT NULL,
    PRIMARY KEY (`sqid`),
    UNIQUE KEY `quotation_no` (`quotation_no`),
    KEY `idx_compid` (`compid`),
    KEY `idx_custid` (`custid`),
    KEY `idx_status` (`status`),
    KEY `idx_sqDate` (`sqDate`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
  
  if ($this->db->query($sql1)) {
    $results[] = "✓ Table 'sales_quotations' created successfully.";
  } else {
    $results[] = "✗ Error creating 'sales_quotations': " . $this->db->error()['message'];
  }

  // Create sales_quotation_products table
  $sql2 = "CREATE TABLE IF NOT EXISTS `sales_quotation_products` (
    `sqpid` int(11) unsigned NOT NULL AUTO_INCREMENT,
    `sqid` int(11) NOT NULL,
    `pid` int(11) NOT NULL,
    `quantity` decimal(15,2) DEFAULT 0.00,
    `sUnit` varchar(50) DEFAULT NULL,
    `pdiscount` varchar(20) DEFAULT '0',
    `sprice` decimal(15,2) DEFAULT 0.00,
    `tprice` decimal(15,2) DEFAULT 0.00,
    `regby` int(11) DEFAULT NULL,
    PRIMARY KEY (`sqpid`),
    KEY `idx_sqid` (`sqid`),
    KEY `idx_pid` (`pid`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
  
  if ($this->db->query($sql2)) {
    $results[] = "✓ Table 'sales_quotation_products' created successfully.";
  } else {
    $results[] = "✗ Error creating 'sales_quotation_products': " . $this->db->error()['message'];
  }

  // Check if quotation_id column exists in sales table
  $checkColumn = $this->db->query("SHOW COLUMNS FROM `sales` LIKE 'quotation_id'");
  if ($checkColumn->num_rows() == 0) {
    $sql3 = "ALTER TABLE `sales` ADD COLUMN `quotation_id` int(11) DEFAULT NULL";
    if ($this->db->query($sql3)) {
      $results[] = "✓ Column 'quotation_id' added to 'sales' table.";
    } else {
      $results[] = "✗ Error adding 'quotation_id' column: " . $this->db->error()['message'];
    }
  } else {
    $results[] = "✓ Column 'quotation_id' already exists in 'sales' table.";
  }

  // Output results
  echo "<!DOCTYPE html>
  <html>
  <head>
    <title>Quotation System Migration</title>
    <style>
      body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
      .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
      h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
      .result { padding: 10px; margin: 10px 0; border-radius: 4px; }
      .success { background: #d4edda; color: #155724; }
      .error { background: #f8d7da; color: #721c24; }
      .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
      .btn:hover { background: #0056b3; }
    </style>
  </head>
  <body>
    <div class='container'>
      <h1>Quotation System Migration</h1>";
  
  foreach ($results as $result) {
    $class = (strpos($result, '✓') !== false) ? 'success' : 'error';
    echo "<div class='result {$class}'>{$result}</div>";
  }
  
  echo "
      <p><strong>Migration completed!</strong></p>
      <a href='" . base_url('SalesQuotation') . "' class='btn'>Go to Sales Quotations</a>
      <a href='" . base_url('Dashboard') . "' class='btn' style='background: #6c757d;'>Go to Dashboard</a>
    </div>
  </body>
  </html>";
  }

}
