-- Add brands table for product brands
CREATE TABLE IF NOT EXISTS `brands` (
  `brand_id` int(11) NOT NULL AUTO_INCREMENT,
  `compid` varchar(20) NOT NULL,
  `brand_name` varchar(100) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Add brand_id column to products table
ALTER TABLE `products` 
ADD COLUMN `brand_id` int(11) DEFAULT NULL AFTER `scatid`,
ADD COLUMN `warranty_period` varchar(50) DEFAULT NULL AFTER `warranty`;

-- Insert some default brands
INSERT INTO `brands` (`compid`, `brand_name`, `regby`) VALUES
('1', 'Generic', 1),
('1', 'Samsung', 1),
('1', 'Apple', 1),
('1', 'Sony', 1);
