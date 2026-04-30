<?php
$host = 'localhost';
$user = 'inflames_demo_erp';
$pass = 'inflames_demo_erp!@#4';
$db = 'inflames_demo_erp';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error . "\n");
}

echo "Connected to database successfully!\n";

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
  UNIQUE KEY `quotation_no` (`quotation_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql1) === TRUE) {
    echo "SUCCESS: Table 'sales_quotations' created!\n";
} else {
    echo "ERROR creating sales_quotations: " . $conn->error . "\n";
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
  PRIMARY KEY (`sqpid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql2) === TRUE) {
    echo "SUCCESS: Table 'sales_quotation_products' created!\n";
} else {
    echo "ERROR creating sales_quotation_products: " . $conn->error . "\n";
}

// Add quotation_id column to sales table
$check = $conn->query("SHOW COLUMNS FROM `sales` LIKE 'quotation_id'");
if ($check->num_rows == 0) {
    $sql3 = "ALTER TABLE `sales` ADD COLUMN `quotation_id` int(11) DEFAULT NULL";
    if ($conn->query($sql3) === TRUE) {
        echo "SUCCESS: Column 'quotation_id' added to sales table!\n";
    } else {
        echo "ERROR adding quotation_id: " . $conn->error . "\n";
    }
} else {
    echo "INFO: Column 'quotation_id' already exists in sales table.\n";
}

$conn->close();
echo "\n=== Migration completed! ===\n";
echo "You can now access Sales Quotations in your ERP.\n";
