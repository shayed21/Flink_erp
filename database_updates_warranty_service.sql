-- =====================================================
-- DevFlink ERP - Warranty & Service System DB Migration
-- =====================================================

-- Problem types master table
CREATE TABLE IF NOT EXISTS `problem_types` (
  `pt_id` int(11) PRIMARY KEY AUTO_INCREMENT,
  `problem_name` varchar(200) NOT NULL,
  `compid` varchar(20) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Insert some default problem types
INSERT INTO `problem_types` (`problem_name`, `compid`, `status`, `regby`) VALUES
('Hardware Defect', '1', 'Active', 1),
('Software Issue', '1', 'Active', 1),
('Physical Damage', '1', 'Active', 1),
('Manufacturing Defect', '1', 'Active', 1),
('Performance Issue', '1', 'Active', 1),
('Display/Screen Issue', '1', 'Active', 1),
('Battery Issue', '1', 'Active', 1),
('Connectivity Problem', '1', 'Active', 1),
('Other', '1', 'Active', 1);

-- Warranty claims table
CREATE TABLE IF NOT EXISTS `warranty_claims` (
  `wc_id` int(11) PRIMARY KEY AUTO_INCREMENT,
  `compid` varchar(20) NOT NULL,
  `claim_no` varchar(30) NOT NULL,
  `said` int(11) NOT NULL COMMENT 'sales ID (invoice)',
  `invoice` varchar(30) NOT NULL,
  `custid` int(11) NOT NULL,
  `cust_type` varchar(2) NOT NULL DEFAULT 'L',
  `pid` int(11) NOT NULL COMMENT 'product ID',
  `quantity` int(11) NOT NULL DEFAULT 1,
  `claim_date` date NOT NULL,
  `sale_date` date NOT NULL,
  `warranty_expiry` date NOT NULL,
  `pt_id` int(11) DEFAULT NULL COMMENT 'problem type',
  `problem_desc` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending, Approved, Rejected, Fixed, Replaced',
  `resolution` varchar(20) DEFAULT NULL COMMENT 'Fix, Replacement',
  `resolution_note` text DEFAULT NULL,
  `replacement_pid` int(11) DEFAULT NULL COMMENT 'replacement product ID',
  `replacement_qty` int(11) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approved_date` date DEFAULT NULL,
  `resolved_by` int(11) DEFAULT NULL,
  `resolved_date` date DEFAULT NULL,
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Service orders table
CREATE TABLE IF NOT EXISTS `service_orders` (
  `so_id` int(11) PRIMARY KEY AUTO_INCREMENT,
  `compid` varchar(20) NOT NULL,
  `service_no` varchar(30) NOT NULL,
  `customer_name` varchar(200) NOT NULL,
  `customer_mobile` varchar(20) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `pid` int(11) DEFAULT NULL COMMENT 'product being serviced',
  `product_name` varchar(200) DEFAULT NULL,
  `serial_no` varchar(100) DEFAULT NULL,
  `pt_id` int(11) DEFAULT NULL COMMENT 'problem type',
  `problem_desc` text DEFAULT NULL,
  `service_date` date NOT NULL,
  `expected_date` date DEFAULT NULL,
  `completed_date` date DEFAULT NULL,
  `service_charge` float NOT NULL DEFAULT 0,
  `paid_amount` float NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending, In Progress, Completed, Delivered',
  `technician` varchar(200) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `wc_id` int(11) DEFAULT NULL COMMENT 'linked warranty claim (if from warranty)',
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Service spare parts table
CREATE TABLE IF NOT EXISTS `service_spare_parts` (
  `ssp_id` int(11) PRIMARY KEY AUTO_INCREMENT,
  `so_id` int(11) NOT NULL COMMENT 'service order ID',
  `pid` int(11) NOT NULL COMMENT 'spare part product ID',
  `quantity` float NOT NULL DEFAULT 1,
  `price` float NOT NULL DEFAULT 0,
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
