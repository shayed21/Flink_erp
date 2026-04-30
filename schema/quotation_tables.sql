-- Sales Quotation System Tables
-- Run this SQL to create the quotation tables

CREATE TABLE IF NOT EXISTS `sales_quotations` (
  `sqid` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `compid` int(11) DEFAULT NULL,
  `quotation_no` varchar(50) NOT NULL COMMENT 'Format: QT-2026-0001',
  `sqDate` date DEFAULT NULL,
  `validUntil` date DEFAULT NULL,
  `custid` int(11) DEFAULT NULL,
  `custType` varchar(5) DEFAULT NULL COMMENT 'G=Group, L=Ledger',
  `sLedger` int(11) DEFAULT NULL,
  `slType` varchar(5) DEFAULT NULL,
  `sType` int(11) DEFAULT NULL,
  `eid` int(11) DEFAULT NULL COMMENT 'Sales Representative',
  `tAmount` decimal(15,2) DEFAULT 0.00 COMMENT 'Total Amount',
  `sdiscount` varchar(20) DEFAULT '0',
  `sdisAmount` decimal(15,2) DEFAULT 0.00,
  `delivery` decimal(15,2) DEFAULT 0.00 COMMENT 'Delivery Charge',
  `vat` varchar(20) DEFAULT '0',
  `vAmount` decimal(15,2) DEFAULT 0.00 COMMENT 'VAT Amount',
  `aAmount` decimal(15,2) DEFAULT 0.00 COMMENT 'AIT Amount',
  `note` text DEFAULT NULL,
  `terms` text DEFAULT NULL COMMENT 'Terms and Conditions',
  `scType` int(11) DEFAULT 1 COMMENT '1=Retail, 2=Wholesale',
  `status` enum('Draft','Sent','Accepted','Rejected','Converted','Expired') DEFAULT 'Draft',
  `converted_sale_id` int(11) DEFAULT NULL COMMENT 'Sales ID after conversion',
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sales_quotation_products` (
  `sqpid` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `sqid` int(11) NOT NULL COMMENT 'Quotation ID',
  `pid` int(11) NOT NULL COMMENT 'Product ID',
  `quantity` decimal(15,2) DEFAULT 0.00,
  `sUnit` varchar(50) DEFAULT NULL,
  `pdiscount` varchar(20) DEFAULT '0' COMMENT 'Product Discount',
  `sprice` decimal(15,2) DEFAULT 0.00 COMMENT 'Sale Price',
  `tprice` decimal(15,2) DEFAULT 0.00 COMMENT 'Total Price',
  `regby` int(11) DEFAULT NULL,
  PRIMARY KEY (`sqpid`),
  KEY `idx_sqid` (`sqid`),
  KEY `idx_pid` (`pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add quotation_id column to sales table if not exists
-- This links converted quotations to sales
ALTER TABLE `sales` 
ADD COLUMN IF NOT EXISTS `quotation_id` int(11) DEFAULT NULL COMMENT 'Source quotation ID if converted',
ADD KEY IF NOT EXISTS `idx_quotation_id` (`quotation_id`);
