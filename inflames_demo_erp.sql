-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 02, 2026 at 07:58 PM
-- Server version: 11.4.9-MariaDB
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inflames_demo_erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_lavels`
--

CREATE TABLE `access_lavels` (
  `ax_id` int(11) NOT NULL,
  `compid` varchar(20) NOT NULL,
  `lavelName` varchar(50) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `access_lavels`
--

INSERT INTO `access_lavels` (`ax_id`, `compid`, `lavelName`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '', 'Supper Admin', 'Active', 1, '2020-09-07 09:10:27', NULL, '2020-09-07 09:10:35'),
(2, '', 'Admin', 'Active', 1, '2020-09-07 09:10:27', NULL, '2020-09-07 09:10:39'),
(3, '1', 'Office Staff', 'Active', 1, '2021-06-07 10:05:18', 1, '2023-05-14 04:31:45'),
(4, '1', 'CRO', 'Active', 1, '2022-01-01 06:45:37', 1, '2023-05-14 04:31:54'),
(5, '1', 'Manager', 'Active', 1, '2023-05-08 13:17:30', NULL, '2023-05-14 04:31:57'),
(11, '1', 'Admin', 'Active', 1, '2023-05-15 11:04:58', 1, '2023-05-15 11:05:07'),
(12, '1', 'Salesman (Showroom)', 'Active', 1, '2023-08-06 10:46:18', 1, '2023-09-06 07:53:54'),
(13, '1', 'Accounts  & Finance  Officer', 'Active', 1, '2023-08-19 13:31:25', 1, '2023-08-19 13:31:51'),
(14, '1', 'Digital Marketeer', 'Active', 1, '2023-08-21 13:29:46', NULL, '2023-08-21 13:29:46'),
(15, '1', 'Production Incharge', 'Active', 1, '2023-08-26 06:07:22', NULL, '2023-08-26 06:07:22'),
(16, '1', 'Distribution Officer', 'Active', 1, '2023-08-26 14:13:40', NULL, '2023-08-26 14:13:40'),
(17, '1', 'Store Officer', 'Active', 1, '2023-08-26 14:54:29', NULL, '2023-08-26 14:54:29'),
(18, '1', 'Commercial', 'Active', 1, '2023-09-04 14:09:16', 1, '2023-09-06 07:54:31'),
(19, '1', 'Accounts (Banglabazar)', 'Active', 1, '2023-09-05 04:17:28', NULL, '2023-09-05 04:17:28'),
(20, '1', 'HR Admin', 'Active', 1, '2023-10-09 06:32:49', NULL, '2023-10-09 06:32:49');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `att_id` int(11) NOT NULL,
  `unit_name` varchar(50) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `access_id` int(11) NOT NULL,
  `department` varchar(50) NOT NULL,
  `access_time` time NOT NULL,
  `access_date` date NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `unit_id` varchar(200) NOT NULL,
  `card` varchar(200) NOT NULL,
  `compid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `book_size`
--

CREATE TABLE `book_size` (
  `bsid` int(11) NOT NULL,
  `compid` varchar(50) DEFAULT NULL,
  `bsName` varchar(100) NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_size`
--

INSERT INTO `book_size` (`bsid`, `compid`, `bsName`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(3, '1', '5.5 x 8.75', 'Active', 1, '2023-08-26 11:57:49', NULL, '2023-08-26 11:57:49'),
(4, '1', '7.2 x 9.4', 'Active', 1, '2023-08-26 11:58:06', NULL, '2023-08-26 11:58:06'),
(7, '4', '8.25\" X 10.80\"', 'Active', 17, '2023-08-28 03:40:22', NULL, '2023-08-28 03:40:22'),
(8, '1', '8.25\" X 10.80\"', 'Active', 1, '2023-08-31 13:59:35', NULL, '2023-08-31 13:59:35'),
(9, '8', '7.2\" X 9.3\"', 'Active', 52, '2023-10-11 12:26:05', NULL, '2023-10-11 12:26:05'),
(10, '8', '8.25\" X 10.80\"', 'Active', 52, '2023-10-22 04:10:24', NULL, '2023-10-22 04:10:24'),
(11, '8', '5.5\" X 8.5\"', 'Active', 52, '2023-10-22 04:10:42', NULL, '2023-10-22 04:10:42');

-- --------------------------------------------------------

--
-- Table structure for table `caccount_type`
--

CREATE TABLE `caccount_type` (
  `catid` int(11) NOT NULL,
  `catName` varchar(100) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `caccount_type`
--

INSERT INTO `caccount_type` (`catid`, `catName`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 'Assets', 1, '2022-10-16 11:01:38', NULL, '2022-10-16 11:01:38'),
(2, 'Liability', 1, '2022-10-16 11:01:38', NULL, '2022-10-16 11:01:38'),
(3, 'Equity', 1, '2022-10-16 11:02:02', NULL, '2022-10-16 11:02:02'),
(4, 'Income', 1, '2022-10-16 11:02:02', NULL, '2022-10-16 11:02:02'),
(5, 'Expenses', 1, '2022-10-16 11:02:17', NULL, '2022-10-16 11:02:17');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `catid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `catName` varchar(50) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`catid`, `compid`, `catName`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(4, '1', 'পেপার', 'Active', 1, '2023-04-09 06:02:07', 1, '2023-08-13 08:51:22'),
(7, '1', 'Printing Item', 'Active', 1, '2023-05-10 06:35:23', 1, '2023-08-31 12:42:45'),
(9, '1', 'ধর্মীয় বই', 'Active', 1, '2023-05-21 06:12:09', NULL, '2023-05-21 06:12:09'),
(10, '1', 'অন্যান্য ধর্মীয় বই', 'Active', 1, '2023-05-21 07:00:02', NULL, '2023-05-21 07:00:02'),
(11, '1', 'আইন বই', 'Active', 1, '2023-05-21 09:29:39', NULL, '2023-05-21 09:29:39'),
(12, '1', 'রাজনীতি, ইতিহাস, জীবনী, উপন্যাস ও অনুবাদ', 'Active', 1, '2023-05-22 07:28:13', NULL, '2023-05-22 07:28:13'),
(19, '1', 'চাকরির বই', 'Active', 1, '2023-08-10 11:45:54', NULL, '2023-08-10 11:45:54'),
(22, '1', 'প্রাইমারী বই', 'Active', 1, '2023-08-27 07:09:54', 1, '2023-08-27 11:25:58'),
(23, '1', 'TLM Product', 'Active', 1, '2023-08-27 10:32:10', NULL, '2023-08-27 10:32:10'),
(27, '1', 'রেজিস্টার', 'Active', 1, '2023-08-29 07:46:05', NULL, '2023-08-29 07:46:05'),
(29, '1', 'কার্ড', 'Active', 1, '2023-09-16 05:28:25', NULL, '2023-09-16 05:28:25'),
(30, '1', 'Four Corner (চার কর্ণার)', 'Active', 1, '2023-09-21 04:51:10', NULL, '2023-09-21 04:51:10'),
(32, '1', 'শেখ রাসেল কর্ণার', 'Active', 1, '2023-10-05 07:16:32', NULL, '2023-10-05 07:16:32'),
(34, '1', 'বঙ্গবন্ধু কর্ণার', 'Active', 1, '2023-10-15 06:45:57', NULL, '2023-10-15 06:45:57'),
(35, '1', 'মুক্তিযুদ্ধ কর্ণার', 'Active', 1, '2023-10-15 06:46:07', NULL, '2023-10-15 06:46:07'),
(36, '1', 'কাটুন ', 'Active', 56, '2023-10-25 12:57:32', NULL, '2023-10-25 12:57:32'),
(37, '1', 'feed', 'Active', 1, '2024-04-08 05:18:55', NULL, '2024-04-08 05:18:55');

-- --------------------------------------------------------

--
-- Table structure for table `child_aledger`
--

CREATE TABLE `child_aledger` (
  `calid` int(11) NOT NULL,
  `caid` int(11) NOT NULL,
  `pAmount` float NOT NULL,
  `depMethod` varchar(30) NOT NULL,
  `depRate` double NOT NULL,
  `assetLife` double NOT NULL,
  `depEffect` date NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `child_atype`
--

CREATE TABLE `child_atype` (
  `caid` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `catid` int(11) NOT NULL,
  `matid` int(11) NOT NULL,
  `satid` int(11) NOT NULL DEFAULT 10,
  `cadetails` mediumtext NOT NULL,
  `chCode` varchar(30) NOT NULL,
  `chMobile` varchar(50) DEFAULT NULL,
  `chEmail` varchar(50) DEFAULT NULL,
  `chAddress` varchar(100) DEFAULT NULL,
  `chCompany` varchar(200) DEFAULT NULL,
  `chType` int(11) NOT NULL COMMENT '1 for dr, 2 for cr',
  `chBalance` float NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) DEFAULT 1,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `up_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `child_atype`
--

INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1, 1, 1, 4, 6, 'Finished Goods', '1', '', '', '', NULL, 1, 0, 'Active', 1, '2023-07-23 06:19:12', NULL, '2023-09-06 04:43:51'),
(2, 1, 1, 4, 6, 'Semi Finished Goods', '2', '', '', '', NULL, 1, 0, 'Active', 1, '2023-07-23 06:19:38', NULL, '2023-09-06 04:43:51'),
(3, 1, 1, 4, 6, 'Raw Material', '3', '', '', '', NULL, 1, 0, 'Active', 1, '2023-07-23 06:19:58', NULL, '2023-09-06 04:43:51'),
(4, 1, 1, 4, 6, 'Wastage', '4', '', '', '', NULL, 1, 0, 'Active', 1, '2023-07-23 06:20:13', NULL, '2023-09-06 04:43:51'),
(6, 1, 5, 9, 34, ' যাতায়াত খরচ', '1', '', '', 'বাংলাবাজার', NULL, 1, 0, 'Active', 1, '2023-08-12 09:35:11', NULL, '2023-09-06 04:43:51'),
(7, 1, 5, 9, 34, 'লেবার খরচ', '2', '', '', 'বাংলাবাজার', NULL, 1, 0, 'Active', 1, '2023-08-12 09:37:46', NULL, '2023-09-06 04:43:51'),
(8, 1, 5, 9, 34, 'পরিবহন খরচ', '3', '', '', 'বাংলাবাজার', NULL, 1, 0, 'Active', 1, '2023-08-12 09:38:58', NULL, '2023-09-06 04:43:51'),
(9, 1, 2, 6, 3, 'Cash in Hand', '1', '', '', 'বাংলাবাজার', '', 1, 0, 'Inactive', 1, '2023-08-12 09:40:06', 56, '2023-10-25 12:10:23'),
(12, 1, 2, 5, 36, 'NDCL Loan', '1', '', '', 'Motijheel Dhaka', '', 2, 724892, 'Active', 1, '2023-08-12 10:18:54', 56, '2023-10-25 12:25:32'),
(13, 1, 2, 5, 36, 'MD  (Managing Director) Sir Loan', '2', '', '', '', '', 2, 2090700, 'Active', 1, '2023-08-12 10:19:09', 56, '2023-10-26 03:19:32'),
(15, 1, 1, 4, 37, 'Premier Bank', '1', '', '', '', NULL, 1, 28901, 'Active', 1, '2023-08-12 10:36:18', NULL, '2023-09-06 04:43:51'),
(16, 1, 1, 4, 37, 'Uttara Bank', '2', '', '', '', NULL, 1, 11699, 'Active', 1, '2023-08-12 10:37:10', NULL, '2023-09-06 04:43:51'),
(17, 1, 1, 4, 38, 'Bkash Office (01752412855)', '1', '01752412855', '', 'Motijheel (Head Office)', NULL, 1, 2847, 'Active', 1, '2023-08-12 10:38:32', 1, '2023-09-17 04:18:31'),
(18, 1, 4, 8, 39, 'Condition Collection', '1', '', '', '', NULL, 1, 20100, 'Active', 1, '2023-08-12 10:42:01', NULL, '2023-09-06 04:43:51'),
(20, 1, 4, 8, 39, 'RedX', '2', '', '', '', NULL, 1, 14213, 'Active', 1, '2023-08-12 10:58:08', NULL, '2023-09-06 04:43:51'),
(21, 1, 1, 4, 5, 'Rokomary. com', '3', '', '', 'বাংলাবাজার', NULL, 1, 40794, 'Active', 1, '2023-08-12 11:38:48', NULL, '2023-09-06 04:43:51'),
(22, 1, 1, 4, 5, 'Khan Store', '4', '', '', 'Palwel Market', NULL, 2, 546985, 'Active', 1, '2023-08-12 11:43:29', NULL, '2023-09-06 04:43:51'),
(24, 1, 1, 4, 5, 'Somon Law Book', '6', '', '', 'Nilkhait Dhaka', NULL, 2, 539570, 'Active', 1, '2023-08-12 11:53:28', NULL, '2023-09-06 04:43:51'),
(25, 1, 1, 4, 5, 'Law Point Nilkhit Dhaka', '7', '', '', 'Law Point Nilkhit Dhaka', NULL, 2, 17032, 'Active', 1, '2023-08-12 11:56:13', NULL, '2023-09-06 04:43:51'),
(26, 1, 1, 4, 5, 'Ain Prokasoni', '8', '', '', 'Nilkhit Dhaka', NULL, 2, 544922, 'Active', 1, '2023-08-12 11:59:35', NULL, '2023-09-06 04:43:51'),
(27, 1, 1, 4, 5, 'Remisi Low Book', '9', '', '', 'Nilkhit Dhaka', NULL, 2, 545759, 'Active', 1, '2023-08-12 12:01:19', NULL, '2023-09-06 04:43:51'),
(28, 1, 1, 4, 5, 'M V Enterprise', '10', '', '', 'Palwel Market', NULL, 2, 62750, 'Active', 1, '2023-08-12 12:02:50', NULL, '2023-09-06 04:43:51'),
(30, 1, 5, 9, 34, 'মেইনটেন্স খরচ', '4', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:04:00', NULL, '2023-09-06 04:43:51'),
(31, 1, 5, 9, 34, 'ষ্টেশনারী ক্রয়', '5', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:05:57', NULL, '2023-09-06 04:43:51'),
(32, 1, 5, 9, 34, 'কন্ডিশন চার্জ', '6', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:07:58', NULL, '2023-09-06 04:43:51'),
(33, 1, 5, 9, 34, 'খাবার পানি( মনির ওয়াটার)', '7', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:09:10', NULL, '2023-09-06 04:43:51'),
(34, 1, 5, 9, 34, 'দান খাতে খরচ', '8', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:10:04', NULL, '2023-09-06 04:43:51'),
(35, 1, 5, 9, 34, 'প্যাকিং বুকিং', '9', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:10:35', NULL, '2023-09-06 04:43:51'),
(37, 1, 5, 9, 34, 'ফটোকপি  বিল', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:14:55', NULL, '2023-09-06 04:43:51'),
(38, 1, 5, 9, 34, 'ডাক খরচ', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:15:57', NULL, '2023-09-06 04:43:51'),
(39, 1, 5, 9, 34, 'কুরিয়ার খরচ', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:16:53', NULL, '2023-09-06 04:43:51'),
(40, 1, 5, 9, 34, 'কাগজ ক্রয়', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:17:37', NULL, '2023-09-06 04:43:51'),
(41, 1, 5, 9, 34, 'এ্যবাকাস তৈরি ', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:18:28', NULL, '2023-09-06 04:43:51'),
(42, 1, 5, 9, 34, 'বই ক্রয়', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:19:24', NULL, '2023-09-06 04:43:51'),
(43, 1, 5, 9, 34, 'সংবাদপত্র ক্রয়', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:20:13', NULL, '2023-09-06 04:43:51'),
(44, 1, 5, 9, 34, 'ছাপা খরচ', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:20:36', NULL, '2023-09-06 04:43:51'),
(45, 1, 5, 9, 34, 'কাটুন ক্রয়', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:21:59', NULL, '2023-09-06 04:43:51'),
(46, 1, 5, 9, 34, 'রেক্সিং ক্রয়', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:22:53', NULL, '2023-09-06 04:43:51'),
(47, 1, 5, 9, 34, 'টেসিং পেপার', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:23:40', NULL, '2023-09-06 04:43:51'),
(48, 1, 5, 9, 34, 'পলিক্রয়', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:24:24', NULL, '2023-09-06 04:43:51'),
(49, 1, 5, 9, 34, 'কাগজ কাটিং', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-13 07:26:37', NULL, '2023-09-06 04:43:51'),
(53, 1, 2, 6, 9, 'Khondokar Book Binding (খন্দকার বুক বাইন্ডিং)', '5', '01715-522005,01', '', '66 No Lokhibazar, Dhaka -1100, 5 No Shridas Lan, Bangla Bazar Dhaka-1100.', '', 2, 1183230, 'Active', 1, '2023-08-16 06:25:29', 1, '2023-10-22 05:04:28'),
(57, 1, 2, 6, 9, 'Azgor Book Binding(আজগর বুক বাইন্ডিং)', '6', '01976-665221', '', '20-Parydas Road, Dhaka-1100.', NULL, 2, 80612, 'Active', 1, '2023-08-20 06:29:05', 1, '2023-10-07 06:07:35'),
(58, 1, 2, 6, 9, 'Solaiman Book Binding (সোলায়মান বুক বাইন্ডিং)', '7', '01926-870679,01', '', '35-JoyChandro Gos Lan, Banglabazar, Dhaka-1100', NULL, 2, 633863, 'Active', 1, '2023-08-20 06:31:15', 1, '2023-10-07 06:08:06'),
(59, 1, 2, 6, 9, 'Hafna Book Binding (হাফসা বুক বাইন্ডিং)', '8', '01715-457416,01', '', '5 No , Shridas Lan, Banglabazar, Dhaka-1100.', NULL, 2, 580697, 'Active', 1, '2023-08-20 06:41:57', 1, '2023-10-07 06:08:54'),
(60, 1, 2, 6, 9, 'S K Printing Press &  Binding(এস কে প্রিন্টিং এন্ড বাইন্ডিং)', '9', '01728-960248', '', '50-Bangla Bazar, Dhaka-1100', '', 2, 7155, 'Active', 1, '2023-08-20 06:44:35', 56, '2023-10-25 11:59:10'),
(61, 1, 2, 6, 9, 'M.Rahman & Brothers( এম রহমান এ্যন্ড ব্রাডার্স)', '10', '01628-569368, 0', '', '37-R.M Das Road(2nd Floor) Shutrapur, Dhaka-1100', NULL, 2, 27744, 'Active', 1, '2023-08-20 06:47:30', 56, '2023-10-12 05:15:21'),
(62, 1, 2, 6, 9, 'Z. R. Enterprise (জেড আর এন্টারপ্রাইজ)', '10', '01812-336786', 'zrenterprise3@gmail.com', '147/A, Arambagh(1st Floor),Motijheel, Dhaka-1000', NULL, 2, 318304, 'Active', 1, '2023-08-20 06:50:05', 1, '2023-10-07 06:08:28'),
(63, 1, 2, 6, 9, 'Alif Product & Accessories(আলিফ প্রোডাক্ট)', '10', '01712-495747,01', 'akterhossain.bd.85@gmail.com', '10/1,10/2 Al- Amin Super Market (3rd Floor) Old Station Road, Fullbaria, Gulistan, Dhaka-1000', NULL, 1, 0, 'Active', 1, '2023-08-20 06:54:41', 1, '2023-09-06 04:43:51'),
(64, 1, 2, 6, 9, 'Creative Book Banding(ক্রিয়েটিব বুক বাইন্ডিং)', '10', '01777-408320', '', '5/1, Shisher Das Len, banglabazar, Dhaka-1000.', '', 1, 389, 'Active', 1, '2023-08-20 06:57:41', 1, '2023-10-29 03:27:32'),
(65, 1, 2, 6, 9, 'Akter Book Binding (আক্তার বুক বাইন্ডিং)', '10', '01492092443', '', '67/1, Nobo Basok Len, Lokhibazar, Shutrapur, Dhaka-1100', NULL, 1, 0, 'Active', 1, '2023-08-20 07:01:05', 1, '2023-09-06 04:43:51'),
(66, 1, 2, 6, 9, 'Biswash Rooling & Binding(বিশ্বাস রোলিং)', '10', '01686-077820, 0', 'shantobd0168@gmail.com', '2-No, Prosonno podar Len, Tati Bazar, Dhaka-1100', NULL, 1, 2891, 'Active', 1, '2023-08-20 07:09:01', 1, '2023-09-06 04:43:51'),
(67, 1, 2, 6, 9, 'Anaf Printing Press ( আনাফ প্রিন্টিং প্রেস)', '10', '01911-777951, 0', '', '16, Shrish Das Lane, Banglabazar , Dhaka-1100', NULL, 2, 83435, 'Active', 1, '2023-08-20 07:12:20', 1, '2023-10-07 06:23:24'),
(68, 1, 2, 6, 9, 'Rajdani Printing press ( রাজধানী প্রিন্টিং প্রেস)', '10', '01871124035', '', '6/1, Patuiatuli Lean, dhaka-1100', NULL, 2, 157400, 'Active', 1, '2023-08-20 07:21:06', 1, '2023-10-07 06:22:56'),
(69, 1, 2, 6, 9, 'Moon Printing (মুন প্রিন্টিং )', '10', '01715-730620', '', '21-No R, M.A Das Road , Shutrapur, Dhaka-1100', '', 1, 344477, 'Active', 1, '2023-08-20 07:22:57', 56, '2023-10-29 10:48:29'),
(70, 1, 2, 6, 9, 'Sunaboru Printing Press (সোনাবরু প্রিন্টিং প্রেস)', '10', '01731-760124', '', '74/1, Ptalakhan Lean, Lokhibazar, Dhaka-1100', NULL, 2, 267810, 'Active', 1, '2023-08-20 07:26:48', 1, '2023-10-07 06:22:27'),
(71, 1, 2, 6, 9, 'S. A Printers  (এস. এ প্রিন্টার্স )', '10', '01936-404621', '', '3/1 Patuiatuli Lean, Kotoatuli, Dhaka-1100', NULL, 2, 164650, 'Active', 1, '2023-08-20 07:29:42', 1, '2023-10-07 06:22:40'),
(72, 1, 2, 6, 9, 'Bangladesh Stationery House & Printing Press.( বাংলাদেশ পেপার এ্যান্ড  ষ্টেশনারী )', '10', '', '', '10, Banglabazr , Dhaka.', NULL, 2, 100000, 'Active', 1, '2023-08-20 07:35:14', 1, '2023-10-15 05:33:21'),
(74, 1, 2, 6, 9, 'Online Printer(অনলাইন পেপার)', '10', '01743351968,017', '', '1 No , KG Gupto Lean, Lokhibazar, Dhaka-1100', '', 2, 0, 'Active', 1, '2023-08-20 07:40:06', 1, '2023-10-29 03:13:50'),
(75, 1, 2, 6, 9, 'M/S Afrin Trading(আফরিন ট্রেডিং)', '10', '01715-522354,01', '', '25, Jindabahar (1st) , Nurjahan paper Market, Nayabazar,  Dhaka-1100', NULL, 2, 1733850, 'Active', 1, '2023-08-20 07:48:09', 1, '2023-10-07 06:30:07'),
(76, 1, 2, 6, 9, 'Shahajan Paper (শাহাজান)', '10', '01915-997023', '', '30/5Jindabahar, 1st lean, Nayabazar, Dhaka-1100', NULL, 2, 167400, 'Active', 1, '2023-08-20 07:52:50', 1, '2023-10-07 06:31:02'),
(77, 1, 2, 6, 9, 'Miraj Paper & Stationary(মেরাজ পেপার  এ্যান্ড ', '10', '01712-841669', '', '37, Bishal Book Coplex, Ground Floor, Bangla Bazar, Dhaka-1100', '', 2, 484605, 'Active', 1, '2023-08-20 07:58:38', 56, '2023-10-29 10:13:51'),
(78, 1, 2, 6, 9, 'Ananda paper House(আনন্দ পেপার হাউজ)', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-20 08:00:34', 1, '2023-09-06 04:43:51'),
(79, 1, 2, 6, 9, 'M/S Bismillaha Paper House.(বিসমিল্লাহ পেপার হাউজ)', '10', '01831-873766, 0', '', '25 Jinda Bahar, 1st Lean, Dulal Market, Nayabazar, Dhaka-1100.', NULL, 1, 0, 'Active', 1, '2023-08-20 08:03:38', 1, '2023-09-06 04:43:51'),
(80, 1, 2, 6, 9, 'Arafat Traders (আরাফাত ট্রেডার্স)', '10', '01713-546309,01', '', '69, Islam Bilding (Under Ground), Bazar Road, Comisonar Goli, Fokirapool, Dhaka-1000. ', NULL, 2, 27500, 'Active', 1, '2023-08-20 08:16:45', 1, '2023-10-07 06:45:51'),
(81, 1, 2, 6, 9, 'New Al-Alamin Chobi Gor.(নিউ আলামিন ছবি ঘর)', '10', '01919-935137, 0', '', '33/1, Puran Palton, Dhaka-1000.', NULL, 1, 0, 'Active', 1, '2023-08-20 08:20:38', 1, '2023-09-06 04:43:51'),
(82, 1, 2, 6, 9, 'Al Kedma Lamination & Flim Cutting.(খিদমা)', '10', '01945521316, 01', '', '34, North Brouk Hal Road (2nd Floor), Mohammad Ali Market, Banglabazar, Dhaka-1100.', NULL, 1, 0, 'Active', 1, '2023-08-20 08:26:16', 1, '2023-09-06 04:43:51'),
(83, 1, 2, 6, 9, 'Masterprint (CTP) (মাস্টার প্রিন্ট)', '10', '01316-196312, 0', '', '37, Banglabazar, Fatema Manson, Uttra Bank Bhaban, 2nd Floor, Dhaka-1000.', NULL, 2, 11470, 'Active', 1, '2023-08-20 09:58:30', 1, '2023-10-07 06:37:59'),
(84, 1, 2, 6, 9, 'Barsha Metal Store(বাশার মেটাল স্টোর)', '10', '01816-419672', '', '101 No, Bongram Road, Dhaka-1203', NULL, 1, 0, 'Active', 1, '2023-08-20 10:00:44', 1, '2023-09-06 04:43:51'),
(86, 1, 2, 6, 9, 'Geo Consult(জি ও কনসান্ট)', '10', '01554-317705,01', '', 'Ka-57/3 Progati Sharani, Noor Mansion, Kuril ( Charuastha), Dhaka-1129', NULL, 1, 0, 'Active', 1, '2023-08-20 10:21:05', 1, '2023-09-06 04:43:51'),
(87, 1, 2, 6, 9, 'M/S. Emran Scientific(ইমরান সাইন্সটিফিকেট)', '10', '01915682373', '', '12, K.M. Das Lane, Tikatuli, Dhaka-1203', NULL, 2, 14100, 'Active', 1, '2023-08-20 10:23:39', 1, '2023-10-07 06:48:11'),
(88, 1, 2, 6, 9, 'Noman Pasting Center(নোমান পেস্টিং)', '10', '01920424091', '', '38, Bangla Bazar(3rd Floor), Dhaka-1100', NULL, 2, 16280, 'Active', 1, '2023-08-20 10:25:30', 1, '2023-10-07 06:41:01'),
(89, 1, 2, 6, 9, 'Zannat Trading Corporation(জনতা ট্রেডিং)', '10', '01711-238872', 'zannattradingcorporation@gmail.com', '28/A-2, Tonindi, Sharcular Road, Motijheel Ba/A, Dhaka-1000.', NULL, 1, 8900, 'Active', 1, '2023-08-20 10:30:41', 1, '2023-09-06 04:43:51'),
(90, 1, 2, 6, 9, 'R. K. Computer & Engineering (আর কে কম্পিউটার)', '10', '01324-711318', '', '15 Banglabazar, Dhaka-1100', NULL, 1, 500, 'Active', 1, '2023-08-20 11:05:03', 1, '2023-09-06 04:43:51'),
(91, 1, 2, 6, 9, 'M/S Shamsar & Brothers (শমসের এ্যন্ড ব্রাদার্স)', '10', '01714-825470, 0', '', 'Camranga Mosgid Market, 1st Lane, Nayabazar, Dhaka-1100.', NULL, 2, 12600, 'Active', 1, '2023-08-20 11:07:50', 1, '2023-10-07 06:31:32'),
(92, 1, 2, 6, 9, 'M/S Ridila Traders(রিদিলা )', '10', '01717-6905442', '', 'Parydas Road(Agroni Bank ), Banglabazar, Dhaka-1100.', NULL, 1, 1780, 'Active', 1, '2023-08-20 11:15:06', 1, '2023-09-06 04:43:51'),
(93, 1, 2, 6, 9, 'M/S Bashed Engineering  Woroks.', '10', '01732-153784', '', '18/1, Waltar Road, Shutrapur, Dhaka-1100.', NULL, 1, 0, 'Active', 1, '2023-08-20 11:18:32', 1, '2023-09-06 04:43:51'),
(94, 1, 2, 6, 9, 'Shamim Electric Engineering, Woroks ', '10', '01742-0984428', '', '39/38, Jubily Super Market, Northburuk  Hal Road, Banglabazar, Dhaka-1100', NULL, 1, 7500, 'Active', 1, '2023-08-20 11:25:24', 1, '2023-09-06 04:43:51'),
(95, 1, 2, 6, 9, 'S K Lamination(এস কে লেমিনেশন)', '10', '01711-026881, 0', '', '23/2, protap Das Lane Shigtola, Banglabazar, Dhaka-1100.', NULL, 1, 0, 'Active', 1, '2023-08-20 11:28:09', 1, '2023-09-06 04:43:51'),
(96, 1, 2, 6, 9, 'M/S Jhorna Printers (ঝরনা পিন্টার্স)', '10', '001712-539826, ', 'jhornaprinters@gmail.com', '119/3, Fakirpool(Sardar Goli)110/A, (Water Tanki Road), Fakirapoo;, Motijheel, Dhaka-1000.', NULL, 2, 159360, 'Active', 1, '2023-08-20 11:35:25', 1, '2023-10-07 06:25:10'),
(97, 1, 2, 6, 9, 'Shekha Seba শিক্ষা সেবা (জুয়েল ইমাম)', '10', '01721-877654, 0', '', 'Babul Tower (2nd Floor), 35, Banglabazar, Dhaka-1100.', NULL, 2, 157422, 'Active', 1, '2023-08-20 11:39:33', 1, '2023-10-07 06:42:52'),
(99, 1, 2, 6, 9, 'Continental Flexo Graphics(কন্টিনেন্টাল)', '10', '01511-470012', 'Continental.se@gmail.com', '100/1(1st Floor), Arambag, Motijheel, Dhaka-Dhaka-1000', NULL, 2, 49960, 'Active', 1, '2023-08-20 11:53:44', 1, '2023-10-05 04:46:20'),
(100, 1, 2, 6, 9, 'Master Simex Paper Limited.(মাস্টার্স সিমেস্ক )', '10', '+8802223350096', 'msplbd@gmail.com', 'Paramount Heights(7th & 15th Floor), 65/2/1, Box Culvert Road Purana Paltan, Dhaka-1000', NULL, 2, 2335310, 'Active', 1, '2023-08-20 12:02:34', 1, '2023-10-07 06:24:43'),
(101, 1, 2, 6, 9, 'রনী গার্মেন্টস( Roni Garments)', '10', '01715-428332', '', 'naya bazar, Dhaka-1100', NULL, 2, 44500, 'Active', 1, '2023-08-20 12:09:46', 1, '2023-10-07 06:48:44'),
(102, 1, 2, 6, 9, 'Unique Stationary.(ইউনিক স্টেশনারী)', '10', '01856-615869', '', 'Shop No #G79, Middle Badda Dhaka-1212', NULL, 2, 37622, 'Active', 1, '2023-08-20 12:12:12', 1, '2023-10-07 06:42:25'),
(103, 1, 2, 6, 9, ' Genius Publication (জিনিয়াস পাবলিকেশন )', '10', '01712-0966899', '', '38 bangla Bazar (2nd Floor) Dhaka-1100', NULL, 2, 15000, 'Active', 1, '2023-08-20 12:14:58', 1, '2023-10-07 06:32:19'),
(104, 1, 2, 6, 9, 'M/S Gazi Enterprise (মেসার্স গাজী এন্টারপ্রাইজ)', '10', '01715-842601', '', '35/1, Kabi Jashim Uddin Road, Motijheel, Dhaka-1217', NULL, 1, 0, 'Active', 1, '2023-08-20 12:16:28', 1, '2023-09-06 04:43:51'),
(105, 1, 2, 6, 9, 'MA Printers (মা প্রির্ন্টার্স)', '10', '01308-699688', 'capakhana@gmail.com', '269/1, Commissioner Lane, Fokirapool, Dhaka-1000', NULL, 1, 0, 'Active', 1, '2023-08-20 12:19:01', 1, '2023-09-06 04:43:51'),
(106, 1, 2, 6, 9, 'Al Amin Tie Cornar (আলামিন টাই কর্ণার)', '10', '01717-915244', '', '11 Bangobondhu, Aneynew, Dhaka-1000', NULL, 1, 0, 'Active', 1, '2023-08-20 12:21:54', 1, '2023-09-06 04:43:51'),
(108, 1, 1, 4, 5, 'Anonna, 38/K , Banglabazar, Dhaka', '10', '', '', '38/k Banglabazer,Dhaka', NULL, 2, 2600, 'Active', 1, '2023-08-22 04:48:53', 1, '2023-09-11 05:06:36'),
(109, 1, 1, 4, 5, 'Md.Mazharul Islam, Razndropur,Gazipur', '10', '', '', 'Razndropur,Gazipur', NULL, 2, 22280, 'Active', 1, '2023-08-23 10:43:26', 1, '2023-09-11 05:07:14'),
(110, 1, 1, 4, 5, 'Arafat Chowdhure, Chock Bazrer,Chattogram', '10', '', '', 'Chock Bazrer,Chattogram', NULL, 2, 2796, 'Active', 1, '2023-08-23 10:44:10', 1, '2023-09-11 05:07:45'),
(111, 1, 1, 4, 5, 'Muttakim, Amin Tower ,Dhaka', '10', '', '', 'Amin Tower ,Dhaka', NULL, 2, 421, 'Active', 1, '2023-08-23 11:17:50', 1, '2023-09-11 05:08:15'),
(112, 1, 1, 4, 5, 'Dhaka Paper, Mymensing', '10', '', '', 'Mymensing', NULL, 2, 3930, 'Active', 1, '2023-08-23 11:18:41', 1, '2023-09-11 05:10:28'),
(113, 1, 1, 4, 5, 'Mr.Basher Sir, Magura Group,Boshundhara', '10', '', '', 'Magura Group,Boshundhara', NULL, 2, 16000, 'Active', 1, '2023-08-23 11:19:33', 1, '2023-09-11 05:11:13'),
(114, 1, 1, 4, 5, 'Mil Barak Shopping Maha, Gandariya, Dhaka', '10', '', '', 'Gandariya, Dhaka', NULL, 2, 14500, 'Active', 1, '2023-08-23 11:20:30', 1, '2023-09-11 05:12:01'),
(115, 1, 1, 4, 5, 'Mr.Abul Baser Sir, BDG,Magura Group', '10', '', '', 'BDG,Magura Group', NULL, 2, 16000, 'Active', 1, '2023-08-23 11:21:54', 1, '2023-09-11 05:12:28'),
(116, 1, 1, 4, 5, 'PallMart, Police Headquarter', '10', '', '', 'Police Headquarter', NULL, 2, 23136, 'Active', 1, '2023-08-23 11:22:45', 1, '2023-09-11 05:12:58'),
(117, 1, 1, 4, 5, 'Basma Book Center, Dhaka', '10', '', '', 'Dhaka', NULL, 2, 1700, 'Active', 1, '2023-08-23 11:23:24', 1, '2023-09-11 05:16:54'),
(118, 1, 1, 4, 5, 'Madrasa Library, Dhaka', '10', '', '', 'Dhaka', NULL, 2, 3400, 'Active', 1, '2023-08-23 11:24:07', 1, '2023-09-11 05:17:30'),
(119, 1, 1, 4, 5, 'Azmain Publication, Dhaka', '10', '', '', 'Dhaka', NULL, 2, 4300, 'Active', 1, '2023-08-23 11:24:40', 1, '2023-09-11 05:18:05'),
(120, 1, 1, 4, 5, 'Ibrahim Khalil Sarker', '10', '', '', ' Kurigram', NULL, 2, 2900, 'Active', 1, '2023-08-23 11:25:22', 1, '2023-09-06 04:43:51'),
(121, 1, 1, 4, 5, 'Ikramul Haque, Khulna', '10', '', '', 'Khulna', NULL, 2, 13840, 'Active', 1, '2023-08-23 11:26:01', 1, '2023-09-11 05:25:37'),
(122, 1, 1, 4, 5, 'Ilias Shaheb,  KKML Staff', '10', '', '', ' KKML Staff', NULL, 2, 1830, 'Active', 1, '2023-08-23 11:28:11', 1, '2023-09-11 05:26:34'),
(123, 1, 1, 4, 5, 'Masud Rana, Marketing Manager, Dhaka', '10', '', '', 'Marketing Manager, Dhaka', NULL, 2, 1360, 'Active', 1, '2023-08-23 11:28:55', 1, '2023-09-11 05:27:10'),
(124, 1, 1, 4, 5, 'Police Line Shopping Mall, Dhaka', '10', '', '', 'Dhaka', NULL, 2, 10400, 'Active', 1, '2023-08-23 11:29:42', 1, '2023-09-11 05:27:43'),
(125, 1, 1, 4, 5, 'KKML Head Office', '10', '', '', 'Motijheel Dhaka', NULL, 2, 3870, 'Active', 1, '2023-08-23 11:30:25', 1, '2023-09-06 04:43:51'),
(126, 1, 2, 6, 9, 'Rokomari.com (রকমারি ডট কম)', '10', '', '', 'Banglabazer, Dhaka.', NULL, 2, 51000, 'Active', 1, '2023-08-23 11:33:56', 1, '2023-10-07 06:49:51'),
(129, 1, 2, 6, 9, 'Noorjahan Printing Press(নূর জাহান প্রিন্টিং)', '10', '', '', '', NULL, 1, 95400, 'Active', 1, '2023-08-23 13:00:22', 1, '2023-09-06 04:43:51'),
(130, 1, 2, 6, 9, 'Aiatualla Press  &  Publication (আয়তুল্লা প্রেস  এন্ড পাবলিকেশন)', '10', '', '', '', NULL, 2, 46500, 'Active', 1, '2023-08-23 13:05:06', 1, '2023-10-07 06:23:54'),
(131, 1, 2, 6, 9, 'J S Printers ( জে এস প্রিন্টার্স )', '10', '', '', '', NULL, 1, 81250, 'Active', 1, '2023-08-23 13:07:11', 1, '2023-09-27 10:07:28'),
(132, 1, 2, 6, 9, 'paper Processing & Packaging (পেপার  প্রসেসিং এন্ড প্যাকেজিং)', '10', '', '', '', NULL, 2, 481044, 'Active', 1, '2023-08-23 13:08:11', 1, '2023-10-07 06:25:46'),
(133, 1, 2, 6, 9, 'Monopur Paper Manufactring Company (MPMC) মনোস পুল পেপার', '10', '', '', '', NULL, 2, 37325, 'Active', 1, '2023-08-23 13:10:00', 1, '2023-10-07 06:29:37'),
(134, 1, 2, 6, 9, 'Jannat Trading Corprotion (জান্নাত ট্রেডিং কর্পোরেশন)', '10', '', '', '', NULL, 2, 4500, 'Active', 1, '2023-08-23 13:18:50', 1, '2023-10-07 06:31:53'),
(135, 1, 2, 6, 9, 'Grand Media -গ্রান্ড মিডিয়া  (পিভিসি ফেস্টূন)', '10', '', '', '', NULL, 2, 3297, 'Active', 1, '2023-08-23 13:20:14', 1, '2023-10-07 06:33:32'),
(136, 1, 2, 6, 9, 'Latif Sheikder লতিফ সিকদার (মরিয়ম ফয়েল )', '10', '01810017111', '', 'শ্রীশদাস লেন,ঢাকা', NULL, 2, 54654, 'Active', 1, '2023-08-23 13:21:31', 1, '2023-10-07 06:33:51'),
(137, 1, 2, 6, 9, 'Samsul Haque শামসুল হক (আলিফ প্লেট মেকিং )', '10', '', '', '', NULL, 2, 17040, 'Active', 1, '2023-08-23 13:22:19', 1, '2023-10-07 06:34:50'),
(138, 1, 1, 4, 56, 'কাজল বুক ডিপো বাংলাবাজার', '1', '', '', 'বাংলাবাজার', NULL, 1, 14610, 'Active', 1, '2023-08-23 13:41:29', NULL, '2023-09-06 04:43:51'),
(139, 1, 1, 4, 56, 'আহমদিয়া লাইব্রেরী  শেরপুর।', '2', '01710-952786', '', 'শেরপুর।', NULL, 1, 13282, 'Active', 1, '2023-08-23 13:42:36', 1, '2023-09-06 04:43:51'),
(140, 1, 1, 4, 56, 'বইঘর, রাজশাহী', '3', '01717017982', '', 'রাজশাহী', NULL, 1, 26635, 'Active', 1, '2023-08-23 13:54:29', 1, '2023-09-06 04:43:51'),
(141, 1, 1, 4, 56, 'ইউনিভার্সিটি লাইব্রেরী , বগুড়া', '4', '01811-767088', '', 'বগুড়া', NULL, 1, 13552, 'Active', 1, '2023-08-23 13:55:23', 1, '2023-09-06 04:43:51'),
(142, 1, 1, 4, 56, 'আকন্দ লাইব্রেরী , ময়মনসিংহ', '5', '01920773297', '', 'ময়মনসিংহ', NULL, 1, 13352, 'Active', 1, '2023-08-23 13:56:35', 1, '2023-09-06 04:43:51'),
(143, 1, 1, 4, 56, 'বই বিচিত্রা, রাজশাহী', '6', '01716-276771, 0', '', 'রাজশাহী', NULL, 1, 31132, 'Active', 1, '2023-08-23 13:57:25', 1, '2023-09-06 04:43:51'),
(144, 1, 1, 4, 56, 'রফিক লাইব্রেরী, কুমিল্লা', '7', '01711313674', '', 'কুমিল্লা', NULL, 1, 13352, 'Active', 1, '2023-08-23 13:58:12', 1, '2023-09-06 04:43:51'),
(145, 1, 1, 4, 56, 'মিন্টু লাইব্রেরী , বরিশাল', '8', '01718169996', '', 'বরিশাল', NULL, 1, 13352, 'Active', 1, '2023-08-23 14:00:24', 1, '2023-09-06 04:43:51'),
(146, 1, 1, 4, 56, 'কলেজ লাইব্রেরী, বরিশাল', '9', '01726-074663', '', 'বরিশাল', NULL, 1, 13352, 'Active', 1, '2023-08-24 03:10:47', NULL, '2023-09-06 04:43:51'),
(147, 1, 1, 4, 56, 'গ্রাজুয়েট লাইব্রেরী, খুলনা', '10', '01939117117', '', 'খুলনা', NULL, 1, 26635, 'Active', 1, '2023-08-24 03:13:39', NULL, '2023-09-06 04:43:51'),
(148, 1, 1, 4, 56, 'বুক সেন্টার, খুলনা', '10', '01923587527', '', 'খুলনা', NULL, 1, 26635, 'Active', 1, '2023-08-24 03:15:02', NULL, '2023-09-06 04:43:51'),
(149, 1, 1, 4, 56, 'সিদ্দিকিয়া লাইব্রেরী, চট্রগ্রাম', '10', '01816836426', '', 'চট্রগ্রাম', NULL, 1, 13352, 'Active', 1, '2023-08-24 03:16:34', NULL, '2023-09-06 04:43:51'),
(150, 1, 1, 4, 56, 'জেনুইন লাইব্রেরী, চট্রগ্রাম ।', '10', '01710935569', '', 'চট্রগ্রাম', NULL, 1, 26635, 'Active', 1, '2023-08-24 03:18:06', NULL, '2023-09-06 04:43:51'),
(151, 1, 1, 4, 56, 'গীতাঞ্জলী প্রকাশনী , মিরপুর ঢাকা।', '10', '01741-44483', '', ' মিরপুর ঢাকা।', NULL, 1, 13280, 'Active', 1, '2023-08-24 03:29:46', NULL, '2023-09-06 04:43:51'),
(152, 1, 1, 4, 56, 'মামুন বুক হাউজ, নীলক্ষেত ঢাকা।', '10', '01707144142', '', 'নীলক্ষেত ঢাকা।', NULL, 1, 13282, 'Active', 1, '2023-08-24 03:31:03', NULL, '2023-09-06 04:43:51'),
(153, 1, 1, 4, 56, 'আলম বুক হাউজ, নীলক্ষেত ঢাকা।', '10', '01710-297564', '', 'নীলক্ষেত ঢাকা।', NULL, 1, 13282, 'Active', 1, '2023-08-24 03:32:18', NULL, '2023-09-06 04:43:51'),
(154, 1, 1, 4, 56, 'নিউ নাহার বুক হাউজ, নীলক্ষেত ঢাকা।', '10', '01743-912674', '', 'নীলক্ষেত ঢাকা।', NULL, 1, 13282, 'Active', 1, '2023-08-24 03:33:45', NULL, '2023-09-06 04:43:51'),
(155, 1, 1, 4, 56, 'মায়শা বুক লিমিটেড, নীলক্ষেত ঢাকা।', '10', '01818-266091', '', 'নীলক্ষেত ঢাকা।', NULL, 1, 13282, 'Active', 1, '2023-08-24 03:35:08', NULL, '2023-09-06 04:43:51'),
(156, 1, 1, 4, 56, 'আদর্শ লাইব্রেরী, ফার্মগেট, ঢাকা।', '10', '01911-471218', '', 'ফার্মগেট, ঢাকা।', NULL, 1, 13282, 'Active', 1, '2023-08-24 03:38:15', NULL, '2023-09-06 04:43:51'),
(157, 1, 1, 4, 56, 'পুলিশ বই বিতান', '10', '', '', '', NULL, 1, 8855, 'Active', 1, '2023-08-24 03:41:49', NULL, '2023-09-06 04:43:51'),
(158, 1, 1, 4, 49, 'Md. Shourov, Chuadanga', '1', '01610-823880', '', 'Chuadanga', NULL, 2, 692, 'Active', 1, '2023-08-24 03:57:55', 1, '2023-09-09 07:50:57'),
(159, 1, 1, 4, 49, 'Nazmunnarhar Motiya, Chuadanga', '2', '01780-216716', '', 'Chuadanga', NULL, 2, 405, 'Active', 1, '2023-08-24 03:58:59', 1, '2023-09-09 07:51:14'),
(160, 1, 1, 4, 49, 'Abdur Rahaman, Madaripur', '3', '01978-567796', '', 'Madaripur', NULL, 2, 261, 'Active', 1, '2023-08-24 03:59:59', 1, '2023-09-09 07:51:42'),
(161, 1, 1, 4, 49, 'Piyas, Mymensing.', '4', '01912-772765', '', 'Mymensing.', NULL, 2, 469, 'Active', 1, '2023-08-24 04:01:00', 1, '2023-09-09 07:52:00'),
(162, 1, 1, 4, 49, 'Akhleruzzaman', '5', '01714588891', '', '', NULL, 2, 540, 'Active', 1, '2023-08-24 04:02:45', 1, '2023-09-09 07:52:18'),
(163, 1, 1, 4, 49, 'Anis , Kushtia', '6', '01818-489307', '', 'Kushtia', NULL, 2, 990, 'Active', 1, '2023-08-24 04:05:08', 1, '2023-09-09 07:52:37'),
(164, 1, 1, 4, 49, 'Palash , Savar Hemayetpur', '7', '01314-689416', '', 'Savar Hemayetpur', NULL, 2, 400, 'Active', 1, '2023-08-24 04:06:30', 1, '2023-09-09 07:53:00'),
(165, 1, 1, 4, 49, 'Nipa Anam,  DOSH Mohakhali', '8', '01703037148', '', 'DOSH Mohakhali', NULL, 2, 229, 'Active', 1, '2023-08-24 04:07:59', 1, '2023-09-09 06:43:33'),
(166, 1, 1, 4, 49, 'Sobuj , Manikgaong, Dhaka', '9', '01883-958138', '', 'Manikgaong', NULL, 2, 449, 'Active', 1, '2023-08-24 04:09:39', 1, '2023-09-09 06:44:06'),
(167, 1, 1, 4, 49, 'Shadin, Narayangaong', '10', '01930680306', '', 'Narayangaong', NULL, 2, 559, 'Active', 1, '2023-08-24 04:14:50', 1, '2023-09-09 06:44:27'),
(168, 1, 1, 4, 49, 'Md. Abdullah, Nawabgaong', '10', '01611468143', '', 'Nawabgaong', NULL, 2, 429, 'Active', 1, '2023-08-24 04:16:28', 1, '2023-09-09 06:44:53'),
(169, 1, 1, 4, 49, 'Shuvo, Sylhet', '10', '01688222373', '', 'Sylhet', NULL, 2, 595, 'Active', 1, '2023-08-24 04:17:40', 1, '2023-09-09 06:52:12'),
(170, 1, 1, 4, 49, 'Mohammad Haidar Ali, Mymenshing', '10', '', '', 'Mymenshing', NULL, 2, 710, 'Active', 1, '2023-08-24 04:18:58', 1, '2023-09-11 03:56:54'),
(171, 1, 1, 4, 49, 'Enam Ahamed, Sylhet', '10', '01993228943', '', 'Sylhet', NULL, 1, 300, 'Active', 1, '2023-08-24 04:19:52', NULL, '2023-09-06 04:43:51'),
(172, 1, 1, 4, 49, 'Rasel,  Mymenshing', '10', '01631940484', '', 'Mymenshing', NULL, 2, 500, 'Active', 1, '2023-08-24 04:20:50', 1, '2023-09-09 06:52:46'),
(173, 1, 1, 4, 49, 'Habibur Rahaman, Khagrachori.', '10', '01635193205', '', 'Khagrachori.', NULL, 2, 1402, 'Active', 1, '2023-08-24 04:22:07', 1, '2023-09-09 07:53:43'),
(174, 1, 1, 4, 49, 'Hasan Mia, Gazipur.', '10', '01306984678', '', 'Gazipur.', NULL, 2, 127, 'Active', 1, '2023-08-24 04:22:56', 1, '2023-09-09 07:54:50'),
(175, 1, 1, 4, 49, 'Amimul Ihan, Narshingdi', '10', '', '', 'Narshingdi', NULL, 1, 610, 'Active', 1, '2023-08-24 04:25:06', NULL, '2023-09-06 04:43:51'),
(176, 1, 1, 4, 49, 'Abdur Hakim, Bogura', '10', '', '', 'Bogura', NULL, 1, 650, 'Active', 1, '2023-08-24 04:27:28', NULL, '2023-09-06 04:43:51'),
(177, 1, 1, 4, 49, 'Shamsur Rahman, Natore.', '10', '', '', 'Natore', NULL, 1, 1400, 'Active', 1, '2023-08-24 04:30:26', NULL, '2023-09-06 04:43:51'),
(178, 1, 1, 4, 49, 'Shoikat Mridha, Munshiganj', '10', '', '', 'Munshiganj', NULL, 1, 650, 'Active', 1, '2023-08-24 04:31:20', NULL, '2023-09-06 04:43:51'),
(179, 1, 1, 4, 49, 'Sabbir, Chittagong', '10', '01864174013', '', 'Chittagong', NULL, 2, 570, 'Active', 1, '2023-08-24 04:32:10', 1, '2023-09-09 07:55:24'),
(180, 1, 1, 4, 49, 'Jahirul Islam, Comilla', '10', '', '', 'Comilla', NULL, 1, 600, 'Active', 1, '2023-08-24 04:33:33', NULL, '2023-09-06 04:43:51'),
(181, 1, 1, 4, 49, 'Rajib, Ukhia, Cox Bazar', '10', '', '', 'Ukhia, Cox Bazar', NULL, 1, 600, 'Active', 1, '2023-08-24 04:34:51', NULL, '2023-09-06 04:43:51'),
(182, 1, 1, 4, 49, 'Rakib Hasan, Kishoreganj.', '10', '', '', 'Kishoreganj.', NULL, 1, 600, 'Active', 1, '2023-08-24 04:35:40', NULL, '2023-09-06 04:43:51'),
(183, 1, 1, 4, 49, 'Shojib Mia, Narayanganj', '10', '', '', 'Narayanganj', NULL, 1, 600, 'Active', 1, '2023-08-24 04:36:28', NULL, '2023-09-06 04:43:51'),
(184, 1, 1, 4, 49, 'Muhammod Anik, South Dhaka', '10', '01954738472', '', 'South Dhaka', NULL, 2, 205, 'Active', 1, '2023-08-24 04:37:11', 1, '2023-09-09 07:56:23'),
(185, 1, 1, 4, 49, 'Riazul Islam, Patukhali.', '10', '', '', 'Patukhali.', NULL, 1, 600, 'Active', 1, '2023-08-24 04:37:50', NULL, '2023-09-06 04:43:51'),
(186, 1, 1, 4, 49, 'Abu Taleb Nui, Chittagong.', '10', '', '', 'Chittagong.', NULL, 1, 600, 'Active', 1, '2023-08-24 04:38:40', NULL, '2023-09-06 04:43:51'),
(187, 1, 1, 4, 49, 'Shamsur Rahaman, Natore', '10', '', '', 'Natore', NULL, 1, 750, 'Active', 1, '2023-08-24 04:39:24', NULL, '2023-09-06 04:43:51'),
(188, 1, 1, 4, 49, 'Sumon, Chapainababganj.', '10', '', '', 'Chapainababganj.', NULL, 1, 600, 'Active', 1, '2023-08-24 04:40:26', NULL, '2023-09-06 04:43:51'),
(189, 1, 1, 4, 49, 'Biplob, Narayanganj.', '10', '01758703024', '', ' Narayanganj.', NULL, 2, 600, 'Active', 1, '2023-08-24 04:41:13', 1, '2023-09-09 07:57:11'),
(190, 1, 1, 4, 49, 'Shahinur Islam, Chittagong', '10', '', '', 'Chittagong', NULL, 1, 600, 'Active', 1, '2023-08-24 04:42:07', NULL, '2023-09-06 04:43:51'),
(191, 1, 1, 4, 49, 'S I Shujon Kumar Chakrobarti, ', '10', '', '', '', NULL, 1, 1350, 'Active', 1, '2023-08-24 04:43:19', NULL, '2023-09-06 04:43:51'),
(192, 1, 1, 4, 49, 'Salma Nur , Noakhali.', '10', '', '', 'Noakhali.', NULL, 1, 600, 'Active', 1, '2023-08-24 04:44:03', NULL, '2023-09-06 04:43:51'),
(193, 1, 1, 4, 49, 'Abu Raihan Shohel, Bagarhat.', '10', '', '', 'Bagarhat.', NULL, 1, 870, 'Active', 1, '2023-08-24 04:44:49', NULL, '2023-09-06 04:43:51'),
(194, 1, 1, 4, 49, 'Boshir Ahmed, Chittagong', '10', '01814250987', '', 'Chittagong', NULL, 2, 100, 'Active', 1, '2023-08-24 04:45:35', 1, '2023-09-09 07:57:48'),
(195, 1, 1, 4, 49, 'Joy Ghosh, Patuakhali.', '10', '', '', ' Patuakhali.', NULL, 1, 1850, 'Active', 1, '2023-08-24 04:46:34', NULL, '2023-09-06 04:43:51'),
(196, 1, 1, 4, 49, 'Shamim, Rajshahi', '10', '', '', 'Rajshahi', NULL, 1, 550, 'Active', 1, '2023-08-24 04:47:12', NULL, '2023-09-06 04:43:51'),
(197, 1, 1, 4, 49, 'Yousuf Jamil, Comilla', '10', '', '', 'Comilla', NULL, 1, 550, 'Active', 1, '2023-08-24 04:47:51', NULL, '2023-09-06 04:43:51'),
(198, 1, 1, 4, 49, 'Fahim Tajwar, Chadpur', '10', '', '', 'Chadpur', NULL, 1, 600, 'Active', 1, '2023-08-24 04:48:32', NULL, '2023-09-06 04:43:51'),
(199, 1, 1, 4, 49, 'BCS Helpline', '10', '', '', '', NULL, 1, 550, 'Active', 1, '2023-08-24 04:49:04', NULL, '2023-09-06 04:43:51'),
(200, 1, 1, 4, 49, 'Fatema Akhter, Rampura', '10', '', '', 'Rampura Dhaka', NULL, 1, 550, 'Active', 1, '2023-08-24 04:49:53', NULL, '2023-09-06 04:43:51'),
(201, 1, 1, 4, 49, 'Rashedul Islam, Borguna.', '10', '', '', 'Borguna.', NULL, 1, 600, 'Active', 1, '2023-08-24 04:50:31', NULL, '2023-09-06 04:43:51'),
(202, 1, 1, 4, 49, 'Mithu, Manikganj.', '10', '', '', ' Manikganj.', NULL, 1, 1100, 'Active', 1, '2023-08-24 04:51:05', NULL, '2023-09-06 04:43:51'),
(203, 1, 1, 4, 49, 'Sharmin Sultana Mim, Faridpur', '10', '', '', 'Faridpur', NULL, 2, 150, 'Active', 1, '2023-08-24 04:51:54', 1, '2023-09-09 07:58:13'),
(215, 1, 1, 4, 40, '1', '10', '', '', 'Shathira', NULL, 1, 0, 'Active', 1, '2023-08-24 05:48:40', 1, '2023-09-09 03:42:09'),
(261, 1, 1, 4, 42, 'Monoronjon Kumar, Noagoan', '1', '', '', 'Noagoan', NULL, 1, 2930, 'Active', 1, '2023-08-24 09:27:53', NULL, '2023-09-06 04:43:51'),
(262, 1, 1, 4, 42, 'Yiar Ali , Khustiya', '2', '', '', 'Khustiya', NULL, 1, 5100, 'Active', 1, '2023-08-24 09:28:54', NULL, '2023-09-06 04:43:51'),
(263, 1, 1, 4, 42, 'Farhad Hossain, Noagon', '3', '', '', 'Noagoan', NULL, 1, 3080, 'Active', 1, '2023-08-24 09:29:54', NULL, '2023-09-06 04:43:51'),
(264, 1, 1, 4, 42, 'Aktaruzzaman , Noagoan', '4', '', '', 'Noagoan', NULL, 1, 2350, 'Active', 1, '2023-08-24 09:30:43', NULL, '2023-09-06 04:43:51'),
(265, 1, 1, 4, 42, 'Abdus Salam, Borguna', '5', '', '', 'Borguna.', NULL, 2, 6645, 'Active', 1, '2023-08-24 09:31:35', 1, '2023-09-09 13:20:24'),
(266, 1, 1, 4, 42, 'Morak Ahmed, Noagoan', '6', '', '', 'Noagoan', NULL, 1, 7805, 'Active', 1, '2023-08-24 09:32:25', NULL, '2023-09-06 04:43:51'),
(267, 1, 1, 4, 42, 'Nilufa Afroja, Kushtia', '7', '0172195222', '', 'Kushtia', NULL, 2, 120, 'Active', 1, '2023-08-24 09:33:51', 1, '2023-09-09 13:20:41'),
(268, 1, 1, 4, 42, 'Mamun, Borguna.', '8', '01735636638', '', ' Borguna.', NULL, 2, 650, 'Active', 1, '2023-08-24 09:34:29', 1, '2023-09-09 13:21:19'),
(269, 1, 1, 4, 42, 'Halifa Akhter, Borguna', '9', '', '', 'Borguna.', NULL, 1, 4900, 'Active', 1, '2023-08-24 09:35:13', NULL, '2023-09-06 04:43:51'),
(270, 1, 1, 4, 42, 'Aminul Islam, Kushtia', '10', '01717-861396', '', 'Kushtia', NULL, 1, 2900, 'Active', 1, '2023-08-24 09:36:12', NULL, '2023-09-06 04:43:51'),
(271, 1, 1, 4, 42, 'Shagorika Ahmed, Borguna', '10', '', '', 'Borguna.', NULL, 1, 5900, 'Active', 1, '2023-08-24 09:38:25', NULL, '2023-09-06 04:43:51'),
(272, 1, 1, 4, 42, 'Jakir Hossain, Borguna', '10', '01720622870', '', 'Borguna.', NULL, 1, 4900, 'Active', 1, '2023-08-24 09:40:22', NULL, '2023-09-06 04:43:51'),
(273, 1, 1, 4, 42, 'Shammi Akhter, Borguna.', '10', '', '', 'Borguna.', NULL, 1, 4930, 'Active', 1, '2023-08-24 09:41:43', NULL, '2023-09-06 04:43:51'),
(274, 1, 1, 4, 42, 'Jebunnesa Khatun , Turag Thana', '10', '', '', 'Turag Thana', NULL, 1, 2410, 'Active', 1, '2023-08-24 11:13:33', NULL, '2023-09-06 04:43:51'),
(275, 1, 1, 4, 42, 'Akhter Banu, Rajshahi', '10', '', '', 'Rajshahi', NULL, 1, 6050, 'Active', 1, '2023-08-24 11:14:19', NULL, '2023-09-06 04:43:51'),
(276, 1, 1, 4, 42, 'Marjan Ferdous, Rajshahi', '10', '', '', 'Rajshahi', NULL, 1, 1150, 'Active', 1, '2023-08-24 11:15:08', NULL, '2023-09-06 04:43:51'),
(277, 1, 1, 4, 42, 'Marufa Begum ,Rajshahi', '10', '', '', 'Rajshahi', NULL, 1, 5600, 'Active', 1, '2023-08-24 11:15:45', NULL, '2023-09-06 04:43:51'),
(278, 1, 1, 4, 42, 'Shamsun Nahar, Rajshahi', '10', '', '', 'Rajshahi', NULL, 1, 130, 'Active', 1, '2023-08-24 11:16:18', NULL, '2023-09-06 04:43:51'),
(299, 1, 2, 6, 9, 'Prsentation প্রেজেন্টেশন (সৌরজগত)', '10', '', '', '', NULL, 1, 0, 'Active', 1, '2023-08-24 13:39:19', 1, '2023-09-23 04:56:33'),
(302, 1, 2, 6, 9, 'Maa Printers', '10', '01931451154', '', 'Fakirapul', NULL, 1, 0, 'Active', 1, '2023-08-31 10:18:57', NULL, '2023-09-06 04:43:51'),
(303, 1, 1, 4, 5, 'Jannatul Absara,', '10', '01709134948', '', 'Bogura Sodor,Nishindara Nuranimour,Omor Faruk School er biporite.', '', 1, 0, 'Active', 16, '2023-08-31 11:29:12', NULL, '2023-09-06 04:43:51'),
(304, 1, 1, 4, 5, 'মহেশব স্বরকারী প্রাথমিক বিদ্যালয়', '10', '01521259210', '', 'আশাশুনি, সাতক্ষীরা', '', 1, 0, 'Active', 22, '2023-09-02 13:00:58', NULL, '2023-09-06 04:43:51'),
(305, 1, 1, 4, 5, 'ইমরান ', '10', '01884795118', '', 'আকাশ তারা, রেললাইন সংগ্লন, বগুড়া সদর , বগুড়া।', '', 1, 0, 'Active', 16, '2023-09-02 14:10:19', NULL, '2023-09-06 04:43:51'),
(306, 1, 1, 4, 5, 'Md Rokon Mia	', '10', '+8801929762248', '', 'Md Rokon Mia College mor Rangpur Gaibandha Saghata Bonapara Bazar Bangladesh Gaibandha', '', 1, 0, 'Active', 1, '2023-09-03 06:49:37', NULL, '2023-09-06 04:43:51'),
(307, 1, 1, 4, 5, 'Rojina Parvin', '10', '01734103486', '', 'কালীগঞ্জ, সাতক্ষীরা', 'বরেয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 16, '2023-09-03 09:35:27', NULL, '2023-09-06 04:43:51'),
(308, 1, 1, 4, 5, 'এ্যাডঃওয়াকিবুল ইসলাম', '10', '01722802764', '', 'কুষ্টিয়া জজকোর্ট, জেলা আইনজীবী সমিতি কুষ্টিয়া,, রুম নং ২০৬ নতুন আইনজীবী ভবন ২য় তলা', '', 1, 0, 'Active', 16, '2023-09-05 09:10:59', NULL, '2023-09-06 04:43:51'),
(309, 1, 1, 4, 5, 'মোহাম্মদ জাহাঙ্গীর আলম', '10', '০১৭৩৮ ৪৭১০২৪', '', 'আমতলী বাজার গোবিন্দগঞ্জ গাইবান্ধ', '', 1, 0, 'Active', 16, '2023-09-05 09:24:13', NULL, '2023-09-06 04:43:51'),
(310, 1, 1, 4, 5, 'Bishnu Hira', '10', '01946767177', '', 'গ্রাম আটজুরী  থানা মোল্লাহাট জেলা বাগেরহাট', '', 1, 0, 'Active', 16, '2023-09-05 09:29:24', NULL, '2023-09-06 04:43:51'),
(311, 1, 1, 4, 5, 'Masudur Rahman', '10', ' 01995810168', '', 'Chittagong town, 2number gate alfalah goli Khulshi thana', '', 1, 0, 'Active', 16, '2023-09-05 10:06:11', NULL, '2023-09-06 04:43:51'),
(312, 1, 1, 4, 5, 'Jahan Rumana', '10', '01710666694', '', 'বাড়ি 30,মুনসুর কোয়ার্টার,বটতলা,বরিশাল।', '', 1, 0, 'Active', 16, '2023-09-05 10:17:48', NULL, '2023-09-06 04:43:51'),
(313, 1, 1, 4, 5, 'এডভোকেট রিপন সরকার', '10', '01922188762', '', 'গ্রাম মাওনা উত্তরপাড়া পোস্ট মাওনা বাজার থানা শ্রীপুর জেলা গাজীপুর', '', 1, 0, 'Active', 16, '2023-09-05 10:32:34', NULL, '2023-09-06 04:43:51'),
(314, 1, 1, 4, 5, 'bellal', '10', '', '', '', '', 1, 0, 'Active', 25, '2023-09-05 11:30:47', NULL, '2023-09-06 04:43:51'),
(315, 1, 1, 4, 5, ' abdullah', '10', '01254125520', '', 'khulna', 'school', 1, 0, 'Active', 25, '2023-09-05 11:37:30', NULL, '2023-09-06 04:43:51'),
(319, 4, 1, 49, 5, 'জাহাঙ্গীর ', '10', '01819939811', '', 'হবিগঞ্জ থানা- চুনারোয়া', '', 1, 0, 'Active', 16, '2023-09-06 07:27:10', NULL, '2023-09-06 09:28:41'),
(324, 4, 1, 4, 49, 'si palash ', '10', '01725315385', '', 'rupgonj sadar fari, narail', '', 1, 0, 'Active', 16, '2023-09-06 08:56:41', NULL, '2023-09-06 09:28:12'),
(325, 4, 1, 4, 49, 'ডা: সামিম রেজা', '10', '01760477022', '', 'কুষ্টিয়া,মহিষকুন্ডি , দৌলতপুর', '', 1, 0, 'Active', 16, '2023-09-06 09:07:17', NULL, '2023-09-06 09:28:08'),
(327, 4, 1, 4, 49, 'আসাদুল মিয়া', '10', '01710619965', '', 'ফোন:০১৭১০৬১৯৯৬৫, ০১৩০৮৪২৩৮২৩, ঠিকানা: বিভাগ :ময়মনসিংহ  জেলা:ময়মনসিংহ  উপজেলা : নান্দাইল', '', 1, 0, 'Active', 16, '2023-09-06 09:36:56', NULL, '2023-09-06 09:36:56'),
(328, 4, 1, 4, 49, 'স্বপন বিশ্বাস ', '10', '01726801170', '', 'বালিগাঁও বাজার, টঙ্গীবাড়ি, মুন্সিগঞ্জ।', '', 1, 0, 'Active', 16, '2023-09-06 09:48:03', NULL, '2023-09-06 09:48:03'),
(329, 4, 1, 4, 49, 'শিমুল ইসলাম', '10', '01835352417', '', 'জেলা, নাটোর,হোম ডিস্ট্রিক্ট, সিংড়া, হাতিযান্দহ,', '', 1, 0, 'Active', 16, '2023-09-06 09:54:20', NULL, '2023-09-06 09:54:20'),
(330, 4, 1, 4, 49, 'MD Sakib', '10', ' 01782543210', '', 'জেলা- Shariatpur পালোংক থানা পুলিশ লাইন ', '', 1, 0, 'Active', 16, '2023-09-06 10:39:08', NULL, '2023-09-06 10:39:08'),
(331, 4, 1, 4, 49, 'রবিউল ইসলাম', '10', '01797758565', '', 'ফৈলজানা, চাটমোহর, পাবনা।', '', 1, 0, 'Active', 16, '2023-09-06 10:46:39', NULL, '2023-09-06 10:46:39'),
(332, 4, 1, 4, 49, 'তাহমিনা আক্তার ', '10', '01712066295', '', 'কুলাউড়া, মৌলভীবাজার ', '', 1, 0, 'Active', 16, '2023-09-06 11:03:45', NULL, '2023-09-06 11:03:45'),
(333, 4, 1, 4, 49, 'লাবনী রানী ', '10', '01731807499', '', '৪৪/ জি,আজিমপুর ছাপড়া মসজিদ , আজিমপুর, ঢাকা। ১২০৫(মোঘল দরবার রেস্টুরেন্ট  অপজিটে)', '', 1, 0, 'Active', 16, '2023-09-06 11:26:21', NULL, '2023-09-06 11:26:21'),
(334, 4, 1, 4, 49, 'শাহজালাল হোসেন ', '10', '01825170271', '', 'লালমাই কুমিল্লা বাঘমড়া', '', 1, 0, 'Active', 16, '2023-09-06 11:46:39', NULL, '2023-09-06 11:46:39'),
(335, 4, 1, 4, 49, 'Md Saydur Rahman', '10', '01739498178', '', '147 crescent road, kalabagan, Dhaka 1205', '', 1, 0, 'Active', 16, '2023-09-06 12:30:07', NULL, '2023-09-06 12:30:07'),
(336, 4, 1, 4, 49, 'বিলকিস আক্তার,  ', '10', '01948382392', '', 'হালুয়াঘাট উত্তর বাজার , উপজেলা ঃ হালুয়াঘাট, জেলা ঃ ময়মনসিংহ,', '', 1, 0, 'Active', 16, '2023-09-06 12:36:59', NULL, '2023-09-06 12:36:59'),
(337, 4, 1, 4, 49, 'সিপ্পন কৃষ্ণ দেব', '10', '01521487945', '', 'প্রযত্নে: সুমন দে, রাজারহাট দূর্গাবাড়ি, পদুয়া রাজারহাট, রাঙ্গুনিয়া, চট্টগ্রাম।', '', 1, 0, 'Active', 16, '2023-09-06 13:08:11', NULL, '2023-09-06 13:08:11'),
(338, 4, 1, 4, 49, 'মোঃ সোহেল মোল্যা', '10', '01955771735', '', 'মহিষখোলা,কালিয়া, নড়াইল', '', 1, 0, 'Active', 16, '2023-09-06 13:45:50', NULL, '2023-09-06 13:45:50'),
(339, 4, 1, 4, 49, 'মোঃ আসাদুজ্জামান,', '10', '01717048887', '', 'নীলফামারী সদর , নীলফামারী', '', 1, 0, 'Active', 16, '2023-09-07 03:58:28', NULL, '2023-09-07 03:58:28'),
(340, 4, 1, 4, 49, 'Md. Fazar Ali', '10', ' 01820299391', '', 'Belashahor, Chandina, Cumilla-3510', '', 1, 0, 'Active', 16, '2023-09-07 06:34:45', NULL, '2023-09-07 06:34:45'),
(341, 4, 1, 4, 49, 'মোছাঃ সুহি আক্তার', '10', '01580632846', '', 'শেরপুর, বগুড়া।', '', 1, 0, 'Active', 16, '2023-09-07 10:47:31', NULL, '2023-09-07 10:47:31'),
(342, 4, 1, 4, 49, 'Md. Rakib', '10', '01735427516', '', 'Address : mirpur 10 (Shawrapara', '', 1, 0, 'Active', 16, '2023-09-07 11:15:53', NULL, '2023-09-07 11:15:53'),
(343, 4, 1, 4, 49, 'মো. রেজাউল করিম', '10', '01712911349', '', 'উপজেলা নির্বাহী অফিসার এর কার্যালয় কাহালু, বগুড়া', '', 1, 0, 'Active', 16, '2023-09-07 12:22:15', NULL, '2023-09-07 12:22:15'),
(344, 4, 1, 4, 49, 'মোঃ ফারভেজ,', '10', '01775844096', '', 'টেপিরচর সরকারী প্রাথমিক বিদ্যালয়, মুন্সিগঞ্জ, সদর', '', 1, 0, 'Active', 16, '2023-09-07 12:26:01', NULL, '2023-09-07 12:26:01'),
(345, 4, 1, 4, 49, 'Jahangir hossen', '10', '01905550750', '', 'Jeshore . Monirampur. Kataltola bazaar', '', 1, 0, 'Active', 16, '2023-09-07 12:28:18', NULL, '2023-09-07 12:28:18'),
(346, 4, 1, 4, 49, 'মহফুজ আলম ', '10', '01634864039', '', 'জেলা-চট্রগ্রাম. চকবাজার  থানা ', '', 1, 0, 'Active', 16, '2023-09-07 12:35:55', NULL, '2023-09-07 12:35:55'),
(347, 4, 1, 4, 49, 'Md. Rakib', '10', '01786863859', '', 'ডোমার নীলফামারী ', '', 1, 0, 'Active', 16, '2023-09-07 13:26:28', NULL, '2023-09-07 13:26:28'),
(348, 4, 1, 4, 49, 'মো: আরিফুল ইসলাম', '10', '01889148424', '', 'সরকার হাট বাজার, মির্জাপুর, হাটহাজারী, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-09-07 13:44:10', NULL, '2023-09-07 13:44:10'),
(349, 4, 1, 4, 49, 'স্বপন কুমার উজ্জল ', '10', '01903860535', '', 'জেলা- মৌলভিবাজার ,সদর কামালপুর বাজার নতুন ব্রজ ', '', 1, 0, 'Active', 16, '2023-09-08 09:18:40', NULL, '2023-09-08 09:18:40'),
(350, 4, 1, 4, 49, 'মোঃ মোস্তাফিজুর রহমান', '10', '01755384001', '', 'জেলা-দিনাজপুর –ফুলবাড়ি থানা, নিমতলি মোর ', '', 1, 0, 'Active', 16, '2023-09-08 09:32:01', NULL, '2023-09-08 09:32:01'),
(351, 4, 1, 4, 49, 'মো: সুরমান শেখ', '10', '01729424651', '', 'মাগুরা সদর থানা', '', 1, 0, 'Active', 16, '2023-09-08 09:37:37', NULL, '2023-09-08 09:37:37'),
(352, 4, 1, 4, 49, 'আমিনা খাতুন', '10', '01726801170', '', 'আদর্শ  সরকারি প্রাথমিক  বিদ্যালয়  পাবনা সদর  পাবনা।', '', 1, 0, 'Active', 16, '2023-09-08 09:51:35', NULL, '2023-09-08 09:51:35'),
(353, 4, 1, 4, 49, 'মোঃরাকিবুল হাসান রনি', '10', '01763069687', '', 'মামুদপুর (মোল্লাবাজার,গুরুদাস পুর,নাটোর।', '', 1, 0, 'Active', 16, '2023-09-08 10:38:21', NULL, '2023-09-08 10:38:21'),
(354, 4, 1, 4, 49, 'নাম সমীর বসু', '10', '01707214672', '', 'আলফাডাঙ্গা, ফরিদপুর।', '', 1, 0, 'Active', 16, '2023-09-08 10:43:47', NULL, '2023-09-08 10:43:47'),
(355, 4, 1, 4, 49, 'কাজী জাফর', '10', '01759603265', '', 'ঠিকানা-মুনসুরপুর, কালীগঞ্জ, গাজীপুর।', '', 1, 0, 'Active', 16, '2023-09-08 10:48:53', NULL, '2023-09-08 10:48:53'),
(356, 4, 1, 4, 49, 'আনোয়ার হোসাইন', '10', '01841327920', '', 'বিসিক,বগুড়া। সদর ', '', 1, 0, 'Active', 16, '2023-09-08 10:57:23', NULL, '2023-09-08 10:57:23'),
(357, 4, 1, 4, 49, 'Md. Shameem Iqbal ', '10', '01769970160', '', 'Jail super  Kishoreganj District Jail  Kishoreganj ', '', 1, 0, 'Active', 16, '2023-09-08 11:02:56', NULL, '2023-09-08 11:02:56'),
(358, 4, 1, 4, 49, 'Shahriar', '10', '01972640773', '', 'Satkhira tala', '', 1, 0, 'Active', 16, '2023-09-08 11:15:47', NULL, '2023-09-08 11:15:47'),
(365, 4, 1, 4, 49, 'সজিব আহম্মেদ', '10', '01786424456', '', 'বগুড়া সদর', '', 1, 0, 'Active', 16, '2023-09-09 03:50:02', NULL, '2023-09-09 03:50:02'),
(366, 1, 1, 4, 47, 'Jakirullah,Rangamati', '1', '01813134741', '', 'Rangamati', NULL, 2, 980, 'Active', 1, '2023-09-09 03:58:58', NULL, '2023-09-09 03:58:58'),
(367, 1, 1, 4, 47, 'Sajol Chandro Das,Hobigaong', '2', '01717140549', '', 'Hobigaong', NULL, 2, 3200, 'Active', 1, '2023-09-09 04:00:27', NULL, '2023-09-09 04:00:27'),
(383, 1, 1, 4, 48, 'Biplop Kumar Kormokar, Tangail Sador', '1', '0116432189', '', 'Tangail Sador', NULL, 2, 11600, 'Active', 1, '2023-09-09 06:18:04', NULL, '2023-09-09 06:18:04'),
(384, 1, 1, 4, 48, 'Abul Hasem Sumon, Serajgaong', '2', '01712569178', '', 'Serajgaong', NULL, 2, 1160, 'Active', 1, '2023-09-09 06:19:13', NULL, '2023-09-09 06:19:13'),
(385, 1, 1, 4, 48, 'Khurshida Alom, Serajgaong', '3', '01725653678', '', 'Serajgaong', NULL, 2, 680, 'Active', 1, '2023-09-09 06:20:27', NULL, '2023-09-09 06:20:27'),
(386, 1, 1, 4, 42, 'Rehena Akter, Kustiya', '10', '01740623490', '', 'Kustiya', NULL, 2, 2365, 'Active', 1, '2023-09-09 06:22:28', 1, '2023-09-09 06:23:27'),
(387, 1, 1, 4, 42, 'Fakrul Alom Motlob, Chadpur', '10', '', '', 'Chadpur', NULL, 2, 5870, 'Active', 1, '2023-09-09 06:24:51', NULL, '2023-09-09 06:24:51'),
(388, 1, 1, 4, 42, 'Nur Alom Motlob, Chadpur', '10', '01710718030', '', 'Chadpur', NULL, 2, 5600, 'Active', 1, '2023-09-09 06:26:05', NULL, '2023-09-09 06:26:05'),
(396, 1, 1, 4, 49, 'Nishat , Moymonshingh', '10', '01670294260', '', ' Moymonshingh', NULL, 2, 550, 'Active', 1, '2023-09-09 06:39:55', NULL, '2023-09-09 06:39:55'),
(397, 1, 1, 4, 49, 'Bul Bul Ahamed, Khulna', '10', '01324711325', '', 'Khulna', NULL, 2, 350, 'Active', 1, '2023-09-09 06:41:19', NULL, '2023-09-09 06:41:19'),
(398, 1, 1, 4, 49, 'Mamun Hossan, Fani', '10', '01726406252', '', ' Fani', NULL, 2, 2800, 'Active', 1, '2023-09-09 06:42:46', NULL, '2023-09-09 06:42:46'),
(399, 1, 1, 4, 49, 'Fahim Ahamed, Dhaka', '10', '01746934818', '', 'Dhaka', NULL, 2, 310, 'Active', 1, '2023-09-09 06:54:51', NULL, '2023-09-09 06:54:51'),
(400, 1, 1, 4, 49, 'Raihan Hossain, Kaligong Gazipur.', '10', '01733156241', '', ' Kaligong Gazipur.', NULL, 1, 930, 'Active', 1, '2023-09-09 06:56:57', NULL, '2023-09-09 06:56:57'),
(401, 1, 1, 4, 49, 'Md. Moin Sharier, Rangpur', '10', '01795658787', '', ' Rangpur', NULL, 2, 270, 'Active', 1, '2023-09-09 06:59:33', NULL, '2023-09-09 06:59:33'),
(402, 1, 1, 4, 49, 'Chakroborty Sonia, Chattogram', '10', '01749140330', '', 'Chattogram', NULL, 2, 650, 'Active', 1, '2023-09-09 07:01:28', NULL, '2023-09-09 07:01:28'),
(403, 1, 1, 4, 49, 'Md. Alom Hossain, Dinajpur', '10', '01762949379', '', 'Dinajpur', NULL, 2, 700, 'Active', 1, '2023-09-09 07:03:19', NULL, '2023-09-09 07:03:19'),
(404, 1, 1, 4, 49, 'Minhazuddin, Tangail.', '10', '01731361661', '', 'Tangail.', NULL, 2, 650, 'Active', 1, '2023-09-09 07:05:07', NULL, '2023-09-09 07:05:07'),
(405, 1, 1, 4, 49, 'Md. Rokon Mia, Gaibandga.', '10', '01929762248', '', 'Gaibandga.', NULL, 2, 385, 'Active', 1, '2023-09-09 07:06:41', NULL, '2023-09-09 07:06:41'),
(406, 1, 1, 4, 49, 'Md. Serajul Islam, Mowlovebazar.', '10', '01712591220', '', 'Mowlovebazar.', NULL, 2, 4050, 'Active', 1, '2023-09-09 07:08:41', NULL, '2023-09-09 07:08:41'),
(407, 1, 1, 4, 49, 'Md. Abdur Rahaman, Jamalpur', '10', '01790660575', '', 'Jamalpur', NULL, 2, 225, 'Active', 1, '2023-09-09 07:10:45', NULL, '2023-09-09 07:10:45'),
(408, 1, 1, 4, 49, 'ASI Gulam Faruque, Maymonshing.', '10', '01782633796', '', 'Maymonshing.', NULL, 2, 750, 'Active', 1, '2023-09-09 07:22:41', NULL, '2023-09-09 07:22:41'),
(409, 1, 1, 4, 49, 'Md. Arefin Hossain, Nowgaon', '10', '01303933767', '', 'Nowgaon', NULL, 2, 225, 'Active', 1, '2023-09-09 07:25:16', NULL, '2023-09-09 07:25:16'),
(410, 1, 1, 4, 49, 'Mostak Ahamed, Shoreyatpur', '10', '01812033106', '', 'Shoreyatpur', NULL, 2, 3500, 'Active', 1, '2023-09-09 07:26:36', NULL, '2023-09-09 07:26:36'),
(411, 1, 1, 4, 49, 'Md. Razibul Islam, Bogura', '10', '01890386543', '', ' Bogura', NULL, 2, 6900, 'Active', 1, '2023-09-09 07:27:45', NULL, '2023-09-09 07:27:45'),
(412, 1, 1, 4, 49, 'Monika Rani, Narail. ', '10', '01775822027', '', ' Narail. ', NULL, 2, 400, 'Active', 1, '2023-09-09 07:29:14', NULL, '2023-09-09 07:29:14'),
(413, 1, 1, 4, 49, 'Paianka Roy, Brahmanbaria', '10', '01741663341', '', 'Brahmanbaria', NULL, 2, 650, 'Active', 1, '2023-09-09 07:32:33', NULL, '2023-09-09 07:32:33'),
(414, 1, 1, 4, 49, 'Fahrnida, Bashkhali', '10', '01874240337', '', 'Bashkhali', NULL, 2, 1300, 'Active', 1, '2023-09-09 07:34:44', NULL, '2023-09-09 07:34:44'),
(415, 1, 1, 4, 49, 'Abu Hurayra, Jamalpur', '10', '01840456225', '', 'Jamalpur', NULL, 2, 3500, 'Active', 1, '2023-09-09 07:35:53', NULL, '2023-09-09 07:35:53'),
(416, 1, 1, 4, 49, 'Shakib , Khagachori', '10', '01679297132', '', ' Khagachori', NULL, 2, 650, 'Active', 1, '2023-09-09 07:37:53', NULL, '2023-09-09 07:37:53'),
(417, 1, 1, 4, 49, 'Taposh Kumer Dey, Norshindhi', '10', '01718597401', '', 'Norshindhi', NULL, 2, 1000, 'Active', 1, '2023-09-09 07:40:25', NULL, '2023-09-09 07:40:25'),
(418, 1, 1, 4, 49, 'Ashraf Zaman, Tangail.', '10', '017124591448', '', 'Tangail.', NULL, 2, 10220, 'Active', 1, '2023-09-09 07:42:21', NULL, '2023-09-09 07:42:21'),
(419, 1, 1, 4, 49, 'Kobir Ahamed, Sylhet', '10', '01745714522', '', 'Sylhet', NULL, 2, 650, 'Active', 1, '2023-09-09 07:43:51', NULL, '2023-09-09 07:43:51'),
(420, 1, 1, 4, 49, 'Towhedul Islam, Joypurhat.', '10', '01702735777', '', 'Joypurhat.', NULL, 2, 650, 'Active', 1, '2023-09-09 07:46:41', NULL, '2023-09-09 07:46:41'),
(421, 1, 1, 4, 49, 'Sabuj Ali ', '10', '01946840142', '', '', NULL, 2, 725, 'Active', 1, '2023-09-09 07:47:45', NULL, '2023-09-09 07:47:45'),
(422, 1, 1, 4, 49, 'Biddutn Boron Das, Shunamgaong.', '10', '01791384096', '', 'Shunamgaong.', NULL, 2, 650, 'Active', 1, '2023-09-09 07:49:16', NULL, '2023-09-09 07:49:16'),
(423, 1, 1, 4, 49, 'Kazi Fakrul Islam, Mirpur -10.', '10', '01889227670', '', 'Mirpur -10.', NULL, 2, 650, 'Active', 1, '2023-09-09 07:50:21', NULL, '2023-09-09 07:50:21'),
(424, 1, 1, 4, 49, 'Md. Mostafa Kamal, Tangi', '10', '01689812850', '', 'Tangi', NULL, 2, 600, 'Active', 1, '2023-09-09 07:59:40', NULL, '2023-09-09 07:59:40'),
(425, 1, 1, 4, 49, 'Sojib Mia, Narainganj', '10', '01851852716', '', 'Narainganj', NULL, 2, 600, 'Active', 1, '2023-09-09 08:00:46', NULL, '2023-09-09 08:00:46'),
(426, 1, 1, 4, 49, 'Shamim , Shewrapara, Dhaka.', '10', '01712009828', '', 'Shewrapara, Dhaka.', NULL, 2, 165, 'Active', 1, '2023-09-09 08:01:58', NULL, '2023-09-09 08:01:58'),
(427, 1, 1, 4, 49, 'Mukta Hena, Gaibanda', '10', '01516408922', '', 'Gaibanda', NULL, 2, 550, 'Active', 1, '2023-09-09 08:03:01', NULL, '2023-09-09 08:03:01'),
(428, 1, 1, 4, 49, 'Momota, Takurgaon', '10', '01727228324', '', 'Takurgaon', NULL, 2, 18200, 'Active', 1, '2023-09-09 08:04:07', NULL, '2023-09-09 08:04:07');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(429, 1, 1, 4, 66, 'Maruf Hossain Dalan, Dhaka.', '1', '', '', 'Dhaka', NULL, 2, 100, 'Active', 1, '2023-09-09 08:15:18', NULL, '2023-09-09 08:15:18'),
(430, 1, 1, 4, 66, 'Jakariya Ahamed, Keranegaong, Dhaka', '2', '', '', ' Keranegaong, Dhaka', NULL, 2, 1100, 'Active', 1, '2023-09-09 08:16:17', NULL, '2023-09-09 08:16:17'),
(431, 1, 1, 4, 66, 'Begum Saleha , Dairy Firm, Dhaka', '3', '', '', 'Dairy Firm, Dhaka', NULL, 2, 880, 'Active', 1, '2023-09-09 08:17:24', NULL, '2023-09-09 08:17:24'),
(432, 1, 1, 4, 66, 'Md. Mostofa Kamal, Dhaka', '4', '', '', 'Dhaka', NULL, 2, 120, 'Active', 1, '2023-09-09 08:18:42', NULL, '2023-09-09 08:18:42'),
(433, 1, 1, 4, 66, 'Naim, Shobujbag', '5', '01675916010', '', 'Shobujbag', NULL, 2, 720, 'Active', 1, '2023-09-09 08:20:55', NULL, '2023-09-09 08:20:55'),
(434, 1, 1, 4, 66, 'Ratena Akhter, Mirpur, Dhaka', '6', '01552327095', '', 'Mirpur, Dhaka', NULL, 2, 2600, 'Active', 1, '2023-09-09 08:22:06', NULL, '2023-09-09 08:22:06'),
(435, 1, 1, 4, 67, 'Mominul Haque Bhuiyan, Comilla', '1', '01672116058', '', ' Comilla', NULL, 2, 4240, 'Active', 1, '2023-09-09 09:34:09', NULL, '2023-09-09 09:34:09'),
(436, 1, 1, 4, 67, 'Jakir hossain, Chadpur', '2', '01772973493', '', 'Chadpur', NULL, 2, 870, 'Active', 1, '2023-09-09 09:35:42', NULL, '2023-09-09 09:35:42'),
(437, 1, 1, 4, 67, 'Rabeya Begum, Nobiganj', '3', '01772027813', '', 'Nobiganj', NULL, 2, 560, 'Active', 1, '2023-09-09 09:36:47', NULL, '2023-09-09 09:36:47'),
(438, 1, 1, 4, 68, 'Azad Enterprise,Hobigaong', '1', '', '', 'Hobigaong', NULL, 2, 1200, 'Active', 1, '2023-09-09 09:39:21', NULL, '2023-09-09 09:39:21'),
(439, 1, 1, 4, 69, 'Kaji Jibon Nahar, Nilfamari', '1', '01712931692', '', 'Nilfamari', NULL, 2, 3600, 'Active', 1, '2023-09-09 09:40:44', NULL, '2023-09-09 09:40:44'),
(440, 1, 1, 4, 5, 'Kaji Store, Shatkhira', '10', '01718405270', '', 'Shatkhira', NULL, 2, 3690, 'Active', 1, '2023-09-09 09:42:32', NULL, '2023-09-09 09:42:32'),
(441, 1, 1, 4, 5, 'BCS Helpline, Chattogram', '10', '01839656692', '', 'Chattogram', NULL, 2, 19800, 'Active', 1, '2023-09-09 09:44:01', 1, '2023-09-11 05:47:47'),
(442, 1, 1, 4, 5, 'Srishty Prokashoni, Natore', '10', '01938866833', '', 'Natore', NULL, 2, 6600, 'Active', 1, '2023-09-09 09:45:39', 1, '2023-09-09 09:46:04'),
(443, 1, 1, 4, 5, 'Kamal Store, Banesshor', '10', '01713719989', '', 'Banesshor', NULL, 2, 19780, 'Active', 1, '2023-09-09 09:47:08', NULL, '2023-09-09 09:47:08'),
(444, 1, 1, 4, 5, 'Dipok Kanti Mollik, Bandorban Sador.', '10', '01813680307', '', 'Bandorban Sador.', NULL, 2, 9000, 'Active', 1, '2023-09-09 09:48:50', NULL, '2023-09-09 09:48:50'),
(445, 1, 1, 4, 5, 'Haque Library, Shirajganj', '10', '01712606094', '', 'Shirajganj', NULL, 2, 1000, 'Active', 1, '2023-09-09 09:49:44', NULL, '2023-09-09 09:49:44'),
(446, 1, 1, 4, 5, 'Imran, Maymonshingh', '10', '01781821211', '', 'Maymonshingh', NULL, 2, 6520, 'Active', 1, '2023-09-09 09:50:53', NULL, '2023-09-09 09:50:53'),
(447, 1, 1, 4, 69, 'Nurul Islam, Chittagong', '2', '', '', 'Chittagong', NULL, 2, 1020, 'Active', 1, '2023-09-09 09:52:14', NULL, '2023-09-09 09:52:14'),
(455, 1, 1, 4, 5, 'Sopna Acharjo, Vhola', '10', '01720353110', '', 'Vhola', NULL, 2, 1230, 'Active', 1, '2023-09-09 10:18:35', NULL, '2023-09-09 10:18:35'),
(457, 1, 1, 4, 47, 'Saiful Islam, Khagrachori', '3', ' 01811620606 ', '', 'Khagrachori', NULL, 2, 2730, 'Active', 1, '2023-09-09 10:21:40', NULL, '2023-09-09 10:21:40'),
(458, 1, 1, 4, 47, 'Abu Jafar, Kawkhali Pirozpur', '4', '01815949945', '', 'Kawkhali Pirozpur', NULL, 2, 460, 'Active', 1, '2023-09-09 10:22:41', NULL, '2023-09-09 10:22:41'),
(459, 1, 1, 4, 47, 'Jounal Abedin, KhagraChori', '5', ' 01553107640 ', '', ' KhagraChori', NULL, 2, 470, 'Active', 1, '2023-09-09 10:24:22', NULL, '2023-09-09 10:24:22'),
(460, 1, 1, 4, 47, 'Md.Helal Uddin,Cumilla', '6', '01817591932', '', 'Cumilla', NULL, 2, 1230, 'Active', 1, '2023-09-09 10:28:49', NULL, '2023-09-09 10:28:49'),
(470, 1, 1, 4, 70, 'Hossain', '1', '01708399191', '', '', NULL, 2, 1960, 'Active', 1, '2023-09-09 10:54:49', NULL, '2023-09-09 10:54:49'),
(471, 1, 1, 4, 70, 'Jehadi Akhtarajjuman, Comilla', '2', '01717262554', '', 'Comilla', NULL, 2, 1065, 'Active', 1, '2023-09-09 10:56:20', NULL, '2023-09-09 10:56:20'),
(472, 1, 1, 4, 70, 'Shajahan Kabir, Shunamganj', '3', '01728113413', '', 'Shunamganj', NULL, 2, 520, 'Active', 1, '2023-09-09 10:57:26', NULL, '2023-09-09 10:57:26'),
(488, 1, 1, 4, 71, 'Mst.Nasima Khatun, Sherpur', '1', '', '', 'Sherpur', NULL, 2, 1200, 'Active', 1, '2023-09-09 11:35:39', NULL, '2023-09-09 11:35:39'),
(489, 1, 1, 4, 71, 'Sahanaz Pervin, Barishal', '2', '', '', 'Barishal', NULL, 2, 2350, 'Active', 1, '2023-09-09 11:38:09', NULL, '2023-09-09 11:38:09'),
(520, 1, 1, 4, 68, 'Md.Riyasad sarker, Khulna', '2', '', '', 'Khulna', NULL, 2, 1600, 'Active', 1, '2023-09-09 13:03:45', NULL, '2023-09-09 13:03:45'),
(521, 1, 1, 4, 68, 'Delowar Hossain, Rajshahi', '3', '', '', 'Rajshahi', NULL, 2, 3020, 'Active', 1, '2023-09-09 13:06:04', NULL, '2023-09-09 13:06:04'),
(522, 1, 1, 4, 68, 'Golam Kabir, Jhalkathi', '4', '', '', 'Jhalkathi', NULL, 2, 5500, 'Active', 1, '2023-09-09 13:07:40', NULL, '2023-09-09 13:07:40'),
(523, 1, 1, 4, 68, 'Abdus Salam, Rajshahi', '5', '', '', 'Rajshahi', NULL, 2, 1630, 'Active', 1, '2023-09-09 13:08:31', NULL, '2023-09-09 13:08:31'),
(524, 1, 1, 4, 68, 'Ahsan Habib, Rajshahi', '6', '', '', 'Rajshahi', NULL, 2, 4200, 'Active', 1, '2023-09-09 13:09:30', NULL, '2023-09-09 13:09:30'),
(525, 1, 1, 4, 48, 'Jahirul Islam, Kamarkhonda Sirazgong', '4', '01705989238', '', 'Sirazgong', NULL, 2, 470, 'Active', 1, '2023-09-09 13:11:20', NULL, '2023-09-09 13:11:20'),
(526, 1, 1, 4, 48, 'Abdur Razzak,Serajgong', '5', ' 01721801517 ', '', 'Serajgong', NULL, 2, 7230, 'Active', 1, '2023-09-09 13:12:22', NULL, '2023-09-09 13:12:22'),
(527, 1, 1, 4, 48, 'Sultana Parvin,Ponchogar', '6', ' 01729942951 ', '', 'Ponchogar', NULL, 2, 470, 'Active', 1, '2023-09-09 13:13:10', NULL, '2023-09-09 13:13:10'),
(528, 1, 1, 4, 48, 'ATM Shorab Hossain, Ponchogar', '7', ' 01717752272 ', '', 'Ponchogar', NULL, 2, 1220, 'Active', 1, '2023-09-09 13:14:22', NULL, '2023-09-09 13:14:22'),
(529, 1, 1, 4, 48, 'lutfa Begum ,Ponchogar', '8', ' 01728867097 ', '', 'Ponchogar', NULL, 2, 870, 'Active', 1, '2023-09-09 13:15:19', NULL, '2023-09-09 13:15:19'),
(530, 1, 1, 4, 48, 'Hasina Khatun,Serajgaong', '9', '', '', 'Serajgaong', NULL, 2, 6310, 'Active', 1, '2023-09-09 13:16:36', NULL, '2023-09-09 13:16:36'),
(531, 1, 1, 4, 48, 'Hasina Khatun,Serajgaong', '10', '', '', 'Serajgaong', NULL, 2, 6310, 'Active', 1, '2023-09-09 13:17:57', NULL, '2023-09-09 13:17:57'),
(532, 1, 1, 4, 48, 'Aulukha bai Shripur,  Magura', '10', ' 01733472597 ', '', 'Magura', NULL, 2, 435, 'Active', 1, '2023-09-09 13:19:10', NULL, '2023-09-09 13:19:10'),
(533, 1, 1, 4, 42, 'Habibur rahaman,Coxbazer', '10', ' 01648688443 ', '', 'Coxbazer', NULL, 2, 1750, 'Active', 1, '2023-09-09 13:22:09', NULL, '2023-09-09 13:22:09'),
(534, 1, 1, 4, 42, 'Delower Hossain,chandina,Comilla', '10', '01818772131', '', 'Comilla', NULL, 2, 830, 'Active', 1, '2023-09-09 13:23:27', NULL, '2023-09-09 13:23:27'),
(535, 1, 1, 4, 70, 'New Growntho Nir,Borura Bazer,Borura', '4', '', '', 'Borura Bazer,Borura', NULL, 2, 3900, 'Active', 1, '2023-09-11 03:19:06', NULL, '2023-09-11 03:19:06'),
(536, 1, 1, 4, 70, 'Prodip Kumer Dey, Chattogram', '5', '', '', 'Chattogram', NULL, 2, 1195, 'Active', 1, '2023-09-11 03:24:49', NULL, '2023-09-11 03:24:49'),
(538, 1, 1, 4, 70, 'AB Library, Dowlotgaong, Laksam', '10', '', '', 'Laksam', '', 2, 11045, 'Active', 1, '2023-09-11 03:29:16', 1, '2023-09-11 03:54:41'),
(540, 1, 1, 4, 70, 'Quran Mahal Laibrary , Rajshahi ', '6', '01817526030', '', 'Rajshahi', NULL, 2, 8800, 'Active', 1, '2023-09-11 03:47:40', NULL, '2023-09-11 03:47:40'),
(541, 1, 1, 4, 70, 'Taj Paper -Laibrary , Feni ', '7', '', '', 'Feni', NULL, 2, 7350, 'Active', 1, '2023-09-11 03:51:44', NULL, '2023-09-11 03:51:44'),
(542, 1, 1, 4, 70, 'Mohammade Library, Cumilla', '8', '', '', 'Cumilla', NULL, 2, 11900, 'Active', 1, '2023-09-11 03:52:56', 1, '2023-09-11 05:49:48'),
(543, 1, 1, 4, 49, 'Sharmin Ahmed, Jamalpur', '10', '', '', 'Jamalpur', NULL, 2, 170, 'Active', 1, '2023-09-11 03:58:22', NULL, '2023-09-11 03:58:22'),
(544, 1, 1, 4, 49, 'Raj Binclu Krishna, Narayongaong', '10', '01713368661', '', ' Narayongaong', NULL, 2, 1645, 'Active', 1, '2023-09-11 04:00:58', NULL, '2023-09-11 04:00:58'),
(553, 1, 1, 4, 5, 'NDC , Magura, Shodor', '10', '', '', 'Magura, Shodor', NULL, 2, 2280, 'Active', 1, '2023-09-11 05:09:50', 1, '2023-09-11 05:48:48'),
(554, 1, 1, 4, 5, 'DGM Sir, Motijhil.', '10', '', '', ' Motijhil.', NULL, 2, 320, 'Active', 1, '2023-09-11 05:15:20', NULL, '2023-09-11 05:15:20'),
(555, 1, 1, 4, 5, 'MD Sir ( Khoshroz Kitab Mahal Ltd),  Motijheel , Dhaka.', '10', '', '', 'Dhaka', NULL, 2, 5950, 'Active', 1, '2023-09-11 05:20:36', 1, '2023-09-11 05:49:12'),
(556, 1, 1, 4, 5, 'Ibrahim Khalil Sarker, Kurigram', '10', '', '', 'Kurigram', NULL, 2, 2900, 'Active', 1, '2023-09-11 05:22:19', NULL, '2023-09-11 05:22:19'),
(557, 1, 1, 4, 5, 'Chairman Sir, Magura Group,Dhaka', '10', '', '', 'Magura Group,Dhaka.', NULL, 2, 1050, 'Active', 1, '2023-09-11 05:23:22', NULL, '2023-09-11 05:23:22'),
(558, 1, 1, 4, 5, 'Md.Jahangir Alam-NDC, Magura', '10', '', '', ' Magura', NULL, 2, 3200, 'Active', 1, '2023-09-11 05:24:55', 1, '2023-09-11 05:48:17'),
(559, 1, 1, 4, 5, 'Police Boi Bitan, Dhaka', '10', '', '', 'Dhaka', NULL, 2, 90000, 'Active', 1, '2023-09-11 05:29:48', NULL, '2023-09-11 05:29:48'),
(560, 1, 1, 4, 5, 'Golam Robbani Patware, Dilkhusha, Dhaka', '10', '', '', 'Dilkhusha, Dhaka', NULL, 2, 1150, 'Active', 1, '2023-09-11 05:43:07', NULL, '2023-09-11 05:43:07'),
(561, 1, 1, 4, 5, 'Shikha Sheba (Juel ) Bangla Bazar, Dhaka.', '10', '', '', 'Bangla Bazar, Dhaka.', NULL, 2, 1764, 'Active', 1, '2023-09-11 05:46:33', NULL, '2023-09-11 05:46:33'),
(562, 1, 1, 4, 67, 'ATM Hasanur Kabir, Gaibandha', '4', '01726850309', '', 'Gaibandha', NULL, 2, 5000, 'Active', 1, '2023-09-11 10:37:47', NULL, '2023-09-11 10:37:47'),
(563, 1, 1, 4, 67, 'Hossain Dhali, Comilla', '5', '01879057438', '', 'Comilla', NULL, 2, 5000, 'Active', 1, '2023-09-11 10:47:13', NULL, '2023-09-11 10:47:13'),
(564, 1, 1, 4, 67, 'Hiron Moy Shorkar Kanti, Gaibandha', '6', '01724554168', '', ' Gaibandha', NULL, 2, 5000, 'Active', 1, '2023-09-11 10:49:10', NULL, '2023-09-11 10:49:10'),
(565, 1, 1, 4, 67, 'Afroja Begum, Gaibandha', '7', '01718315527', '', 'Gaibandha', NULL, 2, 4900, 'Active', 1, '2023-09-11 10:55:42', NULL, '2023-09-11 10:55:42'),
(566, 1, 1, 4, 67, 'Mamun Hasan, Gaibandha', '8', '01712585779', '', ' Gaibandha', NULL, 2, 1770, 'Active', 1, '2023-09-11 10:57:33', NULL, '2023-09-11 10:57:33'),
(567, 4, 1, 4, 49, 'অঞ্জন রাণা গোস্বামী।', '10', '01746585413', '', 'ঠিকানা	যুগানন্দ ভবন,রামকৃষ্ণ মিশন ফরিদপুর সদর ', '', 1, 0, 'Active', 16, '2023-09-16 05:06:33', NULL, '2023-09-16 05:06:33'),
(568, 4, 1, 4, 49, 'Jahirul islam', '10', '01858529214', '', 'Nila Alikhali Police  Camp Teknaf', '', 1, 0, 'Active', 16, '2023-09-16 05:12:32', NULL, '2023-09-16 05:12:32'),
(569, 4, 1, 4, 49, 'মোঃ: আলমগীর হোসেন	', '10', '01728035590', '', 'কোটচাঁদপুর,ঝিনাইদহ', '', 1, 0, 'Active', 16, '2023-09-16 05:23:30', NULL, '2023-09-16 05:23:30'),
(570, 4, 1, 4, 49, 'Md Ruhul Amin Safi', '10', '01704887703	 ', '', 'House 33, Block D, Romjan Market, Bamnertek, Turag, Dhaka', '', 1, 0, 'Active', 16, '2023-09-16 05:25:44', NULL, '2023-09-16 05:25:44'),
(571, 4, 1, 4, 49, 'সামছুল ইসলাম	', '10', '01979097633	', '', 'সূবর্নচর উপজেলা  চরজব্বর থানার ১মিনিট পরে ফায়ার সার্ভিসের সাথে, নোয়াখালী', '', 1, 0, 'Active', 16, '2023-09-16 05:34:52', NULL, '2023-09-16 05:34:52'),
(572, 4, 1, 4, 49, 'অশিনি রায়', '10', '01730319173	 ', '', 'দোহাজারি , চন্দনাইশ, চিটাগং	', '', 1, 0, 'Active', 16, '2023-09-16 05:44:29', NULL, '2023-09-16 05:44:29'),
(573, 4, 1, 4, 49, 'rifat zahan', '10', '01881618392	 ', '', 'chowkbazar, chittagong	', ' ', 1, 0, 'Active', 16, '2023-09-16 05:49:16', NULL, '2023-09-16 05:49:16'),
(574, 4, 1, 4, 49, 'রানা তালুকদার	', '10', '01313003990', '', 'সিরাজগঞ্জ সদর	', '', 1, 0, 'Active', 16, '2023-09-16 05:51:20', NULL, '2023-09-16 05:51:20'),
(575, 4, 1, 4, 49, 'nilima nela.	', '10', '01923229452	', '', 'Dis. Dhaka. Thana.Dhamrai. Vill.kalampur baza	', 'ঠিকানা	Dis. Dhaka. Thana.Dhamrai. Vill.kalampur baza	 ', 1, 0, 'Active', 16, '2023-09-16 05:58:00', 1, '2023-09-16 06:01:00'),
(576, 4, 1, 4, 49, 'শামীম রায়হান	 ', '10', '01918830820', '', 'ঠিকানা	পূর্ব বিনোদটঙ্গী সরকারি প্রাথমিক বিদ্যালয় গ্রামঃ লালডোবা পোস্টঃ মহিষ বাথান  থানাঃ মাদারগঞ্জ  ', '', 1, 0, 'Active', 16, '2023-09-16 06:12:27', 1, '2023-09-16 06:14:06'),
(577, 4, 1, 4, 49, 'মোঃ শুকুর আলী.', '10', '01904 85 7452', '', 'জেলা মাগুরা থানা মাগুরা গ্রাম পাকা কাঞ্চনপুর রাঘব ডাড় ইউনিয়ন', '', 1, 0, 'Active', 16, '2023-09-16 06:15:11', NULL, '2023-09-16 06:15:11'),
(578, 4, 1, 4, 49, 'Shipra ghosh	 ', '10', '01916742302', '', 'Bhawal mirzapur Gazipur	 ', '', 1, 0, 'Active', 16, '2023-09-16 06:31:39', NULL, '2023-09-16 06:31:39'),
(579, 4, 1, 4, 49, 'Toufik Hasan	', '10', '01757151957', '', 'মানিকগঞ্জ জেলার , সিঙ্গাইর উপজেলা,  bridge per hoy police farete ', '', 1, 0, 'Active', 16, '2023-09-16 07:21:45', NULL, '2023-09-16 07:21:45'),
(580, 4, 1, 4, 49, 'এ্যাডভোকেট জাহানারা জামান	', '10', '01993798819	', '', 'কয়রা কোর্ট, খুলনা', '', 1, 0, 'Active', 16, '2023-09-16 07:53:55', NULL, '2023-09-16 07:53:55'),
(581, 4, 1, 4, 49, 'ফয়েজ উদ্দিন	 ', '10', '01927236704	 ', '', 'ঢাকা, নবাবগঞ্জ	 ', '', 1, 0, 'Active', 16, '2023-09-16 08:23:26', NULL, '2023-09-16 08:23:26'),
(582, 4, 1, 4, 49, 'Tariqul Islam Shykot', '10', '01310140166/ 01', '', 'Kabi Kazi Nazrul Islam Hall,  Sher-e-Bangla Agricultural University, Agargaon.	 ', '', 1, 0, 'Active', 16, '2023-09-16 09:27:08', NULL, '2023-09-16 09:27:08'),
(583, 4, 1, 4, 49, 'Mohammad Selim', '10', '01558945257	', '', 'Pallabi Mirpur 11.5 Dhaka', '', 1, 0, 'Active', 16, '2023-09-16 09:40:09', NULL, '2023-09-16 09:40:09'),
(584, 4, 1, 4, 49, 'নাহিদ ফাতেমা	 ', '10', '01729330186', '', 'ঠিকানা	দুলাল চৌধুরী বাড়ি গ্রাম+ডাকঘর:রাখালিয়া,  উপজেলা :রায়পুর, জেলা:লক্ষীপুর।	', '', 1, 0, 'Active', 16, '2023-09-16 10:00:35', NULL, '2023-09-16 10:00:35'),
(585, 4, 1, 4, 49, 'Ataur Rahman	 ', '10', '01767244161', '', 'নতুন হাট চাঁপাইনবাবগঞ্জের সদর	', '', 1, 0, 'Active', 16, '2023-09-16 10:31:39', NULL, '2023-09-16 10:31:39'),
(586, 4, 1, 4, 49, 'রফিক	', '10', '01770224952', '', 'মিরপুর ১, ব্লক এইচ, রোড ৮', '', 1, 0, 'Active', 16, '2023-09-16 10:37:47', NULL, '2023-09-16 10:37:47'),
(587, 4, 1, 4, 49, 'মহসিন সরকার	', '10', '01765664301', '', 'রাণীখার, আখাউড়া, ব্রাহ্মণবাড়িয়া', '', 1, 0, 'Active', 16, '2023-09-16 11:20:07', NULL, '2023-09-16 11:20:07'),
(588, 4, 1, 4, 49, 'Sazzat Hossain', '10', '01917385234', '', 'Uttar Kewar Govt.Primary school, Sadar, Munshiganj', '', 1, 0, 'Active', 16, '2023-09-16 11:33:14', NULL, '2023-09-16 11:33:14'),
(589, 4, 1, 4, 49, 'রানা তালুকদার	', '10', '01313003990', '', 'সিরাজগঞ্জ সদর', '', 1, 0, 'Active', 16, '2023-09-16 12:26:09', NULL, '2023-09-16 12:26:09'),
(590, 4, 1, 4, 49, 'Ning thowai marma', '10', '01893035828	', '', 'Naikhonchori, Sonaichari,Bottoli,Dacth Bangla Bank', '', 1, 0, 'Active', 16, '2023-09-16 12:27:40', NULL, '2023-09-16 12:27:40'),
(591, 4, 1, 4, 49, 'সোহেল আহমেদ তারেক	 ', '10', '01646513500', '', 'কচুয়া, চাঁদপুর	 ', '', 1, 0, 'Active', 16, '2023-09-17 04:05:06', NULL, '2023-09-17 04:05:06'),
(592, 4, 1, 4, 49, 'Nafisa Nawal probha	', '10', '01627619516', '', 'House no 07, road no 05, Rupnagar R/A, Mirpur	', '', 1, 0, 'Active', 16, '2023-09-17 04:12:27', NULL, '2023-09-17 04:12:27'),
(593, 1, 1, 4, 37, 'Islami Bank Ltd.', '3', '', '', 'Bangla Bazar, Dhaka.', NULL, 1, 0, 'Active', 1, '2023-09-17 04:12:44', NULL, '2023-09-17 04:12:44'),
(594, 1, 1, 4, 38, 'Bkash Mer ( 01325096034 )', '2', '01325096034 ', '', 'Khoshroz Kitab Mahal Limited', NULL, 1, 0, 'Active', 1, '2023-09-17 04:19:59', NULL, '2023-09-17 04:19:59'),
(595, 4, 1, 4, 49, 'তারিকুল ইসলাম', '10', '01817576085', '', '৩১ শ্যামলী, রোড নং-৩, ঢাকা-১২০৭	', '', 1, 0, 'Active', 16, '2023-09-17 04:40:21', NULL, '2023-09-17 04:40:21'),
(596, 4, 1, 4, 49, 'আব্দুল্লাহ', '10', '01615467387', '', 'লাহিনি পাড়া মোড় কুমারখালী, কুস্টিয়া', '', 1, 0, 'Active', 16, '2023-09-17 05:09:49', NULL, '2023-09-17 05:09:49'),
(597, 4, 1, 4, 49, 'স্বপন বিশ্বাস	', '10', '01726801170', '', 'বালিগাঁও বাজার, টঙ্গীবাড়ি, মুন্সিগঞ্জ।	 ', '', 1, 0, 'Active', 16, '2023-09-17 05:32:17', NULL, '2023-09-17 05:32:17'),
(598, 4, 1, 4, 49, 'মোঃ ওমর ফারুক', '10', '01923613691 / 0', '', 'শাসুল আলমের মোড় উত্তর নরসিংপুর পুর, বক্তাবলী ঘাটের কাছে। কাশিপুর, নারায়ণগঞ্জ সদর, নারায়ণগঞ্জ	', '', 1, 0, 'Active', 16, '2023-09-17 05:38:27', NULL, '2023-09-17 05:38:27'),
(599, 4, 1, 4, 49, 'RUBEL AHMAD', '10', '01739969826', '', 'KHAN TRADER\'S RAMPASHA ROAD NOTUN BAZAR BISHWANATH . SYLHET', '', 1, 0, 'Active', 16, '2023-09-17 05:40:55', NULL, '2023-09-17 05:40:55'),
(600, 4, 1, 4, 49, 'sabbir', '10', '01622235788	', '', 'uttara sector 12', '', 1, 0, 'Active', 16, '2023-09-17 05:54:48', NULL, '2023-09-17 05:54:48'),
(601, 4, 1, 4, 49, 'Mahamoda Akter	', '10', '01769556037', '', 'Meherpur pouroshova Meherpur	 ', '', 1, 0, 'Active', 16, '2023-09-17 06:03:19', NULL, '2023-09-17 06:03:19'),
(602, 4, 1, 4, 49, 'মো. রুস্তম আলী', '10', '01718360059', '', 'তক্তারচালা বাজার,  সখিপুর,  টাংগাইল', '', 1, 0, 'Active', 16, '2023-09-17 06:20:44', NULL, '2023-09-17 06:20:44'),
(603, 4, 1, 4, 49, 'মোহাম্মদ রেজাউল করিম	', '10', '01754562070', '', ' কুতুবদিয়া কক্সবাজার', '', 1, 0, 'Active', 16, '2023-09-17 06:30:02', NULL, '2023-09-17 06:30:02'),
(604, 4, 1, 4, 49, 'আবু সাঈম অভি', '10', '01792101997', '', 'মোঃ আবু সাঈম অভি  বিদ্যালয়ঃ কালীগঞ্জ শ্রীমন্ত সঃপ্রাঃবিঃ  গ্রামঃ ঠাকুরগঞ্জ  উপজেলাঃ ডিমলা জেলাঃ নীলফ', '', 1, 0, 'Active', 16, '2023-09-17 07:25:17', NULL, '2023-09-17 07:25:17'),
(605, 4, 1, 4, 49, 'সাহিদা আক্তার', '10', '01716222636', '', '৮৫নং নয়ানগর সরকারি  প্রাথমিক বিদ্যালয়,পোঃ মির্জাপুর বাজার (১৭০৩),কালিয়াকৈর  গাজীপুর।  (মির্জাপুর  বা', '', 1, 0, 'Active', 16, '2023-09-17 07:51:56', 1, '2023-09-17 08:22:13'),
(606, 4, 1, 4, 49, 'কান্তা রাণী	 ', '10', '01855330530', '', 'কক্সবাজার, চকরিয়া সদর উপজেলা', '', 1, 0, 'Active', 16, '2023-09-17 08:18:55', NULL, '2023-09-17 08:18:55'),
(607, 4, 1, 4, 49, 'আবু সায়েম', '10', '01740153787	', '', 'জেলা: দিনাজপুর, থানা: নবাবগঞ্জ গ্রাম :ভাদুরিয়াই	', '', 1, 0, 'Active', 16, '2023-09-17 08:42:36', NULL, '2023-09-17 08:42:36'),
(608, 4, 1, 4, 49, 'Nazlin Sultana Nila	', '10', '01756499397	 ', '', 'শৈলপুর সরকারি প্রাথমিক বিদ্যালয় , বালুঘাট বাজার, সেনানিবাস , ঢাকা৷ (ইসিবি চত্ত্বরের কাছাকাছি )', '', 1, 0, 'Active', 16, '2023-09-17 08:47:37', NULL, '2023-09-17 08:47:37'),
(609, 4, 1, 4, 49, '  মাজিদুল ইসলাম	', '10', '01716019631	', '', 'কালীগঞ্জ থানা, গাজীপুর', '', 1, 0, 'Active', 16, '2023-09-17 09:57:54', NULL, '2023-09-17 09:57:54'),
(610, 4, 1, 4, 49, 'সোহেল রানা', '10', '01962446864', '', 'কিশোরগঞ্জ সদর, পাগলা মসজিদ', '', 1, 0, 'Active', 16, '2023-09-17 10:35:14', NULL, '2023-09-17 10:35:14'),
(611, 4, 1, 4, 49, ' তাহিমিনা আক্তার	 ', '10', '01731094737', '', 'ব্রাহ্মণবাড়ীয়া,নবীনগর,শিবপুর,২৬নং কাজলিয়া স: প্রা: বিদ্যালয়	 ', '', 1, 0, 'Active', 16, '2023-09-17 10:51:41', NULL, '2023-09-17 10:51:41'),
(612, 4, 1, 4, 49, 'সফিউল আলম', '10', '01820108700', '', 'প্রিন্সিপাল কাজী ফারুকী স্কুল  রায়পুর ,লক্ষীপুর	 ', '', 1, 0, 'Active', 16, '2023-09-17 12:00:47', NULL, '2023-09-17 12:00:47'),
(613, 4, 1, 4, 49, 'মাজহারুল ইসলাম', '10', '01739672323', '', 'গ্রাম -সাকুয়া, পো-নিয়ামতপুর,উপজেলা -করিমগঞ্জ, জেলা - কিশোরগঞ্জ।', '', 1, 0, 'Active', 16, '2023-09-18 03:55:57', NULL, '2023-09-18 03:55:57'),
(614, 4, 1, 4, 49, 'Sumi Barua', '10', '01827086450', '', 'Moricha,Ukhiya,Cox\'s Bazar', '', 1, 0, 'Active', 16, '2023-09-18 04:04:38', NULL, '2023-09-18 04:04:38'),
(615, 4, 1, 4, 49, 'Anno Basu', '10', '01721346530', '', 'স্ব- রোড,ভাটিখানার মুখে,অরিত্রী মেডিকেল হল,  বরিশাল সদর', '', 1, 0, 'Active', 16, '2023-09-18 05:10:31', NULL, '2023-09-18 05:10:31'),
(616, 4, 1, 4, 49, 'রাসেল আহমদ', '10', '01798763411', '', 'বড়কাপন, রাজনগর,মৌলভীবাজার', '', 1, 0, 'Active', 16, '2023-09-18 05:55:22', NULL, '2023-09-18 05:55:22'),
(617, 4, 1, 4, 49, 'Mahi', '10', '01605113309', '', 'dis:Tangial Thana:Sakhipur', '', 1, 0, 'Active', 16, '2023-09-18 06:10:04', NULL, '2023-09-18 06:10:04'),
(618, 4, 1, 4, 49, 'মো রেজাউল', '10', '01735032132', '', 'উপজেলা নির্বাচন অফিস কাউখালী, পিরোজপুর', '', 1, 0, 'Active', 16, '2023-09-18 06:20:44', NULL, '2023-09-18 06:20:44'),
(619, 4, 1, 4, 49, 'মিজানুর রহমান', '10', '01530005030', '', 'ঢাকা খিঁলগাও, ৭৫ নং ওয়ার্ড নাসিরাবাদ, বালুরচর সরকারি প্রাথমিক বিদ্যালয়', '', 1, 0, 'Active', 16, '2023-09-18 06:32:29', NULL, '2023-09-18 06:32:29'),
(620, 4, 1, 4, 49, 'জয়নাব আক্তার', '10', '01677780976', '', 'পটিয়া, শান্তিরহাট, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-09-18 06:38:40', NULL, '2023-09-18 06:38:40'),
(621, 4, 1, 4, 49, 'Sazzat Hossain', '10', '01917385234', '', 'Uttar Kewar Govt.Primary school, Sadar, Munshigan', '', 1, 0, 'Active', 16, '2023-09-18 06:54:33', NULL, '2023-09-18 06:54:33'),
(622, 4, 1, 4, 49, 'মো. হাসান মাহমুদ', '10', '01610-636272	', '', 'ডি.সি রোড,কত্তিমারী বাজার রোৗমারী কুড়িগ্রাম ও উপজেলা রোড.  রোৗমারী  কুড়িগ্রাম', '', 1, 0, 'Active', 16, '2023-09-18 09:23:55', NULL, '2023-09-18 09:23:55'),
(623, 4, 1, 4, 49, 'HM Tanvir', '10', '01645910628', '', 'ঠিকানা: ধলপুর চৌরাস্তা, বিশ মাইল ,সাভার। থানা: আশুলিয়া জেলা: ঢাকা', '', 1, 0, 'Active', 16, '2023-09-18 09:43:45', NULL, '2023-09-18 09:43:45'),
(624, 4, 1, 4, 49, 'রনজিত রবিদাস	', '10', '01774908374', '', 'গ্রাম:পলাশীহাটা,ডাকঘর :জগতগঞ্জ,উপজেলা: ফুলবাড়িয়া, জেলা: ময়মনসিংহ', '', 1, 0, 'Active', 16, '2023-09-18 09:51:09', NULL, '2023-09-18 09:51:09'),
(625, 4, 1, 4, 49, 'Abul boshar	', '10', '01837615736	 ', '', 'rampur, near the girls school, feni sadar, feni	 ', '', 1, 0, 'Active', 16, '2023-09-18 11:21:50', NULL, '2023-09-18 11:21:50'),
(626, 4, 1, 4, 49, 'মোঃ সৌহরভ', '10', '01851816462', '', 'RAB 15 সদর দপ্তর বসুন্ধরা, লিংকরোড়, কক্সবাজার', '', 1, 0, 'Active', 16, '2023-09-19 03:52:02', NULL, '2023-09-19 03:52:02'),
(627, 4, 1, 4, 49, 'Sayida Sultana', '10', '01760606162', '', 'House#5 Road#9 Sec#6 Uttara,Dhaka', '', 1, 0, 'Active', 16, '2023-09-19 05:05:35', NULL, '2023-09-19 05:05:35'),
(628, 1, 1, 4, 43, 'AKMOL HOSSAIN', '10', '01720435086', '', 'মৌগ্রাম সরকারি প্রাথমিক বিদ্যালয়', '', 1, 0, 'Active', 1, '2023-09-19 05:31:19', NULL, '2023-09-19 05:31:19'),
(629, 4, 1, 4, 49, 'Zobaidul Hasan', '10', '01670523946', '', 'Sadar Court, Brahmanbaria. Brahmanbaria', '', 1, 0, 'Active', 16, '2023-09-19 05:50:46', NULL, '2023-09-19 05:50:46'),
(630, 4, 1, 4, 49, 'আমেনা বেগম	 ', '10', '01768697545	', '', 'সিরাজদিখান উপজেলার, ইউনিয়ন: মালখানগর, মুন্সীগঞ্জ	 ', '', 1, 0, 'Active', 16, '2023-09-19 08:49:51', NULL, '2023-09-19 08:49:51'),
(631, 4, 1, 4, 49, 'মেসবাউল এ্যান্ড ব্রাদার্স', '10', '01737299931', '', 'BB গার্ল স্কুল রোড টাঙ্গাইল সদর', '', 1, 0, 'Active', 16, '2023-09-19 09:11:11', 1, '2023-09-19 09:25:20'),
(632, 4, 1, 4, 49, 'নীলিমা আক্তার', '10', '01816698260', '', '১৬নং শরীফউল্যাহ সরকারি প্রাথমিক বিদ্যালয় সটাকী বাজার,মতলব উওর,চাঁদপুর', '', 1, 0, 'Active', 16, '2023-09-19 09:26:05', NULL, '2023-09-19 09:26:05'),
(633, 4, 1, 4, 49, 'রুবিনা আক্তার', '10', '01710192992', '', 'শহীদ বরকত স্বরণী,চান্দনা চৌরাস্তা, গাজীপুর সদর,গাজীপুর', '', 1, 0, 'Active', 16, '2023-09-19 09:54:01', NULL, '2023-09-19 09:54:01'),
(634, 4, 1, 4, 49, 'মোঃ কামাল হোসাইন', '10', '01733456251', '', 'মসজিদ মার্কেট, মৈশাইরবাজার, আমুগঞ্জ, ব্রাহ্মণবাড়িয়া', '', 1, 0, 'Active', 16, '2023-09-19 10:26:34', NULL, '2023-09-19 10:26:34'),
(635, 4, 1, 4, 49, 'মোঃ বিল্লাল হোসেন', '10', '01815410610', '', 'বিল পুকুরিয়া সরকারি প্রাথমিক বিদ্যালয়, বরুড়া কুমিল্লা', '', 1, 0, 'Active', 16, '2023-09-19 11:33:46', NULL, '2023-09-19 11:33:46'),
(636, 4, 1, 4, 49, 'মোছা: নাছিমা খাতুন', '10', '01729629217', '', 'প্রধান শিক্ষক মেন্দিপুর সরকারি প্রাথমিক বিদ্যালয় গাবতলী, বগুড়া।', '', 1, 0, 'Active', 16, '2023-09-20 04:03:23', NULL, '2023-09-20 04:03:23'),
(637, 4, 1, 4, 49, 'Sohely Islam', '10', '01311274450', '', 'যশোর জেলা,, যশোর সদর থানা,, খড়কি,,শাহ আব্দুল করিম রোড!!  এমএম কলেজ দক্ষিণ গেট', '', 1, 0, 'Active', 16, '2023-09-20 04:27:44', NULL, '2023-09-20 04:27:44'),
(638, 4, 1, 4, 49, 'জয়নাল আবদীন', '10', '01601345384', '', 'মা ফাতেমা স্কুল অ্যান্ড কলেজ , মিলগেট, গোড়াই  থানাঃ- মির্জাপুর জেলাঃ-টাংগাইল', '', 1, 0, 'Active', 16, '2023-09-20 04:35:33', NULL, '2023-09-20 04:35:33'),
(639, 4, 1, 4, 49, 'স্বপন বিশ্বাস', '10', '01726801170', '', 'বালিগাঁও বাজার, টঙ্গীবাড়ি, মুন্সিগঞ্জ', '', 1, 0, 'Active', 16, '2023-09-20 04:48:06', NULL, '2023-09-20 04:48:06'),
(640, 4, 1, 4, 49, 'Md Jahidul Islam Chowdhury', '10', '01716288075', '', 'শশীভুষন, চরফ্যাশন, ভোলা', '', 1, 0, 'Active', 16, '2023-09-20 06:54:20', NULL, '2023-09-20 06:54:20'),
(641, 4, 1, 4, 49, ' মাসুদ ইকবাল ফারুক', '10', '01819-097895', '', 'চট্রগ্রাম,আন্দরকিল্লাহ', '', 1, 0, 'Active', 16, '2023-09-20 09:05:29', NULL, '2023-09-20 09:05:29'),
(642, 4, 1, 4, 49, 'Sirazum Monira Bristy', '10', '01712499955', '', 'Bristy, 306, provati goli, salimuddin market, Mirpur 1', '', 1, 0, 'Active', 16, '2023-09-20 09:18:52', NULL, '2023-09-20 09:18:52'),
(643, 1, 1, 4, 48, 'Abdullah', '10', '', '', 'Kajolgram govt. primary school', '', 1, 0, 'Active', 47, '2023-09-21 03:46:17', NULL, '2023-09-21 03:46:17'),
(644, 4, 1, 4, 49, 'মোঃ তরিকুল ইসলাম ', '10', '01775955900', '', 'তিতাবাজার সরেকারি প্রাথমিক বিদ্যালয়, বোয়ালমারি  ফরিদপুর', '', 1, 0, 'Active', 16, '2023-09-21 04:15:32', NULL, '2023-09-21 04:15:32'),
(645, 1, 1, 4, 40, 'Rohmaniya library', '10', '01943245344', '', 'jessore sodor', 'Rohmaniya library', 1, 0, 'Active', 38, '2023-09-21 05:44:26', NULL, '2023-09-21 05:44:26'),
(647, 4, 1, 4, 49, 'রঞ্জন', '10', '01910040042', '', 'জি.এম. বাড়ি,উত্তর বাড্ডা, ঢাকা- ১২১২', '', 1, 0, 'Active', 16, '2023-09-21 06:07:53', NULL, '2023-09-21 06:07:53'),
(648, 4, 1, 4, 49, 'Mahariya Jahan', '10', '01768082821', '', 'Santa jahan, Naogaon manda, proshadpur bazar', '', 1, 0, 'Active', 16, '2023-09-21 06:24:01', NULL, '2023-09-21 06:24:01'),
(649, 4, 1, 4, 49, 'সোহেল আহমেদ তারেক', '10', '01646513500', '', 'কচুয়া, চাঁদপুর ', '', 1, 0, 'Active', 16, '2023-09-21 06:34:31', NULL, '2023-09-21 06:34:31'),
(650, 1, 1, 4, 48, 'Nazma yasmin', '10', '01816083305', '', 'Alhaj Mohammad Abdur Rahman Juna Bali Memorium Govt. Primary School.   Upozila: Delduar ,  District:', '', 1, 0, 'Active', 47, '2023-09-21 08:02:48', 1, '2023-09-21 08:30:40'),
(651, 4, 1, 4, 49, 'Sharika Sabha', '10', '01725906817', '', 'Rojonigondha 402, Eskaton Garden Govt. Officers\' Quarter Dhaka', '', 1, 0, 'Active', 16, '2023-09-21 08:26:52', NULL, '2023-09-21 08:26:52'),
(652, 4, 1, 4, 49, 'রনজিত রবিদাস', '10', '01774908374', '', 'গ্রাম:পলাশীহাটা,ডাকঘর :জগতগঞ্জ,উপজেলা: ফুলবাড়িয়া, জেলা: ময়মনসিংহ', '', 1, 0, 'Active', 16, '2023-09-21 09:36:43', NULL, '2023-09-21 09:36:43'),
(653, 4, 1, 4, 49, 'Md Meraj islam', '10', '01728702872', '', 'santhia Rajshahi Pabna Sathia Pabna Bangladesh', '', 1, 0, 'Active', 16, '2023-09-23 03:35:57', 1, '2023-09-23 05:07:18'),
(654, 1, 1, 4, 41, 'তাপস কুমার কুন্ডু ', '10', '০১৭২০৬১১৬৯১', '', 'ফরিদপুর সদর ( বঙ্গেশ্বরদী ৭৮০১)', 'মাধবপুর কালিদাস মুখাজি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-09-23 05:07:55', NULL, '2023-09-23 05:07:55'),
(655, 4, 1, 4, 49, 'নঈম সিদ্দিকী আপন', '10', '01761190345', '', 'উপজেলা গেট,খলিলগন্জ, কুড়িগ্রাম সদর , কুড়িগ্রাম', '', 1, 0, 'Active', 16, '2023-09-23 07:34:24', NULL, '2023-09-23 07:34:24'),
(656, 4, 1, 4, 49, 'নাজেম আহমেদ ', '10', ':01308147494', '', 'উপজেলা:সদর থানা:কোতয়ালী জেলা:দিনাজপুর ', '', 1, 0, 'Active', 16, '2023-09-23 08:33:15', NULL, '2023-09-23 08:33:15'),
(657, 4, 1, 4, 49, 'Monika shaha', '10', '01767477836', '', 'lovely tower 37/7,Chowkbazar, faridpur.', '', 1, 0, 'Active', 16, '2023-09-23 09:41:23', NULL, '2023-09-23 09:41:23'),
(658, 1, 1, 4, 40, 'Md.Nozrul Islam', '10', '01724495302', '', 'স্কুলঃমঠখোলা সঃপ্রাঃবি।বোরহানউদ্দিন,ভোলা,', 'Teachers', 1, 0, 'Active', 38, '2023-09-23 09:46:38', 1, '2023-09-23 12:05:43'),
(659, 4, 1, 4, 49, 'Ashraful Islam	', '10', '01918924925	 ', '', 'Rupdia bazar,  Sador, jashore', '', 1, 0, 'Active', 16, '2023-09-24 03:20:23', NULL, '2023-09-24 03:20:23'),
(660, 4, 1, 4, 49, 'Nafisa', '10', '01832873659', '', 'paharchanda, baraitali, chakaria,coxsbazar', '', 1, 0, 'Active', 16, '2023-09-24 03:51:41', 1, '2023-09-24 11:15:01'),
(661, 4, 1, 4, 49, ' Masud Rana', '10', '01743833605', '', 'House 05. Main Road, Block F, Banasree, Rampura, Dhaka 1219', '', 1, 0, 'Active', 16, '2023-09-24 04:14:06', NULL, '2023-09-24 04:14:06'),
(662, 4, 1, 4, 49, ' আব্দুল্লাহ আল মামুন', '10', '01778414347', '', 'গ্রাম মধ্যম মঘাদিয়া , মোল্লা বাড়ী , ৭নং পৌরসভা , মীরসরাই, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-09-24 04:18:45', NULL, '2023-09-24 04:18:45'),
(663, 4, 1, 4, 49, 'Majed Ali', '10', '01778739462', '', 'Vi.titarpara Post office.ghatnagur upozilla.porsha zilla .naogaon', '', 1, 0, 'Active', 16, '2023-09-24 04:42:38', NULL, '2023-09-24 04:42:38'),
(664, 1, 1, 4, 41, 'শহিদুল ইসলাম তালুকদার', '10', '০১৭১৮৯২৮০৯৮', '', 'বাকেরগঞ্জ , বরিশাল । ', '৭৮ মোহনগন্জ রজেন্দ সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-09-24 04:56:41', 1, '2023-09-24 11:14:33'),
(665, 4, 1, 4, 49, 'সুমন', '10', '018-666-83174', '', 'চকরিয়া সুন্দরবন কুরিয়ার সার্ভিস,চকরিয়া থানা,কক্সবাজার।', '', 1, 0, 'Active', 16, '2023-09-24 06:57:49', NULL, '2023-09-24 06:57:49'),
(666, 4, 1, 4, 49, 'ইব্রাহিম কাজী', '10', '01635534063', '', 'ইন্টিম্যাট এপ্যারেলস, কে ই প জেড , চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-09-24 08:17:59', NULL, '2023-09-24 08:17:59'),
(667, 4, 1, 4, 49, 'মোসাঃ মাকসুদা আক্তার।', '10', '01736352740', '', 'সুন্দরবন কুরিয়ার সার্ভিস  বানেশ্বর শাখা,রাজশাহী। ', '', 1, 0, 'Active', 16, '2023-09-24 09:29:47', NULL, '2023-09-24 09:29:47'),
(668, 4, 1, 4, 49, 'নাঈম খান', '10', '01943855068', '', 'মারুয়াদী, আড়াই হাজার, নারায়ণগঞ্জ', '', 1, 0, 'Active', 16, '2023-09-24 09:35:35', NULL, '2023-09-24 09:35:35'),
(669, 4, 1, 4, 49, 'অংজাই চাক', '10', '01819935923', '', 'নাইক্ষ্যংছড়ি সদর,ডাকঘর-৪৬৬০, নাইক্ষ্যংছড়ি, বান্দরবান', '', 1, 0, 'Active', 16, '2023-09-24 10:36:52', NULL, '2023-09-24 10:36:52'),
(670, 4, 1, 4, 49, 'Shuvo.', '10', '01315596639', '', 'KA-169, Latif Garden (3rd floor), Tanu Miah Road, Joar Shahara, Dhaka-1229.', '', 1, 0, 'Active', 16, '2023-09-24 12:12:05', NULL, '2023-09-24 12:12:05'),
(671, 4, 1, 4, 49, 'SN Nahar', '10', '01875677042', '', 'Fokirtila, chhatak, Sunamganj', '', 1, 0, 'Active', 16, '2023-09-24 12:13:54', 1, '2023-09-26 11:48:17'),
(672, 4, 1, 4, 49, 'মোঃ হাছনাইন', '10', '01719713394', '', 'জেলাঃ ভোলা,থানাঃতজুমদ্দিন,পোষ্টঃ চাপড়ি আনন্দ বাজার', '', 1, 0, 'Active', 16, '2023-09-24 12:22:29', NULL, '2023-09-24 12:22:29'),
(673, 4, 1, 4, 49, 'মোঃ নাছির উদ্দিন ', '10', '01300017860', '', 'সাং- মালভিটা পাড়া, ০৪ নং ওয়ার্ড, রাজাপালং ইউনিয়ন, উখিয়া, কক্সবাজার। ', '', 1, 0, 'Active', 16, '2023-09-24 12:26:12', NULL, '2023-09-24 12:26:12'),
(674, 4, 1, 4, 49, 'মো:আব্দুস সবুর', '10', '01911968663', '', 'সাতক্ষীরা শ্যামনগর', '', 1, 0, 'Active', 16, '2023-09-25 03:58:29', NULL, '2023-09-25 03:58:29'),
(675, 1, 1, 4, 41, 'নির্মল চন্দ্র চৌধুরি ', '10', '01924489867', '', 'হরিরামপুর ,  মানিকগন্জ ।', 'উজান বয়রা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-09-25 04:42:30', NULL, '2023-09-25 04:42:30'),
(676, 4, 1, 4, 49, 'সালমা আক্তার', '10', '01407464509', '', 'কসবা,ব্রাহ্মণবাড়িয়া', '', 1, 0, 'Active', 16, '2023-09-25 04:56:55', NULL, '2023-09-25 04:56:55'),
(677, 4, 1, 4, 49, 'মোঃ মামুনুর রশিদ ', '10', '01767111105', '', 'পোস্ট  কুন্দগ্রাম,  থানা আদমদিঘী,  বগুড়া', '', 1, 0, 'Active', 16, '2023-09-25 05:46:40', NULL, '2023-09-25 05:46:40'),
(679, 4, 1, 4, 49, 'Nirmal Halder', '10', '01911820807', '', 'সুতালড়ী কোদালিয়া সরকারি  প্রাথমিক বিদ্যালয় কান্ঠাপাড়া, হরিরামপুর, মানিকগঞ্জ', '', 1, 0, 'Active', 16, '2023-09-25 06:04:34', NULL, '2023-09-25 06:04:34'),
(680, 4, 1, 4, 49, 'Merina', '10', '01708535523', '', 'Amair Govt.primary school  Post:Amair Thana:PATNITOLA  District:Naogaon', '', 1, 0, 'Active', 16, '2023-09-25 06:20:39', NULL, '2023-09-25 06:20:39'),
(681, 4, 1, 4, 49, 'Nahid Sultana Shila', '10', '1777-971397', '', 'নারিশা পশ্চিমচর সরকারি প্রাথমিক বিদ্যালয়,দোহার,ঢাকা। নারিশা ইউনিয়ন পরিষদ  এবং নারিশা উচ্চ বিদ্যালয় স', '', 1, 0, 'Active', 16, '2023-09-25 06:48:57', NULL, '2023-09-25 06:48:57'),
(682, 4, 1, 4, 49, 'মোঃ রাশেদুজ্জামান', '10', '01716044455', '', 'ত্রিশাল সরকারি প্রাথমিক বিদ্যালয়, ত্রিশাল -ময়মনসিংহ', '', 1, 0, 'Active', 16, '2023-09-25 07:30:58', NULL, '2023-09-25 07:30:58'),
(683, 1, 1, 4, 48, 'S.M. Shamim Reza', '10', '01745760972', '', 'Kazipur, Shirajgonj', 'Shanta Enterprise', 1, 0, 'Active', 47, '2023-09-25 07:46:16', NULL, '2023-09-25 07:46:16'),
(684, 1, 1, 4, 40, 'Nure Alom', '10', '01916659667', '', 'Sherpur,sodor', 'Nure Alom(primary principol)', 1, 0, 'Active', 38, '2023-09-25 08:24:22', NULL, '2023-09-25 08:24:22'),
(685, 4, 1, 4, 49, 'ডাঃ আমিনুল ইসলাম সোহেল', '10', '01710693770', '', 'ঝালকাঠি সদর,', '', 1, 0, 'Active', 16, '2023-09-25 08:57:58', NULL, '2023-09-25 08:57:58'),
(686, 4, 1, 4, 49, 'রঞ্চিতা কর', '10', '01712892243', '', 'আকইন ভাটপারা স প্রা বি বাখুন্ডা,ক্লাব বাজার,ফরিদপুর সদর,ফরিদপুর', '', 1, 0, 'Active', 16, '2023-09-25 09:07:50', NULL, '2023-09-25 09:07:50'),
(687, 4, 1, 4, 49, 'নূরনবী', '10', '01707959623', '', 'মূলগ্রাম পশ্চিমপাড়া সরকারি প্রাথমিক বিদ্যালয় ডাকঘর: কালাই, থানা: কালাই জেলা: জয়পুরহাট', '', 1, 0, 'Active', 16, '2023-09-25 09:17:04', NULL, '2023-09-25 09:17:04'),
(688, 4, 1, 4, 49, ' mohit islam', '10', '01915869888', '', 'Merul baddha bruc university new', '', 1, 0, 'Active', 16, '2023-09-25 09:28:32', NULL, '2023-09-25 09:28:32'),
(689, 4, 1, 4, 49, 'আরমান', '10', '01726353064', '', 'সুন্দরবন কুরিয়ার সার্ভিস  সফিপুর, মৌচাক, কালিয়াকৈর, গাজীপুর।', '', 1, 0, 'Active', 16, '2023-09-25 09:41:49', NULL, '2023-09-25 09:41:49'),
(690, 4, 1, 4, 49, 'MD Sumon Patoary', '10', '01751447792', '', 'Bhola banglabazar, tania afroze', '', 1, 0, 'Active', 16, '2023-09-25 09:50:43', NULL, '2023-09-25 09:50:43'),
(691, 4, 1, 4, 49, 'মো রাশেদুল ইসলাম', '10', '01785388018', '', 'পাটগ্রাম উপজেলা লালমনিরহাট', '', 1, 0, 'Active', 16, '2023-09-25 10:44:02', NULL, '2023-09-25 10:44:02'),
(692, 4, 1, 4, 49, 'রক্সি পাইকার', '10', '01518341360', '', 'হলি চাইল্ড কেজি এন্ড হাই স্কুল।  (হাসান কলোনী)শ্রীপুর,অাশুলিয়া, সাভার, ঢাকা', '', 1, 0, 'Active', 16, '2023-09-25 11:24:17', NULL, '2023-09-25 11:24:17'),
(693, 4, 1, 4, 49, ' মোঃমাজম আলী', '10', '01750013531', '', 'জেলাঃলালমনিরহাট থানাঃহাতীবান্ধা ইউনিয়নঃসানিয়াজান,,,,স্থানঃ সানিয়াজান বাজার', '', 1, 0, 'Active', 16, '2023-09-25 12:12:51', NULL, '2023-09-25 12:12:51'),
(694, 4, 1, 4, 49, 'রতনা', '10', '01734410590', '', 'উপজেলা -দুপচাচিয়া  জেলা- বগুড়া', '', 1, 0, 'Active', 16, '2023-09-26 03:27:20', NULL, '2023-09-26 03:27:20'),
(699, 1, 1, 4, 46, 'মো আব্দুল খালেক মিধা', '10', '01704527826', '', 'বিদ্যালয়ঃতালিকাপুর সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ কালুখালী, জেলাঃরাজবাড়ি ', 'বিদ্যালয়', 1, 0, 'Active', 46, '2023-09-26 03:37:48', NULL, '2023-09-26 03:37:48'),
(700, 4, 1, 4, 49, ' ফাহিম', '10', '01746004705', '', 'জেলা : কুড়িগ্রাম থানা: নাগেশ্বরী গ্রাম: মধুর হাইল্যা', '', 1, 0, 'Active', 16, '2023-09-26 03:47:22', NULL, '2023-09-26 03:47:22'),
(701, 4, 1, 4, 49, 'মো.মোশারোফ হোসেন ', '10', '01715985698', '', 'নরসিংদি সদর , বাঘহাটা সরকারি প্রা: বিদ্যা:', '', 1, 0, 'Active', 16, '2023-09-26 04:36:50', NULL, '2023-09-26 04:36:50'),
(702, 1, 1, 4, 46, 'তাপস কুমার প্রামাণিক', '10', '01724252081', '', 'বিদ্যালয়ঃ দয়রামপুর সরকারি প্রাথমিক বিদ্যালয়, উপজেলাঃ কালুখালি, জেলাঃ রাজবাড়ি ,পোস্টফিসঃরতনদিয়া, পোস', 'বিদ্যালয়', 1, 0, 'Active', 46, '2023-09-26 05:12:26', NULL, '2023-09-26 05:12:26'),
(703, 4, 1, 4, 49, 'Rupsha ', '10', '01793142800', '', '800MW Power Plant, Newsprint Mill, BIDC Road, Khalishpur Khulna...', '', 1, 0, 'Active', 16, '2023-09-26 05:28:12', NULL, '2023-09-26 05:28:12'),
(704, 4, 1, 4, 49, 'মোঃ আহসান উল্লাহ ', '10', '01310771744', '', 'লোকেশন চাঁদগাঁও আবাসিক বি-ব্লক ৮নং রোড ১৮০ নং বাসা। জেলা চট্টগ্রাম থানা চাঁদগাঁও', '', 1, 0, 'Active', 16, '2023-09-26 05:30:54', NULL, '2023-09-26 05:30:54'),
(705, 4, 1, 4, 49, 'নাম: মিনহাজ উদ্দিন', '10', '01824518364', '', ' মধ্যম হোছন নগর, পদুয়া, লোহাগাড়া,  চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-09-26 06:06:51', NULL, '2023-09-26 06:06:51'),
(706, 1, 1, 4, 41, 'রুবিনা আফরিন ', '10', '01571798603', '', 'সিংগািইর,মানিকগন্জ', '৬৯নং চরদূর্গাপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-09-26 06:26:24', NULL, '2023-09-26 06:26:24'),
(707, 1, 1, 4, 43, ' আখতার জাহান', '10', '01724-161681', '', 'কাঞ্চনতলা সরকারী প্রাথমিক বিদ্যালয়     ডাকঘরঃবোয়ালিয়া , কোডঃ ৬৩২০    উপজেলাঃগোমস্তাপুর, জেলাঃচাপাইনব', '', 1, 0, 'Active', 41, '2023-09-26 06:39:36', NULL, '2023-09-26 06:39:36'),
(708, 4, 1, 4, 49, 'মোঃ আশিকুজ্জামান', '10', '01881-626585', '', '১০ নং ওটারচর সরকারি প্রাথমিক বিদ্যালয়,  মতলব উত্তর,  চাঁদপুর।', '', 1, 0, 'Active', 16, '2023-09-26 06:54:43', NULL, '2023-09-26 06:54:43'),
(709, 4, 1, 4, 49, 'মো: জামাল উদ্দিন ', '10', '01872245873', '', 'রাজস্থলী বাজার মডেল সপ্রাবি  রাজস্থলী উপজেলা,  রাঙ্গামাটি', '01872245873', 1, 0, 'Active', 16, '2023-09-26 07:11:31', NULL, '2023-09-26 07:11:31'),
(710, 4, 1, 4, 49, 'Shanto Roy', '10', '01711288398', '', 'House - 6 Road- 17, Sector - 14, Uttara, Dhaka', '', 1, 0, 'Active', 16, '2023-09-26 07:14:44', NULL, '2023-09-26 07:14:44'),
(711, 1, 1, 4, 48, 'Krishna Rani Ghosh', '10', '01719125395', '', 'Baka Poshchim Govt.Primary.School. Upozila: Paikgacha, District: khulna', 'School', 1, 0, 'Active', 47, '2023-09-26 07:19:35', NULL, '2023-09-26 07:19:35'),
(712, 4, 1, 4, 49, 'মো: লতিফ মল্লিক ', '10', '01929403842', '', 'জেলা বাগেরহাট, চিতলমারী থানা, গ্রাম: বড়বাড়িয়া', '', 1, 0, 'Active', 16, '2023-09-26 07:32:35', NULL, '2023-09-26 07:32:35'),
(713, 4, 1, 4, 49, 'মোঃ আবু লাইছ', '10', ' 01712973474', '', '০৮ নং খামারপাড়া সঃ প্রাঃ বিদ্যালয়। বোয়ালমারী, ফরিদপুর', '', 1, 0, 'Active', 16, '2023-09-26 07:59:53', NULL, '2023-09-26 07:59:53'),
(714, 4, 1, 4, 49, 'মাহামুদা খানম', '10', '01721719750', '', 'জেলা: বগুড়া থানা: শেরপুর খামারবাড়ি সরকারি প্রাথমিক বিদ্যালয়', '', 1, 0, 'Active', 16, '2023-09-26 08:09:01', NULL, '2023-09-26 08:09:01'),
(715, 1, 1, 4, 45, 'Abul kashem', '10', '01813808558', '', 'post: Rajapara , code: 3500, vill: goyalmothon , upajela: Comilla sodor south, district: Comill', 'school', 1, 0, 'Active', 45, '2023-09-26 09:00:21', NULL, '2023-09-26 09:00:21'),
(716, 1, 1, 4, 43, 'অসীম কুমার বিশ্বাস', '10', '01715-368708', '', 'ঠিকানাঃ জয়নগর সরকারী প্রাথমিক বিদ্যালয়   ডাকঘরঃ খালকুলা  পোস্ট কোডঃ ৭৩৫০    উপজেলাঃ কালীগঞ্জ জেলাঃঝি', '', 1, 0, 'Active', 41, '2023-09-26 09:03:26', NULL, '2023-09-26 09:03:26'),
(717, 1, 1, 4, 45, 'Mofijur Rahman', '10', '01687768517', '', 'Post Office: Bazarchoara, code: 3500, upajela; Comilla Sodor south, District; Comilla', 'school: Noagram Government Primary School', 1, 0, 'Active', 45, '2023-09-26 09:45:20', NULL, '2023-09-26 09:45:20'),
(718, 4, 1, 4, 49, 'মো-শরীফ ইসলাম ', '10', '01728387356', '', 'জেলা -মাগুড়া, থানা,শ্রীপুর ১নং জয়েশপুর , ৪নং চতুরি সা: প্রা: বিদ্যার', '', 1, 0, 'Active', 16, '2023-09-26 09:51:22', NULL, '2023-09-26 09:51:22'),
(719, 1, 1, 4, 42, 'Alea akhter', '10', '01736219505', '', 'school: hatdhola govt primary school, purbodhola, netrokona, post: shattati bazar,', 'school', 1, 0, 'Active', 42, '2023-09-26 09:57:02', 1, '2023-09-26 11:47:40'),
(720, 4, 1, 4, 49, 'Rojina Parvin', '10', '01734103486', '', 'বরেয়া সরকারি প্রাথমিক বিদ্যালয়, কালীগঞ্জ, সাতক্ষীরা।', '', 1, 0, 'Active', 16, '2023-09-26 10:34:04', NULL, '2023-09-26 10:34:04'),
(721, 4, 1, 4, 49, 'Monir', '10', '01866772454', '', 'বালিজুড়ী মাদারগঞ্জ জামালপুর', '', 1, 0, 'Active', 16, '2023-09-27 03:48:22', NULL, '2023-09-27 03:48:22'),
(722, 1, 1, 4, 45, 'Jayanthi Bala Goldar', '10', '01719766898', '', 'Narail Sadar, Narail', 'school: Gobrachar  Government Primary School', 1, 0, 'Active', 45, '2023-09-27 04:05:25', NULL, '2023-09-27 04:05:25'),
(723, 1, 1, 4, 43, 'রেজাউল করিম', '10', '01716-824332', '', '২৪ নং হোগলাডাঙ্গী সরকারী প্রাথমিক বিদ্যালয়   ডাকঘরঃসাগরকান্দি post code: ৬৬৬১    উপজেলাঃসুজানগর, জেল', '', 1, 0, 'Active', 41, '2023-09-27 04:27:53', NULL, '2023-09-27 04:27:53'),
(724, 4, 1, 4, 49, 'জয়দেব চন্দ্র রায় ', '10', ' 01793902152', '', 'মাগুরা পাড়া,পঞ্চগড় সদর পঞ্চগড়', '', 1, 0, 'Active', 16, '2023-09-27 04:45:51', NULL, '2023-09-27 04:45:51'),
(725, 4, 1, 4, 49, 'মাকসুদা ', '10', '01786012882', '', 'নেত্রকোনা, উপজেলা: নেত্রকোনা সদর, নেত্রকোনা', '', 1, 0, 'Active', 16, '2023-09-27 05:19:55', NULL, '2023-09-27 05:19:55'),
(726, 4, 1, 4, 49, 'Fulen Bishwas', '10', '01728575278', '', 'Shahporan bisic sylhet', '', 1, 0, 'Active', 16, '2023-09-27 06:04:51', NULL, '2023-09-27 06:04:51'),
(727, 1, 1, 4, 45, 'Najma Akhter', '10', '01860886642', '', 'Post Office: Monipur, Code-3540 ,Vill- Monipur, Upajela-Homna, District-Comilla', 'school: Monipur 2  Government Primary School', 1, 0, 'Active', 45, '2023-09-27 06:14:04', NULL, '2023-09-27 06:14:04'),
(728, 1, 1, 4, 46, 'শামীম রশিদ ', '10', '01722-635841', '', 'স্কুল : জামালগড় সরকারি প্রাথমিক বিদ্যালয়   উপজেলা : তাহেরপুর   জেলা : সুনামগঞ্জ', 'বিদ্যালয়', 1, 0, 'Active', 46, '2023-09-27 06:27:25', NULL, '2023-09-27 06:27:25'),
(729, 4, 1, 4, 49, 'মনোয়ার হোসেন ', '10', '01821914713', '', 'নীলখেত,বাবুপুরা রোড,পরিকল্পনা উন্নয়ন একাডেমি এর সামনের ৩৪২ নাম্বার বাসা', '', 1, 0, 'Active', 16, '2023-09-27 06:31:34', NULL, '2023-09-27 06:31:34'),
(730, 4, 1, 4, 49, 'রাজীব দেব নাথ', '10', '01729357573', '', 'জয়কৃষ্ণপুর সরকারী প্রাথমিক বিদ্যালয় ( হাজী বাড়ির স্কুল ও বলে)  জয়কৃষ্ণপুর, বেগমগঞ্জ  নোয়াখালী। মাইজদ', '', 1, 0, 'Active', 16, '2023-09-27 07:16:55', NULL, '2023-09-27 07:16:55'),
(731, 1, 1, 4, 46, 'মো মাজারুল ইসলাম ', '10', '01712938219', '', 'খরমপট্রি ,কিশোরগঞ্জ', 'সেক্রেটারি', 1, 0, 'Active', 46, '2023-09-27 07:18:07', NULL, '2023-09-27 07:18:07'),
(733, 1, 1, 4, 40, 'Abddul ajjij', '10', '01720587349', '', 'স্কুলঃপারুল্গাছা,পোস্টঃদক্ষিণ শ্রীপুর,উপঃকালিগঞ্জ,জেলাঃসাতক্ষীরা', 'Abddul ajjij.principol', 1, 0, 'Active', 38, '2023-09-27 08:02:28', NULL, '2023-09-27 08:02:28'),
(734, 1, 1, 4, 43, 'সম্পদ সরকার', '10', '01624613488', '', 'কম্পিউটার এন্ড ফটোকপির দোকান, বিশ্বরোড,   উপজেলাঃকচুয়া, জেলাঃ চাঁদপুর', '', 1, 0, 'Active', 41, '2023-09-27 08:06:31', 1, '2023-09-27 08:24:05'),
(735, 1, 1, 4, 40, 'জাহিদ.', '10', '01917941366', '', 'বাগেরহাট,চিতলমারী সদর', ' (আলিফ এন্টার প্রাইজ)।বাগেরহাট,চিতলমারী সদর', 1, 0, 'Active', 38, '2023-09-27 08:13:19', NULL, '2023-09-27 08:13:19'),
(736, 1, 1, 4, 45, 'Shahida Sultana', '10', '01778547530', '', 'Laksam, Comilla', 'school: Charbaria Government Primary School', 1, 0, 'Active', 45, '2023-09-27 08:30:05', NULL, '2023-09-27 08:30:05'),
(737, 4, 1, 4, 49, 'মোঃখাইরুল ইসলাম', '10', '01725102261', '', 'অভিরামপুর, আটঘড়িয়া,পাবনা ', '', 1, 0, 'Active', 16, '2023-09-27 10:17:12', NULL, '2023-09-27 10:17:12'),
(738, 4, 1, 4, 49, 'আবুল সজল', '10', '01981265324', '', '৯নং মারচর সরকারী প্রাথমিক বিদ্যালয়, বাজিতপুর কিশোরগঞ্জ', '', 1, 0, 'Active', 16, '2023-09-27 10:29:51', NULL, '2023-09-27 10:29:51'),
(739, 1, 1, 4, 43, 'নিত্যেন্দ্রনাথ দত্ত', '10', '01714-850797', '', 'বলুহর সরকারী প্রাথমিক বিদ্যালয়, ডাকঃ কোটচাদপুর, কোডঃ ৭৩৩০, উপঃ কোটচাদপুর, জেলাঃঝিনাইদহ', '', 1, 0, 'Active', 41, '2023-09-27 10:31:50', NULL, '2023-09-27 10:31:50'),
(740, 4, 1, 4, 49, 'মো. হাসান মাহমুদ', '10', '0 1610-636272', '', 'ডি.সি রোড,কত্তিমারী বাজার রোৗমারী কুড়িগ্রাম ও উপজেলা রোড.  রোৗমারী  কুড়িগ্রাম ', '', 1, 0, 'Active', 16, '2023-09-27 10:35:27', NULL, '2023-09-27 10:35:27'),
(741, 4, 1, 4, 49, 'Tanvir Hossain Assign conversation', '10', '01728715611', '', 'উত্তরা ৯ নং সেক্টর, কেন্দ্রীয় জামে মসজিদের সামনে।', '', 1, 0, 'Active', 16, '2023-09-27 11:34:08', NULL, '2023-09-27 11:34:08'),
(742, 4, 1, 4, 49, 'আব্দুর রাজ্জাক', '10', '01969-600112', '', 'পিটিআই,  শেরপুর, ডাকঘর: ভাতশালা,  জেলা শেরপুর।', '', 1, 0, 'Active', 16, '2023-09-30 03:17:02', NULL, '2023-09-30 03:17:02'),
(743, 4, 1, 4, 49, 'আখতার হোসাইন', '10', '01642754127', '', 'কুমিল্লা হোমনা উপজেলা', '', 1, 0, 'Active', 16, '2023-09-30 03:24:49', NULL, '2023-09-30 03:24:49'),
(744, 4, 1, 4, 49, 'মো: সাইফুল্লাহ আল ফারুক', '10', ' 01719161510', '', 'চকহরিপুর সরকারি প্রাথমিক বিদ্যালয়, শোমসপুর, খোকসা,কুষ্টিয়া', '', 1, 0, 'Active', 16, '2023-09-30 03:30:30', NULL, '2023-09-30 03:30:30'),
(745, 4, 1, 4, 49, 'Md Shamim Islam', '10', ' 01581204737', '', 'জেলা: দিনাজপুর, উপজেলা: বিরল মডেল মসজিদ', '', 1, 0, 'Active', 16, '2023-09-30 04:03:27', NULL, '2023-09-30 04:03:27'),
(746, 4, 1, 4, 49, 'মোঃরায়হান', '10', '01776717945', '', 'নবগ্রাম রোড,পশুহাসপাতাল,বরিশাল সদর', '', 1, 0, 'Active', 16, '2023-09-30 04:08:36', NULL, '2023-09-30 04:08:36'),
(747, 4, 1, 4, 49, 'আইরিন আক্তার ', '10', '01765674096', '', 'গ্রামঃচরকুমারিয়া থানা ঃসদরপুর জেলা ঃফরিদপুর', '', 1, 0, 'Active', 16, '2023-09-30 04:24:58', NULL, '2023-09-30 04:24:58'),
(748, 4, 1, 4, 49, 'MD. ASHIK MIAH', '10', '01739247021', '', 'অলিপুর স্কয়ারগেট, শায়েস্তাগঞ্জ, হবিগঞ্জ।', '', 1, 0, 'Active', 16, '2023-09-30 04:50:50', NULL, '2023-09-30 04:50:50'),
(749, 4, 1, 4, 49, ' রুনা', '10', '01781144479', '', 'বিভাগ বরিশাল। জেলা বরগুনা । থানা বামনা।ডৌয়াতলা ইউনিয়ন।পিপুলিয়া বাজার', '', 1, 0, 'Active', 16, '2023-09-30 04:52:51', NULL, '2023-09-30 04:52:51'),
(750, 4, 1, 4, 49, 'মোঃ ঈমানুল ইসলাম', '10', '01773220217', '', 'জেলা: দিনাজপুর, থানা: বিরল , কাঞ্চনঘাট', '', 1, 0, 'Active', 16, '2023-09-30 05:30:39', NULL, '2023-09-30 05:30:39'),
(751, 1, 1, 4, 46, 'মো জাহাগীর আলম', '10', '', '', 'বি্দ্যালয়ঃ তিলকই সরকারি প্রাথমিক বিদ্যালয়, উপজেলাঃ জামালগঞ্জ , জেলা ঃ', 'বি্দ্যালয়ঃ তিলকই সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-09-30 05:32:41', NULL, '2023-09-30 05:32:41'),
(752, 1, 1, 4, 46, 'মো জাহাগীর আলম', '10', '01749711332', '', 'বি্দ্যালয়ঃ তিলকই সরকারি প্রাথমিক বিদ্যালয়, উপজেলাঃ জামালগঞ্জ , জেলাঃসুনামগঞ্জ, পোস্টঃ সাচনা -৩০২০', 'বি্দ্যালয়ঃ তিলকই সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-09-30 05:37:58', NULL, '2023-09-30 05:37:58'),
(753, 4, 1, 4, 49, 'মোঃ ইউনুছ আলী ', '10', '01310186618', '', 'থানা নাগেশ্বরী  জেলা কুড়িগ্রাম', '', 1, 0, 'Active', 16, '2023-09-30 05:48:36', NULL, '2023-09-30 05:48:36'),
(754, 1, 1, 4, 43, 'আতিকুর রহমান', '10', '01710-356791', '', 'ত্রিমোহনী সরকারী প্রাথমিক বিদ্যালয়,ডাকঃ চাতরা, কোডঃ ৬৩৪১, উপঃ শিবগঞ্জ, জেলাঃ ঝিনাইদহ', '', 1, 0, 'Active', 41, '2023-09-30 05:53:26', NULL, '2023-09-30 05:53:26'),
(755, 4, 1, 4, 49, ' Kazi Nahid Tanzida Dina', '10', ' 01754006769', '', 'ডিনা, বারইয়ারহাট, মিরশরাই, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-09-30 05:56:22', NULL, '2023-09-30 05:56:22'),
(756, 4, 1, 4, 49, 'মোঃ বদরুল ইসলাম', '10', ' 01953711346', '', 'ড্যাফডিল রেসিডেনসিয়াল মডেল স্কুল,চিরিরবন্দর , দিনাজপুর', '', 1, 0, 'Active', 16, '2023-09-30 06:14:23', NULL, '2023-09-30 06:14:23'),
(757, 4, 1, 4, 49, 'MD.Abdul.', '10', '01301072025', '', 'কার্তিকপুর, ইউনিয়ন পরিষদের  সামনে, দোহার, ঢাকা', '', 1, 0, 'Active', 16, '2023-09-30 06:30:56', NULL, '2023-09-30 06:30:56'),
(758, 4, 1, 4, 49, 'Ibrahim patwary', '10', '01831854575', '', 'Bashundhara I block rd-06', '', 1, 0, 'Active', 16, '2023-09-30 06:39:39', NULL, '2023-09-30 06:39:39'),
(759, 4, 1, 4, 49, 'সাইফুর রহমান', '10', '01672219616', '', 'গ্রাম: পাখিয়ালা উপজেলা: বড়লেখা পৌরসভা: বড়লেখা ডাকঘর: বড়লেখা ,সিলেট', '', 1, 0, 'Active', 16, '2023-09-30 06:57:48', NULL, '2023-09-30 06:57:48'),
(760, 4, 1, 4, 49, 'মোহাম্মদ ছাইফ উল্লাহ', '10', '01817-258937', '', 'সাদিয়া হোমিও ক্লিনিক, ধূরুং বাজার।কুতুবদিয়া কক্সবাজার', '', 1, 0, 'Active', 16, '2023-09-30 07:01:56', NULL, '2023-09-30 07:01:56'),
(761, 1, 1, 4, 46, 'কানিজ ফাতেমা', '10', '01715892444', '', 'বিদ্যালয়- মাগুরা সরকারি প্রাথমিক বিদ্যালয় ,  তাড়াইল, কিশোরগঞ্জ', 'বিদ্যালয়', 1, 0, 'Active', 46, '2023-09-30 07:19:51', NULL, '2023-09-30 07:19:51'),
(762, 4, 1, 4, 49, 'Nira', '10', '01303017462', '', 'Nurjahan road,Mohammad pur,Piash', '', 1, 0, 'Active', 16, '2023-09-30 07:28:49', NULL, '2023-09-30 07:28:49'),
(763, 1, 1, 4, 45, 'M A Rob Mia', '10', '01716471618', '', 'Upajela: Palashbari, District: Gaibandha', 'school: Barisal Government Primary School', 1, 0, 'Active', 45, '2023-09-30 08:25:37', NULL, '2023-09-30 08:25:37'),
(764, 1, 1, 4, 43, ' আখতার জাহান', '10', '01714-850797', '', '২৪ নং হোগলাডাঙ্গী সরকারী প্রাথমিক বিদ্যালয়   ডাকঘরঃসাগরকান্দি post code: ৬৬৬১    উপজেলাঃসুজানগর, জেল', '', 1, 0, 'Active', 41, '2023-09-30 08:34:55', NULL, '2023-09-30 08:34:55'),
(765, 1, 1, 4, 43, ' আখতার জাহান', '10', '01714-850797', '', '২৪ নং হোগলাডাঙ্গী সরকারী প্রাথমিক বিদ্যালয়   ডাকঘরঃসাগরকান্দি post code: ৬৬৬১    উপজেলাঃসুজানগর, জেল', '', 1, 0, 'Active', 41, '2023-09-30 08:34:56', NULL, '2023-09-30 08:34:56'),
(766, 4, 1, 4, 49, ' Sabur Ahmed', '10', '01760983652', '', 'উপজেলা: রাণীশংকৈল সদর, জেলা: ঠাকুরগাঁও', '', 1, 0, 'Active', 16, '2023-09-30 09:29:26', NULL, '2023-09-30 09:29:26'),
(767, 4, 1, 4, 49, 'মোঃ জীবন মিয়া', '10', '01812706602', '', 'গ্রামঃ জিরুইন  পৌষ্টঃ জিরুইন(পৌষ্ট কোডঃ ৩৫২৬) থানাঃ বি পাড়া  জেলাঃ কুমিল্লা ', '', 1, 0, 'Active', 16, '2023-09-30 10:09:12', NULL, '2023-09-30 10:09:12'),
(768, 4, 1, 4, 49, 'মোঃ রাকিব হোসেন', '10', '01605716225', '', 'ঠিকানাঃ ডিজিটাল কম্পিউটার, ভান্ডারী বজার (মুক্তিরকান্দি), মতলব উত্তর, চাঁদপুর', '', 1, 0, 'Active', 16, '2023-09-30 10:21:35', NULL, '2023-09-30 10:21:35'),
(769, 4, 1, 4, 49, 'নাবিল', '10', '01816-618530', '', '৪৪ শুক্রাবাদ , হেনা গার্ডেন,  ৩য় তলা , Flat: B-2, ঢাকা -১২০৭ ।', '', 1, 0, 'Active', 16, '2023-10-01 03:24:16', NULL, '2023-10-01 03:24:16'),
(770, 1, 1, 4, 45, 'Fazlul Haque Milon', '10', '01708395535', '', ' Upajela - Lakhsam , District- Comilla', 'school: Ashirpar Government Primary School', 1, 0, 'Active', 45, '2023-10-01 03:28:22', NULL, '2023-10-01 03:28:22'),
(771, 4, 1, 4, 49, 'Shams Arafat Rifat', '10', '01827380302', '', 'kuddo junail.8 No ward Mymensingh Jamalpur - Madarganj Madarganj Balijhuri', '', 1, 0, 'Active', 16, '2023-10-01 03:58:52', NULL, '2023-10-01 03:58:52'),
(772, 1, 1, 4, 41, 'বিসমিল্লাহ পেপার হাউজ', '10', '01786427934', '', 'বগুরা সদর ,বগুরা', 'বিসমিল্লাহ পেপার হাউজ', 1, 0, 'Active', 43, '2023-10-01 04:19:43', NULL, '2023-10-01 04:19:43'),
(773, 1, 1, 4, 46, 'নুরল ইসলাম ', '10', '01756833669', '', 'ঠিকানা - গোয়ালন্দ ,রাজবাড়ি ', 'সহকারি শিক্ষক ', 1, 0, 'Active', 46, '2023-10-01 04:30:52', NULL, '2023-10-01 04:30:52'),
(774, 1, 1, 4, 40, 'দিলিপ কুমার মন্ডল', '10', '', '', '৭ নং উত্তর পূর্বচর লামছিপাতা সঃপ্রাঃবিঃ', '্প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-01 05:14:04', NULL, '2023-10-01 05:14:04');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(775, 1, 1, 4, 40, 'দিলিপ কুমার মন্ডল', '10', '01733267563', '', '৭ নং উত্তর পূর্বচর লামছিপাতা সঃপ্রাঃবিঃ।উপঃদৌলতখান,জেলাঃভোলা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-01 05:18:38', NULL, '2023-10-01 05:18:38'),
(776, 1, 1, 4, 46, 'নিরোদ রায়', '10', '01770210390', '', 'বিদ্যালয়ঃ দিঘলিয়া কাশিম্পুর সরকারি প্রাথমিক বিদ্যালয় , জেলাঃ মাদারিপুর ,উপজেলাঃরাজৈর ,পোস্ট অফিস ৭৯১', 'বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-01 05:20:23', NULL, '2023-10-01 05:20:23'),
(777, 1, 1, 4, 40, 'এ কে এম নজ্রুল ইসলাম', '10', '01818144661', '', 'স্কুলঃ মহিচাইল সঃপ্রাঃবিঃ।চান্দিনা; জেলা : কুমিল্লা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-01 05:33:16', NULL, '2023-10-01 05:33:16'),
(778, 1, 1, 4, 41, 'আব্দুল হাই ', '10', '01720306815', '', 'মানিকগন্জ সদর, মানিকগন্জ ', '১০৫ নং তেওরজানি সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-01 06:01:12', NULL, '2023-10-01 06:01:12'),
(779, 1, 1, 4, 41, 'আব্দুল হাই ', '10', '01720306815', '', '৩৯৫,১/৩ পশ্চিম বান্দাটিয়া,মানিকগন্জ সদর সদর, মানিকগন্জ ', '১০৫ নং তেওরজানি সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-01 06:14:30', NULL, '2023-10-01 06:14:30'),
(780, 1, 1, 4, 40, 'নূরে আলম', '10', '01857563156', '', 'সেরপুর সদর', '্প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-01 06:24:44', NULL, '2023-10-01 06:24:44'),
(781, 1, 1, 4, 42, 'idris ali', '10', '01731208960', '', 'durgapur, netrokona ,post: jagirpara, code: 2420', 'school : 89 jangalia govt primary school', 1, 0, 'Active', 42, '2023-10-01 06:39:38', NULL, '2023-10-01 06:39:38'),
(782, 1, 1, 4, 45, 'Md: Meshbah Uddin Sarkar', '10', '01712094780', '', 'Post Office: Daudkandi, Code: 3516, Upajela: Daudkandi, District: Comilla', 'School: Daudkandi Model Government Primary School', 1, 0, 'Active', 45, '2023-10-01 07:10:04', NULL, '2023-10-01 07:10:04'),
(783, 1, 1, 4, 42, 'sahjahan kobir', '10', '01739121196', '', 'chokosh helapara govt primary school, purbodhola,netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-01 07:21:12', NULL, '2023-10-01 07:21:12'),
(784, 4, 1, 4, 49, 'চঞ্চল সরকার', '10', '01722610020', '', 'চরধুলাই স:প্র; বিদ্যা, সোজা নগর, পাবনা', '', 1, 0, 'Active', 16, '2023-10-01 07:29:32', NULL, '2023-10-01 07:29:32'),
(785, 1, 1, 4, 42, 'sahjahan kobir', '10', '01739121196', '', 'chokosh helapara govt primary school, purbodhola,netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-01 07:36:45', NULL, '2023-10-01 07:36:45'),
(786, 4, 1, 4, 49, 'মোঃ তরিকুল ইসলাম', '10', '01775955900', '', 'চিতারবাজার সরকারি প্রাথমিক বিদ্যালয়।  চিতারবাজার, বোয়ালমারী, ফরিদপুর', '', 1, 0, 'Active', 16, '2023-10-01 08:23:16', NULL, '2023-10-01 08:23:16'),
(787, 4, 1, 4, 49, 'অনুশ্রী দত্ত', '10', '01790587289', '', 'ঠিকানাঃ যশোর ,সদর ৩১ মুজিব সড়ক সার্কিট হাউজের বিপরীতে।', '', 1, 0, 'Active', 16, '2023-10-01 09:28:09', NULL, '2023-10-01 09:28:09'),
(790, 1, 1, 4, 48, 'Umme Rowshan Jahan', '10', '01736804090', '', 'Kajipara govt. primary school, Upozila: Panchagarh Sadar, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-01 09:37:15', NULL, '2023-10-01 09:37:15'),
(791, 4, 1, 4, 49, 'nafisa', '10', '01832873659', '', 'paharchanda, baraitali, chakaria,coxsbazar', '', 1, 0, 'Active', 16, '2023-10-01 10:05:24', NULL, '2023-10-01 10:05:24'),
(792, 1, 1, 4, 47, 'দুলাল হোসেন', '10', '01814265690', '', 'মাটিরাঙ্গা, খাগড়াছড়ি, পোস্ট কোড: ৪৪৫০', 'বড় বিলি সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-01 10:24:59', NULL, '2023-10-01 10:24:59'),
(793, 4, 1, 4, 49, 'অসীম কুমার সেন', '10', '01717551838', '', 'কাঁঠালতলী সরকারী প্রাথমিক বিদ্যালয় কটিয়াদী, কিশোরগঞ্জ ', '', 1, 0, 'Active', 16, '2023-10-01 10:57:34', NULL, '2023-10-01 10:57:34'),
(794, 4, 1, 4, 49, 'খালিদ হোসেন', '10', '01795-344341', '', 'জেলা: খুলনা, পুরাতন পুলিশ লাইন, থানা: খুলনা', '', 1, 0, 'Active', 16, '2023-10-01 11:42:41', NULL, '2023-10-01 11:42:41'),
(795, 4, 1, 4, 49, 'ফরহাদ  হোসেন', '10', '01948954373', '', 'বালিজুডী মাদারগঞ্জ জামালপুর', '', 1, 0, 'Active', 16, '2023-10-02 03:05:16', NULL, '2023-10-02 03:05:16'),
(796, 4, 1, 4, 49, 'নজরুল ইসলাম', '10', '01714925880', '', 'চেকপোস্ট খলিফা পাড়া, রংপুর', '', 1, 0, 'Active', 16, '2023-10-02 03:14:13', NULL, '2023-10-02 03:14:13'),
(797, 4, 1, 4, 49, 'মো হারুন অর রশিদ', '10', '01738736652', '', 'গ্রাম  আমবাড়ীয়া পোস্ট  খাগজানা উপজেলা  কালুখালী জেলা   রাজবাড়ী ', '', 1, 0, 'Active', 16, '2023-10-02 03:19:27', NULL, '2023-10-02 03:19:27'),
(798, 1, 1, 4, 44, 'Anamul Haque chowdhury', '10', '01867426327', '', 'Post Office: Satkaniya, Code: 4386, Upajela: Satkania, District: Chittagong', 'School: Rampur Government Primary School', 1, 0, 'Active', 44, '2023-10-02 03:46:17', NULL, '2023-10-02 03:46:17'),
(799, 4, 1, 4, 49, 'Md faisal Mahmud', '10', '01728631965', '', 'Thana panchbibi Post atapur Joypurhat UCHAI Bajar', '', 1, 0, 'Active', 16, '2023-10-02 04:00:13', NULL, '2023-10-02 04:00:13'),
(800, 1, 1, 4, 42, 'abul kalam azad', '10', '01721750481', '', 'kushtia shadar . kushtia', 'head teacher', 1, 0, 'Active', 42, '2023-10-02 04:02:23', NULL, '2023-10-02 04:02:23'),
(801, 1, 1, 4, 42, 'abul kalam azad', '10', '01721750481', '', 'kushtia shadar . kushtia', 'head teacher', 1, 0, 'Active', 42, '2023-10-02 04:02:24', NULL, '2023-10-02 04:02:24'),
(802, 1, 1, 4, 44, 'Kazi Baby Akter', '10', '01716735718', '', 'Post Office: Satkaniya, Code: 4386, Upajela: Satkania, District: Chittagong', 'school: Dhemsha Government Primary School', 1, 0, 'Active', 44, '2023-10-02 04:17:53', NULL, '2023-10-02 04:17:53'),
(803, 1, 1, 4, 42, 'abul kalam azad', '10', '01721750481', '', 'kushtia shadar . kushtia', 'head teacher', 1, 0, 'Active', 42, '2023-10-02 04:18:17', NULL, '2023-10-02 04:18:17'),
(804, 1, 1, 4, 42, 'abul kalam azad', '10', '01721750481', '', 'kushtia shadar . kushtia', 'head teacher', 1, 0, 'Active', 42, '2023-10-02 04:20:34', NULL, '2023-10-02 04:20:34'),
(805, 4, 1, 4, 49, ' মাহমুদ ', '10', '01748137996', '', 'জেলা :বরিশাল  থানা :বাবুগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-02 04:59:16', NULL, '2023-10-02 04:59:16'),
(806, 4, 1, 4, 49, ' ফাহিমা', '10', '01736272920', '', 'কাশিপুর তেঁতুলতলা লতিফিয়া জামেমসজিদ, বরিশাল সদর বরিশাল', '', 1, 0, 'Active', 16, '2023-10-02 05:12:47', NULL, '2023-10-02 05:12:47'),
(807, 1, 1, 4, 41, 'মিজানুর রহমান', '10', '01710941672', '', 'বগুড়া রোড শাখা , বরিশাল সদর', 'মুন্সি প্রকাশনী', 1, 0, 'Active', 43, '2023-10-02 05:16:01', 1, '2023-12-06 04:37:22'),
(808, 1, 1, 4, 43, 'মোঃ মাসুদুজ্জামান', '10', '01712-657532', '', 'ধলাহাট সরকারি প্রাথমিক বিদ্যালয়, উপঃ জয়পুরহাট সদর, জেলাঃ জয়পুরহাট', '', 1, 0, 'Active', 41, '2023-10-02 05:21:30', NULL, '2023-10-02 05:21:30'),
(809, 1, 1, 4, 41, 'প্রনব কুমার চরকদার ', '10', '01714338029', '', 'হরিরামপুর ,  মানিকগন্জ ।', '১৬ নং গোপিনাথপুর উওরপাড়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-02 05:25:04', NULL, '2023-10-02 05:25:04'),
(810, 1, 1, 4, 46, 'হাসিনা আক্তার জাহান ', '10', '01732955940', '', 'বিদ্যালয়ঃ কাজলা সরকারি প্রাথমিক বিদ্যালয় ,তাড়াইল ,কিশোরগঞ্জ', 'বিদ্যালয়ঃ কাজলা সপ্রাবি', 1, 0, 'Active', 46, '2023-10-02 05:35:22', NULL, '2023-10-02 05:35:22'),
(811, 1, 1, 4, 46, 'মঞ্জুয়ারা কাদরি', '10', '01923193552', '', 'বিদ্যালয়ঃ তেনাপচা সরকারি প্রাথমিক বিদ্যালয় , গোয়ালন্দ, রাজবাড়ি ,পোস্ট অফিসঃ গোয়ালন্দ ', 'বিদ্যালয়ঃ তেনাপচা সপ্রাবি ', 1, 0, 'Active', 46, '2023-10-02 05:50:08', NULL, '2023-10-02 05:50:08'),
(812, 1, 1, 4, 42, 'khadija begum', '10', '01753623209', '', '20 purbo keoabunia govt primary school', 'head teacher', 1, 0, 'Active', 42, '2023-10-02 06:17:59', NULL, '2023-10-02 06:17:59'),
(813, 1, 1, 4, 46, 'মো আব্দুল জলিল ', '10', '01712565633', '', 'বিদ্যালয়ঃ পুর্বা বাইদ্গাও সরকারি প্রাথমিক বিদ্যালয়, জেলাঃঢাকা , উপজেলাঃসাভার ', 'পুর্বা বাইদ্গাও সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-02 06:31:34', NULL, '2023-10-02 06:31:34'),
(814, 4, 1, 4, 49, 'Taslima', '10', '01317705899', '', 'Bank Asia joar sahara bazar Kuril Bishwa Road Nilkhet', '', 1, 0, 'Active', 16, '2023-10-02 06:37:53', NULL, '2023-10-02 06:37:53'),
(815, 4, 1, 4, 49, 'সাগর', '10', '01763904015', '', 'হাউস নং ২৮ সোনারগাঁও জনপথ রোড,  সেক্টর ১১,উত্তরা, ঢাকা!', '', 1, 0, 'Active', 16, '2023-10-02 06:41:46', NULL, '2023-10-02 06:41:46'),
(816, 1, 1, 4, 46, 'মুজিবুল হুদা ', '10', '01636688303', '', 'ঠিকানা :- কিশোরগঞ্জ    পোস্ট অফিসঃ ২৩০০', 'Bismilla library paper house  ', 1, 0, 'Active', 46, '2023-10-02 06:56:47', NULL, '2023-10-02 06:56:47'),
(817, 4, 1, 4, 49, 'জুয়েল মাষ্টার ', '10', ' 01718643711', '', 'মাওনা বাজার, শ্রীপুর,গাজীপুর।', '', 1, 0, 'Active', 16, '2023-10-02 07:03:38', NULL, '2023-10-02 07:03:38'),
(818, 1, 1, 4, 40, 'মোঃআসাদুজ্জামান', '10', '01718332187', '', 'নীলফামারী,সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-02 07:59:24', NULL, '2023-10-02 07:59:24'),
(819, 4, 1, 4, 49, 'Alamgir', '10', '01952803776', '', 'Valuka square master bari Chairman bari mor,mymensingh', '', 1, 0, 'Active', 16, '2023-10-02 08:08:55', NULL, '2023-10-02 08:08:55'),
(820, 1, 1, 4, 48, 'S.M. Shamim Reza', '10', '01745760972', '', 'Kazipur, Shirajgonj', 'Shanta Enterprise', 1, 0, 'Active', 47, '2023-10-02 08:17:41', NULL, '2023-10-02 08:17:41'),
(821, 1, 1, 4, 43, 'তাসলিমা খাতুন', '10', '01718-695693', '', 'লালপুর মডেল আদর্শ সরকারী প্রাথমিক বিদ্যালয়, উপঃলালপুর, জেলাঃ নাটোর', '', 1, 0, 'Active', 41, '2023-10-02 08:20:55', NULL, '2023-10-02 08:20:55'),
(822, 1, 1, 4, 43, 'আতিকুর রহমান(সহকারী শিক্ষা অফিসার)', '10', '01780-495051', '', 'ঠিকানা: উপজেলা শিক্ষা অফিস     উপজেলাঃ কালাই, জেলাঃজয়পুরহাট ', '', 1, 0, 'Active', 41, '2023-10-02 08:35:16', NULL, '2023-10-02 08:35:16'),
(823, 4, 1, 4, 49, 'মোছা-রুজিনা আক্তার ', '10', '01687060001', '', 'ব্রাহ্মণবাড়ীয়া,নবীনগর,শিবপুর,গ্রাম আকবপুর  ২নং ওয়াড', '', 1, 0, 'Active', 16, '2023-10-02 08:36:37', NULL, '2023-10-02 08:36:37'),
(824, 1, 1, 4, 48, 'Promodh Kumar Debnath', '10', '01710887786', '', 'Baka Jagoroni Govt. Primary School,  Post Office: Rarulee, Post Code: 9280, Upozila: Paikgacha, Dist', 'School', 1, 0, 'Active', 47, '2023-10-02 09:00:37', NULL, '2023-10-02 09:00:37'),
(825, 4, 1, 4, 49, 'Sharfarazu', '10', '01612942544', '', 'Haidergonj,raipur,laxmipur', '', 1, 0, 'Active', 16, '2023-10-02 09:07:53', NULL, '2023-10-02 09:07:53'),
(826, 4, 1, 4, 49, ' Md Sharfarazul Islam', '10', '01612942544', '', 'Haidergonj,raipur,laxmipur', '', 1, 0, 'Active', 16, '2023-10-02 09:09:11', NULL, '2023-10-02 09:09:11'),
(827, 4, 1, 4, 49, 'মুহাম্মদ শরীফুজ্জামান প্রো: মোহা. আলী আজম আলী আজম এন্টারপ্রাইজ', '10', '01519 56 42 54', '', 'ধনারপাড় বাজার,মতলব দক্ষিণ, চাঁদপুর।', '', 1, 0, 'Active', 16, '2023-10-02 09:19:49', NULL, '2023-10-02 09:19:49'),
(828, 1, 1, 4, 47, 'সাইফুল ইসলাম', '10', '', '', 'খাগড়া', 'গচ্ছাবিল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-02 09:20:54', NULL, '2023-10-02 09:20:54'),
(829, 4, 1, 4, 49, 'আমার নাম মুক্তা', '10', '01836-044996', '', 'কক্সবাজার  জেলা,মহেশখালী  উপজেলা, হোয়ানক ইউনিয়ন  এ টাইম  বাজার  চৌধুরী  ফার্মেসী', '', 1, 0, 'Active', 16, '2023-10-02 09:22:17', NULL, '2023-10-02 09:22:17'),
(830, 1, 1, 4, 47, 'সাইফুল ইসলাম', '10', '01811629606', '', 'জেলা ঃ খাগড়াছড়ি ,উপজেলাঃমানিকছরি ,পোস্ট ঃ ৪৪৬০ ', 'গচ্ছাবিল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-02 09:26:32', NULL, '2023-10-02 09:26:32'),
(831, 1, 1, 4, 47, 'কহিনুর বেগম', '10', '01718514858', '', 'জেলা ঃ কুড়িগ্রাম ,উপজেলা ,ঃ সদর ,ইউনিয়ন;মোঘলবাসা ', '্মাজাগ্রাম সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 48, '2023-10-02 09:48:24', NULL, '2023-10-02 09:48:24'),
(832, 4, 1, 4, 49, 'Tasmia Maliha ', '10', '01778516519', '', 'Flat 8A Munamugdho tower arong building 21 kalisankar guho road Natunbazar Mymensing', '', 1, 0, 'Active', 16, '2023-10-02 10:01:23', NULL, '2023-10-02 10:01:23'),
(833, 4, 1, 4, 49, 'Yeaz Muhammad Raiyan ', '10', '01716310876', '', 'গাজীপুর, কালিগঞ্জ, বালিগাঁও, (বড় বাড়ি) থানা:কালিগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-02 10:36:37', NULL, '2023-10-02 10:36:37'),
(834, 4, 1, 4, 49, 'Sajnil sajz', '10', '01970877000', '', '১৪৬ গোবরচাকা, সোনাডাঙ্গা খুলনা সদর', '', 1, 0, 'Active', 16, '2023-10-02 11:00:17', NULL, '2023-10-02 11:00:17'),
(835, 4, 1, 4, 49, 'এম আর সৌরভ', '10', '01725689205', '', 'এমসি বাজার জাবের গেইট ( মাওনা) শ্রীপুর উপজেলা গাজীপুর জেলা', '', 1, 0, 'Active', 16, '2023-10-02 11:04:45', NULL, '2023-10-02 11:04:45'),
(836, 1, 1, 4, 43, 'গ্রিন লাইব্রেরী', '10', '01739-630-866', '', 'পুরান বাজার      উপজেলাঃমাদারিপুর সদর, জেলাঃমাদারিপুর', '', 1, 0, 'Active', 41, '2023-10-02 11:08:59', NULL, '2023-10-02 11:08:59'),
(837, 4, 1, 4, 49, 'Sanchita Chokrobarty', '10', '01967607515', '', 'Uttor Kattoli  bangla bajar agborsha chottogram  Babuldotter bari road', '', 1, 0, 'Active', 16, '2023-10-02 11:31:37', NULL, '2023-10-02 11:31:37'),
(838, 4, 1, 4, 49, 'অচিন্ত্য দাস', '10', ' 01710088545', '', '২নং পৌর ওয়ার্ড । আলেকজান্ডার, রামগতি, লক্ষ্মিপুর। চর বসু পাটোয়ারী পাড়া সরকারি প্রাথমিক বিদ্যালয়।কমল ', '', 1, 0, 'Active', 16, '2023-10-02 11:56:53', NULL, '2023-10-02 11:56:53'),
(839, 4, 1, 4, 49, 'Kashab Nath', '10', '01874002020', '', 'কেশব চন্দ্র নাথ, প্রধান শিক্ষক, ইংলিশ ভয়েস স্কুল, খাগড়াছড়ি। সদর ', '', 1, 0, 'Active', 16, '2023-10-02 11:58:34', NULL, '2023-10-02 11:58:34'),
(840, 4, 1, 4, 49, 'মোঃ গোলাম রব্বানী ', '10', '01822705323', '', 'নওগাঁ, মহাদেবপুর। ', '', 1, 0, 'Active', 16, '2023-10-02 12:22:52', NULL, '2023-10-02 12:22:52'),
(841, 4, 1, 4, 49, 'Rojina', '10', ' 01946654817', '', 'Rajibpur Sundorbon Kuriar. Kurigram Distrikt.Thana: Rajibpur.', '', 1, 0, 'Active', 16, '2023-10-02 13:19:52', NULL, '2023-10-02 13:19:52'),
(842, 4, 1, 4, 49, 'Tariquzzaman', '10', '01722755482', '', '', 'বাগাতেরা, সারসা যশোর । আমের বাজার, বেনাপোল স্থলবন্দর', 1, 0, 'Active', 16, '2023-10-03 03:14:54', NULL, '2023-10-03 03:14:54'),
(843, 4, 1, 4, 49, 'Tariquzzaman', '10', '01722755482', '', 'বাগাতেরা, সারসা যশোর । আমের বাজার, বেনাপোল স্থলবন্দর', '', 1, 0, 'Active', 16, '2023-10-03 03:15:34', NULL, '2023-10-03 03:15:34'),
(844, 4, 1, 4, 49, 'মোঃলুৎফর রহমান', '10', '01326182885', '', 'নলুয়া, সখিপুর টাঙ্গাইল। নলুয়া বাংলাদেশ বিমানবাহিনীগাটির সামনে, পাহাড়কাঞ্চন', '', 1, 0, 'Active', 16, '2023-10-03 03:23:08', NULL, '2023-10-03 03:23:08'),
(845, 4, 1, 4, 49, 'মোহাম্মদ হায়দার আলী', '10', '01711731047', '', 'তালহা কম্পিউটার বটতলা, শরীয়তপুর সদর শরীয়তপুর।', '', 1, 0, 'Active', 16, '2023-10-03 03:52:04', NULL, '2023-10-03 03:52:04'),
(846, 4, 1, 4, 49, 'Md. abul kalam Azad', '10', '01745236392', '', 'Thana,homna,  Goripur  district.cumilla', '', 1, 0, 'Active', 16, '2023-10-03 04:04:33', 1, '2023-10-03 07:28:07'),
(847, 1, 1, 4, 46, 'মজিবর রহমান', '10', '01740911356', '', 'ঠিকানা: ৪৪নং মাখনরায় পালা সরকারি প্রাথমিক বিদ্যালয় জেলা : রাজবাড়ী   ,উপজলা :- গোয়ালন্দ', 'স্কুল : ৪৪নং মাখনরায় পালা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-03 04:26:31', NULL, '2023-10-03 04:26:31'),
(848, 4, 1, 4, 49, 'ইমন শেখ', '10', '01969318394', '', 'Shariatpur শরীয়তপুর সদর Shariatpur Bangladesh', '', 1, 0, 'Active', 16, '2023-10-03 04:26:40', NULL, '2023-10-03 04:26:40'),
(849, 4, 1, 4, 49, 'Md. aminul Islam', '10', '01740161754', '', 'Village: kazul kesor postoffice: hat bakohel. Thana.nachul, destrict:chapainowabgong.', '', 1, 0, 'Active', 16, '2023-10-03 04:58:19', 1, '2023-10-03 07:27:39'),
(850, 4, 1, 4, 49, 'সোনিয়া আক্তার', '10', ' 01951775622', '', '১৩\\১১ক,লক্ষীপুরা,গাজীপুর সদর, গাজীপুর', '', 1, 0, 'Active', 16, '2023-10-03 05:28:28', NULL, '2023-10-03 05:28:28'),
(851, 4, 1, 4, 49, 'আব্দুর রহমান ', '10', '01913261172', '', 'কলারোয়া উপজেলা সাতক্ষীরা জেলা।', '', 1, 0, 'Active', 16, '2023-10-03 05:50:56', NULL, '2023-10-03 05:50:56'),
(852, 1, 1, 4, 41, 'নমীতা রানী হালদার ', '10', '01729113306', '', 'উজিরপুর ,বরিশাল ', '১০৮ নং কমলাপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-03 06:07:34', NULL, '2023-10-03 06:07:34'),
(853, 4, 1, 4, 49, 'মো: আলাউদ্দীন খান', '10', '01715984034', '', 'হাজীগঞ্জ সরকারি প্রাথমিক বিদ্যালয়, হাজীগঞ্জ, নারায়ণগঞ্জ সদর।', '', 1, 0, 'Active', 16, '2023-10-03 06:16:38', NULL, '2023-10-03 06:16:38'),
(854, 1, 1, 4, 41, 'কাজি রুহুল মতিন', '10', '01714896881', '', 'নরসিংদী সদর,নরসিংদী ', 'শুভ প্রিন্ট মিডিয়া ', 1, 0, 'Active', 43, '2023-10-03 06:34:28', NULL, '2023-10-03 06:34:28'),
(855, 1, 1, 4, 41, 'জাহাঙ্গীর আলম রানা', '10', '', '', 'কুড়িগ্রাম সদর,কুরিগ্রাম', 'রংপুর প্রাইমারি মিশন', 1, 0, 'Active', 43, '2023-10-03 07:00:05', NULL, '2023-10-03 07:00:05'),
(856, 1, 1, 4, 45, 'Akhilesh Chandra Saha', '10', '01716379400', '', 'Post office-Gobindaganj Sadar, Code-5740, Upajela- Gobindagang, District- Gaibandha', 'School: Maladhar Government Primary School', 1, 0, 'Active', 45, '2023-10-03 07:07:56', NULL, '2023-10-03 07:07:56'),
(857, 1, 1, 4, 41, 'জাহাঙ্গীর আলম রানা', '10', '01318023976', '', 'কুড়িগ্রাম সদর,কুরিগ্রাম', 'রংপুর প্রাইমারি মিশন', 1, 0, 'Active', 43, '2023-10-03 07:09:52', NULL, '2023-10-03 07:09:52'),
(858, 1, 1, 4, 45, 'Milan Kanti Barua', '10', '01715742664', '', 'Post office- Jaldi ,Code-4390, Vill- North Jaldi, Upajela-Banaskhali, District- Chittagong', 'School: Jaldi Keang  Government Primary School', 1, 0, 'Active', 45, '2023-10-03 07:34:36', NULL, '2023-10-03 07:34:36'),
(859, 1, 1, 4, 45, 'Alka Barua', '10', '01837583881', '', 'Post office- Vadalia ,Code-4390, Vill- Minjiritala, Upajela-Banaskhali, District- Chittagong', 'School: Minjiritala Government Primary School', 1, 0, 'Active', 45, '2023-10-03 07:42:36', NULL, '2023-10-03 07:42:36'),
(860, 4, 1, 4, 49, 'মোঃ শাহজাহান বাদশা মাস্টার', '10', '01980976619', '', 'A1 Kindergarten & School, নালিতা বাড়ি শহর, নালিতা বাড়ি, শেরপুর', '', 1, 0, 'Active', 16, '2023-10-03 07:45:42', NULL, '2023-10-03 07:45:42'),
(861, 1, 1, 4, 44, 'Hosne ARA Begum', '10', '', '', 'Post Office: Satkaniya, Code: 4386, Upajela: Satkania, District: Chittagong', 'School : south dharampur government primary school', 1, 0, 'Active', 44, '2023-10-03 07:53:07', NULL, '2023-10-03 07:53:07'),
(862, 1, 1, 4, 44, 'Hosne ARA Begum', '10', '01724021152', '', 'Post Office: south para, Code: 4382, Upajela: Satkania, District: Chittagong', 'School : south dharampur government primary school', 1, 0, 'Active', 44, '2023-10-03 07:57:30', NULL, '2023-10-03 07:57:30'),
(863, 1, 1, 4, 44, 'kamal pasha ', '10', '01817757004', '', 'Post Office: bhujpur, Code: 4350, Upajela: fotikchori, District: Chittagong', 'School: fokir chan government primary School', 1, 0, 'Active', 44, '2023-10-03 08:13:40', NULL, '2023-10-03 08:13:40'),
(864, 1, 1, 4, 40, 'কাশেম আলী', '10', '01732 026299', '', ' আলীরজাহাল,সদর কক্সবাজার', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-03 08:16:29', NULL, '2023-10-03 08:16:29'),
(865, 1, 1, 4, 44, 'Sahidur  lslam', '10', '01735306099', '', 'Post Office: munshiganj, Code: 1500, Upajela: munshiganj,District: munshiganj sadar', 'School: 10/1 ganakpara Government Primary School', 1, 0, 'Active', 44, '2023-10-03 08:28:20', NULL, '2023-10-03 08:28:20'),
(866, 1, 1, 4, 44, 'Sunat kumar das ', '10', '01812725639', '', 'Post Office: Satkaniya, Code: 4387,Upajela: Satkania, District: Chittagong', 'school: Baitani Shaheed Soleiman Government Primary School', 1, 0, 'Active', 44, '2023-10-03 08:40:26', NULL, '2023-10-03 08:40:26'),
(867, 1, 1, 4, 42, 'bahuddin roton', '10', '01722153649', '', 'barhatta,netrokona,post:barhatta,cod:2440', 'head teacher', 1, 0, 'Active', 42, '2023-10-03 08:42:19', NULL, '2023-10-03 08:42:19'),
(868, 1, 1, 4, 40, 'মোঃগোলাম মোস্তফা', '10', '01731208910', '', 'এ.পি.আই শেরপুর,শেরপুর সদর', 'সহকারি উপজেলা শিক্ষা অফিসার', 1, 0, 'Active', 38, '2023-10-03 09:01:16', NULL, '2023-10-03 09:01:16'),
(869, 4, 1, 4, 49, 'আহমেদ ছাব্বির', '10', ' 01616437575', '', 'মৌলভীবাজার, বড়লেখা, দক্ষিণ ভাগ সিলেট', '', 1, 0, 'Active', 16, '2023-10-03 09:19:35', NULL, '2023-10-03 09:19:35'),
(870, 1, 1, 4, 43, 'নিলুফা ইয়াসমীন', '10', '01738831910', '', 'চর রাধাকান্তপুর সরকারী প্রাথমিক বিদ্যালয়  ,   উপজেলাঃপাবনা সদর জেলাঃ পাবনা', '', 1, 0, 'Active', 41, '2023-10-03 09:34:11', NULL, '2023-10-03 09:34:11'),
(871, 1, 1, 4, 46, 'কবিতা চোধুরি ', '10', '01715-580087', '', 'বিদ্যালয়ঃ পল্টাকান্দা সৃজনী সরকারি প্রাথমিক বিদ্যালয় ,    উপজেলাঃ ভৈরব,  জেলাঃ কিশোরগঞ্জ ', 'পল্টাকান্দা সৃজনী সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-03 09:49:47', NULL, '2023-10-03 09:49:47'),
(872, 1, 1, 4, 48, 'Mahfuza Khatun ', '10', '01725864649', '', 'Kolaha govt.primary.school, Upozila: Ghatail, District: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-03 10:11:19', NULL, '2023-10-03 10:11:19'),
(873, 4, 1, 4, 49, 'Rokeya Mokbula', '10', ' 01711911626', '', 'রাজনগর উপজেলা।  মৌলভীবাজার', '', 1, 0, 'Active', 16, '2023-10-03 10:15:31', NULL, '2023-10-03 10:15:31'),
(874, 1, 1, 4, 47, 'গোলাম কিবরিয়া', '10', '01912494062', '', '৮২ নং নন্দলাল্পুর সঃপ্রাঃবিঃ,নারায়নগঞ্জ সদর,ফতুল্লা।', 'প্রধান শিক্ষক', 1, 0, 'Active', 48, '2023-10-03 10:19:17', NULL, '2023-10-03 10:19:17'),
(875, 4, 1, 4, 49, 'মোঃ অলিউর রহমান', '10', '01716711303', '', 'শাহপরান, যমুনা, সিলেট সদর', '', 1, 0, 'Active', 16, '2023-10-03 10:22:29', NULL, '2023-10-03 10:22:29'),
(876, 1, 1, 4, 48, 'Hasan-Ul-Karim', '10', '01712137975', '', 'Raghunathpur govt.primary.school, Upozila: Shirajganj sadar, District: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-03 10:32:08', NULL, '2023-10-03 10:32:08'),
(877, 1, 1, 4, 41, 'গোবিন্দ চন্দ্র কুন্ড ', '10', '01711583569', '', 'গলাচিপা , পটুয়াখালি ।', '১৬৩ নং মাঝগ্রাম প্রগতি সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-03 10:34:56', NULL, '2023-10-03 10:34:56'),
(878, 1, 1, 4, 48, 'Jhankar Ali', '10', '01714593585', '', 'ATO, Paikgacha, Khulna', 'ATO', 1, 0, 'Active', 47, '2023-10-03 10:37:27', NULL, '2023-10-03 10:37:27'),
(879, 1, 1, 4, 44, 'Md. Abdur Rashid ', '10', '01724021152', '', 'Post Office: Unahat Singra, Code: 5942, Upazila: dupchachia , District: Bogura', 'school: Unahat Singra Government Primary School', 1, 0, 'Active', 44, '2023-10-03 10:48:56', NULL, '2023-10-03 10:48:56'),
(881, 1, 1, 4, 47, 'মো ইউসুফ', '10', '01713636000', '', 'জেনোয়াখালী,উপজেলা ,হাতিয়া,ইউনিয়ন;ভরিরচর  পোস্ট কোড ৩৮৯০', 'সাগরিকা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-03 11:14:56', NULL, '2023-10-03 11:14:56'),
(882, 4, 1, 4, 49, 'গ্রামঃ ধেরেরা  পোঃ জোয়াগ  উপজেলা ঃ চান্দিনা  জেলা কুমিল্লা', '10', ' 01741919399', '', '', '', 1, 0, 'Active', 16, '2023-10-03 12:07:48', NULL, '2023-10-03 12:07:48'),
(883, 4, 1, 4, 49, 'মোঃ  সাইফুল ইসলাম  ', '10', '01741919399', '', 'গ্রামঃ ধেরেরা  পোঃ জোয়াগ  উপজেলা ঃ চান্দিনা  জেলা কুমিল্লা', '', 1, 0, 'Active', 16, '2023-10-03 12:08:20', NULL, '2023-10-03 12:08:20'),
(884, 4, 1, 4, 49, 'হিরামোন', '10', '01888656537', '', 'চরভাট,খাশেরহাট,বৈরাগীবাজার সুবর্নচর, নোয়াখালী ', '', 1, 0, 'Active', 16, '2023-10-03 12:23:04', NULL, '2023-10-03 12:23:04'),
(885, 4, 1, 4, 49, 'মোঃ মাইন উদ্দিন।', '10', '01764225150', '', 'চর বিশ্বাস ইউনিয়ন গলাচিপা উপজেলা পটুয়াখালী জেলা', '', 1, 0, 'Active', 16, '2023-10-03 12:52:09', NULL, '2023-10-03 12:52:09'),
(886, 4, 1, 4, 49, 'জাহিদুল ইসলাম', '10', '01746997270', '', 'উপজেলা:বাসাইল  কাওলজানি ইউনিয়ন  সুন্না বাজার  বাসাইল টাংগাইল', '', 1, 0, 'Active', 16, '2023-10-04 03:44:19', NULL, '2023-10-04 03:44:19'),
(887, 4, 1, 4, 49, 'আক্তারুজ্জামান সুমন', '10', ' 01814947710', '', 'প্রদিপ লাইব্রেরি, স্কুল গেইট,  জোরারগঞ্জ বাজার  ডাকঘর: জোরারগঞ্জ  থানা: জোরারগঞ্জ  উপজেলা: মিরসরাই  ', '', 1, 0, 'Active', 16, '2023-10-04 03:50:11', NULL, '2023-10-04 03:50:11'),
(888, 4, 1, 4, 49, 'Meri Na', '10', '017 36354406', '', 'শলপী সরকারি প্রাথমিক বিদ্যালয় পোঃ শলপী থানাঃধামইরহাট জেলাঃনওগাঁ', '', 1, 0, 'Active', 16, '2023-10-04 04:11:17', NULL, '2023-10-04 04:11:17'),
(889, 1, 1, 4, 43, 'কমলেশ চন্দ্র মল্লিক', '10', '01716618410', '', 'উপ: টুঙ্গিপাড়া, জেলা: গোপালগঞ্জ', 'কেড়াইল কোপা স. প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-04 04:24:30', NULL, '2023-10-04 04:24:30'),
(890, 1, 1, 4, 41, 'পাপিয়া সুলতানা ', '10', '01604436468', '', 'হরিরামপুর ,  মানিকগন্জ ।', '৭৬ নং আগরাইল দরিকান্দি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-04 05:49:17', NULL, '2023-10-04 05:49:17'),
(891, 1, 1, 4, 44, 'Harunur Rashid', '10', '018161531296', '', 'Add: Karanihat, Upazila-Shatkania, Distirct-Chittagong.', 'School : Chadaha Government Primary School', 1, 0, 'Active', 44, '2023-10-04 05:50:38', NULL, '2023-10-04 05:50:38'),
(892, 1, 1, 4, 46, 'মো হাবিবুল ইসলাম খান ', '10', '01725771430', '', 'বরুহাস সরকারি প্রাথমিক বিদ্যালয়,, উপজেলাঃতাড়াইল ,জেলাঃ কিশোরগঞ্জ ', 'বরুহাস সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-04 05:55:45', NULL, '2023-10-04 05:55:45'),
(893, 1, 1, 4, 44, 'Md . Mainuddin', '10', '01712378564', '', 'Add: Karanihat, Upazila-Shatkania, Distirct-Chittagong.', 'URC', 1, 0, 'Active', 44, '2023-10-04 06:11:59', NULL, '2023-10-04 06:11:59'),
(894, 1, 1, 4, 45, 'Mosammat Mayanur Akhter', '10', '01971621011', '', 'School Name : Dori Vasania Goverment Pramary School. Upajela- Homna, District- Comilla', 'School: Dori Vasaniya Government Primary School', 1, 0, 'Active', 45, '2023-10-04 06:14:49', 1, '2023-10-08 08:10:35'),
(895, 1, 1, 4, 45, 'Rashedul  Islam', '10', '01813903680', '', 'Post office- Iqbal Park, Code-4365, Upajela-Boyalkhali, District- Chittagong', 'School: Akubdondi Government Primary School', 1, 0, 'Active', 45, '2023-10-04 06:35:45', NULL, '2023-10-04 06:35:45'),
(896, 1, 1, 4, 46, 'মাহমুদ আলম ', '10', '01712458731', '', 'সুরংগলস সরকারি প্রাথমিক বিদ্যালয় , উপ,  জেলাঃতাড়াইল ,জেলাঃ কিশোরগঞ্জ ', 'সুরংগলস সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-04 06:46:05', NULL, '2023-10-04 06:46:05'),
(897, 1, 1, 4, 45, 'Md. Anwar sadat', '10', '01811214294', '', 'Post office-Ramakrishnapur, Code-3541, Upajela-Homna, District- Comilla', 'School: Ramakrishnapur Government Primary School', 1, 0, 'Active', 45, '2023-10-04 07:14:21', NULL, '2023-10-04 07:14:21'),
(898, 4, 1, 4, 49, 'কেয়া আক্তার', '10', '01736166570', '', 'শ্রীনগর (১) সপ্রাবি,ভৈরব, কিশোরগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-04 07:46:53', NULL, '2023-10-04 07:46:53'),
(899, 1, 1, 4, 42, 'আব্দুর রাজ্জাক', '10', '01843961390', '', 'তারাশ সরকারি প্রাথমিক ,পুঠিয়া , রাজশাহী', 'head teacher', 1, 0, 'Active', 42, '2023-10-04 08:13:08', NULL, '2023-10-04 08:13:08'),
(900, 1, 1, 4, 46, 'মো আরিফ হাসান', '10', '01793956638', '', 'ঠিকানা : মোহাম্মদপুর, ঢাকা ', 'মর্ডান গ্রন্থ লাইব্রেরি ', 1, 0, 'Active', 46, '2023-10-04 08:13:12', NULL, '2023-10-04 08:13:12'),
(901, 1, 1, 4, 42, 'শাহ জামাল', '10', '01676854108', '', 'তিশা লাইব্রেরী এন্ড ষ্টেশনারী', 'লাইবেরিয়ান', 1, 0, 'Active', 42, '2023-10-04 08:23:51', NULL, '2023-10-04 08:23:51'),
(902, 4, 1, 4, 49, 'মো: কবির হোসেন', '10', '01736166570', '', '১১২ নং মোহাম্মদ পুর সেরা সপ্রাবি,ডাকঘর: রসুলগঞ্জ বাজার-৩০৬৪,জগন্নাথপুর,সুনামগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-04 08:24:50', NULL, '2023-10-04 08:24:50'),
(903, 1, 1, 4, 42, 'শাহ জামাল', '10', '01676854108', '', 'তিশা লাইব্রেরী এন্ড ষ্টেশনারী, বরগুনা সদর, বরগুনা', 'লাইবেরিয়ান', 1, 0, 'Active', 42, '2023-10-04 08:28:24', NULL, '2023-10-04 08:28:24'),
(904, 1, 1, 4, 42, 'শাহ জামাল', '10', '01676854108', '', 'তিশা লাইব্রেরী এন্ড ষ্টেশনারী, বরগুনা সদর, বরগুনা', 'লাইবেরিয়ান', 1, 0, 'Active', 42, '2023-10-04 08:29:39', NULL, '2023-10-04 08:29:39'),
(905, 4, 1, 4, 49, 'রানু রহমান, ', '10', '01835840973', '', 'C/O, আবদুল কাদের মোক্তার বাড়ি,  মুরগির ফার্মের উত্তর মোড়,  পশ্চিম মাইজদী,  নোয়াখালী সদর, নোয়াখালী', '', 1, 0, 'Active', 16, '2023-10-04 08:29:58', NULL, '2023-10-04 08:29:58'),
(906, 4, 1, 4, 49, 'সুজয় সরকার', '10', '01313799656', '', 'নাভারন সাতক্ষীরা মোড়,  শার্শা,যশোর,', '', 1, 0, 'Active', 16, '2023-10-04 08:31:55', NULL, '2023-10-04 08:31:55'),
(907, 1, 1, 4, 40, 'আজাদ এন্টারপ্রাইজ', '10', '০১৭১৫২৪০৩৩৯', '', 'হবিগজ্ঞ,,সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-04 08:33:28', NULL, '2023-10-04 08:33:28'),
(908, 1, 1, 4, 42, 'জাকির হোসেন খান', '10', '01713962154', '', 'আমতলি বন্দর মডেল সরকারি প্রাথমিক বিদ্যালয়', 'প্রধান শিক্ষক', 1, 0, 'Active', 42, '2023-10-04 08:33:49', NULL, '2023-10-04 08:33:49'),
(909, 1, 1, 4, 41, 'সুভাস দাশ ', '10', '01820719472', '', 'খাগড়াছড়ি সদর, খাগড়াছড়ি', 'মুন্না রকমারি সমাহার', 1, 0, 'Active', 43, '2023-10-04 08:52:32', NULL, '2023-10-04 08:52:32'),
(910, 4, 1, 4, 49, 'shaalam', '10', '01316998536', '', 'shajathpur,khilbaritak,joramosjid Dhaka Dhaka - North Badda Hossain Market', '', 1, 0, 'Active', 16, '2023-10-04 09:04:35', NULL, '2023-10-04 09:04:35'),
(911, 1, 1, 4, 48, 'Chonda Ghosh', '10', '01711120909', '', 'Agorghata govt.primary.school, Post Office: Agorghata, Post Code: 9280 Upozila: Paikgacha, District:', 'School', 1, 0, 'Active', 47, '2023-10-04 09:11:31', NULL, '2023-10-04 09:11:31'),
(912, 4, 1, 4, 49, 'মো: রবিউল করিম ', '10', ' 01734129095', '', 'মো: রবিউল করিম মাষ্টার, মান্নান নগর,  তাড়াশ, সিরাজগঞ্জ।', '', 1, 0, 'Active', 16, '2023-10-04 09:20:06', NULL, '2023-10-04 09:20:06'),
(913, 1, 1, 4, 43, 'আকরাম আলী', '10', '01774-367839', '', 'উপঃ লালপুর, জেলাঃ নাটোর', 'মমিনপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-04 09:31:47', NULL, '2023-10-04 09:31:47'),
(914, 1, 1, 4, 45, 'Md. Lutfar Rahman', '10', '01831504588', '', 'Upajela- Homna, District- Comilla', 'School: Chayfulla Kandi Government Primary School', 1, 0, 'Active', 45, '2023-10-04 09:46:59', NULL, '2023-10-04 09:46:59'),
(915, 1, 1, 4, 44, 'Golam Rabbani ', '10', '01725999701', '', 'Post : Naruya Mala , Code: 5820, Upazila: Gabtali, District : Bagura.', 'School : Taiyer  para government school', 1, 0, 'Active', 44, '2023-10-04 09:52:00', NULL, '2023-10-04 09:52:00'),
(916, 1, 1, 4, 45, 'Sohel Parveen', '10', '01954676388', '', 'Post office-Vijaynagar, Code-3546, Upajela- Homna, District- Comilla', 'School: Vijaynagar Government Primary School', 1, 0, 'Active', 45, '2023-10-04 10:03:21', NULL, '2023-10-04 10:03:21'),
(917, 1, 1, 4, 43, 'শাহনেওয়াজ পারভীন', '10', '01726-758484', '', 'উপঃপাবনা সদর, জেলাঃ পাবনা', 'হলুদবাড়িয়া সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-04 10:36:58', NULL, '2023-10-04 10:36:58'),
(918, 1, 1, 4, 47, 'রাবেয়া আক্তার', '10', '01788336873', '', 'জেলা ঃ নরসিংদী ,উপজেলা ,ঃ বেলাবো , ', 'বাবলা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-04 11:14:51', NULL, '2023-10-04 11:14:51'),
(919, 1, 1, 4, 47, 'সালেহা খাতুন', '10', '01725618921', '', 'জেলা : কুড়িগ্রাম ,উপজেলা : সদর ', 'চাকেন্দা খানপাড়া', 1, 0, 'Active', 48, '2023-10-04 11:26:42', 1, '2023-10-18 07:29:54'),
(920, 4, 1, 4, 49, 'শবনম লিজা', '10', '01861745057', '', ' সুসং দুর্গাপুর  জেলা নেত্রকোনা ', '', 1, 0, 'Active', 16, '2023-10-04 11:59:25', NULL, '2023-10-04 11:59:25'),
(921, 4, 1, 4, 49, 'আব্দুল হান্নান সরকার ', '10', '01758483085', '', 'জেলা-জামালপুর , সদর বাউরাবারি চরপড়াবাজার । ', '', 1, 0, 'Active', 16, '2023-10-04 12:27:35', NULL, '2023-10-04 12:27:35'),
(922, 4, 1, 4, 49, 'মোঃ নয়ন সরকার ', '10', '01742337233', '', 'জেলা: ব্রাহ্মবাড়িয়া উপজেলা: নাসিরনগর সদর,বি.বাড়িয়া', '', 1, 0, 'Active', 16, '2023-10-05 03:10:34', NULL, '2023-10-05 03:10:34'),
(923, 4, 1, 4, 49, 'রাখি আক্তার ', '10', '01755418697', '', 'গ্রাম + ইউনিয়ন :চরকালেখা থানা: মুলাদি জেলা: বরিশাল।', '', 1, 0, 'Active', 16, '2023-10-05 03:18:04', NULL, '2023-10-05 03:18:04'),
(924, 4, 1, 4, 49, 'জেসন বড়ুয়া ', '10', '01813676307', '', 'প্রনব ইলেকট্রনিক( উপজেলা পেট্রােল পাম্পের পাশে? উপজেলা: রামু, জেলা : কক্সবাজার', '', 1, 0, 'Active', 16, '2023-10-05 03:25:50', NULL, '2023-10-05 03:25:50'),
(925, 4, 1, 4, 49, 'Abul Kasem Sumon', '10', '01715642756', '', 'গ্রাম- মহিমাউড়া, পোঃ পঞ্চাশ,ইউনিয়ন- শানখলা, উপজেলা- চুনারুঘাট, হবিগঞ্জ। শায়েস্তাগঞ্জ কুরিয়ায় দিবেন।', '', 1, 0, 'Active', 16, '2023-10-05 03:33:08', NULL, '2023-10-05 03:33:08'),
(926, 4, 1, 4, 49, 'ইয়াসমিন আক্তার', '10', '01879156569', '', 'জেলা: চট্রগ্রাম থানা: কর্ণফুলি , দৌলতপুর', '', 1, 0, 'Active', 16, '2023-10-05 04:22:21', NULL, '2023-10-05 04:22:21'),
(927, 4, 1, 4, 49, ' Rashed Murad', '10', '01852004134', '', 'এহসান,  লোহাগাড়া চট্টগ্রাম এমচরহাট', '', 1, 0, 'Active', 16, '2023-10-05 04:36:27', NULL, '2023-10-05 04:36:27'),
(928, 1, 1, 4, 41, 'মোঃনায়েব আলি', '10', '01718513956', '', ' হরিরামপুর ,  মানিকগন্জ ।', 'গপিনাথপুর মধ্যপাড়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-05 04:58:55', NULL, '2023-10-05 04:58:55'),
(929, 1, 1, 4, 41, 'মোঃ রিপন মিয়া ', '10', '01721487487', '', 'রাজাপুর , ঝালকাঠি ।', 'জেলখানা রোড ,রাজাপুর।', 1, 0, 'Active', 43, '2023-10-05 05:15:12', NULL, '2023-10-05 05:15:12'),
(930, 1, 1, 4, 46, 'abul kasem ', '10', '', '', '', 'school', 1, 0, 'Active', 46, '2023-10-05 05:18:10', NULL, '2023-10-05 05:18:10'),
(931, 4, 1, 4, 49, 'মোঃ রুহুল আমীন ', '10', '01746025451', '', 'সিলেট সিটি কর্পোরেশন রায়নগর মিতালী  এক নম্বর লেন ৪৫ নং বাসা', '', 1, 0, 'Active', 16, '2023-10-05 05:19:24', NULL, '2023-10-05 05:19:24'),
(932, 1, 1, 4, 46, 'আবুল কাশেম ', '10', '01716029931', '', 'ভাদেরা সরকারি প্রাথমিক বিদ্যালয় ,উপজেলাঃ তাড়াইল , জেলাঃ কিশোরগঞ্জ ', 'ভাদেরা সঃ প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-05 05:21:14', NULL, '2023-10-05 05:21:14'),
(933, 1, 1, 4, 45, 'Rokeya Begum', '10', '01745580544', '', 'Post office-Manipur, Code-3540, Upajela-Homna, District- Comilla', 'School: Manipur-1 Government Primary School', 1, 0, 'Active', 45, '2023-10-05 05:55:14', NULL, '2023-10-05 05:55:14'),
(934, 1, 1, 4, 45, 'Jewel Begum', '10', '01714314147', '', 'Post office-Shahgada, Code-3544, Upajela- Muradnagar, District- Comilla', 'School: Shahgada Government Primary School', 1, 0, 'Active', 45, '2023-10-05 06:01:55', NULL, '2023-10-05 06:01:55'),
(935, 4, 1, 4, 49, 'মোঃমকবুল হোসেন', '10', ' 01719303988', '', 'মর্নিংস্টার একাডেমি  চরগাও বিশ্বম্ভপুর সুনামগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-05 06:06:31', NULL, '2023-10-05 06:06:31'),
(936, 1, 1, 4, 45, 'Gulshan Ara Begum', '10', '01731077475', '', 'post office-Pirkashimpur, Code-3543, Upajela- Muradnagar, Comilla', 'School: karaibari Government Primary School', 1, 0, 'Active', 45, '2023-10-05 06:16:36', NULL, '2023-10-05 06:16:36'),
(937, 1, 1, 4, 42, 'abul kalam azad', '10', '01721750481', '', 'kushtia shadar . kushtia,shaldofo govt primary school.', 'head teacher', 1, 0, 'Active', 42, '2023-10-05 06:24:48', NULL, '2023-10-05 06:24:48'),
(938, 1, 1, 4, 41, 'মাইনুদ্দীন নিউটন', '10', '01982844419', '', 'কাঠালিয়া, ঝালকাঠি।', '৬৯ নং পশ্চিম ফিটকী সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-05 06:25:40', NULL, '2023-10-05 06:25:40'),
(939, 4, 1, 4, 49, 'অনুপ সাহা', '10', '01716183606', '', '৮১২, সৃষ্টি দক্ষিণ বাগিচাগাও আদর্শ সদর কুমিল্লা কুমিল্লা -৩৫০০ কুমিল্লা।', '', 1, 0, 'Active', 16, '2023-10-05 06:29:12', NULL, '2023-10-05 06:29:12'),
(940, 1, 1, 4, 42, 'afsari begum', '10', '01770198633', '', 'shadhupara govt primary school, purbodhola, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-05 06:33:14', NULL, '2023-10-05 06:33:14'),
(941, 4, 1, 4, 49, 'Shahanaj Amin', '10', '01928826445', '', '654, Rainbow building,Gabtola, Moughbazar,  Dhaka', '', 1, 0, 'Active', 16, '2023-10-05 06:36:32', NULL, '2023-10-05 06:36:32'),
(942, 1, 1, 4, 45, 'Md. Abdus Salam', '10', '01822495825', '', 'post Office- Naergao Bazar, Code-3640,  Upojela- Matlab South, District- Chandpur', 'school: Peyari Government Primary School', 1, 0, 'Active', 45, '2023-10-05 07:18:07', NULL, '2023-10-05 07:18:07'),
(943, 1, 1, 4, 42, 'mrs.afroza', '10', '01758052505', '', 'taltoli,borguna, dokkhin showdagorpara govt primary school', 'head teacher', 1, 0, 'Active', 42, '2023-10-05 07:33:19', NULL, '2023-10-05 07:33:19'),
(944, 4, 1, 4, 49, 'আল মামুন ইসলাম ', '10', '01763565955', '', 'কাশেমপুর সিটি কর্পোরেশন, গাজীপুর।', '', 1, 0, 'Active', 16, '2023-10-05 07:45:12', NULL, '2023-10-05 07:45:12'),
(945, 4, 1, 4, 49, 'মো: ওমর ফারুক ', '10', '01626614414', '', 'কলোনি জামে মসজিদ খিলগাও ঢাকা', '', 1, 0, 'Active', 16, '2023-10-05 07:50:38', NULL, '2023-10-05 07:50:38'),
(946, 4, 1, 4, 49, 'Shadatug zaman ', '10', '01772528418', '', 'New ajmir Enterprise pholpoty satmata bogra', '', 1, 0, 'Active', 16, '2023-10-05 08:09:37', NULL, '2023-10-05 08:09:37'),
(947, 1, 1, 4, 40, 'মলিনা খানিম', '10', '01716257025', '', 'বাগেরহাট সদর।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-05 08:12:29', NULL, '2023-10-05 08:12:29'),
(948, 1, 1, 4, 42, 'nur muhammad', '10', '01726040266', '', 'komolpur govt primary school, mohongonj,netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-05 08:14:04', NULL, '2023-10-05 08:14:04'),
(949, 1, 1, 4, 41, 'শামসুল হক', '10', '01715275598', '', 'উজিরপুর ,বরিশাল ', 'চথলবাড়ি সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-05 08:17:42', NULL, '2023-10-05 08:17:42'),
(950, 1, 1, 4, 40, 'হেলাল ক্যালেন্ডার', '10', '01778587236', '', 'রংপুর সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-05 08:34:18', NULL, '2023-10-05 08:34:18'),
(951, 1, 1, 4, 48, 'Mohadeb Chandra Shardar', '10', '01955786458', '', 'Khoriya Minazachok govt.primary.school. Upozila: Paikgacha, District: Khulna', 'School', 1, 0, 'Active', 47, '2023-10-05 08:36:27', NULL, '2023-10-05 08:36:27'),
(952, 1, 1, 4, 45, 'Nilima Begum', '10', '01776395395', '', 'Post office- Roachal, Code- 3544,Upajela- Muradnagar, District-Comilla', 'School: Kurakhal Government Primary School', 1, 0, 'Active', 45, '2023-10-05 08:43:43', NULL, '2023-10-05 08:43:43'),
(953, 1, 1, 4, 43, 'আব্দুর রহিম', '10', '01721747874', '', 'উপজেলাঃবেড়া, জেলাঃপাবনা', 'খানেবাড়ি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-05 09:02:26', 1, '2023-10-22 03:59:05'),
(954, 4, 1, 4, 49, 'মোঃ রাসেল', '10', '01745891013', '', 'ক্লাবগঞ্জ বাজার গ্রামঃ দক্ষিণ ভূতের দিয়া ডাকঘরঃ কেদারপুর  উপজেলাঃবাবুগঞ্জ  জেলাঃ বরিশাল', '', 1, 0, 'Active', 16, '2023-10-05 09:13:21', NULL, '2023-10-05 09:13:21'),
(955, 4, 1, 4, 49, 'বনি আমিন', '10', '01825539423', '', 'জেলা পিরোজপুর উপজেলা মঠবাড়িয়া গ্রাম টিকিকাটা মাদ্রাসা মাদরাসা ই বাইতুর রসূল স', '', 1, 0, 'Active', 16, '2023-10-05 09:37:16', NULL, '2023-10-05 09:37:16'),
(956, 4, 1, 4, 49, 'আমিনা ', '10', '01710087797', '', 'বুড়ির খাল বাজার, গৌরিচন্না, বরগুনা সদর', '', 1, 0, 'Active', 16, '2023-10-05 09:39:04', NULL, '2023-10-05 09:39:04'),
(957, 1, 1, 4, 44, 'Abul kalam Azad', '10', '01719976317', '', 'Upojela- Shibganj, District- Bogura', 'School: Bihar Government Primary School', 1, 0, 'Active', 44, '2023-10-05 09:39:15', NULL, '2023-10-05 09:39:15'),
(958, 4, 1, 4, 49, 'Amrin', '10', '01764649356', '', 'Agargaon taltola, Shotodol complex, Dhaka', '', 1, 0, 'Active', 16, '2023-10-05 09:50:32', NULL, '2023-10-05 09:50:32'),
(959, 4, 1, 4, 49, 'Bhupati Ray', '10', ' 01700712317', '', 'জেলা: নওগাঁ, থানা: মান্ড়া, প্রশাদপুর', '', 1, 0, 'Active', 16, '2023-10-05 10:00:25', NULL, '2023-10-05 10:00:25'),
(960, 4, 1, 4, 49, 'মো: সেলিম ', '10', '01627778233', '', 'জেলা-কুমিল্লা,থানা- দাউদকান্দি,বদলা খাল, উ:নাছির উদ্দিন সা.প্রা.বিদ্য', '', 1, 0, 'Active', 16, '2023-10-05 10:00:48', NULL, '2023-10-05 10:00:48'),
(961, 4, 1, 4, 49, 'Md. Mosharrof Hossain', '10', '01717073010', '', 'House:09, Road:17, Sector:04, Uttara, Dhaka', '', 1, 0, 'Active', 16, '2023-10-05 10:14:20', NULL, '2023-10-05 10:14:20'),
(962, 4, 1, 4, 49, 'জুয়েলী খানম ', '10', '0 1721-821020', '', 'কাজী জালালউদ্দিন বালক সরকারি প্রাথমিক বিদ্যালয় কাজীটুলা, সিলেট সিটি কর্পোরেশন, সদর, সিলেট।', '', 1, 0, 'Active', 16, '2023-10-05 11:13:22', NULL, '2023-10-05 11:13:22'),
(963, 1, 1, 4, 46, 'মো গোলাম মোস্তফা ', '10', '01724170162', '', 'বিদ্যালয়ঃ কার্তিকখিলা সরকারি প্রাথমিক বিদ্যালয়, উপজেলাঃ তাড়াইল, জেলাঃ কিশোরগঞ্জ ', 'কার্তিকখিলা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-05 11:21:06', NULL, '2023-10-05 11:21:06'),
(964, 1, 1, 4, 47, 'মোঃ মুনযুরুল হক', '10', '01741023200', '', 'জেলা ঃ ময়মনন্সিহ ,উপজেলাঃমক্তাগাছা, ', '্মক্তাগাছা খিলগাঁতে সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-10-05 11:30:50', NULL, '2023-10-05 11:30:50'),
(965, 4, 1, 4, 49, 'Md nayon', '10', ' 01717192427', '', 'rampura kacha bazar Dhaka', '', 1, 0, 'Active', 16, '2023-10-05 11:38:53', NULL, '2023-10-05 11:38:53'),
(966, 4, 1, 4, 49, 'পার্থ গাইন ', '10', '01752901921', '', 'গ্রাম : দক্ষিণ চড়কগাছিয়া (বটতলা)  ইউনিয়ন: সাপলেজা।  মঠবাড়ীয়া পিরোজপুর ', '', 1, 0, 'Active', 16, '2023-10-05 12:14:03', NULL, '2023-10-05 12:14:03'),
(967, 4, 1, 4, 49, 'Tanzina', '10', '01834 762737', '', '507, West Nakhalpara 10 number goli Tejgaon,Dhaka-1215', '', 1, 0, 'Active', 16, '2023-10-05 12:29:33', NULL, '2023-10-05 12:29:33'),
(968, 4, 1, 4, 49, 'Rabiul chirirbanda', '10', '01751493856', '', ' গ্রাম: ৭ নাম্বার আউলিয়া পুকুর, উপজেলা: পিজি বন্দর, জেলা: দিনাজপুর', '', 1, 0, 'Active', 16, '2023-10-07 03:13:34', NULL, '2023-10-07 03:13:34'),
(969, 4, 1, 4, 49, ' সাইফুর রহমান', '10', '01672219616', '', 'গ্রাম: পাখিয়ালা উপজেলা: বড়লেখা পৌরসভা: বড়লেখা ডাকঘর: বড়লেখা', '', 1, 0, 'Active', 16, '2023-10-07 03:57:11', NULL, '2023-10-07 03:57:11'),
(970, 4, 1, 4, 49, 'Suman Mia', '10', '01728788820', '', 'গ্রাম: কংশাপুরা পোস্ট লতাব্দি, উপজেলা: সিরাজদিখান, , জেলা: মুন্সিগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-07 04:04:00', NULL, '2023-10-07 04:04:00'),
(971, 1, 1, 4, 45, 'Masud Ibne Hussain', '10', '01819118949', '', 'Rajaganj, Comilla', ' Library-Parma Enterprises', 1, 0, 'Active', 45, '2023-10-07 04:05:12', NULL, '2023-10-07 04:05:12'),
(972, 1, 1, 4, 44, 'Nachima Akhter', '10', '01830081191', '', 'Post Office - Kutubdia Golabazar, Code-4386, Upajela- Kutubdia, District-Chittagong', 'School: Jankollan Adorsho Government Primary School', 1, 0, 'Active', 44, '2023-10-07 04:26:18', NULL, '2023-10-07 04:26:18'),
(973, 1, 1, 4, 44, 'Nachima Akhter', '10', '01830081191', '', 'Post Office - Kutubdia Golabazar, Code-4386, Upajela- Satkaniya, District-Chittagong', 'School: Jankollan Adorsho Government Primary School', 1, 0, 'Active', 44, '2023-10-07 04:31:56', NULL, '2023-10-07 04:31:56'),
(974, 4, 1, 4, 49, 'শেখ জাবেদ', '10', '01818540383', '', 'এ,কে,খান মোড় পাহাড়তলী চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-10-07 04:45:05', NULL, '2023-10-07 04:45:05'),
(975, 4, 1, 4, 49, 'মোঃ জাহিদ', '10', '01816352354', '', 'N S T U রোড় পৃর্ব শুল্লকিয়া মতি আলাম বাজার থানা সদর জেলা নোয়াখালী', '', 1, 0, 'Active', 16, '2023-10-07 04:46:07', NULL, '2023-10-07 04:46:07'),
(976, 4, 1, 4, 49, 'Sarmin akter farjana', '10', '01771480009', '', '.barguna zila,taltoli upozila.rohan bus counter', '', 1, 0, 'Active', 16, '2023-10-07 04:57:42', NULL, '2023-10-07 04:57:42'),
(977, 4, 1, 4, 49, 'Eftekhar Joarder', '10', '01746256866', '', 'Manager, Agrani Bank Ltd, Mujibnagar Br, Meherpur ', '', 1, 0, 'Active', 16, '2023-10-07 05:04:12', NULL, '2023-10-07 05:04:12'),
(978, 4, 1, 4, 49, 'মমতা', '10', '01537283104', '', 'জেলা:চট্টগ্রাম, থানা:বাকলিয়া,ঠিকানা:ক্ষেতচর,বাকলিয়া,নতুনব্রিজ,কৃষ্ণমন্দিরগলি', '', 1, 0, 'Active', 16, '2023-10-07 05:21:57', NULL, '2023-10-07 05:21:57'),
(979, 4, 1, 4, 49, 'Md Limon mia', '10', '01710707070', '', 'Fulchhari gaibandha', '', 1, 0, 'Active', 16, '2023-10-07 05:27:19', NULL, '2023-10-07 05:27:19'),
(980, 4, 1, 4, 49, 'Afsana hafsa', '10', '01932041237', '', 'Duptra .araihajar. narayangong.', '', 1, 0, 'Active', 16, '2023-10-07 05:31:56', NULL, '2023-10-07 05:31:56'),
(981, 1, 1, 4, 43, 'শহিদুল ইসলাম', '10', '01740-640743', '', 'উপজেলাঃ কালাই, জেলাঃজয়পুরহাট ', 'শাইলগুন সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-07 05:43:43', NULL, '2023-10-07 05:43:43'),
(982, 4, 1, 4, 49, 'Md. Maidul Islam,', '10', '01711112799', '', 'Senior Officer,  Pubali Bank Ltd, Regional Office, Borogola, Bogura.', '', 1, 0, 'Active', 16, '2023-10-07 05:49:37', NULL, '2023-10-07 05:49:37'),
(983, 1, 1, 4, 72, 'আইন প্রকাশনী নীলক্ষেত -ঢাকা।', '1', '', '', 'ঢাকা', NULL, 2, 383569, 'Active', 1, '2023-10-07 05:52:09', 1, '2023-10-07 05:53:51'),
(984, 1, 1, 4, 72, 'খান ষ্টোর, - পলওয়েল মাকের্ট', '2', '', '', 'পলওয়েল মাকের্ট', NULL, 2, 723985, 'Active', 1, '2023-10-07 05:57:00', NULL, '2023-10-07 05:57:00'),
(985, 1, 1, 4, 72, 'ল পয়েন্ট - নীলক্ষেত ঢাকা', '3', '', '', 'নীলক্ষেত ঢাকা', NULL, 2, 12088, 'Active', 1, '2023-10-07 05:58:10', NULL, '2023-10-07 05:58:10'),
(986, 1, 1, 4, 72, 'রেমিসি ল বুক - নীলক্ষেত ঢাকা', '4', '', '', 'নীলক্ষেত ঢাকা।', NULL, 2, 545759, 'Active', 1, '2023-10-07 05:59:17', NULL, '2023-10-07 05:59:17'),
(987, 1, 1, 4, 72, 'সুমন ল বুক - নীলক্ষেত ঢাকা', '5', '', '', 'নীলক্ষেত ঢাকা।', NULL, 2, 452492, 'Active', 1, '2023-10-07 06:00:48', NULL, '2023-10-07 06:00:48'),
(988, 1, 1, 4, 72, 'বাংলাদেশ ল বুক কোম্পানী , বাংলাবাজার ঢাকা', '6', '', '', 'বাংলাবাজার ঢাকা', NULL, 2, 47408, 'Active', 1, '2023-10-07 06:02:05', NULL, '2023-10-07 06:02:05'),
(989, 4, 1, 4, 49, 'ওমর ফারুক', '10', ' 01834112247', '', ' হেমায়েতপুর, সাভার, ঢাকা।', '', 1, 0, 'Active', 16, '2023-10-07 06:02:45', NULL, '2023-10-07 06:02:45'),
(990, 1, 1, 4, 72, 'ইউনিক ল বুক কোম্পানী, নীলক্ষেত ঢাকা', '7', '', '', 'নীলক্ষেত ঢাকা', NULL, 1, 67912, 'Active', 1, '2023-10-07 06:04:02', NULL, '2023-10-07 06:04:02'),
(991, 1, 1, 4, 72, 'এমভি এন্টারপ্রইজ - পলওয়ে মার্কেট ঢাকা।', '8', '', '', 'পলওয়ে মার্কেট ঢাকা।', NULL, 2, 84600, 'Active', 1, '2023-10-07 06:05:19', NULL, '2023-10-07 06:05:19'),
(992, 4, 1, 4, 49, 'ওয়ালিদ বিন ওয়াদুদ', '10', '01711459513', '', 'গ্রাম + পোস্ট : বামরাইল  উপজেলা : উজিরপুর।  জেলা : বরিশাল। ', '', 1, 0, 'Active', 16, '2023-10-07 06:11:03', NULL, '2023-10-07 06:11:03'),
(993, 1, 1, 4, 44, 'Kamal Pasa', '10', '01817757004', '', 'Post Office- Vujpur, Code-4350,  Upajela-Fotikchori, District- Chitagong', 'School : Fokirchan  government primary school', 1, 0, 'Active', 44, '2023-10-07 06:18:17', NULL, '2023-10-07 06:18:17'),
(994, 1, 2, 6, 9, 'Promise Process (প্রমিস প্রসেস)', '10', '', '', '', NULL, 2, 58360, 'Active', 1, '2023-10-07 06:40:17', NULL, '2023-10-07 06:40:17'),
(995, 4, 1, 4, 49, 'NKA PALASH', '10', '01715267602', '', 'HOUSE NO 82, SHOSHTHI TALA PARA JESSORE [ DISTRICT TOWN ] 7400Jessore', '', 1, 0, 'Active', 16, '2023-10-07 06:40:43', NULL, '2023-10-07 06:40:43'),
(996, 1, 1, 4, 46, 'তাহমিনা পারভীন ', '10', '01719285757', '', '১৭৩ং থানা কম্পাউন্ড প্রভাতী সরকারি প্রাথমিক বিদ্যালয় , জেলাঃমাদারিপুর,উপজেলাঃশিবচর ', '১৭৩ং থানা কম্পাউন্ড প্রভাতী সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-07 07:44:14', NULL, '2023-10-07 07:44:14'),
(997, 4, 1, 4, 49, 'Moni Mukto', '10', '01864897386', '', 'Barishal, Gournadi,Mahilara. Nalchira road Hatibari.', '', 1, 0, 'Active', 16, '2023-10-07 08:08:09', NULL, '2023-10-07 08:08:09'),
(998, 1, 1, 4, 43, 'আব্দুল জলীল', '10', '01729-126157', '', 'ডাকঃশ্যামপুর, কোডঃ ৭২৩০, উপঃমহেশপুর,জেলাঃ ঝিনাইদহ', 'নলবিলপাড়া সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-07 08:17:05', NULL, '2023-10-07 08:17:05'),
(999, 4, 1, 4, 49, 'জেসমিন আক্তার ', '10', '01781321599', '', '২৯৩ খালইস্ট, মুন্সিগঞ্জ সদর,মুন্সিগঞ্জ।', '', 1, 0, 'Active', 16, '2023-10-07 08:38:15', NULL, '2023-10-07 08:38:15'),
(1000, 4, 1, 4, 49, 'লিপি', '10', '01922431229', '', 'বাড়ী:১২,রোড:০২,ওয়ার্ড:৪০ বারোবিঘার মোড়, ছোলমাইদ হাই স্কুলের পিছনে নতুনবাজার,ভাটারা,ঢাকা-১২১২', '', 1, 0, 'Active', 16, '2023-10-07 08:39:17', NULL, '2023-10-07 08:39:17'),
(1001, 1, 1, 4, 40, 'অলোক কুমার হালদার', '10', '01714632241', '', 'স্কুলঃশ্রীঘাট সদুল্যাপুর সপ্রাবি।পোস্টঃবাগেরহাট-৯৩০০,উপঃ বাগেরহাট,জেলাঃবাগেরহাট সদর।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-07 08:45:46', NULL, '2023-10-07 08:45:46'),
(1002, 1, 1, 4, 40, 'তাজমিন নাহার', '10', '01725233829', '', 'নীলফামারী,সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-07 08:51:28', NULL, '2023-10-07 08:51:28'),
(1003, 4, 1, 4, 49, ' সজল ', '10', '01938620906', '', 'জেলা: যশোর, থানা: মনিরামপুর, তাহেরপুর', '', 1, 0, 'Active', 16, '2023-10-07 09:02:09', NULL, '2023-10-07 09:02:09'),
(1004, 1, 1, 4, 48, 'Habibur Rahman', '10', '01716503060', '', 'Karimganj.govt.primary.school. Post office: Shagordeghee, Post Code: 1984, Upozila: Ghatail, Distric', 'School', 1, 0, 'Active', 47, '2023-10-07 09:17:00', NULL, '2023-10-07 09:17:00'),
(1005, 4, 1, 4, 49, 'Rehana Akhter', '10', '01952939343', '', 'Mirpur 1 Mazar road, jobbar housing', '', 1, 0, 'Active', 16, '2023-10-07 09:29:33', NULL, '2023-10-07 09:29:33'),
(1006, 4, 1, 4, 49, 'এ্যাড: আবু সাঈদ লিংকন', '10', '01714963341', '', 'জজ কোর্ট, লালমনিরহাট ', '', 1, 0, 'Active', 16, '2023-10-07 09:31:18', NULL, '2023-10-07 09:31:18'),
(1007, 4, 1, 4, 49, 'এ্যাড: আবু সাঈদ লিংকন', '10', '01714963341', '', 'জজ কোর্ট, লালমনিরহাট  সদর', '', 1, 0, 'Active', 16, '2023-10-07 09:32:22', NULL, '2023-10-07 09:32:22'),
(1008, 1, 1, 4, 48, 'Faruk Hossain Siddiki', '10', '01724752983', '', 'Vabandatta Govt.Primary.School, Post Office: Vabandatta, Post Code: 1970,  Upozila: Ghatail, Distric', 'School', 1, 0, 'Active', 47, '2023-10-07 09:33:07', NULL, '2023-10-07 09:33:07'),
(1009, 4, 1, 4, 49, 'Adiba Hasan', '10', '01790763037', '', 'Bashundhara R/A Block C Road 2b house 45 Flat B3 ', '', 1, 0, 'Active', 16, '2023-10-07 09:40:20', NULL, '2023-10-07 09:40:20'),
(1010, 1, 1, 4, 41, 'মুজাম্মেল হক ', '10', '01718411338', '', 'মেহেন্দিগন্জ , বরিশাল ।', '৪৬ নং উঃ বাজিৎখান সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-07 10:10:04', NULL, '2023-10-07 10:10:04'),
(1011, 4, 1, 4, 49, 'Alamgir Hossain', '10', '01936987090', '', 'মাতুয়াইল মেডিকেল কলেজ গেট ডেমরা, ঢাকা', 'মা র্ফামেসী', 1, 0, 'Active', 16, '2023-10-07 10:29:58', NULL, '2023-10-07 10:29:58'),
(1013, 4, 1, 4, 49, ' Ariful', '10', '01628656083', '', 'Coast guard station saint martin, teknaf, chattogram', '', 1, 0, 'Active', 16, '2023-10-07 11:28:46', NULL, '2023-10-07 11:28:46'),
(1014, 1, 1, 4, 44, 'Abdullah Al Munchur', '10', '01918308487', '', 'Upajela-Sarishabari, District- Jamalpur', 'School : North Bolardiar  government primary school', 1, 0, 'Active', 44, '2023-10-07 11:32:27', NULL, '2023-10-07 11:32:27'),
(1015, 4, 1, 4, 49, 'Khaled Md Syfullah', '10', '01911598555', '', 'Building-12/E(Rupsha-2), Flat-203  Rajuk Uttara Apartment Project, Sector-18, Uttara, Dhaka-1230', '', 1, 0, 'Active', 16, '2023-10-07 11:53:28', NULL, '2023-10-07 11:53:28'),
(1016, 4, 1, 4, 49, ' উত্তম সরকার', '10', '01302258249', '', 'হোতাপাড়া ভবানিপুর গাজীপুর সদর', '', 1, 0, 'Active', 16, '2023-10-08 03:36:37', NULL, '2023-10-08 03:36:37'),
(1017, 4, 1, 4, 49, 'আলী জাফর ', '10', '01745003338', '', 'হালুয়াঘাট থানা, ময়মনসিংহ। ', '', 1, 0, 'Active', 16, '2023-10-08 03:41:14', NULL, '2023-10-08 03:41:14'),
(1018, 4, 1, 4, 49, 'রুহুল আমীন নগরী ', '10', '01716468800', '', 'পরিচালক, নগর মাদানিয়া বালিকা মাদরাসা উপজেলাঃ মোহনগঞ্জ, নেত্রকোনা সদর। ', '', 1, 0, 'Active', 16, '2023-10-08 03:48:32', NULL, '2023-10-08 03:48:32'),
(1019, 4, 1, 4, 49, 'Emon Ahmed', '10', '01725056384', '', 'Mirpur 01, Majer Road, Walton Head office', '', 1, 0, 'Active', 16, '2023-10-08 04:09:10', NULL, '2023-10-08 04:09:10'),
(1020, 4, 1, 4, 49, 'Sheikh Nasir Hossain', '10', '01874011011', '', 'Ramerkanda, Keranigonj, Dhaka', '', 1, 0, 'Active', 16, '2023-10-08 04:19:17', NULL, '2023-10-08 04:19:17'),
(1021, 4, 1, 4, 49, 'Md.golam Rabban', '10', '01751326701', '', '.tengonmari,   jaldhaka nilphamari', '', 1, 0, 'Active', 16, '2023-10-08 04:22:59', NULL, '2023-10-08 04:22:59');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1022, 1, 1, 4, 45, 'Samsun Nahar', '10', '01619555221', '', 'Post Office- Homna, Code-3546, Upajela-Homna, District- Comilla', 'School- East Shrimaddi  government primary school', 1, 0, 'Active', 45, '2023-10-08 04:30:19', NULL, '2023-10-08 04:30:19'),
(1023, 4, 1, 4, 49, 'M.A Salam', '10', '01817750740', '', 'bibirhat, Navy Road, Khadempara, Bhatiary, Sitakunda, Chattogram', '', 1, 0, 'Active', 16, '2023-10-08 04:36:30', NULL, '2023-10-08 04:36:30'),
(1024, 1, 1, 4, 46, 'সঞ্চিতা রানি নাহা  ', '10', '+880 1724-06234', '', 'বিদ্যালয় :কালীপুর সরকারি প্রাথমিক বিদ্যালয়, ঠিকানা : ভৈরব পৌরসভা, উপজেলা :ভৈরব, জেলা : কিশোরগঞ্জ।', 'বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-08 05:23:58', NULL, '2023-10-08 05:23:58'),
(1025, 1, 1, 4, 41, 'মাহিনুর খানম  ', '10', '01761515174', '', 'বানারীপাড়া , বরিশাল ।', '৭৭ নং  বাইশারী ইউপি সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-08 05:29:07', NULL, '2023-10-08 05:29:07'),
(1026, 1, 1, 4, 43, 'শাহনাজ বেগম', '10', '01728-536122', '', 'ডাকঘরঃসুজানগর পৌরসভা, পোস্টকোডঃ ৬৬০০   উপজেলাঃ সুজানগর জেলাঃ পাবনা', ' ৪০ নং ভবানীপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-08 05:36:15', NULL, '2023-10-08 05:36:15'),
(1027, 4, 1, 4, 49, 'শাকিল', '10', '01872091510', '', 'ডাক্তার পাড়া,ফেনী সদর,ফেনী', '', 1, 0, 'Active', 16, '2023-10-08 05:45:05', NULL, '2023-10-08 05:45:05'),
(1028, 1, 1, 4, 41, 'হীরন কুমার রায় ', '10', '01734581205', '', 'মঠবাড়িয়া , পিরোজপুর ।', '৪৫ নং হারজী নলবুনিয়া সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-08 05:47:36', NULL, '2023-10-08 05:47:36'),
(1029, 1, 1, 4, 41, 'সমর কান্তি সাধক ', '10', '01726164801', '', 'ঝালকাঠি সদর, ঝালকাঠি', '৭৩ নং চারুখান সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-08 06:21:55', NULL, '2023-10-08 06:21:55'),
(1030, 1, 1, 4, 41, 'সমর কান্তি সাধক ', '10', '01726164801', '', 'ঝালকাঠি সদর, ঝালকাঠি', '৭৩ নং চারুখান সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-08 06:21:55', NULL, '2023-10-08 06:21:55'),
(1031, 4, 1, 4, 49, 'হাফেজ মোহাঃআব্দুল্লাহ ', '10', ' 01312-381944', '', 'কাশিপুর মাদ্রাসা, গিলাতলা, রামপাল, বাগেরহাট।', '', 1, 0, 'Active', 16, '2023-10-08 06:44:04', NULL, '2023-10-08 06:44:04'),
(1032, 1, 1, 4, 43, 'সেলিনা আক্তার', '10', ' 01717-566166', '', 'ডাকঘরঃচিনাখড়া post code: ৬৬০০    উপজেলাঃসুজানগর, জেলাঃ পাবনা', '৫ নং বামনদী সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-08 06:55:27', NULL, '2023-10-08 06:55:27'),
(1033, 1, 1, 4, 45, 'Nurjahan Roshid', '10', '01711158699', '', 'Post office- Elahipur, Code-3503, Upajela- Comilla Sodor South, District- Comilla', 'School : Beltoli  government primary school', 1, 0, 'Active', 45, '2023-10-08 07:24:16', NULL, '2023-10-08 07:24:16'),
(1034, 4, 1, 4, 49, 'রবেন্দ্র বর্ধন', '10', '01711911626', '', 'রাজনগর উপজেলা।  মৌলভীবাজার।', '', 1, 0, 'Active', 16, '2023-10-08 07:24:59', NULL, '2023-10-08 07:24:59'),
(1035, 1, 1, 4, 44, 'Momena Akhter', '10', '01746296141', '', 'Upajela- Bochagong, District- Dinajpur', 'School : Moheshpur Adibashi  government primary school', 1, 0, 'Active', 44, '2023-10-08 07:34:16', NULL, '2023-10-08 07:34:16'),
(1036, 4, 1, 4, 49, 'বিল্লাল হোসেন', '10', ' 01878286513', '', 'সদর কোর্ট,রাঙ্গামাটি পার্বত্য জেলা', '', 1, 0, 'Active', 16, '2023-10-08 07:40:29', NULL, '2023-10-08 07:40:29'),
(1037, 4, 1, 4, 49, 'মোঃ এনায়েতুল হক', '10', '01819725923', '', 'প্রধান শিক্ষক  আড়ংঘাটা সঃপ্রাঃবিদ্যালয় দৌলতপুর-9202, খুলনা', '', 1, 0, 'Active', 16, '2023-10-08 07:41:20', NULL, '2023-10-08 07:41:20'),
(1038, 1, 1, 4, 40, 'নাহার পেপার', '10', '01726040965', '', 'ব্রাম্মনবাড়িয়া সদর ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-08 07:54:34', NULL, '2023-10-08 07:54:34'),
(1039, 1, 1, 4, 40, 'কিশোর কুন্ড', '10', '01742901080', '', 'স্কুলঃসোনাকান্দর সপ্রাবি,পোস্টঃবাগেরহাট,উপঃবাগেরহাট,জেলাঃবাগেরহাট সদর', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-08 08:08:31', NULL, '2023-10-08 08:08:31'),
(1040, 4, 1, 4, 49, 'মো-ইকরামুল হক ', '10', '01733118356', '', 'গোমস্তাপুর  চাঁপাইনবাবগঞ্জ চৌডালা,চৌডালা সরকারী প্রা.বিদ্যা', '', 1, 0, 'Active', 16, '2023-10-08 08:55:31', NULL, '2023-10-08 08:55:31'),
(1041, 4, 1, 4, 49, 'শিউলী খানম (প্রধান শিক্ষক) ', '10', '01715732248', '', 'নোয়াপাড়া সরকারী প্রাথমিক বিদ্যালয় (নোয়াপাড়া  চৌরাস্তা)  পোস্ট :ভাওয়াল নোয়াপাড়া  কালিগঞ্জ,গাজীপুর।', '', 1, 0, 'Active', 16, '2023-10-08 09:32:55', NULL, '2023-10-08 09:32:55'),
(1042, 1, 1, 4, 48, 'Shushoma Rani Mondol', '10', '01718927799', '', '24 No, Mothobati Govt.primary.school, Post Office: Godaipur, post code: 9281, Up: Paikgacha, Dist: K', 'Mothobati Govt.primary.school', 1, 0, 'Active', 47, '2023-10-08 09:40:02', 1, '2023-10-18 07:27:35'),
(1043, 1, 1, 4, 42, 'abul bashar', '10', '01719531326', '', 'mirpur govt primary school, mirpur,kustia', 'head teacher', 1, 0, 'Active', 42, '2023-10-08 09:55:15', NULL, '2023-10-08 09:55:15'),
(1044, 1, 1, 4, 47, 'পান্না রানী দাস', '10', '01723097305', '', 'বিদ্যালয়ঃশিয়াল কান্দা সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ নাগেশ্বরী জেলাঃকুড়িগ্রাম ,  ইউনিয়ন রামখানা', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-08 10:07:50', NULL, '2023-10-08 10:07:50'),
(1045, 1, 1, 4, 44, 'কাউসার ', '10', '01816061929', '', 'পোস্ট বারৈয়াঢালা-পোস্ট কোড-৪৩১১,সীতাকুণ্ড, চট্টগ্রাম।', 'মহালঙ্গা সরকারি প্রাথমিক বিদ্যালয়। ', 1, 0, 'Active', 44, '2023-10-08 10:17:07', NULL, '2023-10-08 10:17:07'),
(1046, 1, 1, 4, 47, 'আবুল কালাম আজাদ', '10', '01941554916', '', 'বিদ্যালয়ঃনান্নার সরকারি প্রাথমিক বিদ্যালয়    উপজেলাঃ ধামরাই জেলাঃঢাকা', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-08 10:23:40', NULL, '2023-10-08 10:23:40'),
(1047, 1, 1, 4, 47, 'আব্দুল হান্নান', '10', '01715214837', '', 'বিদ্যালয়ঃচুনগর সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ কুলাওরা, জেলাঃমৌলবি বাজার', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-08 10:38:49', NULL, '2023-10-08 10:38:49'),
(1048, 1, 1, 4, 47, 'আব্দুল হান্নান', '10', '01715214837', '', 'বিদ্যালয়ঃচুনগর সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ কুলাওরা, জেলাঃমৌলবি বাজার', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-08 10:38:56', NULL, '2023-10-08 10:38:56'),
(1049, 4, 1, 4, 49, 'মোঃ রাকিবুল হাসান', '10', '01743393766', '', ' বাসা ৯, ৫ তলা লিপ্টের ৪ রোড ১৭/বি, সেক্টর ১২(খালপাড়), উত্তরা, ঢাকা', '', 1, 0, 'Active', 16, '2023-10-08 11:44:36', NULL, '2023-10-08 11:44:36'),
(1050, 1, 1, 4, 41, 'আলাউদ্দিন আহমেদ ', '10', '01755833791', '', 'হরিরামপুর ,  মানিকগন্জ ।', 'কাঞ্চানপুর সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-09 04:43:43', NULL, '2023-10-09 04:43:43'),
(1051, 4, 1, 4, 49, 'পপি মজুমদার ', '10', '01793657371', '', 'সোনাইমুড়ী, নোয়াখালী', '', 1, 0, 'Active', 16, '2023-10-09 05:02:39', NULL, '2023-10-09 05:02:39'),
(1052, 4, 1, 4, 49, 'Megha', '10', '01735815297', '', 'Rangpur,kamarpra,kalambazar', '', 1, 0, 'Active', 16, '2023-10-09 06:07:55', NULL, '2023-10-09 06:07:55'),
(1053, 1, 1, 4, 46, 'নিতাই চন্দ্র সাহা', '10', '', '', 'বিদ্যালয়ঃ গ্ঙ্গানন্দপুর সরকারি প্রাথমিক বিদ্যালয়', 'গ্ঙ্গানন্দপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-09 06:18:47', NULL, '2023-10-09 06:18:47'),
(1054, 1, 1, 4, 46, 'নিতাই চন্দ্র সাহা', '10', '01727057667', '', 'বিদ্যালয় ঃগ্ঙ্গানন্দপুর সরকারি প্রাথমিক বিদ্যালয়, উপজেলা ঃ কালুখালী , জেলাঃ রাজবাড়ি,পোস্ট অফিস ঃরতনদ', 'গ্ঙ্গানন্দপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-09 06:22:14', NULL, '2023-10-09 06:22:14'),
(1055, 4, 1, 4, 49, 'আব্দুর সালাম', '10', '01818651425', '', 'উপচল, উপশহর, জলশিরি বাস স্টেশন, নারায়ণগঞ্জ, রূপগঞ্জ, আলমপুর সরকারি প্রাথমিক  বিদ্যালয়', '', 1, 0, 'Active', 16, '2023-10-09 06:27:48', NULL, '2023-10-09 06:27:48'),
(1056, 1, 1, 4, 42, 'shamima sultana', '10', '01712912718', '', 'charghat model govt primary school, charghat, rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-10-09 06:40:15', NULL, '2023-10-09 06:40:15'),
(1057, 4, 1, 4, 49, 'রাজীব বর্দ্ধন', '10', ' 01723-141125', '', 'গ্রামঃফান্দাউক, উপজেলাঃ নাসিরনগর, জেলাঃব্রাহ্মণবাড়িয়া।', '', 1, 0, 'Active', 16, '2023-10-09 06:43:04', NULL, '2023-10-09 06:43:04'),
(1058, 4, 1, 4, 49, 'রিয়াজ আহাম্মদ  প্রধান শিক্ষক ', '10', '01811- 999219', '', 'মির্জানগর সপ্রাবি  সুবার বাজার, পরশুরাম, ফেনী', '', 1, 0, 'Active', 16, '2023-10-09 07:05:38', NULL, '2023-10-09 07:05:38'),
(1059, 1, 1, 4, 42, 'hasanujjaman', '10', '01731942691', '', 'vhalukjan govt primary school, fulbaria,mymensing', 'head teacher', 1, 0, 'Active', 42, '2023-10-09 07:22:01', NULL, '2023-10-09 07:22:01'),
(1060, 4, 1, 4, 49, 'রোখসানা আমিন ', '10', '01776284684', '', 'জেলা-গাজীপুর , থানা- কালিগঞ্জ, বকতার পুর , মাজখান সা:প্রা: বিদ্যা। ', '', 1, 0, 'Active', 16, '2023-10-09 07:44:53', NULL, '2023-10-09 07:44:53'),
(1061, 4, 1, 4, 49, 'সুরেশ্বর মল্লিক', '10', '01538-155760/01', '', 'বকচরা মোড়,সাতক্ষীরা সদর। (পুলিশ লাইনের পাশে) ', '', 1, 0, 'Active', 16, '2023-10-09 07:56:33', NULL, '2023-10-09 07:56:33'),
(1062, 1, 1, 4, 43, 'হাসান এ বাকী', '10', '01891874416', '', 'ডাকঃ আদর্শ আন্দুলিয়া, কোডঃ৭২১০, উপঃহরিণাকুন্ডু, জেলাঃঝিনাইদহ', 'শড়াতলা সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-09 08:07:58', NULL, '2023-10-09 08:07:58'),
(1063, 1, 1, 4, 40, 'শফিক  আহম্মেদ', '10', '01711365183', '', 'সিলেট সদর।', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-09 08:13:31', NULL, '2023-10-09 08:13:31'),
(1064, 1, 1, 4, 43, 'জেসমিন খাতুন', '10', '01726-761582', '', 'ডাকঃ হাটবাকইল,কোডঃ ৬৩০৩, উপঃনাচোল, জেলাঃচাপাইনবাবগঞ্জ', 'দিয়াড়া ডিপমকইল সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-09 08:13:47', NULL, '2023-10-09 08:13:47'),
(1065, 4, 1, 4, 49, 'আব্দুর রাকিব', '10', '01718608151', '', 'কাজিপুর সরকারি প্রাথমিক বিদ্যালয় গ্রাম+পোস্ট: কাজিপুর,  থানা: গাংনী,  জেলা: মেহেরপুর', '', 1, 0, 'Active', 16, '2023-10-09 08:23:34', NULL, '2023-10-09 08:23:34'),
(1066, 1, 1, 4, 48, 'Suraiya Farzana Sathi', '10', '01718983840', '', 'Gourisshor. govt. primary.school, Post Office: Pachchipri, Post Code: 1960, Upozila: Ghatail, Distri', 'School', 1, 0, 'Active', 47, '2023-10-09 08:28:52', NULL, '2023-10-09 08:28:52'),
(1067, 1, 1, 4, 40, 'হেলাল ক্যালেন্ডার', '10', '01778587236', '', 'রংপুর সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-09 08:37:40', NULL, '2023-10-09 08:37:40'),
(1068, 4, 1, 4, 49, 'রনি দাশ', '10', '01767831465', '', 'নবীগন্জ, হবিগন্জ', '', 1, 0, 'Active', 16, '2023-10-09 08:39:20', NULL, '2023-10-09 08:39:20'),
(1069, 1, 1, 4, 47, 'বিশ্বনাথ সরকার', '10', '01718909924', '', 'বিদ্যালয়ঃগুবধনকুটি সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ নাগেশ্বরী জেলাঃকুড়িগ্রাম ,  ইউনিয়ন নেওয়াশি', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-09 08:43:09', NULL, '2023-10-09 08:43:09'),
(1070, 1, 1, 4, 47, 'খাদিজা সুলতানা', '10', '01713793004', '', 'বিদ্যালয়ঃমনিয়ারহাট সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ নাগেশ্বরী জেলাঃকুড়িগ্রাম ,  ইউনিয়ন ,হাসনাবাদ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-09 08:52:17', NULL, '2023-10-09 08:52:17'),
(1071, 1, 1, 4, 47, 'পারভিন সুলতানা', '10', '01708693438', '', 'বিদ্যালয়ঃমাইজদী সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ সদর ,জেলা ঃনোয়াখালি  ইউনিয়ন ,মাইজদি', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-09 09:09:20', NULL, '2023-10-09 09:09:20'),
(1072, 4, 1, 4, 49, 'Md Safikul Islam', '10', '01737793407', '', 'আটোযারী বাজার পঞ্চগড়', '', 1, 0, 'Active', 16, '2023-10-09 09:12:45', NULL, '2023-10-09 09:12:45'),
(1073, 4, 1, 4, 49, 'Amina Akter', '10', '01923998405', '', '৩১ নং নয়ামাটি বালক সরকারি প্রাথমিক বিদ্যা, নারায়ণগঞ্জ সদর  নারায়ণগঞ্জ ২নং নয়ামাটি,২নং রেলগেইট( বি ', '', 1, 0, 'Active', 16, '2023-10-09 09:14:59', 1, '2023-10-09 10:47:29'),
(1074, 4, 1, 4, 49, 'সরদার রফিকুল ইসলাম', '10', '01740571836', '', 'উপপ্রকল্প পরিচালক, বিআরডিবি কুষ্টিয়া সদর, কুষ্টিয়া জেলা, (রাইফেলস ক্লাবের বিপরীতে)', '', 1, 0, 'Active', 16, '2023-10-09 09:34:53', NULL, '2023-10-09 09:34:53'),
(1075, 4, 1, 4, 49, 'Sadia Hossain ', '10', '01749446987', '', 'Snehanir 2, 152/3; flat no. A2. Betiapara, opposite of Kamaruzzaman park gate, Rajshahi.', '', 1, 0, 'Active', 16, '2023-10-09 09:40:47', NULL, '2023-10-09 09:40:47'),
(1076, 1, 1, 4, 47, 'ফয়াওনপু চাকমা', '10', '01552711287', '', 'বিদ্যালয়ঃনাক্রাই সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ গইমারা,জেলা খাগরাছরি  ইউনিয়ন ,২ ন; হাফছরি, পোস্ট ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-09 09:46:41', 1, '2023-10-09 09:55:04'),
(1077, 1, 1, 4, 45, 'Bodrul Islam', '10', '01783594981', '', 'Post Office- Hamid Nogor, Code-3211, Upajela- Srimangal, District- Moulvibazar', 'School : Mirnogor  government primary school', 1, 0, 'Active', 45, '2023-10-09 09:54:50', NULL, '2023-10-09 09:54:50'),
(1078, 4, 1, 4, 49, 'Noor Mohammad', '10', '01915749544', '', 'মাছিমপুর সরকারি প্রাথমিক বিদ্যালয় উপজেলা: তিতাস, জেলা: কুমিল্লা', '', 1, 0, 'Active', 16, '2023-10-09 10:05:18', NULL, '2023-10-09 10:05:18'),
(1079, 1, 1, 4, 40, 'মো আবদ্দুল খালেক', '10', '01714870866', '', ' শ্রীমঙ্গল, সিলেট।', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-09 10:07:09', NULL, '2023-10-09 10:07:09'),
(1080, 1, 1, 4, 44, 'Joshna Akter', '10', '01814959338', '', 'Post Office: Sitakunda, Code: 4311, Upazila: Sitakunda, District: Chittagong', 'School : South Bogarchattor government primary school', 1, 0, 'Active', 44, '2023-10-09 10:10:16', NULL, '2023-10-09 10:10:16'),
(1081, 1, 1, 4, 44, 'Ruhul Amin', '10', '071721915664', '', 'Post Office: Sekerkola, Code: 5800,Upazila: Bagura sadar, District: Bagura', 'School : Talihara uttorpara  government primary school', 1, 0, 'Active', 44, '2023-10-09 10:15:37', NULL, '2023-10-09 10:15:37'),
(1082, 1, 1, 4, 47, 'সাইফুল ইসলাম', '10', '01812618638', '', 'বিদ্যালয়ঃহাটগাও সরকারি প্রাথমিক বিদ্যালয়,  উপজেলাঃসনাইমরি  জেলা; নোয়াখালী ;পোঃপাটবারিয়া  কদ;৩৮২৭', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-09 10:16:44', NULL, '2023-10-09 10:16:44'),
(1083, 4, 1, 4, 49, 'Mr. Litu', '10', '01787136687', '', '76, Segunbagicha Navana condominium, flat#1B, infront of segunbagicha kacha bazar ramna, Dhaka-1000 ', '', 1, 0, 'Active', 16, '2023-10-09 10:19:44', NULL, '2023-10-09 10:19:44'),
(1084, 1, 1, 4, 46, 'উম্মে কুলসুম ', '10', '01747070248', '', 'মনসন্তোষ সরকারি প্রাথমিক বিদ্যালয়, উপজেলা- করিমগঞ্জ, জেলা - কিশোরগঞ্জ ', 'মনসন্তোষ সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-09 10:24:11', NULL, '2023-10-09 10:24:11'),
(1085, 1, 1, 4, 45, 'Bina Rani Debi', '10', '01712429055', '', 'Post office- Homna ,Code- 3546,Upajela- Homna, District- Comilla', '', 1, 0, 'Active', 45, '2023-10-09 10:25:59', NULL, '2023-10-09 10:25:59'),
(1086, 4, 1, 4, 49, 'মিজানুর রহমান', '10', '01798229017', '', 'বাস টার্মিনাল,  ঝিনাইদহ সদর। ঝিনাইদহ ', '', 1, 0, 'Active', 16, '2023-10-09 11:10:51', NULL, '2023-10-09 11:10:51'),
(1087, 1, 1, 4, 41, 'শহিদুল ইসলাম ', '10', '01704434474', '', 'মির্জাপুর , পটুয়াখালি', 'কিসমত সালাবুনিয়া কমিউনিটি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-09 11:26:08', NULL, '2023-10-09 11:26:08'),
(1088, 4, 1, 4, 49, ' Mohaiminul Islam Badhon', '10', '01770017481', '', 'House name-- R S Shopno Nir; 2nd floor House no--484/2/3 South Kafrul Dhaka-1206(near to ice cream f', '', 1, 0, 'Active', 16, '2023-10-09 11:34:17', NULL, '2023-10-09 11:34:17'),
(1089, 1, 1, 4, 44, 'Joshna Akter ', '10', '01814959338', '', 'Post Office: Sitakunda, Code: 4311, Upazila: Sitakunda, District: Chittagong', 'School : South bagachattor  government primary school', 1, 0, 'Active', 44, '2023-10-09 11:37:14', NULL, '2023-10-09 11:37:14'),
(1090, 1, 1, 4, 49, 'মো: ফয়জুল ইসলাম আমিন ', '10', '01715671366', '', 'জেলা-খুলনা , থানা-সোনাডাঙ্গা, রোড-৫ নং,বাসা-৫২ ', '', 1, 0, 'Active', 16, '2023-10-09 11:44:59', NULL, '2023-10-09 11:44:59'),
(1091, 4, 1, 4, 49, 'Shohel Rana', '10', '01733332010', '', ' অনির্বাণ ডিজেবল চাইল্ড কেয়ার স্কুল পূর্বাচল, ভিংরাব, রুপগঞ্জ, নারায়ণগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-09 11:51:02', NULL, '2023-10-09 11:51:02'),
(1092, 4, 1, 4, 49, 'মোঃ আক্তার ', '10', '01745396162', '', 'আনজুরহাট শশীভূষন জেলা ভোলা ', '', 1, 0, 'Active', 16, '2023-10-09 12:18:36', NULL, '2023-10-09 12:18:36'),
(1093, 4, 1, 4, 49, 'S.M.Masum Billah', '10', '01717443388', '', 'Hazrat Sayed Nasir Uddin kindergarten, Bhuigor(Dhaka-Narayanganj link road).', '', 1, 0, 'Active', 16, '2023-10-09 12:33:41', NULL, '2023-10-09 12:33:41'),
(1094, 1, 1, 4, 42, 'md. rezaul korim', '10', '01759389296', '', '7 chorvobani pur govt primary school, pabna sadar, pabna', 'head teacher', 1, 0, 'Active', 42, '2023-10-10 03:16:47', NULL, '2023-10-10 03:16:47'),
(1095, 1, 1, 4, 49, 'তাহমিনা তমা', '10', '01878821476', '', 'পাকা পুল, মাসদাইর,নারায়ণগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-10 03:23:21', NULL, '2023-10-10 03:23:21'),
(1096, 1, 1, 4, 49, 'Mohin Faisal', '10', '01604467883', '', 'ফটিকখিরা সরকারি প্রাথমিক বিদ‍্যালয় থানা শাহরাস্তি জেলা চাঁদপুর। সংক্ষিপ্ত নির্দেশক: শাহরাস্তি থানা র', '', 1, 0, 'Active', 16, '2023-10-10 03:33:56', 1, '2023-10-12 07:33:02'),
(1097, 1, 1, 4, 49, 'চৌধারী ফয়সাল আহমেদ', '10', '01712595484', '', 'সার্কুলার রোড়,ভুতের গলি, আল -মুনসর ভবন-৩৫, কলাবাগান ', '', 1, 0, 'Active', 16, '2023-10-10 03:40:45', NULL, '2023-10-10 03:40:45'),
(1098, 1, 1, 4, 49, 'শাহনাজ বেগম, ', '10', '01762600738', '', 'আব্দুস সবুর,বাখড়া,মোলামগাড়িহাট,কালাই, জয়পুরহাট।', '', 1, 0, 'Active', 16, '2023-10-10 04:10:14', NULL, '2023-10-10 04:10:14'),
(1099, 1, 1, 4, 41, 'রেহেনা আক্তার ', '10', '01818251972', '', 'বরিশাল সদর, বরিশাল ।', '১০৫ নং দোহা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-10 04:49:21', NULL, '2023-10-10 04:49:21'),
(1100, 1, 1, 4, 49, 'মোঃ শফিউল্লা', '10', ' 01872073833', '', 'মুরাদপুর জামিয়া আহমাদিয়া চুন্নিয়া মাদরাসা, মুরাদুর, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-10-10 05:04:08', NULL, '2023-10-10 05:04:08'),
(1101, 1, 1, 4, 49, 'Asif Ahmed Anik', '10', '01710343849', '', 'House No: 34, Road No: 07 Shekhertek, Dhaka', '', 1, 0, 'Active', 16, '2023-10-10 05:24:42', NULL, '2023-10-10 05:24:42'),
(1102, 1, 1, 4, 49, 'Amina Akter', '10', '0 1923998405', '', '৩১ নং নয়ামাটি বালক সরকারি প্রাথমিক বিদ্যা, নারায়ণগঞ্জ সদর  নারায়ণগঞ্জ ২নং নয়ামাটি,২নং রেলগেইট( বি ', '', 1, 0, 'Active', 16, '2023-10-10 06:17:42', NULL, '2023-10-10 06:17:42'),
(1103, 1, 1, 4, 49, 'নুরজাহান', '10', '01785249798', '', 'গ্রাম ঝালর চর পূর্ব পাড়া, পোস্ট :জব্বার গনজ বাজার, উপজেলা: বকশিগঞ্জ জেলা জামাল পুর', '', 1, 0, 'Active', 16, '2023-10-10 06:18:20', NULL, '2023-10-10 06:18:20'),
(1104, 1, 1, 4, 41, 'নুরুন নাহার  আক্তার ', '10', '01991444421', '', 'ইন্দুরকানি, পিরোজপুর ।', '৩ নং লাহুরি ঝনঝনিয়া সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-10 06:21:02', NULL, '2023-10-10 06:21:02'),
(1105, 1, 1, 4, 49, 'Sharmin ', '10', '01840155253', '', 'ঘাসিরচর পল্লী মঙ্গল সপ্রাবি,,, উপজেলা মতলব উত্তর,, জেলা চাঁদপুর', '', 1, 0, 'Active', 16, '2023-10-10 06:22:19', NULL, '2023-10-10 06:22:19'),
(1106, 1, 1, 4, 46, 'মাহবুবর আলম ', '10', '01711162686', '', 'বিদ্যালয়- চংজাওয়ার সরকারি প্রাথমিক বিদ্যালয়, উপজেলাঃতাড়াইল , জেলা - কিশোরগঞ্জ , ঠিকানা -খরমপ্ট্রি কি', 'বিদ্যালয়- চংজাওয়ার সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-10 08:04:24', NULL, '2023-10-10 08:04:24'),
(1107, 1, 1, 4, 45, 'Md. Tajul Islam', '10', '01893283182', '', 'Post Office- Thutiyapakur, Code- 5730, Upajela-Polashbari, District- Gaibandha', 'School : Kittar Para  government primary school', 1, 0, 'Active', 45, '2023-10-10 08:22:37', NULL, '2023-10-10 08:22:37'),
(1108, 1, 1, 4, 45, 'Jubayer Josim', '10', '01818899516', '', 'Post Office- Izzat Nogor, Code- 4391, Vill- Palegram, Upajela- Banskhali, District- Chittagong', '', 1, 0, 'Active', 45, '2023-10-10 08:33:48', NULL, '2023-10-10 08:33:48'),
(1109, 1, 1, 4, 45, 'Mosammat Shamsunnahar', '10', '01741436738', '', 'Post Office : Suagonj, Cod : 3504, Upajela- Comilla Sodor South, District- Comilla', '', 1, 0, 'Active', 45, '2023-10-10 08:39:37', 1, '2023-10-10 08:49:29'),
(1110, 1, 1, 4, 49, 'শাহ মশিউর রহমান', '10', '01724876890', '', 'পুরাতন পৌরসভা রোড, হবিগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-10 08:56:46', NULL, '2023-10-10 08:56:46'),
(1111, 1, 1, 4, 44, 'Fahima Akter', '10', '01743574758', '', 'Post Office: Sonatola, Code: 5826,upazila : sonatola, District: Bagura', 'School : kamarpra  government primary school', 1, 0, 'Active', 44, '2023-10-10 09:00:18', NULL, '2023-10-10 09:00:18'),
(1112, 1, 1, 4, 40, 'সাহানুর আলম', '10', '01764011975', '', 'vartualtext, ঢুলিপাড়া,কুমিল্লা,ছানটাউন এর পাশে।', 'vartualtext, ঢুলিপাড়া,কুমিল্লা', 1, 0, 'Active', 38, '2023-10-10 09:03:11', NULL, '2023-10-10 09:03:11'),
(1113, 1, 1, 4, 46, 'মোসারফ হোসেন ', '10', '01728050827', '', 'নুরি আল সরকারি প্রথমিক বিদ্যালয়, উপজেলা ; তানোর , জেলাঃ রাজশাহী ', 'বিদ্যালয়;- নুরি আল সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-10 09:08:03', NULL, '2023-10-10 09:08:03'),
(1114, 1, 1, 4, 44, 'Mahabub Alam', '10', '01401263880', '', '6/4 Sagun bagicha ,Dhaka ( Navana SI.AN.G Service centre)', 'School : willes little Flower school ', 1, 0, 'Active', 44, '2023-10-10 09:17:52', NULL, '2023-10-10 09:17:52'),
(1115, 1, 1, 4, 49, 'Sumaiya Ahmed', '10', ' 01757191002', '', 'সিরাজগঞ্জ সদর', '', 1, 0, 'Active', 16, '2023-10-10 09:30:00', NULL, '2023-10-10 09:30:00'),
(1116, 1, 1, 4, 40, 'মো আজম খান', '10', '01712220906', '', 'নরসিংদি সদর ', '(বাংলাদেশ ট্রেডার্স)', 1, 0, 'Active', 38, '2023-10-10 09:54:09', NULL, '2023-10-10 09:54:09'),
(1117, 1, 1, 4, 47, 'উম্রাচিং চোধুরি', '10', '01840585405', '', 'জেলা ,খাগড়াছড়ি, ইউনিয়ন, রামগর জেলা শিক্ষা অফিস', 'সহকারি জেলা অফিসার রামগর ', 1, 0, 'Active', 48, '2023-10-10 10:13:33', NULL, '2023-10-10 10:13:33'),
(1118, 1, 1, 4, 49, 'নাসরিন আকতার রুমা', '10', '01892602029', '', 'বাসা আসকার দিঘি পশ্চিম পাড়,21নং জামাল খান ওয়াড চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-10-10 10:22:59', NULL, '2023-10-10 10:22:59'),
(1119, 1, 1, 4, 44, 'Rouson Ara ', '10', '01719466273', '', 'Post Office: bagura, Code: 5800, Upajela: Sagura sadar, District: Sadar', 'School : gokul girl\'s  government primary school', 1, 0, 'Active', 44, '2023-10-10 10:24:34', NULL, '2023-10-10 10:24:34'),
(1120, 1, 1, 4, 46, 'যুগোল বোস ', '10', '01748587901', '', 'পুকুরিয়া হিজলবাড়ি সরকারি প্রাথমিক বিদ্যালয়, জেলা -মাদারিপুর, উপজেলা- রাজৈর', 'বিদ্যালয়- পুকুরিয়া হিজলবাড়ি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-10 10:46:01', NULL, '2023-10-10 10:46:01'),
(1121, 1, 1, 4, 49, 'জামাল কম্পিউটার ', '10', '01711237673', '', 'উপজেলা সেন্টার, কানাইঘাট থানা মসজিদ সংলগ্ন উপজেলাঃ কানাইঘাট, জেলাঃ সিলেট', '', 1, 0, 'Active', 16, '2023-10-10 10:51:13', NULL, '2023-10-10 10:51:13'),
(1122, 1, 1, 4, 49, 'বুশরা মনি', '10', '01736373720', '', 'কুষ্টিয়া  শহর  সদর', '', 1, 0, 'Active', 16, '2023-10-11 03:39:15', NULL, '2023-10-11 03:39:15'),
(1123, 1, 1, 4, 49, 'সাদিয়া ', '10', '01612163811', '', 'সফিপুর মরর্ডান হসপিটাল, লিয়াপুর', '', 1, 0, 'Active', 16, '2023-10-11 03:51:02', NULL, '2023-10-11 03:51:02'),
(1124, 1, 1, 4, 49, 'যোহন ত্রিপুরা', '10', '01885072001', '', 'বিভাগ :চট্টগ্রাম  জেলা:রাংগামাটি  উপজেলা :রাজস্থলী ', '', 1, 0, 'Active', 16, '2023-10-11 04:04:50', NULL, '2023-10-11 04:04:50'),
(1125, 1, 1, 4, 49, 'তারেকুল করিম', '10', '01675-429231', '', 'গ্রাম : যমুনা ইন্ডাস্ট্রিয়াল পার্ক,বেজুড়া। থানা: মাধবপুর  জেলা: হবিগঞ্জ বিভাগ: সিলেট ', '', 1, 0, 'Active', 16, '2023-10-11 04:07:51', NULL, '2023-10-11 04:07:51'),
(1126, 1, 1, 4, 49, 'Ieamin Ali', '10', '01715-574803', '', 'জেলা-নাওগা,থানা -মহাদেবপুর , মাতাজিহাট', '', 1, 0, 'Active', 16, '2023-10-11 04:17:49', NULL, '2023-10-11 04:17:49'),
(1127, 1, 1, 4, 49, 'খোকন ত্রিপুরা', '10', '01552745902 ', '', 'জেলা: খাগড়াছড়ি সদর ', '', 1, 0, 'Active', 16, '2023-10-11 04:22:36', NULL, '2023-10-11 04:22:36'),
(1128, 1, 1, 4, 49, 'আইরিন সুলতানা', '10', '01710472305', '', 'উপজেলা : ভূয়াপুর, জেলা : টাংগাইল।পাঠানোর ঠিকানা:পল্লী সন্ঞয় ব্যাংক।ভূয়াপুর উপজেলা', '', 1, 0, 'Active', 16, '2023-10-11 04:25:24', NULL, '2023-10-11 04:25:24'),
(1129, 1, 1, 4, 49, 'মোঃ ইমরান হোসাইন ।', '10', '01715950007', '', ' (চাঁদপুর জেলা ) ফরিদগঞ্জ উপজেলা বাসস্ট্যান্ড এলাকায় বাসা ।', '', 1, 0, 'Active', 16, '2023-10-11 05:09:07', NULL, '2023-10-11 05:09:07'),
(1130, 1, 1, 4, 42, 'rana asif', '10', '01763898999, 01', '', 'manosri govt primary school, mohongonj, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-11 05:51:09', NULL, '2023-10-11 05:51:09'),
(1131, 1, 1, 4, 43, 'আলফাজ উদ্দিন ', '10', '01729-419657', '', 'চরিয়ার বিলবাজার (মাসুদ টেইলার্স)    উপজেলাঃ শৈলকূপা, জেলাঃ ঝিনাইদহ', 'বালাপাড়া সপ্রাবি', 1, 0, 'Active', 41, '2023-10-11 06:10:55', NULL, '2023-10-11 06:10:55'),
(1132, 1, 1, 4, 49, 'Tania', '10', '01707254190', '', 'Pirojpur Mathbaria Mirukhali ', '', 1, 0, 'Active', 16, '2023-10-11 07:01:38', NULL, '2023-10-11 07:01:38'),
(1133, 1, 1, 4, 40, 'মো আবদ্দুল খালেক', '10', '01714870866', '', 'শ্রীমঙ্গল, সিলেট।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-11 07:11:28', NULL, '2023-10-11 07:11:28'),
(1134, 1, 1, 4, 45, 'Putul Rani Saha', '10', '01817019405', '', 'Post Office- Kamala ,Code- 3540, Upajela- Murad Nogor, District- Comilla', 'Kamala Uttor Government Pramary School', 1, 0, 'Active', 45, '2023-10-11 08:41:02', NULL, '2023-10-11 08:41:02'),
(1135, 1, 1, 4, 45, 'Maksuda  Rahman', '10', '01748495579', '', 'School- National Bikal Government Pramary School, Stadium er pase, Love Road, Mirpur, Dhaka', '', 1, 0, 'Active', 45, '2023-10-11 08:59:00', NULL, '2023-10-11 08:59:00'),
(1136, 1, 1, 4, 40, 'জাহিন স্টোশনারি', '10', '01911898484', '', 'পোস্টঃরায়েন্দা-৯৩৩০,উপঃশরনখোলা,জেলাঃবাগেরহাট', 'জাহিন স্টোশনারি', 1, 0, 'Active', 38, '2023-10-11 09:16:52', NULL, '2023-10-11 09:16:52'),
(1137, 1, 1, 4, 40, 'কহিনূর লাইব্রেরী', '10', '01815178071', '', 'ফেনী সদর।', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-11 09:53:18', NULL, '2023-10-11 09:53:18'),
(1138, 1, 1, 4, 44, 'Mahabub Alam', '10', '01401263880', '', 'Hasenur green cottage, 6/8 segun Bagicha ,Dhaka( Navana C.N.G stand er pashe ', 'School: willes Flower School', 1, 0, 'Active', 44, '2023-10-11 10:00:31', NULL, '2023-10-11 10:00:31'),
(1139, 1, 1, 4, 49, 'Md.Mostafijar Rahman ', '10', '01734159997', '', 'jamalpur city ar islampur upozila', '', 1, 0, 'Active', 16, '2023-10-11 10:28:50', NULL, '2023-10-11 10:28:50'),
(1140, 1, 1, 4, 45, 'Mr. Shashank Dev', '10', '01811536895', '', 'Post Office- Rayachta, Code- 4393, Upajela- Banskhali, District- Chittagong', 'West Rayachta Government primary School', 1, 0, 'Active', 45, '2023-10-11 10:32:34', NULL, '2023-10-11 10:32:34'),
(1141, 1, 1, 4, 49, 'কাজী বাদল মিয়া', '10', ' 01976976504', '', 'অগ্রণী ব্যাংকের নিচতলা কেন্দুয়া নেত্রকোনা', '', 1, 0, 'Active', 16, '2023-10-11 11:19:22', NULL, '2023-10-11 11:19:22'),
(1142, 1, 1, 4, 47, 'সেলিনা পারভিন', '10', '01710876491', '', 'রোড ;১৬ বাসা;২৮ ,ব্লক বি বানানি ঢাকা ১২১৩', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-11 11:24:03', NULL, '2023-10-11 11:24:03'),
(1143, 1, 1, 4, 46, 'সুধাসিন্ধু দাস', '10', '০১৭১২৩২৬৪০৭', '', 'পোস্ট অফিস- দিরাই চান্দপুর,  Post code - ৩০৪০, উপজেলা :- দিরাই   জেলা -সুনামগঞ্জ', 'বিদ্যালয়:- চন্ডিপুর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-11 11:26:44', NULL, '2023-10-11 11:26:44'),
(1144, 1, 1, 4, 49, 'Atikur Rahman ', '10', '01767016710', '', 'Chakravorty. Beximco industrial park.  Near at BKSP,Jirani,Savar', '', 1, 0, 'Active', 16, '2023-10-11 11:44:36', NULL, '2023-10-11 11:44:36'),
(1145, 1, 1, 4, 42, 'meherunnesa lina', '10', '01797465449', '', 'borguna sadar, borguna', 'head teacher', 1, 0, 'Active', 42, '2023-10-12 03:38:56', NULL, '2023-10-12 03:38:56'),
(1146, 1, 1, 4, 49, 'নাম-সাম্মী আক্তার ', '10', '01760836503', '', 'লাউপুর সরকারি প্রাথমিক বিদ্যালয় টাংগাইল , মধুপুর  টাংগাইল ,পোস্ট-লাউপুর ', '', 1, 0, 'Active', 16, '2023-10-12 03:40:03', NULL, '2023-10-12 03:40:03'),
(1147, 1, 1, 4, 49, 'মোঃ জাহিদুল ইসলাম', '10', ' 01779133777', '', 'উত্তরা, চন্ডালভোগ, খালপাড়', '', 1, 0, 'Active', 16, '2023-10-12 03:43:06', NULL, '2023-10-12 03:43:06'),
(1148, 1, 1, 4, 43, 'মোঃ মিজানুর রহমান', '10', '0132-3324953', '', ' উপজেলাঃ বেড়া, জেলাঃপাবনা', 'নয়াবাড়ী ইয়াসিনউদ্দিন সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-12 03:45:50', NULL, '2023-10-12 03:45:50'),
(1149, 1, 1, 4, 49, 'মো. রাকিবুল ইসলাম ', '10', '01723923739', '', 'নওগাঁ জেলা..সাপাহার থানা..  আইহাই ইউনিয়ন.... আসরন্দ বাজার ', '', 1, 0, 'Active', 16, '2023-10-12 03:54:54', NULL, '2023-10-12 03:54:54'),
(1150, 1, 1, 4, 49, 'মোহাম্মদ মফিজুল ইসলাম', '10', '01715741324', '', 'স্বর্নশীলা হোটেল এর সামনে, রাজারমাঠ এলাকা, বান্দরবান সদর,  বান্দরবান', '', 1, 0, 'Active', 16, '2023-10-12 04:00:35', NULL, '2023-10-12 04:00:35'),
(1151, 1, 1, 4, 49, 'মো: মিজানুর রহমান ', '10', '01882483997', '', 'মুন্সীগঞ্জ সদর থানা ', '', 1, 0, 'Active', 16, '2023-10-12 04:15:18', NULL, '2023-10-12 04:15:18'),
(1152, 1, 1, 4, 49, 'Razia Sultana', '10', '01823341167', '', 'নীলকণ্ঠ মাস্টার পাড়।  রংপুর সদর', '', 1, 0, 'Active', 16, '2023-10-12 04:18:01', NULL, '2023-10-12 04:18:01'),
(1153, 1, 1, 4, 41, 'শামছুন নাহার ', '10', '01718100449', '', 'কাউখালি, পিরোজপুর ।', '১৯ নং কচুয়াকাঠি সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-12 04:23:19', NULL, '2023-10-12 04:23:19'),
(1154, 1, 1, 4, 49, 'মোঃ সুরুজ জামান', '10', '01304694525', '', 'গ্রাম-পবনডাঙ্গা পোস্ট- মহিষডাঙ্গা উপজেলা- আত্রাই জেলা - নওগাঁ', '', 1, 0, 'Active', 16, '2023-10-12 04:28:51', NULL, '2023-10-12 04:28:51'),
(1155, 1, 1, 4, 49, 'মোহাম্মদ আব্দুল', '10', '01740990884', '', '  পিটিআই টাংগাইল, টাংগাইল সদর', '', 1, 0, 'Active', 16, '2023-10-12 04:35:28', NULL, '2023-10-12 04:35:28'),
(1156, 1, 1, 4, 49, 'জেসন বড়ুয়া ', '10', '01813676307', '', 'প্রনব ইলেকট্রনিক( উপজেলা পেট্রােল পাম্পের পাশে? উপজেলা: রামু, জেলা : কক্সবাজার', '', 1, 0, 'Active', 16, '2023-10-12 04:45:08', NULL, '2023-10-12 04:45:08'),
(1157, 1, 1, 4, 43, 'এনামুল হক', '10', '01739-036713', '', 'উপঃচুয়াডাঙ্গা সদর, জেলাঃ চুয়াডাঙ্গা', '', 1, 0, 'Active', 41, '2023-10-12 04:45:22', NULL, '2023-10-12 04:45:22'),
(1158, 1, 1, 4, 41, 'উমেশ চন্দ্র ঘরামী', '10', '01721535532', '', 'কাউখালি, পিরোজপুর ।', '২৪ নং বাশুরী সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-12 04:54:32', NULL, '2023-10-12 04:54:32'),
(1159, 1, 1, 4, 49, ' Arifa Akter', '10', '01724650681', '', '43 NO JIONPUR PURAN PARA GOVERNMENT PRIMARY SCHOOL, DOULATPUR, MANIKGANJ', '', 1, 0, 'Active', 16, '2023-10-12 05:11:18', NULL, '2023-10-12 05:11:18'),
(1160, 1, 1, 4, 41, 'মোঃ জহিরুল ইসলাম আশ্বেদ', '10', '01715527536', '', 'কলাপাড়া , পটুয়াখালি।', '  ১০ নং মঙ্গলসুখ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-12 05:12:27', NULL, '2023-10-12 05:12:27'),
(1161, 1, 1, 4, 40, 'সঞ্জিব কুমার হালদার', '10', '01714663953', '', 'বাগেরহাট স্টেডিয়াম এর পাশে', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-12 05:24:57', NULL, '2023-10-12 05:24:57'),
(1162, 1, 1, 4, 44, ' Sazedul lslam', '10', '01714603570', '', 'Post Office: Bagha, Code: 6280, Upazila: Bagha, District: Rajshahi', 'School : Belgachi dhaka chondroghati  government primary school', 1, 0, 'Active', 44, '2023-10-12 05:28:25', NULL, '2023-10-12 05:28:25'),
(1163, 1, 1, 4, 49, 'Chaity das', '10', '01824692150', '', 'Maizbaria govt primary school,feni sadar,feni', '', 1, 0, 'Active', 16, '2023-10-12 05:54:59', NULL, '2023-10-12 05:54:59'),
(1164, 1, 1, 4, 41, 'নাসিমা আক্তার ', '10', '01732797636', '', 'রাজাপুর , ঝালকাঠি ।', '১১২ নং চড়পালট সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-12 06:03:36', NULL, '2023-10-12 06:03:36'),
(1165, 1, 1, 4, 41, 'নাসরিন আক্তার ', '10', '01647271873', '', 'ঝালকাঠি সদর, ঝালকাঠি', '১৫৪ নং পূর্ব বালিঘোনা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-12 06:12:11', NULL, '2023-10-12 06:12:11'),
(1166, 1, 1, 4, 49, 'Sadia sharmin ', '10', '01771959533', '', 'Sec-5 road-6/a house-42 uttara Dhaka ', '', 1, 0, 'Active', 16, '2023-10-12 06:24:44', NULL, '2023-10-12 06:24:44'),
(1167, 1, 1, 4, 40, 'শান্তি কুমার সরদার', '10', '01967585315', '', 'স্কুলঃগনেশপুর সঃপ্রাঃবিঃ,পোস্টঃরতনপুর-৯৪৪২,উপঃকালিগঞ্জ,জেলাঃসাতক্ষীরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-12 06:37:29', NULL, '2023-10-12 06:37:29'),
(1168, 1, 1, 4, 46, 'সুচিস্মিতা দাস', '10', '01722280758', '', 'গ্রামঃদুর্গাবাদী, ইউনিয়নঃ্বদরপাশা , উপজেলাঃরাজৈর জেলাঃমাদারিপুর', 'দুর্গাবাদী সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-12 06:43:33', NULL, '2023-10-12 06:43:33'),
(1169, 1, 1, 4, 49, 'তাহমিনা মাহমুদ', '10', '01718092384', '', 'সেনবাগ রাস্তারমাথা, সেনবাগ,নোয়াখালী।', '', 1, 0, 'Active', 16, '2023-10-12 07:21:37', NULL, '2023-10-12 07:21:37'),
(1170, 1, 1, 4, 45, 'Jesmin Sultana', '10', '01716898088', '', 'Chapapur  , Bakhrabad, Adorsho Sodor Comilla', '', 1, 0, 'Active', 45, '2023-10-12 08:33:42', NULL, '2023-10-12 08:33:42'),
(1171, 1, 1, 4, 45, 'Mukul Kumar Sikdar', '10', '01914967243', '', 'Vill:borokula, Post Office- Singasholpur, Code-7500, Upajela- Norail Sodor, District- Norail', '58 no Boro Kula Government Primary School', 1, 0, 'Active', 45, '2023-10-12 08:58:29', NULL, '2023-10-12 08:58:29'),
(1172, 1, 1, 4, 47, 'মোহাম্মাদ সাহেদুল ইসলাম', '10', '01794857066', '', 'জেলা ;কুড়িগ্রাম ,উপজেলা ,রুমারি', 'ATO ', 1, 0, 'Active', 48, '2023-10-12 09:12:54', NULL, '2023-10-12 09:12:54'),
(1173, 1, 1, 4, 46, 'মো মুজাহিদুর রহমান আমির ', '10', '০১৭১৮৭৭০৬৮২', '', ' উপজেলাঃ তড়াইল , জেলাঃ কিশোরগঞ্জ পোস্ট অফিস ঃ-  তড়াইল পোস্টকোড- ২৩১৬', 'বিদ্যালয়- আনোয়ার পুর সরকারি প্রাথমিক বিদালয় ', 1, 0, 'Active', 46, '2023-10-12 09:13:25', NULL, '2023-10-12 09:13:25'),
(1174, 1, 1, 4, 49, 'এস, এম, রাসেল হোসাইন', '10', '01701970692', '', 'নিশ্চিন্তপুর বাসস্ট্যান্ড,জিরাবো,আশুলিয়া, ঢাকা।', '', 1, 0, 'Active', 16, '2023-10-12 09:53:34', NULL, '2023-10-12 09:53:34'),
(1175, 1, 1, 4, 41, 'মোঃ ছরোয়ার হোসেন ', '10', '01712430021', '', 'কাউখালি, পিরোজপুর ।', '৪৬ নং দঃ শিয়ালকাঠী সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-12 10:02:47', NULL, '2023-10-12 10:02:47'),
(1176, 1, 1, 4, 43, 'মোস্তাক আহমেদ', '10', '017191-34573', '', 'উপঃ পাচবিবি, জেলাঃ জয়পুরহাট', 'রসুলপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-12 10:03:59', NULL, '2023-10-12 10:03:59'),
(1177, 1, 1, 4, 49, 'আরমান আহম্মেদ', '10', '01761902006', '', 'গ্রাম+পোষ্ট: কাজিপাড়া, উপজেলা: বিরল, জেলা: দিনাজপুর।', '', 1, 0, 'Active', 16, '2023-10-12 10:28:15', NULL, '2023-10-12 10:28:15'),
(1178, 1, 1, 4, 49, 'রিয়াজ আহাম্মদ ', '10', '01515249625', '', 'কেওয়াটখালি, হাক্কানির মোড়,ময়মনসিংহ সদর', '', 1, 0, 'Active', 16, '2023-10-12 11:24:32', NULL, '2023-10-12 11:24:32'),
(1179, 1, 1, 4, 49, 'Khan Muhammad Ali', '10', '01678177382', '', 'Sales and Distribution Division, PDB, Bajitpur, Kishoreganj.', '', 1, 0, 'Active', 16, '2023-10-14 03:42:56', NULL, '2023-10-14 03:42:56'),
(1180, 1, 1, 4, 49, 'মোঃ হাসান', '10', ' 01728466194', '', 'জেলা ঃ মাদারীপুর  থানাঃ কালকিনি গ্রাম : রামারপোল মোল্লারহাট', '', 1, 0, 'Active', 16, '2023-10-14 03:46:00', NULL, '2023-10-14 03:46:00'),
(1181, 1, 1, 4, 49, ' Alimran Limon', '10', '01737363565', '', 'পাওটানা হাট, পীরগাছা, রংপুর', '', 1, 0, 'Active', 16, '2023-10-14 03:53:56', NULL, '2023-10-14 03:53:56'),
(1182, 1, 1, 4, 49, 'MAHFUZAR RAHMAN', '10', '01789576818', '', 'FORAKERHAT RAJARHAT KURIGRAM ', '', 1, 0, 'Active', 16, '2023-10-14 03:59:54', NULL, '2023-10-14 03:59:54'),
(1183, 1, 1, 4, 49, 'nurjamal haque rafi ', '10', '01738709742', '', ' Kurigram  thana nageswari  up. raygonj master more', '', 1, 0, 'Active', 16, '2023-10-14 04:04:52', NULL, '2023-10-14 04:04:52'),
(1184, 1, 1, 4, 49, 'আসাদুজ্জামান মোল্লা', '10', ' 01727135215', '', 'গাজীপুর সদর, গাজীপুর', '', 1, 0, 'Active', 16, '2023-10-14 04:14:15', NULL, '2023-10-14 04:14:15'),
(1185, 1, 1, 4, 46, 'মৃণাল ঘরামী', '10', '01718916707', '', 'ঠিকানাঃ টেকেরহাট , রাজৈর, মাদারিপুর ', 'বিদ্যালয়ঃ৫৯নং আমগ্রাম সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-14 04:14:58', NULL, '2023-10-14 04:14:58'),
(1186, 1, 1, 4, 49, 'Anmika Das', '10', '01708384312', '', 'ব্র্যাক আফিস,খলিলুর রহমানডিগ্রী কলেজ,আমিশাপাডা, সাততলা নিচে, সোনাইমুডী নোয়াখালী', '', 1, 0, 'Active', 16, '2023-10-14 04:39:22', NULL, '2023-10-14 04:39:22'),
(1187, 1, 1, 4, 49, 'রাসেল', '10', ' 01700775470', '', 'ময়মনসিংহ সদর।', '', 1, 0, 'Active', 16, '2023-10-14 04:53:52', NULL, '2023-10-14 04:53:52'),
(1188, 1, 1, 4, 46, 'আসমা আখতার ', '10', '01722789555', '', 'ঠিকানা : শিবচর পৌরসভা  ,  উপজেলাঃ শিবচর ,  জেলাঃ মাদারিপুর  ', 'সরকারের চর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-14 04:55:03', NULL, '2023-10-14 04:55:03'),
(1189, 1, 1, 4, 49, 'জান্নাত আক্তার', '10', ' 01862187229', '', ' মডেল থানা চাঁদপুর', '', 1, 0, 'Active', 16, '2023-10-14 05:27:36', NULL, '2023-10-14 05:27:36'),
(1190, 1, 1, 4, 49, 'Mohammed Saiful Alam Advocate,', '10', '01712227842', '', '263, mukta cottage, Nagra primary school road, netrokona. সদর', '', 1, 0, 'Active', 16, '2023-10-14 06:17:06', NULL, '2023-10-14 06:17:06'),
(1191, 1, 1, 4, 49, 'মোঃ মিজানুর রহমান', '10', ' 01748698786', '', 'ডাকঘর ঃ হাতিবান্ধা  থানাঃ  হাতিবান্ধা  জেলাঃ লালমনির হাট', '', 1, 0, 'Active', 16, '2023-10-14 07:15:49', NULL, '2023-10-14 07:15:49'),
(1192, 1, 1, 4, 49, 'আবুল কাশেম', '10', '01736-992327', '', 'গ্রাম : মালতী নগর, পোস্ট : ধুবিল, থানা:সলংগা, জেলা : সিরাজগঞ্জ।', '', 1, 0, 'Active', 16, '2023-10-14 09:23:57', NULL, '2023-10-14 09:23:57'),
(1193, 1, 1, 4, 48, 'Poresh Kumar Ghosh', '10', '01732210414', '', 'Katipara Govt. Primary School, Post Office: Katipara, Post Code: 9280, Upozila: Paikgacha, Khulna', 'School', 1, 0, 'Active', 47, '2023-10-14 10:01:39', 1, '2023-10-14 10:08:29'),
(1194, 1, 1, 4, 49, 'রিপন', '10', ' 01762792589', '', 'কলেজ মোড়, কুড়িগ্রাম সদর', '', 1, 0, 'Active', 16, '2023-10-14 10:21:34', NULL, '2023-10-14 10:21:34'),
(1195, 1, 1, 4, 45, 'Asim  Kumar De', '10', '01814304210', '', 'Post Office- Jaldi , Code-4390, Upajela-Bashkhali, District-Chittagong', 'School : West Chechuria Gonapara government primary school', 1, 0, 'Active', 45, '2023-10-14 10:29:00', NULL, '2023-10-14 10:29:00'),
(1196, 1, 1, 4, 48, 'D. M. Farid Hossain', '10', '01717052725', '', 'Indarjani Govt.Primary.School. P.O: Indarjani, P.Code: 1983, Upozila: Shakhipur, District: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-14 10:43:59', NULL, '2023-10-14 10:43:59'),
(1197, 1, 1, 4, 49, 'খুরশিদুল ইসলাম ', '10', ' 01714466861', '', 'রংপুর সিটি কর্পোরেশন, জুম্মা পাড়া', '', 1, 0, 'Active', 16, '2023-10-14 10:49:13', NULL, '2023-10-14 10:49:13'),
(1198, 1, 1, 4, 47, 'তপতি রানি ত্রিপরা', '10', '01552557797', '', 'জেলা ,খাগড়াছড়ি,উপজেলা মাটিরাঙ্গা ইউনিয়ন, বাবুপারাই', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-14 10:56:46', NULL, '2023-10-14 10:56:46'),
(1199, 1, 1, 4, 43, 'হামিদা খাতুন', '10', '01719-272165', '', ' চরিয়ার বিলবাজার (মাসুদ টেইলার্স)    উপজেলাঃ শৈলকূপা, জেলাঃ ঝিনাইদহ', 'বড়দাহ সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-14 11:04:22', NULL, '2023-10-14 11:04:22'),
(1200, 1, 1, 4, 47, 'লিটন চন্দ্র দে', '10', '01818574614', '', 'বিদ্যালয়ঃহরিনছড়া প্রাথমিক বিদ্যালয়  জেলা ,রাঙা মাটি্  উপজেলা কাপ্ত্যাই ইউনিয়ন ,ফুলবাগান', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-14 11:14:46', NULL, '2023-10-14 11:14:46'),
(1201, 1, 1, 4, 47, 'কলিন ত্রিপরা', '10', '01818202795', '', 'বিদ্যালয়ঃছাকারাছরি সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ সদর ,জেলা খাগরাছরি  ,পোস্ট সদর ,কোড ৪৪০০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-14 11:21:10', NULL, '2023-10-14 11:21:10'),
(1202, 1, 1, 4, 47, 'মোহাম্মাদ নুরুল ইসলাম', '10', '01814473720', '', 'বিদ্যালয়ঃপূর্ব একলাসপুর সরকারি প্রাথমিক বিদ্যালয় জেলা নোয়াখালী উপজেলা বেগুমগঞ্জ  ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-10-14 11:29:51', NULL, '2023-10-14 11:29:51'),
(1203, 1, 1, 4, 49, 'মো: জসিমুদ্দী ', '10', '01828018878', '', 'চাদঁপুর সদর মডেল থানা ', '', 1, 0, 'Active', 16, '2023-10-14 12:29:06', NULL, '2023-10-14 12:29:06'),
(1204, 1, 1, 4, 49, 'রবিউল ইসলাম ', '10', ' 01773793070', '', 'গ্রামঃ দক্ষিণ পানাপুকুর ( উচ্চা পাড়া) উপজেলাঃ গংগাচড়া, জেলাঃ রংপুর।', '', 1, 0, 'Active', 16, '2023-10-15 03:48:48', NULL, '2023-10-15 03:48:48'),
(1205, 1, 1, 4, 49, 'নূরূস সাফা', '10', ' 01858898644', '', 'গ্রাম: বহরদার বাটা, উপজেলা; চকরিয়া, জেলা: কক্সবাজার', '', 1, 0, 'Active', 16, '2023-10-15 03:56:49', NULL, '2023-10-15 03:56:49'),
(1206, 1, 1, 4, 49, 'Md.Nesar Uddin', '10', '01313082531', '', 'Moulvibazar Sadar, Rajmahal sweet , Moulvibazar', '', 1, 0, 'Active', 16, '2023-10-15 04:03:05', NULL, '2023-10-15 04:03:05'),
(1207, 1, 1, 4, 49, 'Shamim hossain.', '10', '01960468470', '', 'Konabari , gazipur', '', 1, 0, 'Active', 16, '2023-10-15 04:06:03', NULL, '2023-10-15 04:06:03'),
(1208, 1, 1, 4, 49, 'ফরিদুল ইসলাম', '10', ' 01782571964', '', 'নাটোর স্টেশন, সোনালী ব্যাংকের পিছনে।', '', 1, 0, 'Active', 16, '2023-10-15 04:20:12', NULL, '2023-10-15 04:20:12'),
(1209, 1, 1, 4, 43, 'আফরোজা শামীম', '10', '0176-8945155', '', 'ডাকঃ বাঙ্গাবাড়ী,কোডঃ৬৩২০, উপঃ গোমস্তাপুর, জেলাঃ চাপাইনবাবগঞ্জ', 'শিশাটোলা সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-15 05:12:29', NULL, '2023-10-15 05:12:29'),
(1210, 1, 1, 4, 49, 'মহিউদ্দিন মিয়া', '10', '01722976535', '', '১৪ বালুরপাড় সরকারি প্রাথমিক বিদ্যালয় ফুলসুতি, নগরকান্দা , ফরিদপুর।', '', 1, 0, 'Active', 16, '2023-10-15 05:28:30', NULL, '2023-10-15 05:28:30'),
(1211, 1, 1, 4, 43, 'হাফিজুর রহমান', '10', '01701793353', '', 'উপঃজয়পুরহাট সদর, জেলাঃ জয়পুরহাট', 'পশ্চিম সুন্দরপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-15 06:01:05', NULL, '2023-10-15 06:01:05'),
(1212, 1, 1, 4, 45, 'Kanij Fatema', '10', '01716084679', '', 'Shantibag 8 Number road Agrabad Chotopol, Dabolmuring, Chittagong', '', 1, 0, 'Active', 45, '2023-10-15 06:06:17', NULL, '2023-10-15 06:06:17'),
(1213, 1, 1, 4, 45, 'Md. Ayachin', '10', '01814872783', '', 'Post office-Sadhonpur, Code-4393, Upajela-Bashkhali, District- Chittagong', 'School : Coatpara  government primary school', 1, 0, 'Active', 45, '2023-10-15 06:15:13', NULL, '2023-10-15 06:15:13'),
(1214, 1, 1, 4, 45, 'Kamrunnesa Khanom', '10', '01813696058', '', 'Post Office- Gonagari, Code-4392, Vill - Kalipur, Upajela- Bashkhali, District- Chittagong', 'School : Palegram  government primary school', 1, 0, 'Active', 45, '2023-10-15 06:22:57', 1, '2023-10-17 04:19:31'),
(1215, 1, 1, 4, 45, 'Rajarbag Adorsho Government Primary school', '10', '01918922871', '', '', '', 1, 0, 'Active', 45, '2023-10-15 06:27:07', NULL, '2023-10-15 06:27:07'),
(1216, 1, 1, 4, 49, 'এ কে এম সামসুল ইসলাম', '10', '01727078364', '', 'পশ্চিম আঙ্গারপাড়া সরকারি প্রাথমিক বিদ্যালয়, রামগঞ্জ , লক্ষীপুর', '', 1, 0, 'Active', 16, '2023-10-15 07:03:57', NULL, '2023-10-15 07:03:57'),
(1217, 1, 1, 4, 40, 'মধুসূদন মখোপাধ্যায়', '10', ' 01717003677', '', 'চাদখালী  সঃপ্রাঃবিঃ,পোষ্ট ঃচাম্পাফুল -৯৪৬০, উপঃ কালিগঞ্জ জেলাঃ সাতক্ষীরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-15 07:04:15', NULL, '2023-10-15 07:04:15'),
(1218, 1, 1, 4, 44, 'S.M. Shohidul Rahman ', '10', '01728003567', '', 'Post Office: Bolar Hut, Code: 5460,Upajela: mitha Pukur District: Rongpur', 'School : Goyal chowki  government primary school', 1, 0, 'Active', 44, '2023-10-15 07:11:14', NULL, '2023-10-15 07:11:14'),
(1219, 1, 1, 4, 49, 'মো মুর্শিদ বিন শাহিদ ', '10', '01789540730', '', 'কিশোরগঞ্জ  কটিয়াদি  রামদি', '', 1, 0, 'Active', 16, '2023-10-15 07:26:18', NULL, '2023-10-15 07:26:18'),
(1220, 1, 1, 4, 49, 'Rusha Hossain', '10', '01915224034', '', 'D-92 dakkhin Banasree Unity aid hospital er kase', '', 1, 0, 'Active', 16, '2023-10-15 07:32:20', NULL, '2023-10-15 07:32:20'),
(1221, 1, 1, 4, 49, ' Ferdushi Masud', '10', '01753352717', '', 'শেরপুর সদর, শেরপুর', '', 1, 0, 'Active', 16, '2023-10-15 07:52:25', NULL, '2023-10-15 07:52:25'),
(1222, 1, 1, 4, 40, 'মো শফিউল আযম', '10', '01818694028', '', 'স্কুলঃজালাল উদ্দিন স প্রাবি,পোস্টঃদূরং বাজার-৪৭২০,উপঃকুতুবদিয়া,জেলাঃকক্সবাজার', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-15 08:00:02', NULL, '2023-10-15 08:00:02'),
(1223, 1, 1, 4, 49, 'Sadik', '10', '01721096142', '', 'Gazipur. Sreepur. Mawna chowrasta. Mc bazar', '', 1, 0, 'Active', 16, '2023-10-15 08:07:25', NULL, '2023-10-15 08:07:25'),
(1224, 1, 1, 4, 42, 'mahbuba khondokar', '10', '01725682911', '', 'kustia shadar, kustia', 'head teacher', 1, 0, 'Active', 42, '2023-10-15 08:11:18', NULL, '2023-10-15 08:11:18'),
(1225, 1, 1, 4, 43, 'তাসলিমা খাতুন', '10', '01792-700757', '', 'উপঃবড়াইগ্রাম, জেলাঃ নাটোর', 'ভরতপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-15 08:17:38', NULL, '2023-10-15 08:17:38'),
(1226, 1, 1, 4, 44, 'গৌর চন্দ্র দাশ ', '10', '01712352026', '', ' Upajela: Dupchachiya, District: Bogura', 'School :  Shapla government primary school', 1, 0, 'Active', 44, '2023-10-15 08:17:47', NULL, '2023-10-15 08:17:47'),
(1227, 1, 1, 4, 48, 'Sumon Rana', '10', '01712569178', '', '38 no, Chor Islampur Ichamoti Govt.primary.School. Upo: Shirajgonj, Dis: shirajgonj', 'School', 1, 0, 'Active', 47, '2023-10-15 08:50:46', NULL, '2023-10-15 08:50:46'),
(1228, 1, 1, 4, 49, ' Humayun kabir', '10', '01610711434', '', 'Village: Panch goan  Post office : Panch goan Upozila:Rajnagar Dist:Moulvibazar', '', 1, 0, 'Active', 16, '2023-10-15 09:05:54', NULL, '2023-10-15 09:05:54'),
(1229, 1, 1, 4, 43, 'মলয় কুমার দাস', '10', ' 01724-505727', '', ' উপজেলাঃ আক্কেলপুর, জেলাঃজয়পুরহাট ', 'বিহারপুর  সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-15 09:09:29', NULL, '2023-10-15 09:09:29'),
(1230, 1, 1, 4, 45, 'MA Rob Mia', '10', '01716471618', '', 'Upajela - Palashbari, District- Gaibandha', 'Barisal Government Primary School', 1, 0, 'Active', 45, '2023-10-15 09:32:57', NULL, '2023-10-15 09:32:57'),
(1231, 1, 1, 4, 49, 'ফাহিম সরকার', '10', '01623379323', '', 'উপজেলা দাউদকান্দি  জেলা কুমিল্লা  পন্য গ্রহনের জায়গা,: দাউদকান্দি বাজার পার্ক', '', 1, 0, 'Active', 16, '2023-10-15 09:36:25', NULL, '2023-10-15 09:36:25'),
(1232, 1, 1, 4, 48, 'Hasina Akter', '10', '01718686563', '', 'Chunglipara Govt.primary.School, Upo: Kalihati, Dist: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-15 09:43:50', NULL, '2023-10-15 09:43:50'),
(1233, 1, 1, 4, 49, 'শাহীনজামান', '10', '01773391194', '', 'পালবাড়িমোড়, যশোর সদর, যশোর।', '', 1, 0, 'Active', 16, '2023-10-15 09:43:55', NULL, '2023-10-15 09:43:55'),
(1234, 1, 1, 4, 47, 'নিচাংই  ক্র চৌধুরী ', '10', '01556619663', '', 'জেলা - খাগড়াছড়ি , উপজেলা - গুইমারা , পোস্ট কোড- ৪৪৪০', 'দেবলছ ড়িমুখ  ‍সরকারি প্রাথমিক  বিদ্যালয় ', 1, 0, 'Active', 48, '2023-10-15 10:56:42', NULL, '2023-10-15 10:56:42'),
(1235, 1, 1, 4, 47, 'আব্দুল আলিম', '10', '01747974668', '', 'পর্ব আম্বরনাগর সরকারি প্রাথমিক বিদ্্যালয় , জেলা ,নোয়াখালী ,উপজেলা , সনাইমুরি  পোস্ট ;আম্বরনাগর কোড ,', 'পর্ব আম্বরনাগর সরকারি প্রাথমিক বিদ্্যালয়', 1, 0, 'Active', 48, '2023-10-15 11:16:27', NULL, '2023-10-15 11:16:27'),
(1236, 1, 1, 4, 49, 'মোঃ আল-আমিন', '10', ' 01710624796, 0', '', 'গ্রামঃ পশ্চিম বলই বুনিয়া পোষ্ট অফিসঃ পূর্ব বলই বুনিয়া উপজেলাঃ বামনা জেলাঃ বরগুনা', '', 1, 0, 'Active', 16, '2023-10-16 03:40:18', NULL, '2023-10-16 03:40:18'),
(1237, 1, 1, 4, 49, 'Tanjila   ', '10', ' 01997601226 ', '', 'Bo- 43 দক্ষিন বাড্ডা কাঁচা বাজার/ মাছ বাজার । ঢাকা -1212', '', 1, 0, 'Active', 16, '2023-10-16 03:46:05', NULL, '2023-10-16 03:46:05'),
(1238, 1, 1, 4, 49, 'রোজিনা খাতুন রোজি', '10', '01751002541', '', 'রাজেন্দ্রপুর বিমান বাহিনী রোড, আমেরিকা ইন্টারনেশনাল স্কুল, গাজীপুর ', '', 1, 0, 'Active', 16, '2023-10-16 03:52:54', NULL, '2023-10-16 03:52:54'),
(1239, 1, 1, 4, 49, 'শাহিনুর রহমান', '10', '01740-000795', '', 'পাবনা সদর, হাজির হাট', '', 1, 0, 'Active', 16, '2023-10-16 03:56:02', NULL, '2023-10-16 03:56:02'),
(1240, 1, 1, 4, 49, 'নাজমুল হাসান', '10', '01727139438', '', 'জেলাঃবরগুনা উপঃ আমতলী।', '', 1, 0, 'Active', 16, '2023-10-16 04:03:26', NULL, '2023-10-16 04:03:26'),
(1241, 1, 1, 4, 44, 'Delwer Hossain', '10', '01811897901', '', 'Post Office: Shibgonj, Code: 5810, Upajela: Shinjong,District: Bogura', 'School : Dopaya  government primary school', 1, 0, 'Active', 44, '2023-10-16 04:05:15', NULL, '2023-10-16 04:05:15'),
(1242, 1, 1, 4, 49, 'মো: জামাল উদ্দিন ', '10', '01872245873', '', 'রাজস্থলী বাজার মডেল সপ্রাবি  রাজস্থলী উপজেলা,  রাঙ্গামাটি', '', 1, 0, 'Active', 16, '2023-10-16 04:28:47', NULL, '2023-10-16 04:28:47'),
(1243, 1, 1, 4, 49, 'হান্নান অ্যান্ড সন্স', '10', '01862009705', '', 'শিবের হাট বালিকা উচ্চবিদ্যালয়ের উত্তর পাশে।  জেলা চট্টগ্রাম উপজেলা সন্দ্বীপ।', '', 1, 0, 'Active', 16, '2023-10-16 04:31:12', NULL, '2023-10-16 04:31:12'),
(1244, 1, 1, 4, 49, 'মাহাবুবা খানুম', '10', '01305179790', '', 'জেলা-দিনাজপুর,বিরামপুর উপজেলা, শহীদ মিনার পড়া', '', 1, 0, 'Active', 16, '2023-10-16 04:56:24', NULL, '2023-10-16 04:56:24'),
(1245, 1, 1, 4, 49, 'মোঃ হুমাউন ফকির', '10', '01720057179', '', 'হোমনা -২ সরকারি প্রাথমিক বিদ্যালয় হোমনা পৌরসভা, কুমিল্লা', '', 1, 0, 'Active', 16, '2023-10-16 04:57:08', NULL, '2023-10-16 04:57:08'),
(1246, 1, 1, 4, 45, 'Md. Golam kader', '10', '01814873130', '', 'Post office- Chanua, Code- 4390, Upajela- Bashkhali, District- Chittagong', '', 1, 0, 'Active', 45, '2023-10-16 05:01:22', NULL, '2023-10-16 05:01:22'),
(1247, 1, 1, 4, 45, 'Md. Solim Ullah', '10', '01840222762', '', 'Post Office-Napora Bazar, Code- 4390, Vill- Puichori, Upajela- Bashkhali,  District- Chittagong', '', 1, 0, 'Active', 45, '2023-10-16 05:06:56', NULL, '2023-10-16 05:06:56'),
(1248, 1, 1, 4, 45, 'Abdul Halim Shekh', '10', '01759154285', '', 'Post Office- Kaliya, Code-7520, upajela-Kaliya, District- Norail', '', 1, 0, 'Active', 45, '2023-10-16 05:11:34', NULL, '2023-10-16 05:11:34'),
(1249, 1, 1, 4, 46, 'মো জসীম মাদবর ', '10', '01725130377', '', 'বিদ্যালয়-সোনাখার কান্দি সরকারি প্রাথমিক বিদ্যালয়, জেলা -মাদারিপুর ,উপজেলা-শিবচর ', 'বিদ্যালয়-সোনাখার কান্দি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-16 05:34:11', NULL, '2023-10-16 05:34:11'),
(1250, 1, 1, 4, 43, 'তাহেরুল ইসলাম', '10', '01726-434063', '', 'ডাকঘরঃ মাধবপুর, পোস্টকোডঃ ৬৬১০     উপজেলাঃনাচোল, জেলাঃচাপাইনবাবগঞ্জ', 'সোগুনা পাইতালী সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-16 05:37:09', NULL, '2023-10-16 05:37:09'),
(1251, 1, 1, 4, 46, 'এ এন বজলুর রশিদ ', '10', '01724577148', '', 'জেলা - মাদারিপুর, উপজেলা- শিবচর , post office - Barhamganj   post code - 7930', 'বিদ্যালয়- গাজারিয়া আদর্শ ', 1, 0, 'Active', 46, '2023-10-16 05:39:18', NULL, '2023-10-16 05:39:18'),
(1252, 1, 1, 4, 43, 'এ বি এম মাসুদ রানা', '10', '01711188659', '', 'আমিনপুর,ফকিরকান্দি (উপঃবেড়া, জেলাঃপাবনা)', 'মাসুমদিয়া মধ্যপাড়া সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-16 05:49:21', NULL, '2023-10-16 05:49:21'),
(1253, 1, 1, 4, 44, 'Ferdowsi Begum', '10', '01914178574', '', 'Upajela-Srivardi, District- sherpur', 'School : varera dokkhinpara  government primary school', 1, 0, 'Active', 44, '2023-10-16 05:50:36', NULL, '2023-10-16 05:50:36'),
(1254, 1, 1, 4, 44, 'Shima Rani', '10', '01850165507', '', 'Upajela: Shivganj, District: Bogura', 'School : Kherua para  government primary school', 1, 0, 'Active', 44, '2023-10-16 06:04:32', NULL, '2023-10-16 06:04:32'),
(1255, 1, 1, 4, 49, 'লিংকন বনিক', '10', '01999707082', '', 'শিবপুর, চিতলমারী, বাগেরহাট', '', 1, 0, 'Active', 16, '2023-10-16 06:23:44', NULL, '2023-10-16 06:23:44'),
(1256, 1, 1, 4, 49, 'মোঃ মহব্বৎ হোসেন', '10', '01716774985', '', '০১ নং ঘোষপুর সঃ প্রাঃ বিদ্যালয়। বোয়ালমারী, ফরিদপুর', '', 1, 0, 'Active', 16, '2023-10-16 07:03:23', NULL, '2023-10-16 07:03:23');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1257, 1, 1, 4, 45, 'Bipul Kanti Chowdhury', '10', '01716412532', '', 'Post office- Joygram, Code-7514, Upajela- Kaliya, District- Norail', '', 1, 0, 'Active', 45, '2023-10-16 08:12:06', NULL, '2023-10-16 08:12:06'),
(1258, 1, 1, 4, 45, 'Hasina Begum', '10', '01852806029', '', 'Post office- K.B Bazar, Code-4391, Upajela- Bashkhali, District-Chittagong', '', 1, 0, 'Active', 45, '2023-10-16 08:18:38', NULL, '2023-10-16 08:18:38'),
(1259, 1, 1, 4, 47, 'মঞ্জুর এ খুদা আকুল', '10', '01719708626', '', 'উপজেলা : রাজারহাট, জেলা : কুড়িগ্রাম', 'রতিগ্রাম সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-16 08:32:16', NULL, '2023-10-16 08:32:16'),
(1260, 1, 1, 4, 47, 'আক্তারুজ্জামান রুবেল', '10', '01717452519', '', 'শিঙ্গারডাবরীহাট সরকারি প্রাথমিক বিদ্যালয়, উপজেলা: রাজারহাট, জেলা কুড়িগ্রাম', 'শিঙ্গারডাবরীহাট সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-16 09:03:40', NULL, '2023-10-16 09:03:40'),
(1261, 1, 1, 4, 48, 'Khadiza Khatun', '10', '01746692474', '', 'Dhukuria Girls govt. primary. school, Upozila: Belkuchi, District: Shirajgonj', 'School', 1, 0, 'Active', 47, '2023-10-16 09:05:17', NULL, '2023-10-16 09:05:17'),
(1262, 1, 1, 4, 43, 'জেবুন নাহার', '10', '01735677744, 01', '', 'জোয়ারদারপাড়া , পৌরসভার পেছনে(আলিনূর কিন্ডারগার্ডেন স্কুলের সামনে) উপঃচুয়াডাঙ্গা সদর, জেলাঃ চুয়াডাঙ্গ', 'মাখালডাঙ্গা সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-16 09:55:26', 1, '2023-10-16 10:20:23'),
(1263, 1, 1, 4, 44, 'Tanzila Fahmida ', '10', '01739894147', '', 'Upajela-Shibgonj, District- Bogura', 'School : Vashu bihar government primary school', 1, 0, 'Active', 44, '2023-10-16 09:59:46', NULL, '2023-10-16 09:59:46'),
(1264, 1, 1, 4, 49, 'রিমা আক্তার ', '10', '01704718166', '', 'থানা: পাকুন্দিয়া জেলা : কিশোরগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-16 10:41:51', NULL, '2023-10-16 10:41:51'),
(1265, 1, 1, 4, 49, 'মোঃবিপ্লব আহমেদ মিলন', '10', ' 01701066998', '', 'রৌহাদহ, সলংগা,সিরাজগঞ্জ ', '', 1, 0, 'Active', 16, '2023-10-17 03:23:18', NULL, '2023-10-17 03:23:18'),
(1266, 1, 1, 4, 49, 'Farjana', '10', '01707090007', '', 'House-12. Flat-302 Road-35 Gulshan-2', '', 1, 0, 'Active', 16, '2023-10-17 03:32:55', NULL, '2023-10-17 03:32:55'),
(1267, 1, 1, 4, 49, 'Kamrujaman', '10', '01723559070', '', 'জেলা: জামালপুর, উপজেলা: ইসলামপুর, মহিলা কলেজ সংলগ্ন', '', 1, 0, 'Active', 16, '2023-10-17 03:46:37', NULL, '2023-10-17 03:46:37'),
(1268, 1, 1, 4, 42, 'md fojlul hoque', '10', '01718603213', '', 'barhatta, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-17 03:51:42', NULL, '2023-10-17 03:51:42'),
(1269, 1, 1, 4, 42, 'nibedita talukdar', '10', '01721571091', '', 'purbodhola , netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-17 03:57:46', NULL, '2023-10-17 03:57:46'),
(1270, 1, 1, 4, 41, 'মোঃ হাবিবুর রহমান ', '10', '01719780758', '', 'মুলাদি ,বরিশাল ।', '২নং দঃ সেলিমপুর সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-17 04:37:36', NULL, '2023-10-17 04:37:36'),
(1271, 1, 1, 4, 49, 'Md rashed', '10', '01638011324', '', 'Chattogram coxs bazar sadar Holyday Mor ', '', 1, 0, 'Active', 16, '2023-10-17 04:37:58', NULL, '2023-10-17 04:37:58'),
(1272, 1, 1, 4, 45, 'Shahedar Rahman Sarkar', '10', '01716948094', '', ' Upajela-Polashbari, District- Gaibandha', '', 1, 0, 'Active', 45, '2023-10-17 04:47:46', NULL, '2023-10-17 04:47:46'),
(1273, 1, 1, 4, 43, 'দেলোয়ার হোসেন', '10', '01725-319891', '', 'হইখালী, উপঃ সাথিয়া, জেলাঃ পাবনা', '', 1, 0, 'Active', 41, '2023-10-17 05:52:10', NULL, '2023-10-17 05:52:10'),
(1274, 1, 1, 4, 43, 'আব্দুস সাত্তার', '10', '01721384120', '', 'ডাকঃ একদন্ত, কোডঃ৬৬০০, উপঃ পাবনা সদর, জেলাঃ পাবনা', 'উগ্র সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-17 06:24:18', NULL, '2023-10-17 06:24:18'),
(1275, 1, 1, 4, 40, 'রুকসানা বেগম (প্রধান শিক্ষক)', '10', '01762464213', '', 'ভোলা সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-17 06:47:41', NULL, '2023-10-17 06:47:41'),
(1276, 1, 1, 4, 49, 'Sabikun Naher', '10', ' 01302433767', '', 'মনিপুর স্কুলে  ব্রান্চ, ০২ ইব্রাহিমপুর,মিরপুর ১৪', '', 1, 0, 'Active', 16, '2023-10-17 06:48:07', NULL, '2023-10-17 06:48:07'),
(1277, 1, 1, 4, 49, 'কেয়া আক্তার', '10', '01736166570', '', 'শ্রীনগর (১) সপ্রাবি,ভৈরব, কিশোরগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-17 07:17:57', NULL, '2023-10-17 07:17:57'),
(1278, 1, 1, 4, 45, 'Shekh Mohiuddin Azad', '10', '01816805933', '', 'Post office- Jaldi ,Code-4390, Vill- North Jaldi, Upajela-Banaskhali, District- Chittagong', '', 1, 0, 'Active', 45, '2023-10-17 07:27:11', NULL, '2023-10-17 07:27:11'),
(1279, 1, 1, 4, 49, 'মো: রবিউল করিম', '10', '01734129095', '', 'মো: রবিউল করিম মাষ্টার, মান্নান নগর, তাড়াশ, সিরাজগঞ্জ।', '', 1, 0, 'Active', 16, '2023-10-17 07:28:55', NULL, '2023-10-17 07:28:55'),
(1280, 1, 1, 4, 49, 'মোছা-রুজিনা আক্তার', '10', '01687060001', '', 'ব্রাহ্মণবাড়ীয়া,নবীনগর,শিবপুর,গ্রাম আকবপুর ২নং ওয়াড', '', 1, 0, 'Active', 16, '2023-10-17 07:33:48', NULL, '2023-10-17 07:33:48'),
(1281, 1, 1, 4, 45, 'Gautam Acharya', '10', '01710813171', '', 'Post office- Ramchandropur, Code-3541, upajela-Muradnogor, District- Comilla', '', 1, 0, 'Active', 45, '2023-10-17 07:41:10', NULL, '2023-10-17 07:41:10'),
(1282, 1, 1, 4, 41, 'রাফিয়া সুলতানা ', '10', '01717033494', '', 'কাউখালি, পিরোজপুর ।', '১৮ নং পূঃ আমড়াজুড়ি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-17 07:43:27', NULL, '2023-10-17 07:43:27'),
(1283, 1, 1, 4, 46, 'সালমা খাতুন ', '10', '০১৭১২১২১৪৪০', '', 'পোস্টঅফিস – রতনদিয়া, পোস্টকোড -৭৭২২ ,জেলা- রাজবাড়ি,  উপজেলা- কালুখালী', 'বিদ্যালয়- গোয়ালপাড়া ', 1, 0, 'Active', 46, '2023-10-17 07:53:50', NULL, '2023-10-17 07:53:50'),
(1284, 1, 1, 4, 44, 'খায়রম্নজ্জামান', '10', '01719329559', '', 'Post Office:shivgonj , Code: 5810, Upajela: Shivgonj, District: Bogura', 'School : Bala  government primary school', 1, 0, 'Active', 44, '2023-10-17 08:03:32', NULL, '2023-10-17 08:03:32'),
(1285, 1, 1, 4, 43, 'মাসুদ হাসান (লাইব্রেরিয়ান)', '10', '01718191631', '', 'উপঃঠাকুরগাও সদর, জেলাঃ ঠাকুরগাও', '', 1, 0, 'Active', 41, '2023-10-17 08:58:19', NULL, '2023-10-17 08:58:19'),
(1286, 1, 1, 4, 46, 'নাছিমা আজাদ', '10', '01731959559', '', 'ঠিকানা - সাভার , ঢাকা ', 'বিদ্যালয় - বাড্ডা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-17 09:22:27', NULL, '2023-10-17 09:22:27'),
(1287, 1, 1, 4, 47, 'আশা পিও ত্রিপুরা  ', '10', '01550605990', '', 'খাগড়া পুর সরকারি প্রাথমিক বিদ্যালয়    জেলা  ঃ খাগড়াছড়ি    উপজেলা ঃ সদর ', 'খাগড়া পুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-17 09:35:10', NULL, '2023-10-17 09:35:10'),
(1288, 1, 1, 4, 47, 'চিনময় চাকমা', '10', '01550607615', '', 'সাপুরিয়া পাড়া আবুল কালাম সরকারি প্রাথমিক বিদ্যালয়   জেলা ঃ খাগড়াছড়ি ,উপজেলাঃ মানিকছরি ,পোস্ট ঃ মানিক', 'সাপুরিয়া পাড়া আবুল কালাম সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-17 09:44:49', NULL, '2023-10-17 09:44:49'),
(1289, 1, 1, 4, 42, 'jakir hossain khan', '10', '01713962154', '', 'amtoli , borguna', 'head teacher', 1, 0, 'Active', 42, '2023-10-17 10:15:43', NULL, '2023-10-17 10:15:43'),
(1290, 1, 1, 4, 48, 'Liton Ghosh', '10', '01714692916', '', 'chotojaat govt.primary.school, Upozila: Atoari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-17 10:20:00', NULL, '2023-10-17 10:20:00'),
(1291, 1, 1, 4, 48, 'Momotaj Begum', '10', '01731931728', '', 'Kajol deghee Govt.Primary.School, Upozila: Panchagarh Sadar District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-17 10:49:57', NULL, '2023-10-17 10:49:57'),
(1292, 1, 1, 4, 48, 'Dilruba Amina', '10', '01766539492', '', 'Mohanondopur Govt.Primary.School, P.O: Edadatpur, Code: 1950, Upozila: Shakhipur, District: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-17 11:18:54', NULL, '2023-10-17 11:18:54'),
(1293, 1, 1, 4, 48, 'S.M. Rubel uzzaman', '10', '01712740326', '', 'Sharashia govt.primary.school, P.O: Kochua, Post.code: 1951, Upozila: Shakhipur, District: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-17 11:30:08', NULL, '2023-10-17 11:30:08'),
(1294, 1, 1, 4, 41, 'রেহেনা আক্তার ', '10', '01706212891', '', 'কাউখালি, পিরোজপুর ।', '২২ নং গান্ডতা সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-18 03:36:45', NULL, '2023-10-18 03:36:45'),
(1295, 1, 1, 4, 49, 'সৈয়দ আ:কাফি', '10', '01716184356', '', 'ধলাপাড়া বাজার,ঘাটাইল, টাংগাইল।', '', 1, 0, 'Active', 16, '2023-10-18 03:42:31', NULL, '2023-10-18 03:42:31'),
(1296, 1, 1, 4, 49, 'মোঃ রাসেল', '10', '01745891013', '', 'ক্লাবগঞ্জ বাজার গ্রামঃ দক্ষিণ ভূতের দিয়া ডাকঘরঃ কেদারপুর  উপজেলাঃবাবুগঞ্জ  জেলাঃ বরিশাল', '', 1, 0, 'Active', 16, '2023-10-18 03:45:30', NULL, '2023-10-18 03:45:30'),
(1297, 1, 1, 4, 46, 'তাছলিমা খানম', '10', '01733712634', '', 'post office: হোগলারমাঠ  ,code : - ৭৯৩০,  উপজেলাঃ শিবচর, জেলাঃ মাদারিপুর  ', ' ৩৭নং হোগলারমাঠ  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-18 03:55:40', NULL, '2023-10-18 03:55:40'),
(1298, 1, 1, 4, 66, 'text', '10', '01324711304', '', '15 banglabazar ', 'khoshroz', 1, 0, 'Active', 1, '2023-10-18 03:58:51', NULL, '2023-10-18 03:58:51'),
(1299, 1, 1, 4, 41, 'আরতি গুহ ', '10', '01765174057', '', 'কাউখালি, পিরোজপুর ।', '২৬ নং বদরপুর  বৌলাকান্দা  সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-18 04:46:48', NULL, '2023-10-18 04:46:48'),
(1300, 1, 1, 4, 49, 'Mahbub Hossain', '10', '01716-588915', '', 'DGDA, Mohakhali, Dhaka', '', 1, 0, 'Active', 16, '2023-10-18 05:08:54', NULL, '2023-10-18 05:08:54'),
(1301, 1, 1, 4, 44, 'Ariful Hasan', '10', '01710153885', '', 'Upajela: sorishabari, District: jamalpur', 'Sarkura sorishabari jamalpur ', 1, 0, 'Active', 44, '2023-10-18 05:13:02', NULL, '2023-10-18 05:13:02'),
(1302, 1, 1, 4, 49, 'মোছাঃ লাভলী বেগম', '10', '01712535196', '', 'বগুড়া, জলেশ্বরীতলা, বগুড়া সদর, বগুড়া', '', 1, 0, 'Active', 16, '2023-10-18 05:14:32', NULL, '2023-10-18 05:14:32'),
(1303, 1, 1, 4, 44, 'Rabeya parvin ', '10', '01714256867', '', 'Post Office: Goyaldighi, Code: 5240, Upajela: khanshama, District: dinaspur', 'School : 32 no goyaldighi  government primary school', 1, 0, 'Active', 44, '2023-10-18 05:31:04', 1, '2023-10-18 05:38:04'),
(1304, 1, 1, 4, 49, 'সাবিনা আক্তার', '10', ' 01673061199', '', 'গজরা মুন্সিবাড়ি, মতলব উত্তর, চাঁদপুর', '', 1, 0, 'Active', 16, '2023-10-18 05:33:25', NULL, '2023-10-18 05:33:25'),
(1305, 1, 1, 4, 49, 'নাহিদা ইয়াসমিন ', '10', ' 01687309337', '', 'গ্রাম  বড়বিনাইরচর পোস্ট দুপ্তারা আড়াইহাজার  নারায়ণগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-18 05:40:06', NULL, '2023-10-18 05:40:06'),
(1306, 1, 1, 4, 46, 'মো আলা উদ্দিন ', '10', '01719299490', '', 'বিদ্যালয়- চরবিশ্বনাথপুর সরকারি প্রাথমিক বিদ্যালয়, ঠিকনা- হোসেনপুর , কিশোরগঞ্জ ', 'সভাপতি ', 1, 0, 'Active', 46, '2023-10-18 05:53:37', NULL, '2023-10-18 05:53:37'),
(1307, 1, 1, 4, 49, 'মোঃ হান্নান মল্লিক', '10', '01609747603', '', 'জেলা -ময়মনসিংস, থানা-ভালুকা, উথরা বাজার -২২৪৪', '', 1, 0, 'Active', 16, '2023-10-18 06:00:46', NULL, '2023-10-18 06:00:46'),
(1308, 1, 1, 4, 40, 'জীবন কৃষ্ণ পাল', '10', '01710850123', '', 'স্কুলঃগোবিন্দপুর শহিদ মুক্তিযোদ্দা সরদার ইব্রাহিম সপ্রাবি,থানাঃরামপাল,পোস্ট ফয়লাহাট-৯৩৪১,জেলাঃবাগেরহ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-18 06:26:43', NULL, '2023-10-18 06:26:43'),
(1309, 1, 1, 4, 40, 'তপন কুমার মন্ডল', '10', '01350259196', '', 'স্কুলঃভগবান য়শোমন্তপুর সঃপ্রাঃবি।পোস্টঃফতেপুর-৯৪৪০,উপঃকালিগঞ্জ,জেলাঃসাতক্ষিরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-18 07:05:39', NULL, '2023-10-18 07:05:39'),
(1310, 1, 1, 4, 45, 'Md. Golam Mostofa', '10', '01830047694', '', 'Post office- Napora Bazar, Code- 4390, Upajela- Bashkhali, District- Chittagong', '', 1, 0, 'Active', 45, '2023-10-18 07:16:41', NULL, '2023-10-18 07:16:41'),
(1311, 1, 1, 4, 49, 'মং মং মার্মা', '10', '01552702414', '', 'প্র: শি: রুমা বাজার আদর্শ সপ্রাবি রুমা, বান্দরবান ', '', 1, 0, 'Active', 16, '2023-10-18 07:36:12', NULL, '2023-10-18 07:36:12'),
(1312, 1, 1, 4, 47, 'নাসির উদ্দিন  প্রঃশিঃ', '10', '01712089715', '', 'পূব মিজানগর সরকারি প্রাথমিক বিদ্যালয় জেলাঃ নোয়াখালী ,উপজেলা ; সোনাই মুড়ি ,পোস্ট ;কাশিপুর বাজার ।কোড ', 'পূব মিজানগর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-18 08:22:41', NULL, '2023-10-18 08:22:41'),
(1313, 1, 1, 4, 42, 'shirin sultana', '10', '01716750927', '', 'mirpur, kustia', 'head teacher', 1, 0, 'Active', 42, '2023-10-18 08:29:54', NULL, '2023-10-18 08:29:54'),
(1314, 1, 1, 4, 47, 'আনোয়ার হোসেন', '10', '01553125668', '', 'জেলা ; খাগড়াছড়ি, উপজেলা ;সদর ', 'শুশান টিলা সরকারি প্রথামিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-18 08:35:34', NULL, '2023-10-18 08:35:34'),
(1315, 1, 1, 4, 49, 'নাম, মো,হৃদয় হোসেন', '10', '01842802658', '', 'ভাটই বাজার, শৈলকূপা, ঝিনাইদহ,। ', '', 1, 0, 'Active', 16, '2023-10-18 09:38:42', NULL, '2023-10-18 09:38:42'),
(1316, 1, 1, 4, 46, 'মুজিবর রহমান', '10', '01710544735', '', 'উপজেলাঃ শিবচর , জেলাঃ মাদারিপুর  ', 'স্কুলের নামঃ মুজাফফার আহেদালী মাদবরের কান্দি সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-18 09:53:03', NULL, '2023-10-18 09:53:03'),
(1317, 1, 1, 4, 48, 'Hasibul Hoque', '10', '01718686563', '', 'Ghashiara govt.primary.school, Upozila: Shreepur, District: Magura', 'School', 1, 0, 'Active', 47, '2023-10-18 10:58:53', NULL, '2023-10-18 10:58:53'),
(1318, 1, 1, 4, 48, 'Noor Mohammad Habibullah', '10', '01814444417', '', 'Kakartha.govt.primary.school, P.O: Shakhipur, Code: 1950 ,Upozila: Shakhipur, District: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-18 11:03:56', NULL, '2023-10-18 11:03:56'),
(1319, 1, 1, 4, 48, 'Meherun Nesa ', '10', '01739758188', '', 'Shardarpur Masudan govt.primary.school, P.O: Mirzapur, code: 5041, Upozila: Atowari, District: Panch', 'School', 1, 0, 'Active', 47, '2023-10-18 11:09:47', NULL, '2023-10-18 11:09:47'),
(1320, 1, 1, 4, 48, 'Amir Ali', '10', '01706735334', '', 'Mirza Golam Erfan govt.primary.school, P.O: Mirzapur, Code: 5041, Upo: Atowari, District:Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-18 11:13:33', NULL, '2023-10-18 11:13:33'),
(1321, 1, 1, 4, 48, 'Touhidul Islam', '10', '01715803757', '', 'Cheprajhar-1,govt.primary.school, P.O: Toriya, Code: 5040, Upo: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-18 11:17:56', NULL, '2023-10-18 11:17:56'),
(1322, 1, 1, 4, 48, 'Hafiz Uddin', '10', '01722658153', '', 'Poshchim Nitupara Govt.primary.school, P.O: Toriya, Code: 5040, Upo: Atowari, District: Panchagarh ', 'School', 1, 0, 'Active', 47, '2023-10-18 11:25:06', NULL, '2023-10-18 11:25:06'),
(1323, 1, 1, 4, 48, 'Khandakar Mohsena', '10', '01774101904', '', 'Baroghati govt.primary.school, P.O: Chotodab, Code: 5040, Upo: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-18 11:30:17', NULL, '2023-10-18 11:30:17'),
(1324, 1, 1, 4, 48, 'Shudheer Kumar Shingho', '10', '01744382768', '', 'Baliya Borobari Govt.primary.school, P.O: Bamonkumar, Code: 5040, Upo: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-18 11:33:57', NULL, '2023-10-18 11:33:57'),
(1325, 1, 1, 4, 48, 'Shudheer Kumar Shingho', '10', '01744382768', '', 'Baliya Borobari Govt.primary.school, P.O: Bamonkumar, Code: 5040, Upo: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-18 11:48:57', NULL, '2023-10-18 11:48:57'),
(1326, 1, 1, 4, 48, 'Md. Muzaharul', '10', '01718843663', '', 'Rosheya govt.primary.school, P.O: Rosheya, Code: 5040, Upo: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-18 11:52:59', NULL, '2023-10-18 11:52:59'),
(1327, 1, 1, 4, 48, 'Robiul Alam', '10', '01720499505', '', 'Potesshwari govt.primary.school, P.O: Radhanagar, code: 5040, Upo: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-18 11:56:38', NULL, '2023-10-18 11:56:38'),
(1328, 1, 1, 4, 48, 'Mohammad Fozle Alam', '10', '01723262846', '', 'Rosheya Sharkarpara govt.primary.school, P.O: Rosheya, Code: 5040, Upo: Atowari, District: Panchagar', 'School', 1, 0, 'Active', 47, '2023-10-18 12:00:39', NULL, '2023-10-18 12:00:39'),
(1329, 1, 1, 4, 40, 'মো নুরুল ইসলাম ', '10', '01713912817', '', ' ঠিকানাঃ নাকতারা কালিবাড়ী বাজার     উপজেলাঃ  আশাসুনি ।     জেলাঃ সাতক্ষীরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-10-19 03:36:55', NULL, '2023-10-19 03:36:55'),
(1330, 1, 1, 4, 48, 'Shafikul Islam', '10', '01791948410', '', 'Shuknarcheet.govt.primary.school, Upozila: Shakhipur, District: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-19 03:53:45', NULL, '2023-10-19 03:53:45'),
(1331, 1, 1, 4, 41, 'সামছুল হক লিটন', '10', '01925584129', '', 'পূর্বধলা , নেত্রকোনা ।', '১৬৭ নং নওগা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-19 05:32:32', NULL, '2023-10-19 05:32:32'),
(1332, 1, 1, 4, 44, 'Delwar Hossain', '10', '01719790404', '', 'Post Office: shivgonj, Code: 5810, Upajela: Shivgonj, District: Bogura', 'School : Dopara  government primary school', 1, 0, 'Active', 44, '2023-10-19 05:39:08', NULL, '2023-10-19 05:39:08'),
(1333, 1, 1, 4, 49, 'নজরুল ইসলাম ', '10', '01822941304', '', 'করুনানগর পোস্ট অফিস-৩৭৩১,কমল নগর, লক্ষিপুর', '', 1, 0, 'Active', 16, '2023-10-19 05:54:12', NULL, '2023-10-19 05:54:12'),
(1334, 1, 1, 4, 49, 'SK Zakir', '10', '01857711173', '', 'গ্রামঃ শ্রীঘাট পোস্টঃ বাগেরহাট উপজেলাঃ বাগেরহাট সদর জেলাঃ বাগেরহাট', '', 1, 0, 'Active', 16, '2023-10-19 05:58:48', NULL, '2023-10-19 05:58:48'),
(1335, 1, 1, 4, 49, 'M.A Salam', '10', ' 01817750740', '', ' bibirhat, Navy Road, Khadempara, Bhatiary, Sitakunda, Chattogram', '', 1, 0, 'Active', 16, '2023-10-19 06:17:17', NULL, '2023-10-19 06:17:17'),
(1336, 1, 1, 4, 46, 'কেয়া আক্তার ', '10', '01736166570', '', 'ঠিকানা-  শ্রীনগর ,ভৈরব ,কিশোরগঞ্জ ', 'শ্রীনগর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-19 06:32:21', NULL, '2023-10-19 06:32:21'),
(1337, 1, 1, 4, 44, 'Radiya khatun ', '10', '01733164411', '', 'Post Office: Dupchachiya, Code: 5880, Upajela: dupchachiya, District: Bogura', 'School : Dupchachiya  government primary school', 1, 0, 'Active', 44, '2023-10-19 07:38:36', NULL, '2023-10-19 07:38:36'),
(1338, 1, 1, 4, 45, 'Parvin Akhter', '10', '01916006186', '', 'চৌধুরী ভিলা, কহূয়া মজিলের পূর্ব পাশে, সুন্দরবন কুরিয়ার সার্ভিসের অপজিটে , কান্দির পার, কুমিল্লা', 'Ekbaliya Government Primary School', 1, 0, 'Active', 45, '2023-10-19 08:28:29', 1, '2023-10-29 07:39:01'),
(1339, 1, 1, 4, 42, 'romzan ali', '10', '01751411607', '', 'charghat, rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-10-19 09:54:23', NULL, '2023-10-19 09:54:23'),
(1340, 1, 1, 4, 42, 'romzan ali', '10', '01751411607', '', 'charghat, rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-10-19 09:55:55', NULL, '2023-10-19 09:55:55'),
(1341, 1, 1, 4, 42, 'romzan ali', '10', '01751411607', '', 'charghat, rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-10-19 09:55:55', NULL, '2023-10-19 09:55:55'),
(1342, 1, 1, 4, 42, 'romzan ali', '10', '01751411607', '', 'charghat, rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-10-19 09:57:27', NULL, '2023-10-19 09:57:27'),
(1343, 1, 1, 4, 42, 'tarikul islam', '10', '01729495077', '', 'purbodhola , netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-19 10:00:35', NULL, '2023-10-19 10:00:35'),
(1344, 1, 1, 4, 48, 'Mohammad Atab Uddin', '10', '01748972516', '', 'Telipara govt.primary.school, P.O: Radhanagar, Code: 5040, Upozila: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-19 10:01:03', NULL, '2023-10-19 10:01:03'),
(1345, 1, 1, 4, 42, 'tarikul islam', '10', '01729495077', '', 'purbodhola, netrokona. post: kholishapur, code: 2410', 'head teacher', 1, 0, 'Active', 42, '2023-10-19 10:04:56', NULL, '2023-10-19 10:04:56'),
(1346, 1, 1, 4, 48, 'Moazzem Hossain', '10', '01728484537', '', 'Mirza Nusrat Jahan Govt.primary.school, P.O: Potesshwari, Code: 5040, Upo: Atowari, District: Pancha', 'School', 1, 0, 'Active', 47, '2023-10-19 10:08:35', NULL, '2023-10-19 10:08:35'),
(1347, 1, 1, 4, 48, 'Md. Ansarul Hoque', '10', '01719513026', '', 'Dangirhat govt.primary.school, P.O: Mirzapur, Code: 5041, Upo: Atowari, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-19 10:15:03', NULL, '2023-10-19 10:15:03'),
(1348, 1, 1, 4, 47, 'নিউকা মারমা', '10', '01857677347', '', 'জেলাঃ খাগড়াছড়ি উপজেলাঃসদর', 'চোঁধুরি পাড়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-19 10:39:17', NULL, '2023-10-19 10:39:17'),
(1349, 1, 1, 4, 44, 'Radiya khatun ', '10', '01733164411', '', 'Post Office: Dupchachiya, Code: 5880 Upajela: Dupchachiya, District: bogura', 'School : dupchachiya government primary school', 1, 0, 'Active', 44, '2023-10-19 10:44:14', NULL, '2023-10-19 10:44:14'),
(1350, 1, 1, 4, 47, 'লিলি খাতুন ', '10', '01735232867', '', 'জেলাঃ কুড়িগ্রাম উপজেলাঃ নাগেশরই ,ইউনিয়নঃ কেদার', 'কাটাজালাস সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-19 10:48:44', NULL, '2023-10-19 10:48:44'),
(1351, 1, 1, 4, 47, 'নজীর আহমেদ তালুকদার', '10', '01866980128', '', 'জেলাঃ রাঙ্গামাটি ,উপজেলাঃসদর', 'স্বন টিলা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-19 11:10:55', NULL, '2023-10-19 11:10:55'),
(1352, 1, 1, 4, 49, 'আলিফ আহমেদ', '10', '01303446772', '', ' বাসা: ০৩, রোড: ০৪, ব্লক-জি, সেকশন-০২, মিরপুর, ঢাকা-১২১৬.', '', 1, 0, 'Active', 16, '2023-10-21 05:02:26', NULL, '2023-10-21 05:02:26'),
(1353, 1, 1, 4, 41, 'খালেদা আক্তার ', '10', '01719799881', '', 'হরিরামপুর ,  মানিকগন্জ ।', 'কলতা সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-21 05:10:16', NULL, '2023-10-21 05:10:16'),
(1354, 1, 1, 4, 42, 'utpol kumar', '10', '01712652953', '', 'bagha , rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-10-21 06:07:08', NULL, '2023-10-21 06:07:08'),
(1355, 1, 1, 4, 45, 'Rafiqul Islam', '10', '01713815629', '', 'Upajela- Jury, District- Moulvibazar', '', 1, 0, 'Active', 45, '2023-10-21 06:34:54', NULL, '2023-10-21 06:34:54'),
(1356, 1, 1, 4, 49, 'জয় ', '10', '01797382444', '', ' নবীনগর সদর থানা: নবীনগর জেলা:ব্রাহ্মণবাড়ীয়া', '', 1, 0, 'Active', 16, '2023-10-21 06:40:22', NULL, '2023-10-21 06:40:22'),
(1357, 1, 1, 4, 45, 'Sulekha Rani Bisshas', '10', '01726160339', '', 'Post office- Tularampur ,Code- 7500, upajela- Norail sodor, District- Norail', 'School : Malidhanga  government primary school', 1, 0, 'Active', 45, '2023-10-21 08:24:54', NULL, '2023-10-21 08:24:54'),
(1358, 1, 1, 4, 49, ' Shohel Rana', '10', '01733332010', '', 'অনির্বাণ ডিজেবল চাইল্ড কেয়ার স্কুল পূর্বাচল, ভিংরাব, রুপগঞ্জ, নারায়ণগঞ্জ', '', 1, 0, 'Active', 16, '2023-10-21 08:41:44', NULL, '2023-10-21 08:41:44'),
(1359, 1, 1, 4, 49, ' Sadik', '10', ' 01721096142', '', ' Gazipur. Sreepur. Mawna chowrasta. Mc bazar', '', 1, 0, 'Active', 16, '2023-10-21 08:48:07', NULL, '2023-10-21 08:48:07'),
(1360, 1, 1, 4, 41, 'মাহমুদা আক্তার ', '10', '01714532788', '', 'ইন্দুরকানি, পিরোজপুর ।', 'মধ্য বালিপাড়া সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-22 04:31:27', NULL, '2023-10-22 04:31:27'),
(1361, 1, 1, 4, 44, 'Aftab Ali ', '10', '01714548762', '', 'Post Office: Sisaly, Code: 5810, Upajela: Sibgonj, District: Bagura', 'School : Titayil mir labonni  government primary school', 1, 0, 'Active', 44, '2023-10-22 06:02:22', NULL, '2023-10-22 06:02:22'),
(1362, 1, 1, 4, 49, 'মুহাম্মদ মাসুদুর রহমান', '10', '01712397160', '', 'ফ্রেন্ডস অনলাইন, উপজেলা মসজিদ মার্কেট, নীচতলা, ঘাটাইল, টাঙ্গাইল', '', 1, 0, 'Active', 16, '2023-10-22 06:07:47', NULL, '2023-10-22 06:07:47'),
(1363, 1, 1, 4, 49, 'বিপ্লব দেবনাথ', '10', '01719801644', '', 'সোনাইমুড়ী থানা, নোয়াখালী ', '', 1, 0, 'Active', 16, '2023-10-22 06:33:18', NULL, '2023-10-22 06:33:18'),
(1364, 1, 1, 4, 44, 'Mohsina Banu', '10', '01710453285', '', 'Post Office: R.D.A, Code: 5842, Upajela: Sherpur, District: Bogura', 'School : kalshi mati Balika  government primary school', 1, 0, 'Active', 44, '2023-10-22 07:19:34', NULL, '2023-10-22 07:19:34'),
(1365, 1, 1, 4, 44, 'Mohsina Banu', '10', '01710453285', '', 'Post Office: R.D.A, Code: 5842, Upajela: Sherpur, District: Bogura', 'School : Kalshi mati Balika  government primary school', 1, 0, 'Active', 44, '2023-10-22 07:31:10', NULL, '2023-10-22 07:31:10'),
(1366, 1, 1, 4, 49, 'মিটন দাশ', '10', '01637208344', '', 'হরিশচন্দ্র মুন্সেফ লেইন, কোতোয়ালি, জিপিও ৪০০০,চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-10-22 08:35:34', NULL, '2023-10-22 08:35:34'),
(1367, 1, 1, 4, 43, 'সাদিয়া পেপার হাউজ', '10', '01912-327311', '', 'উপজেলাঃ ঝিনাইদহ সদর, জেলাঃঝিনাইদহ', '', 1, 0, 'Active', 41, '2023-10-22 09:18:06', NULL, '2023-10-22 09:18:06'),
(1368, 1, 1, 4, 47, 'আব্দুল মজিদ', '10', '01718021309', '', 'জেলা সুনামগঞ্জ, উপজেলা দিরাই, পোস্ট, তারাপাশা, কোড ৩০৬০', 'জারলিয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-22 10:32:37', NULL, '2023-10-22 10:32:37'),
(1369, 1, 1, 4, 47, 'সুবাস চন্দ্রা ', '10', '01716563950', '', 'জেলা ; সিলেট  উপজেলা ; সদর লামাবাজার ', 'ATO সুনামগঞ্জ', 1, 0, 'Active', 48, '2023-10-22 10:41:12', NULL, '2023-10-22 10:41:12'),
(1370, 1, 1, 4, 46, 'নিলুফা ইয়াসমিন ', '10', '০১৭১৭০৬০১৭৭', '', 'উপজেলাঃ শিবচর , জেলাঃ মাদারিপুর', 'বড় দোয়ালী শিকদারকান্দি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-22 10:54:30', NULL, '2023-10-22 10:54:30'),
(1371, 1, 1, 4, 43, 'মোখলেছুর রহমান', '10', '01726-719103', '', 'উপঃ চাপাইনবাবগঞ্জ সদর, জেলাঃ চাপাইনবাবগঞ্জ', '৪৫ নং কৃষ্ণগোবিন্দপুর ১ সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-22 11:10:52', NULL, '2023-10-22 11:10:52'),
(1372, 1, 1, 4, 49, 'মাসুদ ইকবাল ফারুক', '10', '01819097895', '', 'চট্রগ্রাম,আন্দরকিল্লাহ', '', 1, 0, 'Active', 16, '2023-10-23 03:20:44', NULL, '2023-10-23 03:20:44'),
(1373, 1, 1, 4, 43, 'আবদুস সালাম', '10', '01918-895931, 0172-5337171', '', ' উপজেলাঃ চুয়াডাঙ্গা সদর, জেলাঃচুয়াডাঙ্গা', 'পুলিশ লাইন সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-23 03:37:07', NULL, '2023-10-23 03:37:07'),
(1374, 1, 1, 4, 49, 'Md Tasnim Hossain Tanil', '10', '01533255646', '', 'B/23 priyangon R/A, mazar road mirpur 1 , Dhaka1216', '', 1, 0, 'Active', 16, '2023-10-23 04:17:32', NULL, '2023-10-23 04:17:32'),
(1375, 1, 1, 4, 46, 'জোবায়ের হোসেন ', '10', '01727046213', '', 'উপজেলাঃ শিবচর , জেলাঃ মাদারিপুর', 'নিলখীবন্দর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-23 05:13:49', NULL, '2023-10-23 05:13:49'),
(1376, 1, 1, 4, 49, 'রণক হাসান', '10', '01969170679', '', 'জেলা ঃ কিশোরগঞ্জ উপজেলাঃ করিমগঞ্জ  ৫ নং ওয়ার্ড করিমগঞ্জ পৌরসভা। মধ্যপাড়া। ', '', 1, 0, 'Active', 16, '2023-10-23 05:26:38', NULL, '2023-10-23 05:26:38'),
(1377, 1, 1, 4, 45, 'Roton kumar Das', '10', '01819808414', '', 'Upajela- Comilla Sodor South, District- Comilla', 'School: Konestola Government Primary School', 1, 0, 'Active', 45, '2023-10-23 06:16:36', NULL, '2023-10-23 06:16:36'),
(1378, 1, 1, 4, 45, 'Syed Nazrul Islam', '10', '01912204005', '', 'Post office-NS kola, Code- 7510, Upajela- Lohagora, District- Norail', 'School: Kamargram  Government Primary School', 1, 0, 'Active', 45, '2023-10-23 06:34:43', NULL, '2023-10-23 06:34:43'),
(1379, 1, 1, 4, 49, 'Tahera Siddika', '10', ' 01707838825', '', 'আরামবাগ, দিরাই, সুনামগঞ্জ।', '', 1, 0, 'Active', 16, '2023-10-23 06:47:46', NULL, '2023-10-23 06:47:46'),
(1380, 1, 1, 4, 46, 'বিপ্লব কুমার  ', '10', '01739207905', '', 'পোস্টঅফিস – তাড়াইল , পোস্টকোড= ২৩১৬ - ,জেলা- কিশোরগঞ্জ,  উপজেলা- তাড়াইল', 'বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-23 06:55:26', NULL, '2023-10-23 06:55:26'),
(1381, 1, 1, 4, 49, 'Al-Amin', '10', '01955967601', '', '237/03, Baridhara DOHS, Dhaka', '', 1, 0, 'Active', 16, '2023-10-23 07:56:34', NULL, '2023-10-23 07:56:34'),
(1382, 1, 1, 4, 48, 'Mohammad Abdul Mannan', '10', '01710795318', '', 'Alompur Model govt.primary.school, P.O: Kazipur, Code: 6710, Upo: Kazipur, District: Shirajgonj', 'School', 1, 0, 'Active', 47, '2023-10-23 09:22:56', NULL, '2023-10-23 09:22:56'),
(1383, 1, 1, 4, 45, 'Jesmin Ara', '10', '01717342440', '', 'Dompara Boroitoli govt.primary.school, P.O: Meghai, Code: 6710, UPo: Kazipur, District: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-23 09:27:50', NULL, '2023-10-23 09:27:50'),
(1384, 1, 1, 4, 48, 'Ismot Ara', '10', '01714923620', '', 'Kazipur Boy\'s govt.primary.school, P.O: Kazipur, Code: 6710, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-23 09:31:38', NULL, '2023-10-23 09:31:38'),
(1385, 1, 1, 4, 48, 'MD. Shahinur Rahman', '10', '01723686110', '', 'Baniyapur Mohotpara.govt.primary.school, P.O: Vaulaganj, Code: 5020, Upo: Debiganj, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-23 09:38:18', NULL, '2023-10-23 09:38:18'),
(1386, 1, 1, 4, 47, 'ফুল মিয়া ', '10', '01714955908', '', 'জেলাঃ সুনামগঞ্জ উপজেলাঃ সান্তিগঞ্জ ,দক্ষিণ সুনামগঞ্জ ,পোস্ট ঃ রজনী গঞ্জ  বাজার কোড ৩০০১', 'দরগাপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-23 10:56:09', NULL, '2023-10-23 10:56:09'),
(1387, 1, 1, 4, 48, 'Md. Shafiuzzamar Torofdar', '10', '01711287997', '', 'Raghunathpur govt.primary.school, P.O: Chorgirish, Code: 2055 Upozila: Kazipur, District: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-23 11:20:54', NULL, '2023-10-23 11:20:54'),
(1388, 9, 1, 4, 5, 'Counter (Cash Sales-KKML)', '10', '01324711321', '', '', 'Counter Party', 1, 0, 'Active', 53, '2023-10-24 05:40:52', NULL, '2023-10-24 05:40:52'),
(1389, 1, 1, 4, 43, 'শাহনাজ পারভীন', '10', '01714-929688', '', 'উপঃআক্কেলপুর, জেলাঃ জয়পুরহাট', 'কেশবপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-25 04:04:42', NULL, '2023-10-25 04:04:42'),
(1390, 1, 1, 4, 49, 'মোঃ জাহাঙ্গীর হোসেন প্রধান শিক্ষক বিনইল সপ্রাবি।', '10', '01782600263', '', 'গ্রাম :বিনইল পোস্ট :মোসলেমগঞ্জ। উপজেলা :কালাই। জেলা :জয়পুরহাট।', '', 1, 0, 'Active', 16, '2023-10-25 04:40:32', NULL, '2023-10-25 04:40:32'),
(1391, 1, 2, 6, 9, 'Cash Party ( TLM)', '10', '', '', 'Dhaka', 'Other Company', 2, 0, 'Active', 56, '2023-10-25 05:22:11', NULL, '2023-10-25 05:22:11'),
(1392, 1, 1, 4, 40, 'নাহার পেপার', '10', '০১৭২৬০৪০৯৬৫/01726040965', '', 'নাহার পেপার হাউস।ব্রাম্মনবাড়িয়া সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-25 05:49:12', NULL, '2023-10-25 05:49:12'),
(1393, 1, 1, 4, 5, 'Test Customer', '10', '012122', '', '', 'test', 1, 0, 'Active', 1, '2023-10-25 06:19:38', NULL, '2023-10-25 06:19:38'),
(1394, 6, 1, 4, 5, 'ইব্রাহীম ', '10', '01324711304', 'ibrahimmpmc@gmail.com', '', 'খোশরোজ', 1, 0, 'Active', 57, '2023-10-25 06:51:10', NULL, '2023-10-25 06:51:10'),
(1395, 1, 1, 4, 49, 'এডভোকেট সাজ্জাদুল হাশিম', '10', '01763143080', '', 'সবুজবাগ, বগুড়া সদর, বগুড়া।   ', '', 1, 0, 'Active', 16, '2023-10-25 08:50:01', NULL, '2023-10-25 08:50:01'),
(1396, 1, 1, 4, 48, 'Joynul Abedin', '10', '01735127787', '', 'Shahid Muktijoddha govt.primary.school,  P.O: Debiganj, Code: 5020, Up: Debiganj, District: Panchaga', 'School', 1, 0, 'Active', 47, '2023-10-25 08:57:17', NULL, '2023-10-25 08:57:17'),
(1397, 1, 1, 4, 48, 'Mahbuba sultana', '10', '01716096204', '', 'Chandamari govt primary school, P.O: Aziznagor, Code: 5030, Upo: Tetulia, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-25 09:09:09', NULL, '2023-10-25 09:09:09'),
(1398, 1, 1, 4, 48, 'Maleka Parvin', '10', '01710242376', '', 'Kashimganj govt.primary.school, P.O: Shipaipara, Code: 5030, Upo: Tetulia, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-25 09:13:10', NULL, '2023-10-25 09:13:10'),
(1399, 1, 1, 4, 48, 'Mohammad Aybul Haque', '10', '01713770155', '', 'Dolual Lotifgocho govt.primary.school, P.O: Vojonpur, Code: 5030, Upo: Tetulia, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-25 09:18:48', NULL, '2023-10-25 09:18:48'),
(1400, 1, 1, 4, 47, 'জয় মোহন চাকমা', '10', '01554361475', '', 'জেলাঃ খাগড়াছড়ি উপজেলাঃপানছড়ি', '্মুক্তা লাইব্রেরী', 1, 0, 'Active', 48, '2023-10-25 10:49:43', NULL, '2023-10-25 10:49:43'),
(1401, 1, 1, 4, 47, 'সাইফুল ইসলাম', '10', '01811629606', '', 'জেলাঃ খাগড়াছড়ি উপজেলাঃমানিকছড়ি পোস্টঃমানিকছরি কোডঃ৪৪৬০', 'গচ্ছাবিল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-25 10:57:25', NULL, '2023-10-25 10:57:25'),
(1402, 1, 1, 4, 49, 'Asif Ahmad', '10', '01621225377', '', 'Howlader Mansion, Supari Bagan, Ichakathi Main Road Barishal Barishal - Town Kashipur', '', 1, 0, 'Active', 16, '2023-10-25 11:01:09', NULL, '2023-10-25 11:01:09'),
(1403, 1, 2, 6, 9, 'Abdul Enterprise (আবুল এন্টারপ্রাইজ)', '10', '01715-25398', '', 'Nayabazar , Dhaka.', 'কাটুর্ন কোম্পানী', 2, 0, 'Active', 56, '2023-10-25 12:46:46', 56, '2023-10-25 12:55:40'),
(1404, 1, 1, 4, 49, ' তানভীর', '10', '01863757089', '', ' হাজিপাড়া, কক্সবাজার সদর', '', 1, 0, 'Active', 16, '2023-10-26 03:23:52', NULL, '2023-10-26 03:23:52'),
(1405, 1, 1, 4, 46, 'রুবিনা ইয়াসমিন ', '10', '01724197168', '', 'ঠিকানা -  শিবচর ,মাদারিপুর ', 'বিদ্যালয়ঃ  ৯৯ং কুতুবপুর আলহাজ সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-26 04:02:01', NULL, '2023-10-26 04:02:01'),
(1406, 1, 2, 6, 9, 'Maa Computers (মা কম্পিউটার)', '10', '', '', '', '', 2, 0, 'Active', 56, '2023-10-26 04:02:23', NULL, '2023-10-26 04:02:23'),
(1407, 1, 1, 4, 48, 'Ramzan Ali', '10', '01785451257', '', 'Arazi shikarpur govt.primary.school, P.O:Bagdoho, code: 5020, Upo: Debiganj, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-26 05:31:36', NULL, '2023-10-26 05:31:36'),
(1408, 1, 1, 4, 43, 'নারায়ণ চন্দ্র পাল', '10', '01717-657517', '', 'ডাকঃ দামুড়হুদা,কোডঃ৭২২০, উপঃ দামুড়হুদা, জেলাঃ চুয়াডাঙ্গা', 'দশমী সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-26 06:29:50', NULL, '2023-10-26 06:29:50'),
(1409, 1, 1, 4, 44, 'Toslima Akter', '10', '01816724341', '', 'Post Office: Vujpur, Code: 4350, Upajela: fotikchori, District: Chittagong', 'School : Amtoli  government primary school', 1, 0, 'Active', 44, '2023-10-26 06:31:38', NULL, '2023-10-26 06:31:38'),
(1410, 1, 1, 4, 48, 'Pronob Kumar Rai', '10', '01715367207', '', 'Bonogram.govt.primary.school, P.O: Amtola Kazipara, Code:5000, Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-26 08:36:12', NULL, '2023-10-26 08:36:12'),
(1411, 1, 1, 4, 48, 'Zakir Hossain', '10', '01728503553', '', 'Bakshipara govt.primary.school, P.O: Boda, Code: 5010, Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-26 08:40:51', NULL, '2023-10-26 08:40:51'),
(1412, 1, 1, 4, 48, 'Md. Zahangir Hossain', '10', '01521319929', '', 'Post Office: Meherpur, Code: 7100, Upo: Meherpur Sadar, Dis: Meherpur', 'General', 1, 0, 'Active', 47, '2023-10-26 08:48:19', NULL, '2023-10-26 08:48:19'),
(1413, 1, 1, 4, 48, 'Md. Nurul Islam', '10', '01731801512', '', 'Goprekhi Poshchim para govt.primary.school, P.O: Betil, Code: 6740, Upo: Belkuchi, Dis: Shirajganj ', 'School', 1, 0, 'Active', 47, '2023-10-26 09:15:48', NULL, '2023-10-26 09:15:48'),
(1414, 1, 1, 4, 46, 'পান্ডব চন্দ্র দাশ ', '10', '01311844747 , 01718427015', '', 'ঠিকানা -  শিবচর ,মাদারিপুর ', 'বিদ্যালয়ঃরাজারচর পাচু হাওলাদার কান্দি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-26 10:33:13', NULL, '2023-10-26 10:33:13'),
(1415, 1, 1, 4, 43, 'মোঃ নুরুল আমিন', '10', '019126-41562', '', 'এমদাদিয়া লাইব্রেরি(শপ নং-২)            বায়তুল মোকাররম', '', 1, 0, 'Active', 41, '2023-10-26 10:54:13', NULL, '2023-10-26 10:54:13'),
(1416, 1, 1, 4, 46, 'মিঠু রানী কুন্ডু', '10', '01727641020', '', 'ঠিকানা :- শিবচর, মাদারিপুর ', 'বিদ্যলয় :- ৬০ং শিবচর মডেল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-10-28 04:17:01', NULL, '2023-10-28 04:17:01'),
(1417, 1, 1, 4, 47, 'বদরুল ইসলাম', '10', '01700600440', '', 'জেলাঃসিলেট  ,উপজেলাঃ মৌল্ভিবাজার ,মন্সিগুঞ্জ বাজার কমল গঞ্জ     ', 'বদরুল লাইব্রেরি', 1, 0, 'Active', 48, '2023-10-28 05:26:38', NULL, '2023-10-28 05:26:38'),
(1418, 1, 1, 4, 49, 'মোঃ ফাহিম', '10', '01870451840', '', 'kabirhat Bazar, Noakhali', '', 1, 0, 'Active', 16, '2023-10-29 03:48:51', NULL, '2023-10-29 03:48:51'),
(1419, 1, 1, 4, 41, 'মোঃ শহিদুল ইসলাম ', '10', '01714903095', '', 'বাকেরগন্জ , বরিশাল । ', '৪৩ নং চাটরা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-29 04:52:24', NULL, '2023-10-29 04:52:24'),
(1420, 1, 1, 4, 45, 'Moriyam Begum', '10', '01812742141', '', 'Dorichor Government Primary School, Upajela- Homna, District- Comilla', 'School: Dorichor Government Primary School', 1, 0, 'Active', 45, '2023-10-29 05:20:14', NULL, '2023-10-29 05:20:14'),
(1421, 1, 1, 4, 46, 'সেলিনা আক্তার', '10', '01746647033', '', 'ঠিকানা = শিবচর ,মাদারিপুর ', 'বিদ্যালয় - মির্জাকান্দি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-29 05:26:38', NULL, '2023-10-29 05:26:38'),
(1422, 1, 1, 4, 43, 'হোসনে আরা পারভীন', '10', '01731-976587', '', 'উপঃ পাবনা সদর, জেলাঃ পাবনা', 'ভাউডাঙ্গা কালুরপাড়া সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-29 06:21:13', NULL, '2023-10-29 06:21:13'),
(1423, 1, 1, 4, 49, 'Mehejabin Mahmud', '10', '01922541520', '', '13 no. basha,7 no. Goli, Dhaka -1214 Dhaka Dhaka - South Mugda', '', 1, 0, 'Active', 16, '2023-10-29 06:35:28', NULL, '2023-10-29 06:35:28'),
(1424, 1, 1, 4, 46, 'আছেফা আক্তার ', '10', '01717575589', '', 'post office: হোগলারমাঠ  ,code : - ৭৯৩০,  উপজেলাঃ শিবচর, জেলাঃ মাদারিপুর', 'বিদ্যালয়ঃ কেরানীবাট সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-29 07:44:02', NULL, '2023-10-29 07:44:02'),
(1425, 1, 1, 4, 44, 'Shipra Rani Bosak ', '10', '01715730109', '', 'Post Office: Dupchachiya, Code: 5858, Upajela: Dupchachiya, District: Bogura', 'School : Sripur  government primary school', 1, 0, 'Active', 44, '2023-10-29 08:01:37', NULL, '2023-10-29 08:01:37'),
(1426, 1, 1, 4, 45, 'Murshid Mia', '10', '01921118601', '', 'Post office- Pathalia Kandi, Code- 3541, Upajela- Homna, District- Comilla', 'Pathalia Kandi Government Primary School', 1, 0, 'Active', 45, '2023-10-29 08:19:32', NULL, '2023-10-29 08:19:32'),
(1427, 1, 1, 4, 45, 'Jesmin Sultana', '10', '01716898088', '', 'Post Office- Comilla Sadar, Code- 3500, upajela-Comilla Sadar South, District- Comilla', '', 1, 0, 'Active', 45, '2023-10-29 08:25:09', NULL, '2023-10-29 08:25:09'),
(1428, 1, 1, 4, 49, 'MD.SOHANUR RAHAMAN', '10', '01723202929', '', ' BHERAMARA ,KUSHTIA', '', 1, 0, 'Active', 16, '2023-10-29 08:46:06', NULL, '2023-10-29 08:46:06'),
(1429, 1, 1, 4, 46, 'মো আতিকুর রহমান ', '10', '01608571434', '', 'ঠিকানা - শিবচর , মাদারিপুর', 'বিদ্যালয় - শেখপুর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-29 09:02:45', NULL, '2023-10-29 09:02:45'),
(1430, 1, 1, 4, 44, 'Shipra Rani Bosak ', '10', '01715730109', '', 'Post Office: Dupchachiya, Code: 5858, Upajela: Dupchachiya, District: Bogura', 'School: Sripur Government Primary School', 1, 0, 'Active', 44, '2023-10-29 09:57:59', NULL, '2023-10-29 09:57:59'),
(1431, 1, 1, 4, 49, 'স্বপন বিশ্বাস', '10', '01726801170', '', 'বালিগাঁও বাজার, টঙ্গীবাড়ি, মুন্সিগঞ্জ।', '', 1, 0, 'Active', 16, '2023-10-29 10:02:05', NULL, '2023-10-29 10:02:05'),
(1432, 1, 1, 4, 47, 'মোঃ আকবর হোসেন', '10', '01713760647', '', 'জেলাঃ কুড়িগ্রাম উপজেলাঃ নাগেশরই ,ইউনিয়নঃ পরসভা', 'পশ্চিম পয়রা ডাঙ্গা হলদী কুড়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-29 10:08:38', NULL, '2023-10-29 10:08:38'),
(1433, 1, 1, 4, 42, 'shotto chondro bormon', '10', '01715129498', '', 'purbodhola , netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-29 10:12:20', NULL, '2023-10-29 10:12:20'),
(1434, 1, 1, 4, 42, 'shotto chondro bormon', '10', '01715129498', '', 'purbodhola , netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-10-29 10:14:11', NULL, '2023-10-29 10:14:11'),
(1435, 1, 1, 4, 47, 'বদরুল ইসলাম', '10', '01700600440', '', 'জেলা; সিলেট, উপজেলাঃ মৌল্ভি বাজার ,মুসি বাজার ,কমল গঞ্জ ', 'বদরুল লাইব্রিরি', 1, 0, 'Active', 48, '2023-10-29 10:21:42', NULL, '2023-10-29 10:21:42'),
(1436, 1, 1, 4, 44, 'Deloyar Hossain ', '10', '01811897901', '', 'Post Office: Shibgonj, Code: 5810, Upajela: Shibgonj, District: Bagura', 'School : Dopara government primary school', 1, 0, 'Active', 44, '2023-10-29 10:42:13', NULL, '2023-10-29 10:42:13'),
(1437, 1, 1, 4, 47, 'রমেন্দ্র চন্দ্র  তালুকদার', '10', '01736952331', '', 'জেলাঃ সুনামগঞ্জ উপজেলাঃ  জামাল গঞ্জ  ,', 'উজান দৌলত পুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-29 10:55:45', NULL, '2023-10-29 10:55:45'),
(1438, 1, 1, 4, 48, 'Hasibul Hoque', '10', '01717195024', '', 'Ghashiara govt.primary.school, Upozila: Shreepur, District: Magura', 'School', 1, 0, 'Active', 47, '2023-10-29 11:10:48', NULL, '2023-10-29 11:10:48'),
(1439, 1, 1, 4, 48, 'Arfin Ara', '10', '01724678536', '', 'Shipaipara-2, govt primary school, Upo: Panchagarh Sadar, Dis: Panchagarh', '01724678536', 1, 0, 'Active', 47, '2023-10-29 11:17:37', NULL, '2023-10-29 11:17:37'),
(1440, 1, 1, 4, 48, 'Kahina Monjuri', '10', '01734774082', '', 'Chorpara govt.primary.school, P.O: Kazipur, Code: 6710, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-29 11:24:49', NULL, '2023-10-29 11:24:49'),
(1441, 1, 1, 4, 48, 'Md. Ziaul Haque', '10', '01747189695', '', 'Alompur Poshchimpara govt.primary. school, P.O: Kazipur, Code: 6710, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-29 11:33:17', NULL, '2023-10-29 11:33:17'),
(1442, 1, 1, 4, 48, 'Razia Sultana', '10', '01737417367', '', 'Dilduaria Betgari govt.primary.school, P.O: Purbo Betgari, Code:6710, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-29 11:38:09', NULL, '2023-10-29 11:38:09'),
(1443, 1, 1, 4, 48, 'Md. Emanul Hasan', '10', '01713586195', '', 'Chor Shardaho govt.primary.school, P.O: Shalgram Kumaria Bari, Code: 2055, Upo: Kazipur, Dis: Shiraj', 'School', 1, 0, 'Active', 47, '2023-10-29 11:43:57', NULL, '2023-10-29 11:43:57'),
(1444, 1, 1, 4, 43, 'নান্নু উদ্দিন', '10', '01739-619425', '', 'উপঃবেড়া, জেলাঃ পাবনা', '৯ নং কাজী শরীফপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-30 03:36:02', NULL, '2023-10-30 03:36:02'),
(1445, 1, 1, 4, 49, ' মহিন খান', '10', ' 01715425115', '', ' পাশাপুর সরকারি প্রাথমিক বিদ্যালয়  মুদাফরগঞ্জ, লাকসাম, কুমিল্লা', '', 1, 0, 'Active', 16, '2023-10-30 03:41:45', NULL, '2023-10-30 03:41:45'),
(1446, 1, 1, 4, 49, ' সায়েদ মনিরুজামান মুন', '10', ' 01726340281', '', 'পাথরঘাটা , বরগুনা উপজেলা প্রশাসন বিদ্যানিকেতন ', '', 1, 0, 'Active', 16, '2023-10-30 04:13:12', NULL, '2023-10-30 04:13:12'),
(1447, 1, 1, 4, 42, 'shekendar ali osmani', '10', '01916623737', '', 'mymensing', 'head teacher', 1, 0, 'Active', 42, '2023-10-30 04:45:12', NULL, '2023-10-30 04:45:12'),
(1448, 1, 1, 4, 42, 'shekendar ali osmani', '10', '01916623737', '', 'mymensing', 'head teacher', 1, 0, 'Active', 42, '2023-10-30 04:45:12', NULL, '2023-10-30 04:45:12'),
(1449, 1, 1, 4, 42, 'khokon mia', '10', '01727896331', '', 'kolmakanda, netrokona', 'লাইবেরিয়ান', 1, 0, 'Active', 42, '2023-10-30 05:04:18', NULL, '2023-10-30 05:04:18'),
(1450, 1, 1, 4, 46, 'মাহমুদা মেরাজ ', '10', '01712365797', '', 'ঠিকানা- কুলিয়ারচর, কিশোরগঞ্জ ', 'কান্দিগ্রাম সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-30 05:40:28', NULL, '2023-10-30 05:40:28'),
(1451, 1, 1, 4, 46, 'করিমুন নেছা ', '10', '01712873812', '', 'ঠিকানা-  ভৈরব ,কিশোরগঞ্জ', 'বিদ্যালয় -কালিপুর উত্তরপাড়া সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-30 05:43:36', NULL, '2023-10-30 05:43:36'),
(1452, 1, 1, 4, 46, 'সাইদুর রহমান ', '10', '01710686778', '', 'ঠিকানাঃ ছালেনামা, শিবচর , মাদারিপুর ', 'বিদ্যালয় - ৫ং ছলেনামা সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-30 06:16:16', NULL, '2023-10-30 06:16:16'),
(1453, 1, 1, 4, 45, 'Nadim Hosen', '10', '01725091919', '', 'Upajela- Gaibandha Sadar, District- Gaibandha', 'School: Biramer Vita Government Primary School', 1, 0, 'Active', 45, '2023-10-30 06:58:37', NULL, '2023-10-30 06:58:37'),
(1454, 1, 1, 4, 45, 'New Puthighar Library', '10', '01684295917', '', 'Shrimongol, Moulvibazar', 'New Puthighar Library', 1, 0, 'Active', 45, '2023-10-30 07:13:25', NULL, '2023-10-30 07:13:25'),
(1455, 1, 1, 4, 40, 'জহির বুক ডিপো ', '10', '01847907075', '', 'জহির বুক ডিপো', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-10-30 07:36:55', NULL, '2023-10-30 07:36:55'),
(1456, 1, 1, 4, 44, 'Baby Monoyara Sultana', '10', '01743941930', '', 'Post Office: Rajarampur, Code: 6302, Upajela: Fulbari, District: Dinaspur', 'School : Aladipur government primary school', 1, 0, 'Active', 44, '2023-10-30 07:44:32', NULL, '2023-10-30 07:44:32'),
(1457, 1, 1, 4, 48, 'Dipti Rani', '10', '01732529178', '', 'Shinghoragi Uttor govt.primary.school, P.O: Elashin, Code: 1913, Upo:Delduar, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-30 08:37:33', NULL, '2023-10-30 08:37:33'),
(1458, 1, 1, 4, 42, 'shirin sultana', '10', '01716750927', '', 'mirpur, kustia', 'head teacher', 1, 0, 'Active', 42, '2023-10-30 08:47:56', NULL, '2023-10-30 08:47:56'),
(1459, 1, 1, 4, 43, 'জামালুর নূর', '10', '01716-784050', '', 'উপঃ লালপুর, জেলাঃ নাটোর', 'মির্জাপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-30 09:05:43', NULL, '2023-10-30 09:05:43'),
(1460, 1, 1, 4, 42, 'আতিয়া বেগম', '10', '01721291459', '', 'ঠিকানা- পুর্বধলা,নেত্রকনা', 'বিদ্যালয়- কালিহর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 42, '2023-10-30 09:19:51', NULL, '2023-10-30 09:19:51'),
(1461, 1, 1, 4, 45, 'Moklechar Rahman Milon', '10', '01717927361', '', 'Upajela- Polashbari, District- Gaibandha', '', 1, 0, 'Active', 45, '2023-10-30 09:20:08', NULL, '2023-10-30 09:20:08'),
(1462, 1, 1, 4, 42, 'shirin sultana', '10', '01716750927', '', 'mirpur, kustia ,post office: mirpur, code: 7030', 'head teacher', 1, 0, 'Active', 42, '2023-10-30 10:30:49', NULL, '2023-10-30 10:30:49'),
(1463, 1, 1, 4, 47, 'মোঃ শামসুল আলম ', '10', '01729472249', '', 'জেলাঃসুনামগঞ্জ ,উপজেলাঃ জামালগঞ্জ  ,পোস্ট ;সাচনাবাজার কোড ৩০২০', '৬৯ নং ইনাতনাগর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-30 11:11:37', NULL, '2023-10-30 11:11:37'),
(1464, 1, 1, 4, 47, 'লায়লা মাহমুদা', '10', '01712474252', '', 'জেলাঃ নারায়ণগঞ্জ ,উপজেলা ,চাসারা, গাবতলি', '৭১ নং উত্তর মাসদাইর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-30 11:20:48', NULL, '2023-10-30 11:20:48'),
(1465, 1, 1, 4, 47, 'মাহমুদুর ইসলাম', '10', '01515201800', '', 'জেলাঃ গাজিপুর , উপজেলা , কালিগঞ্জ , ইউনিয়ন ,জামালপুর পোস্ট কলাপাটুয়া ,কোডঃ১৬১৩', 'মেহেন্দিপুর  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-30 11:40:56', NULL, '2023-10-30 11:40:56'),
(1466, 1, 1, 4, 44, 'Saif Uddin Mohammad Ajim ', '10', '01818552706', '', 'Post Office: Jot pukuriya Bazar, Code: 4386, Upajela:satkaniya , District: Chotttagong', 'School : Shon khola  government primary school', 1, 0, 'Active', 44, '2023-10-31 03:55:51', NULL, '2023-10-31 03:55:51'),
(1467, 1, 1, 4, 49, 'তাহমিনা আখতার', '10', '01915221979', '', 'কলাবাগান ঢাকা', '', 1, 0, 'Active', 16, '2023-10-31 04:05:01', NULL, '2023-10-31 04:05:01'),
(1468, 1, 1, 4, 49, 'Ajay Kumar Dey', '10', ' 01715928030', '', 'সিলেট, কদমতলি,কুরিয়ার দক্ষিণ ন্যাশনাল ব্যাংকের পাশে  অসীম লাইব্রেরী & স্টেশনারি  Momunnesha Complex ', '', 1, 0, 'Active', 16, '2023-10-31 04:18:17', NULL, '2023-10-31 04:18:17'),
(1469, 1, 1, 4, 41, 'মোঃ বেলায়েত হোসেন ', '10', '01717822850', '', 'সালথা , ফরিদপুর ', '৪০ নং নারানদিয়া সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-10-31 04:42:12', NULL, '2023-10-31 04:42:12'),
(1470, 1, 1, 4, 43, 'শারমীন সুলতানা', '10', '01718-506766', '', 'ডাকঘরঃছাতনী, পোস্টকোডঃ ৬৪০০   উপজেলাঃনাটোর সদর, জেলাঃ নাটোর', 'চন্দ্রকলা হরিকালিপাড়া সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-31 04:58:30', NULL, '2023-10-31 04:58:30'),
(1471, 1, 1, 4, 46, 'মুজিবুল হুদা', '10', '01636688303', '', 'জেলা:-  কিশোরগঞ্জ  ঠিকানা :- কিশোরগঞ্জ সদর ', '   বিসমিল্লাহ পেপার হাউস লাইব্রেরি', 1, 0, 'Active', 46, '2023-10-31 05:28:39', NULL, '2023-10-31 05:28:39'),
(1472, 1, 1, 4, 41, 'রতন কুমার সিকদার ', '10', '01724238877', '', 'ইন্দুরকানি, পিরোজপুর ।', 'উওর কলারন সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-10-31 05:58:43', NULL, '2023-10-31 05:58:43'),
(1473, 1, 1, 4, 45, 'Md. Eliyas', '10', '01717687952', '', 'Post Office- Pothanikoi , Code- 4376, upajela- Anoyara, District- Chittagong', 'School: Gujra Tishri Government Primary School', 1, 0, 'Active', 45, '2023-10-31 06:55:33', NULL, '2023-10-31 06:55:33'),
(1474, 1, 1, 4, 43, 'শহিদুল্লাহ', '10', '01715-834600', '', 'ডাকঘরঃ আক্কেলপুর, কোডঃ ৬৩২০    উপজেলাঃগোমস্তাপুর, জেলাঃচাপাইনবাবগঞ্জ', 'দুবইল সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-31 07:44:58', NULL, '2023-10-31 07:44:58'),
(1475, 1, 1, 4, 46, 'মো আবুল বাসার ', '10', '01719192477', '', 'ঠিকানা- নেত্রকোনা, কলমাকান্দা', 'বিদ্যালয় - পাচপাড়া সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-31 08:07:20', NULL, '2023-10-31 08:07:20'),
(1476, 1, 1, 4, 49, 'Chaitaly Das', '10', '01953161745', '', ' Madhabpasha, Babugonj, Barishal', '', 1, 0, 'Active', 16, '2023-10-31 09:04:13', NULL, '2023-10-31 09:04:13'),
(1477, 1, 1, 4, 48, 'Mukul Kumar Nondi', '10', '01710850488', '', '72 no, Horidash kati Balika govt.primary.school, P.O: Horidhali, Code: 9280, Upo: Paikgacha, Dis: Kh', 'School', 1, 0, 'Active', 47, '2023-10-31 09:30:56', NULL, '2023-10-31 09:30:56'),
(1478, 1, 1, 4, 48, 'Rafikul Islam', '10', '01710248939', '', 'Moniramjot Horodeb govt.primary.school, P.O: Tepukuria, Code: 5010, Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-10-31 09:38:38', NULL, '2023-10-31 09:38:38'),
(1479, 1, 1, 4, 48, 'Mostafizur Rahman', '10', '01712693872', '', 'Khayerpara govt.primary.school, Upo: Ghatail, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-10-31 09:43:49', NULL, '2023-10-31 09:43:49'),
(1480, 1, 1, 4, 44, 'Mohammad Abdul Motin ', '10', '01722736802', '', 'Post Office: Serpur, Code: 5840, Upajela: Serpur, District: Bogura', 'School : Khondokar Tola government primary school', 1, 0, 'Active', 44, '2023-10-31 09:49:24', NULL, '2023-10-31 09:49:24'),
(1481, 1, 1, 4, 46, 'ফেরদোসী আক্তার ', '10', '01962166377', '', 'ঠিকানা-দাউদকান্দি ,কুমিল্লা , post office - নেয়াইর বাজার ', 'বিদ্যালয় - দোলতপুর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-10-31 09:51:26', NULL, '2023-10-31 09:51:26'),
(1482, 1, 1, 4, 48, 'Ummul Hayat Mosa: Jahida Monjuri', '10', '01732325624', '', 'Purbo Khukshia govt.primary.school, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-10-31 09:54:32', NULL, '2023-10-31 09:54:32'),
(1483, 1, 1, 4, 48, 'Harunur Rashid', '10', '01708448985', '', 'kushakhali govt.primary.school, Upo: Laxmipur Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-10-31 10:03:25', NULL, '2023-10-31 10:03:25'),
(1485, 1, 1, 4, 48, 'Hanif Mia', '10', '01863938621', '', 'Ramkrishnopur govt.primary.school, Upo: Laxmipur Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-10-31 10:13:40', NULL, '2023-10-31 10:13:40'),
(1488, 1, 1, 4, 48, 'Nobo Kumar Rai', '10', '01716717655', '', 'Borosholoi govt.primary.school, Upo: Magura Sadar, Dis: Magura', 'School', 1, 0, 'Active', 47, '2023-10-31 10:33:28', NULL, '2023-10-31 10:33:28'),
(1489, 1, 1, 4, 44, 'Nargis Akter', '10', '01721179606', '', ' Upajela: Bogura Sadar, District: Bogura', 'School: Nungola Government Primary School', 1, 0, 'Active', 44, '2023-10-31 10:34:20', NULL, '2023-10-31 10:34:20'),
(1490, 1, 1, 4, 46, 'মো রবিউল করিম', '10', '01718268427', '', 'ঠিকানাঃ  গেন্দা ,সাভার ,ঢাকা ', 'সভাপতি', 1, 0, 'Active', 46, '2023-10-31 10:53:43', NULL, '2023-10-31 10:53:43');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1491, 1, 1, 4, 47, 'মোঃ শাহজাহান কবির ', '10', '01728113413--', '', 'জেলাঃ সুনামগঞ্জ ,উপজেলাঃ ধ্মপাশা', 'ধ্মপাশা ১নং মডেল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-31 10:55:36', NULL, '2023-10-31 10:55:36'),
(1492, 1, 1, 4, 47, 'নিয়তি রানী তালুকদার', '10', '01724401445', '', 'জেলাঃ সুনামগঞ্জ ,উপজেলাঃ ধ্মপাশা ,', 'লংকা পাথারিয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-31 11:05:03', NULL, '2023-10-31 11:05:03'),
(1493, 1, 1, 4, 47, 'মোঃ আব্দুর্ রহমান', '10', '01710049442', '', 'জেলাঃ কুড়িগ্রাম ,উপজেলাঃ নাগেশ্বরী ,ইউনিয়নঃ নেওয়াশি', 'গাগলা বালিকা সরকারি প্রাথমিক  বিদ্যালয়', 1, 0, 'Active', 48, '2023-10-31 11:15:04', NULL, '2023-10-31 11:15:04'),
(1494, 1, 1, 4, 47, ' এ এম তাজবির রহমান ', '10', '01765235296', '', 'জেলাঃ কুড়িগ্রাম ,উপজেলাঃ রাজারহাট ', 'জেলা শিক্ষা  অফিসার', 1, 0, 'Active', 48, '2023-10-31 11:24:51', NULL, '2023-10-31 11:24:51'),
(1495, 1, 1, 4, 43, ' হাফিজুর রহমান', '10', '01701793353', '', 'জয়পুরহাট সদর, জেলাঃ জয়পুরহাট', 'পশ্চিম সুন্দরপুর সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-10-31 13:23:45', NULL, '2023-10-31 13:23:45'),
(1496, 1, 1, 4, 45, 'Md. Arif Hosain', '10', '01816279624', '', 'Post office- Munkichor, Code-4390, Upajela- Bashkhali, District-Chittagong', 'School: Munkichor Government Primary School', 1, 0, 'Active', 45, '2023-11-01 03:51:39', NULL, '2023-11-01 03:51:39'),
(1497, 1, 1, 4, 45, 'Hok Store', '10', '01715252295', '', 'Post office- Bagmara Bazar, Code-3570, Upajela- Lalmai, District- Comilla', 'Lalmai, Comilla', 1, 0, 'Active', 45, '2023-11-01 04:04:50', NULL, '2023-11-01 04:04:50'),
(1498, 1, 1, 4, 42, 'aminur rahman', '10', '01915421344', '', 'durgapur, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-01 04:08:36', NULL, '2023-11-01 04:08:36'),
(1499, 1, 1, 4, 42, 'aminur rahman', '10', '01915421344', '', 'durgapur, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-01 04:08:36', NULL, '2023-11-01 04:08:36'),
(1500, 1, 1, 4, 46, 'মো কাউসার মিয়া ', '10', '01715009524', '', 'ঠিকানা -শিবচর শিক্ষা অফিস , শিবচর , মাদারিপুর', 'বিদ্যালয় - খাড়াকান্দি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-01 04:10:05', NULL, '2023-11-01 04:10:05'),
(1501, 1, 1, 4, 40, 'মো আবুল কালাম', '10', '01816058960', '', 'কক্সবাজার সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-01 04:14:28', NULL, '2023-11-01 04:14:28'),
(1502, 1, 1, 4, 46, 'তপন সরকার ', '10', '01712442870', '', 'ঠিকানা-বাংগালপাড়া, অষ্টগ্রাম , কিশোরগঞ্জ ', 'বিদ্যালয়ঃ বাংগালপাড়া সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-01 04:23:17', NULL, '2023-11-01 04:23:17'),
(1503, 1, 1, 4, 44, 'Golam Mainuddin ', '10', '01782797885', '', 'Post : Sandip, Coad-4300,  Upajela: Sondip, District: Chittagong', 'School : Sondip government primary school', 1, 0, 'Active', 44, '2023-11-01 04:26:31', 1, '2023-11-01 04:46:24'),
(1504, 1, 1, 4, 40, 'নুরে আলম', '10', '01916659667 ', '', 'শেরপুর সদর', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-01 04:33:42', NULL, '2023-11-01 04:33:42'),
(1505, 1, 1, 4, 42, 'aminur rahman', '10', '01915421344', '', 'durgapur, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-01 04:36:42', NULL, '2023-11-01 04:36:42'),
(1506, 1, 1, 4, 44, 'Shiuli Roy', '10', '01818682408', '', 'Post Office: Temohani, Code: 4324, Upajela: Mirsorai, District: Chittagong', 'School: Tetiya Navatara Government Primary School', 1, 0, 'Active', 44, '2023-11-01 04:53:42', NULL, '2023-11-01 04:53:42'),
(1507, 1, 1, 4, 42, 'shima chokroborti', '10', '01736417043', '', 'purbodhola, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-01 05:13:16', NULL, '2023-11-01 05:13:16'),
(1508, 1, 1, 4, 40, 'কানু রাম রায়', '10', '01724675604', '', 'স্কুলঃমৌজা শৈলমারী সঃপ্রাঃবি,পোস্টঃ কইমারী-৫৩৩০,উপ,জলঢাকা,জেলা-নীলফামারী', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-01 05:15:10', NULL, '2023-11-01 05:15:10'),
(1509, 1, 1, 4, 46, 'মো আইয়ুব আলী', '10', '01718694154', '', 'ঠিকানা - কাউলাকান্দি পুরাতন ফেরিঘাট,শিবচর,মাদারিপুর', 'বিদ্যালয় - ১৭১ নং  দঃ চরজানাজাত সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-01 05:42:55', NULL, '2023-11-01 05:42:55'),
(1510, 1, 1, 4, 46, 'মো খাইরুল ইসলাম ', '10', '01647181955', '', 'ঠিকানা - শিবচর , মাদারিপুর', 'বিদ্যালয় - ১৩৮নং চর বাচামারা ইমান উদ্দিন সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-01 06:16:37', NULL, '2023-11-01 06:16:37'),
(1511, 1, 1, 4, 41, 'আফরোজা খানম ', '10', '01817451401', '', 'বাবুগন্জ , বরিশাল । ', '১১৫ নং রাজকর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-01 08:31:57', NULL, '2023-11-01 08:31:57'),
(1512, 1, 1, 4, 41, 'মোঃ শাখয়াৎ হোসেন ', '10', '01716609545', '', 'মুলাদি ,বরিশাল ।', '৮৭নং উওর তেরচর সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-11-01 08:38:46', NULL, '2023-11-01 08:38:46'),
(1513, 1, 1, 4, 43, 'শিবলী খাতুন', '10', '01722127444', '', 'উপঃ কালীগঞ্জ      জেলাঃঝিনাইদহ', 'পারখিরদা সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 41, '2023-11-01 09:31:31', NULL, '2023-11-01 09:31:31'),
(1514, 1, 1, 4, 45, 'Ferdowsi Aktar', '10', '01962166377', '', 'Post Office- Nayair Bazar, Code-3541, upajela- Daudkandi, District- Comilla', 'School: Daulatpur Government Primary School', 1, 0, 'Active', 45, '2023-11-01 09:36:32', NULL, '2023-11-01 09:36:32'),
(1515, 1, 1, 4, 47, 'প্রীতি প্রভা  ভৌমিক ', '10', '01556540678', '', 'জেলা ,খাগড়াছড়ি,উপজেলাঃ, লক্ষ্মীছড়ি ,পোস্টঃ লক্ষ্মীছরি ,কোড,৪৪৭০', 'দেওয়ানপাড়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-11-01 09:44:16', 1, '2023-11-01 09:56:17'),
(1516, 1, 1, 4, 48, 'Md. Kamrul Hasan', '10', '01777029183', '', '59 no, Mohimapur govt.primary school, P.O: Khashrajbari, Code: 6710, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-01 10:17:48', NULL, '2023-11-01 10:17:48'),
(1517, 1, 1, 4, 48, 'Afroza Sultana', '10', '01727988438', '', 'Udoykrishnopur govt.primary school, Upo: Kamarkhondo, Dis: shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-01 10:29:21', NULL, '2023-11-01 10:29:21'),
(1518, 1, 1, 4, 49, 'মাওঃ কামাল উদ্দিন', '10', '01716221079', '', 'নোয়াগাঁও আব্দুল জব্বার সরকারি প্রাথমিক বিদ্যালয়। উপজেলা ঃ ছাতক জেলা ঃ সুনামগঞ্জ বিভাগ সিলেট গোবিন্', '', 1, 0, 'Active', 16, '2023-11-02 03:26:48', NULL, '2023-11-02 03:26:48'),
(1519, 1, 1, 4, 49, 'মিজানুর রহমান', '10', '01712966306', '', 'জিন্দাবাজার লামাবাজার সিলেট সদর', '', 1, 0, 'Active', 16, '2023-11-02 03:52:43', NULL, '2023-11-02 03:52:43'),
(1520, 1, 1, 4, 42, 'laila iasmin', '10', '01718577471', '', 'শিমুলিয়া সরকারী প্রাথমিক বিদ্যালয়, চারঘাট, রাজশাহী', 'শিমুলিয়া সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 42, '2023-11-02 05:32:11', 1, '2023-11-02 06:56:16'),
(1521, 1, 1, 4, 41, 'মোঃ ফকর উদ্দিন ', '10', '01725780984', '', 'মুলাদি ,বরিশাল ।', '৭নং চর আলিমাবাদ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-02 05:34:37', NULL, '2023-11-02 05:34:37'),
(1522, 1, 1, 4, 44, 'A.H .M Sirajul lslam', '10', '01717051378', '', 'Post Office: Guciya, Code: 5810, Upajela: SHivgonj, District: Bagura', 'School: Majpara Government Primary School', 1, 0, 'Active', 44, '2023-11-02 05:56:07', NULL, '2023-11-02 05:56:07'),
(1523, 1, 1, 4, 44, 'Sahed', '10', '01831744228', '', 'Post Office: Satkania, Code: 4386, Upajela: Satkania, District: Chittagong', 'School : B.H.SI Shushu mongol government primary school', 1, 0, 'Active', 44, '2023-11-02 05:59:18', NULL, '2023-11-02 05:59:18'),
(1524, 1, 1, 4, 40, ' সিদ্দিকিয়া লাইব্রেরী', '10', '01919542385', '', 'লক্ষিপুর সদর ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-02 06:01:29', NULL, '2023-11-02 06:01:29'),
(1525, 1, 1, 4, 45, 'Korimunnesa Begum', '10', '01828729193', '', 'Post office- Sadhonpur, Code- 4393, upajela- Bashkhali-, District- Chittagong', '', 1, 0, 'Active', 45, '2023-11-02 06:44:11', NULL, '2023-11-02 06:44:11'),
(1526, 1, 1, 4, 45, 'Biplob Bisshas', '10', '01915518249', '', 'Post Office- Mirjapur , code- 7500, Upajela- Norail Sadar, District- Norail', 'School: Mirjapur Sahidur Rahman  Government Primary School', 1, 0, 'Active', 45, '2023-11-02 06:50:45', NULL, '2023-11-02 06:50:45'),
(1527, 1, 1, 4, 45, 'Sufiya Khatun', '10', '01819517781', '', ' Dhormopur, Comilla', '', 1, 0, 'Active', 45, '2023-11-02 07:55:06', NULL, '2023-11-02 07:55:06'),
(1528, 1, 1, 4, 40, 'মোঃমোশারফ হোসেন', '10', '01734 811633', '', '২৭ নং খুড়িয়াখালি সপ্রাবি,শরোনখোলা,বাগেরহাট', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-02 08:16:13', NULL, '2023-11-02 08:16:13'),
(1529, 1, 1, 4, 40, 'বিনয় কান্তি সরকার', '10', '01720350929', '', 'ময়মনসিং,সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-02 08:32:02', NULL, '2023-11-02 08:32:02'),
(1530, 1, 1, 4, 42, 'afsari begum', '10', '', '', '', 'গহালা', 1, 0, 'Active', 42, '2023-11-02 08:48:45', NULL, '2023-11-02 08:48:45'),
(1531, 1, 1, 4, 42, 'মংছিংঅং', '10', '০১৫৫৬৬১০১৪৯', '', 'বান্দরবন, রংছরি', 'কান্তারমুক সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 42, '2023-11-02 08:53:17', NULL, '2023-11-02 08:53:17'),
(1532, 1, 1, 4, 49, 'Sadia islam', '10', '01787239573', '', 'District: Dhaka  Subdistrict:Savar Union : tetuljora , Hemayetpur Ward no : 5 no ward , joynabari ro', '', 1, 0, 'Active', 16, '2023-11-02 09:08:11', NULL, '2023-11-02 09:08:11'),
(1533, 1, 1, 4, 42, 'মংছিংঅং', '10', '০১৫৫৬৬১০১৪৯', '', 'রংছরি, বান্দরবান', 'কান্তারমুক সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 42, '2023-11-02 09:09:31', NULL, '2023-11-02 09:09:31'),
(1534, 1, 1, 4, 42, 'মংছিংঅং', '10', '01556610149', '', 'রংছরি, বান্দরবান', 'কান্তারমুক সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 42, '2023-11-02 09:13:41', NULL, '2023-11-02 09:13:41'),
(1535, 1, 1, 4, 42, 'মংছিংঅং', '10', '০১৫৫৬৬১০১৪৯', '', 'রংছরি, বান্দরবান', 'কান্তারমুক সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 42, '2023-11-02 09:25:47', NULL, '2023-11-02 09:25:47'),
(1536, 1, 1, 4, 42, 'আফসারি খানম', '10', '01720253601', '', 'গহালাকান্দা সরকারি প্রাথমিক বিদ্যালয়, পূর্বধলা,নেত্রকোনা', 'গহালাকান্দা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 42, '2023-11-02 09:34:47', NULL, '2023-11-02 09:34:47'),
(1537, 1, 1, 4, 46, 'আফসরী খানম ', '10', '01720253601', '', 'ঠিকানা-পুর্বধলা, নেত্রকনা ', 'বিদ্যালয়- গোহালকান্দা সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 42, '2023-11-02 09:41:00', NULL, '2023-11-02 09:41:00'),
(1538, 1, 1, 4, 46, 'ফজলে রাব্বী ', '10', '01716071452', '', 'ঠিকানা- পত্নীতলা, নওগা ', 'বিদ্যালয় - আমন্ত সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 42, '2023-11-02 09:45:50', NULL, '2023-11-02 09:45:50'),
(1539, 1, 1, 4, 49, 'মুহাম্মাদ  জাহেদুল ইসলাম ', '10', '01812428372', '', 'কক্সবাজার সদর ', '', 1, 0, 'Active', 16, '2023-11-02 09:54:43', NULL, '2023-11-02 09:54:43'),
(1540, 1, 1, 4, 48, 'Md. Abul Hashem', '10', '01732831112', '', 'Boro Hamidpur govt.primary.school, P.O: Ebadatnogor, Code: 1950, Upo: Shakhipur, Dis:Tangail,', 'School', 1, 0, 'Active', 47, '2023-11-02 10:44:49', NULL, '2023-11-02 10:44:49'),
(1541, 1, 1, 4, 49, 'Dr. Md. Arifur Rahman', '10', '01312841365', '', 'Uchi, 306/24 Amirabad Housing Masakanda, Dhaka Road, Mymensingh-2200 Mymensingh Mymensingh - Town Ch', '', 1, 0, 'Active', 16, '2023-11-04 03:56:06', NULL, '2023-11-04 03:56:06'),
(1542, 1, 1, 4, 49, 'Chamily akter', '10', '01749711058', '', 'নওগাঁ উপজেলা রানিনগর TTC training Center', '', 1, 0, 'Active', 16, '2023-11-04 04:39:37', NULL, '2023-11-04 04:39:37'),
(1543, 1, 1, 4, 40, 'প্রভীর রঞ্জন ভৌমিক ', '10', '01673966037', '', 'নোয়াখালী, চৌমুহনী ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-04 04:52:45', NULL, '2023-11-04 04:52:45'),
(1544, 1, 1, 4, 41, 'আঃ মালেক ', '10', '01715613889', '', 'মুলাদি ,বরিশাল ।', '২৩ নং ভেদুরিয়াচর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-04 05:21:11', NULL, '2023-11-04 05:21:11'),
(1545, 1, 1, 4, 41, 'মোঃ মাহামুদুল হাসান ', '10', '01724810775', '', 'মুলাদি ,বরিশাল ।', '৪নং চিঠিরচর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-04 05:36:14', NULL, '2023-11-04 05:36:14'),
(1546, 1, 1, 4, 46, 'শাহানা আক্তার রিনা', '10', '01911326894', '', 'বিদ্যালয়- ৫৩ং চরগাছারিয়া সরকারি প্রাথমিক বিদ্যালয়   ,ঠিকানা- শিবচর, মাদারিপুর ', 'বিদ্যালয়- ৫৩ং চরগাছারিয়া সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-04 05:57:28', NULL, '2023-11-04 05:57:28'),
(1547, 1, 1, 4, 49, 'সৌরভ কান্তি দাস', '10', '01703286037', '', 'সিলেট, সদর, জেলা:সিলেট  থানা:জালালাবাদ, মদিনা মার্কেট,পনিটুলা (পল্লবী আবাসিক এলাকা)  বাসা নং-পল্লবী-', '', 1, 0, 'Active', 16, '2023-11-04 07:02:03', NULL, '2023-11-04 07:02:03'),
(1548, 1, 1, 4, 40, 'মাগুরা পেপার হাউজ', '10', '01716506178', '', 'মাগুরা,সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-04 07:58:58', NULL, '2023-11-04 07:58:58'),
(1549, 1, 1, 4, 48, 'Md. Abdul Malek', '10', '01720350706', '', 'Atiapara govt.primary.school, P.O: Patharpur, Code: 1950, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-04 11:15:53', NULL, '2023-11-04 11:15:53'),
(1550, 1, 1, 4, 48, 'Abul Hashem', '10', '01726566600', '', 'Kalmegha Maishashuri.govt.primary.school, P.O: Kalmegha via Valuka, Code: 1950, Upo: Shakipur, Dis: ', 'School', 1, 0, 'Active', 47, '2023-11-04 11:20:23', NULL, '2023-11-04 11:20:23'),
(1551, 1, 1, 4, 47, '  আনার কলি', '10', '01736050599', '', 'শরিফপুর পকেট সঃ প্রাঃ বিঃ জেলাঃসুনামগঞ্জ উপজেলাঃজামালগঞ্জ ,নতুন পাড়া  কৃষ্ণ তলা', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-04 11:37:11', NULL, '2023-11-04 11:37:11'),
(1552, 1, 1, 4, 48, 'Md.Nurul Islam', '10', '01727474250', '', 'Shurirchala govt.primary.school, P.O: Ebadatnagor, Code: 1950, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-04 11:49:21', NULL, '2023-11-04 11:49:21'),
(1553, 1, 1, 4, 42, 'khokon mia', '10', '01727896331', '', 'bismillah liaberary, kolmakanda, netrokona', 'লাইবেরিয়ান', 1, 0, 'Active', 42, '2023-11-05 03:42:41', NULL, '2023-11-05 03:42:41'),
(1554, 1, 1, 4, 42, 'Tofajjol hossain', '10', '01724595614', '', 'Tepukuria govt primary school, potnitola, Nowga', 'head teacher', 1, 0, 'Active', 42, '2023-11-05 03:48:05', NULL, '2023-11-05 03:48:05'),
(1555, 1, 1, 4, 40, 'মোসা নাসিমা আক্তার ', '10', ' 01715548221', '', 'ফকিরহাট,বেতাগা বাজার (বাগেরহাট)', '(প্রধান শিক্ষিকা)', 1, 0, 'Active', 38, '2023-11-05 03:50:52', NULL, '2023-11-05 03:50:52'),
(1556, 1, 1, 4, 49, 'জুয়েল মাষ্টার ', '10', '01718643711', '', 'মাওনা বাজার, শ্রীপুর,গাজীপুর। ', '', 1, 0, 'Active', 16, '2023-11-05 03:56:10', NULL, '2023-11-05 03:56:10'),
(1557, 1, 1, 4, 40, 'মোসা নাসিমা আক্তার ', '10', '01715548221', '', 'স্কুলঃ ৫৮ নং কালিবাড়ি সঃপ্রাঃবি,পোস্টঃবেতাগা-৯৩৭০,উপঃফকিরহাট,জেলাঃবাগেরহাট', '(প্রধান শিক্ষিকা)', 1, 0, 'Active', 38, '2023-11-05 04:03:11', NULL, '2023-11-05 04:03:11'),
(1558, 1, 1, 4, 46, 'মো খাইরুল ইসলাম ', '10', '01740886574', '', 'ঠিকানা - পাংশা ,রাজবাড়ি ', ' সেক্রেট্রারি', 1, 0, 'Active', 46, '2023-11-05 05:42:59', NULL, '2023-11-05 05:42:59'),
(1559, 1, 1, 4, 46, 'মোঃ জোবায়ের মিয়া', '10', '01721262692', '', 'বিদ্যালয় - পুর্ব কাকইর সরকারি প্রাথমিক বিদ্যালয়, ঠিকানা- শিবচর ,মাদারিপুর', 'বিদ্যালয় - পুর্ব কাকইর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-05 06:37:38', 1, '2023-11-06 09:27:55'),
(1560, 1, 1, 4, 48, 'Rabeya Begum', '10', '01738212633', '', '57no, Nawgoz govt.primary.school, P.O: Toriya, Code: 5040, Upo: Atowari, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-11-05 06:46:07', NULL, '2023-11-05 06:46:07'),
(1561, 1, 1, 4, 49, 'ফয়জুন নেছা', '10', ' 01872196242', '', 'খাগড়াছড়ি মানিকছড়ি ডাচ্ বাংলা ব্যাংকের পাশে', '', 1, 0, 'Active', 16, '2023-11-05 06:50:24', NULL, '2023-11-05 06:50:24'),
(1562, 1, 1, 4, 48, 'Md. Abdus Sabur', '10', '01735395781', '', '55no, Narayandoho govt.primary school, P.O: Shahjadpur, Code: 6770, Upo: Shahjadpur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-05 06:51:05', NULL, '2023-11-05 06:51:05'),
(1563, 1, 1, 4, 48, 'Tozammel Hoque', '10', '01764090677', '', 'Polashpur govt primary school, P.O: Meghai, Code: 6710, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-05 06:57:09', NULL, '2023-11-05 06:57:09'),
(1564, 1, 1, 4, 48, 'A.B.M.Mosharraf Hossain', '10', '01718037887', '', 'Matia govt.primary.school, P.O: Borochona, Code: 1984, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-05 07:19:13', NULL, '2023-11-05 07:19:13'),
(1565, 1, 1, 4, 48, 'S.M Julhash Uddin', '10', '01756807050', '', 'Kangalicheyo dokkhinpara govt primary school, P.O: Dariyapur, Code: 1920, Upo: Shakhipur, Dis: Tanga', 'School', 1, 0, 'Active', 47, '2023-11-05 07:26:07', NULL, '2023-11-05 07:26:07'),
(1566, 1, 1, 4, 48, 'Rokhsana Akter', '10', '01725602193', '', 'Chotomousha govt.primary.school, P.O: Shakhipur, Code: 1950, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-05 07:32:31', NULL, '2023-11-05 07:32:31'),
(1567, 1, 1, 4, 48, 'Md. Ashraf Ali', '10', '01771016437', '', 'Gorobari govt.primary.school, P.O: Ebadatnogor, Code: 1950, Upo: Shakhipur, Dis: Tangail ', 'School', 1, 0, 'Active', 47, '2023-11-05 07:36:38', NULL, '2023-11-05 07:36:38'),
(1568, 1, 1, 4, 43, 'আয়েশা খাতুন', '10', '01735-222898', '', 'স্কুলঃ গোপালপুর সরকারী প্রাথমিক বিদ্যালয়, উপঃ পাচবিবি, জেলাঃ জয়পুরহাট', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-05 07:40:56', NULL, '2023-11-05 07:40:56'),
(1569, 1, 1, 4, 45, 'City Library', '10', '01715014589', '', 'Upajela-Foridgong, District- Chadpur', 'Library', 1, 0, 'Active', 45, '2023-11-05 07:42:16', NULL, '2023-11-05 07:42:16'),
(1570, 1, 1, 4, 42, 'utpol kumar', '10', '01712652953', '', 'khalidashkhali govt primary school, bagha, rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-11-05 08:01:09', NULL, '2023-11-05 08:01:09'),
(1571, 1, 1, 4, 45, 'Md. Hasan ', '10', '01716392465', '', 'Post office- Sorol, Code-4391, Upajela- Bashkhali, District-Chittagong', 'School : Uttor Sorol government primary school', 1, 0, 'Active', 45, '2023-11-05 08:24:55', NULL, '2023-11-05 08:24:55'),
(1572, 1, 1, 4, 45, 'Nirmolchondro', '10', '01826998338', '', 'Companigong, Comilla', '', 1, 0, 'Active', 45, '2023-11-05 08:56:36', NULL, '2023-11-05 08:56:36'),
(1573, 1, 1, 4, 44, 'Mohammad Main Uddin', '10', '01876940567', '', 'Upajela: Mirsorai, District: Chittagong', 'School : moddho mita nala  government primary school', 1, 0, 'Active', 45, '2023-11-05 09:04:03', NULL, '2023-11-05 09:04:03'),
(1574, 1, 1, 4, 44, 'Abdullah Main Uddin', '10', '01876940567', '', 'Upajela-mirsorai, District- Chitttagong', 'School : Moddho Mitha nala   government primary school', 1, 0, 'Active', 44, '2023-11-05 09:09:52', NULL, '2023-11-05 09:09:52'),
(1575, 1, 1, 4, 45, 'Lucky Shil', '10', '01815946284', '', 'Post office- Boyalkhali, code-4366, upajela- Boyalkhali, District- Chittagong', 'School: Shripur kali bari  Government Primary School', 1, 0, 'Active', 45, '2023-11-05 09:46:46', NULL, '2023-11-05 09:46:46'),
(1576, 1, 1, 4, 46, 'সংকর চন্দ্র দেবনাথ ', '10', '01718754393', '', 'ঠিকানাঃ- খরমপট্রি ,কিশোরগঞ্জ ', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-11-05 09:52:54', NULL, '2023-11-05 09:52:54'),
(1577, 1, 1, 4, 44, 'Shemol Nondi', '10', '01640514554', '', 'Post Office: Chokbazar, Code: 4203, Upajela: Kotoyali, District: Chittagong', 'School : Gulejar Begum government primary school', 1, 0, 'Active', 44, '2023-11-05 10:08:47', NULL, '2023-11-05 10:08:47'),
(1578, 1, 1, 4, 48, 'Sheuli Jannati', '10', '01779262619', '', 'Kalmegha Maishashuri.govt.primary.school, P.O: Kalmegha via Valuka, Code: 1950, Upo: Shakipur, Dis: ', 'School', 1, 0, 'Active', 47, '2023-11-05 10:10:36', NULL, '2023-11-05 10:10:36'),
(1579, 1, 1, 4, 48, 'Md. Gofur Mia', '10', '01797022790', '', 'Binnakhaira joshiyati govt.primary.school, P.O: Borochona, Code: 1984, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-05 10:18:41', NULL, '2023-11-05 10:18:41'),
(1580, 1, 1, 4, 42, 'shipra pal', '10', '01713560907', '', 'narayonpur govt primary school, kolmakanda, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-05 10:19:22', NULL, '2023-11-05 10:19:22'),
(1581, 1, 1, 4, 48, 'Abul Kalam Azad', '10', '01715372683', '', 'Purbo chotol Baid govt.primary.school, P.O: Korotiapara, Code: 1950, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-05 10:55:40', NULL, '2023-11-05 10:55:40'),
(1582, 1, 1, 4, 48, 'Rabindra Nath Sharker', '10', '01714711294', '', 'Dariapur Uttorpara govt.primary.school, P.O: Dariyapur, Code:1920, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-05 11:00:29', NULL, '2023-11-05 11:00:29'),
(1583, 1, 1, 4, 48, 'D.M.A. Samad', '10', '01748922257', '', 'Hazi Azhar Ali govt.primary. school, P.O: Indarjani, Code: 1983, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-05 11:07:04', NULL, '2023-11-05 11:07:04'),
(1584, 1, 1, 4, 43, 'মমিনুল হক', '10', '01739-101977', '', 'ঠিকানাঃ রাধানগর খানপাড়া সরকারী প্রাথমিক বিদ্যালয়, উপঃ গোমস্তাপুর, জেলাঃ চাপাইনবাবগঞ্জ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-06 03:53:16', NULL, '2023-11-06 03:53:16'),
(1585, 1, 1, 4, 42, 'utpol kumar', '10', '01712652953', '', 'post - bagha, code- 6280. upo jela- bagha,  jela - rajshahi., ', 'head teacher', 1, 0, 'Active', 42, '2023-11-06 04:38:33', NULL, '2023-11-06 04:38:33'),
(1586, 1, 1, 4, 41, 'নাজনীন আক্তার ', '10', '01721772822', '', 'কাউখালি, পিরোজপুর ।', '২ নং মেঘপাল সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-06 05:09:49', NULL, '2023-11-06 05:09:49'),
(1587, 1, 1, 4, 41, 'ভুপাল কৃঞ্চ হালদার ', '10', '01715613956', '', 'কাউখালি, পিরোজপুর ।', '১৭ নং মাগুরা বোর্ড সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-06 05:59:31', NULL, '2023-11-06 05:59:31'),
(1588, 1, 1, 4, 41, 'মোসাঃ খুরশিদা জাহান ', '10', '01767863662', '', 'মুলাদি ,বরিশাল ।', '৮০ নং পশ্চিম টুমচর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-06 06:06:53', NULL, '2023-11-06 06:06:53'),
(1589, 1, 1, 4, 41, 'রাহিমা খাতুন ', '10', '01732865102', '', 'মুলাদি ,বরিশাল ।', '৮৩ নং জনতা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-06 06:23:40', NULL, '2023-11-06 06:23:40'),
(1590, 1, 1, 4, 46, 'জহীরুদ্দিন মো বাবুর', '10', '01798063660, 01731761303', '', 'বিদ্যালয়-দত্তপারা সরকারি প্রাথমিক বিদ্যালয় , জেলা- মাদারিপুর, উপজেলা- শিবচর , গ্রাম - সুজালগর ', 'সহকারি শিক্ষক ', 1, 0, 'Active', 46, '2023-11-06 07:18:43', NULL, '2023-11-06 07:18:43'),
(1591, 1, 1, 4, 42, 'মংছিংঅং', '10', '01556610149', '', 'rongchori, Bandorbon', 'head teacher', 1, 0, 'Active', 42, '2023-11-06 07:30:23', NULL, '2023-11-06 07:30:23'),
(1592, 1, 1, 4, 45, 'Hasan Imam', '10', '01670919342', '', 'Post office- Chandogao Modina Complex , Code- 3517, Upajela- Daudkhandi, District-Comilla', 'School: Chandogao  Government Primary School', 1, 0, 'Active', 45, '2023-11-06 07:46:29', NULL, '2023-11-06 07:46:29'),
(1593, 1, 1, 4, 48, 'Md. Amzad Ali Mia', '10', '01715758582', '', 'Maizbaripara govt.primary.school , P.O: Indarjani, Code: 1983, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-06 09:15:31', NULL, '2023-11-06 09:15:31'),
(1594, 1, 1, 4, 48, 'Md. Amzad Ali Mia', '10', '01715758582', '', 'Maizbaripara govt.primary.school , P.O: Indarjani, Code: 1983, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-06 09:20:08', NULL, '2023-11-06 09:20:08'),
(1595, 1, 1, 4, 44, 'Hamida khatun', '10', '01719790106', '', 'Post Office: Daripara, Code: 5831, Upajela: Sariyakandi, District: Bogura', 'School : godakhali mukti joddha memoriyal  government primary school', 1, 0, 'Active', 44, '2023-11-06 09:20:45', NULL, '2023-11-06 09:20:45'),
(1596, 1, 1, 4, 48, 'D.M Shafikul Islam', '10', '01720079983', '', 'Bhuyaid Vatgora govt.primary.school, P.O: Indarjani, Code:1983, Upo: Shakhipur, Dis', 'School', 1, 0, 'Active', 47, '2023-11-06 09:29:15', NULL, '2023-11-06 09:29:15'),
(1597, 1, 1, 4, 40, 'এ কে এম দেলয়ার হোসেন', '10', '01724704197', '', 'পটুয়াখালি সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-06 10:04:43', NULL, '2023-11-06 10:04:43'),
(1598, 1, 1, 4, 40, 'মোসা জেসমিন খাতুন', '10', '01719125932 ', '', 'পাবনা,সাথিয়া', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-06 10:20:28', NULL, '2023-11-06 10:20:28'),
(1599, 1, 1, 4, 40, 'মোসা জেসমিন খাতুন ', '10', '01719125932', '', 'স্কুলঃবোনোগ্রাম সপ্রাবি,পোস্টঃবোনোগ্রাম-৬৬০০উপঃসাথিয়া,জেলাঃপাবনা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-06 10:28:28', NULL, '2023-11-06 10:28:28'),
(1600, 1, 1, 4, 47, 'মোঃ নজরুল  ইসলাম', '10', '01814900387', '', 'বিদ্যালয়ঃগুদাতলি সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ মানিকছড়ি, জেলাঃখাগড়াছড়ি  পোস্ট ,৪৪৬০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-06 11:03:35', NULL, '2023-11-06 11:03:35'),
(1601, 1, 1, 4, 47, 'মোঃ তারিকুজামান হাসু', '10', '01773958484', '', 'জেলাঃকুড়িগ্রাম, উপজেলাঃ সদর', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-06 11:17:01', NULL, '2023-11-06 11:17:01'),
(1602, 1, 1, 4, 44, 'Nanna', '10', '01774501055', '', 'Upajela:Syedpur,District: Nilphamari', 'Library', 1, 0, 'Active', 44, '2023-11-07 04:06:41', NULL, '2023-11-07 04:06:41'),
(1603, 1, 1, 4, 46, 'Md owes kuruny ahmed bappy ', '10', '01866483024', '', 'Bhakurta, Hemayetpur, Saver, Dhaka-1340', 'manager ', 1, 0, 'Active', 46, '2023-11-07 04:12:40', NULL, '2023-11-07 04:12:40'),
(1604, 1, 1, 4, 49, 'Md Amzadteacher', '10', '01816-842296', '', '৬৫ নং ছনপাড়া সরকারি প্রাথমিক বিদ্যালয়, আড়াইহাজার, নারায়ণগঞ্জ। বান্টি বাজার,পাঁচরুখীতে', '', 1, 0, 'Active', 16, '2023-11-07 04:19:25', NULL, '2023-11-07 04:19:25'),
(1605, 1, 1, 4, 44, 'Forid Uddin', '10', '01774438066', '', 'Upajela- Sonatola, District- Bogura', 'Library', 1, 0, 'Active', 44, '2023-11-07 04:26:32', NULL, '2023-11-07 04:26:32'),
(1606, 1, 1, 4, 41, 'মোঃ মনিরুজ্জামান বেপারি ', '10', '01959795338', '', 'কাউখালি, পিরোজপুর ।', '৫০ নং পঃ জিবগাহ  সরকারি প্রথমিক বিদ্যালয়  ', 1, 0, 'Active', 43, '2023-11-07 04:49:49', NULL, '2023-11-07 04:49:49'),
(1607, 1, 1, 4, 40, ' সপ্না আচার্য (প্রধান শিক্ষিকা)', '10', ' 01720353110 ', '', ' স্কুলের নামঃ বোরহানগঞ্জ সঃপ্রাঃবিঃ,    পোস্টঃ বোরহানগঞ্জ ,পোস্ট কোড ৮৩২০    উপজেলাঃ বোরহানউদ্দিন   ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-07 05:00:59', NULL, '2023-11-07 05:00:59'),
(1608, 1, 1, 4, 46, 'ইমরান করিম ', '10', '01718799525', '', 'বিদ্যালয়- রাউতি সরকারি প্রাথমিক বিদ্যালয়, জেলা- কিশোরগঞ্জ , উপজেলা- তাড়াইল ', 'বিদ্যালয়- রাউতি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-07 05:03:49', NULL, '2023-11-07 05:03:49'),
(1609, 1, 1, 4, 41, 'মোঃ মোবারক হোসেন ', '10', '01750432944', '', 'কাউখালি, পিরোজপুর ।', '৬০ নং দঃ চিড়াপাড়া  কে এম সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-11-07 05:05:32', NULL, '2023-11-07 05:05:32'),
(1610, 1, 1, 4, 41, 'ইন্দ্রজিৎ পাল ', '10', '01706212992', '', 'কাউখালি, পিরোজপুর ।', '৬১ নং দঃ পারসাটুরিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-07 05:15:32', NULL, '2023-11-07 05:15:32'),
(1611, 1, 1, 4, 44, 'onnonto kumar chokrobortri ', '10', '01821287632', '', 'Post Office- Satkaniya, Code-4386,  Upajela-Satkaniya, District- Chitagong', 'School : Sonakaniya Gonik para  government primary school', 1, 0, 'Active', 44, '2023-11-07 05:50:57', NULL, '2023-11-07 05:50:57'),
(1612, 1, 1, 4, 41, 'প্রশান্ত কুমার হালদার ', '10', '01721961262', '', 'মুলাদি ,বরিশাল ।', '৩৬ নং পঃ চরকালেখা সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-11-07 06:21:09', NULL, '2023-11-07 06:21:09'),
(1613, 1, 1, 4, 43, 'আমিনুর রহমান', '10', '01716-535829', '', 'ঠিকানাঃ কল্যাণপুর সরকারী প্রাথমিক বিদ্যালয়, উপঃ বেড়া, জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-07 06:51:45', NULL, '2023-11-07 06:51:45'),
(1614, 1, 1, 4, 41, 'শিরিন আফরোজ ', '10', '01735786842', '', 'মুলাদি ,বরিশাল ।', '৪১ নং দঃ গাছুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-07 07:12:10', NULL, '2023-11-07 07:12:10'),
(1615, 1, 1, 4, 41, 'শিরিন আফরোজ ', '10', '01735786842', '', 'মুলাদি ,বরিশাল ।', '৪১ নং দঃ গাছুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-07 07:12:10', NULL, '2023-11-07 07:12:10'),
(1616, 1, 1, 4, 41, 'লিনা নাজনীন ', '10', '01320854695', '', 'কাউখালি, পিরোজপুর ।', '৬৫ নং গোসনতারা  সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-07 08:22:49', NULL, '2023-11-07 08:22:49'),
(1617, 1, 1, 4, 41, 'লিনা নাজনীন ', '10', '01320854695', '', 'কাউখালি, পিরোজপুর ।', '৬৫ নং গোসনতারা  সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-07 08:22:49', NULL, '2023-11-07 08:22:49'),
(1618, 1, 1, 4, 40, 'সমির পাল', '10', '01869 360870', '', 'ঈদ্গাও, কক্সবাজার', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-07 09:02:17', NULL, '2023-11-07 09:02:17'),
(1619, 1, 1, 4, 40, 'জাহানারা বেগম', '10', '01716623439', '', 'স্কুলঃ৯৫ নং সুলতান আহম্মেদ সঃপ্রাঃবিঃ,পোস্টঃকৈবর্তখালে ,৮০৪০,উপঃরাজাপুর,জেলাঃ ঝালকাঠি ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-07 09:09:55', NULL, '2023-11-07 09:09:55'),
(1620, 1, 1, 4, 49, 'ASI Rupom Chandra Sen', '10', '01984402017', '', 'RAB-4 পাইকপাড়া, মিরপুর ১ ঢাকা', '', 1, 0, 'Active', 16, '2023-11-07 09:16:48', NULL, '2023-11-07 09:16:48'),
(1621, 1, 1, 4, 48, 'Anoarul Islam', '10', '01724677881', '', 'Kathali govt.primary.school, P.O: Toriya, Code: 5040, Upo: Atowari, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-11-07 09:19:28', NULL, '2023-11-07 09:19:28'),
(1622, 1, 1, 4, 48, 'Rukhsanara Begum', '10', '01735317681', '', 'Fulbariyahat Radhanagor govt.primary.school, P.O: Radhanagar, Code: 5040, Upo: Atowari, Dis: Panchag', 'School', 1, 0, 'Active', 47, '2023-11-07 09:25:56', NULL, '2023-11-07 09:25:56'),
(1623, 1, 1, 4, 49, 'নাহিদা ইয়াসমিন', '10', '01687309337', '', 'গ্রাম  বড়বিনাইরচর পোস্ট দুপ্তারা আড়াইহাজার  নারায়ণগঞ্জ', '', 1, 0, 'Active', 16, '2023-11-07 09:31:22', NULL, '2023-11-07 09:31:22'),
(1624, 1, 1, 4, 44, 'Forid Uddin ', '10', '01774438066', '', 'Upajela- Sonatola, District- Bogura', 'Sikkha poribar', 1, 0, 'Active', 44, '2023-11-07 09:32:17', NULL, '2023-11-07 09:32:17'),
(1625, 1, 1, 4, 48, 'Shahina Akter', '10', '01818867491', '', 'Shakhipur Model govt.primary.school, P.O: Shakhipur, Code: 1950, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-07 09:34:03', NULL, '2023-11-07 09:34:03'),
(1626, 1, 1, 4, 44, 'Nanna ', '10', '01774501055', '', 'Upajela- Syedpur, District- Nilphamary', 'Library', 1, 0, 'Active', 44, '2023-11-07 09:35:52', NULL, '2023-11-07 09:35:52'),
(1627, 1, 1, 4, 48, 'Siddikur Rahman', '10', '01718281388', '', 'Futkibari govt.primary.school, P.O: Mareya, Code:5010, Upo: Boda, Dis: Panchagarh ', 'School', 1, 0, 'Active', 47, '2023-11-07 09:39:26', NULL, '2023-11-07 09:39:26'),
(1628, 1, 1, 4, 49, 'Joya Biswas', '10', '0139507938', '', 'নয়াবাড়ী সরকারি প্রাথমিক বিদ্যালয়।গ্রাম:নয়াবাড়ি,ডাকঘর :1821 , উপজেলা:সিংগাইর, জেলা:মানিকগঞ্জ,বিভাগ:ঢা', '', 1, 0, 'Active', 16, '2023-11-07 09:47:06', NULL, '2023-11-07 09:47:06'),
(1629, 1, 1, 4, 48, 'Nurjahan', '10', '01714947796', '', 'Goalgocho govt.primary.school, P.O: Shipaipara, Code: 5030, Upo: Tetulia, Dis: Panchagarh ', 'School', 1, 0, 'Active', 47, '2023-11-07 09:49:06', NULL, '2023-11-07 09:49:06'),
(1630, 1, 1, 4, 48, 'Firoza Akter', '10', '01720180370', '', 'Tikuriyapara govt.primary.school, P.O: Indarjani, Code:1983, Upo: Shakhipur, Dist.: Tangail', 'Tikuriyapara govt. primary school', 1, 0, 'Active', 47, '2023-11-07 09:59:04', 1, '2023-11-07 10:26:41'),
(1631, 1, 1, 4, 49, 'জনতা মডেল একাডেমী', '10', '01965810752', '', 'ধামরাই , জেলা ঢাকা', '', 1, 0, 'Active', 16, '2023-11-07 09:59:08', NULL, '2023-11-07 09:59:08'),
(1632, 1, 1, 4, 41, 'সুনীল কুমার বড়াল', '10', '01724891456', '', 'কাউখালি, পিরোজপুর ।', '৫১ নং মঃ গোয়ালতা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-07 10:21:27', NULL, '2023-11-07 10:21:27'),
(1633, 1, 1, 4, 47, 'আনোয়ার হোসেন', '10', '01553125668', '', 'জেলা ; খাগড়াছড়ি, উপজেলা ;সদর ', 'শুশান টিলা সরকারি প্রথামিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-11-07 10:27:35', NULL, '2023-11-07 10:27:35'),
(1634, 1, 1, 4, 47, 'মোঃ আব্দুল আহাদ', '10', '01726822163', '', 'বিদ্যালয়ঃজামাল্পুর সঃ প্রাঃ বিঃ  জেলাঃ নোয়াখালী  উপজেলাঃ সেনবাগ, পোস্ট ঃ অষ্ট দুন্দ কোডঃ৩৮৬০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-07 10:37:45', NULL, '2023-11-07 10:37:45'),
(1635, 1, 1, 4, 47, 'দিপু শ্রী লেপচা ', '10', '01866980441', '', 'বিদ্যালয়ঃবিলাইছরি সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ সদর, জেলাঃ রাঙ্গামাটি', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-07 10:42:43', NULL, '2023-11-07 10:42:43'),
(1636, 1, 1, 4, 41, 'মোঃ হুমায়ুন কবির ', '10', '01726869476', '', 'কাউখালি, পিরোজপুর ।', '৫৪ নং মঃ জোলাগাতি মোল্লাহাট সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-07 10:55:06', NULL, '2023-11-07 10:55:06'),
(1637, 1, 1, 4, 49, 'শ্যামল কান্তি মণ্ডল (সহঃশিঃ)', '10', '01714703238', '', 'হড্ডা ডি,এম, সপ্রাবি; কয়রা, খুলনা।   গ্রাম + ডাকঃ হড্ডা পোস্ট-৯২৮৫ উপজেলাঃ কয়রা,  খুলনা।', '', 1, 0, 'Active', 16, '2023-11-07 11:13:06', NULL, '2023-11-07 11:13:06'),
(1638, 1, 1, 4, 43, 'আদর্শ লাইব্রেরী', '10', '01757-572944', '', 'ঠিকানাঃ আদর্শ লাইব্রেরী, উপজেলাঃশিবচর  জেলাঃমাদারীপুর', 'Librarian', 1, 0, 'Active', 41, '2023-11-07 11:29:17', NULL, '2023-11-07 11:29:17'),
(1639, 1, 1, 4, 49, 'Md Moniruzzaman Moyna', '10', '01713 90 56 79', '', 'মুহাম্মদ নগর  সরকারি  প্রাথমিক বিদ্যালয় । বটিয়াঘাটা , খুলনা ।', '', 1, 0, 'Active', 16, '2023-11-07 12:17:34', NULL, '2023-11-07 12:17:34'),
(1640, 1, 1, 4, 49, 'শুভ্র সাহা', '10', '01736700671', '', 'বলড়া বাজার হরিরামপুর মানিকগঞ্জ', '', 1, 0, 'Active', 16, '2023-11-08 03:16:00', NULL, '2023-11-08 03:16:00'),
(1641, 1, 1, 4, 40, 'মধুসূদন মখোপাধ্যায়', '10', '01717003677', '', 'স্কুলঃচাদ খালি সঃপ্রাঃবি,পোস্ট চাম্পাফুল-৯৪৬০,উপঃকালিগঞ্জ,জেলাঃসাতক্ষিরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-08 03:29:00', NULL, '2023-11-08 03:29:00'),
(1642, 1, 1, 4, 40, 'জাহানারা বেগম', '10', '01716623439', '', 'স্কুলঃ৯৫ নং সুলতান আহম্মেদ সঃপ্রাঃবিঃ,পোস্টঃকৈবর্তখালে ,৮৪১০,উপঃরাজাপুর,জেলাঃ ঝালকাঠি ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-08 04:44:11', NULL, '2023-11-08 04:44:11'),
(1643, 1, 1, 4, 45, 'Lipika Store', '10', '01715509094', '', 'Chadpur', 'Library', 1, 0, 'Active', 45, '2023-11-08 04:54:00', NULL, '2023-11-08 04:54:00'),
(1644, 1, 1, 4, 49, 'বাপ্পা ঘোষ', '10', '01754041758', '', 'চট্রগ্রাম বিজয় নগর দক্ষিন পতেঙ্গা, জাবেদ বিলন্ডিং', '', 1, 0, 'Active', 16, '2023-11-08 05:18:56', NULL, '2023-11-08 05:18:56'),
(1645, 1, 1, 4, 44, 'liyakot Ali  ( Head teacher)', '10', '01728736309', '', 'Upajela- Sonatola, District- Bogura', 'School : Katlahar dokkhinpara  government primary school', 1, 0, 'Active', 44, '2023-11-08 05:27:18', NULL, '2023-11-08 05:27:18'),
(1646, 1, 1, 4, 49, 'মাহিউদ্দিন আহমেদ ', '10', '01722976535', '', 'ফরিদপুর,নগরকান্দা উপজেলা প্রিন্স  লাইব্রেরি ', '', 1, 0, 'Active', 16, '2023-11-08 05:36:48', NULL, '2023-11-08 05:36:48'),
(1647, 1, 1, 4, 44, 'Gazi Fatema', '10', '01678022535', '', 'P:O : Hali Shohor Housing State, Post Cod-4216, U.P: Parhartoli, District : Chittagong', 'National Housing Model Govt. School', 1, 0, 'Active', 44, '2023-11-08 05:42:15', 1, '2023-11-08 06:44:06'),
(1648, 1, 1, 4, 49, 'মনিরা বেগম ', '10', '01913311758', '', 'কুমিল্লা করতোয়া আদশ কুমিল্লা সদর , সিংমরা সা: প্রা: বিদ্যা', '', 1, 0, 'Active', 16, '2023-11-08 06:15:14', NULL, '2023-11-08 06:15:14'),
(1649, 1, 1, 4, 43, 'সাইদুর রহমান', '10', '01724666829', '', 'ঠিকানাঃ বিভিষণ সরকারী প্রাথমিক বিদ্যালয়, উপঃ গোমস্তাপুর, জেলাঃ চাপাইনবাবগঞ্জ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-08 06:23:04', NULL, '2023-11-08 06:23:04'),
(1650, 1, 1, 4, 44, 'Nusrat Akter', '10', '01678022535', '', 'P.O: Cumira, Cod-4313, U.Z: sitakunda, District : chittagong', 'Akhilpur Govt. School', 1, 0, 'Active', 44, '2023-11-08 06:50:27', NULL, '2023-11-08 06:50:27'),
(1651, 1, 1, 4, 49, 'Farjana Yesmin', '10', '01728606238', '', '125,hoybat Nagar, kishoregonj sodor , kishoregon', '', 1, 0, 'Active', 16, '2023-11-08 07:06:54', NULL, '2023-11-08 07:06:54'),
(1652, 1, 1, 4, 48, 'Ashraful Islam ', '10', '01739947927', '', 'Uttorbodhgao.govt.primary.school, P.O: Toriya, Code: 5040, Upo: Atowari, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-11-08 07:35:58', NULL, '2023-11-08 07:35:58'),
(1653, 1, 1, 4, 41, 'সুভাস দাশ ', '10', '01820719472', '', 'খাগড়াছড়ি সদর, খাগড়াছড়ি', 'মুন্না রকমারি সমাহার', 1, 0, 'Active', 43, '2023-11-08 07:37:50', NULL, '2023-11-08 07:37:50'),
(1654, 1, 1, 4, 49, 'অর্চনা রাণী নাথ প্রধান শিক্ষক ', '10', '01718463385', '', 'সোনাইমুড়ি, নোয়াখালি,আবিরপাড়া সপ্রাবি', '', 1, 0, 'Active', 16, '2023-11-08 07:44:15', NULL, '2023-11-08 07:44:15'),
(1655, 1, 1, 4, 49, 'ফাতেমাতুঝ জোহরা', '10', '01625369393', '', 'জোরপুনী সরকারি প্রাথমিক বিদ্যালয় মাধাইয়া চান্দিনা কুমিল্লা', '', 1, 0, 'Active', 16, '2023-11-08 08:01:59', NULL, '2023-11-08 08:01:59'),
(1656, 1, 1, 4, 40, 'মো নুরুল ইসলাম', '10', '01713912817 ', '', '  ঠিকানাঃ নাকতারা কালিবাড়ী বাজার,পোস্ট-মারিঞালা-৯৪৬০,উপঃআশাশুনি জেলা সাতক্ষীরা।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-08 08:18:29', NULL, '2023-11-08 08:18:29'),
(1657, 1, 1, 4, 49, 'Parvin Akhter', '10', ' 01322884852', '', 'বড় বন্দর নতুন পাড়া দিনাজপুর সদর ', '', 1, 0, 'Active', 16, '2023-11-08 09:00:19', NULL, '2023-11-08 09:00:19'),
(1658, 1, 1, 4, 43, 'নূর ই আলম', '10', '01730-161849', '', 'ঠিকানাঃ১৭ নং গান্না সরকারী প্রাথমিক বিদ্যালয়, উপঃঝিনাইদহ সদর, জেলাঃঝিনাইদহ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-08 09:22:01', NULL, '2023-11-08 09:22:01'),
(1659, 1, 1, 4, 43, 'সুভাষ', '10', '01725-998912', '', 'ঠিকানাঃ হাতিওর সরকারী প্রাথমিক বিদ্যালয়, উপঃকালাই, জেলাঃ জয়পুরহাট', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-08 09:43:28', NULL, '2023-11-08 09:43:28'),
(1660, 1, 1, 4, 42, 'miraj ali', '10', '01721359040', '', 'dokkhin choto katori govt primary school', 'head teacher', 1, 0, 'Active', 42, '2023-11-08 09:59:14', NULL, '2023-11-08 09:59:14'),
(1661, 1, 1, 4, 46, 'অনুপম মন্ডল ', '10', '01581411983, 01724822191', '', 'বিদ্যালয় -৬৬ং কাকৈরথোপা চৌরাশি সরকারি প্রাথমিক বিদ্যালয়, ঠিকানা- রাজৈ্র, মাদারিপুর', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-11-08 10:22:49', NULL, '2023-11-08 10:22:49'),
(1662, 1, 1, 4, 49, 'মো, হৃদয় হোসেন।', '10', '01842802658', '', 'ভাটই বাজার, শৈলকূপা, ঝিনাইদহ। ', '', 1, 0, 'Active', 16, '2023-11-08 10:51:44', NULL, '2023-11-08 10:51:44'),
(1663, 1, 1, 4, 46, 'তাহমিনা আক্তার ', '10', '01943141274', '', 'ঠিকানা- বাজিতপুর , কিশোরগঞ্জ ', 'বিদ্যালয়-হুমায়ুনপুর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-08 10:56:22', NULL, '2023-11-08 10:56:22'),
(1664, 1, 1, 4, 49, 'তাহমিনা বেগম ', '10', '01825071130', '', '।  সুন্দরবণ কুরিয়ার সার্ভিস  সন্দ্বীপ উপজেলা শাখা।', '', 1, 0, 'Active', 16, '2023-11-08 10:57:28', NULL, '2023-11-08 10:57:28'),
(1665, 1, 1, 4, 49, 'আমির হোসেন ', '10', '01843740678', '', 'কুমিল্লা সদর ', '', 1, 0, 'Active', 16, '2023-11-08 11:13:50', NULL, '2023-11-08 11:13:50'),
(1666, 1, 1, 4, 47, 'মোঃ রুহুল আমিন ', '10', '01729658593', '', 'সাফিজউদ্দিন সঃ প্রাঃ বিঃ  জেলাঃসুনামগঞ্জ ,উপজেলাঃজামালগঞ্জ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-08 11:15:09', NULL, '2023-11-08 11:15:09'),
(1667, 1, 1, 4, 47, 'হেপি আক্তার', '10', '01712596032', '', 'বিদ্যালয়ঃতেঘরিয়া সঃ প্রাঃ বিঃ  জেলাঃ সুনামগঞ্জ , উপজেলাঃ জামালগঞ্জ  উনিওন,সেনারবাগ', '', 1, 0, 'Active', 48, '2023-11-08 11:21:33', NULL, '2023-11-08 11:21:33'),
(1668, 1, 1, 4, 49, 'নিশা', '10', '01718135168', '', 'রুপাতলী,বরিশাল সিটি।', '', 1, 0, 'Active', 16, '2023-11-08 11:24:52', NULL, '2023-11-08 11:24:52'),
(1669, 1, 1, 4, 47, 'আনোয়ার হোসেন', '10', '01718981355', '', 'বিদ্যালয়ঃনলুয়া সঃ প্রাঃ বিঃ  জেলাঃ নোয়াখালী  উপজেলাঃ সেনবাগ, পোস্ট ঃ দিরুয়া, কোডঃ৩৮৬০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-08 11:26:29', NULL, '2023-11-08 11:26:29'),
(1670, 1, 1, 4, 47, 'রহিমা বেগম', '10', '01755127306', '', 'বিদ্যালয়ঃমউশাই বিঃ  জেলাঃ নোয়াখালী  উপজেলাঃ সেনবাগ, পোস্ট ঃ দিরুয়া , কোডঃ৩৮৬০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-08 11:31:52', NULL, '2023-11-08 11:31:52'),
(1671, 1, 1, 4, 47, 'মোঃ আব্দুল হান্নান', '10', '01818193974', '', 'বিদ্যালয়ঃমইশাই সঃ প্রাঃ বিঃ  জেলাঃ নোয়াখালী  উপজেলাঃ সেনবাগ,  ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-08 11:36:39', NULL, '2023-11-08 11:36:39'),
(1672, 1, 1, 4, 49, 'প্রভাত চাকমা', '10', '01552993708 01827967335', '', 'নিউজিল্যান্ড রোড, খাগড়াছড়ি সদর, খাগড়াছড়ি', '', 1, 0, 'Active', 16, '2023-11-08 11:57:42', NULL, '2023-11-08 11:57:42'),
(1673, 1, 1, 4, 49, 'প্রভাত চাকমা', '10', '01552993708  01827967335', '', 'নিউজিল্যান্ড রোড, খাগড়াছড়ি সদর, খাগড়াছড়ি', '', 1, 0, 'Active', 16, '2023-11-08 11:57:59', NULL, '2023-11-08 11:57:59'),
(1674, 1, 1, 4, 49, 'মোঃ সাঈদ রানা ', '10', '01959032229', '', 'আশুলিয়া নতুন ইপিজেড, বাইপাইল,ঢাকা।', '', 1, 0, 'Active', 16, '2023-11-08 12:21:45', NULL, '2023-11-08 12:21:45'),
(1675, 1, 1, 4, 49, 'কামরুজ্জামান  রনি', '10', '01632042186', '', 'কুমিল্লা জেলার বরুড়া  থানা, বরুড়া বাজারে ন্যাশনাল ব্যাংকের নিচতলা ওকে টেইলার্স,', '', 1, 0, 'Active', 16, '2023-11-08 12:40:29', NULL, '2023-11-08 12:40:29'),
(1676, 1, 1, 4, 49, 'মাসুদ রানা', '10', '01885879223', '', 'থানা: ভূরুঙ্গামারী জেলা :কুড়িগ্রাম ', '', 1, 0, 'Active', 16, '2023-11-09 04:57:55', NULL, '2023-11-09 04:57:55'),
(1677, 1, 1, 4, 49, 'Nashim Sultana', '10', '01919467189', '', 'Rajabari Bazar,Agrani Banker niche,Sreepur ,Gazipur', '', 1, 0, 'Active', 16, '2023-11-09 05:18:21', NULL, '2023-11-09 05:18:21'),
(1678, 1, 1, 4, 49, 'মোঃ রাকিব হোসেন', '10', '01605716225', '', 'ঠিকানাঃ ডিজিটাল কম্পিউটার, ভান্ডারী বজার (মুক্তিরকান্দি), মতলব উত্তর, চাঁদপুর', '', 1, 0, 'Active', 16, '2023-11-09 06:32:51', NULL, '2023-11-09 06:32:51'),
(1679, 1, 1, 4, 46, 'নারগিছ আক্তার ', '10', '01717377854', '', 'বিদ্যালয়-মগড়া সরকারি প্রাথমিক বিদ্যালয় , জেলা- মাদারিপুর, উপজেলা- শিবচর ', 'বিদ্যালয়-মগড়া সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-09 06:39:16', NULL, '2023-11-09 06:39:16'),
(1680, 1, 1, 4, 49, 'সাবিহা আক্তার  c/o রোবেল হোসেন', '10', '01731662671  01973662671', '', 'রনছ, রুহিতপুর,কাটাখালি (গাজী বাড়ির পাশে), মুন্সিগঞ্জ', '', 1, 0, 'Active', 16, '2023-11-09 07:00:16', NULL, '2023-11-09 07:00:16'),
(1681, 1, 1, 4, 48, 'Md. Abu Baqr Siddik', '10', '01818790256', '', 'Gaberpara govt.primary.school, P.O: Betil Hatkhola, Code: 6740, Upo: Chowhali, Dis: Shirajganj ', 'School', 1, 0, 'Active', 47, '2023-11-09 07:03:41', NULL, '2023-11-09 07:03:41'),
(1682, 1, 1, 4, 49, 'রুবী মেডাম ', '10', '01752679007', '', 'রাজাগন্জ,কানাইঘাট,সিলেট।', '', 1, 0, 'Active', 16, '2023-11-09 07:13:33', NULL, '2023-11-09 07:13:33'),
(1683, 1, 1, 4, 49, 'দীন বন্ধু রায়', '10', '01751150913', '', 'আটোয়ারী থানা, পঞ্চগড়।', '', 1, 0, 'Active', 16, '2023-11-09 07:20:21', NULL, '2023-11-09 07:20:21'),
(1684, 1, 1, 4, 49, 'Nazim Uddin', '10', '01751413822', '', 'সিনিয়র সহকারী সচিব (সিইও)  সাতক্ষীরা পৌরসভা ', '', 1, 0, 'Active', 16, '2023-11-09 08:35:02', NULL, '2023-11-09 08:35:02'),
(1685, 1, 1, 4, 49, ' Jobayeir', '10', '0 1933-517980', '', 'চরফ্যাশন, ভোলা', '', 1, 0, 'Active', 16, '2023-11-09 09:46:45', NULL, '2023-11-09 09:46:45'),
(1686, 1, 1, 4, 40, 'সংকর কুমার সরকার ', '10', '01724468150', '', 'সরকার কসমেটিক্স ,কয়রা বাজার,খুলনা।', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-09 09:49:28', NULL, '2023-11-09 09:49:28'),
(1687, 1, 1, 4, 48, 'Faruk Ahmed', '10', '01717311057', '', 'Boshontopur govt.primary.school, P.O: Enayetpur, Code: 6751, Upo: Chowhali, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-09 10:01:54', NULL, '2023-11-09 10:01:54'),
(1688, 1, 1, 4, 48, 'Faruk Ahmed', '10', '01717311057', '', 'Boshontopur govt.primary.school, P.O: Enayetpur, Code: 6751, Upo: Chowhali, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-09 10:02:53', NULL, '2023-11-09 10:02:53'),
(1689, 1, 1, 4, 45, 'Anonna Shil', '10', '01854942111', '', 'Post office- Iqbal park, Code- 4365, upajela- Boyalkhali, District- Chittagong', 'School: Iqbal park Government Primary School', 1, 0, 'Active', 45, '2023-11-09 10:34:44', NULL, '2023-11-09 10:34:44'),
(1690, 1, 1, 4, 40, 'রুহুল আমিন', '10', '01754842716 ', '', 'ফিরোজ লাইব্রেরী ,ভোলা,লঞ্চ যোগে যাবে', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-09 10:39:43', NULL, '2023-11-09 10:39:43'),
(1691, 1, 1, 4, 47, 'মুক্তা লাইব্রেরি', '10', '01516195503', '', 'মুক্তা লাইব্রেরি ,জেলাঃ খাগড়াছড়ি, উপজেলাঃ পানছরি', '', 1, 0, 'Active', 48, '2023-11-09 11:09:07', NULL, '2023-11-09 11:09:07'),
(1692, 1, 1, 4, 47, 'মোঃ ফজলুল হক', '10', '01740571083', '', 'বিদ্যালয়ঃমধ্যাকাটাজালাস সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ নাগেশ্বরী জেলাঃকুড়িগ্রাম ,  ইউনিয়ন ,কচাকাট', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-09 11:17:05', NULL, '2023-11-09 11:17:05'),
(1693, 1, 1, 4, 46, 'মো রবি', '10', '', '', '', '', 1, 0, 'Active', 46, '2023-11-09 11:35:02', NULL, '2023-11-09 11:35:02'),
(1694, 1, 1, 4, 46, 'মো রবিউল করিম', '10', '01718268427', '', 'ঠিকানা- মহিসাশী, ধামরাই ,ঢাকা', 'সভাপতি ধামরাই ', 1, 0, 'Active', 46, '2023-11-09 11:37:59', NULL, '2023-11-09 11:37:59'),
(1695, 1, 1, 4, 46, 'বই বিতান লাইব্রেরি ', '10', '01716167267', '', 'ঠিকানা:- রাজশাহী সদর, রাজশাহী', 'লাইব্রেরি ', 1, 0, 'Active', 46, '2023-11-09 13:17:44', NULL, '2023-11-09 13:17:44'),
(1696, 1, 1, 4, 49, 'মোঃ আবু ছায়েদ মিয়া প্রধান শিক্ষক ', '10', ' 01752024198', '', 'আব্দুল জলিল সরকারি প্রাথমিক বিদ্যালয় গ্রাম রথানী পোস্ট বাংগাল পাড়া  উপজেলা  অষ্টগ্রাম জেলা কিশোর গঞ্', '', 1, 0, 'Active', 16, '2023-11-11 03:54:37', NULL, '2023-11-11 03:54:37'),
(1697, 1, 1, 4, 49, 'দিপংকর কুমার পাল', '10', '01876776767', '', 'কুলবাড়ীয়া, হরিনাকুন্ডু, ঝিনাইদহ ', '', 1, 0, 'Active', 16, '2023-11-11 03:59:23', NULL, '2023-11-11 03:59:23'),
(1698, 1, 1, 4, 40, 'সম্পদ সরকার', '10', '01624613488', '', 'ঠিকানাঃ কম্পিউটার এন্ড ফটোকপির দোকান বিশ্বরোড, কচুয়া চাদপুর।', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-11 04:06:57', NULL, '2023-11-11 04:06:57'),
(1699, 1, 1, 4, 46, 'আতিয়া ফাইরুজ ', '10', '01776-422093', '', 'ঠিকানা- মোক্তারবাড়ি রোড ,কলেজগেট , টংগী , গাজিপুর ', 'CRO', 1, 0, 'Active', 46, '2023-11-11 04:12:16', NULL, '2023-11-11 04:12:16'),
(1700, 1, 1, 4, 49, 'মোঃ  মাহাবুবুর রহমান', '10', '01715168765', '', 'লিশ ইন্সপেক্টর,  ডিএসবি (পুলিশ সুপারের কার্যালয়),  যশোর', '', 1, 0, 'Active', 16, '2023-11-11 04:13:31', NULL, '2023-11-11 04:13:31'),
(1701, 1, 1, 4, 41, 'শারমিন আক্তার ', '10', '01745335335', '', 'মুলাদি ,বরিশাল ।', '১৩৯ নং রড় চর মাধব জয়নাল আবেদিন সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-11 04:29:10', NULL, '2023-11-11 04:29:10'),
(1702, 1, 1, 4, 49, 'বিদয় ত্রিপুরা', '10', '01871881707', '', 'খাগডাছড়ি সদর', '', 1, 0, 'Active', 16, '2023-11-11 04:35:37', NULL, '2023-11-11 04:35:37'),
(1703, 1, 1, 4, 49, 'এমডি মোবাশ্বের মিয়া', '10', '01744594143', '', 'Dhaka Savar EPZ', '', 1, 0, 'Active', 16, '2023-11-11 04:46:13', NULL, '2023-11-11 04:46:13'),
(1704, 1, 1, 4, 46, 'সায়মা বেগম ', '10', '01715399427', '', 'ঠিকানা- মাদারিপুর ,রাজৈর	', 'বিদ্যালয়-৫০ং দক্ষিন রাজৈর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-11 05:25:06', NULL, '2023-11-11 05:25:06'),
(1705, 1, 1, 4, 49, 'saiful islam', '10', '01824430918', '', 'বেলাব থানা নরসিংদী', '', 1, 0, 'Active', 16, '2023-11-11 05:25:15', NULL, '2023-11-11 05:25:15'),
(1706, 1, 1, 4, 49, 'এস এম গোলাম রহমান ', '10', '01712958301', '', 'বাংলাদেশ প্রাথমিক বিদ্যালয় সহকারী শিক্ষক সমিতি।  সাঈদ টি ষ্টোর,  সোনালী ব্যাংক সড়ক কালিগঞ্জ, সাতক্ষী', '', 1, 0, 'Active', 16, '2023-11-11 05:31:02', NULL, '2023-11-11 05:31:02'),
(1707, 1, 1, 4, 49, 'মো আইবুল হক, প্রধান শিক্ষক', '10', '01713770155', '', '  দলুয়া লতিফগছ সরকারি প্রাথমিক বিদ্যালয়, ডাকঘর - ভজনপুর,  তেতুলিয়া, পঞ্চগড় -5030,', '', 1, 0, 'Active', 16, '2023-11-11 05:39:03', NULL, '2023-11-11 05:39:03'),
(1708, 1, 1, 4, 49, 'আব্দুল হান্নান', '10', '01616062886', '', 'জামালপুর, দেওয়ানগঞ্জ, উত্তরপাড়া', '', 1, 0, 'Active', 16, '2023-11-11 05:57:40', NULL, '2023-11-11 05:57:40'),
(1709, 1, 1, 4, 49, 'নিকুলিন চাকমা', '10', '01715561669', '', 'ইন-সার্ভিস ট্রেনিং সেন্টার  সুনামগঞ্জ পুলিশ লাইন্স সুনামগঞ্জ সদর', '', 1, 0, 'Active', 16, '2023-11-11 06:17:35', NULL, '2023-11-11 06:17:35'),
(1710, 1, 1, 4, 46, 'Md Anik Hossain ', '10', '01754236098', '', 'address- Mohammadpur, Dhaka ', 'Store officer', 1, 0, 'Active', 46, '2023-11-11 06:20:40', NULL, '2023-11-11 06:20:40'),
(1711, 1, 1, 4, 46, 'নিখিল রঞ্জন দত্ত', '10', '01716832298', '', 'ঠিকানা- মাদারিপুর ,রাজৈর', 'বিদ্যালয় -৪৮ং রাজৈরমডেল সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-11-11 07:10:11', NULL, '2023-11-11 07:10:11'),
(1712, 1, 1, 4, 49, 'Archana Rani Banik', '10', '01724700270', '', '60 No Batajore Govt.  Primary school ,  Batajore, Gournadi, Barishal.', '', 1, 0, 'Active', 16, '2023-11-11 08:07:59', NULL, '2023-11-11 08:07:59'),
(1713, 1, 1, 4, 48, 'Mohammad Alamgir Hossain ', '10', '01719442795', '', 'Protimabonki Purbo govt.primary.school, P.O: Shakipur, Code:1950, Upo: Shakipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-11 08:39:43', NULL, '2023-11-11 08:39:43'),
(1714, 1, 1, 4, 48, 'Mohammad Salauddin', '10', '01711457255', '', 'Armashuka govt.primary.school, P.O: Chouhali Degree college, Code: 1930, Upo: Chouhali, Dis:Shirajga', 'School', 1, 0, 'Active', 47, '2023-11-11 09:03:31', NULL, '2023-11-11 09:03:31'),
(1715, 1, 1, 4, 47, 'মোঃ আমিনুল ইসলাম', '10', '01821456868', '', 'বিদ্যালয়ঃএকসিত্যা পাড়া সরকারি প্রাথমিক বিদ্যালয়  উপজেলাঃ মানিকছড়ি, জেলাঃখাগড়াছড়ি  পোস্ট ,৪৪৬০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-11 11:21:59', NULL, '2023-11-11 11:21:59'),
(1716, 1, 1, 4, 47, ' মোঃ রানা তালুকদার', '10', '01747315474', '', 'বিদ্যালয়ঃবিনাজুরা সঃ প্রাঃ বিঃ  জেলাঃ সুনামগঞ্জ, উপজেলাঃ জামালগঞ্জ পোস্ট ঃ সাজনা বাজার  কোড ;৩০২০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-11 11:33:33', NULL, '2023-11-11 11:33:33'),
(1717, 1, 1, 4, 47, 'তপন কুমার সরকার ', '10', '01716870176', '', 'বিদ্যালয়ঃ গঙ্গাধরপুর সঃ প্রাঃবিঃ জেলাঃ সুনামগঞ্জ ,উপজেলাঃজামালগঞ্জ ,পোস্টঃলক্ষিপুর কোডঃ৩০২০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-11 11:40:31', NULL, '2023-11-11 11:40:31'),
(1718, 1, 1, 4, 49, 'Alamin', '10', '01830076692', '', ' Tangail Sadar-1900.', '', 1, 0, 'Active', 16, '2023-11-11 12:16:29', NULL, '2023-11-11 12:16:29'),
(1719, 1, 1, 4, 49, 'Shopon Mia', '10', ' 01908596002', '', 'Mymensingh Haluaght circle ofice', '', 1, 0, 'Active', 16, '2023-11-11 12:36:35', NULL, '2023-11-11 12:36:35'),
(1720, 1, 1, 4, 49, 'মোহাম্মদ ইমরান হোসেন,', '10', '01317591467', '', '০৫ নং ভবন, সরকারি কর্মকর্তা কর্মচারী কোয়ার্টার, তেজগাঁও, শিল্পাঞ্চল থানা, ঢাকা। (শিল্পাঞ্চল থানা পা', '', 1, 0, 'Active', 16, '2023-11-11 13:20:05', NULL, '2023-11-11 13:20:05'),
(1721, 1, 1, 4, 49, 'গাজী দিলশানারা ', '10', '01710687704', '', 'জেলা -ফরিদ পুর ,থানা-বোয়ালমারি, স্টেডীয়াম পূব পাশে ', '', 1, 0, 'Active', 16, '2023-11-12 03:15:46', NULL, '2023-11-12 03:15:46'),
(1722, 1, 1, 4, 49, 'Boshir Ahmed', '10', '01814950987', '', 'Near Bangladesh Bank, Abdur Rahman Rd, Chattogram 4000 Chattogram Sadar, New Market', '', 1, 0, 'Active', 16, '2023-11-12 03:28:50', NULL, '2023-11-12 03:28:50'),
(1723, 1, 1, 4, 49, 'Md Arifuzzaman Shanto', '10', '01719094778', '', ' Concord Pharma, Sima Blossom (11 th floor), Dhanmondi 27 (Old), Dhaka Dhaka  Dhaka - South Dhanmond', '', 1, 0, 'Active', 16, '2023-11-12 03:34:44', NULL, '2023-11-12 03:34:44');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1724, 1, 1, 4, 49, 'Josim', '10', '01880595724', '', 'josim bagaichari Chattogram Rangamati Marishya Marishya Sadar', '', 1, 0, 'Active', 16, '2023-11-12 03:44:33', NULL, '2023-11-12 03:44:33'),
(1725, 1, 1, 4, 49, 'মোঃ শামীম সার্ভেয়ার', '10', '01934076331', '', 'আসেক আলী মার্কেট, বাগ্নিবাড়ী, বিরুলিয়া, সাভার, ঢাকা, বাংলাদেশ।', '', 1, 0, 'Active', 16, '2023-11-12 03:57:39', NULL, '2023-11-12 03:57:39'),
(1726, 1, 1, 4, 49, 'sn nahar ', '10', '01875677042', '', 'Fokirtila, chhatak, Sunamganj ', '', 1, 0, 'Active', 16, '2023-11-12 03:59:34', NULL, '2023-11-12 03:59:34'),
(1727, 1, 1, 4, 49, 'Khadija begum', '10', '01778754107', '', 'Mogla bazar  District sylhet', '', 1, 0, 'Active', 16, '2023-11-12 04:17:48', NULL, '2023-11-12 04:17:48'),
(1728, 1, 1, 4, 49, 'আকিবুল ইসলাম ', '10', '01821072830', '', 'পুলিশ ট্রেনিং সেন্টার  মহেড়া মির্জাপুর  টাংগাইল', '', 1, 0, 'Active', 16, '2023-11-12 04:28:58', NULL, '2023-11-12 04:28:58'),
(1729, 1, 1, 4, 49, 'মো : আরিফুর রহমান', '10', '01674226972', '', ' প্রধান শিক্ষক।১৭ নং নয়াপাড়া সরকারি প্রাথমিক বিদ্যালয়।নারায়ণগঞ্জ সদর।নারায়ণগঞ্জ।', '', 1, 0, 'Active', 16, '2023-11-12 05:31:15', NULL, '2023-11-12 05:31:15'),
(1730, 1, 1, 4, 41, 'মিজানুর রহমান', '10', '01710941672', '', 'বগুড়া রোড শাখা  , বরিশাল সদর', 'মুন্সি প্রকাশনী', 1, 0, 'Active', 43, '2023-11-12 05:41:51', 1, '2023-11-12 05:46:53'),
(1731, 1, 1, 4, 45, 'Md. Zainal Abedin', '10', '01814435673', '', 'Post office- chanua, Code- 4390,,Upajela- Bashkhali, District- Chittagong', 'School- Chanua government primary school', 1, 0, 'Active', 45, '2023-11-12 05:51:38', NULL, '2023-11-12 05:51:38'),
(1732, 1, 1, 4, 49, 'সেলিমা বেগম', '10', '01721972619', '', 'উপজেলা:ফুলপুর জেলা: ময়মন ,গ্রাম+ইউনিয়ন ভাইটকান্দি বাজার।সিংহ', '', 1, 0, 'Active', 16, '2023-11-12 06:45:23', NULL, '2023-11-12 06:45:23'),
(1733, 1, 1, 4, 40, 'মোঃজাকির হোসেন', '10', '01823655858', '', 'আকিজ এন্টারপ্রাইজ ,চৌমুহনী,নোয়াখালী', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-12 06:46:39', NULL, '2023-11-12 06:46:39'),
(1734, 1, 1, 4, 42, 'মংছিংঅং', '10', '০১৫৫৬৬১০১৪৯', '', 'rongchori, Bandorbon', 'কান্তারমুক সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 42, '2023-11-12 06:51:08', NULL, '2023-11-12 06:51:08'),
(1735, 1, 1, 4, 42, 'idris ali', '10', '01731208960', '', 'durgapur, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-12 06:55:47', NULL, '2023-11-12 06:55:47'),
(1736, 1, 1, 4, 44, 'johurul Haque ', '10', '01710047656', '', 'Post Office: kachiniya, Code: 5230, Upajela: khansama, District: dinaspur', 'School : kumdiya ak  government primary school', 1, 0, 'Active', 44, '2023-11-12 09:15:11', NULL, '2023-11-12 09:15:11'),
(1737, 1, 1, 4, 44, 'Salma khatun', '10', '01715183405', '', 'Post Office: Patiyari, Code: 4207, Upajela: Sitakundo, District: Chittagong', 'School : Emam Nogor  government primary school', 1, 0, 'Active', 44, '2023-11-12 09:21:47', NULL, '2023-11-12 09:21:47'),
(1738, 1, 1, 4, 49, 'নার্গিস জাহান', '10', ' 01745748941', '', ', বানিয়াবাজার স.প্রা.বিদ্যালয়,জামালপুর সদর', '', 1, 0, 'Active', 16, '2023-11-12 09:45:38', NULL, '2023-11-12 09:45:38'),
(1739, 1, 1, 4, 41, 'মোঃ আবু হানিফ ', '10', '01719673747', '', 'ঘাটাইল , টাঙ্গাইল ', 'মোমিনপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-12 09:54:16', NULL, '2023-11-12 09:54:16'),
(1740, 1, 1, 4, 49, 'মোঃ হাচিবুল হক সরকার (মানিক)', '10', '01718863697', '', 'গ্রামঃ জোড়াবাড়ী, ডোমার, নীলফামারী', '', 1, 0, 'Active', 16, '2023-11-12 11:20:42', NULL, '2023-11-12 11:20:42'),
(1741, 1, 1, 4, 47, 'আলোয়ারা সিদ্দিকা', '10', '01718429826', '', 'বিদ্যালয়ঃকুটির চর সঃ প্রাঃ বিঃ উপজেলাঃ রুমারি জেলাঃকুড়িগ্রাম , ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-12 11:26:21', NULL, '2023-11-12 11:26:21'),
(1742, 1, 1, 4, 49, 'saim', '10', '01998282368', '', 'saim baridara, House# 11, Road# 8, Block# J, Dhaka 1212', '', 1, 0, 'Active', 16, '2023-11-13 04:04:17', NULL, '2023-11-13 04:04:17'),
(1743, 1, 1, 4, 43, 'মোমেনা খাতুন', '10', '01714-544751', '', 'ঠিকানাঃ ভাটপাড়া সরকারী প্রাথমিক বিদ্যালয় (১নং সুন্দরপুর দুর্গাপুর ইউনিয়ন), উপঃ কালীগঞ্জ, জেলাঃ ঝিনাই', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-13 04:10:48', NULL, '2023-11-13 04:10:48'),
(1744, 1, 1, 4, 45, 'Sahida Begum', '10', '01840869895', '', 'Post office-ilsha, Code- 4393, union-Bahachora, Upajela- Bashkhali, District- Chittagong', 'School: Maijpara Government Primary School', 1, 0, 'Active', 45, '2023-11-13 04:22:36', NULL, '2023-11-13 04:22:36'),
(1745, 1, 1, 4, 49, 'সাইদুর রহমান', '10', '01879901991', '', 'জেলা: মুন্সিগঞ্জ, থানা সদর', '', 1, 0, 'Active', 16, '2023-11-13 04:46:29', NULL, '2023-11-13 04:46:29'),
(1746, 1, 1, 4, 45, 'Sojib Das', '10', '01998169170', '', 'Post Office- Napora Bazar, Code- 4390, Upajela- Bashkhali, District- Chittagong', 'School : North Napora government primary school', 1, 0, 'Active', 45, '2023-11-13 04:51:50', NULL, '2023-11-13 04:51:50'),
(1747, 1, 1, 4, 43, 'ঝর্ণা কর্মকার', '10', '01705-840557', '', 'ঠিকানাঃ গার্ফা সরকারী প্রাথমিক বিদ্যালয়, উপঃ বড়াইগ্রাম, জেলাঃ নাটোর', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-13 04:58:24', NULL, '2023-11-13 04:58:24'),
(1748, 1, 1, 4, 45, 'Md. Zainal Abedin', '10', '01717301326', '', 'Vill- West Boroghona, Union- Gondamara, Post office- West Boroghona,  Code- 4390, Upajela- Bashkhali', 'School: Boroghona Government Primary School', 1, 0, 'Active', 45, '2023-11-13 05:17:05', NULL, '2023-11-13 05:17:05'),
(1749, 1, 1, 4, 49, 'উ থেন ওয়ান ', '10', '01516-708563', '', 'চেয়ারম্যান গলি, উজানী পাড়া, বান্দরবান সদর। ', '', 1, 0, 'Active', 16, '2023-11-13 05:27:12', NULL, '2023-11-13 05:27:12'),
(1750, 1, 1, 4, 49, 'মোহাম্মদ আশরাফুল ইসলাম ', '10', '01710005298', '', 'বাড়ি নং ৯ এভিনিউ রোড নং ৮ ব্লক এইচ, বনশ্রী, মেরাদিয়া হাট, ঢাকা', '', 1, 0, 'Active', 16, '2023-11-13 06:09:36', NULL, '2023-11-13 06:09:36'),
(1751, 1, 1, 4, 49, 'মোঃ কবির হোসেন', '10', '01719374033', '', 'মনিরামপুর সার্কেল অফিস, যশোর।', '', 1, 0, 'Active', 16, '2023-11-13 06:31:21', NULL, '2023-11-13 06:31:21'),
(1752, 1, 1, 4, 49, 'মোঃ তোফায়েল হোসেন', '10', ' 01740841859', '', 'দুমকি, পটুয়াখালী, বোর্ডঅফিস বাজার', '', 1, 0, 'Active', 16, '2023-11-13 06:49:50', NULL, '2023-11-13 06:49:50'),
(1753, 1, 1, 4, 49, 'সুদেব ঘরামী', '10', ' 01757422052', '', 'চরনোয়াবাদ, কালী খোলা, ভোলা সদর,ভোলা।', '', 1, 0, 'Active', 16, '2023-11-13 08:54:08', NULL, '2023-11-13 08:54:08'),
(1754, 1, 1, 4, 48, 'Md. Abu Sayem', '10', '01796333737', '', 'khashdildarpur govt.primary.school, P.O: Chowhali College, Code: 1930, Upo: Chowhali, Dis: Shirajgan', 'School', 1, 0, 'Active', 47, '2023-11-13 09:04:31', NULL, '2023-11-13 09:04:31'),
(1755, 1, 1, 4, 48, 'Mohammad Alamgir Hossain', '10', '01728314364', '', 'Chandoir govt.primary.school, P.O: Shoiljana, Code: 6681, Upo: Chowhali, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-13 09:15:18', NULL, '2023-11-13 09:15:18'),
(1756, 1, 1, 4, 49, 'মুহাম্মদ  আলী', '10', '01817736864', '', 'কক্সবাজার দেওতালা সদর', '', 1, 0, 'Active', 16, '2023-11-13 09:15:32', NULL, '2023-11-13 09:15:32'),
(1757, 1, 1, 4, 48, 'Md. Saiful Islam', '10', '01781230084', '', 'Bausha Govt.primary.school, P.O: Shoiljana, Code: 6681, Upo: Chowhali, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-13 09:58:14', NULL, '2023-11-13 09:58:14'),
(1758, 1, 1, 4, 48, 'Zahangir Alam', '10', '01754530652', '', 'P.O: Dhukuriabera, Code: 6740, UP: Belkuchi,Dis: Shirajganj', '110No Dhukuria dokkhin para govt.primary school, ', 1, 0, 'Active', 47, '2023-11-13 11:12:15', 1, '2023-11-13 11:22:21'),
(1759, 1, 1, 4, 47, 'সুমন বড়ুয়া', '10', '01556744490', '', 'বিদ্যালয়ঃঘেউরা ভিতর পাড়া  সঃ প্রাঃ বিঃ উপজেলাঃ রোয়াঃছরি  জেলাঃবান্দরবন, পোস্টঃরোয়াঃছরি ,কোডঃ৪৬১০', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-13 11:24:42', NULL, '2023-11-13 11:24:42'),
(1760, 1, 1, 4, 47, 'আনোয়ার হোসেন', '10', '01553125668', '', 'খাগড়াছড়ি সদর', 'শুশান টিলা সরকারি প্রথামিক বিদ্যালশুশান টিলা সরকারি প্রথামিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-11-13 11:30:57', 1, '2023-11-13 11:54:04'),
(1761, 1, 1, 4, 47, 'চিনময় চাকমা', '10', '01550607615', '', 'সাপুরিয়া পাড়া আবুল কালাম স. প্রা. বি., জেলাঃখাগড়াছরি, মানিকছরি ,পোস্টঃ মানিকছরি -৪৪৬০,', 'সাপুরিয়া পাড়া আবুল কালাম সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 48, '2023-11-13 11:38:38', 1, '2023-11-13 11:55:56'),
(1762, 1, 1, 4, 43, 'নাজমা খাতুন', '10', '01724025445', '', 'ঠিকানাঃ আদগ্রাম সরকারি প্রাথমিক বিদ্যালয়, উপঃবড়াইগ্রাম, জেলাঃ নাটোর', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-13 11:44:16', NULL, '2023-11-13 11:44:16'),
(1763, 1, 1, 4, 47, 'নুরুন নাহার', '10', '01759271970', '', 'জেলাঃকিশরগঞ্জ উপজেলাঃসদর  মুকেরপুর মুশিদাবাদ গাইটাল বাস টার্মিনাল', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 48, '2023-11-13 11:49:48', NULL, '2023-11-13 11:49:48'),
(1764, 1, 1, 4, 49, 'আবুল কালাম আজাদ', '10', '01713560940', '', 'জেলা- টাঙ্গাইল, থানা- গোপালপুর, মিরজাপুর সা: প্রাথমিক বিদ্যা:', '', 1, 0, 'Active', 16, '2023-11-13 12:20:29', NULL, '2023-11-13 12:20:29'),
(1765, 1, 1, 4, 49, 'মো-রফিকুল ইসলাম ', '10', '01973460527', '', 'মুন্সিগঞ্জ সদর অতিরিক্তত অতিরিক্ত পুলিশ সুপার কার্যালয়,', '', 1, 0, 'Active', 16, '2023-11-14 03:12:45', NULL, '2023-11-14 03:12:45'),
(1766, 1, 1, 4, 42, 'nargis akhter', '10', '01718020840', '', 'hirivhita govt primary school, purbodhola, netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-14 03:15:28', NULL, '2023-11-14 03:15:28'),
(1767, 1, 1, 4, 42, 'Md. Abul Kashem', '10', '01916621582', '', 'Kanail Govt Primary School, Durgapur, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-14 03:25:27', NULL, '2023-11-14 03:25:27'),
(1768, 1, 1, 4, 42, 'Md. Abul Kashem', '10', '01916621582', '', 'Kanail Govt Primary School, Durgapur, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-14 03:28:40', NULL, '2023-11-14 03:28:40'),
(1769, 1, 1, 4, 42, 'Md. Abul Kashem ', '10', '01916621582', '', 'Kanail Govt Primary School, Durgapur, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-14 03:40:08', NULL, '2023-11-14 03:40:08'),
(1770, 1, 1, 4, 49, 'Kazi Farida Yeasmin', '10', '01913013009', '', 'মডেল হাই স্কুল খিলগাঁও  এর  নতুন ভবন ৫ তলায় অফিসে', '', 1, 0, 'Active', 16, '2023-11-14 03:45:33', NULL, '2023-11-14 03:45:33'),
(1771, 1, 1, 4, 49, 'তুষার আলী মোল্লা', '10', '01755-405088', '', 'ছোট কুমিরা বাজার  সীতাকুণ্ড চট্টগ্রাম ', '', 1, 0, 'Active', 16, '2023-11-14 04:19:07', NULL, '2023-11-14 04:19:07'),
(1772, 1, 1, 4, 42, 'Mostofa Kamalor Rashid', '10', '01710012321', '', 'Agar Govt Primary School, Durgapur, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-14 04:20:07', NULL, '2023-11-14 04:20:07'),
(1773, 1, 1, 4, 49, 'রোখসানা ', '10', '01313886606', '', 'মনোহরদী উপজেলা - নরসিংদী জেলা পোস্ট -১৬৫০', '', 1, 0, 'Active', 16, '2023-11-14 04:28:14', NULL, '2023-11-14 04:28:14'),
(1774, 1, 1, 4, 49, 'Amit', '10', ' 01722676183', '', 'Krishnopur, puthia, Rajsahahi-6260', '', 1, 0, 'Active', 16, '2023-11-14 04:30:07', NULL, '2023-11-14 04:30:07'),
(1775, 1, 1, 4, 41, 'মিলন কৃষ্ণ পাল ', '10', '01718453140', '', 'কাউখালি, পিরোজপুর ।', '১৪ নং মধ্য সোনাকুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-14 04:40:42', NULL, '2023-11-14 04:40:42'),
(1776, 1, 1, 4, 49, 'Md. Sabbir Hossan', '10', '01568864451', '', 'Bangabandhu Sheikh Mujibur Rahman Science and Technology University, Gopalganj-8100', '', 1, 0, 'Active', 16, '2023-11-14 05:31:33', NULL, '2023-11-14 05:31:33'),
(1777, 1, 1, 4, 49, 'মোবাশ্বেরা ', '10', '01870-716173', '', 'নিজপানখালি সপ্রাবি  ভাঙ্গারমুখ, ৭ নং ওয়ার্ড, নিজপানখালি,   নিজপানখালি সরকারি প্রাথমিক বিদ্যালয় ', '', 1, 0, 'Active', 16, '2023-11-14 07:06:42', NULL, '2023-11-14 07:06:42'),
(1778, 1, 1, 4, 49, 'লোকেশ চন্দ্র দে ', '10', ' 01634130402', '', 'গুইমারা থানায় খাগড়াছড়ি', '', 1, 0, 'Active', 16, '2023-11-14 08:54:20', NULL, '2023-11-14 08:54:20'),
(1779, 1, 1, 4, 42, 'Utpol kumar ', '10', '01712652953', '', 'kali dash khali govt primary school, bagha, rajshahi ', 'head teacher', 1, 0, 'Active', 42, '2023-11-14 09:29:18', NULL, '2023-11-14 09:29:18'),
(1780, 1, 1, 4, 45, 'Afroja Khanom', '10', '01828690593', '', 'Upajela- Comilla Sodor, District- Comilla', 'Headmaster', 1, 0, 'Active', 45, '2023-11-14 09:48:07', NULL, '2023-11-14 09:48:07'),
(1781, 1, 1, 4, 48, 'Mirza Shah Jahan', '10', '01740547119', '', 'Baroawlia govt primary school, P.O: Chotojaat, Code: 5040, Upo: Atowari, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-11-14 10:01:40', NULL, '2023-11-14 10:01:40'),
(1782, 1, 1, 4, 48, 'Farukh Hosen', '10', '01748104529', '', 'khashpukhuria govt.primary.school, P.O: Chowhali Degree College, Code: 1930, Upo: Chowhali, Dis: Shi', 'School', 1, 0, 'Active', 47, '2023-11-14 10:09:20', NULL, '2023-11-14 10:09:20'),
(1783, 1, 1, 4, 48, 'Md. Akbar Ali', '10', '01728176932', '', 'Shakpal govt. primary.school, P.O: Khashkaulia, Code: 1930, Upo: Chowhali, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-14 10:32:04', NULL, '2023-11-14 10:32:04'),
(1784, 1, 1, 4, 42, 'Mokhlesur Rahman', '10', '01911050793', '', 'batta Govt Primary School, purbodhola , Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-14 10:41:12', NULL, '2023-11-14 10:41:12'),
(1785, 1, 1, 4, 47, 'রাশেদুল ইসলাম প্রাঃ শি', '10', '01719515616', '', 'রোমারি আদশ সঃপ্রাঃ বিঃ জেলাঃ কুড়িগ্রাম ,উপজেলা,রোমারি', 'রোমারি আদশ সঃপ্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-11-14 10:57:22', NULL, '2023-11-14 10:57:22'),
(1786, 1, 1, 4, 49, 'Hosna Ara', '10', '01674884990', '', 'সা ই১৬৮ /৩ উত্তর ছায়া বীথি গাজীপুর সদর গাজীপুর', '', 1, 0, 'Active', 16, '2023-11-14 11:12:18', NULL, '2023-11-14 11:12:18'),
(1787, 1, 1, 4, 47, 'মোঃ আব্দুজ্জাহের প্রাঃশি', '10', '01733857476', '', 'জেলাঃনোয়াখালী,উপজেলা ,সুবনাচর,পোস্টঃ পশ্চিম চর জব্বাস কোডঃ৩৮০২', ' চরপানা উল্লাহ তাহের বাজার সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-14 11:22:56', NULL, '2023-11-14 11:22:56'),
(1788, 1, 1, 4, 49, 'মনোয়ারা বেগম ', '10', '01829287832', '', 'নোয়াখালী, বেগমগন্জ, পোস্ট-জমিদারহাট-৩৮২১', '', 1, 0, 'Active', 16, '2023-11-15 03:20:54', NULL, '2023-11-15 03:20:54'),
(1789, 1, 1, 4, 40, 'মো ছদরুল ইসলাম ', '10', '01911898484', '', 'রায়েন্দাবাজার ,শরোনখোলা,বাগেরহাট', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-15 04:01:45', NULL, '2023-11-15 04:01:45'),
(1790, 1, 1, 4, 49, 'Md Bodiuzzaman Washim', '10', ' 01705874322', '', 'পুলিশ লাইন পাবনা, সদর', '', 1, 0, 'Active', 16, '2023-11-15 04:03:54', NULL, '2023-11-15 04:03:54'),
(1791, 1, 1, 4, 45, 'Hurnoor Mubarak', '10', '01813697770', '', 'Post Office- Bailchari  KB Bazar, Code-4391, Upajela- Bashkhali, District- Chittagong', 'Manik Pathan Government Primary School', 1, 0, 'Active', 45, '2023-11-15 04:21:25', NULL, '2023-11-15 04:21:25'),
(1792, 1, 1, 4, 45, 'Md. Ali Akkas Patwary', '10', '01816089146', '', 'Post Office- Balsheed, Code- 3620, Upajela- Shahrasti, District- Chandpur', '71 No Director Abdus Sattar Government Primary School', 1, 0, 'Active', 45, '2023-11-15 04:42:24', NULL, '2023-11-15 04:42:24'),
(1793, 1, 1, 4, 42, 'Ajim Uddin', '10', '01756080257', '', 'Nolua para Govt Primary school, Purbodhola, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-15 05:22:01', NULL, '2023-11-15 05:22:01'),
(1794, 1, 1, 4, 49, 'তানবীর আহম্মদ, সহকারী শিক্ষক', '10', ' 01716324749', '', '৫৭ নং মুখারবান্দা সঃপ্রাঃবিদ্যালয়, সাংঃ হালিমাবাদ ১নংওয়ার্ড পোঃআমিনাবাদ  উপজেলাঃচরফ্যাসন জেলাঃভোলা', '', 1, 0, 'Active', 16, '2023-11-15 05:41:24', NULL, '2023-11-15 05:41:24'),
(1795, 1, 1, 4, 42, 'Alea Akhter', '10', '01736219505', '', 'Hatdhola Iusuf Govt Primary School, Purbodhola, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-15 06:43:53', NULL, '2023-11-15 06:43:53'),
(1796, 1, 1, 4, 49, 'মো বাবুল হোসেন ', '10', ' 01943304512', '', 'জেলা মাগুরা পুলিশ লাইন্স', '', 1, 0, 'Active', 16, '2023-11-15 07:10:37', NULL, '2023-11-15 07:10:37'),
(1797, 1, 1, 4, 49, 'এ্যাডভোকেট আল- আমিন মজুমদার', '10', '01303468646', '', 'কুমিল্লা জজকোর্ট', '', 1, 0, 'Active', 16, '2023-11-15 07:17:16', NULL, '2023-11-15 07:17:16'),
(1798, 1, 1, 4, 49, 'মোঃ সোহেল রানা ', '10', '01781-094933', '', 'থানাঃ নাটোর সদর নাটোর পুলিশ লাইন', '', 1, 0, 'Active', 16, '2023-11-15 08:00:22', NULL, '2023-11-15 08:00:22'),
(1799, 1, 1, 4, 43, 'নাসরিন আক্তার', '10', '01720-803475', '', ' ঠিকানা: ১৩৫ নং তেবিলা সরকারী প্রাথমিক বিদ্যালয়    ডাকঘরঃশান্তিপুর, পোস্টকোডঃ৬৬০০   উপজেলাঃসুজানগর  ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-15 08:36:00', NULL, '2023-11-15 08:36:00'),
(1800, 1, 1, 4, 49, 'নানু মিয়া', '10', '01719448094', '', 'নবীগঞ্জ, হবিগঞ্জ, সিলেট হায়ওয়ে, পোস্টঅফিস: লো-গাও ৩৩১০', '', 1, 0, 'Active', 16, '2023-11-15 08:41:25', NULL, '2023-11-15 08:41:25'),
(1801, 1, 1, 4, 44, 'বিজয়  চান্দ্র রায়', '10', '01719028566', '', 'post office- Majila hat, Code- 5260, Upajela- Fulbari, District- Dinajpur', 'আ. ম .হ .নথন সরকারি প্রাইমারি বিদ্দালয়', 1, 0, 'Active', 44, '2023-11-15 09:23:05', NULL, '2023-11-15 09:23:05'),
(1802, 1, 1, 4, 49, 'Raihan Arif', '10', '01811664584', '', 'নোয়াখালী, মাইজদি,বিশ্বনাথ,  ইমপালস ম্যাটস', '', 1, 0, 'Active', 16, '2023-11-15 09:48:31', NULL, '2023-11-15 09:48:31'),
(1803, 1, 1, 4, 46, 'রাহেতুন নেছা গ্লোরি ', '10', '01710378578', '', 'বিদ্যালয়- ৪১ং রাজাচর সরকারি প্রাথমিক বিদ্যালয়  ঠিকানা- শিবচর ,মাদারিপুর ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-11-15 09:54:50', NULL, '2023-11-15 09:54:50'),
(1804, 1, 1, 4, 43, 'ইব্রাহীম আলী', '10', '01730955293', '', 'ঠিকানাঃ ১৪ নং বেগপুর সরকারী প্রাথমিক বিদ্যালয়,ডাকঃ কায়েমপুর, কোডঃ ৬৩২০, উপঃ গোমস্তাপুর, জেলাঃ চাপাইন', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-15 10:05:05', NULL, '2023-11-15 10:05:05'),
(1805, 1, 1, 4, 40, ' রহমানিয়া লাইব্রেরী', '10', '01943245344', '', ' রহমানিয়া লাইব্রেরী,যশোর,সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-15 10:06:01', NULL, '2023-11-15 10:06:01'),
(1806, 1, 1, 4, 44, 'Shamima parvin', '10', '01735460630', '', 'Post Office- Altab Nogor, Code-5881, Upajela- Dupchachiya, District- Bogura', ' Khiyali uttor Balika government Primary School', 1, 0, 'Active', 44, '2023-11-15 10:07:40', NULL, '2023-11-15 10:07:40'),
(1807, 1, 1, 4, 44, 'Shamima parvin', '10', '01735460630', '', 'Post Office- Altab Nogor, Code-5881, Upajela- Dupchachiya, District- Bogura', ' Khiyali uttor Balika government Primary School', 1, 0, 'Active', 44, '2023-11-15 10:07:40', NULL, '2023-11-15 10:07:40'),
(1808, 1, 1, 4, 43, 'তাহেরুল ইসলাম', '10', '01726-434063', '', 'ঠিকানা:সোগুনা পাইতালী সরকারী প্রাথমিক বিদ্যালয়    ডাকঘরঃ মাধবপুর, পোস্টকোডঃ ৬৬১০     উপজেলাঃনাচোল, জ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-15 10:09:37', NULL, '2023-11-15 10:09:37'),
(1809, 1, 1, 4, 49, 'জাকির হোসেন', '10', '01718191247', '', 'টাঙ্গাইল থানা মিরজাপুর, পুরাতন বাসস্ট্যান্ড', '', 1, 0, 'Active', 16, '2023-11-15 10:38:08', NULL, '2023-11-15 10:38:08'),
(1810, 1, 1, 4, 40, 'শফিক  আহম্মেদ', '10', '01711365183', '', 'সুজন পোস্টার হাউস,সিলেট সদর ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-15 10:41:45', NULL, '2023-11-15 10:41:45'),
(1811, 1, 1, 4, 44, 'parvin Ara Begum', '10', '01773481901', '', 'Post Office- Taloya, Code-5881, Upajela- Dupchachiya, District- Bogura', 'School : Shayete Bariya  government primary school', 1, 0, 'Active', 44, '2023-11-15 11:15:43', NULL, '2023-11-15 11:15:43'),
(1812, 1, 1, 4, 49, 'রোকায়া বেগম ', '10', '01723670717', '', 'ঢাকা ,কেরানিগঞ্জণ, ইকুরিয়া বাজার, ', '', 1, 0, 'Active', 16, '2023-11-16 03:35:18', NULL, '2023-11-16 03:35:18'),
(1813, 1, 1, 4, 49, 'Hafija Akter', '10', ' 01966679684', '', '৭৯ নং ছোট বাদুরা স.প্রা. বিদ্যালয় মোড়েলগন্জ বাগেরহাট।', '', 1, 0, 'Active', 16, '2023-11-16 04:39:44', NULL, '2023-11-16 04:39:44'),
(1814, 1, 1, 4, 48, 'Md. Niyaz Haider', '10', '01763605045', '', 'Pachchipri govt.primary.school, P.O: Pachchipri, Code: 1960, Upo: Ghatail, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-16 04:53:14', NULL, '2023-11-16 04:53:14'),
(1815, 1, 1, 4, 48, 'Md. Azharul Islam Mia', '10', '01749693010', '', 'Jugirkokha(Bakpara) govt.primary.school, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-16 05:00:17', NULL, '2023-11-16 05:00:17'),
(1816, 1, 1, 4, 48, 'Nurjahan Rupa', '10', '01729797361', '', 'Chatarpara govt.primary.school, P.O: Indarjani, Code: 1983, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-16 05:06:33', NULL, '2023-11-16 05:06:33'),
(1817, 1, 1, 4, 48, 'Shafikul Islam', '10', '01791948410', '', 'Shuknarchit govt.primary.school, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-16 05:14:27', NULL, '2023-11-16 05:14:27'),
(1818, 1, 1, 4, 49, 'মোহাম্মদ এহসানুল কবির', '10', '01822627319', '', 'ঠাকুরগাঁও জেলা সদর ', '', 1, 0, 'Active', 16, '2023-11-16 05:30:52', NULL, '2023-11-16 05:30:52'),
(1819, 1, 1, 4, 44, 'lutfor Rahman', '10', '01716941669', '', 'Upajela- Soyadhangor, District- sirajgonj', 'Sattikori government primary school ', 1, 0, 'Active', 44, '2023-11-16 05:34:13', NULL, '2023-11-16 05:34:13'),
(1820, 1, 2, 6, 9, 'Sunshine IT Demo', '10', '', '', '', 'Sunshine IT', 1, 1000, 'Active', 1, '2023-11-16 05:48:20', 1, '2023-11-16 06:30:02'),
(1821, 1, 1, 4, 43, 'শিকদার শহিদুল ইসলাম', '10', '01712-762500', '', 'ঠিকানা:শালগাড়িয়া সরকারি প্রাথমিক বিদ্যালয় (মালিগলি স্কুলের নিকটে)  ডাকঃ পাবনা, কোডঃ৬৬০০,   উপজেলাঃপা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-16 06:01:50', NULL, '2023-11-16 06:01:50'),
(1822, 1, 1, 4, 48, 'Md. Abdur Razzak', '10', '01631245945', '', 'Shanbandha govt.primary.school, P.O: Gopalpur, Code: 1990, Upo: Ghatail, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-16 06:06:32', NULL, '2023-11-16 06:06:32'),
(1823, 1, 1, 4, 49, 'সজীব আহমেদ ', '10', '01710-198196', '', 'উপ-ভূমি সংস্কার কমিশনারের কাযালয় বিভাগীয় বহুতল অফিস ভবন (৩য় তলা),  আলমপুর, সিলেট। ', '', 1, 0, 'Active', 16, '2023-11-16 06:14:02', NULL, '2023-11-16 06:14:02'),
(1824, 1, 1, 4, 49, 'Nasrin Sultana', '10', '01948922154', '', 'নওয়াপাড়া অভয়নগর যশোর।', '', 1, 0, 'Active', 16, '2023-11-16 06:14:31', NULL, '2023-11-16 06:14:31'),
(1825, 1, 2, 6, 9, 'Sohel Rana', '10', '', '', '', '', 2, 1000, 'Active', 1, '2023-11-16 06:34:16', 1, '2023-11-16 06:37:48'),
(1826, 1, 1, 4, 48, 'Md. Shamsul Alam', '10', '01813572185', '', 'Protimabonki Uttorpara-2,govt.primary.school, P.O: Shakhipur, Code: 1950, Upo: Shakhipur, Dis:Tangai', 'School', 1, 0, 'Active', 47, '2023-11-16 06:45:10', NULL, '2023-11-16 06:45:10'),
(1827, 1, 1, 4, 45, 'Md. Shaheed Ullah', '10', '01712736080', '', 'vill- west Puichari, Union- 11 no puichari, Post office- Puichari, Code- 4390, Upajela- Bashkhali, D', 'School: Puichari kaderiya Government Primary School', 1, 0, 'Active', 45, '2023-11-16 06:50:13', NULL, '2023-11-16 06:50:13'),
(1828, 1, 1, 4, 45, 'Korimunnicha Begum', '10', '01872514929', '', 'Post office- chanua, Code-4390, Upajela- Bashkhali, Chittagong', 'School: Totokkhali Government Primary School', 1, 0, 'Active', 45, '2023-11-16 07:08:51', NULL, '2023-11-16 07:08:51'),
(1829, 1, 1, 4, 41, 'মোসাঃ হুমায়রা জাহান ', '10', '01733131027', '', 'মুলাদি ,বরিশাল ।', '৯৪ নং মধ্য গাছুয়া সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-11-16 07:22:58', NULL, '2023-11-16 07:22:58'),
(1830, 1, 1, 4, 45, 'Dolonchapa', '10', '01813166068', '', 'Post Office- K. B Bazar, Code- 4391, Upajela- Bashkhali, Chittagong', 'School: Middle Chechuria Government Primary School', 1, 0, 'Active', 45, '2023-11-16 07:26:47', NULL, '2023-11-16 07:26:47'),
(1831, 1, 1, 4, 41, 'মোঃ সগির আহমেদ সাহাবুদ্দিন ', '10', '01727060191', '', 'কলাপাড়া , পটুয়াখালি।', '৭৮ নং খাজুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-16 07:58:20', NULL, '2023-11-16 07:58:20'),
(1832, 1, 1, 4, 41, 'মোঃ সগির আহমেদ সাহাবুদ্দিন ', '10', '01727060191', '', 'কলাপাড়া , পটুয়াখালি।', '৭৮ নং খাজুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-16 07:58:20', NULL, '2023-11-16 07:58:20'),
(1833, 1, 1, 4, 49, 'Sujun ', '10', '01625974167', '', 'মুন্সীগঞ্জ সদর', '', 1, 0, 'Active', 16, '2023-11-16 08:10:49', NULL, '2023-11-16 08:10:49'),
(1834, 1, 1, 4, 48, 'Shujon', '10', '01753397920', '', '37 Bishal Market, Banglabazar, Dhaka', 'Shujon Prokashoni', 1, 0, 'Active', 47, '2023-11-16 09:31:24', NULL, '2023-11-16 09:31:24'),
(1835, 1, 1, 4, 42, 'Nasrin Ara ', '10', '01721896748', '', 'Matikata Govt Primary School , Mohonpur , Rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-11-16 09:37:20', NULL, '2023-11-16 09:37:20'),
(1836, 1, 1, 4, 47, 'মোঃ আব্দুল মতিন প্রাঃশি', '10', '01816126883', '', 'জেলাঃনোয়াখালী,উপজেলা ,সুবনচর; পোস্ট  পশ্চিম চর জব্বাস কোডঃ৩৮০২', 'পশ্চিম জাহাজমারা ১ন সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-11-16 09:57:34', NULL, '2023-11-16 09:57:34'),
(1837, 1, 1, 4, 47, 'বকুল চন্দ শীল প্রাঃ  শিঃ', '10', '01715723306', '', 'মধ্যনয়াপারা সঃ প্রাঃ বিঃ জেলাঃ নোয়াখালী উপজেলা ,সুবনচর ', 'মধ্যনয়াপারা সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-11-16 10:04:38', NULL, '2023-11-16 10:04:38'),
(1838, 1, 1, 4, 43, 'মমতাজ পারভিন', '10', '0173-4281338', '', 'ঠিকানা: ৪নং জোড়পুকুরিয়া সরকারী প্রাথমিক বিদ্যালয়      উপজেলাঃ সুজানগর জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-16 10:06:57', NULL, '2023-11-16 10:06:57'),
(1839, 1, 1, 4, 49, 'তাহমিনা আক্তার ', '10', '01712066295', '', 'কুলাউড়া, মৌলভীবাজার ', '', 1, 0, 'Active', 16, '2023-11-16 10:11:31', NULL, '2023-11-16 10:11:31'),
(1840, 1, 1, 4, 47, 'মোঃ বরহান উদ্দিন প্রাঃশিঃ', '10', '01818744120', '', 'কে বি সঃ প্রাঃবি জেলাঃ নোয়াখালী ,উপজেলাঃ বেগুমগঞ্জ', 'কে বি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-11-16 10:13:00', NULL, '2023-11-16 10:13:00'),
(1841, 1, 1, 4, 47, 'মোঃ বরহান উদ্দিন প্রাঃশিঃ', '10', '01818744120', '', 'কে বি সঃ প্রাঃবি জেলাঃ নোয়াখালী ,উপজেলাঃ বেগুমগঞ্জ', 'কে বি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-11-16 10:13:16', NULL, '2023-11-16 10:13:16'),
(1842, 1, 1, 4, 47, 'মোঃ বরহান উদ্দিন প্রাঃশিঃ', '10', '01818744120', '', 'কে বি সঃ প্রাঃবি জেলাঃ নোয়াখালী ,উপজেলাঃ বেগুমগঞ্জ', 'কে বি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-11-16 10:13:18', NULL, '2023-11-16 10:13:18'),
(1843, 1, 1, 4, 49, 'রৌশন  ইয়াজদানী।', '10', '01712511904', '', 'ঠিকানা আমিন রোড, চৌধুরী পাড়া। আনোয়ার  ভিলা। হাজিগন্জ, চাঁদপুর।', '', 1, 0, 'Active', 16, '2023-11-16 10:17:24', NULL, '2023-11-16 10:17:24'),
(1844, 1, 1, 4, 42, 'utpol kumaer', '10', '01712652953', '', 'kalidashkhali govt primary school , bagha , rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-11-16 10:19:04', NULL, '2023-11-16 10:19:04'),
(1845, 1, 1, 4, 49, 'Protap Chandra Sarkar', '10', '01715210026', '', 'মহাদেবপুর, নওগাঁ সদর ', '', 1, 0, 'Active', 16, '2023-11-16 11:48:03', NULL, '2023-11-16 11:48:03'),
(1846, 1, 1, 4, 49, 'মুহাম্মাদ জাহেদুল ইসলাম', '10', '01812428372', '', ' কক্সবাজার সদর', '', 1, 0, 'Active', 16, '2023-11-18 03:23:08', NULL, '2023-11-18 03:23:08'),
(1847, 1, 1, 4, 49, ' মোঃ শাহ সুলতান ', '10', '01812413438', '', 'বাসা-৩৯,রোড-৪,সেক্টর -১১,উত্তরা, ঢাকা।', '', 1, 0, 'Active', 16, '2023-11-18 03:56:14', NULL, '2023-11-18 03:56:14'),
(1848, 1, 1, 4, 49, 'জিতেন্দ্র কুমার মজুমদার', '10', ' 01871077575', '', 'পোস্ট -রাজাপুর (৩৫৭০) ভায়া ঃ মুদাফরগঞ্জ। উপজেলা -লাকসাম জেলা -কুমিল্লা', '', 1, 0, 'Active', 16, '2023-11-18 04:07:01', NULL, '2023-11-18 04:07:01'),
(1849, 1, 1, 4, 49, 'Md.Zakir Hossain ', '10', '01954476386', '', 'H#29,R#04,B#B,Nobodoy housing, Mohammadpur, Dhaka.', '', 1, 0, 'Active', 16, '2023-11-18 04:41:48', NULL, '2023-11-18 04:41:48'),
(1850, 1, 1, 4, 49, 'Rabiul Alam', '10', '01714828397', '', '। আমতলী পৌরসভা। উপজেলাঃ আমতলী। জেলাঃ বরগুনা।', '', 1, 0, 'Active', 16, '2023-11-18 04:44:57', NULL, '2023-11-18 04:44:57'),
(1851, 1, 1, 4, 49, 'সুবর্না অধিকারী,', '10', '01736190404', '', 'স্টেডিয়ামপাড়া, লালমনিরহাট।', '', 1, 0, 'Active', 16, '2023-11-18 05:04:59', NULL, '2023-11-18 05:04:59'),
(1852, 1, 1, 4, 49, 'লিজা বেগম', '10', '01917893340', '', 'আজমিরীগঞ্জ, হবিগঞ্জ', '', 1, 0, 'Active', 16, '2023-11-18 06:30:05', NULL, '2023-11-18 06:30:05'),
(1853, 1, 1, 4, 45, 'Md. Arif Hosain (Headmaster)', '10', '01816279624', '', 'Post Office- Munkichor, Code-4390, Upajela- Bashkhali, District- Chittagongh', 'Munkichor Government Primary  School', 1, 0, 'Active', 45, '2023-11-18 06:48:21', NULL, '2023-11-18 06:48:21'),
(1854, 1, 1, 4, 41, 'মোঃ নজরুল ইসলাম ', '10', '01731623508', '', 'মঠবাড়িয়া , পিরোজপুর ।', '১৬৯ নং পূর্ব  বড় মাছুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-18 06:56:18', NULL, '2023-11-18 06:56:18'),
(1855, 1, 1, 4, 45, 'Md.Salahuddin Ahmed (Headmaster)', '10', '01711973528', '', 'Vill-Rahimpur, Post Office- Munsibazar, Code-3224, Upajela- Komolgong, District- Moulvibazar', 'Munsibazar Government Primary  School', 1, 0, 'Active', 45, '2023-11-18 07:22:16', NULL, '2023-11-18 07:22:16'),
(1856, 1, 1, 4, 49, 'স্বরোচিস শিবু', '10', '01712813493', '', 'গুলিসাখালি, মঠবাড়িয়া, পিরোজপুর ', '', 1, 0, 'Active', 16, '2023-11-18 07:43:35', NULL, '2023-11-18 07:43:35'),
(1857, 1, 1, 4, 42, 'utpol kumar', '10', '01712652953', '', 'kali dash khali govt primary school, bagha, rajshahi ,', 'head teacher', 1, 0, 'Active', 42, '2023-11-18 08:25:26', NULL, '2023-11-18 08:25:26'),
(1858, 1, 1, 4, 49, 'কল্পনা', '10', '01712961791', '', ', রায়েন্দা থানা ( সরণ খোলা)  বাগেরহাট জেলা,', '', 1, 0, 'Active', 16, '2023-11-18 08:30:17', NULL, '2023-11-18 08:30:17'),
(1859, 1, 1, 4, 49, 'শামীম আরা নীপা  প্রিন্সিপাল ', '10', '01716-249922', '', 'সানসাইন স্কুল এন্ড কলেজ  জিরাবো,(বটতলা),আশুলিয়া, সাভার, ঢাকা -১৩৪১।', '', 1, 0, 'Active', 16, '2023-11-18 08:45:08', NULL, '2023-11-18 08:45:08'),
(1860, 1, 1, 4, 48, 'Md. Alamgir Hossain', '10', '01755954419', '', 'Ghorarteki.govt.primary.school, P.O: Pechar ata, Code: 1983, Upo:Ghatail, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-18 08:53:18', NULL, '2023-11-18 08:53:18'),
(1861, 1, 1, 4, 40, 'ইসলামিয়া লাইব্রেরী', '10', '01716586032', '', 'লালমনিরহাট,সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-18 09:08:24', NULL, '2023-11-18 09:08:24'),
(1862, 1, 1, 4, 40, 'অসীম লাইব্রেরী এন্ড স্টেশনারী', '10', '01715928030', '', 'ময়মুননেছা মার্কেট,মুক্তিযোদ্দা চত্তর,কদমতলী,দক্ষিণ সুরমা,সিলেট', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-18 09:18:34', NULL, '2023-11-18 09:18:34'),
(1863, 1, 1, 4, 48, 'Abdur Rahim', '10', '01718037893', '', 'Mothajuri.govt.primary.school, P.O: Shohorgokinpur, Code:1983, Upo: Ghatail, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-18 09:40:43', NULL, '2023-11-18 09:40:43'),
(1864, 1, 1, 4, 43, 'রবিউল ইসলাম', '10', '01718-460063', '', 'ঠিকানা:১০৬ নং হাটআমিনপুর সরকারি প্রাথমিক বিদ্যালয়   ডাকঘরঃআমিনপুর বাজার, কোডঃ ৬৬৮২     উপজেলাঃবেড়া, ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-18 10:13:25', NULL, '2023-11-18 10:13:25'),
(1865, 1, 1, 4, 45, 'Md. Makbul Hossain (Headmaster)', '10', '01718929066', '', 'Post Office- Gauripur, Code-3517, Upajela- Daudkhandi, District- Comilla', 'Sarkapur Government Primary School', 1, 0, 'Active', 45, '2023-11-19 03:54:55', NULL, '2023-11-19 03:54:55'),
(1866, 1, 1, 4, 49, 'Md.Shafiqul Islam', '10', '01718131287', '', 'Raghunath pur government primary school, santhia  Pabna', '', 1, 0, 'Active', 16, '2023-11-19 04:13:37', NULL, '2023-11-19 04:13:37'),
(1867, 1, 1, 4, 49, 'প্রাণকৃষ্ণ আচার্য ', '10', '01814749264', '', 'নন্দনপুর সপ্রাবি, দাউদকান্দি,কুমিল্লা।', '', 1, 0, 'Active', 16, '2023-11-19 04:36:16', NULL, '2023-11-19 04:36:16'),
(1868, 1, 1, 4, 43, 'সুবল কুমার ', '10', '01726303101', '', 'ঠিকানাঃ শড়াবাড়ি আলোর পরশ সরকারি প্রাথমিক বিদ্যালয়, উপঃ গোপালগঞ্জ সদর, জেলাঃ গোপালগঞ্জ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-19 04:36:33', NULL, '2023-11-19 04:36:33'),
(1869, 1, 1, 4, 45, 'Surendra Kumar Singh ( Headmaster)', '10', '01718688900', '', 'Post office-Keramatnagar, Code-3221, Upajela- Komolgang, District- Moulvibazar', 'Chaitanyaganj  Government Primary  School', 1, 0, 'Active', 45, '2023-11-19 05:09:01', NULL, '2023-11-19 05:09:01'),
(1870, 1, 1, 4, 49, 'সুজন', '10', '01827022452', '', 'জেলা-চট্রগ্রাম, রাউজান থানা ', '', 1, 0, 'Active', 16, '2023-11-19 05:09:54', NULL, '2023-11-19 05:09:54'),
(1871, 1, 1, 4, 49, 'মোঃ মিলন মিয়া', '10', '01642420036', '', 'নিতাইগঞ্জ,নারায়ণগঞ্জ সুন্দরবন কুরিয়ার সার্ভিস', '', 1, 0, 'Active', 16, '2023-11-19 06:15:16', NULL, '2023-11-19 06:15:16'),
(1872, 1, 1, 4, 46, 'বিশ্বজিত কর ', '10', '01725802958', '', 'পোস্ট অফিস -  রতনদিয়া , উপজেলা -কালুখালী , জেলা- রাজবাড়ি', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-11-19 06:26:51', NULL, '2023-11-19 06:26:51'),
(1873, 1, 1, 4, 49, 'Shahida Khatun', '10', ' 01718817504', '', 'Chandoshi Govt Primary School Ghatail,Tangail.', '', 1, 0, 'Active', 16, '2023-11-19 06:38:40', NULL, '2023-11-19 06:38:40'),
(1874, 1, 1, 4, 42, 'Obaydul Hasan', '10', '01776738132', '', 'Modon, Netrokona, post: Rajtola, code: 2490', 'head teacher', 1, 0, 'Active', 42, '2023-11-19 06:52:09', NULL, '2023-11-19 06:52:09'),
(1875, 1, 1, 4, 49, 'মোছা-জিন্নত ', '10', '01917145283', '', 'জেলা-চট্রগ্রাম, সাতকানিয়া , পোস্ট অফিস -৪৩৮৬', '', 1, 0, 'Active', 16, '2023-11-19 07:05:41', NULL, '2023-11-19 07:05:41'),
(1876, 1, 1, 4, 48, 'Md. Jahangir Alam', '10', '01733192722', '', 'Alipur.govt.primary.school, P.O: Indarjani, Code: 1983, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-19 08:03:28', NULL, '2023-11-19 08:03:28'),
(1877, 1, 1, 4, 47, 'মনিরুল  কবির  প্রাঃশি', '10', '01741345702', '', '৬৪ নং মধ্য মদনপুরা সঃ প্রাঃবিঃ জেলাঃ পটুয়াখালি উপজেলাঃ বাউফল, পোস্ট মদনপুরা  ৮৬২০', '৬৪ নং মধ্য মদনপুরা সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-19 08:03:50', NULL, '2023-11-19 08:03:50'),
(1878, 1, 1, 4, 47, 'আকলিমা খাতুন প্রাঃশি', '10', '01643520922', '', 'জেলাঃ খাগড়াছরি  উপজেলাঃ সদর', 'ছোট মেরু বাজার সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-11-19 08:15:19', NULL, '2023-11-19 08:15:19'),
(1879, 1, 1, 4, 43, 'জেসমিন খাতুন', '10', '01719-125932', '', 'ঠিকানা:বনগ্রাম সরকারী প্রাথমিক বিদ্যালয়   ডাকঘরঃ বনগ্রাম, কোডঃ ৬৬০০    উপজেলাঃ সাথিয়া, জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-19 08:17:08', NULL, '2023-11-19 08:17:08'),
(1880, 1, 1, 4, 43, 'মোঃ মহিউদ্দিন', '10', '01718-241027', '', ' ঠিকানা:১২ নং বেড়া হাই সরকারী প্রাথমিক বিদ্যালয়     উপজেলাঃ বেড়া, জেলাঃপাবনা ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-19 08:21:09', NULL, '2023-11-19 08:21:09'),
(1881, 1, 1, 4, 49, 'মো:নূরুল হক,প্রশি', '10', '01795413040', '', 'চরনবীপুর সপ্রাবি,ডাকঘর-চরনবীপুর,উপজেলা-শাহজাদপুর,জেলা-সিরাজগঞ্জ', '', 1, 0, 'Active', 16, '2023-11-19 08:26:12', NULL, '2023-11-19 08:26:12'),
(1882, 1, 1, 4, 48, 'Md. Shafikul Islam', '10', '01912029328', '', 'Chorkurki poshchimpara govt.primary.school, P.O: Chowhali degree college,Code: 1930, Upo: Chowhali, ', 'School', 1, 0, 'Active', 47, '2023-11-19 08:57:53', NULL, '2023-11-19 08:57:53'),
(1883, 1, 1, 4, 40, 'পরমা  এন্টারপ্রাইজ', '10', '01819118949', '', 'পরমা  এন্টারপ্রাইজ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-19 08:59:11', NULL, '2023-11-19 08:59:11'),
(1884, 1, 1, 4, 49, 'Joti Sarker', '10', '01872022462', '', 'Gokulnagar Abedafozlo School & College, Gakulnagar,Raypura,Narsingdi.Gokulnagar Abedafozlo School & ', '', 1, 0, 'Active', 16, '2023-11-19 09:08:40', NULL, '2023-11-19 09:08:40'),
(1885, 1, 1, 4, 49, 'সাহ আলম ', '10', '01714693149', '', 'পঞ্চগড় সদর ', '', 1, 0, 'Active', 16, '2023-11-19 09:26:24', NULL, '2023-11-19 09:26:24'),
(1886, 1, 1, 4, 42, 'Jonaki Begum', '10', '01775147198', '', 'Boro Ruhi Govt Primary School, Purbodhola, Netrokona  ', 'head teacher', 1, 0, 'Active', 42, '2023-11-19 09:28:22', NULL, '2023-11-19 09:28:22'),
(1887, 1, 1, 4, 42, 'Mosharorof Hosain', '10', '01728050827', '', 'Nurial govt Primary school, Tanor, Rajshahi', 'head teacher', 1, 0, 'Active', 42, '2023-11-19 09:57:05', NULL, '2023-11-19 09:57:05'),
(1888, 1, 1, 4, 49, 'মমতাজ সুলতানা,প্রধান শিক্ষক', '10', '01712723922', '', 'হাজীপুর ১ সরকারি প্রাথমিক  বিদ‍্যালয়,গোলাপগঞ্জ,সিলেট।', '', 1, 0, 'Active', 16, '2023-11-19 10:18:36', NULL, '2023-11-19 10:18:36'),
(1889, 1, 1, 4, 49, 'Asadul Islam', '10', '01715 836805', '', 'বগুড়া জেলা ধনুট থানা মথুরাপুর বাজার', '', 1, 0, 'Active', 16, '2023-11-19 10:28:25', NULL, '2023-11-19 10:28:25'),
(1890, 1, 1, 4, 42, 'Mokhlesur Rahman', '10', '', '', 'Batta Govt Primary School , Purbodhola, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-19 10:40:20', NULL, '2023-11-19 10:40:20'),
(1891, 1, 1, 4, 42, 'Mokhlesur Rahman', '10', '01911050793', '', 'Batta Govt Primary School , Purbodhola, Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-19 10:41:58', NULL, '2023-11-19 10:41:58'),
(1892, 1, 1, 4, 48, 'Md. Rafikul Islam ', '10', '01713561457', '', 'P.O: Khashkaulia, Code: 1930, Upo: Chowhali, Dis: Shirajganj', 'Khashkaulia Arkatipara govt.primary.school', 1, 0, 'Active', 47, '2023-11-19 10:45:29', NULL, '2023-11-19 10:45:29'),
(1893, 1, 1, 4, 48, 'Md. Rafikul Islam ', '10', '01713561457', '', 'P.O: Khashkaulia, Code: 1930, Upo: Chowhali, Dis: Shirajganj', 'Khashkaulia Arkatipara govt.primary.school', 1, 0, 'Active', 47, '2023-11-19 10:45:29', NULL, '2023-11-19 10:45:29'),
(1894, 1, 1, 4, 43, 'রাবেয়া ইয়াসমীন', '10', ' 01711-378940', '', 'ঠিকানা:৭৫ নং পানিশাইল সরকারী প্রাথমিক বিদ্যালয়     উপজেলাঃ সাথিয়া, জেলাঃপাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-19 11:05:15', NULL, '2023-11-19 11:05:15'),
(1895, 1, 1, 4, 49, 'Md.Enamul Hoque Shamim', '10', '01732017279', '', 'Village : Jiudhara(Moulovirhat area) P.S.: Morelganj Dist: Bagerhat', '', 1, 0, 'Active', 16, '2023-11-19 11:17:15', NULL, '2023-11-19 11:17:15'),
(1896, 1, 1, 4, 40, 'ইসলামিয়া লাইব্রেরী', '10', '01716586032', '', 'লালমনিরহাট,সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-20 03:53:19', NULL, '2023-11-20 03:53:19'),
(1897, 1, 1, 4, 49, 'Shaumen Mondal', '10', '01925-383888', '', '১৩২ নং দক্ষিন আমিরপুর সপ্রাবি  পোস্ট - বাইনবাড়িয়া  পোষ্ট কোড-৯২৮৫ উপজেলা - পাইকগাছা  জেলা - খুলনা', '', 1, 0, 'Active', 16, '2023-11-20 03:55:18', NULL, '2023-11-20 03:55:18'),
(1898, 1, 1, 4, 49, 'Pratap Dey', '10', '01766229962', '', 'প্রধান শিক্ষক সুফিনগর সরকারি প্রাথমিক বিদ্যালয়। উপজেলা: বড়লেখা, জেলা: মৌলভীবাজার।', '', 1, 0, 'Active', 16, '2023-11-20 03:56:16', NULL, '2023-11-20 03:56:16'),
(1899, 1, 1, 4, 49, 'Kana Rani Chowdhury', '10', ' 01855330530', '', 'কক্সবাজার, চকরিয়া সদর উপজেলা', '', 1, 0, 'Active', 16, '2023-11-20 04:18:06', NULL, '2023-11-20 04:18:06'),
(1900, 1, 1, 4, 49, 'মোছাঃ নিলুফার মঈন, প্রধান শিক্ষক।', '10', '01717277648', '', 'মাছহাড়ী সরকারি প্রাথমিকবিদ্যালয়। ডাকঘর - ভগিরথ মাছহাড়ী, কাউনিয়া,  রংপুর।  পোস্ট কোড-৫৪৪০.', '', 1, 0, 'Active', 16, '2023-11-20 06:34:39', NULL, '2023-11-20 06:34:39'),
(1901, 1, 1, 4, 45, 'আব্দুস সামাদ ( প্রধান শিক্ষক)', '10', '01816646629', '', 'পোস্ট অফিস- মুরাদনগর, কোড- ৩৫৪০, উপজেলা- মুরাদনগর, জেলা- কুমিল্লা', 'ভূবনঘর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-20 06:40:53', NULL, '2023-11-20 06:40:53'),
(1902, 1, 1, 4, 46, 'মো মজিবর রহমান ', '10', '01723231828', '', 'স্কুল-১ং উত্তর বাচামারা সরকারি প্রাথমিক বিদ্যালয় , ইউনিয়ন- দত্তপাড়া ,উপজেলা- শিবচর ,জেলা- মাদারিপুর ', 'কাব শিক্ষক ', 1, 0, 'Active', 46, '2023-11-20 06:44:35', NULL, '2023-11-20 06:44:35'),
(1903, 1, 1, 4, 47, 'রিপন শেখ', '10', '01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি   লাইব্রেরি', 1, 0, 'Active', 48, '2023-11-20 06:47:24', NULL, '2023-11-20 06:47:24'),
(1904, 1, 1, 4, 49, 'মো : আরিফুর রহমান', '10', ' 01674226972', '', '১৭ নং নয়াপাড়া সরকারি প্রাথমিক বিদ্যালয়।নারায়ণগঞ্জ সদর।নারায়ণগঞ্জ।', '', 1, 0, 'Active', 16, '2023-11-20 06:57:24', NULL, '2023-11-20 06:57:24'),
(1905, 1, 1, 4, 42, 'Fatema Akter', '10', '01753358458', '', 'kharsail Govt Primary School,  Purbodhola,  Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-20 06:57:48', NULL, '2023-11-20 06:57:48'),
(1906, 1, 1, 4, 49, 'সুলতানা রাজিয়া ', '10', '01756955858', '', 'শান্তিমোড়,চাঁপাই নবাবগঞ্জ সদর।', '', 1, 0, 'Active', 16, '2023-11-20 07:33:04', NULL, '2023-11-20 07:33:04'),
(1907, 1, 1, 4, 41, 'মোসাঃ নাজমা বেগম ', '10', '01611480369', '', 'মুলাদি ,বরিশাল ।', '৬০ নং খালাসিচর সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-11-20 08:26:20', 1, '2023-11-20 10:02:01'),
(1908, 1, 1, 4, 47, 'জান্নাতুল ফেরদৌস', '10', '01552703740', '', 'মুসলিম পাড়া  সঃপ্রাঃবিঃ  জেলাঃখাগড়া ছড়ি  উপজেলাঃগুইমারা পোস্টঃ গুইমারা কোডঃ৪৪৪০', 'মুসলিম পাড়া  সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-20 08:26:22', NULL, '2023-11-20 08:26:22'),
(1909, 1, 1, 4, 43, 'চিত্রলেখা রহমান', '10', '01714-762237', '', 'ঠিকানা: শেখের দাইড় সরকারি প্রাথমিক বিদ্যালয়    উপজেলাঃঈশ্বরদী  জেলাঃপাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-20 08:32:45', NULL, '2023-11-20 08:32:45'),
(1910, 1, 1, 4, 41, 'শামিমআরা ', '10', '01735864407', '', 'মুলাদি ,বরিশাল ।', '৯৫ নং  দড়িচর লক্ষীপুর নয়ঘর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-20 08:37:11', NULL, '2023-11-20 08:37:11'),
(1911, 1, 1, 4, 46, 'জাহাগীর আলম শেখ ', '10', '01721635624', '', 'স্কুল- জাওয়ার সরকারি প্রাথমিক বিদ্যালয় , গ্রাম - জাওয়ার , উপজেলা-তাড়াইল, জেলা-কিশোরগঞ্জ ', 'সভাপতি', 1, 0, 'Active', 46, '2023-11-20 08:37:15', NULL, '2023-11-20 08:37:15'),
(1912, 1, 1, 4, 43, 'রেজাউস সেলিম', '10', '01718-056665', '', 'ঠিকানাঃ ফতেহ মোহাম্মদপুর সরকারী প্রাথমিক বিদ্যালয়, উপঃ ঈশ্বরদী, জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-20 08:38:58', NULL, '2023-11-20 08:38:58'),
(1913, 1, 1, 4, 43, 'মনসুর রহমান', '10', '01774945874', '', 'ঠিকানাঃ মকুন্দপুর সরকারি প্রাথমিক বিদ্যালয়, ডাকঃ মাঝিনা, কোডঃ ৫৯১০, উপঃ পাচবিবি, জেলাঃ জয়পুরহাট', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-20 08:53:48', NULL, '2023-11-20 08:53:48'),
(1914, 1, 1, 4, 43, 'শারমিন সুলতানা', '10', '01721-722204', '', 'ঠিকানাঃ ভিকনী সরকারী প্রাথমিক বিদ্যালয়, ডাকঃ গোপীনাথপুর, কোডঃ ৫৯৪০, উপঃ আক্কেলপুর, জেলাঃ জয়পুরহাট', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-20 08:58:20', NULL, '2023-11-20 08:58:20'),
(1915, 1, 1, 4, 44, 'Mojammel haque Miyaji ', '10', '01819809251', '', 'পোস্টঃ বাড়ইদঢালা, কোডঃ ৪৩১১, উপজেলাঃ সীতাকুন্ড, জেলাঃ চট্টগ্রাম ', 'পশ্চিম বহরপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-20 08:59:20', NULL, '2023-11-20 08:59:20'),
(1916, 1, 1, 4, 45, 'রুবিনা ইয়াসমিন ( প্রধান শিক্ষক)', '10', '01724197168', '', 'ঠিকানা- শিবচর, মাদারিপুর', '৯৯ নং কুতুবপুর আলহাজ  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-20 09:02:53', NULL, '2023-11-20 09:02:53'),
(1917, 1, 1, 4, 66, 'মোঃ দিদারুল ইসলাম', '10', '01818218707', '', 'সুন্দরবন কুরিয়ার সার্ভিস জয়পুরহাট শাখা।', '', 1, 0, 'Active', 1, '2023-11-20 09:06:34', NULL, '2023-11-20 09:06:34'),
(1918, 1, 1, 4, 66, 'মোঃ দিদারুল ইসলাম', '10', '01818218707', '', 'সুন্দরবন কুরিয়ার সার্ভিস জয়পুরহাট শাখা।', '', 1, 0, 'Active', 40, '2023-11-20 09:08:01', NULL, '2023-11-20 09:08:01'),
(1919, 1, 1, 4, 48, 'Shamima Parvin', '10', '01719513067', '', 'Dewanhat govt.primary.school, P.O: Panchagarh Sadar, Code: 5000, Upo: Sadar, Dis: Panchagarh ', 'School', 1, 0, 'Active', 47, '2023-11-20 09:55:22', NULL, '2023-11-20 09:55:22'),
(1920, 1, 1, 4, 49, 'মো-মনির হোসেন', '10', '01716120872', '', 'গোপালগঞ্জ কোটালীপাড়া, অনামিকা হাসপাতাল', '', 1, 0, 'Active', 16, '2023-11-20 10:09:13', NULL, '2023-11-20 10:09:13'),
(1921, 1, 1, 4, 49, ' Sourav Das', '10', '01732221764', '', 'Shib bari mor, khulna sodor', '', 1, 0, 'Active', 16, '2023-11-20 10:18:19', NULL, '2023-11-20 10:18:19'),
(1922, 1, 1, 4, 46, 'সাইদুর রহমান লিটন', '10', '01712555394', '', 'স্কুল - উৎরাইল সরকারি প্রাথমিক বিদ্যালয় , উপজলা- শিবচর , জেলা- মাদারিপুর ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-11-21 03:40:13', NULL, '2023-11-21 03:40:13'),
(1923, 1, 1, 4, 46, 'একে এম ফজলুল হক', '10', '01716-384249', '', 'স্কুলেরঃ গুয়াতলা  সরকারী প্রাথমিক বিদ্যালয় ঠিকানা : শিবচর মাদারিপুর   ডাকঘরঃ শিবচর   post code: ৭৯৩০', ' প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-11-21 03:46:11', NULL, '2023-11-21 03:46:11'),
(1924, 1, 1, 4, 40, 'মো মিজানুর রহমান', '10', '01717302534', '', 'নীলফামারী,সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-21 03:56:14', NULL, '2023-11-21 03:56:14'),
(1925, 1, 1, 4, 49, 'তিথি', '10', ' 01717844961', '', 'গড়কান্দা, নালিতাবাড়ী, শেরপুর', '', 1, 0, 'Active', 16, '2023-11-21 03:58:09', NULL, '2023-11-21 03:58:09'),
(1926, 1, 1, 4, 40, 'লাবনী', '10', '01741624290 ', '', '139/6,block-e,uttar chayabithi,joydebpur,gazipur ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-21 04:04:52', NULL, '2023-11-21 04:04:52'),
(1927, 1, 1, 4, 45, 'মো: বজলুর রহমান (প্রধান শিক্ষক)', '10', '01820275206', '', 'পোস্ট অফিস- তুলপাই ফতেহাপুর, কোড- ৩৬৩০, উপজেলা- কচুয়া, জেলা- চাঁদপুর', '১২৩ নং সহদেবপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-21 04:44:02', NULL, '2023-11-21 04:44:02'),
(1928, 1, 1, 4, 49, 'Nazmun Naher Mohua', '10', '01780216716', '', 'Mahabub Mansion, College Road, Near of Jannatul Mawa Koborshtan, Chuadanga Sadar, Chuadanga. Khulna', '', 1, 0, 'Active', 16, '2023-11-21 05:12:05', NULL, '2023-11-21 05:12:05'),
(1929, 1, 1, 4, 44, 'Shoheli khondokar ', '10', '01711001658', '', 'উপজেলাঃ বগুড়া সদর জেলাঃ বগুড়া', 'নিশিন্দারা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-21 05:12:21', NULL, '2023-11-21 05:12:21'),
(1930, 1, 1, 4, 45, 'বিজন কুমার সরকার ( প্রধান শিক্ষক)', '10', '01819665365', '', 'পোস্ট অফিস- রহিমা নগর, কোড- ৩৬৩২, উপজেলা- কচুয়া, জেলা- চাঁদপুর', 'জলাতেতৈয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-21 05:46:34', NULL, '2023-11-21 05:46:34'),
(1931, 1, 1, 4, 49, 'শবনম', '10', '0 1737-619029', '', 'রানীগঞ্জ, উলিপুর,কুড়িগ্রাম।', '', 1, 0, 'Active', 16, '2023-11-21 05:55:48', NULL, '2023-11-21 05:55:48'),
(1932, 1, 1, 4, 45, 'রুপালী বিশ্বাস ( প্রধান শিক্ষক )', '10', '01717005584', '', ' উপজেলা- নড়াইল সদর, জেলা- নড়াইল', 'নড়াইল বেতবাড়িয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-21 06:03:23', NULL, '2023-11-21 06:03:23'),
(1933, 1, 1, 4, 49, 'মো: মোজাফর হোসেন', '10', '01722976535', '', 'নগরকান্দা , ফরিদপুর।  নগরকান্দা মডেল সা: প্রা: বিদ্যা:', '', 1, 0, 'Active', 16, '2023-11-21 06:12:13', NULL, '2023-11-21 06:12:13'),
(1934, 1, 1, 4, 45, 'নিছার উদ্দিন ( প্রধান শিক্ষক )', '10', '01705653171', '', 'পোস্ট অফিস- সুপ্তগ্রাম, কোড- ৭৫২০, উপজেলা- কালিয়া, জেলা- নড়াইল', 'কালুখালী সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-21 06:45:16', NULL, '2023-11-21 06:45:16'),
(1935, 1, 1, 4, 49, 'Mohammed A U S', '10', '01865191119', '', 'জেলা: চট্টগ্রাম।  থানা :সীতাকুণ্ড পোস্ট : বাড়বকুণ্ড ', '', 1, 0, 'Active', 16, '2023-11-21 06:49:02', NULL, '2023-11-21 06:49:02'),
(1936, 1, 1, 4, 47, 'হালিমা আক্তার প্রাঃশি', '10', '01728983616', '', 'দক্ষিণ পূব কুচরি সঃ প্রাঃবিঃজেলাঃ কিশোরগঞ্জ  উপজেলাঃসদর  ইউনিয়নঃরশিদাবাদ  বুখরিকান্দা  সুইজ   গেট  ', 'দক্ষিণ পূব কুচরি সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-21 08:11:04', NULL, '2023-11-21 08:11:04'),
(1937, 1, 1, 4, 48, 'Suroth Chandra Malo', '10', '01731562399', '', 'Ghechua.govt.primary.school, P.O: Nolua, Code: 1950, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-21 08:51:25', NULL, '2023-11-21 08:51:25'),
(1938, 1, 1, 4, 47, 'বজনা পাল', '10', '01716250714', '', 'জেলাঃনারায়নগঞ্জ উপজেলাঃসদর  দেওভগ পানির ট্যাংক সাথে', '২৮ নং নারায়নগঞ্জ আদশ বালক সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-21 09:02:49', NULL, '2023-11-21 09:02:49'),
(1939, 1, 1, 4, 48, 'Mohammad Kamrul Hasan', '10', '01777029183', '', 'Mohimapur govt.primary.school, P.O: Khashrajbari, Code: 6710, Upo: Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-21 09:16:33', 1, '2023-11-21 09:19:57'),
(1940, 1, 1, 4, 47, 'খাদিজা বেগম প্রাঃশি', '10', '01710659005', '', '৯৫ নং আদমজী সঃপ্রাঃবি   জেলাঃ নারায়নগঞ্জ উপজেলাঃসদর ,সিদ্দিরগঞ্জ আদমজি কদমতলা MW  স্কুল সাথে', '৯৫ নং আদমজী সঃপ্রাঃবি', 1, 0, 'Active', 48, '2023-11-21 09:40:44', NULL, '2023-11-21 09:40:44'),
(1941, 1, 1, 4, 49, 'উপজেলা নির্বাহী অফিসার', '10', '01321134026', '', 'পিরোজপুর সদর, পিরোজপুর।  (সিও অফিস সংলগ্ন)। ', '', 1, 0, 'Active', 16, '2023-11-21 10:06:25', NULL, '2023-11-21 10:06:25'),
(1942, 1, 1, 4, 49, 'মোঃ জামাল উদ্দিন', '10', '01716856132', '', 'উত্তরা ৬ নাম্বার সেক্টর, ঢাকা', '', 1, 0, 'Active', 16, '2023-11-21 11:23:11', NULL, '2023-11-21 11:23:11'),
(1943, 1, 1, 4, 49, 'Adv. Atiqur Rahman Sagar', '10', '01712956689', '', '334/1 Nagua shesmoor, Sadar, Kishoreganj 2300', '', 1, 0, 'Active', 16, '2023-11-22 03:35:24', NULL, '2023-11-22 03:35:24'),
(1944, 1, 1, 4, 44, 'Forida Begum', '10', '01743660632', '', 'ঊপজেলাঃ সোনাতলা, জেলাঃ বগুড়া ', 'দাউদপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-22 04:09:27', NULL, '2023-11-22 04:09:27'),
(1945, 1, 1, 4, 41, 'মোঃ শহিদুল ইসলাম ', '10', '01714903095', '', 'বাকেরগন্জ , বরিশাল । ', '৪৩ নং চাটরা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-22 05:20:53', NULL, '2023-11-22 05:20:53'),
(1946, 1, 1, 4, 47, 'রিপন শেখ', '10', '01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি   লাইব্রেরি', 1, 0, 'Active', 48, '2023-11-22 05:31:50', NULL, '2023-11-22 05:31:50'),
(1947, 1, 1, 4, 47, 'রিপন শেখ', '10', '01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি   লাইব্রেরি', 1, 0, 'Active', 48, '2023-11-22 05:36:02', NULL, '2023-11-22 05:36:02'),
(1948, 1, 1, 4, 49, 'বিদ্যুৎ কান্তি রায়  প্রধান শিক্ষক ', '10', '01912850280', '', 'টুঙ্গিপাড়া, গোপালগঞ্জ', '', 1, 0, 'Active', 16, '2023-11-22 05:55:20', NULL, '2023-11-22 05:55:20'),
(1949, 1, 1, 4, 40, 'মো নুরুল ইসলাম', '10', '01713912817', '', 'ঠিকানাঃজিয়া লাইব্রেরী।  নাকতারা কালিবাড়ী বাজার     উপজেলাঃ  আশাসুনি ।     জেলাঃ সাতক্ষীরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-22 06:00:54', NULL, '2023-11-22 06:00:54'),
(1950, 1, 1, 4, 45, 'আবু নোমান', '10', '01718313571', '', 'পোস্ট অফিস- ফুলছড়ি শ্যামবাজার, কোড- ৪৩৯০, উপজেলা- বাঁশখালী, জেলা- চট্টগ্রাম', 'ছেলবন সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-22 06:23:51', NULL, '2023-11-22 06:23:51'),
(1951, 1, 1, 4, 45, 'ফজলুল করিম ( প্রধান শিক্ষক )', '10', '01812374290', '', 'পোস্ট অফিস- নাপোড়া বাজার, কোড- ৪৩৯০, উপজেলা- বাঁশখালী, জেলা- চট্টগ্রাম', 'জঙ্গল নাপোড়া  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-22 07:05:09', NULL, '2023-11-22 07:05:09'),
(1952, 1, 1, 4, 45, 'মো : রবিউল ইসলাম ( প্রধান শিক্ষক )', '10', '01922717924', '', 'পোস্ট অফিস- নোহাটা , কোড- ৭৬৩২, উপজেলা- মোহাম্মদপুর, জেলা- মাগুরা', '৯৮ নং ভাটুদহ  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-22 07:53:08', NULL, '2023-11-22 07:53:08'),
(1953, 1, 1, 4, 45, 'মাহবুবুর রহমান ( প্রধান শিক্ষক )', '10', '01813287507', '', 'পোস্ট অফিস- দেবকরা, কোড- ৩৬২০, উপজেলা- শাহরাস্তি, জেলা- চাঁদপুর', 'দক্ষিন দেবকরা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-22 08:16:19', NULL, '2023-11-22 08:16:19'),
(1954, 1, 1, 4, 49, 'সুজাতা', '10', '01815135201', '', 'রামগড় খাগড়াছড়ি পার্বত্যজেলা ', '', 1, 0, 'Active', 16, '2023-11-22 08:35:49', NULL, '2023-11-22 08:35:49'),
(1955, 1, 1, 4, 49, ' Meskat Hosen', '10', '01611902222', '', 'কলাপাড়া পটুয়াখালী', '', 1, 0, 'Active', 16, '2023-11-22 08:48:38', NULL, '2023-11-22 08:48:38'),
(1956, 1, 1, 4, 43, ' শায়েলা বেগম', '10', '01719-200970', '', ' ঠিকানা: শাইলট্টি রাইগ্রাম সরকারী প্রাথমিক বিদ্যালয়     উপজেলাঃ পাচবিবি, জেলাঃজয়পুরহাট ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-22 09:05:23', NULL, '2023-11-22 09:05:23');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1957, 1, 1, 4, 43, 'কামরুন্নাহার', '10', '01725-443043', '', 'ঠিকানা:মধ্য অরনকোলা সরকারী প্রাথমিক বিদ্যালয়    উপজেলাঃঈশ্বরদী জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-22 09:34:00', NULL, '2023-11-22 09:34:00'),
(1958, 1, 1, 4, 48, 'Mohammad Moniruzzaman', '10', '01799769631', '', 'K.K.Kodalia.govt.primary.school, P.O: Chowhali Degree College, Code: 1930, Upo: Chowhali, Dis: Shira', 'School', 1, 0, 'Active', 47, '2023-11-22 09:50:09', NULL, '2023-11-22 09:50:09'),
(1959, 1, 1, 4, 48, 'Abu Raihan', '10', '01722804402', '', 'Beila govt.primary.school, P.O: Lohani Shagor degee, Code: 1984, Upo: Ghatail, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-22 10:01:48', NULL, '2023-11-22 10:01:48'),
(1960, 1, 1, 4, 47, 'দিবাশিষ কান্তি প্রাঃবিঃ', '10', '01812541216', '', 'জেলাঃ খাগড়াছরি  উপজেলাঃ মানিক ছরি  পোস্টঃমানিকছরি ৪৪৬০', 'সাপমারা সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-22 10:19:51', NULL, '2023-11-22 10:19:51'),
(1961, 1, 1, 4, 49, 'মনি, ম্যাডাম', '10', '01752713399', '', 'মোল্যার বাজার। ভেদরগঞ্জ, শরীয়ত পুর।', '', 1, 0, 'Active', 16, '2023-11-22 10:39:29', NULL, '2023-11-22 10:39:29'),
(1962, 1, 1, 4, 47, 'মোঃ রেজাউল করিম প্রাঃশি', '10', '01716572976', '', 'রোমারি মডেল সঃপ্রাঃবিঃ জেলাঃকুঁড়িগ্রাম  উপজেলাঃরোমারি  ', 'রোমারি মডেল সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-22 10:49:13', NULL, '2023-11-22 10:49:13'),
(1963, 1, 1, 4, 49, 'শুভ রুদ্র', '10', '01866190574', '', 'ঠিকানা:কুতুপালং, উখিয়া, কক্সবাজার', '', 1, 0, 'Active', 16, '2023-11-22 12:05:28', NULL, '2023-11-22 12:05:28'),
(1964, 1, 1, 4, 49, 'উম্মে আতিয়া', '10', '01774558942', '', 'চাঁপাইনবাবগন্জ  সদর চাঁপাইনবাবগঞ্জ।  সুন্দর বন কুরিয়ার  বিশ্ব রোড শাখা । ', '', 1, 0, 'Active', 16, '2023-11-23 04:11:00', NULL, '2023-11-23 04:11:00'),
(1965, 1, 1, 4, 49, 'বদরুল হাসান ছুরুক', '10', '01727240559', '', 'শতক নতুন বাজার উপজেলা: নবীগঞ্জ, হবিগঞ্জ, সিলেট হায়ওয়ে, পোস্টঅফিস: লো-গাও ৩৩১০', '', 1, 0, 'Active', 16, '2023-11-23 04:38:09', NULL, '2023-11-23 04:38:09'),
(1966, 1, 1, 4, 49, 'শোওকত আলী ', '10', '01812741319', '', 'টেকনাফ সদর চট্রগ্রাম ', '', 1, 0, 'Active', 16, '2023-11-23 05:08:50', NULL, '2023-11-23 05:08:50'),
(1967, 1, 1, 4, 45, 'নিউ পুথিঘর লাইব্রেরী', '10', '01684295917', '', 'শ্রীমঙ্গল, মৌলভীবাজার', 'লাইব্রেরী', 1, 0, 'Active', 45, '2023-11-23 05:34:59', NULL, '2023-11-23 05:34:59'),
(1968, 1, 1, 4, 41, 'নাজমুন নাহার ', '10', '01715295254', '', 'মুলাদি ,বরিশাল ।', '৯ নং চরসাহেবরামপুর  সরকারি প্রথমিক  বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-23 05:45:58', NULL, '2023-11-23 05:45:58'),
(1969, 1, 1, 4, 49, 'সানে ইমরান', '10', '01786255006', '', 'শাহাজালাল বিশ্ববিদ্যালয় সদর সিলেট', '', 1, 0, 'Active', 16, '2023-11-23 05:57:42', NULL, '2023-11-23 05:57:42'),
(1970, 1, 1, 4, 49, 'নাসিম খান ', '10', '01748570097', '', ' সুন্দরবন কুরিয়ার, ময়মনসিংহ  সদর', '', 1, 0, 'Active', 16, '2023-11-23 06:05:27', NULL, '2023-11-23 06:05:27'),
(1971, 1, 1, 4, 49, 'মোহাম্মদ আনিসুর রহমান ', '10', '01845090417', '', 'বেটারি গলি দামপাড়া চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-11-23 06:08:54', NULL, '2023-11-23 06:08:54'),
(1972, 1, 1, 4, 49, 'সুলতানুর রহমান ', '10', '01714427075', '', 'পূর্ব দরগাহ মহল্লা,মৌলভীবাজার  সিলেট', '', 1, 0, 'Active', 16, '2023-11-23 06:11:46', NULL, '2023-11-23 06:11:46'),
(1973, 1, 1, 4, 45, 'মো : হাফেজ আহম্মদ ( প্রধান শিক্ষক )', '10', '01816876797', '', 'পোস্ট অফিস- ফরিদগঞ্জ, কোড- ৩৬৫০, উপজেলা- ফরিদগঞ্জ, জেলা- চাঁদপুর', 'দক্ষিন বড়ালি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-23 07:23:54', NULL, '2023-11-23 07:23:54'),
(1974, 1, 1, 4, 40, 'বক্কিম চন্দ্র রায়', '10', '01720334875', '', 'স্কুলের নামঃ বালাগ্রাম ইউ.সি. সঃপ্রাঃবিঃ,    পোস্টঃবালাগ্রাম ,পোস্ট কোড ৫৩৩০    উপজেলাঃ জলঢাকা    জে', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-23 07:39:10', NULL, '2023-11-23 07:39:10'),
(1975, 1, 1, 4, 45, 'আমির হোসেন ( প্রধান শিক্ষক )', '10', '01690008585 /01818357315', '', 'পোস্ট অফিস- পুইছড়ি, কোড- ৪৩৯০, উপজেলা- বাঁশখালী, জেলা- চট্টগ্রাম', 'পুইছড়ি ছোবহানিয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-23 08:14:09', NULL, '2023-11-23 08:14:09'),
(1976, 1, 1, 4, 44, 'বিউটি দাস (প্রধান শিক্ষক )', '10', '01813286143', '', 'পোস্ট অফিস- কাস্টমস একাডেমী, কোড- ৪২১৯, উপজেলা- পাহারতলী, জেলা- চট্টগ্রাম', 'পেয়ারী মোহন সেন সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-23 09:16:17', NULL, '2023-11-23 09:16:17'),
(1977, 1, 1, 4, 44, 'মাসুদুর রহমান ( প্রধান শিক্ষক )', '10', '01757838316', '', 'পোস্ট অফিস- বিনাহালি, কোড- ৫৮৯২, উপজেলা- দুপচাচিয়া , জেলা- বগুড়া', 'অরগাড়ী সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-23 09:23:41', NULL, '2023-11-23 09:23:41'),
(1978, 1, 1, 4, 40, 'কায়েস ', '10', '01615369414 ', '', 'চট্রগ্রাম, চকবাজার ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-23 09:38:17', NULL, '2023-11-23 09:38:17'),
(1979, 1, 1, 4, 45, 'সাবনিা', '10', '01324711319', '', 'ইউনুস সেন্টার, লেভেল- ৮, দিলকুশা, মতিজিল', '', 1, 0, 'Active', 45, '2023-11-23 10:14:46', NULL, '2023-11-23 10:14:46'),
(1980, 1, 1, 4, 40, 'মোসা নাসরিন বেগম', '10', '01749250293', '', 'কুড়িগ্রাম বিশেষ বিদ্যালয়,কুড়িগ্রাম সদর।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-23 10:28:28', NULL, '2023-11-23 10:28:28'),
(1981, 1, 1, 4, 49, 'মো: সেকান্তর মিয়া ', '10', ' 01911111613', '', 'কর্ণফুলী থানা, চট্রগ্রাম।', '', 1, 0, 'Active', 16, '2023-11-23 10:31:03', NULL, '2023-11-23 10:31:03'),
(1982, 1, 1, 4, 48, 'Mohammad Altab Hossain', '10', '01724130402', '', 'P.O: Chowhali Degree College, Upo: Chowhali, Dis: Shirajganj', 'Khashpukhuria Uttorpara.govt.primary.school', 1, 0, 'Active', 47, '2023-11-23 10:59:26', NULL, '2023-11-23 10:59:26'),
(1983, 1, 1, 4, 43, 'মোহাম্মদ মোকাদ্দেস ইবনে সালাম', '10', '01740339798', '', 'ঠিকানাঃউপজেলা শিক্ষা অফিস কার্যালয়, উপঃ ঠাকুরগাও সদর, জেলাঃ ঠাকুরগাও', 'সহকারী উপজেলা শিক্ষা অফিসার', 1, 0, 'Active', 41, '2023-11-23 11:25:41', NULL, '2023-11-23 11:25:41'),
(1984, 1, 1, 4, 49, 'Nandita Chowdhury', '10', '01828842344', '', 'বান্দরবন লামা উপজেলা -বড়নুনারবিল ৭ং পৌরষভা ।', '', 1, 0, 'Active', 16, '2023-11-23 11:55:24', NULL, '2023-11-23 11:55:24'),
(1985, 1, 1, 4, 42, 'Malek Gazi', '10', '01716168479', '', 'Purbo Shofipur Model Govt Primary School , Bamona , Borguna.', 'Head Teacher', 1, 0, 'Active', 42, '2023-11-25 04:00:16', NULL, '2023-11-25 04:00:16'),
(1986, 1, 1, 4, 49, 'Sajib Kazi ', '10', ' 01770246116', '', ' Brahmanbaria ,  Nabinaghar,  Bidyakut,  Shamantaghar ( সেমন্তঘর)', '', 1, 0, 'Active', 16, '2023-11-25 04:13:26', NULL, '2023-11-25 04:13:26'),
(1987, 1, 1, 4, 42, 'Malek Gazi', '10', '01716168479', '', 'Purbo Shofipur Model Govt Primary School , Bamona , Borguna.', 'head teacher', 1, 0, 'Active', 42, '2023-11-25 04:17:23', NULL, '2023-11-25 04:17:23'),
(1988, 1, 1, 4, 49, 'Md Sirajul Islam ', '10', '01712324182', '', 'Norshingpur bazar, chhatak sylhet, sunamganj, chhatak Factory Zone', '', 1, 0, 'Active', 16, '2023-11-25 05:30:22', NULL, '2023-11-25 05:30:22'),
(1989, 1, 1, 4, 49, 'নিক্কন  দে', '10', '01758766622', '', 'নজরুল  মোবাইল জোন। জলি ম্যানসন।বড়লেখা, মৌলভীবাজার।', '', 1, 0, 'Active', 16, '2023-11-25 07:20:42', NULL, '2023-11-25 07:20:42'),
(1990, 1, 1, 4, 49, 'মোহাম্মদ উল্লাহ ', '10', '01812366787', '', 'কোরিয়ার  কলাতলি মোড় কক্সবাজার', '', 1, 0, 'Active', 16, '2023-11-25 08:01:16', NULL, '2023-11-25 08:01:16'),
(1991, 1, 1, 4, 44, 'লিটন চন্দ্র সূএাধর', '10', '01816358088', '', 'ঠিকানা: উপজেলা- সন্দ্বীপ, জেলা: চট্টগ্রাম', 'সহকারী  উপজেলা শিক্ষা অফিসার', 1, 0, 'Active', 44, '2023-11-25 08:05:50', NULL, '2023-11-25 08:05:50'),
(1992, 1, 1, 4, 49, 'কাওছার ', '10', '01615459426', '', 'জেলা : পটুয়াখালী  উপজেলা : কলাপাড়া ইউনিয়ন : ধানখালী ফুলতলি বাজার', '', 1, 0, 'Active', 16, '2023-11-25 08:09:54', NULL, '2023-11-25 08:09:54'),
(1993, 1, 1, 4, 44, 'রাজিয়া সুলতানা ( প্রধান শিক্ষক )', '10', '01613009248', '', 'পোস্ট অফিস- হারাগাছ পৌরসভা, কোড- ৫৪৪১, উপজেলা- কাউনিয়া, জেলা- রংপুর', 'হারাগাছ ইসলামীয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-25 08:13:11', NULL, '2023-11-25 08:13:11'),
(1994, 1, 1, 4, 40, 'জোছনা ফটোস্টাট', '10', '01710153470', '', 'উপজেলা গেট গফোরগাও ময়মনসিং ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-25 08:14:28', NULL, '2023-11-25 08:14:28'),
(1995, 1, 1, 4, 44, 'সাহানাজ সুলতানা সিদ্দিকা', '10', '01710871613', '', 'ঠিকানা- কাউনিয়া, রংপুর', 'কাচুঁ সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-25 08:25:27', NULL, '2023-11-25 08:25:27'),
(1996, 1, 1, 4, 48, 'Rupali Khatun', '10', '01746242211', '', 'Boroichara.govt.primary.school, P.O: Malainogor, Code: 7610,Upo: Shreepur, Dis: Magura', 'School', 1, 0, 'Active', 47, '2023-11-25 08:30:46', NULL, '2023-11-25 08:30:46'),
(1997, 1, 1, 4, 49, ' মাসুদ রানা ', '10', '01882926570', '', 'পশ্চিম বালু খালি,  পান বাজার পুলিশ ক্যাম্প, উখিয়া, কক্সবাজার।', '', 1, 0, 'Active', 16, '2023-11-25 08:37:50', NULL, '2023-11-25 08:37:50'),
(1998, 1, 1, 4, 44, 'নিলুফার মঈন ,প্রধান শিক্ষক ', '10', '01717277648', '', 'ডাকঘরঃ ভগিরথ মাছহাড়ী,পোস্ট কোডঃ ৫৪৪০,উপজেলাঃকাউনিয়া,জেলাঃ রংপুর', 'মাছহারী সরকারি প্রাথমিক বিদ্যাময়', 1, 0, 'Active', 44, '2023-11-25 11:07:25', NULL, '2023-11-25 11:07:25'),
(1999, 1, 1, 4, 47, 'আবদুল মোতালেব হোসেন প্রাঃশি', '10', '01911521261', '', 'পাহাড়তলি সঃপ্রাঃবিঃ জেলাঃ কুড়িগ্রাম উপজেলাঃ চর রাজিব পুর  বটতলা ', 'পাহাড়তলি সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-26 04:29:50', NULL, '2023-11-26 04:29:50'),
(2000, 1, 1, 4, 49, 'রিমন ', '10', '01781786595', '', 'র‍্যাব-৯ সিলেট গোলাপগঞ্জ ', '', 1, 0, 'Active', 16, '2023-11-26 04:30:52', NULL, '2023-11-26 04:30:52'),
(2001, 1, 1, 4, 45, 'মোহাম্মদ শহীদ উল্লাহ ( প্রধান শিক্ষক )', '10', '01712736080/ 01814873407', '', 'গ্রাম- পশ্চিম পুইছড়ি, পোস্ট অফিস- পুইছড়ি, কোড- ৪৩৯০, উপজেলা- বাঁশখালী, জেলা- চট্টগ্রাম (প্রেমবাজার ম', 'পুইছড়ি কাদেরিয়া  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-26 05:50:01', NULL, '2023-11-26 05:50:01'),
(2002, 1, 1, 4, 40, 'হীরা পাবলিকেশন্স', '10', '01557334738', '', 'হীরা পাবলিকেশন্স,আন্দারকিল্লা,চট্টগ্রাম', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-26 06:02:09', NULL, '2023-11-26 06:02:09'),
(2003, 1, 1, 4, 46, 'আজহারুল ইসলাম ', '10', '01718726460', '', 'ঠিকানা- ধলা সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- তাড়াইল, জেলা - কিশোরগঞ্জ ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-11-26 06:03:36', NULL, '2023-11-26 06:03:36'),
(2004, 1, 1, 4, 49, 'মো- মোবারক হোসেন ', '10', '01714781955', '', 'চাঁপাইনবাবগঞ্জ জেলা,নাছল উপজেলা,  নাচোল দুলার সা:প্রা:বিদ্যা:', '', 1, 0, 'Active', 16, '2023-11-26 06:10:01', NULL, '2023-11-26 06:10:01'),
(2005, 1, 1, 4, 42, 'Nripen Chondro Kor', '10', '01718647597', '', 'Muktagacha, mymensing, Post office : muktagacha, code : 2210', 'head teacher', 1, 0, 'Active', 42, '2023-11-26 06:11:11', NULL, '2023-11-26 06:11:11'),
(2006, 1, 1, 4, 41, 'মোঃ রোকুনুজ্জামান ', '10', '01726735518', '', 'সাটুরিয়া , মানিকগন্জ', '৫ নং গোপালপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-26 06:33:25', NULL, '2023-11-26 06:33:25'),
(2007, 1, 1, 4, 49, 'মো- আনোয়ার হোসেন', '10', '0 1717603347', '', 'জেলা-চাদপুর উপজেলা-কচুয়া, ৬৮ নং  আকানিয়া দক্ষিণ সা: প্রা: বিদ্যা', '', 1, 0, 'Active', 16, '2023-11-26 08:16:59', NULL, '2023-11-26 08:16:59'),
(2008, 1, 1, 4, 47, 'রাশেদুল ইসলাম প্রাঃশিঃ', '10', '01719515616', '', 'রোমারি আদশ সঃপ্রাঃবিঃ জেলাঃকুঁড়িগ্রাম  উপজেলাঃরোমারি  ', 'রোমারি আদশ সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-26 08:58:44', NULL, '2023-11-26 08:58:44'),
(2009, 1, 1, 4, 45, 'মো: ফারুক আহমেদ মজুমদার ( প্রধান শিক্ষক )', '10', '01715458523', '', 'ঠিকানা: দক্ষিন ঠাকুর বাজার, শাহরাস্তি, চাঁদপুর', 'মালরা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-26 09:39:45', NULL, '2023-11-26 09:39:45'),
(2010, 1, 1, 4, 43, 'নাজমা খাতুন', '10', '01734060808', '', 'ঠিকানাঃ নারায়নপুর সরকারী প্রাথমিক বিদ্যালয়, ডাকঃ হাটগুরুদাসপুর, কোডঃ ৬৪৪০, উপঃ গুরুদাসপুর, জেলাঃ নাট', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-26 11:03:34', NULL, '2023-11-26 11:03:34'),
(2011, 1, 1, 4, 49, ' এনামুল হক, প্র: শি: ', '10', '01719532323', '', 'রানীবাড়ী সরকারী প্রাথমিক বিদ্যালয়, পো: চাঁদপুর, উপজেলা:শিবগঞ্জ, জেল:চাঁপাইনবাবগঞ্জ,', '', 1, 0, 'Active', 16, '2023-11-27 03:41:38', NULL, '2023-11-27 03:41:38'),
(2012, 1, 1, 4, 42, 'Fojlul Hok', '10', '01718603213', '', '55 No. Samania Kanda Govt Primary School , Barhatta , Netrokona.', 'head teacher', 1, 0, 'Active', 42, '2023-11-27 03:41:40', NULL, '2023-11-27 03:41:40'),
(2013, 1, 1, 4, 44, 'সাজেদুল ইসলাম (প্রধান শিক্ষক)', '10', '01714609570', '', 'পোস্টঃবাঘা, কোডঃ ৬২৮০, উপজেলাঃ বাঘা, জেলাঃ রাজশাহি ', 'বেলগাছি ঢাকা চন্দ্রঘাতি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-27 03:51:46', NULL, '2023-11-27 03:51:46'),
(2014, 1, 1, 4, 49, 'তাপস চক্রবর্ত্তী, প্রধান শিক্ষক', '10', '01814-149524', '', ' লেলাং সরকারী প্রা্থমিক বিদ্যালয়, ফটিকছড়ি, বিবিরহাট সদর।', '', 1, 0, 'Active', 16, '2023-11-27 04:49:51', NULL, '2023-11-27 04:49:51'),
(2015, 1, 1, 4, 47, 'মোঃ আমিনুল ইসলাম   প্রাধান শিক্ষক', '10', '01821456868', '', 'বিদ্যালয়ঃএকসিত্যা পাড়া সরকারি প্রাথমিক বিদ্যালয় উপজেলাঃ মানিকছড়ি, জেলাঃখাগড়াছড়ি পোস্ট ,৪৪৬০', 'একসিত্যা পাড়া সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 48, '2023-11-27 04:57:04', NULL, '2023-11-27 04:57:04'),
(2016, 1, 1, 4, 42, 'Habibur Rahman', '10', '01723007709', '', ' Bilshingla Pran nath bari Govt Primary School , Muktagacha , mymensing.', 'head teacher', 1, 0, 'Active', 42, '2023-11-27 05:03:07', NULL, '2023-11-27 05:03:07'),
(2017, 1, 1, 4, 47, 'হেপি আক্তার ', '10', '01712596032', '', 'বিদ্যালয়ঃতেঘরিয়া সঃ প্রাঃ বিঃ জেলাঃ সুনামগঞ্জ , উপজেলাঃ জামালগঞ্জ ', 'তেঘরিয়া সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-11-27 05:44:11', NULL, '2023-11-27 05:44:11'),
(2018, 1, 1, 4, 47, 'মোঃ রুহুল আমিন', '10', '01729658593', '', 'সাফিজউদ্দিন সঃ প্রাঃ বিঃ জেলাঃসুনামগঞ্জ ,উপজেলাঃজামালগঞ্জ', 'সাফিজউদ্দিন সঃ প্রাঃ বিঃ ', 1, 0, 'Active', 48, '2023-11-27 05:51:01', NULL, '2023-11-27 05:51:01'),
(2019, 1, 1, 4, 40, 'মো নুরুল ইসলাম', '10', '01710033105', '', 'মেহেরপুর,সদর', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-27 06:09:56', NULL, '2023-11-27 06:09:56'),
(2020, 1, 1, 4, 46, 'CPDA', '10', '01709650863', '', 'Telecom Bhaban (level -10&11),53/1Box nagar, Zoo road, Dhaka-1216', 'Md. Maniruzzaman [ SCM department ]', 1, 0, 'Active', 46, '2023-11-27 06:32:46', NULL, '2023-11-27 06:32:46'),
(2021, 1, 1, 4, 40, 'জাকির হোসেন ', '10', '01718738173 ', '', 'সালমান লাইব্রেরী ,লালমোহন,ভোলা', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-27 06:37:05', NULL, '2023-11-27 06:37:05'),
(2022, 1, 1, 4, 42, 'abul kalam azad', '10', '01728012113', '', 'patra govt primary school', 'head teacher', 1, 0, 'Active', 42, '2023-11-27 06:51:04', NULL, '2023-11-27 06:51:04'),
(2023, 1, 1, 4, 42, 'abul kalam azad', '10', '01728012113', '', 'patra govt primary school , Purbodhola ,Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-11-27 06:52:47', NULL, '2023-11-27 06:52:47'),
(2024, 1, 1, 4, 49, 'রুমা বেগম, প্রধান শিক্ষক,', '10', '01796450184', '', 'গুতিয়াব সরকারি প্রাথমিক বিদ্যালয়,রুপগঞ্জ, নারায়নগঞ্জ', '', 1, 0, 'Active', 16, '2023-11-27 06:56:20', NULL, '2023-11-27 06:56:20'),
(2025, 1, 1, 4, 44, 'সাহানাজ সুলতানা সিদ্দিকা ', '10', '01710871613', '', 'ঊপজেলাঃ কাউনিয়া,জেলাঃ রংপুর', 'কাচু সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-27 07:07:42', NULL, '2023-11-27 07:07:42'),
(2026, 1, 1, 4, 49, 'Bilkis Akter', '10', '01710988343', '', 'ওরাইন সরকারি প্রাথমিক বিদ্যালয়, ওরাইন, চান্দিনা, কুমিল্লা', '', 1, 0, 'Active', 16, '2023-11-27 07:09:16', NULL, '2023-11-27 07:09:16'),
(2027, 1, 1, 4, 42, 'jakir hossain khan', '10', '01713962154', '', 'amtoli , borguna', 'head teacher', 1, 0, 'Active', 42, '2023-11-27 07:39:59', NULL, '2023-11-27 07:39:59'),
(2028, 1, 1, 4, 45, 'সাফিয়া খাতুন (প্রধান শিক্ষক )', '10', '01719855090', '', 'পোস্ট অফিস- হাড়িয়া, কোড- ৩৬২২, উপজেলা- শাহরাস্তি, জেলা- চাঁদপুর', 'ছিমাইল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-27 07:49:24', NULL, '2023-11-27 07:49:24'),
(2029, 1, 1, 4, 43, 'মাহিদুল হক', '10', '01718071429', '', 'ঠিকানাঃ অঙ্গিকার সরকারি প্রাথমিক বিদ্যালয়, উপজেলাঃ চুয়াডাঙ্গা সদর, জেলাঃ চুয়াডাঙ্গা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-27 09:38:26', NULL, '2023-11-27 09:38:26'),
(2030, 1, 1, 4, 46, 'Mosaraf Hossain', '10', '01721547986', '', 'ঠিকানা- লক্ষীপুর সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- কুলিয়াচর, জেলা - কিশোরগঞ্জ', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-11-27 10:55:42', NULL, '2023-11-27 10:55:42'),
(2031, 1, 1, 4, 49, 'Siddarth Sarkar', '10', '01614492347', '', 'সাতক্ষীরা পুলিশ লাইন সদর', '', 1, 0, 'Active', 16, '2023-11-27 11:59:58', NULL, '2023-11-27 11:59:58'),
(2032, 1, 1, 4, 49, 'সোবাস চন্দ্র বিশ্বাস', '10', '01718819888', '', ' পোড়াকান্দুলিয়া সরকারি প্র.বি., দোবাউড়া, মায়মনসিংহ', 'পোড়াকান্দুলিয়া সরকারি প্র.বি.', 1, 0, 'Active', 16, '2023-11-27 13:20:05', NULL, '2023-11-27 13:20:05'),
(2033, 1, 1, 4, 49, 'Adv. Atiqur Rahman Sagar', '10', '01843755333', '', '334/1 Nagua Shesmoor, Sadar Kishorganj 2300 Dhaka Bangladesh', '', 1, 0, 'Active', 16, '2023-11-28 03:17:34', NULL, '2023-11-28 03:17:34'),
(2034, 1, 1, 4, 40, 'সুফিয়া বেগম ', '10', '01713964594', '', 'স্কুলঃউত্তর আইচা সপ্রাবি,পোস্টঃউত্তর আইচা -৮০৩৪,উপঃচরফেশন,জেলাঃভোলা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-28 04:14:48', NULL, '2023-11-28 04:14:48'),
(2035, 1, 1, 4, 40, 'সুনীতি রানী আধিকারী', '10', '01704311253', '', 'স্কুলঃউঃমাদ্রাজ কাজীপাড়া সপ্রাবি,উপঃচরফেশন,জেলাঃভোলা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-28 04:32:44', NULL, '2023-11-28 04:32:44'),
(2036, 1, 1, 4, 49, 'মোহাম্মদ আরাফাত আলী শাহ্', '10', '01713683030', '', 'হাট রামপুর,  উপজেলা :বোচাগঞ্জ, জেলা:দিনাজপুর ', '', 1, 0, 'Active', 16, '2023-11-28 04:56:25', NULL, '2023-11-28 04:56:25'),
(2037, 1, 1, 4, 49, 'Professor Selina khatun', '10', '01712202428', '', 'Geography Department  Jessore Govt. Mohila College,  Jashore.', '', 1, 0, 'Active', 16, '2023-11-28 04:56:57', NULL, '2023-11-28 04:56:57'),
(2038, 1, 1, 4, 41, 'মোঃ খলিলুর রহমান ', '10', '01714478564', '', 'বানারীপাড়া , বরিশাল ।', '১২০ নং তেতলা শেরে বাংলা  সরকারি  প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-28 05:04:33', NULL, '2023-11-28 05:04:33'),
(2039, 1, 1, 4, 41, 'বিধান চন্দ্র রায় ', '10', '01721059204', '', 'বানারীপাড়া , বরিশাল ।', '১১৯ নং তেতলা পঞ্চগ্রাম সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-11-28 05:36:44', NULL, '2023-11-28 05:36:44'),
(2040, 1, 1, 4, 42, 'Maksuda Lima', '10', '01756104354', '', 'Alauddin Powro Govt Primary School, Muktagacha ,Mymensing', 'head teacher', 1, 0, 'Active', 42, '2023-11-28 05:41:59', NULL, '2023-11-28 05:41:59'),
(2041, 1, 1, 4, 40, 'মো আবুল কালাম আজাদী', '10', '01715110562/01857400036', '', 'চৌধুরী ভিলা ,২৬১ আহম্মদ মোল্লা সড়ক,রুপাতলি,বরিশাল', 'আইনজীবী', 1, 0, 'Active', 38, '2023-11-28 05:55:54', NULL, '2023-11-28 05:55:54'),
(2042, 1, 1, 4, 44, 'Mosaraf Hossain ', '10', '01721547986', '', 'উপজেলাঃ কুলিয়াচর,জেলাঃ কিশোরগঞ্জ ', 'ঠিকানাঃলক্ষীপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-28 05:58:59', NULL, '2023-11-28 05:58:59'),
(2043, 1, 1, 4, 42, 'jahanara begum', '10', '01714377335', '', 'Post Office : Mukta Gacha , Code : 2210 , Muktagacha , Mymensing', 'Upojela Shikkha Officer', 1, 0, 'Active', 42, '2023-11-28 08:46:18', NULL, '2023-11-28 08:46:18'),
(2044, 1, 1, 4, 41, 'অমর কৃষ্ণ রায়', '10', '01723177207', '', 'বানারীপাড়া , বরিশাল ।', '১২২ নং উওর বাওয়ালি সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-11-28 09:08:33', NULL, '2023-11-28 09:08:33'),
(2045, 1, 1, 4, 47, 'মোঃ লোকমান হোসেন', '10', '01718572619', '', 'উত্তর বাগদা সমিতি বাজার সঃ প্রাঃবিঃ জেলাঃ নোয়াখালী উপজেলাঃ সুবনচর', 'উত্তর বাগদা সমিতি বাজার সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-28 09:35:43', NULL, '2023-11-28 09:35:43'),
(2046, 1, 1, 4, 47, 'আরজুমান আরা', '10', '01714805918', '', ' অন্তরপুর  সঃ প্রাঃবিঃ জেলাঃ নোয়াখালী উপজেলাঃবেগুমগঞ্জ', ' অন্তরপুর  সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-28 09:47:12', NULL, '2023-11-28 09:47:12'),
(2047, 1, 1, 4, 49, 'ইমরান হোসেন ', '10', '01724989947', '', 'সুন্দরবন কুরিয়ার, কুমারখালি উপজেলা শাখা। কুমারখালি, কুষ্টিয়া।', '', 1, 0, 'Active', 16, '2023-11-28 10:39:54', NULL, '2023-11-28 10:39:54'),
(2048, 1, 1, 4, 45, 'আয়েশা সিদ্দিকা ( প্রধান শিক্ষক )', '10', '01816078619', '', ' উপজেলা- লাকসাম, জেলা- কুমিল্লা', 'রামপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-28 10:44:39', NULL, '2023-11-28 10:44:39'),
(2049, 1, 1, 4, 47, 'সামিয়া লাইব্রেরি', '10', '01676567362', '', 'সামিয়া লাইব্রেরি জেলাঃনারায়নগঞ্জ ,উপজেলাঃসোনারগাও ', 'সামিয়া লাইব্রেরি', 1, 0, 'Active', 48, '2023-11-28 11:24:31', NULL, '2023-11-28 11:24:31'),
(2050, 1, 1, 4, 49, 'মোঃ আলাউদ্দিন মোল্লা প্রধান শিক্ষক', '10', ' 01913715984', '', 'জাহানাবাদ সরকারি প্রাথমিক বিদ্যালয় গোলারটেক(দারুসসালাম থানার পাশে) মিরপুর -১,ঢাকা-১২১৬', '', 1, 0, 'Active', 16, '2023-11-28 12:01:31', NULL, '2023-11-28 12:01:31'),
(2051, 1, 1, 4, 49, 'Irtija Mustoba', '10', '01743278548', '', 'Chairman gata, Bahaddarbari, Chattogram', '', 1, 0, 'Active', 16, '2023-11-29 03:42:32', NULL, '2023-11-29 03:42:32'),
(2052, 1, 1, 4, 40, 'সিরাজুম মুনীর চৌধুরী ', '10', '01743636078', '', 'ঝালোকাঠি সদর, (কলেজ মোড় শাখা)', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-29 03:54:51', NULL, '2023-11-29 03:54:51'),
(2053, 1, 1, 4, 49, 'রেকসনা বালা রায়', '10', '01961960196', '', 'প্রধান শিক্ষক। আরব আলী আইডিয়াল সরকারি প্রাথমিক বিদ্যালয়।মানিকার হাট।বোরহানউদ্দিন, ভোলা।', '', 1, 0, 'Active', 16, '2023-11-29 04:39:29', NULL, '2023-11-29 04:39:29'),
(2054, 1, 1, 4, 42, 'jahanara begum', '10', '01714377335', '', 'Muktagacha, mymensing, Post office : muktagacha, code : 2210', 'Upojela Shikkha Officer', 1, 0, 'Active', 42, '2023-11-29 05:52:46', NULL, '2023-11-29 05:52:46'),
(2055, 1, 1, 4, 42, 'Abdul Lotif', '10', '01719270809', '', 'Dud Kumra Govt Primary school. Kumarkhali , Kustia', 'head teacher', 1, 0, 'Active', 42, '2023-11-29 05:57:14', NULL, '2023-11-29 05:57:14'),
(2056, 1, 1, 4, 40, 'সিরাজুম মুনীর চৌধুরী', '10', '01743636078', '', ' ঝালোকাঠি সদর, (কলেজ মোড় শাখা)', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-11-29 06:03:16', NULL, '2023-11-29 06:03:16'),
(2057, 1, 1, 4, 47, 'শাহিদা আক্তার প্রাঃশিঃ', '10', '01712070597', '', '৪৭ নং খানপুর বালিকা সঃ প্রাঃ বিঃ জেলাঃনারায়নগঞ্জ উপজেলাঃসদর  ৫নং খানপুর', '৪৭ নং খানপুর বালিকা সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-11-29 06:57:44', NULL, '2023-11-29 06:57:44'),
(2058, 1, 1, 4, 43, 'এস এম আব্দুর রব', '10', '01718-659704, 01774-666631', '', 'ঠিকানা:বনওয়ারীনগর মডেল সরকারি প্রাথমিক বিদ্যালয়     উপজেলাঃফরিদপুর, জেলাঃপাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-29 07:42:11', NULL, '2023-11-29 07:42:11'),
(2059, 1, 1, 4, 43, 'লায়লা আরজুমান আরা', '10', '017161-80821', '', 'ঠিকানা: মালিথিয়া সরকারী প্রাথমিক বিদ্যালয়    উপজেলাঃ শৈলকূপা, জেলাঃ ঝিনাইদহ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-29 07:50:30', NULL, '2023-11-29 07:50:30'),
(2060, 1, 1, 4, 43, 'আব্দুল মোত্তালিব খান', '10', '01718-934232', '', 'ঠিকানা:৫৭ নং বনকোলা-২ সরকারী প্রাথমিক বিদ্যালয় ,ডাকঘরঃবনকোলা, কোডঃ৬৬৬২,   উপজেলাঃ সুজানগর, জেলাঃ পাব', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-29 08:01:08', NULL, '2023-11-29 08:01:08'),
(2061, 1, 1, 4, 47, 'আবদুল রশিদ প্রাঃশিঃ', '10', '01719823385', '', 'মা কম্পিউটার জেলাঃ কুড়িগ্রাম  উপজেলাঃউলিপুর ,ইউনিয়নঃদলদলিয়া', 'করপুরা করিমিয়া সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-29 08:06:42', NULL, '2023-11-29 08:06:42'),
(2062, 1, 1, 4, 49, 'ইকরা আক্তার লাবণ্য', '10', '01704621355', '', 'গ্রাম সৈয়দটুলা উপজেলা: সরাইল জেলা: ব্রাহ্মণবাড়িয়া ', '', 1, 0, 'Active', 16, '2023-11-29 08:11:18', NULL, '2023-11-29 08:11:18'),
(2063, 1, 1, 4, 41, 'মোঃ সাখাওয়াত হোসেন ', '10', '01717556094', '', 'মধুখালি ,ফরিদপুর ', '৩১ নং ভূষনা লক্ষন সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-11-29 09:44:09', NULL, '2023-11-29 09:44:09'),
(2064, 1, 1, 4, 48, 'Shamsunnahar', '10', '01764927275', '', 'Malirchala govt.primary.school, P.O:Shagor deghee, Code:1984,Upo:Ghatail,Dis: Tangail ', 'School', 1, 0, 'Active', 47, '2023-11-29 11:38:53', NULL, '2023-11-29 11:38:53'),
(2065, 1, 1, 4, 49, 'মোঃ হেলাল ফরাজী ', '10', '01715249339', '', 'পটুয়াখালী পুলিস লাইন্স সদর ', '', 1, 0, 'Active', 16, '2023-11-29 12:24:03', NULL, '2023-11-29 12:24:03'),
(2066, 1, 1, 4, 47, 'মহিদুল হক প্রাঃশি', '10', '01621858195', '', 'জেলাঃরাঙ্গামাটি  উপজেলাঃ তবলছরি সদর ', 'কুড়ামারা   সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-30 04:10:32', NULL, '2023-11-30 04:10:32'),
(2067, 1, 1, 4, 48, 'Nasima Khatun', '10', '01720068293', '', 'Kurmushi.govt.primary.school, Upo:Ghatail, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-30 04:47:18', NULL, '2023-11-30 04:47:18'),
(2068, 1, 1, 4, 48, 'Md.Shafikul Islam', '10', '01912029328', '', 'P.O:Chowhali Degree College, Code: 1930, Upo:Chowhali,Dis: Shirajganj', 'Chorkurki Poshchimpara.govt.primary.school, ', 1, 0, 'Active', 47, '2023-11-30 04:59:42', 1, '2023-11-30 05:19:53'),
(2069, 1, 1, 4, 48, 'Mahmuda Khatun', '10', '01710053299', '', 'Rampur Hazipur.govt.primary school, Upo: Ghatail, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-30 05:12:15', NULL, '2023-11-30 05:12:15'),
(2070, 1, 1, 4, 48, 'Johurul Islam Talukdar', '10', '01749836369', '', 'Pugli.govt.primary.school, P.O: Bangora, Code:1970, Upo: Kalihati, Dis: Shirajganj ', 'School', 1, 0, 'Active', 47, '2023-11-30 05:49:05', NULL, '2023-11-30 05:49:05'),
(2071, 1, 1, 4, 41, 'কাজি রুহুল মতিন', '10', '01714896881', '', '', 'শুভ প্রিন্ট মিডিয়া ', 1, 0, 'Active', 43, '2023-11-30 06:30:23', NULL, '2023-11-30 06:30:23'),
(2072, 1, 1, 4, 47, ' আনার কলি', '10', '01736050599', '', 'শরিফপুর পকেট সঃ প্রাঃ বিঃ জেলাঃসুনামগঞ্জ উপজেলাঃজামালগঞ্জ ,নতুন পাড়া কৃষ্ণ তলা', 'শরিফপুর পকেট সঃ প্রাঃ বিঃ ', 1, 0, 'Active', 48, '2023-11-30 06:50:33', NULL, '2023-11-30 06:50:33'),
(2073, 1, 1, 4, 49, 'Samresh', '10', '0 1812-355611', '', 'চর ডাক্তার আশ্রম সরকারি প্রাথমিক বিদ্যালয়, রামগতি,  লক্ষ্মীপুর চর আলেকজান্ডার।', '', 1, 0, 'Active', 16, '2023-11-30 08:48:15', NULL, '2023-11-30 08:48:15'),
(2074, 1, 1, 4, 48, 'Md. Alamgir', '10', '01708448988', '', 'Jhaudagi.govt.primary.school, Upo: Laxmipur Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-11-30 08:51:35', 1, '2023-11-30 09:04:15'),
(2075, 1, 1, 4, 40, 'মর্ডান লাইব্রেরী', '10', '01795248285', '', 'মর্ডান লাইব্রেরী ,ডাকবাংলা শাখা,খুলনা সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-11-30 09:18:03', NULL, '2023-11-30 09:18:03'),
(2076, 1, 1, 4, 49, 'নাম: ফরিদা আক্তার', '10', '+8801885569915', '', '১২১ নং গির্দা চৌধুরী পাড়া, আলহাজ্ব নজরুল ইসলাম বাবু  সরকারি প্রাথমিক বিদ্যালয়  - আড়াইহাজার উপজেলা -', '', 1, 0, 'Active', 16, '2023-11-30 09:30:20', NULL, '2023-11-30 09:30:20'),
(2077, 1, 1, 4, 47, 'রিপন শেখ', '10', '01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি লাইব্রেরি', 1, 0, 'Active', 48, '2023-11-30 09:46:51', NULL, '2023-11-30 09:46:51'),
(2078, 1, 1, 4, 47, 'শিরীন খাতুন', '10', '01718967975', '', 'জেলাঃ  টাঙ্গাইল উপজেলাঃঘাটাইল পোস্টঃখিলগাতি এতিমখানা  কোডঃ১৯৮০', 'নুচিয়া মামুদপুর সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-11-30 10:51:19', NULL, '2023-11-30 10:51:19'),
(2079, 1, 1, 4, 48, 'Md. Azharul Islam Mia', '10', '01749693010', '', 'Jugirkokha(Bakpara) govt.primary.school, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-30 11:02:09', NULL, '2023-11-30 11:02:09'),
(2080, 1, 1, 4, 48, 'Hanif Mia', '10', '01863938621', '', 'Ramkrishnopur govt.primary.school, Upo: Laxmipur Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-11-30 11:08:29', NULL, '2023-11-30 11:08:29'),
(2081, 1, 1, 4, 46, 'সাদিয়া খাতুন', '10', '01718726460', '', 'ঠিকানা- আ›` সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- তাড়াইল, জেলা - কিশোরগঞ্জ', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-11-30 11:12:50', NULL, '2023-11-30 11:12:50'),
(2082, 1, 1, 4, 45, 'তোফাজ্জল হোসেন ( প্রধান শিক্ষক )', '10', '01725328592', '', 'পোস্ট অফিস- দড়িহাতিল, কোড- 1996, উপজেলা- মধুপুর, জেলা- টাঙ্গাইল', 'জয়নাতলী সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-11-30 11:14:51', NULL, '2023-11-30 11:14:51'),
(2083, 1, 1, 4, 46, 'Sadia khatun ', '10', '01708433531', '', 'ঠিকানা-  আননদ সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- শিবগঞ্জ, জেলা - বগুড়া', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-11-30 11:15:35', NULL, '2023-11-30 11:15:35'),
(2084, 1, 1, 4, 48, 'Hosne Ara', '10', '01848239386', '', 'Shingar bari.govt.primary.school, P.O: Belutia, Code:1996, Upo: Modhupur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-11-30 11:26:12', NULL, '2023-11-30 11:26:12'),
(2085, 1, 1, 4, 45, 'তানজিলা ফাহমিদা ( প্রধান শিক্ষক )', '10', '01739894147', '', 'পোস্ট অফিস- শীবগঞ্জ, কোড- 5810, উপজেলা- শিবগঞ্জ, জেলা- বগুড়া', 'ভাসুবিহার সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-11-30 11:30:03', NULL, '2023-11-30 11:30:03'),
(2086, 1, 1, 4, 48, 'Abdur Rashid', '10', '01704512982', '', 'Konabari govt.primary. school, P.O: Betil  Hatkhola, Code: 6740, Upo: Chowhali, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-11-30 11:33:33', NULL, '2023-11-30 11:33:33'),
(2087, 1, 1, 4, 49, 'Humaun Kabir Himu', '10', '01923856525', '', 'আঠারো মাইল বাজার, ডুমুরিয়া, খুলনা', '', 1, 0, 'Active', 16, '2023-11-30 11:49:37', NULL, '2023-11-30 11:49:37'),
(2088, 1, 1, 4, 48, 'Saiful Islam', '10', '01741003518', '', 'Shalgrampur.govt.primary.school, P.O: Shakhipur, Code:1950, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-11-30 12:06:53', NULL, '2023-11-30 12:06:53'),
(2089, 1, 1, 4, 43, 'সালমা খাতুন', '10', '01719025776', '', 'ঠিকানাঃনাটিয়াবাড়ি সরকারী প্রাথমিক বিদ্যালয়, উপঃবেড়া, জেলাঃপাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-11-30 13:58:33', NULL, '2023-11-30 13:58:33'),
(2090, 1, 1, 4, 42, 'Abdus Sobhan', '10', '01717134429', '', 'MOHADEVPUR  MODEL GOVT PRIMARY SCHOOL, MOHADEVPUR, NOWGA.', 'head teacher', 1, 0, 'Active', 42, '2023-12-02 03:09:28', NULL, '2023-12-02 03:09:28'),
(2091, 1, 1, 4, 42, 'Jebunnesa Khatun', '10', '01724684089', '', 'Bawnia Govt Primary School ; Sultan Market , Bawnia , Dhaka.a', 'head teacher', 1, 0, 'Active', 42, '2023-12-02 03:20:41', NULL, '2023-12-02 03:20:41'),
(2092, 1, 1, 4, 45, 'রেবেকা সুলতানা', '10', '01717626828', '', 'পোস্ট অফিস- বগুড়া, কোড- ৫৪০০, উপজেলা- বগুড়া সদর, জেলা- বগুড়া', 'তেংরা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-12-02 03:26:13', NULL, '2023-12-02 03:26:13'),
(2093, 1, 1, 4, 44, 'অনন্ত কুমার চক্রবর্তী', '10', '01821287632', '', 'পোস্ট অফিস- সাতকানিয়া, কোড- ৪৩৮৬, উপজেলা- সাতকানিয়া, জেলা- চট্টগ্রাম', 'সোনাকানিয়া বণিক পারা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 44, '2023-12-02 03:37:39', NULL, '2023-12-02 03:37:39'),
(2094, 1, 1, 4, 49, 'তিথি', '10', '01717844961', '', 'Basa 20,road 11,sector 13', '', 1, 0, 'Active', 16, '2023-12-02 05:03:24', NULL, '2023-12-02 05:03:24'),
(2095, 1, 1, 4, 47, 'মৌখলেসুর  রাহমান প্রাঃ শিঃ', '10', '01719859142', '', 'জেলাঃকুড়িগ্রাম উপজেলাঃরাজারহাট  রেল স্টেশন ', 'পুটিকাটা সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-02 05:03:36', NULL, '2023-12-02 05:03:36'),
(2096, 1, 1, 4, 42, 'fojle Rabbi', '10', '01716071451', '', 'Amonto Govt Primary School , Potnitola  , Nowga .', 'head teacher', 1, 0, 'Active', 42, '2023-12-02 05:03:55', NULL, '2023-12-02 05:03:55'),
(2097, 1, 1, 4, 41, 'হাসিবুল হাসান ( জহির )', '10', '01712233484', '', 'পাথরঘাটা , বরগুনা । ', 'মের্সাস  জহির  লাইব্ররি  স্টেশনারি ', 1, 0, 'Active', 43, '2023-12-02 05:33:53', NULL, '2023-12-02 05:33:53'),
(2098, 1, 1, 4, 45, 'মকবুল আহমদে মজুমদার ( প্রধান শিক্ষক )', '10', '01815464535', '', 'চিটাগাং ম্যানশন ( সোনালী ব্যাংকের নিচে ), মধ্য বাজার, হাজীগঞ্জ, চাঁদপুর', 'পরানপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-02 06:37:35', NULL, '2023-12-02 06:37:35'),
(2099, 1, 1, 4, 47, 'রিপন শেখ', '10', '01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি   লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-02 07:11:31', NULL, '2023-12-02 07:11:31'),
(2100, 1, 1, 4, 41, 'আঃ মালেক ', '10', '01751022542', '', 'চরফেশন, ভোলা ', '৭৯ নং আমিনাবাদ কবি মোজাম্মেল হক  সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-02 10:50:54', NULL, '2023-12-02 10:50:54'),
(2101, 1, 1, 4, 48, 'Abul Kashem Mia', '10', '01934044811', '', 'Chatiachala.govt.primary.school, P.O: Shakhipur, Code:1950, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-02 11:04:30', NULL, '2023-12-02 11:04:30'),
(2102, 1, 1, 4, 46, 'Forib uddin ', '10', '01774438066', '', 'Sonatola, Bogura ', 'Library ', 1, 0, 'Active', 46, '2023-12-02 11:22:22', NULL, '2023-12-02 11:22:22'),
(2103, 1, 1, 4, 41, ' হোসনেয়ারা বেগম ', '10', '01717879421', '', 'হিজলা , বরিশাল ', '৮৮ নং উওর গুয়াবাড়িয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-03 03:18:06', NULL, '2023-12-03 03:18:06'),
(2104, 1, 1, 4, 41, 'মোঃ মজিবুর রহমান সরদার ', '10', '01726063920', '', 'হিজলা , বরিশাল ', '৮৩ নং ডাইয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-03 04:26:03', NULL, '2023-12-03 04:26:03'),
(2105, 1, 1, 4, 49, 'নুর মোহাম্মদ সুজন', '10', '01722305262', '', 'নবাবগঞ্জ বাজার(রানা টেলিকম) উপজেলা: ডিমলা জেলা: নীলফামারী', '', 1, 0, 'Active', 16, '2023-12-03 04:31:37', NULL, '2023-12-03 04:31:37'),
(2106, 1, 1, 4, 43, 'আবু হেনা মোস্তফা কামাল', '10', '01728-714814', '', 'ঠিকানাঃ ফরিদপুর নেছড়াপারা বিদ্যালয়, উপঃ ফরিদপুর, জেলাঃ পাবনা', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 41, '2023-12-03 04:51:54', NULL, '2023-12-03 04:51:54'),
(2107, 1, 1, 4, 45, 'মাইনুল ইসলাম ( প্রধান শিক্ষক )', '10', '01818926023', '', 'পোস্ট অফিস- আশ্রাফপুর, কোড- ৩৬৩২, উপজেলা- কচুয়া, জেলা- চাঁদপুর', '৯৪ নং মাসনীগাছা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-03 04:52:13', NULL, '2023-12-03 04:52:13'),
(2108, 1, 1, 4, 43, 'আফরোজা শামীম', '10', '01725-017056', '', 'ঠিকানাঃ ৭৮ নং শিশাটোলা বিদ্যালয়, উপঃ গোমস্তাপুর, জেলাঃ চাপাইনবাবগঞ্জ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 41, '2023-12-03 04:57:59', NULL, '2023-12-03 04:57:59'),
(2109, 1, 1, 4, 46, 'sima rani ', '10', '018050165507', '', 'ঠিকানা- খেরুয়াপারা সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- শিবগঞ্জ, জেলা - বগুরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-12-03 05:02:43', NULL, '2023-12-03 05:02:43'),
(2110, 1, 1, 4, 43, 'আল মামুন', '10', '01736-454665', '', 'ঠিকানাঃ সোনানগড় বিদ্যালয়, ডাকঃ এনায়েতপুর, কোডঃ ৬৩২০, উপঃ গোমস্তাপুর, জেলাঃ চাপাইনবাবগঞ্জ', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 41, '2023-12-03 05:05:05', NULL, '2023-12-03 05:05:05'),
(2111, 1, 1, 4, 45, 'দোলনচাপা ( প্রধান শিক্ষক )', '10', '01813166068', '', 'পোস্ট অফিস- কে.বি বাজার, কোড- ৪৩৯১, উপজেলা- বাঁশখালী, জেলা- চট্টগ্রাম', 'মধ্যম চেচুরিয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-03 05:06:03', NULL, '2023-12-03 05:06:03'),
(2112, 1, 1, 4, 49, 'শামছুরনাহার ', '10', '01725719204', '', 'ফরিদপুর সদর জেলা । ', '', 1, 0, 'Active', 16, '2023-12-03 05:06:55', NULL, '2023-12-03 05:06:55'),
(2113, 1, 1, 4, 43, 'আনোয়া্রা খাতুন', '10', '01711143407', '', 'ঠিকানাঃ বারোমাসা সরকারি প্রাথমিক বিদ্যালয়, উপঃ কোটচাদপুর, জেলাঃ ঝিনাইদহ', 'প্রধান  শিক্ষক', 1, 0, 'Active', 41, '2023-12-03 05:15:35', NULL, '2023-12-03 05:15:35'),
(2114, 1, 1, 4, 45, 'শাহাআলম মজুমদার ( প্রধান শিক্ষক )', '10', '01720209416', '', 'ঠিকানা- দক্ষিন বাইপাস, লাকসাম , কুমিল্লা', 'গাজীমুরা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-03 05:18:49', NULL, '2023-12-03 05:18:49'),
(2115, 1, 1, 4, 43, 'খাইরুল ইসলাম', '10', '01718-077164', '', 'ঠিকানা: চিনিয়াতলা সরকারী প্রাথমিক বিদ্যালয়, উপ: গোমস্তাপুর, জেলা: চাপাইনবাবগঞ্জ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-03 05:39:07', NULL, '2023-12-03 05:39:07'),
(2116, 1, 1, 4, 41, 'মোঃ নজরুল ইসলাম ', '10', '01724207585', '', 'হিজলা , বরিশাল ', '৭৮ নং পঃ ইন্দুরিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-03 05:39:30', NULL, '2023-12-03 05:39:30'),
(2117, 1, 1, 4, 41, 'মোঃ নজরুল ইসলাম ', '10', '01724207585', '', 'হিজলা , বরিশাল ', '৭৮ নং পঃ ইন্দুরিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-03 05:39:31', NULL, '2023-12-03 05:39:31'),
(2118, 1, 1, 4, 49, 'মোঃ নুরুল হুদা,', '10', '01817221403', '', 'মধ্য রহমতপুর সরঃ প্রাঃ বিদ্যালয়, রহমতপুর, সন্দ্বীপ,চট্টগ্রাম।', '', 1, 0, 'Active', 16, '2023-12-03 06:02:41', NULL, '2023-12-03 06:02:41'),
(2119, 1, 1, 4, 41, 'মোঃ সিরাজুল ইসলাম ', '10', '01727400611', '', 'হিজলা , বরিশাল ', 'দঃ চর মেমানিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-03 06:16:02', NULL, '2023-12-03 06:16:02'),
(2120, 1, 1, 4, 41, 'মোঃ সিরাজুল ইসলাম ', '10', '01727400611', '', 'হিজলা , বরিশাল ', 'দঃ চর মেমানিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-03 06:16:02', NULL, '2023-12-03 06:16:02'),
(2121, 1, 1, 4, 43, 'আলফাজ উদ্দিন', '10', '01729419657', '', 'ঠিকানা: বালাপাড়া সরকারি প্রাথমিক বিদ্যালয়, উপ: শৈলকুপা, জেলা: ঝিনাইদহ ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-03 06:18:28', NULL, '2023-12-03 06:18:28'),
(2122, 1, 1, 4, 46, 'মো আতাউর রহমান', '10', '01858940941', '', 'ঠিকানা- ২৫ং দিঘীরপাড় সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- বাজিতপুর, জেলা - কিশোরগঞ্জ', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-12-03 06:45:36', NULL, '2023-12-03 06:45:36'),
(2123, 1, 1, 4, 49, 'শরিফুল ইসলাম ', '10', '01637700792', '', 'ইটাখোলা হাইওয়ে থানা  শিবপুর নরসিংদী ', '', 1, 0, 'Active', 16, '2023-12-03 06:48:28', NULL, '2023-12-03 06:48:28'),
(2124, 1, 1, 4, 42, 'Abul Kashem', '10', '01916621582', '', 'Kanail Govt primary School', 'head teacher', 1, 0, 'Active', 42, '2023-12-03 08:00:51', NULL, '2023-12-03 08:00:51'),
(2125, 1, 1, 4, 42, 'jakir hossain khan', '10', '01713962154', '', 'Amtoli Bondor Govt Primary School , Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-03 08:07:33', NULL, '2023-12-03 08:07:33'),
(2126, 1, 1, 4, 42, 'Abul Kashem', '10', '01916621582', '', 'Kanail Govt Primary School, Durgapur, Netrokona  post : 2420 , post office : shushong.', 'head teacher', 1, 0, 'Active', 42, '2023-12-03 08:53:23', NULL, '2023-12-03 08:53:23'),
(2127, 1, 1, 4, 41, 'মোঃ নুরুল আমিন ', '10', '01712370513', '', 'হিজলা , বরিশাল ', 'গোয়ারি ভাংগা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-03 08:57:22', NULL, '2023-12-03 08:57:22'),
(2128, 1, 1, 4, 45, 'মো : রুস্তম আলী ( প্রধান শিক্ষক )', '10', '01813574779', '', 'ঠিকানা: উপজেলা- লাকসাম , জেলা-কুমিল্লা', 'বাকই সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-03 10:28:51', NULL, '2023-12-03 10:28:51'),
(2129, 1, 1, 4, 49, 'আজিজুল হক', '10', '01722634242', '', 'জেলা: সুনামগঞ্জ, থানাসদর', '', 1, 0, 'Active', 16, '2023-12-03 10:36:56', NULL, '2023-12-03 10:36:56'),
(2130, 1, 1, 4, 48, 'Kona Rani Chanda', '10', '01729686251', '', '167 no, Mohela govt.primary.school, P.O: Dokkhin Chamuria,Code:1974,Upo:Kalihati,Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-03 10:42:36', NULL, '2023-12-03 10:42:36'),
(2131, 1, 1, 4, 45, 'মো : আবুল হাশেম ( প্রধান শিক্ষক )', '10', '01922683724', '', 'ঠিকানা : উপজেলা - কচুয়া , জেলা- চাঁদপুর', '৩৭ নং প্রসন্নকাপ সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-04 03:11:11', NULL, '2023-12-04 03:11:11'),
(2132, 1, 1, 4, 49, ' Noor Mohammad', '10', '01915749544', '', 'মাছিমপুর সরকারি প্রাথমিক বিদ্যালয় উপজেলা: তিতাস, জেলা: কুমিল্লা', '', 1, 0, 'Active', 16, '2023-12-04 03:30:21', NULL, '2023-12-04 03:30:21'),
(2133, 1, 1, 4, 49, 'খোরশেদ আলম', '10', '8801913151584', '', 'Dhaka Gazipur Konabari Bashtola', '', 1, 0, 'Active', 16, '2023-12-04 03:46:24', NULL, '2023-12-04 03:46:24'),
(2134, 1, 1, 4, 49, 'মোঃ রাশিদুল হাসান মাসুম', '10', ' 01712570959', '', 'এডভোকেট জজ কোর্ট, শরীয়তপুর সদর', '', 1, 0, 'Active', 16, '2023-12-04 04:10:49', NULL, '2023-12-04 04:10:49'),
(2135, 1, 1, 4, 43, ' দুরুল হুদা', '10', '01719-363969', '', 'ঠিকানা: ডেপুডাঙ্গা সরকারী প্রাথমিক বিদ্যালয়,  উপজেলাঃগোমস্তাপুর, জেলাঃচাপাইনবাবগঞ্জ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-04 04:42:39', NULL, '2023-12-04 04:42:39'),
(2136, 1, 1, 4, 41, 'মাওলানা মোঃ শাহে আলম ', '10', '01714660606', '', 'হিজলা , বরিশাল ', 'দঃ পঃ বড়জালিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-04 04:48:27', NULL, '2023-12-04 04:48:27'),
(2137, 1, 1, 4, 41, 'মোঃ জাবেদ হোসেন ', '10', '01720461016', '', 'হিজলা , বরিশাল ', 'চর কুশরিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-04 04:58:46', NULL, '2023-12-04 04:58:46'),
(2138, 1, 1, 4, 49, 'মোহাম্মদ আলী', '10', '01714442021', '', 'শংকরপুর, বটতলা জামে মসজিদ, সদর যশোর।', '', 1, 0, 'Active', 16, '2023-12-04 05:00:21', NULL, '2023-12-04 05:00:21'),
(2139, 1, 1, 4, 49, 'মোঃ হুমায়ুন কবীর ', '10', '01740874348', '', '৭৫, পি টি আই রোড  পটুয়াখালী সদর  পটুয়াখালী। ', '', 1, 0, 'Active', 16, '2023-12-04 05:03:59', NULL, '2023-12-04 05:03:59'),
(2140, 1, 1, 4, 41, 'লাভলী', '10', '01728540491', '', 'হিজলা , বরিশাল ', 'পূর্ব শ্রীপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-04 05:18:34', NULL, '2023-12-04 05:18:34'),
(2141, 1, 1, 4, 49, 'মো-মোজাফর', '10', '01721948328', '', 'জেলা-কুড়িগ্রাম,থানা - ফুলবাড়ি, বড়ভিটা সরকারি প্রাথমিক বিদ্যা', '', 1, 0, 'Active', 16, '2023-12-04 06:02:13', NULL, '2023-12-04 06:02:13'),
(2142, 1, 1, 4, 47, 'আবদুল জলীল', '10', '01840863882', '', 'জেলাঃখাগড়াছরি উপজেলাঃমানিকছড়ি কোডঃ৪৪৬০', 'মুসলিম পাড়া সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-04 06:47:52', NULL, '2023-12-04 06:47:52'),
(2143, 1, 1, 4, 46, 'সুমিত্ত্রা রানী মন্ডল', '10', '01911726609', '', 'বিদ্যালয় - বরাবো সরকারি প্রাথমিক বিদ্যালয় , মোহাম্মদপুর ,ঢাকা ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-04 07:13:48', NULL, '2023-12-04 07:13:48'),
(2144, 1, 1, 4, 49, 'সুব্রত কুমার মুখার্জী', '10', '01920732512', '', '; সামছউদ্দীন-নাহার ট্রাস্ট; বৈটপুর; বাগেরহাট সদর, ', '', 1, 0, 'Active', 16, '2023-12-04 07:43:45', NULL, '2023-12-04 07:43:45'),
(2145, 1, 1, 4, 42, 'idris ali', '10', '01731208960', '', 'Jangalia kanda Govt Primary School , Durgapur , Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-12-04 07:47:24', NULL, '2023-12-04 07:47:24'),
(2146, 1, 1, 4, 40, 'পার্বন লাইব্রেরী', '10', '01719333819', '', 'শ্রীমঙ্গল, সিলেট।', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-04 07:49:31', NULL, '2023-12-04 07:49:31'),
(2147, 1, 1, 4, 45, 'মো: মাসুদ ( প্রধান শিক্ষক ) ', '10', '01861901067', '', 'পোস্ট অফিস- সন্ধীপ, কোড- ৪৩০০, উপজেলা কমপ্লেক্স, সন্ধীপ উপজেলা- সন্ধীপ, জেলা- চট্টগ্রাম', 'লাইব্রেরী- জনতা আর্ট প্রেস', 1, 0, 'Active', 45, '2023-12-04 07:55:47', NULL, '2023-12-04 07:55:47'),
(2148, 1, 1, 4, 49, 'Mahbuba Sultana', '10', '01743615271', '', 'মাইজদী, সদর,নোয়াখালী', '', 1, 0, 'Active', 16, '2023-12-04 08:43:35', NULL, '2023-12-04 08:43:35'),
(2149, 1, 1, 4, 46, 'মাহবুব আলম ', '10', '01401263880', '', 'ঠিকানা- সেগুনবাগিচা,ঢাকা ', 'লাইব্রেরি ', 1, 0, 'Active', 46, '2023-12-04 09:08:27', NULL, '2023-12-04 09:08:27'),
(2150, 1, 1, 4, 49, 'আলামিন লাইব্রেরি ( নাছিম)', '10', '01885942485', '', '', '', 1, 0, 'Active', 16, '2023-12-04 09:43:29', NULL, '2023-12-04 09:43:29'),
(2151, 1, 1, 4, 43, 'এমদাদুল হক', '10', '01714-967487', '', 'ঠিকানাঃ শিকারপুর সরকারী প্রাথমিক বিদ্যালয়, উপঃ গুরুদাসপুর, জেলাঃ নাটোর', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-04 09:58:03', NULL, '2023-12-04 09:58:03'),
(2152, 1, 1, 4, 48, 'Nurunnahar Nuri', '10', '01741188499', '', 'Chala Atia govt.primary.school, P.O: Atiadorgah, Code:1900, Upo:Delduar, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-04 10:21:38', NULL, '2023-12-04 10:21:38'),
(2153, 1, 1, 4, 48, 'Habibur Rahman', '10', '01744834181', '', 'Daduahat govt.primary.school, P.O:Bagdoho, Code: 5020, Upo:Debiganj, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-04 10:35:34', NULL, '2023-12-04 10:35:34'),
(2154, 1, 1, 4, 48, 'Ismot Ara Bikis', '10', '01716112778', '', 'Gomjani.govt.primary.school, P.O:Atiadorgah,Code:1900, Upo:Delduar, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-04 10:54:38', NULL, '2023-12-04 10:54:38'),
(2155, 1, 1, 4, 40, 'মো নুরুল ইসলাম ', '10', '01713912817', '', 'জিয়া লাইব্রেরী,নাকতারা কালিবাড়ী বাজার,উপঃআশাসুনি,জেলা সাতক্ষীরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-05 03:51:29', NULL, '2023-12-05 03:51:29'),
(2156, 1, 1, 4, 41, 'অসীম কুমার দাড়ি ', '10', '01711368747', '', 'কাঠালিয়া, ঝালকাঠি।', '৫৮ নং পূর্ব তালগাছিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-05 04:31:00', NULL, '2023-12-05 04:31:00'),
(2157, 1, 1, 4, 45, 'মো: শাহআলম ( প্রধান শিক্ষক )', '10', '01716621290', '', 'ঠিকানা- দক্ষিন বাইপাস, লাকসাম , কুমিল্লা', 'কাগৈর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-05 05:51:31', NULL, '2023-12-05 05:51:31'),
(2158, 1, 1, 4, 45, 'মো: নুরুল আমিন ( প্রধান শিক্ষক )', '10', '01720175526/ 01840155377', '', 'পোস্ট অফিস- বরমা, কোড- ৪৩৮৩, উপজেলা- চন্দনাইশ, জেলা- চট্টগ্রাম', '৩৩ নং বাতাজুরি এ রহমান সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-05 06:04:19', NULL, '2023-12-05 06:04:19'),
(2159, 1, 1, 4, 41, 'আব্দুল বারেক ', '10', '01720580775', '', 'কলাপাড়া , পটুয়াখালি।', '৮৮ নং সুথিরপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-05 06:25:05', NULL, '2023-12-05 06:25:05'),
(2160, 1, 1, 4, 45, 'উজ্জ্বল বোস ( প্রধান শিক্ষক )', '10', '01819747443/ 01619747443', '', 'পোস্ট অফিস- পরৈকোড়া, কোড- ৪৩৭৭, উপজেলা- আনোয়ারা, জেলা- চট্টগ্রাম', 'পরৈকোড়া চারুশীলা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-05 06:31:25', NULL, '2023-12-05 06:31:25'),
(2161, 1, 1, 4, 49, 'Md Yusof Ali Ali', '10', '01837682443', '', 'রাজস্থলী বাজার মডেল সরকারি প্রাথমিক বিদ্যালয়। রাজস্থলী উপজেলা, রাংগামাটি পার্বত্য জেলা। চন্দ্রঘোনা ', '', 1, 0, 'Active', 16, '2023-12-05 06:46:36', NULL, '2023-12-05 06:46:36'),
(2162, 1, 1, 4, 40, 'আদর্শ লাইব্রেরী', '10', '01719433782', '', 'নারায়নগঞ্জ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-05 06:57:02', NULL, '2023-12-05 06:57:02'),
(2163, 1, 1, 4, 42, 'Golam Mustofa', '10', '01712316511', '', 'post office : Sunaitta Madhovpur , Code : 3203 , Nobigonj , Hobigong', 'head teacher', 1, 0, 'Active', 42, '2023-12-05 07:10:24', NULL, '2023-12-05 07:10:24'),
(2164, 1, 1, 4, 43, 'আব্দুর রাজ্জাক', '10', '01717-977686', '', 'ঠিকানাঃ পুরান মাসুন্দিয়া সরকারী প্রাথমিক বিদ্যালয়, উপঃ বেড়া, জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-05 07:19:17', NULL, '2023-12-05 07:19:17'),
(2165, 1, 1, 4, 42, 'Rubina Iasmin', '10', '01781771636', '', 'Choto Bai Jora Govt Primary School', 'head teacher', 1, 0, 'Active', 42, '2023-12-05 07:22:59', NULL, '2023-12-05 07:22:59'),
(2166, 1, 1, 4, 48, 'Shamima Akter', '10', '01719857876', '', 'Jotlodhon govt.primary.school, Upo: Panchagarh Sadar, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-05 07:49:05', NULL, '2023-12-05 07:49:05'),
(2167, 1, 1, 4, 49, 'মিটন দাশ', '10', '01637208344', '', 'হরিশচন্দ্র মুন্সেফ লেইন, কোতোয়ালি, জিপিও ৪০০০,চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-12-05 07:55:07', NULL, '2023-12-05 07:55:07'),
(2168, 1, 1, 4, 42, 'Golam Saroar', '10', '01722399196', '', 'Kakchira Golokrashi Govt Primary school , bamona , borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-05 10:09:20', NULL, '2023-12-05 10:09:20'),
(2169, 1, 1, 4, 47, 'সুপেন্দ নাথ বমন', '10', '01744760644', '', 'জেলাঃ পঞ্চগড় উপজেলঃ আঁটোয়ারি  পোস্টঃবামন কুমার ,কোডঃ৫০৪০', 'বারঘরিয়া  সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-12-05 10:41:34', NULL, '2023-12-05 10:41:34'),
(2170, 1, 1, 4, 42, 'Parvin Akhter', '10', '01735542692', '', '40 Koroitola Deoatola Govt Primary School , Bamona , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-05 10:44:22', NULL, '2023-12-05 10:44:22'),
(2171, 1, 1, 4, 42, 'Parvin Akhter', '10', '01735542692', '', '40 Koroitola Deoatola Govt Primary School , Bamona , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-05 10:44:22', NULL, '2023-12-05 10:44:22'),
(2172, 1, 1, 4, 49, 'কামরান পারভেজ ', '10', '01741023989', '', 'এম টি (ই পি আই)  উপজেলা স্বাস্থ্য কমপ্লেক্স,  সাভার, ঢাকা।', '', 1, 0, 'Active', 16, '2023-12-06 03:34:19', NULL, '2023-12-06 03:34:19'),
(2173, 1, 1, 4, 49, 'নূর মোহাম্মদ ', '10', '01737299955', '', 'থোল্লাকান্দি মডেল স্কুল  গ্রাম ঃ- থোল্লাকান্দি  ডাকঘর ঃ বড়িকান্দি  থানাঃ নবীনগর  জেলা ঃ-  ব্রাহ্মণবা', '', 1, 0, 'Active', 16, '2023-12-06 03:35:34', NULL, '2023-12-06 03:35:34'),
(2174, 1, 1, 4, 47, 'সুপেন্দ নাথ বমন', '10', '01744760644', '', 'জেলাঃ পঞ্চগড় উপজেলঃ আঁটোয়ারি  পোস্টঃবামন কুমার ,কোডঃ৫০৪০', 'বারঘরিয়া  সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-12-06 03:53:17', NULL, '2023-12-06 03:53:17'),
(2175, 1, 1, 4, 49, 'Shimul Akter', '10', '01747992004', '', 'Shimul Akter DC office Sirajganj Sirajganj Sadar 6700 Dhaka Bangladesh', '', 1, 0, 'Active', 16, '2023-12-06 04:14:44', NULL, '2023-12-06 04:14:44'),
(2176, 1, 1, 4, 41, 'মোঃ জাকির হোসেন ', '10', '01712461707', '', 'মির্জাগন্জ ,পটুয়াখালি', '১৪২ নং উওর মধুখালি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-06 05:00:02', NULL, '2023-12-06 05:00:02'),
(2177, 1, 1, 4, 49, 'ডক্টর শামসুল হোসেন', '10', '01716909048', '', 'প্রযত্নে:ডাক্তার এনামুল করিম।  লাইফ এইড হাসপাতাল।  সেবা হাসপাতালের সামনে। দিলালপুর। পাবনা টাউন।', '', 1, 0, 'Active', 16, '2023-12-06 05:28:09', NULL, '2023-12-06 05:28:09'),
(2178, 1, 1, 4, 41, 'মোঃ সাখাওয়াত হোসেন ', '10', '01717556094', '', 'মধুখালি ,ফরিদপুর ', '৩১ নং ভূষনা লক্ষন সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-12-06 05:28:16', NULL, '2023-12-06 05:28:16'),
(2179, 1, 1, 4, 45, 'মো: আবুল হাশেম ( প্রধান শিক্ষক )', '10', '', '', '', '', 1, 0, 'Active', 45, '2023-12-06 05:34:33', NULL, '2023-12-06 05:34:33'),
(2180, 1, 1, 4, 49, 'রাফসান রেজা রিয়াদ', '10', '01711843509', '', 'ফ্ল্যাট-বি৩, হাউজ-৬/সি, রোড-১, ব্লক-ডি, নবোদয় হাউজিং কাঁচা বাজার, মোহাম্মদপুর,  ঢাকা-১২০৭.', '', 1, 0, 'Active', 16, '2023-12-06 05:50:07', NULL, '2023-12-06 05:50:07'),
(2181, 1, 1, 4, 41, 'শাহিদা বেগম ', '10', '01724055857', '', 'মির্জাগন্জ ,পটুয়াখালি', '১৪০ নং উওর বাজিটা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-06 05:58:46', NULL, '2023-12-06 05:58:46'),
(2182, 1, 1, 4, 46, 'মো উল্লাহ ', '10', '01721161825, 01823983400', '', 'ঠিকানা-লক্ষীপুর সদর ,লক্ষীপুর ', 'বিদ্যালয় -  নগডলী সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-06 06:01:15', NULL, '2023-12-06 06:01:15'),
(2183, 1, 1, 4, 49, 'মো-জিল্লু রহমান ', '10', '01721745279', '', 'ব্রাহ্মণবাড়িয়া জেলা, উপজেলা-বিজয় নগর , ফাতেপুর সা: প্রা: বিদ্যা। ', '', 1, 0, 'Active', 16, '2023-12-06 06:49:30', NULL, '2023-12-06 06:49:30'),
(2184, 1, 1, 4, 41, 'মোঃ আব্দুল মান্নান খান ', '10', '01735334155', '', 'মির্জাগন্জ ,পটুয়াখালি', '১১৬ নং সুবিদখালি  বন্দর  সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-06 07:25:48', NULL, '2023-12-06 07:25:48'),
(2185, 1, 1, 4, 46, 'মামুন বুক সেন্টার', '10', '', '', '', 'লাইব্র', 1, 0, 'Active', 46, '2023-12-06 07:53:31', NULL, '2023-12-06 07:53:31'),
(2186, 1, 1, 4, 46, 'মামুন বুক সেন্টার', '10', '01673905572', '', 'ঠিকানা- শরিয়তপুর সদর ', 'লাইব্রেরি ', 1, 0, 'Active', 46, '2023-12-06 07:54:44', NULL, '2023-12-06 07:54:44'),
(2187, 1, 1, 4, 41, 'শাহানা বেগম ', '10', '01601024224', '', 'মির্জাগন্জ ,পটুয়াখালি', '১২৩ নং মহিষকাটা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-06 08:25:11', 1, '2023-12-06 09:45:11'),
(2188, 1, 1, 4, 49, 'Sujan Das', '10', '01872376707', '', 'জেলা :চট্টগ্রাম। উপজেলা :সাতকানিয়া। বিদ্যালয়ের নামঃচূড়ামণি সরকারি প্রাথমিক বিদ্যালয়।', '', 1, 0, 'Active', 16, '2023-12-06 08:25:36', NULL, '2023-12-06 08:25:36'),
(2189, 1, 1, 4, 47, 'রিপন শেখ', '10', ' 01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-06 09:25:20', NULL, '2023-12-06 09:25:20');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(2190, 1, 1, 4, 41, 'আসমা আক্তার ', '10', '01734498972', '', 'মির্জাগন্জ ,পটুয়াখালি', 'উওর মির্জাগন্জ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-06 09:37:58', NULL, '2023-12-06 09:37:58'),
(2191, 1, 1, 4, 48, 'Monarul Islam', '10', '01713722339', '', 'Natuarpara govt.primary.school, P.O: Natuarpara, Code:6710, Upo:Kazipur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-12-06 09:39:39', NULL, '2023-12-06 09:39:39'),
(2192, 1, 1, 4, 48, 'Md. Roich Uddin', '10', '01736459194', '', 'Golabari govt.primary.school, P.O: Golabari, Code:1996, Upo:Modhupur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-06 09:49:26', NULL, '2023-12-06 09:49:26'),
(2193, 1, 1, 4, 41, 'মোঃ মজিবুর রহমান ', '10', '01725173218', '', 'মির্জাগন্জ ,পটুয়াখালি', 'উওর কলাগাছিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-06 09:55:40', NULL, '2023-12-06 09:55:40'),
(2194, 1, 1, 4, 48, 'S.M. Rubel uzzaman', '10', '01712740326', '', 'Sharashia govt.primary.school, P.O: Kochua, Post.code: 1951, Upozila: Shakhipur, District: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-06 09:58:21', NULL, '2023-12-06 09:58:21'),
(2195, 1, 1, 4, 48, 'Md. Moktaruzzaman Mia', '10', '01718607583', '', 'Hogoldanga.govt.primary.school, P.O: Shreepur, Code: 7610, Upo: Shreepur, Dis:Magura', 'School', 1, 0, 'Active', 47, '2023-12-06 10:05:36', NULL, '2023-12-06 10:05:36'),
(2196, 1, 1, 4, 41, 'মোঃ আব্দুল আউয়াল ', '10', '01721961551', '', 'মির্জাগন্জ ,পটুয়াখালি', 'উওর ঘটকের আন্দুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-06 10:10:00', NULL, '2023-12-06 10:10:00'),
(2197, 1, 1, 4, 48, 'Md.Obaidul Islam', '10', '01718300872', '', 'Brammonkhola.govt.primary.school, P.O: Alalpur, Code:1913, Upo:Delduar, Dis:Tangail', 'প্রাধান  শিক্ষক', 1, 0, 'Active', 47, '2023-12-06 10:26:11', NULL, '2023-12-06 10:26:11'),
(2198, 1, 1, 4, 42, 'Shamol Chondro Kormokar ', '10', '01713957786', '', '8 no. Boro Talessor Govt Primary School , Bamona , Borguna ', 'head teacher', 1, 0, 'Active', 42, '2023-12-06 10:59:26', NULL, '2023-12-06 10:59:26'),
(2199, 1, 1, 4, 42, 'Mrs . Selina', '10', '01718617767', '', 'Mohadevpur Shomaj Unnoyon Shishu Niketon Govt Primary School , Mohadevpur , Nowga', 'head teacher', 1, 0, 'Active', 42, '2023-12-06 11:04:41', NULL, '2023-12-06 11:04:41'),
(2200, 1, 1, 4, 49, 'মাহামুদা সুলতানা ', '10', '01726940765', '', 'আজিমপুর ২০ তলা কোয়াটার ,ভবন-১০, প্লাট-৮/A', '', 1, 0, 'Active', 16, '2023-12-06 11:38:38', NULL, '2023-12-06 11:38:38'),
(2201, 1, 1, 4, 49, 'জহিরুল ইসলাম', '10', ' 01821468884 - 01779745308', '', 'উপজেলাঃ রামগঞ্জ  জেলাঃ লক্ষ্মীপুর', '', 1, 0, 'Active', 16, '2023-12-06 12:06:40', NULL, '2023-12-06 12:06:40'),
(2202, 1, 1, 4, 42, 'miraj ali', '10', '01721359040', '', 'dokkhin choto katori govt primary school , Durgapur , Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-12-06 12:13:37', NULL, '2023-12-06 12:13:37'),
(2203, 1, 1, 4, 49, 'redwanul', '10', '01867858369', '', 'Rangpur Panchagarh Panchagarh Sadar Bangladesh', '', 1, 0, 'Active', 16, '2023-12-07 03:23:22', NULL, '2023-12-07 03:23:22'),
(2204, 1, 1, 4, 42, 'Md. shohiduzzaman', '10', '01739900230', '', 'Choto Moharondi Govt Primary School , Potnitola , Nowga', 'head teacher', 1, 0, 'Active', 42, '2023-12-07 03:55:00', NULL, '2023-12-07 03:55:00'),
(2205, 1, 1, 4, 49, 'মোঃ সামসুল হক', '10', '01675450950', '', '৯৯/ ২২ আজিমপুর, চায়না বিল্ডিং, ঢাকা।', '', 1, 0, 'Active', 16, '2023-12-07 04:46:03', NULL, '2023-12-07 04:46:03'),
(2206, 1, 1, 4, 41, 'গাজি আবুল কালাম আজাদ ', '10', '01701872995', '', 'মির্জাগন্জ ,পটুয়াখালি', 'রামপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-07 05:02:24', NULL, '2023-12-07 05:02:24'),
(2207, 1, 1, 4, 41, 'শাহনাজ পারভীন ', '10', '01723905201', '', 'মির্জাগন্জ ,পটুয়াখালি', 'পূর্ব সুবিদখালি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-07 05:15:28', NULL, '2023-12-07 05:15:28'),
(2208, 1, 1, 4, 49, 'Azizul Islam Ar', '10', '01683556667', '', '১৭ সাহেব আলী রোড নতুন বাজার ময়মনসিংহ। ( ফয়েজ মডেল স্কুল)', '', 1, 0, 'Active', 16, '2023-12-07 05:38:53', NULL, '2023-12-07 05:38:53'),
(2209, 1, 1, 4, 42, 'Anondo Kumar Mondol', '10', '01715360160', '', 'Gahon Govt Primary School , Potnitola , Nowga .', 'head teacher', 1, 0, 'Active', 42, '2023-12-07 06:08:16', NULL, '2023-12-07 06:08:16'),
(2210, 1, 1, 4, 49, 'ইছমিতা নাছরিন ', '10', '01731121416', '', 'ফরিদপুর সদর উপজেলা, ৯৯ নং শাজেদা কবির উদ্দিন সা.প্রা.বিদ্যা.', '', 1, 0, 'Active', 16, '2023-12-07 06:40:13', NULL, '2023-12-07 06:40:13'),
(2211, 1, 1, 4, 41, 'মোঃ জাকির হোসেন ', '10', '01718510446', '', 'কাঠালিয়া, ঝালকাঠি।', '৩৭ নং হেতালবুনিয়া সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-12-07 07:51:51', NULL, '2023-12-07 07:51:51'),
(2212, 1, 1, 4, 48, 'Md.Razzakul Islam', '10', '01732055875', '', '2 no, Kaliaganj govt.primary.school, P.O:Notunhat, Code: 5010, Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-07 08:01:39', NULL, '2023-12-07 08:01:39'),
(2213, 1, 1, 4, 48, 'Khurshida Akter', '10', '01720929521', '', '7no, Naba.govt.primary.school, P.O: Kopilmuni, Code: 9282, Upo: Paikgacha, Dis: Khulna', 'School', 1, 0, 'Active', 47, '2023-12-07 08:17:35', NULL, '2023-12-07 08:17:35'),
(2214, 1, 1, 4, 49, 'মোহাম্মদ আলাউদ্দীন সাদী', '10', '01957704507', '', 'পোঃ মিরপুর , উপজেলাঃ বাঞ্ছারামপুর, জেলাঃ ব্রাহ্মণবাড়িয়া', '', 1, 0, 'Active', 16, '2023-12-07 08:43:46', NULL, '2023-12-07 08:43:46'),
(2215, 1, 1, 4, 48, 'Abdur Rashid', '10', '01704512982', '', 'Konabari govt.primary. school, P.O: Betil  Hatkhola, Code: 6740, Upo: Chowhali, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-12-07 09:17:37', NULL, '2023-12-07 09:17:37'),
(2216, 1, 1, 4, 45, 'বাংলাদেশ', '10', '01740989649', '', 'গাইবান্ধা সদর , গাইবান্ধা', 'লাইব্রেরী', 1, 0, 'Active', 45, '2023-12-07 09:47:48', NULL, '2023-12-07 09:47:48'),
(2217, 1, 1, 4, 47, 'ইমাম উদ্দিন', '10', '01711896823', '', 'জেলাঃনোয়াখালি  সদর', 'রনি  ভ্যারাটিস  লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-07 10:36:19', NULL, '2023-12-07 10:36:19'),
(2218, 1, 1, 4, 49, 'মোঃমকবুল হোসেন ', '10', '01719303988', '', 'মর্নিংস্টার একাডেমি  বিশ্বম্ভপুর সুনামগঞ্জ ', '', 1, 0, 'Active', 16, '2023-12-09 03:38:24', NULL, '2023-12-09 03:38:24'),
(2219, 1, 1, 4, 49, 'মোঃ শরীফ হোসেন খান ', '10', ' 01552334725', '', 'বি-২৬৫, খিলগাঁও তালতলা, ঢাকা - ১২১৯।', '', 1, 0, 'Active', 16, '2023-12-09 04:43:02', NULL, '2023-12-09 04:43:02'),
(2220, 1, 1, 4, 49, 'বিকাশ অধিকারী', '10', '01860090822', '', 'প্রাঃ সহঃ অধ্যাপক ভূগোল বিভাগ পাথরাজ সরকারী কলেজ বোদা,পঞ্চগড়,', '', 1, 0, 'Active', 16, '2023-12-09 04:47:11', NULL, '2023-12-09 04:47:11'),
(2221, 1, 1, 4, 41, 'লিলি বেগম ', '10', '01732018109', '', 'মধুখালি ,ফরিদপুর ', 'আরপাড়া সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2023-12-09 04:47:57', NULL, '2023-12-09 04:47:57'),
(2222, 1, 1, 4, 49, 'বিন্দু চাকমা', '10', '01860090822', '', 'বান্দরবান জেলার, -নচি উপজেলা-বলি বাজার ', '', 1, 0, 'Active', 16, '2023-12-09 05:24:11', NULL, '2023-12-09 05:24:11'),
(2223, 1, 1, 4, 41, 'টিটু রঞ্জন রায় ', '10', '01711970239', '', 'রায়পুরা , নরসিংদী । ', 'বাংলাদেশ  লাইব্ররী', 1, 0, 'Active', 43, '2023-12-09 06:01:09', NULL, '2023-12-09 06:01:09'),
(2224, 1, 1, 4, 49, 'নাম: সুজয় চাকমা ', '10', '01633033121', '', 'ঠিকানা : দেবাশীষ নগর, রাংগামাটি সদর ', '', 1, 0, 'Active', 16, '2023-12-09 06:04:18', NULL, '2023-12-09 06:04:18'),
(2225, 1, 1, 4, 49, 'মোঃ জুয়েল হোসেন ০১৯৩৯১২৪৬৪৯ চুকনগর ডুমুরিয়া খুলনা অর্ডারটি কনফার্ম করা হল। ধন্যবাদ', '10', '01939124649', '', 'পোষ্ট: খর্নিয়া থানা :ডুমুরিয়া জেলা : খুলনা', '', 1, 0, 'Active', 16, '2023-12-09 06:26:24', NULL, '2023-12-09 06:26:24'),
(2226, 1, 1, 4, 49, 'মোঃ জুয়েল হোসেন', '10', '01939124649', '', 'পোষ্ট: খর্নিয়া থানা :ডুমুরিয়া জেলা : খুলনা', '', 1, 0, 'Active', 16, '2023-12-09 06:27:06', NULL, '2023-12-09 06:27:06'),
(2227, 1, 1, 4, 42, 'Nripen Chondro Kor', '10', '01718647597', '', 'Bondo Goalia Dokkhin Govt Primary School , Muktagacha , Mymensing', 'head teacher', 1, 0, 'Active', 42, '2023-12-09 07:09:15', NULL, '2023-12-09 07:09:15'),
(2228, 1, 1, 4, 66, 'Sohel', '10', '01623850550', '', '15 Banglabazar', 'Dot view ', 1, 0, 'Active', 40, '2023-12-09 07:36:59', NULL, '2023-12-09 07:36:59'),
(2229, 1, 1, 4, 40, 'বাংলাদেশ ট্রেডার্স ', '10', '01712220906', '', 'নরসিংদি সদর ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-09 07:41:51', NULL, '2023-12-09 07:41:51'),
(2230, 1, 1, 4, 47, 'মাহমুদা চোঁধুরি  রোজী', '10', '01718060900', '', 'জেলাঃসুনামগঞ্জ সদর', '', 1, 0, 'Active', 48, '2023-12-09 08:03:19', NULL, '2023-12-09 08:03:19'),
(2231, 1, 1, 4, 49, 'মো-আমির হোসেন', '10', '01727719248', '', 'লক্ষ্মীপুর জেলা-রামগতি থানা- বিবির হাট বাজার ', '', 1, 0, 'Active', 16, '2023-12-09 08:04:02', NULL, '2023-12-09 08:04:02'),
(2232, 1, 1, 4, 49, 'Abdul mannan', '10', '01716106122', '', 'masum blazer,birosree Sylhet , Zakiganj Bazar', '', 1, 0, 'Active', 16, '2023-12-09 08:28:48', NULL, '2023-12-09 08:28:48'),
(2233, 1, 1, 4, 48, 'Tahera Khanom', '10', '01913970208', '', 'Kamar Nowgaon govt.primary.school, P.O: Armoshtia, Code:1910, Upo: Delduar, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-09 08:45:16', NULL, '2023-12-09 08:45:16'),
(2234, 1, 1, 4, 42, 'Mizanur Rahman', '10', '01728379495', '', 'kheruajani Govt Primary school , Muktagacha , Mymensing.', 'head teacher', 1, 0, 'Active', 42, '2023-12-09 08:46:53', NULL, '2023-12-09 08:46:53'),
(2235, 1, 1, 4, 49, 'Aftoza', '10', '0 1716-405525', '', 'Golockpur Government  primary school  \'Raipur  Lakshmipur', '', 1, 0, 'Active', 16, '2023-12-09 08:48:31', NULL, '2023-12-09 08:48:31'),
(2236, 1, 1, 4, 46, 'জেবুন নেছা', '10', '01727178229', '', 'বিদ্যালয় -কুষ্টিয়া সরকারি প্রাথমিক বিদ্যালয় , শাজাহানপুর , বগুড়া', 'বৃ-কুষ্টিয়া সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-09 09:47:00', NULL, '2023-12-09 09:47:00'),
(2237, 1, 1, 4, 49, 'মোছা-আনোয়ারা বেগম ', '10', '01716404294', '', 'ময়মনসিংহ জেলা সদর প্রধান শিক্ষক, সুতিয়াখালী সরকারি প্রাথমিক বিদ্যালয়', '', 1, 0, 'Active', 16, '2023-12-09 10:41:38', NULL, '2023-12-09 10:41:38'),
(2238, 1, 1, 4, 47, 'মুহাম্মাদ বেলায়াত হোসেন', '10', '01757979411', '', 'জেলাঃখাগড়াছরি উপজেলাঃমাটিরাঙ্গা ', 'আরাফাত লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-09 10:49:13', NULL, '2023-12-09 10:49:13'),
(2239, 1, 1, 4, 47, 'আনোয়ার হোসেন', '10', '01553125668', '', 'জেলা ; খাগড়াছড়ি, উপজেলা ;সদর', 'শুশান টিলা সরকারি প্রথামিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-12-10 04:17:34', NULL, '2023-12-10 04:17:34'),
(2240, 1, 1, 4, 47, 'মাহফুজা বেগম', '10', '01716506262', '', 'জেলাঃ গাজীপুর উপজেলাঃসদর', 'শিরির চালা সঃপ্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-12-10 05:00:46', NULL, '2023-12-10 05:00:46'),
(2241, 1, 1, 4, 49, 'মোহাম্মদ হাফিজুর রহমান', '10', '01820528100', '', 'নরপাইয়া সরকারি প্রাথমিক বিদ্যালয়,পোঃ হাসনাবাদ, উপজেলাঃ মনোহরগঞ্জ, জেলাঃ কুমিল্লা। ', '', 1, 0, 'Active', 16, '2023-12-10 05:01:04', NULL, '2023-12-10 05:01:04'),
(2242, 1, 1, 4, 47, 'মাহফুজা বেগম', '10', '01716506262', '', 'জেলাঃ গাজীপুর উপজেলাঃসদর', 'শিরির চালা সঃপ্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-12-10 05:03:40', NULL, '2023-12-10 05:03:40'),
(2243, 1, 1, 4, 45, 'আজিজুল হাকিম ( প্রধান শিক্ষক )', '10', '01820884805', '', 'ঠিকানা : বাতাকান্দি, উপজেলা- তিতাস, জেলা- কুমিল্লা', 'দড়িনাছিমপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-10 05:09:47', NULL, '2023-12-10 05:09:47'),
(2244, 1, 1, 4, 49, 'ওয়াজেদ চৌধারী ', '10', '0 1711610390', '', 'বনানী ঢাকা ,বাড়ি-১৩৩ -১ম ফ্লোর,রোড নং-০৪, ব্লক : এ, ', '', 1, 0, 'Active', 16, '2023-12-10 05:30:43', 1, '2023-12-10 05:41:47'),
(2245, 1, 1, 4, 45, 'মো: খোরশেদ আলম মজুমদার ( প্রধান শিক্ষক)', '10', '01816686881', '', 'ঠিকানা- দক্ষিন বাইপাস, লাকসাম , কুমিল্লা', 'মোহাম্মদপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-10 05:42:25', NULL, '2023-12-10 05:42:25'),
(2246, 1, 1, 4, 43, 'এনামুল হক', '10', '01736213959', '', ' ঠিকানা:হেমায়েতপুর বালিকা সরকারী প্রাথমিক বিদ্যালয়    উপজেলাঃ পাবনা সদর জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-10 06:28:50', NULL, '2023-12-10 06:28:50'),
(2247, 1, 1, 4, 49, 'আমেনা খাতুন প্রধান শিক্ষক ', '10', '01819919682', '', 'রংমেহার সরকারি প্রাথমিক বিদ্যালয়ে  মুন্সিগঞ্জ, টুঙ্গিপাড়া', '', 1, 0, 'Active', 16, '2023-12-10 07:15:59', NULL, '2023-12-10 07:15:59'),
(2248, 1, 1, 4, 43, 'মোঃ সাইদুর রহমান', '10', '01718253564', '', 'ঠিকানা: পশ্চিম বনগ্রাম সরকারী প্রাথমিক বিদ্যালয়    উপজেলাঃ পাবনা সদর   জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-10 07:49:59', NULL, '2023-12-10 07:49:59'),
(2249, 1, 1, 4, 42, 'Mojibor Rahman', '10', '01757096237', '', 'Bazar Khali Govt Primary School , Amtoli , Borguna.', 'head teacher', 1, 0, 'Active', 42, '2023-12-10 08:52:43', NULL, '2023-12-10 08:52:43'),
(2250, 1, 1, 4, 42, 'Khadija Begum', '10', '01753623209', '', 'Purbo Keoabunia Govt Primary School , Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-10 08:59:36', NULL, '2023-12-10 08:59:36'),
(2251, 1, 1, 4, 49, 'মনোয়ারা বেগম', '10', '+8801813144816', '', 'কোকদন্ডী সরকারি প্রাথমিক বিদ্যালয়, উপজেলা বাঁশখালী, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-12-10 09:18:20', NULL, '2023-12-10 09:18:20'),
(2252, 1, 1, 4, 47, 'মাহফুজা বেগম', '10', '01716506262', '', 'জেলাঃ গাজীপুর উপজেলাঃসদর', 'শিরির চালা সঃপ্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-12-10 09:20:33', NULL, '2023-12-10 09:20:33'),
(2253, 1, 1, 4, 47, 'মোঃ আজিজ', '10', '01712284240', '', 'জেলাঃনারায়ানগঞ্জ উপজেলাঃবন্দর ,পুলিশ কোয়াটার কাছে', 'শাওন লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-10 09:30:32', NULL, '2023-12-10 09:30:32'),
(2254, 1, 1, 4, 49, 'MD Razib Mia', '10', '01792866103', '', 'APBn Headquarters - Geite-2 Dhaka - North Uttara Sector 2', '', 1, 0, 'Active', 16, '2023-12-10 09:32:01', NULL, '2023-12-10 09:32:01'),
(2255, 1, 1, 4, 48, 'Sultana Razia', '10', '01749836666', '', 'Uddompur govt.primary.school, P.O: Hamnogor, Code:1992, Upo: Gopalpur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-10 10:04:15', NULL, '2023-12-10 10:04:15'),
(2256, 1, 1, 4, 47, 'কৃষ্ণকান্ত বড়াই', '10', '01710965384', '', 'জেলাঃবরিশাল উপজেলাঃবানয়ারিপারা,পোস্টঃআউয়ার ,কোডঃ৮২৯০', '১০৫ নং সেয়দ মধ্য কাঠিপারা সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-10 10:15:18', NULL, '2023-12-10 10:15:18'),
(2257, 1, 1, 4, 47, 'মুস্লিমা খানম', '10', '01710409663', '', 'জেলাঃফরিদপুর উপজেলাঃ নগরকান্দা পোস্ট ঃ নগর কান্দা কোড ৭৮৪০', '', 1, 0, 'Active', 48, '2023-12-10 10:37:44', NULL, '2023-12-10 10:37:44'),
(2258, 1, 1, 4, 42, 'Laiju Begum', '10', '01732086804', '', 'Sekandar Khali Govt Primary School , Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-10 10:37:47', NULL, '2023-12-10 10:37:47'),
(2259, 1, 1, 4, 46, 'বিসমিল্লাহ লাইব্রেরি বগুড়া ', '10', '01786427934', '', 'ঠিকানা-   বগুড়া সদর', 'লাইব্রেরি', 1, 0, 'Active', 46, '2023-12-10 11:01:47', NULL, '2023-12-10 11:01:47'),
(2260, 1, 1, 4, 49, 'মোঃ শামছুল আলম মিছিল।', '10', '01721564209', '', 'প্রভা হোমিও হল। উলাশি বাজার শার্শা যশোর।', '', 1, 0, 'Active', 16, '2023-12-10 11:39:45', NULL, '2023-12-10 11:39:45'),
(2261, 1, 1, 4, 49, 'হাদি কম্পিটার ', '10', '0 1724-526652', '', 'শরিয়তপুর ', '', 1, 0, 'Active', 16, '2023-12-10 13:02:57', NULL, '2023-12-10 13:02:57'),
(2262, 1, 1, 4, 41, 'আয়েশা সিদ্দিকা ', '10', '01719591075', '', 'পটুয়াখালি সদর , পটুয়াখালি । ', '১৫ নং বদরপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-11 03:33:52', NULL, '2023-12-11 03:33:52'),
(2263, 1, 1, 4, 42, 'Parvin Akhter', '10', '01735542692', '', 'Koroitola Dowatola Govt Primary School , Bamona , Borguna . ', 'head teacher', 1, 0, 'Active', 42, '2023-12-11 03:35:03', NULL, '2023-12-11 03:35:03'),
(2264, 1, 1, 4, 41, 'নাসির উদ্দিন হাওলাদার ', '10', '01721189158', '', 'কাঠালিয়া, ঝালকাঠি।', '', 1, 0, 'Active', 43, '2023-12-11 04:05:37', NULL, '2023-12-11 04:05:37'),
(2265, 1, 1, 4, 49, 'নয়ন ফার্মেসী ( বাবুল মাস্টার),', '10', '01620558898 ', '', 'জালিয়া পাড়া, গুইমারা, খাগড়াছড়ি ।', '', 1, 0, 'Active', 16, '2023-12-11 04:11:10', NULL, '2023-12-11 04:11:10'),
(2266, 1, 1, 4, 45, 'মোসাম্মাৎ মায়ানুর আক্তার ( প্রধান শিক্ষক )', '10', '01971621011', '', 'পোস্ট অফিস- কাশিপুর বাজার, কোড- ৩৫৪০, উপজেলা- হোমনা, জেলা- কুমিল্লা', 'দড়ি ভাষানিয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-11 05:06:07', NULL, '2023-12-11 05:06:07'),
(2267, 1, 1, 4, 49, 'বিশ্বজিৎ মন্ডল', '10', ' 01718767652', '', 'আলাদিপুর সরকারি প্রাথমিক বিদ্যালয় ডাকঃমাগুর খালী,  উপজেলা-ডুমুরিয়া,  জেলা-খুলনা।', '', 1, 0, 'Active', 16, '2023-12-11 05:13:24', NULL, '2023-12-11 05:13:24'),
(2268, 1, 1, 4, 42, 'Md. faruk Alom', '10', '01738004188', '', 'Kukua Gojkhali Govt Primary School , Bamona , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-11 05:16:11', NULL, '2023-12-11 05:16:11'),
(2269, 1, 1, 4, 42, ' Md . Atikur Rahman', '10', '01714906736', '', 'Uttor Raogha Keoabunia Akota Govt primary school , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-11 05:31:11', NULL, '2023-12-11 05:31:11'),
(2270, 1, 1, 4, 42, ' Md . Atikur Rahman', '10', '01714906736', '', 'Uttor Raogha Keoabunia Akota Govt primary school , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-11 05:33:14', NULL, '2023-12-11 05:33:14'),
(2271, 1, 1, 4, 42, ' Md . Atikur Rahman', '10', '01714906736', '', 'Uttor Raogha Keoabunia Akota Govt primary school , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-11 05:33:14', NULL, '2023-12-11 05:33:14'),
(2272, 1, 1, 4, 40, 'মোসা আফরোজা খাতুন ', '10', '01920232434', '', 'স্কুলঃ৪৪ নং কেরালকাতা সপ্রাবি,পোস্টঃ কেরালকাতা-৯৪১০,উপঃকলারোয়া,জেলাঃসাতক্ষীরা।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-11 05:58:24', NULL, '2023-12-11 05:58:24'),
(2273, 1, 1, 4, 42, 'Md. Atikur Rahman', '10', '01714906736', '', 'Uttor Raogha Keoabunia Akota Govt Primary School , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-11 05:59:31', NULL, '2023-12-11 05:59:31'),
(2274, 1, 1, 4, 49, ' Sumon', '10', '0 1301928887', '', 'pfl barishal Bscic kawnia', '', 1, 0, 'Active', 16, '2023-12-11 06:54:59', NULL, '2023-12-11 06:54:59'),
(2275, 1, 1, 4, 48, 'বিল্কিস', '10', '', '', 'মঞ্জুর', '', 1, 0, 'Active', 47, '2023-12-11 07:08:55', NULL, '2023-12-11 07:08:55'),
(2276, 1, 1, 4, 49, 'পারভিন সিকদার ', '10', '01749066626', '', 'লালবাগ  ঢাকা - লালবাগ ২নং সা:প্রাথমিক বিদ্যা: ঢাকা ', '', 1, 0, 'Active', 16, '2023-12-11 09:28:52', NULL, '2023-12-11 09:28:52'),
(2277, 1, 1, 4, 46, 'পারভীন সুলতানা', '10', '+8801749066626', '', 'বিদ্যালয় :-লালবাগ সরকারি প্রাথমিক বিদ্যালয়, ঢাকা', 'প্রাধান শিক্ষক', 1, 0, 'Active', 46, '2023-12-11 09:49:52', NULL, '2023-12-11 09:49:52'),
(2278, 1, 1, 4, 45, 'রুহুল আমিন ( লাইব্রেরীয়ান )', '10', '01700600440', '', 'ঠিকানা: কমলগঞ্জ, মৌলভীবাজার', 'বদরুল লাইব্রেরী এন্ড কম্পিউটার ফটোকপি', 1, 0, 'Active', 45, '2023-12-11 09:57:51', NULL, '2023-12-11 09:57:51'),
(2279, 1, 1, 4, 49, 'ছাদিকা আক্তার, প্রধান শিক্ষক', '10', '01816661699', '', ' কামাউড়া সরকারি প্রাথমিক বিদ্যা লয়, আশুগঞ্জ, ব্রাহ্মবাড়িয়া ', '', 1, 0, 'Active', 16, '2023-12-11 10:21:03', NULL, '2023-12-11 10:21:03'),
(2280, 1, 1, 4, 47, 'ইমাম উদ্দিন', '10', '01711896823', '', 'জেলাঃনোয়াখালি সদর', 'রনি ভ্যারাটিস লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-11 10:28:18', NULL, '2023-12-11 10:28:18'),
(2281, 1, 1, 4, 48, 'Md. Omor Faruk', '10', '01719857969', '', 'Chokrampur govt.primary.school, Upo: Khan shama, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-11 10:30:04', NULL, '2023-12-11 10:30:04'),
(2282, 1, 1, 4, 48, 'Abdul Khalek', '10', '01764738055', '', 'Jotbongshi dhor.govt.primary.school, P.O: Moydan deghee, Code:5010, Upo: Boda, Dis: Panchagarh ', 'School', 1, 0, 'Active', 47, '2023-12-11 10:46:09', NULL, '2023-12-11 10:46:09'),
(2283, 1, 1, 4, 49, 'মো-নাজমুর ', '10', '01716794361', '', 'রংপুর সদর, রংপুর ', '', 1, 0, 'Active', 16, '2023-12-11 11:24:14', NULL, '2023-12-11 11:24:14'),
(2284, 1, 1, 4, 42, 'aminur rahman', '10', '01915421344', '', 'Purbo Bilashpur Govt Primary School , Durgapur , Netrokona .', 'head teacher', 1, 0, 'Active', 42, '2023-12-12 03:52:17', NULL, '2023-12-12 03:52:17'),
(2285, 1, 1, 4, 42, 'Meherun Nesa Nargis', '10', '01719659627', '', 'Dokkhin Patakata Govt Primary school , amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-12 04:29:48', NULL, '2023-12-12 04:29:48'),
(2286, 1, 1, 4, 47, 'সালমা সুলতানা', '10', '01724030245', '', 'জেলাঃনারায়ানগঞ্জ সদর ,উপজেলাঃফতুল্লা', '৭৩ নং ফতুল্লা সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-12 04:30:18', NULL, '2023-12-12 04:30:18'),
(2287, 1, 1, 4, 49, 'Dr. Masum', '10', '01718201778', '', 'House#Purnota, 12/1- Kazi Khalil Ullah Road (Kazi Bari Road), Gazipura, Tongi, ', '', 1, 0, 'Active', 16, '2023-12-12 04:50:21', NULL, '2023-12-12 04:50:21'),
(2288, 1, 1, 4, 45, 'সালেহা আক্তার ( প্রধান শিক্ষক )', '10', '01849769425', '', 'ঠিকানা : উপজেলা - কুমিল্লা সদর দক্ষিণ, জেলা- কুমিল্লা', 'সানন্দা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-12 04:51:16', NULL, '2023-12-12 04:51:16'),
(2289, 1, 1, 4, 42, 'Ferdowsi Iasmin', '10', '01716301470', '', 'Khekuani Govt Primary School , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-12 04:57:00', NULL, '2023-12-12 04:57:00'),
(2290, 1, 1, 4, 49, 'মো: মুজহারুল ইসলাম ', '10', '01729442502', '', 'নাওগা জেলা-মান্ডা উপজেলা, মহানগর সা: প্রা: বিদ্যা', '', 1, 0, 'Active', 16, '2023-12-12 05:35:19', NULL, '2023-12-12 05:35:19'),
(2291, 1, 1, 4, 40, 'এ জি লাইব্রেরী ', '10', '01717390065', '', 'সিলেট ,মৌলভী বাজার', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-12 06:01:08', NULL, '2023-12-12 06:01:08'),
(2292, 1, 1, 4, 43, 'শাহনাজ বেগম', '10', '01736203101', '', 'ঠিকানাঃ সড়াইল সরকারী প্রাথমিক বিদ্যালয়, উপঃ ক্ষেতলাল, জেলাঃ জয়পুরহাট', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-12 06:40:03', NULL, '2023-12-12 06:40:03'),
(2293, 1, 1, 4, 49, 'Mukta Moni', '10', '01845186366', '', 'চরসোনাপুর ১নং সপ্রাবি ডাকঘর-সোনাপুর বাজার উপজেলা-সোনাগাজী জেলা -ফেনী', '', 1, 0, 'Active', 16, '2023-12-12 07:10:23', NULL, '2023-12-12 07:10:23'),
(2294, 1, 1, 4, 49, 'তছিরা বেগম', '10', '01723072483', '', 'লালমনির হাট জেলা সদর ', '', 1, 0, 'Active', 16, '2023-12-12 08:22:33', NULL, '2023-12-12 08:22:33'),
(2295, 1, 1, 4, 49, 'মরিয়ম আখতার', '10', '01792519998', '', '১৪৮নং ছোটবহেরাতলা এ.এম.এইচ.সরকারি  প্রাথমিক বিদ্যালয়,শিবচর,মাদারীপুর। ', '', 1, 0, 'Active', 16, '2023-12-12 08:26:25', NULL, '2023-12-12 08:26:25'),
(2296, 1, 1, 4, 49, 'Dilara Khanom', '10', '01755346706', '', 'জেলা -খুলনা , ফুলতলা থানা, ৫০নং জামিরা আদশ সা: প্রথমিক বিদ্যা', '', 1, 0, 'Active', 16, '2023-12-12 08:32:11', NULL, '2023-12-12 08:32:11'),
(2297, 1, 1, 4, 40, 'মদিনা লাইব্রেরী অ্যান্ড ষ্টেশনারী', '10', '01823635647', '', 'হোমনা,কুমিল্লা.বংশাল চৌরাস্তা,হোমনা ট্রান্সপোর্ট', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-12 08:44:44', NULL, '2023-12-12 08:44:44'),
(2298, 1, 1, 4, 42, 'Shathia Sultana', '10', '01710625975', '', 'Moddho Shakaria Govt Primary school , Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-12 08:55:55', NULL, '2023-12-12 08:55:55'),
(2299, 1, 1, 4, 42, 'Shah Jamal', '10', '01676854108', '', 'Tisha Liabery And Stationary , Borguna Sadar , Borguna', 'লাইবেরিয়ান', 1, 0, 'Active', 42, '2023-12-12 09:00:34', NULL, '2023-12-12 09:00:34'),
(2300, 1, 1, 4, 47, 'সামিয়া লাইব্রেরি', '10', '01676567362', '', 'সামিয়া লাইব্রেরি জেলাঃনারায়নগঞ্জ ,উপজেলাঃসোনারগাও', 'সামিয়া লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-12 09:37:31', NULL, '2023-12-12 09:37:31'),
(2301, 1, 1, 4, 41, 'নুপুর রানি ', '10', '01723104720', '', 'কাঠালিয়া, ঝালকাঠি।', '৫৬ নং মধ্য তালগাছিয়া প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-12 09:38:19', NULL, '2023-12-12 09:38:19'),
(2302, 1, 1, 4, 40, 'শামিম স্কাউট', '10', '01851996293', '', 'শেরপুর সদর', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-12 09:43:09', NULL, '2023-12-12 09:43:09'),
(2303, 1, 1, 4, 48, 'Rezaul Karim', '10', '01710905877', '', 'Nishchinto pur.govt.primary.school, P.O: Nishchintopur, Code:6710, Upo:Kazipur, Dis:Shirajganj', 'School', 1, 0, 'Active', 47, '2023-12-12 09:47:22', NULL, '2023-12-12 09:47:22'),
(2304, 1, 1, 4, 40, 'মো আবদ্দুল হাই ', '10', '01733491377', '', 'স্কুলঃমধ্যশশী ভূষন সপ্রাবি,পোস্টঃউত্তর আইচা,৮৩৪০,উপঃচরফেশন,জেলাঃভোলা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-12 09:49:26', NULL, '2023-12-12 09:49:26'),
(2305, 1, 1, 4, 48, 'Shahida Khanom', '10', '01716596927', '', 'Alokdia.govt.primary.school, P.O:Laufula, Code:1996  Upo: Modhupur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-12 10:11:21', NULL, '2023-12-12 10:11:21'),
(2306, 1, 1, 4, 46, 'জয়নব খানম ', '10', '01712335959', '', 'বিদ্যালয়-১০১নং উত্তর গোপালগঞ্জ সরকারি প্রাথমিক বিদ্যালয় , গোপালঞ্জ সদর ', 'ক্লাস্টার ', 1, 0, 'Active', 46, '2023-12-12 10:17:55', NULL, '2023-12-12 10:17:55'),
(2307, 1, 1, 4, 48, 'Tofazzol Hossain', '10', '01725328592', '', 'Joynatoli govt.primary.school, P.O: Dori hatil, Code:1996,Upo: Modhupur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-12 10:23:05', NULL, '2023-12-12 10:23:05'),
(2308, 1, 1, 4, 49, 'abdur rahman', '10', '1880-585404', '', '১১৬ ফোকাস -বি, উত্তর বালুচর, সিলেট, থানা: শাহাবাগ', '', 1, 0, 'Active', 16, '2023-12-12 10:27:15', NULL, '2023-12-12 10:27:15'),
(2309, 1, 1, 4, 49, 'শিউলী', '10', '+8801717728410', '', 'থানাপাড়া লিচুবাগান, বিরামপুর, দিনাজপুর  ৫২৬৬ পোস্ট অফিস দিনাজপুর ', '', 1, 0, 'Active', 16, '2023-12-12 11:42:42', NULL, '2023-12-12 11:42:42'),
(2310, 1, 1, 4, 46, 'মাইনুদ্দিন নিউটন ', '10', '01982844419', '', '৬৯নং পশ্চিম ফিটকা সরকারি প্রাথমিক বিদ্যালয় , ঠিকানা- কাঠালিয়া, ঝালকাঠি ', 'প্রধান শিক্ষক এবং  লাইব্রেরি ', 1, 0, 'Active', 46, '2023-12-13 03:40:56', NULL, '2023-12-13 03:40:56'),
(2311, 1, 1, 4, 49, 'Abdur Rahim', '10', '01823533575', '', 'চান্দলী পাড়া সরকারি প্রাথমিক বিদ্যালয়। চান্দলী পাড়া,সাবরাং, টেকনাফ। ', '', 1, 0, 'Active', 16, '2023-12-13 03:54:48', NULL, '2023-12-13 03:54:48'),
(2312, 1, 1, 4, 49, 'আল-মাহমুদুর রহমান', '10', ' 01818112298', '', 'বাংলাদেশ রেড ক্রিসেন্ট সোসাইটি  ৬৮৪-৬৮৬, বড় মগবাজার, ঢাকা-১২১৭', '', 1, 0, 'Active', 16, '2023-12-13 04:00:43', NULL, '2023-12-13 04:00:43'),
(2313, 1, 1, 4, 40, 'কামরুন্নেছা বেগম', '10', '01815672777', '', 'কক্সবাজার সদর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-13 04:08:46', NULL, '2023-12-13 04:08:46'),
(2314, 1, 1, 4, 41, 'মোঃ সেলিম মিয়া ', '10', '01312664242', '', 'মঠবাড়িয়া , পিরোজপুর ।', 'সবুজনগর আর্দশ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 04:19:04', NULL, '2023-12-13 04:19:04'),
(2315, 1, 1, 4, 41, 'মোঃ সেলিম মিয়া ', '10', '01312664242', '', 'মঠবাড়িয়া , পিরোজপুর ।', 'সবুজনগর আর্দশ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 04:19:04', NULL, '2023-12-13 04:19:04'),
(2316, 1, 1, 4, 47, 'মোঃ আব্দুল মতিন প্রাঃশি', '10', '01816126883', '', ' জেলাঃনোয়াখালী,উপজেলা ,সুবনচর; পোস্ট পশ্চিম চর জব্বাস কোডঃ৩৮০২', 'পশ্চিম জাহাজমারা ১ন সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-12-13 04:27:01', NULL, '2023-12-13 04:27:01'),
(2317, 1, 1, 4, 49, 'MOINUDDIN KHADEM', '10', '01727-681477', '', 'HOUSE NO-01, ROAD NO-03, SECTOR-C, NEAR BOSILA UTTAR MORA CNG STAND, BOSILA, MOHAMMADPUR, DHAKA-1207', '', 1, 0, 'Active', 16, '2023-12-13 04:57:56', NULL, '2023-12-13 04:57:56'),
(2318, 1, 1, 4, 45, 'আখতারুজ্জামান ( প্রধান শিক্ষক )', '10', '01842262554', '', 'পোস্ট অফিস- কাদুটি বাজার, কোড- ৩৫১০, উপজেলা- চান্দিনা, জেলা- কুমিল্লা', 'কাদুটি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-13 05:24:17', NULL, '2023-12-13 05:24:17'),
(2319, 1, 1, 4, 41, 'হোসনেয়ারা বেগম ', '10', '01723472963', '', 'মির্জাগন্জ ,পটুয়াখালি', 'গাজিপুরা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 06:21:30', NULL, '2023-12-13 06:21:30'),
(2320, 1, 1, 4, 42, 'Shamsul Alom', '10', '01741410825', '', 'shona Uta Board Govt Primary school , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-13 06:26:33', NULL, '2023-12-13 06:26:33'),
(2321, 1, 1, 4, 42, 'Malek Gazi', '10', '01716168479', '', 'Purbo Shofipur Model Govt Primary School , Bamona , Borguna.', 'head teacher', 1, 0, 'Active', 42, '2023-12-13 06:30:11', NULL, '2023-12-13 06:30:11'),
(2322, 1, 1, 4, 49, 'চশৈউ মারমা', '10', '01553766739', '', 'প্রধান শিক্ষক, থানচি হেডম্যান পাড়া স:প্রা:বি: থানচি-বান্দরবান', '', 1, 0, 'Active', 16, '2023-12-13 06:33:49', NULL, '2023-12-13 06:33:49'),
(2323, 1, 1, 4, 42, 'Md. Kamruzzaman', '10', '01575586400', '', 'Panur Govt Primary School , Mohongonj , Netrokona .', 'head teacher', 1, 0, 'Active', 42, '2023-12-13 06:36:19', NULL, '2023-12-13 06:36:19'),
(2324, 1, 1, 4, 42, 'Md . Waliullah', '10', '01716402411', '', 'Balai Govt Primary School , Atpara , Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-12-13 06:39:54', NULL, '2023-12-13 06:39:54'),
(2325, 1, 1, 4, 42, 'Ajim Uddin', '10', '01756080257', '', 'Noluapara Govt Primary School , Purbodhola , Netrokona .', 'head teacher', 1, 0, 'Active', 42, '2023-12-13 07:13:22', NULL, '2023-12-13 07:13:22'),
(2326, 1, 1, 4, 49, 'মো: রকিবুল হাসান', '10', '01714781146', '', 'মির্জাপুর সরকারি প্রাথমিক বিদ্যালয় গ্রাম:রামকান্তপুর ইউনিয়ন : বলধারা উপজেলা : সিংগাইর জেলা: মানিকগঞ্', '', 1, 0, 'Active', 16, '2023-12-13 07:21:43', NULL, '2023-12-13 07:21:43'),
(2327, 1, 1, 4, 45, 'মোরশেদা বেগম (প্রধান শিক্ষক )', '10', '01840321820', '', 'পোস্ট অফিস- মঙ্গলমুরা, কোড- ৩৫০০, উপজেলা- কুমিল্লা সদর দক্ষিন, জেলা- কুমিল্লা', 'পরানপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-13 07:37:24', NULL, '2023-12-13 07:37:24'),
(2328, 1, 1, 4, 49, 'মোঃ জাহেদুল ইসলাম', '10', '01725766719', '', 'ডাকঘর: কুয়াবাসী, উপজেলা চাটমোহর, জেলা পাবনা', '', 1, 0, 'Active', 16, '2023-12-13 07:43:33', NULL, '2023-12-13 07:43:33'),
(2329, 1, 1, 4, 49, ' মনজিলা খানুম', '10', '01725748890', '', 'জেলা -পিয়োজপুর সদর ', '', 1, 0, 'Active', 16, '2023-12-13 07:54:23', NULL, '2023-12-13 07:54:23'),
(2330, 1, 1, 4, 41, 'মুসলিমা খানম ', '10', '01710409663', '', 'নগরকান্দা , ফরিদপুর । ', 'চরশ্রীবরদী সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 08:14:46', NULL, '2023-12-13 08:14:46'),
(2331, 1, 1, 4, 41, 'মুসলিমা খানম ', '10', '01710409663', '', 'নগরকান্দা , ফরিদপুর । ', 'মিরাকান্দা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 08:30:20', NULL, '2023-12-13 08:30:20'),
(2332, 1, 1, 4, 41, 'মুসলিমা খানম ', '10', '01710409663', '', 'নগরকান্দা , ফরিদপুর । ', 'মিরাকান্দা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 08:30:20', NULL, '2023-12-13 08:30:20'),
(2333, 1, 1, 4, 43, 'মুজিবুর রাহমান', '10', '01713740293', '', 'ঠিকানাঃবাউল সরকারী প্রাথমিক বিদ্যালয়, উপঃ নাচোল, জেলাঃ চাপাইনবাবগঞ্জ', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-13 08:34:43', NULL, '2023-12-13 08:34:43'),
(2334, 1, 1, 4, 43, 'শারমিন আক্তার', '10', '01902-345959', '', 'ঠিকানাঃ৪নং দক্ষিণ কলাবাধা সরকারী প্রাথমিক বিদ্যালয়, উপঃ মেলান্দহ, জেলাঃ জামালপুর', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-13 08:40:44', NULL, '2023-12-13 08:40:44'),
(2335, 1, 1, 4, 47, 'শাহনাজ খন্দকার', '10', '01825064987', '', 'জেলাঃ নোয়াখালী, উপজেলাঃ সেনবাগ,পোস্টঃ বসন্তপুর  কোডঃ৩৮৬৪', '৩নং বসন্তপুর সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-13 08:44:25', NULL, '2023-12-13 08:44:25'),
(2336, 1, 1, 4, 40, 'তাজ পেপের হাউস এন্ড স্টেশনারি', '10', '01814218222', '', 'গাজীপুর,চৌরাস্তা', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-13 09:02:19', NULL, '2023-12-13 09:02:19'),
(2337, 1, 1, 4, 47, ' সাইফুল ইসলাম', '10', '01811629606', '', 'জেলাঃ খাগড়াছড়ি উপজেলাঃমানিকছড়ি পোস্টঃমানিকছরি কোডঃ৪৪৬০', 'গচ্ছাবিল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-12-13 09:08:13', NULL, '2023-12-13 09:08:13'),
(2338, 1, 1, 4, 41, 'মোঃ শাহিন মজুমদার ', '10', '01714767737', '', 'মির্জাগন্জ ,পটুয়াখালি', 'কিসমত শ্রীনগর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 09:40:46', NULL, '2023-12-13 09:40:46'),
(2339, 1, 1, 4, 41, 'মোঃ শাহিন মজুমদার ', '10', '01714767737', '', 'মির্জাগন্জ ,পটুয়াখালি', 'কিসমত শ্রীনগর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 09:40:46', NULL, '2023-12-13 09:40:46'),
(2340, 1, 1, 4, 46, 'নাসিমা শাহীন ', '10', '01715576159', '', 'ঠিকানা-আমতলী, বরগুনা ', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-12-13 10:06:57', NULL, '2023-12-13 10:06:57'),
(2341, 1, 1, 4, 41, 'মোঃ আবুল কাসেম ', '10', '01734348496', '', 'মির্জাগন্জ ,পটুয়াখালি', 'কিসমত রামপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-13 10:07:21', NULL, '2023-12-13 10:07:21'),
(2342, 1, 1, 4, 49, 'সাব্বির', '10', '0 1324-711324', '', 'দিলকুশা মতিঝিল, ইউনুস সেন্টার হেড অফিস', '', 1, 0, 'Active', 16, '2023-12-13 11:09:55', NULL, '2023-12-13 11:09:55'),
(2343, 1, 1, 4, 41, 'মোঃ জামাল  হোসেন ', '10', '01725098151', '', 'গলাচিপা , পটুয়াখালি ।', 'বুরিয়ার বাধ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-14 04:29:35', NULL, '2023-12-14 04:29:35'),
(2344, 1, 1, 4, 49, 'মোঃ আব্দুল ওয়াহাব', '10', '+8801620545397', '', 'নবজাগরণ সরকারি প্রাথমিক বিদ্যালয় ডাকঘর দেওপাড়া ।  নবীগনঞ্জ, হবিগঞ্জ পোস্ট অফিস ৩৩১০', '', 1, 0, 'Active', 16, '2023-12-14 04:29:37', NULL, '2023-12-14 04:29:37'),
(2345, 1, 1, 4, 47, 'আঞ্জলি বিশ্বাস', '10', '01710653456', '', 'জেলাঃফরিদপুর উপজেলাঃ ভাঙ্গা পোস্টঃদেওড়া  ৭৮৩০', 'দেওড়া সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-14 04:42:48', NULL, '2023-12-14 04:42:48'),
(2346, 1, 1, 4, 41, 'নিখিল চন্দ্র দেবনাথ ', '10', '01718810726', '', 'কাঠালিয়া, ঝালকাঠি।', '২৯ নং উওর বাশবুনিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-14 05:04:46', NULL, '2023-12-14 05:04:46'),
(2347, 1, 1, 4, 47, 'হুমায়ন কবির ', '10', '01757950360', '', 'মুহাম্মাদপুর সঃ প্রাঃবিঃ জেলাঃখাগড়াছরি উপজেলাঃপানছড়ি', 'মুহাম্মাদপুর সঃ প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-14 05:08:50', NULL, '2023-12-14 05:08:50'),
(2348, 1, 1, 4, 49, 'আব্দুল মান্নান', '10', '01737240578', '', 'মুন্সি মার্কেট, কোহিনুর ছিনেমাহল রোড, আশুগঞ্জ, ব্রাহ্মণবাড়িয়া', '', 1, 0, 'Active', 16, '2023-12-14 05:35:53', NULL, '2023-12-14 05:35:53'),
(2349, 1, 1, 4, 47, 'হেলাল উদ্দিন প্রাঃশিঃ', '10', '01816513802', '', 'সাত্রারাপাড়া সঃ প্রাঃ বিঃ জেলাঃনোয়াখালি উপজেলাঃ চাটখিল', 'সাত্রারাপাড়া সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2023-12-14 05:37:08', NULL, '2023-12-14 05:37:08'),
(2350, 1, 1, 4, 42, 'Sufia Khatun', '10', '01737425362', '', 'Gotamari Govt Primary School , Hatibandha , Lalmonirhat , post : Doi Khaoa , Code : 5530', 'head teacher', 1, 0, 'Active', 42, '2023-12-14 05:40:50', NULL, '2023-12-14 05:40:50'),
(2351, 1, 1, 4, 42, 'Najmin Nahar', '10', '01727582501', '', 'Poshchim Amtoli Govt Primary School , Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-14 06:07:48', NULL, '2023-12-14 06:07:48'),
(2352, 1, 1, 4, 40, 'আলাউদ্দিন হাওলাদার', '10', '01712434603', '', 'স্কুলঃ২৭ নং চর আইচা সপ্রাবি,চরফেশন ভোলা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-14 06:08:34', NULL, '2023-12-14 06:08:34'),
(2353, 1, 1, 4, 45, 'মো: রহিম আলম চৌধুরী ( প্রধান শিক্ষক )', '10', '01815698675/01760020834', '', 'পোস্ট অফিস- কাদেরিয়া বাজার, কোড- ৪৩৯১, উপজেলা- মুরাদনগর, জেলা- কুমিল্লা', 'বাগমারা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-14 06:15:52', NULL, '2023-12-14 06:15:52'),
(2354, 1, 1, 4, 45, 'মো: রহিম আলম চৌধুরী ( প্রধান শিক্ষক )', '10', '01815698675/01760020834', '', 'পোস্ট অফিস- কাদেরিয়া বাজার, কোড- ৪৩৯১, উপজেলা- বাঁশখালী, জেলা- চট্টগ্রাম', 'বাগমারা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-14 06:17:58', NULL, '2023-12-14 06:17:58'),
(2355, 1, 1, 4, 40, 'চন্দন  চন্দ্রা পাউল', '10', '01733149392', '', 'সিলেট সদর।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-14 06:18:22', NULL, '2023-12-14 06:18:22'),
(2356, 1, 1, 4, 47, 'মোঃ মোসলেম উদ্দিন', '10', '01735409683', '', 'জেলাঃ গাজীপুর উপজেলাঃসদর', 'দৌলত পুর সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-14 06:22:22', NULL, '2023-12-14 06:22:22'),
(2357, 1, 1, 4, 41, 'কাজলা রেখা ', '10', '01703918577', '', 'মুলাদি ,বরিশাল ।', '৩৭ নং চরকালেখা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-14 06:32:37', NULL, '2023-12-14 06:32:37'),
(2358, 1, 1, 4, 41, 'কাজলা রেখা ', '10', '01703918577', '', 'মুলাদি ,বরিশাল ।', '৩৭ নং চরকালেখা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-14 06:32:38', NULL, '2023-12-14 06:32:38'),
(2359, 1, 1, 4, 45, 'মো: আবুল হাশেম ( প্রধান শিক্ষক )', '10', '01922683724', '', 'ঠিকানা: উপজেলা- কচুয়া, জেলা- চাঁদপুর', '৩৭ নং প্রসন্নকাপ  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-14 07:43:26', NULL, '2023-12-14 07:43:26'),
(2360, 1, 1, 4, 40, 'শেখ মুস্তাফিজুর রহমান', '10', '01725920788', '', 'স্কুলঃপূর্বচাম্পাফুল সঃপ্রাঃবিঃপোস্টঃচাম্পাফুল,৯৪৬০,উপঃকালীগঞ্জ,সাতক্ষীরা,', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-14 08:48:11', NULL, '2023-12-14 08:48:11'),
(2361, 1, 1, 4, 45, 'হালিমা বেগম ( প্রধান শিক্ষক )', '10', '01813353762', '', 'ঠিকানা- , কুমিল্লা সদর দক্ষিন, কুমিল্লা', 'মোহাম্মদপুর  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-14 08:50:59', NULL, '2023-12-14 08:50:59'),
(2362, 1, 1, 4, 40, 'শাহিদুল ইসলাম', '10', '01921500785', '', 'স্কুলঃবাথুয়া ডাঙ্গা সপ্রাবি,সাতক্ষীরা,কালীগঞ্জ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-14 08:52:14', NULL, '2023-12-14 08:52:14'),
(2363, 1, 1, 4, 47, 'আব্দুল খায়ের', '10', '01714302356', '', 'জেলাঃনরসিংদী  উপজেলাঃ বেলাবো', 'বাজনাবো সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-14 09:15:36', NULL, '2023-12-14 09:15:36'),
(2364, 1, 1, 4, 48, 'Bani Chowdhury', '10', '01767416419', '', 'Kurua.govt.primary.school, P.O: Palima, Code:1975, Upo: Kalihati, Dis:Tangail ', 'School', 1, 0, 'Active', 47, '2023-12-14 09:43:41', NULL, '2023-12-14 09:43:41'),
(2365, 1, 1, 4, 49, 'মোহাম্মদ মোস্তাফা', '10', '01716674040', '', 'পূর্ব সারিকাইত সরকারি প্রাথমিক বিদ্যালয় শিবের হাট, চট্টগ্রাম -৪৩০১', '', 1, 0, 'Active', 16, '2023-12-14 09:43:43', NULL, '2023-12-14 09:43:43'),
(2366, 1, 1, 4, 48, 'Md. Nur Alam Chowdhury', '10', '01773778100', '', 'Kathali.govt.primary.school, Upo: Laxmipur Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-12-14 09:55:33', NULL, '2023-12-14 09:55:33'),
(2367, 1, 1, 4, 46, 'লুতফুর রহমান ', '10', '01716941669', '', 'Address -Soyadhangor, Sirajganj ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-14 09:59:54', NULL, '2023-12-14 09:59:54'),
(2368, 1, 1, 4, 42, 'Shahina Akhter', '10', '01738922689', '', 'S.T Tarikata Govt Primary School , Amtoli  , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-14 10:05:31', NULL, '2023-12-14 10:05:31'),
(2369, 1, 1, 4, 42, 'Robiul Alom', '10', '01714828397', '', 'Purbo Chawra Govt primary School , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-14 10:09:51', NULL, '2023-12-14 10:09:51'),
(2370, 1, 1, 4, 48, 'Abdul Kader', '10', '01716423641', '', 'Patjag Shonar Bangla govt.primary.school, P.O: Toktartola, Code:1950, Upo: Shakhipur, Dis: Tangail ', 'School', 1, 0, 'Active', 47, '2023-12-14 10:22:51', NULL, '2023-12-14 10:22:51'),
(2371, 1, 1, 4, 45, 'মো: ছালেহ আহমেদ ( প্রধান শিক্ষক )', '10', '01715683152', '', 'পোস্ট অফিস- ছোতধামাই, কোড- ৩২৫২, উপজেলা- জুড়ী, জেলা- মৌলভীবাজার', 'জামকান্দি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-14 10:52:32', NULL, '2023-12-14 10:52:32'),
(2372, 1, 1, 4, 49, 'Md Nur Ht প্রধান শিক্ষক', '10', ' 01837119796', '', '১১ নং ষাটনল বাজার সপ্রাবি, ডাকঘর- ষাটনল বাজার, পো: কোড- ৩৬৪৩, মতলব উত্তর, চাঁদপুর।  জেলা: কুমিল্লা', '', 1, 0, 'Active', 16, '2023-12-17 04:08:33', NULL, '2023-12-17 04:08:33'),
(2373, 1, 1, 4, 46, 'মো ইব্রাহিম হোসেন ', '10', '01716214544', '', 'বিদ্যালয় -আইডিয়াল সরকারি প্রাথমিক বিদ্যালয় । সেগুনবাগিচা, ঢাকা', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-17 04:10:18', NULL, '2023-12-17 04:10:18'),
(2374, 1, 1, 4, 43, 'শাহজাহান আলী', '10', '01735-393485', '', 'ঠিকানাঃ নওপাড়া উত্তরপারা সরকারী প্রাথমিক বিদ্যালয়, উপঃ লালপুর, জেলাঃ নাটোর', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-17 04:14:04', NULL, '2023-12-17 04:14:04'),
(2375, 1, 1, 4, 49, 'মোঃআশরাফুল ইসলাম,প্রধান শিক্ষক', '10', '01722840689', '', 'দাদুল সরকারি প্রাথমিক বিদ্যালয়ে, ফুলবাড়ী,দিনাজপুর।', '', 1, 0, 'Active', 16, '2023-12-17 04:18:08', NULL, '2023-12-17 04:18:08'),
(2376, 1, 1, 4, 46, 'সাবিনা আক্তার ', '10', '01721072245', '', 'বিদ্যালয় - পোড়াপাইকর সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- সোনাতলা , জেলা - বগুড়া, পোস্টফিস- হাতকরমজা ,', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-17 04:27:59', NULL, '2023-12-17 04:27:59'),
(2377, 1, 1, 4, 45, 'সুলতানা রাজিয়া ( প্রধান শিক্ষক )', '10', '01813702729', '', 'পোস্ট অফিস- নাজিরহাট, কোড- 4353, উপজেলা- ফটিকছড়ি, জেলা- চট্টগ্রাম', 'উত্তর রোসাংগিরি আ: সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-17 05:17:07', NULL, '2023-12-17 05:17:07'),
(2378, 1, 1, 4, 49, 'Abir Hossain', '10', '01632333269', '', ' Matuail,Majpara, Madrasha Bazar,Jatrabari Dhaka...', '', 1, 0, 'Active', 16, '2023-12-17 05:39:01', NULL, '2023-12-17 05:39:01'),
(2379, 1, 1, 4, 42, 'Shofiqul Islam Khan', '10', '01912148926', '', 'Berail Govt Primary School , Purbodhola ,Netrokona .', 'head teacher', 1, 0, 'Active', 42, '2023-12-17 06:03:00', NULL, '2023-12-17 06:03:00'),
(2380, 1, 1, 4, 43, 'কোমল কুমার', '10', ' 01712-480890', '', 'ঠিকানা:১৩৯ নং মথুরাপুর শেখপাড়া সরকারী প্রাথমিক বিদ্যালয়    উপজেলাঃ সুজানগর, জেলাঃ পাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-17 06:41:52', NULL, '2023-12-17 06:41:52'),
(2381, 1, 1, 4, 45, 'অমর অধিকারি ( সহকারি শিক্ষক ০', '10', '01937903553', '', 'উপজেলা- হাজিগঞ্জ , জেলা- চাঁদপুর', 'আষ্টা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-17 07:00:46', NULL, '2023-12-17 07:00:46'),
(2382, 1, 1, 4, 49, 'মোস্তফা কামাল', '10', '+8801719529058', '', 'নকলা নিউমার্কেট, শেরপুর, ময়মনসিংহ', '', 1, 0, 'Active', 16, '2023-12-17 07:21:02', NULL, '2023-12-17 07:21:02'),
(2383, 1, 1, 4, 49, 'Yasmin Akter', '10', '01682702914', '', 'Khilgaon staff quater primary school', '', 1, 0, 'Active', 16, '2023-12-17 07:55:03', NULL, '2023-12-17 07:55:03'),
(2384, 1, 1, 4, 43, 'তন্ময়ি জামান চৌধুরী', '10', ' 01737-329260', '', ' ঠিকানা:আরিফপুর সরকারি প্রাথমিক বিদ্যালয়     উপজেলাঃপাবনা সদর, জেলাঃপাবনা', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 41, '2023-12-17 08:19:30', NULL, '2023-12-17 08:19:30'),
(2385, 1, 1, 4, 42, 'Shohiduzzaman', '10', '01739900230', '', 'Potnitola , Nowga , Post Office : Bakrail , Code : 6561', 'head teacher', 1, 0, 'Active', 42, '2023-12-17 09:21:40', NULL, '2023-12-17 09:21:40'),
(2386, 1, 1, 4, 42, 'Shopon Kumar Hawladar', '10', '01710626057', '', '48 Uttor Kakchira Bazar Govt Primary School , Bamona , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-17 10:13:25', NULL, '2023-12-17 10:13:25'),
(2387, 1, 1, 4, 48, 'Pronob Kumar Bormon', '10', '01715367207', '', 'Bonogram.govt.primary.school, P.O: Aamtola Kazipara, Code: 5000,Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-17 10:31:03', NULL, '2023-12-17 10:31:03'),
(2388, 1, 1, 4, 48, 'Shamsul Alam', '10', '01791747117', '', 'Pahar kanchanpur govt.primary.school, P.O: Berobari, Code:1950, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-17 10:48:16', NULL, '2023-12-17 10:48:16'),
(2389, 1, 1, 4, 49, 'নি‌কেশ দেওয়ান', '10', '01820710335', '', 'বাবুছড়া আদর্শ সপ্রা‌বি, দীীঘনালা, খাগড়াছ‌ড়ি।', '', 1, 0, 'Active', 16, '2023-12-17 11:02:16', NULL, '2023-12-17 11:02:16'),
(2390, 1, 1, 4, 42, 'Nurul Hok', '10', '01714992005', '', 'Modon , Netrokona , Rajtola , 2490', 'head teacher', 1, 0, 'Active', 42, '2023-12-17 11:23:33', NULL, '2023-12-17 11:23:33'),
(2391, 1, 1, 4, 49, 'abdur rahman', '10', '01880585404', '', 'সুন্দরবন কুরিয়ার সার্ভিস, জিন্দাবাজার, সিলেট।', '', 1, 0, 'Active', 16, '2023-12-17 13:29:50', NULL, '2023-12-17 13:29:50'),
(2392, 1, 1, 4, 42, 'Parvis ra ', '10', '', '', '', '', 1, 0, 'Active', 42, '2023-12-18 03:35:35', NULL, '2023-12-18 03:35:35'),
(2393, 1, 1, 4, 42, 'Parvis Ara Khanom', '10', '01741847788', '', 'purbodhola , netrokona , Post Office : Purbodhola , 2410', 'head teacher', 1, 0, 'Active', 42, '2023-12-18 03:37:33', NULL, '2023-12-18 03:37:33'),
(2394, 1, 1, 4, 46, 'রাবেয়া ইসলাম ', '10', '01710429909', '', 'বিদ্যালয় -দিয়াবাড়ি সরকারি প্রাথমিক বিদ্যালয় , উওরা ( দিয়াবাড়ি),ঢাকা ', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-12-18 04:09:37', NULL, '2023-12-18 04:09:37'),
(2395, 1, 1, 4, 46, 'হাসানুর ইসলাম খান ', '10', '01715440709', '', 'বিদ্যালয় -শিবপুর সরকারি প্রাথমিক বিদ্যালয় , লাল্পুর,নাটোর', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-18 04:28:53', NULL, '2023-12-18 04:28:53'),
(2396, 1, 1, 4, 41, '্য্য্র্', '10', '', '', '', '', 1, 0, 'Active', 43, '2023-12-18 04:59:23', NULL, '2023-12-18 04:59:23'),
(2397, 1, 1, 4, 41, 'সত্য রঞ্জন ঘরামী  ', '10', '', '', '', '', 1, 0, 'Active', 43, '2023-12-18 05:00:05', NULL, '2023-12-18 05:00:05'),
(2398, 1, 1, 4, 41, 'সত্য রঞ্জন ঘরামী  ', '10', '01728813102', '', 'উজিরপুর ,বরিশাল ', 'শিকারপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-18 05:01:57', NULL, '2023-12-18 05:01:57'),
(2399, 1, 1, 4, 41, 'সত্য রঞ্জন ঘরামী  ', '10', '01728813102', '', 'উজিরপুর ,বরিশাল ', 'শিকারপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-18 05:01:57', NULL, '2023-12-18 05:01:57'),
(2400, 1, 1, 4, 49, 'রিপন আলো বড়ুয়া ', '10', ' 01822864546', '', 'নানিয়ারচর, রাঙ্গামাটি', '', 1, 0, 'Active', 16, '2023-12-18 05:08:02', NULL, '2023-12-18 05:08:02'),
(2401, 1, 1, 4, 42, 'Md. Ashab Uddin  ', '10', '01718669835', '', 'Shomaj Govt Primary School , Mohongonj , Netrokona .', 'head teacher', 1, 0, 'Active', 42, '2023-12-18 05:29:02', NULL, '2023-12-18 05:29:02'),
(2402, 1, 1, 4, 46, 'আব্দুর রহমান', '10', '01815477234', '', 'বিদ্যালয় -উত্তরা সরকারি প্রাথমিক বিদ্যালয় , সাভার(গাবতলী ),ঢাকা', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-18 05:34:51', NULL, '2023-12-18 05:34:51'),
(2403, 1, 1, 4, 5, 'মো. হাসান মাহমুদ', '10', '01610636272', '', ' ডি.সি রোড,কত্তিমারী বাজার রোৗমারী কুড়িগ্রাম ও উপজেলা রোড. রোৗমারী কুড়িগ্রাম', '', 1, 0, 'Active', 16, '2023-12-18 05:37:48', NULL, '2023-12-18 05:37:48'),
(2404, 1, 1, 4, 41, 'খাদিজা ইয়াসমিন ', '10', '01727122542', '', 'কলাপাড়া , পটুয়াখালি।', '১২৬ নং পশ্চিম দিগার বালিয়াতলী সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-18 08:40:37', NULL, '2023-12-18 08:40:37'),
(2405, 1, 1, 4, 41, 'কামরুন্নাহার কর্না ', '10', '01764260839', '', 'উজিরপুর ,বরিশাল ', '১৭৪ নং দক্ষিন মোড়াকাঠি কমিউনিটি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-18 09:28:53', NULL, '2023-12-18 09:28:53'),
(2406, 1, 1, 4, 49, 'আসাদ জামান', '10', ' 01711112273', '', 'গ্রাম+পোস্ট ভোজপাতিয়া থানাঃ রামপাল জেলা ঃ বাগেরহাট', '', 1, 0, 'Active', 16, '2023-12-18 09:42:32', NULL, '2023-12-18 09:42:32'),
(2407, 1, 1, 4, 46, 'কমলেশ চন্দ্র মল্লিক ', '10', '01716618410', '', 'কেড়াইল কোপা সরকারি প্রাথমিক বিদ্যালয় ,টুংগীপাড়া, গোপালগঞ্জ ', 'সভাপতি ', 1, 0, 'Active', 46, '2023-12-18 10:20:00', NULL, '2023-12-18 10:20:00'),
(2408, 1, 1, 4, 48, 'Mamunur Rashid', '10', '01722201573', '', 'Gonagojo.govt.primary.school, P.O: Vojonpur, Code: 5030, Upo:Tetulia, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-18 10:41:22', NULL, '2023-12-18 10:41:22'),
(2409, 1, 1, 4, 49, 'Mustafa Kamal Liton', '10', '01857875595', '', 'আড়াপাড়া সরকারি প্রা বি,দুর্গাপুর, নেত্রকোনা।', '', 1, 0, 'Active', 16, '2023-12-18 11:05:32', NULL, '2023-12-18 11:05:32'),
(2410, 1, 1, 4, 41, 'মোঃ আবব্দুল্লাহ্', '10', '01713962212', '', 'দশমিনা , পটুয়াখালি । ', 'মাহিম লাইব্ররী', 1, 0, 'Active', 43, '2023-12-18 11:25:41', NULL, '2023-12-18 11:25:41'),
(2411, 1, 1, 4, 42, 'Sharmin Nahar', '10', '01735120329', '', 'Uttor Purbo Kukua Govt Primary School , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-18 11:31:47', NULL, '2023-12-18 11:31:47'),
(2412, 1, 1, 4, 45, 'দিপক কান্তি চৌধূরী', '10', '01726216245', '', 'পোস্ট অফিস- মহাজন, কোড- ৭৫২১, উপজেলা- কালিয়া, জেলা- নড়াইল', '৩০ নং ঘোষিবাড়ি- গন্ধবাড়িয়া  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-18 11:32:03', NULL, '2023-12-18 11:32:03'),
(2413, 1, 1, 4, 42, 'Shahin Sultana', '10', '01739876706', '', 'Moddho Krishno Nogor Govt Primary School , Amtoli ,  Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-18 11:39:02', NULL, '2023-12-18 11:39:02'),
(2414, 1, 1, 4, 49, 'Nazmul Huda ', '10', '01716 794361', '', 'Karupannya Rangpur Ltd  Station Road, Rangpur - 5400', '', 1, 0, 'Active', 16, '2023-12-18 12:22:29', NULL, '2023-12-18 12:22:29'),
(2415, 1, 1, 4, 49, 'মোঃ জাকির হোসেন', '10', '01710380187', '', 'পাটোয়ারী বাড়ি, টাইগার রোড বালুচরা এমপি চেকপোস্ট, চট্টগ্রাম ক্যান্টনমেন্ট, চট্টগ্রাম।', '', 1, 0, 'Active', 16, '2023-12-18 12:58:39', NULL, '2023-12-18 12:58:39'),
(2416, 1, 1, 4, 49, 'MD Asif Iqbal', '10', '01817573099', '', 'House-47, Road-07, Sector-12, Uttara Model Town, Dhaka-1230', '', 1, 0, 'Active', 16, '2023-12-19 03:47:16', NULL, '2023-12-19 03:47:16'),
(2417, 1, 1, 4, 49, 'Mohammad Samir Rusho ', '10', '01629483991 ', '', 'Ta-110, Gulshan-Badda link road, Parda world, Badda, Dhaka-1212.', '', 1, 0, 'Active', 16, '2023-12-19 03:49:23', NULL, '2023-12-19 03:49:23'),
(2418, 1, 1, 4, 46, 'MD shain', '10', '01675465371', '', 'Rajuk market ,uttara,dhaka ', 'AS stationary ', 1, 0, 'Active', 46, '2023-12-19 04:01:58', NULL, '2023-12-19 04:01:58'),
(2419, 1, 1, 4, 46, 'রাজু আহমেদ লেলিন ', '10', '01749556266', '', 'ঠিকানা- গোপালগঞ্জ সদর ,নেয়াপাড়া ', 'ক্লাস্টার', 1, 0, 'Active', 46, '2023-12-19 04:50:57', NULL, '2023-12-19 04:50:57'),
(2420, 1, 1, 4, 47, 'এ বি এম ফরহাদ', '10', '01813800440', '', 'জেলা ; খাগড়াছড়ি, উপজেলাঃমাটিরাঙ্গা  পোস্টঃরামশিরা বাজার কোডঃ৪৪৫০', 'আমতলী সরকারি প্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-19 05:56:59', NULL, '2023-12-19 05:56:59'),
(2421, 1, 1, 4, 49, 'Hasibul Hasan', '10', '01857839706', '', 'Kurarpar bazar,Rajarhat,Kurigram.(কুড়ারপাড় বাজার মক্কা ভ্যারাইটিজ স্টোর এ দিলে হবে)', '', 1, 0, 'Active', 16, '2023-12-19 05:57:09', NULL, '2023-12-19 05:57:09'),
(2422, 1, 1, 4, 45, 'মোহাম্মদ ওবায়েদ উল্লা', '10', '01710938810', '', 'পোস্ট অফিস- কুমিল্লা প্রধান ডাকঘর, কোড- ৩৫০০, উপজেলা- আদর্শ সদর, জেলা- কুমিল্লা', 'চাঁদপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-19 06:01:19', NULL, '2023-12-19 06:01:19'),
(2423, 1, 1, 4, 49, 'Rakib', '10', ' 01302111334', '', 'Shahidullah Hall,Dhaka University', '', 1, 0, 'Active', 16, '2023-12-19 06:11:36', NULL, '2023-12-19 06:11:36'),
(2424, 1, 1, 4, 46, 'মাসুদুর রহমান ', '10', '01757838316', '', 'পোস্ট অফিস- বিনাহালী , কোড- ৫৮৯২, উপজেলা- দুপচাচিয়া , জেলা - বগুড়া', 'আরগাড়ী সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-19 06:50:13', NULL, '2023-12-19 06:50:13'),
(2425, 1, 1, 4, 45, 'অনন্ত কুমার চক্রবর্তী', '10', '01821287632', '', 'পোস্ট অফিস- সাতকানিয়া, কোড- ৪৩৮৬, উপজেলা- সাতকানিয়া, জেলা- চট্টগ্রাম', 'সোনাকানিয়া বনিকপাড়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-19 07:14:48', NULL, '2023-12-19 07:14:48'),
(2426, 1, 1, 4, 46, 'সাহনাজ সুলতানা সিদ্দিকা ', '10', '01710871613', '', 'ঠিকানা-কাউনিয়া, রংপুর ', 'কাচ সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-19 07:16:57', NULL, '2023-12-19 07:16:57'),
(2427, 1, 1, 4, 49, ' জহুরা বেগম', '10', '01718920556', '', 'গ্রামঃ বিলনালিয়া, উপজেলাঃ নগরকান্দা, জেলাঃ ফরিদপুর। স্কুলের নামঃ ২৪ নং বিলনালিয়া সরকারি প্রাথমিক বিদ', '', 1, 0, 'Active', 16, '2023-12-19 07:18:31', NULL, '2023-12-19 07:18:31');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(2428, 1, 1, 4, 49, 'Sagor Mia', '10', ' 01940153821', '', 'Address : Village : Radhagonj Bazar.  District: Narsingdi  Division :Dhaka Police station : Raipura', '', 1, 0, 'Active', 16, '2023-12-19 07:27:36', NULL, '2023-12-19 07:27:36'),
(2429, 1, 1, 4, 42, 'Mrs . Babli', '10', '01770675475', '', 'Joldhaka , Post Office : Balagram . Code : 5330 , Nilfamari .', 'head teacher', 1, 0, 'Active', 42, '2023-12-19 07:36:14', NULL, '2023-12-19 07:36:14'),
(2430, 1, 1, 4, 45, 'আরিফ ( প্রধান শিক্ষক )', '10', '01820979978', '', 'আন্দারকিল্লা , চট্টগ্রাম', 'পূর্ব দূর্গাপুর স: প্রা: বি:', 1, 0, 'Active', 45, '2023-12-19 08:16:21', NULL, '2023-12-19 08:16:21'),
(2431, 1, 1, 4, 42, 'Shopon Kumar Biswas', '10', '01720295328', '', 'Barori Govt Priamary School , Modon , Netrokona.', 'head teacher', 1, 0, 'Active', 42, '2023-12-19 08:28:16', NULL, '2023-12-19 08:28:16'),
(2432, 1, 1, 4, 42, 'Showkot Jaman', '10', '01824481101', '', 'Purbo Chok Rajapur Govt Primary School , Bagha , Rajshahi .', 'head teacher', 1, 0, 'Active', 42, '2023-12-19 08:34:10', NULL, '2023-12-19 08:34:10'),
(2433, 1, 1, 4, 42, 'Showkot Jaman', '10', '01824481101', '', 'Purbo Chok Rajapur Govt Primary School , Bagha , Rajshahi .', 'head teacher', 1, 0, 'Active', 42, '2023-12-19 08:34:10', NULL, '2023-12-19 08:34:10'),
(2434, 1, 1, 4, 42, 'Sanoar Hossain', '10', '01745594108', '', 'Kati Hali Govt Primary School , Modon , Netrokona . ', 'head teacher', 1, 0, 'Active', 42, '2023-12-19 08:38:30', NULL, '2023-12-19 08:38:30'),
(2435, 1, 1, 4, 46, 'শাহনাজ আক্তার', '10', '01731582210', '', 'শহীদ তোজা সুরকারি প্রাথমিক বিদ্যালয় , উত্তর বাড্ডা, গুলশান ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-19 09:22:04', NULL, '2023-12-19 09:22:04'),
(2436, 1, 1, 4, 48, 'Faruk Ahmed', '10', '01708448999', '', 'Poshchim pukurdia govt.primary.school, Upo: Laxmipur Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-12-19 10:12:04', 1, '2023-12-19 10:40:44'),
(2437, 1, 1, 4, 48, 'Helal Uddin Talukdar', '10', '01729964317', '', 'Badda govt.primary.school, P.O: Kokdohora, Code: 1973, Upo:Kalihati, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-19 10:50:26', NULL, '2023-12-19 10:50:26'),
(2438, 1, 1, 4, 47, 'বিজিত কুমার তালুকদার', '10', '01712357141', '', 'জেলাঃসুনামগঞ্জ  উপজেলাঃশাল্লা  পোস্টঃঘুঙ্গিয়ার কোডঃ৩০৫০', 'আঙ্গাঘুয়া সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-19 11:01:19', NULL, '2023-12-19 11:01:19'),
(2439, 1, 1, 4, 46, 'গ্রীন লাইব্রেরি', '10', '01739630866', '', 'মাদারিপুর সদর ', 'স্টেশনারি', 1, 0, 'Active', 46, '2023-12-19 11:08:33', NULL, '2023-12-19 11:08:33'),
(2440, 1, 1, 4, 49, 'মাহাফুজ রহমান', '10', '01630974589', '', 'নারায়ণগঞ্জ,সোনারগাঁও', '', 1, 0, 'Active', 16, '2023-12-19 12:45:34', NULL, '2023-12-19 12:45:34'),
(2441, 1, 1, 4, 49, 'Rimel chakma ', '10', '01827074245', '', 'Gulshakhali Langadu Rangamati   Redx couriar e patale valo hoy.', '', 1, 0, 'Active', 16, '2023-12-20 03:08:17', NULL, '2023-12-20 03:08:17'),
(2442, 1, 1, 4, 45, 'বিপতি দে ( প্রধান শিক্ষক )', '10', '01812956445', '', 'পোস্ট অফিস- ফতেপুর, কোড- ৪৩৪৫, উপজেলা- ফটিকছড়ি, জেলা- চট্টগ্রাম', 'দ: আবদুল্লাহপুর  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-20 03:11:21', NULL, '2023-12-20 03:11:21'),
(2443, 1, 1, 4, 49, 'শাকিল', '10', '01741002788', '', 'ডিঙ্গাডোবা ব্যাংক কলোনি, মোজাম্মেল এর মোড়, রাজশাহী সদর, রাজশাহী।', '', 1, 0, 'Active', 16, '2023-12-20 03:20:08', NULL, '2023-12-20 03:20:08'),
(2444, 1, 1, 4, 45, 'মর্জিনা আক্তার ( প্রধান শিক্ষক )', '10', '01815350085', '', 'ঠিকানা : মুরাদপুর ফরেস্ট গেট , চট্টগ্রাম', 'বন গবেষনাগার সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-20 03:21:10', NULL, '2023-12-20 03:21:10'),
(2445, 1, 1, 4, 42, 'Nurunnahar Kajol', '10', '01717488235', '', 'Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-20 03:36:27', NULL, '2023-12-20 03:36:27'),
(2446, 1, 1, 4, 42, 'Nurunnahar Kajol', '10', '01717488235', '', 'Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-20 03:36:27', NULL, '2023-12-20 03:36:27'),
(2447, 1, 1, 4, 41, 'রিপন মিয়া ', '10', '01721487487', '', 'রাজাপুর , ঝালকাঠি ।', '১০৬ নং মধ্য পুটিয়াখালি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-20 04:58:39', NULL, '2023-12-20 04:58:39'),
(2448, 1, 1, 4, 45, 'কনিকা রানী মজুমদার ( প্রধান শিক্ষক )', '10', '01913979766/01886396763', '', 'পোস্ট অফিস- বিজয়পুর, কোড- ৩৫০০, উপজেলা- কুমিল্লা সদর দক্ষিন, জেলা- কুমিল্লা', 'মধ্যম বিজয়পুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-20 05:25:07', NULL, '2023-12-20 05:25:07'),
(2449, 1, 1, 4, 41, 'সমর চক্রবর্তী ', '10', '01712249528', '', 'শান্তিগন্জ, সুনামগন্জ ', '১নং উজানিগাঁও সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-20 05:45:38', 1, '2023-12-21 04:44:10'),
(2450, 1, 1, 4, 49, 'মাসুম', '10', '+8801740989844', '', 'কাজীর মোড়, উপজেলাঃ নঁওগা, জেলা: নঁওগা সদর', '', 1, 0, 'Active', 16, '2023-12-20 05:58:58', NULL, '2023-12-20 05:58:58'),
(2451, 1, 1, 4, 49, 'লিতিকা রানী, প্রধান শিক্ষক', '10', '8801799950998', '', 'তেতৈয়া সরকারি প্রাথমিক বিদ্যালয়, জেলা: নোয়াখালী, উপজেলা: বেগমগঞ্জ, ইউনিয়ন: রাজগঞ্জ', '', 1, 0, 'Active', 16, '2023-12-20 06:26:28', NULL, '2023-12-20 06:26:28'),
(2452, 1, 1, 4, 45, 'মো: নাজমুল হুদা ( প্রধান শিক্ষক )', '10', '01824928947', '', 'পোস্ট অফিস- খাজুরিয়া বাজার, কোড- ৩৬৫২, উপজেলা- ফরিদগঞ্জ, জেলা- চাঁদপুর', 'হামছাপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-20 07:16:52', NULL, '2023-12-20 07:16:52'),
(2453, 1, 1, 4, 49, 'Esai Nu', '10', ' 01859355456', '', 'কাপ্তাই উপজেলা রাংগামাটি  সদর', '', 1, 0, 'Active', 16, '2023-12-20 08:07:12', NULL, '2023-12-20 08:07:12'),
(2454, 1, 1, 4, 46, 'সাইদুর ইসলাম', '10', '01718838562', '', 'পোস্ট অফিস-করমজা ,বগুড়া	দুপচাঁচিয়া', '৮২ নং মনগই সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-20 08:17:05', NULL, '2023-12-20 08:17:05'),
(2455, 1, 1, 4, 46, 'সাজেদুল ইসলাম ', '10', '01714603570', '', 'ঠিকানা- বাঘা ,রাজশাহী ', 'বিদ্যালয়-বেলগাছি ঢাকা চন্দ্রগাতি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-20 08:45:17', NULL, '2023-12-20 08:45:17'),
(2456, 1, 1, 4, 46, 'মোজাদ্দেকুর রহমান মিন্টু', '10', '01737179973', '', 'ঠিকানা- ঝারগাও, ঠাকুরগাও', 'ক্লাস্টার ', 1, 0, 'Active', 46, '2023-12-20 10:02:08', NULL, '2023-12-20 10:02:08'),
(2457, 1, 1, 4, 42, 'Liakot Ali', '10', '01741786591', '', 'Poshchim Keoabunia Govt Primary School , Amtoli , Borguna .', 'head teacher', 1, 0, 'Active', 42, '2023-12-20 10:38:16', NULL, '2023-12-20 10:38:16'),
(2458, 1, 1, 4, 41, 'চিনুমং মারমা', '10', '01550607615', '', 'মানিকছড়ি, খাগড়াছড়ি', 'সাপুরিয়াপাড়া আবুল কালাম সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-20 11:44:34', NULL, '2023-12-20 11:44:34'),
(2459, 1, 1, 4, 49, 'অ্যাডভোকেট আসাদুজ্জামান টিটু,', '10', '01710 423242', '', 'কলেজপাড়া, ব্রাহ্মণবাড়িয়া সদর, ব্রাহ্মণবাড়িয়া। ', '', 1, 0, 'Active', 16, '2023-12-21 03:36:43', NULL, '2023-12-21 03:36:43'),
(2460, 1, 1, 4, 48, 'Md. Alamgir', '10', '01708448988', '', 'Jhaudagi.govt.primary.school, Upo: Laxmipur Sadar, Dis:Laxmipur', 'School', 1, 0, 'Active', 47, '2023-12-21 03:41:05', 1, '2023-12-24 10:26:29'),
(2461, 1, 1, 4, 49, 'শাহজাহান', '10', '01715014630', '', 'বা#273,স#15,ব্লক #C,বসুন্ধরা আবাসিক এলাকা ঢাকা।', '', 1, 0, 'Active', 16, '2023-12-21 03:58:28', NULL, '2023-12-21 03:58:28'),
(2462, 1, 1, 4, 48, 'Jahangir Alam', '10', '01714803686', '', 'Ghatiarpara.govt.primary.school, P.O: Dhakkamara, Code:5000, Upo: Sadar, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-21 04:05:22', NULL, '2023-12-21 04:05:22'),
(2463, 1, 1, 4, 46, 'এমেক্স নিটিং ডাইং ', '10', '01850690949', '', 'ঠিকানা- শ্যমপুর,ঢাকা-১২০৪', 'ইন্ডাট্রিজ লিঃ', 1, 0, 'Active', 46, '2023-12-21 04:08:35', NULL, '2023-12-21 04:08:35'),
(2464, 1, 1, 4, 49, 'আবু হানিফ ', '10', '01610296092', '', 'এসআই(নিঃ) পিবিআই সিলেট জেলা অফিস,  রোড ই/১, ব্লক ই, উপশহর, সিলেট।', '', 1, 0, 'Active', 16, '2023-12-21 04:24:31', NULL, '2023-12-21 04:24:31'),
(2465, 1, 1, 4, 49, 'আবু হানিফ ', '10', ' 01610296092', '', 'এসআই(নিঃ) পিবিআই সিলেট জেলা অফিস,  রোড ই/১, ব্লক ই, উপশহর, সিলেট', '', 1, 0, 'Active', 16, '2023-12-21 04:24:44', NULL, '2023-12-21 04:24:44'),
(2466, 1, 1, 4, 49, 'S.R. BOSE & CO.', '10', '01821724802', '', 'C/o: 15th floor,  suite no F+L, Dhaka trade center, kazi nazrul islam avenue,  kawran bazar, DHAKA-1', '', 1, 0, 'Active', 16, '2023-12-21 04:41:44', NULL, '2023-12-21 04:41:44'),
(2467, 1, 1, 4, 41, 'রমেশ চন্দ্র তালুকদার ', '10', '01714572832', '', 'কাঠালিয়া, ঝালকাঠি।', '৪৯ নং মধ্য কৈখালি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-21 05:00:43', NULL, '2023-12-21 05:00:43'),
(2468, 1, 1, 4, 46, 'নীর্মল চন্দ্র মন্ডল', '10', '01720667305', '', 'ঠিকানা-গোমস্তাপুর, চাপাইনবাবগঞ্জ ', 'কুনর  সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2023-12-21 05:12:11', NULL, '2023-12-21 05:12:11'),
(2469, 1, 1, 4, 49, 'আলম রাব্বানী ', '10', '01722691075', '', 'ঠাকুরগাঁও জেলা, বালিয়াডাংগী উপজেলা সদর । ', '', 1, 0, 'Active', 16, '2023-12-21 05:40:57', NULL, '2023-12-21 05:40:57'),
(2470, 1, 1, 4, 49, 'মোঃশাহরুজ্জামান, ', '10', '01712907037', '', 'এমি ডায়াগনস্টিক এন্ড কনসালটেশন সেন্টার, গিরিধারীপুর, পলাশবাড়ী(গাইবান্ধা জেলা)। ', '', 1, 0, 'Active', 16, '2023-12-21 06:07:10', NULL, '2023-12-21 06:07:10'),
(2471, 1, 1, 4, 49, 'সততা লাইব্রেরি ', '10', '01719562820', '', 'পটুয়াখালী সদর, দশমিনা,', '', 1, 0, 'Active', 16, '2023-12-21 06:18:34', NULL, '2023-12-21 06:18:34'),
(2472, 1, 1, 4, 49, 'মোঃ সাঈদ তালুকদার', '10', '01712442272.', '', 'ঠিকানা: রাজ্জাক ম্যানশন, ৬২৭ দামপাড়া বাই লেইন, এম এম আলী রোড, থানা: চকবাজার, জেলা: চট্টগ্রাম,', '', 1, 0, 'Active', 16, '2023-12-21 06:36:24', NULL, '2023-12-21 06:36:24'),
(2473, 1, 1, 4, 45, 'তৃপ্তি পাল ', '10', '01816906670', '', 'পোস্ট অফিস- ভান্ডার শরীফ, কোড- ৪৩৫২, উপজেলা- ফটিকছড়ি, জেলা- চট্টগ্রাম', 'আজিমনগর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-21 06:58:07', NULL, '2023-12-21 06:58:07'),
(2474, 1, 1, 4, 46, 'আনোয়ার হোসেন ', '10', '01746013389', '', 'ঠিকানা- চাপাইনবাবগঞ্জ,আরামবাগ ', 'ফেয়ার ডায়গনিস্টিক সেন্টার ', 1, 0, 'Active', 46, '2023-12-21 07:22:51', NULL, '2023-12-21 07:22:51'),
(2475, 1, 1, 4, 49, 'মোঃ মজিবুর রহমান খন্দকার', '10', '+8801727318174', '', 'লিলা হাজির মোড়, মালগ্রাম বগুড়া', '', 1, 0, 'Active', 16, '2023-12-21 08:27:01', NULL, '2023-12-21 08:27:01'),
(2476, 1, 1, 4, 49, 'মোঃ সুমন হোসেন', '10', '01738752908', '', 'শরণখোলা বাগেরহাট', '', 1, 0, 'Active', 16, '2023-12-21 08:31:52', NULL, '2023-12-21 08:31:52'),
(2477, 1, 1, 4, 40, 'কাজী স্টোর', '10', '01718405270', '', 'সাতক্ষীরা সদর ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-21 09:17:01', NULL, '2023-12-21 09:17:01'),
(2478, 1, 1, 4, 40, 'মো ময়নাল হোসেন', '10', '01711470155', '', 'সিলেট সদর।', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-21 09:27:09', NULL, '2023-12-21 09:27:09'),
(2479, 1, 1, 4, 42, 'jakir hossain khan', '10', '01713962154', '', 'Amtoli , Borguna', 'head teacher', 1, 0, 'Active', 42, '2023-12-21 10:51:41', NULL, '2023-12-21 10:51:41'),
(2480, 1, 1, 4, 42, 'Shamsul Alom', '10', '01721186204', '', 'Amtoli , Borguna', 'Head Teacher', 1, 0, 'Active', 42, '2023-12-21 10:57:15', NULL, '2023-12-21 10:57:15'),
(2481, 1, 1, 4, 49, 'শরিফুল ইসলাম খান', '10', '01712 766722', '', 'ডাবলু ডাবলু হান্টার, চক এনায়েত নওগাঁ, নওগাঁ সদর', '', 1, 0, 'Active', 16, '2023-12-23 03:57:49', NULL, '2023-12-23 03:57:49'),
(2482, 1, 1, 4, 49, 'প্রাণেশ বড়ুয়া, প্রধান শিক্ষক', '10', '01830091523', '', 'চাঁদগাঁও, বদরহাট শাখা, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2023-12-23 04:28:06', NULL, '2023-12-23 04:28:06'),
(2483, 1, 1, 4, 41, 'মোঃ  রফিকুল ইসলাম ', '10', '01713953075', '', 'বানারীপাড়া , বরিশাল ।', '৫৬ নং পশ্চিম কচুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-23 04:35:02', NULL, '2023-12-23 04:35:02'),
(2484, 1, 1, 4, 49, 'ইসমাইল হোসেন সভাপতি', '10', '01717821686', '', 'বীর মুক্তিযোদ্ধা আ ফ ম মাহবুবুল হক পাঠাগার, প্রেসক্লাব ভবন, ২য় তলা, সিরাজগন্জ সদর, সিরাজগন্জ।', '', 1, 0, 'Active', 16, '2023-12-23 04:48:18', NULL, '2023-12-23 04:48:18'),
(2485, 1, 1, 4, 49, 'আমবিয়া লাইব্রেরিয়ান ', '10', '01721529407', '', 'ময়মনসিংহ ,গৌরীপুর,পোস্ট অফিস -২২৭০', '', 1, 0, 'Active', 16, '2023-12-23 04:56:07', NULL, '2023-12-23 04:56:07'),
(2486, 1, 1, 4, 49, 'Asif Ahmed', '10', '01324711304', '', 'BD Wales Care, House no-16,Block-B( metro zone view), Nandonik Housing/ Modhumoti model town, Aminba', '', 1, 0, 'Active', 16, '2023-12-23 05:20:10', NULL, '2023-12-23 05:20:10'),
(2487, 1, 1, 4, 49, 'মোঃ আব্দুল্লাহ', '10', '01712-439268', '', 'পুলিশ কমিশনারের কার্যালয়, রংপুর মেট্রোপলিটন পুলিশ, রংপুর।', '', 1, 0, 'Active', 16, '2023-12-23 05:36:13', NULL, '2023-12-23 05:36:13'),
(2488, 1, 1, 4, 49, 'মানুন লাইব্রেরি ', '10', '01763821707', '', 'নাঁওগা সদর নাওগা ', '', 1, 0, 'Active', 16, '2023-12-23 05:40:53', NULL, '2023-12-23 05:40:53'),
(2489, 1, 1, 4, 46, 'আছমা আক্তার ', '10', '01714975908', '', 'পোস্টফিস - গোয়ালন্দ সদর , কোড-৭৭১০, উপজেলা- গোয়ালন্দ , জেলা - রাজবাড়ি ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2023-12-23 06:03:02', NULL, '2023-12-23 06:03:02'),
(2490, 1, 1, 4, 41, 'নাজমা বেগম ', '10', '01742213646', '', 'কালিগন্জ , গাজিপুর । ', 'মঠবাড়ি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-23 06:07:49', NULL, '2023-12-23 06:07:49'),
(2491, 1, 1, 4, 46, 'হুসনেয়ারা বেগম ', '10', '01712430978', '', 'পোস্টফিস - গোয়ালন্দ সদর , কোড-৭৭১০, উপজেলা- গোয়ালন্দ , জেলা - রাজবাড়ি ', 'বিদ্যালয় -কোরবান সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-23 06:41:33', NULL, '2023-12-23 06:41:33'),
(2492, 1, 1, 4, 49, 'রিয়াজ আহাম্মদ ', '10', '01515249625', '', 'কেওয়াটখালি, হাক্কানির মোড়,ময়মনসিংহ', '', 1, 0, 'Active', 16, '2023-12-23 06:46:37', NULL, '2023-12-23 06:46:37'),
(2493, 1, 1, 4, 49, 'Afia masuda ', '10', '01758205787', '', 'house no :283/a,addl,road no 8/a,west dhanmondi-15,dhaka-1209', '', 1, 0, 'Active', 16, '2023-12-23 07:08:32', NULL, '2023-12-23 07:08:32'),
(2494, 1, 1, 4, 49, 'Md. Ashraful Islam', '10', '01713865196', '', 'Flat: C-3/1, Eastern Renery Housing Estate. Kathgarh Patenga 4204 Chittagong', '', 1, 0, 'Active', 16, '2023-12-23 08:13:49', NULL, '2023-12-23 08:13:49'),
(2495, 1, 1, 4, 49, 'নিশান', '10', '01402825097', '', 'ঝালকাঠি সদর,বিনয়কাঠী,গগন পুলিশ ক্যাম্প, বরিশাল', '', 1, 0, 'Active', 16, '2023-12-23 08:56:27', NULL, '2023-12-23 08:56:27'),
(2496, 1, 1, 4, 41, 'মাগুরা পেপার হাউজ', '10', '01716506178', '', 'মাগুরা সদর , মাগুরা । ', 'মোঃ ইকবাল আমিন ', 1, 0, 'Active', 43, '2023-12-23 09:00:44', NULL, '2023-12-23 09:00:44'),
(2497, 1, 1, 4, 47, 'প্রবীণ রঞ্জন ভোমিক', '10', '01673966037', '', 'জেলাঃনোয়াখালি   চোঁমুহনী', '', 1, 0, 'Active', 48, '2023-12-23 09:03:31', NULL, '2023-12-23 09:03:31'),
(2498, 1, 1, 4, 47, 'মানস মুকুল চাকমা', '10', '01558569800', '', 'জেলাঃ রাঙ্গামাটি সদর', 'TO জেলা শিক্ষা অফিসার', 1, 0, 'Active', 48, '2023-12-23 09:14:05', NULL, '2023-12-23 09:14:05'),
(2499, 1, 1, 4, 47, 'আব্দুল রইফ প্রাঃশিঃ', '10', '01400633046', '', 'জেলাঃসাতক্ষীরা উপজেলাঃশ্যাম নগর পোস্টঃগবিনন্দপুর কোডঃ৯৪৫০', '৬নং সংকর কাটি সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-23 09:29:24', NULL, '2023-12-23 09:29:24'),
(2500, 1, 1, 4, 41, 'মোঃ এনামুল হক ', '10', '01717277850', '', 'কাহারোল , দিনাজপুর ।', 'পূর্ব মুকুন্দ্রপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-23 09:38:19', NULL, '2023-12-23 09:38:19'),
(2501, 1, 1, 4, 41, 'মোঃ এনামুল হক ', '10', '01717277850', '', 'কাহারোল , দিনাজপুর ।', 'পূর্ব মুকুন্দ্রপুর সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-23 09:38:19', NULL, '2023-12-23 09:38:19'),
(2502, 1, 1, 4, 48, 'Rina Akhter', '10', '01719597074', '', 'Akua.govt.primary.school, P.O: Vukta, Code:1974, Upo:Kalihati, Dis:Tangail ', 'School', 1, 0, 'Active', 47, '2023-12-23 09:38:39', NULL, '2023-12-23 09:38:39'),
(2503, 1, 1, 4, 46, 'সাহিদা আক্তার ', '10', '01711107685', '', 'পোস্টফিস - গোয়ালন্দ সদর , কোড-৭৭১০, উপজেলা- গোয়ালন্দ , জেলা - রাজবাড়ি', 'বিদ্যালয় -বাঘাবাড়ি সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-23 09:39:43', NULL, '2023-12-23 09:39:43'),
(2504, 1, 1, 4, 49, 'মোঃ ইউনুস আলী,', '10', ' 01715685248', '', 'ম ভবরপাড়া মসজিদের পাশে গোলাপ রং এর বাড়ী মুজিবনগর উপজেলা জেলা মেহেরপুর।', '', 1, 0, 'Active', 16, '2023-12-23 09:48:19', NULL, '2023-12-23 09:48:19'),
(2505, 1, 1, 4, 48, 'Selina Sultana', '10', '01724733300', '', 'Bolla-1 govt.primary.school, P.O: Bollabazar, Code:1963, Upo: Kalihati, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-23 10:01:03', NULL, '2023-12-23 10:01:03'),
(2506, 1, 1, 4, 48, 'Md.Dosim Uddin', '10', '01738267925', '', 'Mohonjhar.govt.primary.school, P.O: Notunhat, Code: 5010, Upo:Boda, Dis:Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-23 10:41:28', NULL, '2023-12-23 10:41:28'),
(2507, 1, 1, 4, 49, 'আনিসুর রহমান', '10', '0 1784-206525', '', 'গ্রাম: আমতলী,  উপজেলা: দৌলতপুর,  জেলা: মানিকগঞ্জ', '', 1, 0, 'Active', 16, '2023-12-23 10:46:23', NULL, '2023-12-23 10:46:23'),
(2508, 1, 1, 4, 40, 'শেফাউল আলম।', '10', '01306164468', '', 'আর,এস ডিজিটাল প্রিন্টিং এন্ড লাইব্রেরী , জলঢাকা,নীলফামারী', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-23 11:14:10', NULL, '2023-12-23 11:14:10'),
(2509, 1, 1, 4, 45, 'মোহাম্মাদ সেলিম ( প্রধান শিক্ষক )', '10', '01818275598', '', 'ঠিকানা: পাহাড়তলী, চট্টগ্রাম', 'উত্তর পাহারতলী সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-24 04:24:14', NULL, '2023-12-24 04:24:14'),
(2510, 1, 1, 4, 46, 'সালমা খাতুন ', '10', '01719025776', '', 'বিদ্যালয় -নাটিয়াবাড়ি সরকারি প্রাথমিক বিদ্যালয়,জেলা- পাবনা, উপজেলা-বেড়া', 'ক্লাস্টার ', 1, 0, 'Active', 46, '2023-12-24 05:03:48', NULL, '2023-12-24 05:03:48'),
(2511, 1, 1, 4, 49, 'Rashedul Islam', '10', '01730290094', '', 'Jatiya Kabi Kazi Nazrul Islam University Trishal, Mymensingh Room-807, Jatir Janak Bangabandhu Sheik', '', 1, 0, 'Active', 16, '2023-12-24 05:45:00', NULL, '2023-12-24 05:45:00'),
(2512, 1, 1, 4, 40, 'প্রাইমারি ভিশন ভিচিত্রা', '10', '01712265504', '', 'কদমতলি সিলেট', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2023-12-24 06:38:49', NULL, '2023-12-24 06:38:49'),
(2513, 1, 1, 4, 40, 'ফাতেমা পারভীন', '10', '01715234822', '', 'নীলফামারী, সৈয়দপুর', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-24 08:00:54', NULL, '2023-12-24 08:00:54'),
(2514, 1, 1, 4, 40, 'আব্দদুল হাই  হাওলাদার', '10', '01718040598', '', 'ভোলা চরফেশন ', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-24 08:07:09', NULL, '2023-12-24 08:07:09'),
(2515, 1, 1, 4, 40, 'ফাতেমা পারভীন', '10', '01715234822', '', 'নীলফামারী, সৈয়দপুর', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-24 08:18:43', NULL, '2023-12-24 08:18:43'),
(2516, 1, 1, 4, 49, 'Abdur Rahim', '10', '01714991312', '', 'মুক্তিযোদ্ধা ফয়সল আলম সপ্রাবি ভৈরব, কিশোরগঞ্জ  পোস্ট -২৩৫০ ', '', 1, 0, 'Active', 16, '2023-12-24 08:25:02', NULL, '2023-12-24 08:25:02'),
(2517, 1, 1, 4, 48, 'Ali Azam Mollik', '10', '01714852630', '', 'Kaliyabari.govt.primary.school, P.O: Dhangora, Code: 6700, Upo: Raiganj, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2023-12-24 08:35:07', NULL, '2023-12-24 08:35:07'),
(2518, 1, 1, 4, 47, 'মোঃ আজিজ', '10', '01575564064', '', 'জেলাঃনারায়ানগঞ্জ উপজেলাঃবন্দর ,পুলিশ কোয়াটার কাছে', ' শাওন লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-24 08:35:38', NULL, '2023-12-24 08:35:38'),
(2519, 1, 1, 4, 46, 'জাহাগীর সারোয়ার ', '10', '01715853237', '', 'গ্রাম -কলমা,ডাকঘর-কলমা, কোড- ১৫৩০, জেলা-মুন্সীগঞ্জ ,উপজেলা-লৌহজং', 'বিদ্যালয় -কলমা সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2023-12-24 08:36:26', NULL, '2023-12-24 08:36:26'),
(2520, 1, 1, 4, 48, 'Md. Habibur Rahman', '10', '01737001645', '', 'Benghari Shorkarpara govt.primary. school, P.O: Fultolahat, Code: 5000, Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-24 08:54:14', NULL, '2023-12-24 08:54:14'),
(2521, 1, 1, 4, 42, 'ফেরদোসি বেগম', '10', '01736460188', '', 'হরিমৃতু্য্য্ সরকারি প্রাথমিক বিদ্যালয় ,আমতলী, বরগুনা ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 42, '2023-12-24 08:55:38', NULL, '2023-12-24 08:55:38'),
(2522, 1, 1, 4, 48, 'Rowshan Akhter', '10', '01733572065', '', 'Chorchamita Ojifa.govt.primary.school, P.O: Chorchamita, Code: 3704, Upo: Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-12-24 09:36:33', NULL, '2023-12-24 09:36:33'),
(2523, 1, 1, 4, 42, 'শামসুর নাহার ', '10', '01745542884', '', 'বিদ্যালয় - খসখসিয়া সরকারি প্রাথমিক বিদ্যালয়, থানা -পুর্বধলা, ইউনিয়ন - নারান্দিয়া ', 'প্রধাব শিক্ষক ', 1, 0, 'Active', 42, '2023-12-24 09:47:05', NULL, '2023-12-24 09:47:05'),
(2524, 1, 1, 4, 49, 'ডা. এমরান আহমেদ', '10', '01723003669', '', 'শুভেচ্ছা ভিউ ভবন, কাজিহাটা, থানা: রাজপাড়া, রাজশাহী। ', '', 1, 0, 'Active', 16, '2023-12-24 10:49:05', NULL, '2023-12-24 10:49:05'),
(2525, 1, 1, 4, 48, 'Abdur Rouf', '10', '01740646209', '', 'Sheetlai.govt.primary.school,  Upo: Beerganj, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-24 11:06:27', NULL, '2023-12-24 11:06:27'),
(2526, 1, 1, 4, 49, 'মাঈন উদ্দিন জাহেদ', '10', '01715726143', '', 'ডি ১৯/৭ কাফকো হাউজিং কলোনী, আনোয়ারা , চট্টগ্রাম।', '', 1, 0, 'Active', 16, '2023-12-24 12:05:09', NULL, '2023-12-24 12:05:09'),
(2527, 1, 1, 4, 49, 'ইয়াসমীন আখতার সীমা', '10', '01718909458', '', 'রহনপুর আলহেরা ক্লিনিক সংলগ্ন স্লুইসগেট, রহনপুর, গোমস্তাপুর, চাঁপাইনবাবগঞ্জ।', '', 1, 0, 'Active', 16, '2023-12-26 03:03:07', NULL, '2023-12-26 03:03:07'),
(2528, 1, 1, 4, 49, 'Musabjir Hossain', '10', '01918460083', '', '42 Arambag Road, Sonadanga Khulna 9100', '', 1, 0, 'Active', 16, '2023-12-26 03:07:18', NULL, '2023-12-26 03:07:18'),
(2529, 1, 1, 4, 49, 'Amrin Saleh Shimu ', '10', '01763609015', '', 'Makbul Hossain College Kaderabad housing Ltd, Road no 02,block D,house no:9 opposite shopno super sh', '', 1, 0, 'Active', 16, '2023-12-26 03:17:44', NULL, '2023-12-26 03:17:44'),
(2530, 1, 1, 4, 49, ' মিনতি বিশ্বাস', '10', '+8801767921401', '', ' ১৩৬ নং মোল্লাকান্দি সরকারি প্রাথমিক বিদ্যালয়, গ্রাম: মোল্লাকান্দি, উপজেলা: রাজৌর, জেলা: মাদারিপুর', '', 1, 0, 'Active', 16, '2023-12-26 03:34:38', NULL, '2023-12-26 03:34:38'),
(2531, 1, 1, 4, 49, 'আব্দুর সালাম', '10', '+8801313542227', '', 'জেরা: বরিশাল, থানা: উজিরপুর, গ্রাম: খাদিণপাড়া, পোস্টঅফিস: ডাকুয়াহাট ৮২২৩', '', 1, 0, 'Active', 16, '2023-12-26 04:07:07', NULL, '2023-12-26 04:07:07'),
(2532, 1, 1, 4, 49, 'মো: মানিকুজ্জামান ', '10', ' 01728614647', '', 'ছাইকোলা দিঘলগ্রাম সরকারি প্রাথমিক বিদ্যালয়  চাটমোহর, পাবনা।', '', 1, 0, 'Active', 16, '2023-12-26 04:15:51', NULL, '2023-12-26 04:15:51'),
(2533, 1, 1, 4, 49, 'মো-দিদারুল ', '10', '01818218707', '', 'নাসিরাবাদ চট্টগ্রাম,সুন্দরবন', '', 1, 0, 'Active', 16, '2023-12-26 04:54:26', NULL, '2023-12-26 04:54:26'),
(2534, 1, 1, 4, 49, 'পীতাম্বর চন্দ', '10', '01613080789', '', ' গ্রামঃকাগাপাশা,ডাকঘরঃকাগাপাশা,উপজেলাঃবানিয়াচং, জেলাঃহবিগঞ্জ  পোস্ট অফিসের কোড : ৩৩৫০ বানিয়াচং', '', 1, 0, 'Active', 16, '2023-12-26 04:55:13', NULL, '2023-12-26 04:55:13'),
(2535, 1, 1, 4, 42, 'Faruk Hossain Talukdar', '10', '01724227124', '', 'Mohongonj , Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-12-26 04:59:29', NULL, '2023-12-26 04:59:29'),
(2536, 1, 1, 4, 42, 'Faruk Hossain Talukdar', '10', '01724227124', '', 'Mohongonj , Netrokona', 'head teacher', 1, 0, 'Active', 42, '2023-12-26 04:59:29', NULL, '2023-12-26 04:59:29'),
(2537, 1, 1, 4, 48, 'Shanjay Kumar Rai', '10', '01735765836', '', 'Muktarampur.govt.primary.school, Upo: Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2023-12-26 05:10:38', NULL, '2023-12-26 05:10:38'),
(2538, 1, 1, 4, 49, 'Md Solaiman', '10', '01718139164', '', 'karatia Delduar,Tangail', '', 1, 0, 'Active', 16, '2023-12-26 05:18:00', NULL, '2023-12-26 05:18:00'),
(2539, 1, 1, 4, 49, 'Chanchala Paul', '10', ' 01723399939', '', 'রাজশাহী উপশহর', '', 1, 0, 'Active', 16, '2023-12-26 05:45:14', NULL, '2023-12-26 05:45:14'),
(2540, 1, 1, 4, 49, 'মো: নুরুল আমিন প্রধান শিক্ষক', '10', '01712370513', '', 'গোয়ারীভাংগা সরকারি প্রাথমিক বিদ্যালয়। গ্রাম: ঘোষেরচর ডাকঘর: নরসিংহপুর উপজেলা : হিজলা জেলা: বরিশাল। প', '', 1, 0, 'Active', 16, '2023-12-26 06:01:32', NULL, '2023-12-26 06:01:32'),
(2541, 1, 1, 4, 49, 'Md. Shahjahan Sharif', '10', '01712308299', '', 'House #10 Road # 9/A,Flat 5A Basila City Developers Ltd, Mohammadpur, Dhaka 1207', '', 1, 0, 'Active', 16, '2023-12-26 06:46:28', NULL, '2023-12-26 06:46:28'),
(2542, 1, 1, 4, 42, 'Shopon Kumar Biswas', '10', '01720295328', '', 'Barori Govt Priamary School , Modon , Netrokona.', 'head teacher', 1, 0, 'Active', 42, '2023-12-26 07:39:17', NULL, '2023-12-26 07:39:17'),
(2543, 1, 1, 4, 42, 'Shofiqul Abedin', '10', '01716295947', '', 'Mohongonj , Netrokona , Post Office : Mohongonj , 2446', 'Head Teacher', 1, 0, 'Active', 42, '2023-12-26 07:51:50', NULL, '2023-12-26 07:51:50'),
(2544, 1, 1, 4, 42, 'Mahbubur Rahman', '10', '01718883056', '', 'Mohongonj , Netrokona , Post Office : Mohongonj , 2446', 'Head Teacher', 1, 0, 'Active', 42, '2023-12-26 07:56:32', NULL, '2023-12-26 07:56:32'),
(2545, 1, 1, 4, 41, 'প্রবীর কুমার বিশ্বাস ', '10', '01722096892', '', 'উজিরপুর ,বরিশাল ', '৫ নং পূর্ব সাতলা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-26 08:03:49', NULL, '2023-12-26 08:03:49'),
(2546, 1, 1, 4, 48, 'Md. Khorshed Alam', '10', '01750412518', '', 'Gilagaicha govt.primary.school, P.O: Sholakuri, Code:2001, Upo: Modhupur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-26 08:53:00', NULL, '2023-12-26 08:53:00'),
(2547, 1, 1, 4, 48, 'Mamunur Rashid', '10', '01735170835', '', 'Baghadoba.govt.primary.school, P.O: Hagurakuri, Code: 2001, Upo:Modhupur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-26 08:59:47', NULL, '2023-12-26 08:59:47'),
(2548, 1, 1, 4, 46, 'ইসমত আরা সুলতানা', '10', '01625092745', '', 'বি.কে.আফতার সরকারি প্রাথমিক বিদ্যালয় ,তেজগাকুনিপাড়া, তেজগাও', 'প্রধাণ শিক্ষক', 1, 0, 'Active', 46, '2023-12-26 09:02:37', NULL, '2023-12-26 09:02:37'),
(2549, 1, 1, 4, 49, 'মোঃ গিয়াস উদ্দিন', '10', '01795311387', '', 'গ্রাম মিলনের পাড়া পোস্ট পাকুল্যা থানা সোনাতলা জেলা বগুড়া উপজেলা সোনাতলা', '', 1, 0, 'Active', 16, '2023-12-26 09:07:31', NULL, '2023-12-26 09:07:31'),
(2550, 1, 1, 4, 48, 'Rafikul Islam Talukder', '10', '01716112776', '', 'Hashra Dokkhin govt.primary.school, P.O: Kaloha, Code: 1973, Upo: Kalihati, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-26 09:10:56', NULL, '2023-12-26 09:10:56'),
(2551, 1, 1, 4, 49, 'মোঃ হানিফ মিয়া প্রধান শিক্ষক,', '10', ' 01728512840', '', 'ম -রতনদী, চৌকিদার বাজার, (গলাচিপা মহিলা কলেজের দক্ষিণ দিকে) জেলা -পটুয়াখালী  উপজেলা: গলাচিপা, পোস্ট ', '', 1, 0, 'Active', 16, '2023-12-26 09:15:08', NULL, '2023-12-26 09:15:08'),
(2552, 1, 1, 4, 49, 'পবিত্র কুমার দাশ (প্রধান শিক্ষক', '10', '01721-479930', '', 'গ্রাম:কাশিম নগর ডাকঘর: কাশিম নগর পোস্ট কোড: ৯২৮২ উপজেলা: পাইকগাছা জেলা: খুলনা', '', 1, 0, 'Active', 16, '2023-12-26 09:26:52', NULL, '2023-12-26 09:26:52'),
(2553, 1, 1, 4, 49, ' - এনায়েতুল ইসলাম প্রধান শিক্ষক', '10', '01719760597', '', 'বড়ো মাই সরকারি প্রাথমিক বিদ্যালয় পোস্ট অফিস: হিলচিয়া, ২৩৩৭ উপজেলা : বাজিতপুর, কিশোরগঞ্জ', '', 1, 0, 'Active', 16, '2023-12-26 09:51:25', NULL, '2023-12-26 09:51:25'),
(2554, 1, 1, 4, 49, 'Swpan Sarkar', '10', '01550007291', '', 'উপজেলা: নোয়াখালি সদর, , উকিলপাড়া জেলা : নোয়াখালি', '', 1, 0, 'Active', 16, '2023-12-26 10:16:17', NULL, '2023-12-26 10:16:17'),
(2555, 1, 1, 4, 47, 'হিমু   প্রাঃ শিঃ ', '10', '01559313313', '', 'জেলা ; খাগড়াছড়ি, উপজেলা ;সদর', '', 1, 0, 'Active', 48, '2023-12-26 10:24:34', NULL, '2023-12-26 10:24:34'),
(2556, 1, 1, 4, 48, 'Aminur Rahman', '10', '01717139879', '', 'Boalmari govt.primary.school, P.O: Beerganj, Code:5220, Upo: Beerganj, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-26 10:31:09', NULL, '2023-12-26 10:31:09'),
(2557, 1, 1, 4, 48, 'Sreedam Chandra Dash', '10', '01724678569', '', 'Golapganj govt.primary.school, P.O: Golapganj, Code: 5220, Upo: Beerganj, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-26 10:36:34', NULL, '2023-12-26 10:36:34'),
(2558, 1, 1, 4, 48, 'Suroth Chandra Malo', '10', '01731562399', '', 'Ghechua.govt.primary.school, P.O: Nolua, Code: 1950, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-26 10:40:03', NULL, '2023-12-26 10:40:03'),
(2559, 1, 1, 4, 48, 'B.M Akhter Hossain', '10', '01718271598', '', 'Paikgacha Village govt.primary.school, P.O: Paikgacha, Code: 9280, Upo:Paikgacha, Dis:Khulna', 'School', 1, 0, 'Active', 47, '2023-12-26 10:59:34', NULL, '2023-12-26 10:59:34'),
(2560, 1, 1, 4, 49, 'Abdullah Al Mamun', '10', '01707189059', '', 'Imagine Computers Biponibag, Chandpur Sadar, Chandpur.', '', 1, 0, 'Active', 16, '2023-12-26 11:02:29', NULL, '2023-12-26 11:02:29'),
(2561, 1, 1, 4, 49, 'মো: সাইফুল ইসলাম  প্রধান শিক্ষক,', '10', '01735399329', '', 'কন্দর্প মনোহর পুর সপ্রাবি সাদুল্লাপুর, গাইবান্ধা।  পোস্টঅফিস: বড়জামালপুর  ৫৭১০', '', 1, 0, 'Active', 16, '2023-12-26 11:41:11', NULL, '2023-12-26 11:41:11'),
(2562, 1, 1, 4, 49, 'মিন্টু তালুকদার রাহুল   ', '10', '01756539049', '', 'গ্রাম:সনকাপন নতুন বাজার  ৫নং ওয়াড, ৯নং আমতৈল ইউনিয়ন   জেলা :মৌলভীবাজার ', '', 1, 0, 'Active', 16, '2023-12-27 03:04:20', NULL, '2023-12-27 03:04:20'),
(2563, 1, 1, 4, 49, 'মহিউদ্দিন খান মোহন ', '10', '01711427960', '', 'অ্যাম্বল নীলিমা, ফ্ল্যাট -৫/বি  ১৮০/৬/এ /১, তিতাস রোড, ব্যাংক কলোনি ,  পূর্ব রামপুরা (বনশ্রী ) ঢাকা ', '', 1, 0, 'Active', 16, '2023-12-27 03:35:13', NULL, '2023-12-27 03:35:13'),
(2564, 1, 1, 4, 49, 'মো:নজরুল ইসলাম', '10', '01724222738', '', ' -ডিমলা,জেলা-নীলফামারি-পোস্ট অফিস-দারাজ-৫৩৫১', '', 1, 0, 'Active', 16, '2023-12-27 03:42:58', NULL, '2023-12-27 03:42:58'),
(2565, 1, 1, 4, 49, 'Kazi Kamal Pasha', '10', '01819886019', '', 'জেলা-কুমিল্লা-উপজেলা-চোদ্দগ্রাম সুন্দরবন ', '', 1, 0, 'Active', 16, '2023-12-27 03:52:31', NULL, '2023-12-27 03:52:31'),
(2566, 1, 1, 4, 49, 'বিলাল উদ্দিন ', '10', '01749745257', '', 'কং/২০৫৯ শিবের বাজার পুলিশ ফাঁড়ি, জালালাবাদ থানা,সিলেট মেট্রোপলিটন পুলিশ, সিলেট', '', 1, 0, 'Active', 16, '2023-12-27 04:07:16', NULL, '2023-12-27 04:07:16'),
(2567, 1, 1, 4, 49, 'ইন্দ্রনাথ ', '10', '01721800066', '', 'জেলা-বরিশাল থানা- বানারীপাড়া-গোয়ালিয়া তেতলা পোস্ট-8290', '', 1, 0, 'Active', 16, '2023-12-27 04:46:59', NULL, '2023-12-27 04:46:59'),
(2568, 1, 1, 4, 41, 'রাজিয়া বেগম ', '10', '01719846722', '', 'কাউখালি, পিরোজপুর ।', '৩৬ নং বড়বেকুটিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-27 04:57:46', NULL, '2023-12-27 04:57:46'),
(2569, 1, 1, 4, 41, 'বিজয় কৃষ্ণ মজুমদার ', '10', '01727703892', '', 'গৌরনদী , বরিশাল ', '১০৭ নং সোমাদ্দারপাড় সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-27 05:39:09', NULL, '2023-12-27 05:39:09'),
(2570, 1, 1, 4, 41, 'সাইদা সুলতানা ', '10', '01760606162', '', 'টংগী, গাজিপুর । ', 'সাতাইশ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-27 05:48:45', NULL, '2023-12-27 05:48:45'),
(2571, 1, 1, 4, 46, 'মর্জিনা আক্তার ', '10', '01733665981', '', 'বিদ্যালয় - গুনাহার  সরকারি প্রাথমিক বিদ্যালয়, উপজেলা -দুপচাচিয়া, জেলা- বগুড়া', 'প্রধাব শিক্ষক ', 1, 0, 'Active', 46, '2023-12-27 05:49:00', NULL, '2023-12-27 05:49:00'),
(2572, 1, 1, 4, 49, 'রফিকুল ইসলাম ', '10', '01718504432', '', 'পাথরঘাটা উপজেলা - বরগুনা জেলা আজিদাবাদ পোস্ট অফিস-৮৭২০', '', 1, 0, 'Active', 16, '2023-12-27 06:44:07', NULL, '2023-12-27 06:44:07'),
(2573, 1, 1, 4, 45, 'শাহিদা নাছরীন ( প্রধান শিক্ষক )', '10', '01817712187', '', 'পোস্ট অফিস- ভান্ডার শরীফ, কোড- ৪৩৫২, উপজেলা- ফটিকছড়ি, জেলা- চট্টগ্রাম', 'আজিমনগর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-27 06:52:33', NULL, '2023-12-27 06:52:33'),
(2574, 1, 1, 4, 49, ' আজিমউদ্দিন', '10', '+8801813336283', '', 'জেলা: চট্টগ্রাম, থানা: বন্দর,  etz কলসির দিঘী রুট, ওমরসাপাড়া জামে মসজিদ সংলগ্ন', '', 1, 0, 'Active', 16, '2023-12-27 07:08:54', NULL, '2023-12-27 07:08:54'),
(2575, 1, 1, 4, 49, 'গুলশান আক্তার চৌধুরী ', '10', '01812335025', '', 'যশপুর সরকারি প্রাথমিক বিদ্যালয়। মুন্সিরহাট, চৌদ্দগ্রাম,কুমিল্লা', '', 1, 0, 'Active', 16, '2023-12-27 07:37:08', NULL, '2023-12-27 07:37:08'),
(2576, 1, 1, 4, 49, 'এডভোকেট রিপন সরকার', '10', '01922188762', '', 'গ্রাম : মাওনা উত্তরপাড়া পোস্ট: মাওনা বাজার থানা শ্রীপুর জেলা গাজীপুর হামিম ডেনিম এর সাথে, নয়নপুর ব', '', 1, 0, 'Active', 16, '2023-12-27 08:57:00', NULL, '2023-12-27 08:57:00'),
(2577, 1, 1, 4, 40, 'নিত্য রঞ্জন মন্ডল', '10', '01303466003', '', 'স্কুলঃহাসখালি সঃপ্রাঃবি,পোস্ট- হাসখালি,কোড-১৫৫৩,উপঃআশাশুনি,জেলা সাতক্ষীরা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-27 09:01:23', NULL, '2023-12-27 09:01:23'),
(2578, 1, 1, 4, 46, 'কামাল উদ্দিন আব্বাসী', '10', '01710363190', '', 'বিদ্যালয়-চাকুলিয়া সরকারি প্রাথমিক বিদ্যালয় , ঠিকানা- সাভার, ঢাকা', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-12-27 09:17:35', NULL, '2023-12-27 09:17:35'),
(2579, 1, 1, 4, 46, 'ইসরাত জাহান মুন্নি', '10', '01717466832', '', 'দক্ষিন রাওঘা সরকারি প্রাথমিক বিদ্যালয় ,আমতলী, বরগুনা', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2023-12-27 09:39:22', NULL, '2023-12-27 09:39:22'),
(2580, 1, 1, 4, 48, 'Aynun Nahar Johura', '10', '01716861587', '', 'Chilimpur.govt.primary.school, P.O: Chilimpur, Code: 1950, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-27 09:50:11', NULL, '2023-12-27 09:50:11'),
(2581, 1, 1, 4, 40, 'নূর ইসলাম', '10', '01743186447', '', 'আমতলি,বরগুনা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-27 10:00:26', NULL, '2023-12-27 10:00:26'),
(2582, 1, 1, 4, 48, 'Kubad Hossain Sharkar', '10', '01725233404', '', 'Khoyerbari 1, govt.primary.school, P.O: Khoyerbari, Code: 5260, Upo: Fulbari, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-27 10:01:27', NULL, '2023-12-27 10:01:27'),
(2583, 1, 1, 4, 45, 'মুর্শিদ মিঞা ( প্রধান শিক্ষক )', '10', '01921118601/01715267212', '', 'পোস্ট অফিস- পাথালিয়া কান্দি, কোড- ৩৫৪১, উপজেলা- হোমনা, জেলা- কুমিল্লা', 'পাথালিয়া কান্দি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-27 10:05:08', NULL, '2023-12-27 10:05:08'),
(2584, 1, 1, 4, 40, 'জাকির হোসেন খান', '10', '01713962154', '', 'বরগুনা,আমতলি', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-27 10:05:10', NULL, '2023-12-27 10:05:10'),
(2585, 1, 1, 4, 49, 'মো:আশরাফ হোসেন ঠিকানা', '10', '01722-122637', '', ' ব্রাহ্মণবাড়িয়া সদর,  পৈরতলা', '', 1, 0, 'Active', 16, '2023-12-27 10:21:17', NULL, '2023-12-27 10:21:17'),
(2586, 1, 1, 4, 42, 'Md. Rasel Sabrin', '10', '01727980451', '', '23 Uttor Betagi Govt Primary School , Betagi , Borguna', 'Head Teacher', 1, 0, 'Active', 42, '2023-12-27 10:44:23', NULL, '2023-12-27 10:44:23'),
(2587, 1, 1, 4, 47, 'অপুব কুমার সরকার', '10', '01746272247', '', 'জেলাঃফরিদপুর উপজেলাঃ নগরকান্দা পোস্ট ঃ নগর কান্দা কোড ৭৮৪০', '', 1, 0, 'Active', 48, '2023-12-27 11:00:02', NULL, '2023-12-27 11:00:02'),
(2588, 1, 1, 4, 41, 'জাহিদা বেগম ', '10', '01714932970', '', 'কাঠালিয়া, ঝালকাঠি।', '৬০ নং লতাবুনিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-28 03:22:17', NULL, '2023-12-28 03:22:17'),
(2589, 1, 1, 4, 45, 'এস এম আব্দুর রব', '10', '01718659704/01774666631', '', 'টিকানা: বনওয়ারীনগর মডেল সরকারি প্রাথমিক বিদ্যালয়, উপজেলা- ফরিদপুর, জেলা-পাবনা', 'প্রধান শিক্ষক', 1, 0, 'Active', 45, '2023-12-28 03:55:50', NULL, '2023-12-28 03:55:50'),
(2590, 1, 1, 4, 49, 'মুর্শেদা সিদ্দিকা', '10', '01712432402', '', 'পশ্চিম নয়পাড়া, আশেক মাহমুদ কলেজ পুকুর পার, সদর, জামালপুর।  ', '', 1, 0, 'Active', 16, '2023-12-28 04:01:04', NULL, '2023-12-28 04:01:04'),
(2591, 1, 1, 4, 45, 'মো: ইলিয়াস ( প্রধান শিক্ষক)', '10', '01558351411', '', 'পোস্ট অফিস- চুনতি, কোড- ৪৩৯৮, উপজেলা- লোহাগাড়া, জেলা- চট্টগ্রাম', 'চুনতি হাকিমিয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-28 04:09:56', NULL, '2023-12-28 04:09:56'),
(2592, 1, 1, 4, 49, 'মোঃ হাসান উদ্দিন, ', '10', '01726278858', '', 'পুরানপাড়া সরকারি প্রাথমিকবিদ্যালয়, রাঙ্গামাটি সদর উপজেলা,', '', 1, 0, 'Active', 16, '2023-12-28 04:10:49', NULL, '2023-12-28 04:10:49'),
(2593, 1, 1, 4, 47, 'মাহমুদুর ইসলাম', '10', '01515201800', '', 'জেলাঃ গাজিপুর , উপজেলা , কালিগঞ্জ , ইউনিয়ন ,জামালপুর ', 'মেহেন্দিপুর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-12-28 04:16:24', NULL, '2023-12-28 04:16:24'),
(2594, 1, 1, 4, 49, 'বিএম রিপন হাসান', '10', '01726285659', '', 'পুলিশ সুপারের কার্যলয় কুষ্টিয়া সদর কুষ্টিয়া।', '', 1, 0, 'Active', 16, '2023-12-28 04:28:12', NULL, '2023-12-28 04:28:12'),
(2595, 1, 1, 4, 40, 'দেলোয়ার হোসেন মজুমদার', '10', '01818772131', '', 'স্কুলঃবামুটিয়া সপ্রাবি,পোস্ট-মহিচাইল -৩৫১০,উপঃচান্দিনা,জেলা কুমিল্লা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-28 04:46:45', NULL, '2023-12-28 04:46:45'),
(2596, 1, 1, 4, 49, 'মোছা- শামছুরনার ', '10', '01718100449', '', 'জেলা-পিয়োজপুর-উপজেলা-কাউখালি, কুচুয়াকাঠি সা: প্রা:বিদ্য', '', 1, 0, 'Active', 16, '2023-12-28 05:09:06', NULL, '2023-12-28 05:09:06'),
(2597, 1, 1, 4, 46, 'নাদিম হোসেন ', '10', '01759885846', '', 'বিদ্যালয় -২৮ নং আড়াইপাড়া সরকারি প্রাথমিক বিদ্যালয়। আড়াইপাড়া, ইশিবপুর,রাজৈর, মাদারীপুর', 'সহকারি শিক্ষক ', 1, 0, 'Active', 46, '2023-12-28 05:46:08', NULL, '2023-12-28 05:46:08'),
(2598, 1, 1, 4, 41, 'রেভা বালা ', '10', '01729361787', '', 'আগৈলঝাড়া , বরিশাল । ', '২৬ নং পঃ রাজিহার সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-28 06:07:54', NULL, '2023-12-28 06:07:54'),
(2599, 1, 1, 4, 41, 'রেভা বালা ', '10', '01729361787', '', 'আগৈলঝাড়া , বরিশাল । ', '২৬ নং পঃ রাজিহার সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-28 06:07:54', NULL, '2023-12-28 06:07:54'),
(2600, 1, 1, 4, 41, 'রেভা বালা ', '10', '01729361787', '', 'আগৈলঝাড়া , বরিশাল । ', '২৬ নং পঃ রাজিহার সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-28 06:07:54', NULL, '2023-12-28 06:07:54'),
(2601, 1, 1, 4, 49, 'আব্দুল আলম ', '10', '01714939445', '', ' কলারোয়া উপজেলা, সাতক্ষীরা জেলা  পোস্ট-খামার আলী-৯৪১৩', '', 1, 0, 'Active', 16, '2023-12-28 06:13:29', NULL, '2023-12-28 06:13:29'),
(2602, 1, 1, 4, 41, 'আফরোজা আক্তার ', '10', '01715635217', '', 'আগৈলঝাড়া , বরিশাল । ', '৩নং উঃ শিহিপাশা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-28 06:42:20', NULL, '2023-12-28 06:42:20'),
(2603, 1, 1, 4, 40, 'শেখ মিজানুর রহমান', '10', '01718848683', '', 'স্কুলঃবারাশিয়া কাজী আশরাফ উদ্দিন সপ্রাবি,পোস্ট সিংগাতি-৯৩৭০,উপঃফকিরহাট,জেলাঃবাগেরহাট', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-28 06:52:09', NULL, '2023-12-28 06:52:09'),
(2604, 1, 1, 4, 49, 'Jobeda Akter', '10', '01722812644', '', 'ভোজেশ্বর বাজার সরকারি প্রাথমিক বিদ্যালয়,  ভোজেশ্বর,  নড়িয়া, শরীয়তপুর।', '', 1, 0, 'Active', 16, '2023-12-28 06:58:04', NULL, '2023-12-28 06:58:04'),
(2605, 1, 1, 4, 40, 'ডলি দাস', '10', '01721688914', '', ' স্কুলের নামঃ শ্রীরামকৃষ্ণ সঃপ্রাঃবিঃ,    পোস্টঃ ষাটতলা,ইউনিয়ন বেতাগা    উপজেলাঃ ফকিরহাট    জেলাঃ বা', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-28 07:00:00', NULL, '2023-12-28 07:00:00'),
(2606, 1, 1, 4, 49, 'হুমায়ুন কবীর চৌধুরী ', '10', '01712346196', '', 'জিয়াখড়া সরকারি প্রাথমিক বিদ্যালয় উপজেলা ঃখালিয়াজুরী জেরাঃনেত্রকোণা', '', 1, 0, 'Active', 16, '2023-12-28 07:07:49', NULL, '2023-12-28 07:07:49'),
(2607, 1, 1, 4, 41, 'মোঃ জাকির হোসেন ', '10', '01714511575', '', 'কাঠালিয়া, ঝালকাঠি।', '৭৩ নং আব্দুস ছোমেদ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-28 08:02:28', NULL, '2023-12-28 08:02:28'),
(2608, 1, 1, 4, 48, 'Shahnaz Akter', '10', '01686865731', '', 'Mushuria govt.primary.school, P.O: Elashin, Code:1913, Upo: Delduar, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-28 08:14:12', NULL, '2023-12-28 08:14:12'),
(2609, 1, 1, 4, 48, 'Md. Mobarak Hossain', '10', '01734560717', '', 'Chokdofor govt.primary.school, Upo: Beerganj, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-28 08:19:28', NULL, '2023-12-28 08:19:28'),
(2610, 1, 1, 4, 48, 'Shushoma Rani Mondol', '10', '01718927799', '', '24 No, Mothobati Govt.primary.school, Post Office: Godaipur, post code: 9281, Upozila: Paikgacha, Di', 'School', 1, 0, 'Active', 47, '2023-12-28 08:23:08', NULL, '2023-12-28 08:23:08'),
(2611, 1, 1, 4, 48, 'Rezaur Rahman Khan', '10', '01724079986', '', 'Chakail govt.primary.school, P.O: Beerganj, Code: 5220, Upo: Beerganj, Dis:Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-28 08:31:54', NULL, '2023-12-28 08:31:54'),
(2612, 1, 1, 4, 47, 'মোঃ আজিজ', '10', '01575564064', '', 'জেলাঃনারায়ানগঞ্জ উপজেলাঃবন্দর ,পুলিশ কোয়াটার কাছে', ' শাওন লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-28 08:34:09', NULL, '2023-12-28 08:34:09'),
(2613, 1, 1, 4, 48, 'Md.Riaz Uddin ', '10', '01724184957', '', 'Shomiteerhat govt.primary.school, Upo: Sadar, Dis: Laxmipur', '01724184957', 1, 0, 'Active', 47, '2023-12-28 08:40:45', NULL, '2023-12-28 08:40:45'),
(2614, 1, 1, 4, 48, 'Moktar uz zaman Mia', '10', '01718607583', '', 'Hogoldanga.govt.primary.school, P.O: Shreepur, Code: 7610, Upo: Shreepur, Dis:Magura', 'School', 1, 0, 'Active', 47, '2023-12-28 08:48:26', NULL, '2023-12-28 08:48:26'),
(2615, 1, 1, 4, 47, 'সমীর হাওলাদার', '10', '01716993410', '', 'জেলাঃহবিগঞ্জ ,উপজেলাঃনবিগঞ্জ সদর ,কোডঃ৩৩৭০', 'পশ্চিম  তিমির সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 48, '2023-12-28 08:53:56', NULL, '2023-12-28 08:53:56'),
(2616, 1, 1, 4, 47, 'রফিকুল ইসলাম', '10', '01721400912', '', 'জেলাঃসুনামগঞ্জ  উপজেলাঃধ্মপাশা ,কোডঃ২৪৫০', 'কাইকুরি সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2023-12-28 09:00:23', NULL, '2023-12-28 09:00:23'),
(2617, 1, 1, 4, 49, 'Nillufa Yeasmin', '10', '01718407699', '', 'শিশইল সরকারি প্রাথমিক বিদ্যালয়, উপজেলা : মান্দা জেলা : নওগাঁ।', '', 1, 0, 'Active', 16, '2023-12-28 09:50:53', NULL, '2023-12-28 09:50:53'),
(2618, 1, 1, 4, 47, 'রিপন শেখ', '10', '01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি লাইব্রেরি', 1, 0, 'Active', 48, '2023-12-28 10:03:13', NULL, '2023-12-28 10:03:13'),
(2619, 1, 1, 4, 46, 'মুসা পেপার এন্ড স্টেশনারি ', '10', '01718786367', '', 'ঠিকানা- খাজা মার্কেট ,বগুড়া সদর ', 'লাইব্রেরি ', 1, 0, 'Active', 46, '2023-12-28 10:04:36', NULL, '2023-12-28 10:04:36'),
(2620, 1, 1, 4, 49, 'Shakhawoat Hossen', '10', '01823779520', '', 'Boteswar,,Jalalabad cantonment Sylhet Sylhet Sadar Jalalabad Cantonment', '', 1, 0, 'Active', 16, '2023-12-28 10:19:04', NULL, '2023-12-28 10:19:04'),
(2621, 1, 1, 4, 48, 'Md. Golam Mostafa', '10', '01721925775', '', 'Mohishmara poshchim.govt.primary school, P.O: Arsha, Code: 1996, Upo: Modhupur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-28 10:53:04', NULL, '2023-12-28 10:53:04'),
(2622, 1, 1, 4, 49, ' মো: শফিকুল ইসলাম', '10', '+8801750769340', '', ' নাম: মো: শফিকুল ইসলাম ঠিকানা: পুলিশ ট্রেনিং সেন্টার, টাঙ্গাইল  থানা: মির্জাপুর, জেলা: টাঙ্গাইল', '', 1, 0, 'Active', 16, '2023-12-28 11:14:33', NULL, '2023-12-28 11:14:33'),
(2623, 1, 1, 4, 49, 'আব্দুল মান্নান আজাদ', '10', '01823907136', '', 'চট্টগ্রাম জেলার,চন্দনাইশ উপজেলা,জোয়ারা পোস্ট-৪৩৮০', '', 1, 0, 'Active', 16, '2023-12-28 11:25:11', NULL, '2023-12-28 11:25:11'),
(2624, 1, 1, 4, 49, 'ওমল চাকমা ', '10', '01552382446', '', 'রাংঙ্গামাটি সদর ', '', 1, 0, 'Active', 16, '2023-12-30 04:09:49', NULL, '2023-12-30 04:09:49'),
(2625, 1, 1, 4, 49, 'Hasna Hena', '10', '01718962244', '', 'হাছনা হেনা,বোচাগন্জ, দিনাজপুর।', '', 1, 0, 'Active', 16, '2023-12-30 04:27:22', NULL, '2023-12-30 04:27:22'),
(2626, 1, 1, 4, 49, 'শামছুর রহমান', '10', '+8801716600936', '', '১০৪০ কাজি টাওয়ার, রেসকোর্স আদর্শ সদর কুমিল্লা দেলতা হাসপাতাল। উপজেলা: কুমিল্লা সদর পুলিশ লাইন', '', 1, 0, 'Active', 16, '2023-12-30 04:50:37', NULL, '2023-12-30 04:50:37'),
(2627, 1, 1, 4, 49, 'ইসলাম উদ্দিন ', '10', '01718803310', '', 'আলোরমেলা,কিশোরগঞ্জ। উপজেলা: কিশোরগঞ্জ সদর', '', 1, 0, 'Active', 16, '2023-12-30 05:02:35', NULL, '2023-12-30 05:02:35'),
(2628, 1, 1, 4, 49, 'NKA PALASH', '10', '01715267602', '', 'HOUSE NO 82, SHOSHTHI TALA PARA JESSORE [ DISTRICT TOWN ] 7400', '', 1, 0, 'Active', 16, '2023-12-30 05:26:50', NULL, '2023-12-30 05:26:50'),
(2629, 1, 1, 4, 49, 'Md.kawsar uddin kazol.', '10', '01836781178', '', 'Char mohiuddin bazar.subornochar.noakhali', '', 1, 0, 'Active', 16, '2023-12-30 05:39:08', NULL, '2023-12-30 05:39:08'),
(2630, 1, 1, 4, 49, 'মোঃ নুরুল আলম ', '10', '01829392547', '', 'বাঁকরা সরকারি প্রাথমিক বিদ্যালয় মনোহরগঞ্জ,কুমিল্লা', '', 1, 0, 'Active', 16, '2023-12-30 06:32:01', NULL, '2023-12-30 06:32:01'),
(2631, 1, 1, 4, 41, 'নিখিল চন্দ্র দেবনাথ ', '10', '01715919030', '', 'কাঠালিয়া, ঝালকাঠি।', '২৯ নং উওর বাশবুনিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-30 06:59:40', NULL, '2023-12-30 06:59:40'),
(2632, 1, 1, 4, 49, 'মোঃ মতিয়ার রহমান', '10', '01912671317 01710548851', '', 'কার্পাসডাঙ্গা দামুড়হুদা চুয়াডাঙ্গা', '', 1, 0, 'Active', 16, '2023-12-30 07:58:54', NULL, '2023-12-30 07:58:54'),
(2633, 1, 1, 4, 47, 'মোঃ মুমিনুর রহমান', '10', '01761774442', '', 'জেলাঃসিলেট সদর সপ্তদিপা জামতলা', '', 1, 0, 'Active', 48, '2023-12-30 10:46:39', NULL, '2023-12-30 10:46:39'),
(2634, 1, 1, 4, 49, 'আফরোজা ', '10', '01305452849', '', 'শো-রুম ', '', 1, 0, 'Active', 16, '2023-12-30 10:48:13', NULL, '2023-12-30 10:48:13'),
(2635, 1, 1, 4, 49, 'Sayara Himu ', '10', '01760909435', '', 'Dewra bazar,  tongi,  gazipur', '', 1, 0, 'Active', 16, '2023-12-31 03:25:28', NULL, '2023-12-31 03:25:28'),
(2636, 1, 1, 4, 48, 'Sabina Khatun', '10', '01751072680', '', 'Shimul Dair govt.primary.school, P.O: Shimul Dair, Code: 6710, Upo:Kazipur, Dis: shirajganj', 'School', 1, 0, 'Active', 47, '2023-12-31 04:03:44', NULL, '2023-12-31 04:03:44'),
(2637, 1, 1, 4, 48, 'Sayeda Anarkoli', '10', '01723996700', '', 'Doruapara.govt.primary.school, Upo: Sadar, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2023-12-31 04:11:07', NULL, '2023-12-31 04:11:07'),
(2638, 1, 1, 4, 48, 'Monira Sultana', '10', '01718796062', '', 'Tatihara govt.primary.school, P.O: Palima, Code: 1975, Upo: Kalihati, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-31 04:18:59', NULL, '2023-12-31 04:18:59'),
(2639, 1, 1, 4, 41, 'সাহানা আক্তার ', '10', '01716717382', '', 'কাউখালি, পিরোজপুর ।', '৫২ নং কুমিয়ান সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-31 04:22:00', NULL, '2023-12-31 04:22:00'),
(2640, 1, 1, 4, 41, 'রেকসনা বালা রায় ', '10', '01961960196', '', 'বোরহানউদ্দিন , ভোলা ', 'আরব আলি আইডিয়াল সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-31 04:30:06', NULL, '2023-12-31 04:30:06'),
(2641, 1, 1, 4, 41, 'সুশিল চন্দ্র দাস ', '10', '01747725717', '', 'গৌরনদী ,বরিশাল ', '৮নং দোনারকান্দি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2023-12-31 04:50:30', NULL, '2023-12-31 04:50:30'),
(2642, 1, 1, 4, 48, 'M.A Hanif', '10', '01717220076', '', 'Shinger bari govt.primary.school, Upo: Modhupur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2023-12-31 05:02:19', NULL, '2023-12-31 05:02:19'),
(2643, 1, 1, 4, 49, 'মোস্তফা কামাল', '10', '+8801719529058', '', 'জেলা: শেরপুর, উপজেলা: নকলা সদর', '', 1, 0, 'Active', 16, '2023-12-31 05:08:41', NULL, '2023-12-31 05:08:41'),
(2644, 1, 1, 4, 49, 'নজরুল ইসলাম, প্রধান শিক্ষক', '10', '+8801728263838', '', 'বরকালিনগর সরকারি প্রাথমিক বিদ্যালয়, ইউনিয়ন: নাগেরপাড়া, উপজেলা: গোসাইর হাট, জেলা: শরিয়তপুর', '', 1, 0, 'Active', 16, '2023-12-31 05:21:59', NULL, '2023-12-31 05:21:59'),
(2645, 1, 1, 4, 49, 'শাহানা সুলতানা', '10', '01815323998', '', 'কেরনখাল সরকারি প্রাথমিক বিদ্যালয় গ্রাম: নূরিপাড়া, ডাকঘর : নূরমানিকচর ৩৫১০, উপজেলা: চান্দিনা, জেলা: ', '', 1, 0, 'Active', 16, '2023-12-31 06:02:09', NULL, '2023-12-31 06:02:09'),
(2646, 1, 1, 4, 46, 'টাউন প্রেস ', '10', '01834040764', '', 'নাটোর সদর ', 'লাইব্রেরিয়ান ', 1, 0, 'Active', 46, '2023-12-31 06:49:11', NULL, '2023-12-31 06:49:11'),
(2647, 1, 1, 4, 46, 'বিকাশ পোদ্দার ', '10', '01715945599', '', 'নাটোর সদর ', 'লাইব্রেরিয়ান ', 1, 0, 'Active', 46, '2023-12-31 06:54:41', NULL, '2023-12-31 06:54:41'),
(2648, 1, 1, 4, 49, 'জিয়ারুল হক ', '10', '01716875470', '', 'সাতক্ষীরা,শ্যামনগর,আটুলিয়া বেরালক্ষি সা: প্রা:বিদ্যা। ', '', 1, 0, 'Active', 16, '2023-12-31 07:17:14', NULL, '2023-12-31 07:17:14'),
(2649, 1, 1, 4, 45, 'সাখাওয়াত রায়হান', '10', '01816723205', '', 'পোস্ট অফিস- কাটিরহাট, কোড- ৪৩৩৩, উপজেলা- হাটহাজারী, জেলা- চট্টগ্রাম', 'প্রধান শিক্ষক', 1, 0, 'Active', 45, '2023-12-31 07:18:08', NULL, '2023-12-31 07:18:08'),
(2650, 1, 1, 4, 46, 'সৃষ্টি প্রকাশনী ', '10', '01716697073', '', 'নাটোর সদর ', 'লাইব্রেরিয়ান ', 1, 0, 'Active', 46, '2023-12-31 07:37:19', NULL, '2023-12-31 07:37:19'),
(2651, 1, 1, 4, 49, 'মো- আব্দুল রাজ্জাক ', '10', '01718017726', '', ' ঠাকুগাও জেলা-বালিয়াডা', '', 1, 0, 'Active', 16, '2023-12-31 07:46:09', NULL, '2023-12-31 07:46:09'),
(2652, 1, 1, 4, 49, 'মো- আব্দুল রাজ্জাক ', '10', '01718017726', '', 'জেলা-ঠাকুরগাঁও ,বালিয়াডাঙ্গী উপজেলা , কলেজ রোড', '', 1, 0, 'Active', 16, '2023-12-31 07:49:16', NULL, '2023-12-31 07:49:16'),
(2653, 1, 1, 4, 45, 'সংহিতা ভৌমিক ( প্রধান শিক্ষক )', '10', '01746184582', '', 'পোস্ট অফিস- রাজাপাড়া, কোড- ৩৫00, উপজেলা- কুমিল্লা সদর দক্ষিন, জেলা- কুমিল্লা', 'মুন্সি এম আলী সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2023-12-31 08:17:54', NULL, '2023-12-31 08:17:54'),
(2654, 1, 1, 4, 40, 'সেলিম উদ্দিন ', '10', '01812720822', '', 'কোনাগ্রাম ১ সঃপ্রাঃবি।বিয়ানিবাজার,সিলেট', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2023-12-31 08:28:57', NULL, '2023-12-31 08:28:57'),
(2655, 1, 1, 4, 48, 'Abdur Rouf', '10', '01740646209', '', 'Sheetlai.govt.primary.school, P.O: Beerganj, Code:5220,Upo: Beerganj, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-31 09:43:55', NULL, '2023-12-31 09:43:55'),
(2656, 1, 1, 4, 48, 'Md. Omor Faruk', '10', '01719857969', '', 'Chokrampur govt.primary.school, Upo: Khan shama, Dis: Dinajpur', 'School', 1, 0, 'Active', 47, '2023-12-31 09:56:56', NULL, '2023-12-31 09:56:56'),
(2657, 1, 1, 4, 48, 'S.M. Shamim Reza', '10', '01745760972', '', 'Shanta Enterprise, Upo: Kazipur, Dis: Shirajganj', 'Shanta Enterprise', 1, 0, 'Active', 47, '2023-12-31 10:30:52', NULL, '2023-12-31 10:30:52'),
(2658, 1, 1, 4, 42, 'Abdul Hamid Master ', '10', '01725621932', '', 'Upojela Dokkhin Gate , Vobanigonj Bazar , Baghmara , Rajshahi.', 'Head Teacher', 1, 0, 'Active', 42, '2023-12-31 10:38:07', NULL, '2023-12-31 10:38:07'),
(2659, 1, 1, 4, 42, 'Abdul Hamid Master', '10', '01725621932', '', 'Upojela Dokkhin Gate , Vobanigonj Bazar , Baghmara , Rajshahi  ', 'Head Teacher', 1, 0, 'Active', 42, '2023-12-31 10:42:26', NULL, '2023-12-31 10:42:26'),
(2660, 1, 1, 4, 48, 'Md. Abdus Sobhan', '10', '01746323649', '', 'Luchiya Nogorbari govt.primary school, P.O: Gangair Bazar, Code: 1996, Upo: Modhupur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-31 10:53:19', NULL, '2023-12-31 10:53:19'),
(2661, 1, 1, 4, 41, 'মোঃ জায়েদুল  আহসান ', '10', '01748247819', '', 'পাথরঘাটা , বরগুনা । ', 'বি আর টি সি রোড ', 1, 0, 'Active', 43, '2023-12-31 10:58:05', NULL, '2023-12-31 10:58:05'),
(2662, 1, 1, 4, 47, 'শ্যামল', '10', '01736141211', '', 'জেলাঃ পিরোজপুর  উপজেলাঃমোডবাড়িয়া কোডঃ৮৫৬০', '', 1, 0, 'Active', 48, '2023-12-31 11:10:58', NULL, '2023-12-31 11:10:58'),
(2663, 1, 1, 4, 48, 'Md. Azharul Islam Mia', '10', '01749693010', '', 'Jugirkokha(Bakpara) govt.primary.school, Upo: Shakhipur, Dis: Tangail', 'School', 1, 0, 'Active', 47, '2023-12-31 11:16:16', NULL, '2023-12-31 11:16:16'),
(2664, 1, 1, 4, 47, 'মোহাম্মাদ এনামুল হক', '10', '01717447049', '', 'জেলাঃ হবিগঞ্জ উপজেলাঃ নবিগঞ্জ, পোস্টঃপানিউমদা  কোডঃ৩৩১০', '', 1, 0, 'Active', 48, '2023-12-31 11:18:15', NULL, '2023-12-31 11:18:15');
INSERT INTO `child_atype` (`caid`, `compid`, `catid`, `matid`, `satid`, `cadetails`, `chCode`, `chMobile`, `chEmail`, `chAddress`, `chCompany`, `chType`, `chBalance`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(2665, 1, 1, 4, 48, 'Md. Tokbir Hossain', '10', '01716218753', '', 'Hatpukuria.govt.primary.school, Upo: Chatkhil, Code: 3870, Upo: Chatkhil, Dis:Noakhali', 'School', 1, 0, 'Active', 47, '2023-12-31 11:23:43', NULL, '2023-12-31 11:23:43'),
(2666, 1, 1, 4, 48, 'Ripon Sheikh', '10', '01725727078', '', 'Panjeri Library, Shunamganj Sadar, Shunamganj', 'Library', 1, 0, 'Active', 47, '2023-12-31 11:29:42', NULL, '2023-12-31 11:29:42'),
(2667, 1, 1, 4, 48, 'Ripon Sheikh', '10', '01725727078', '', 'Panjeri Library, Shunamganj Sadar, Shunamganj', 'Library', 1, 0, 'Active', 47, '2023-12-31 11:42:50', NULL, '2023-12-31 11:42:50'),
(2668, 1, 1, 4, 49, 'Iffat Ara', '10', '01303003667', '', 'Rangpur sadar community medical college পূর্বগেট', '', 1, 0, 'Active', 16, '2024-01-01 03:38:21', NULL, '2024-01-01 03:38:21'),
(2669, 1, 1, 4, 49, 'হাছনা হেনা', '10', '01718962244', '', 'বোচাগন্জ, দিনাজপুর।', '', 1, 0, 'Active', 16, '2024-01-01 03:42:10', NULL, '2024-01-01 03:42:10'),
(2670, 1, 1, 4, 41, 'মোঃ জায়েদুল  আহসান ', '10', '01748247819', '', 'পাথরঘাটা , বরগুনা । ', 'বি আর টি সি রোড ', 1, 0, 'Active', 43, '2024-01-01 04:15:15', NULL, '2024-01-01 04:15:15'),
(2671, 1, 1, 4, 47, 'রিপন শেখ', '10', '01725727078', '', 'জেলাঃসুনামগঞ্জ সদর', 'পাঞ্জেরি লাইব্রেরি', 1, 0, 'Active', 48, '2024-01-01 04:16:06', NULL, '2024-01-01 04:16:06'),
(2672, 1, 1, 4, 49, 'মো-নুরহোসেন রানা', '10', '01827864302', '', 'মোবাইল ল্যাব মক্কা সুফার মার্কেট, নোয়াখালি , মাজদী সদর ', '', 1, 0, 'Active', 16, '2024-01-01 05:03:41', NULL, '2024-01-01 05:03:41'),
(2673, 1, 1, 4, 46, 'ইমাম হোসেন ', '10', '01723967191', '', 'কাদিপুর ২ সরকারি প্রাথমিক বিদ্যালয় , গোদাগাড়ি ,রাজশাহী', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2024-01-01 07:57:15', NULL, '2024-01-01 07:57:15'),
(2674, 1, 1, 4, 47, 'মোঃ আব্দুল হান্নান', '10', '01818193974', '', ' বিদ্যালয়ঃমইশাই সঃ প্রাঃ বিঃ জেলাঃ নোয়াখালী উপজেলাঃ সেনবাগ,', ' বিদ্যালয়ঃমইশাই সঃ প্রাঃ বিঃ জেলা', 1, 0, 'Active', 48, '2024-01-01 08:05:09', NULL, '2024-01-01 08:05:09'),
(2675, 1, 1, 4, 45, 'কামরুজ্জামান ( প্রধান শিক্ষক )', '10', '01814906374', '', 'পোস্ট অফিস- সন্দ্বীপ, কোড- ৪৩০০, উপজেলা- সন্দ্বীপ, জেলা- চট্টগ্রাম', 'বশিরিয়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-01 09:14:50', NULL, '2024-01-01 09:14:50'),
(2676, 1, 1, 4, 48, 'Mosaddekur Rahman', '10', '01714947007', '', 'Kalitola govt.primary.school, P.O: Amtola kazipara, Code:5000, Upo: Boda, Dis:Panchagarh ', 'School', 1, 0, 'Active', 47, '2024-01-01 09:28:56', NULL, '2024-01-01 09:28:56'),
(2677, 1, 1, 4, 48, 'Runa', '10', '01846917946', '', 'Hagurakuri govt.primary.school, P.O: Hagurakuri, Code: 2001, Upo:Modhupur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2024-01-01 09:42:39', NULL, '2024-01-01 09:42:39'),
(2678, 1, 1, 4, 47, 'প্রবীণ রঞ্জন ভোমিক', '10', '01673966037', '', ' জেলাঃনোয়াখালি চোঁমুহনী', '', 1, 0, 'Active', 48, '2024-01-01 09:54:12', NULL, '2024-01-01 09:54:12'),
(2679, 1, 1, 4, 46, 'আবু সাইদ ', '10', '01718431187', '', 'ঠিকানা-শেরপুর,বগুড়া ,পোস্ট অফিস- বিশাল্পুর, কোড-৫৮৪০', 'বিশাল্পুর সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2024-01-01 11:09:00', NULL, '2024-01-01 11:09:00'),
(2680, 1, 1, 4, 42, 'Sabina Iasmin', '10', '01734616521', '', 'Purbo Mohish danga Govt Primary school , Amtoli , Borguna ', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-01 11:26:35', NULL, '2024-01-01 11:26:35'),
(2681, 1, 1, 4, 49, 'আরিফুল ইসলাম', '10', '01738-381213', '', 'বীরগঞ্জ থানা,দিনাজপুর', '', 1, 0, 'Active', 16, '2024-01-02 03:26:36', NULL, '2024-01-02 03:26:36'),
(2682, 1, 1, 4, 41, 'মোঃ হাবিবুর রহমান ', '10', '01719780758', '', 'মুলাদি ,বরিশাল ।', '২নং দঃ সেলিমপুর সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2024-01-02 03:44:38', NULL, '2024-01-02 03:44:38'),
(2683, 1, 1, 4, 40, 'সাইদুর রহমান ইজারদার', '10', '01718304036', '', 'রামপাল,বাগেরহাট', 'প্রধান শিক্ষক', 1, 0, 'Active', 38, '2024-01-02 04:08:54', NULL, '2024-01-02 04:08:54'),
(2684, 1, 1, 4, 47, 'মোহাম্মাদ মোস্তফা', '10', '01553102838', '', 'জেলাঃ খাগড়াছরি  উপজেলাঃ মাটিরাঙ্গা,', 'মা লাইব্রেরী', 1, 0, 'Active', 48, '2024-01-02 04:20:07', NULL, '2024-01-02 04:20:07'),
(2685, 1, 1, 4, 40, 'সমির পাল', '10', '01869360870', '', 'পোস্টঃঈদ্গাও-৪৭০২,উপঃঈদ্গাও,জেলা কক্সবাজার ', 'প্রধান শিক্ষক(গজালিয়া সপ্রাবি)', 1, 0, 'Active', 38, '2024-01-02 04:33:14', NULL, '2024-01-02 04:33:14'),
(2686, 1, 1, 4, 49, 'রওশনারা ', '10', '01845392160', '', 'জেলা-চাঁদপুর,ফরিদগঞ্জ,চরদুঃখিয়া সাঃ প্রাঃ বিদ্যা। ', '', 1, 0, 'Active', 16, '2024-01-02 04:36:28', NULL, '2024-01-02 04:36:28'),
(2687, 1, 1, 4, 47, 'সালমা আক্তার', '10', '01866980192', '', 'জেলাঃরাঙ্গামাটি  উপজেলাঃসদর ', 'বীর শ্রেষ্ঠ মুন্সী আব্দুল রউফ সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-02 04:38:03', NULL, '2024-01-02 04:38:03'),
(2688, 1, 1, 4, 42, 'Shahida Begum', '10', '01714511292', '', 'Sharik khali  Govt Primary School , Amtoli , Borguna', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 04:42:05', NULL, '2024-01-02 04:42:05'),
(2689, 1, 1, 4, 40, 'এস কে বুলবুল ', '10', '01725744123', '', 'খুলনা, নিউমার্কেট শাখা ', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2024-01-02 04:43:17', NULL, '2024-01-02 04:43:17'),
(2690, 1, 1, 4, 49, 'SM IMAMUL HAQUE', '10', '01735909267', '', 'gate-8,hazrat Shajalal Internatio   Dhaka - North Uttara Airport Rail Station         nal Airport, H', '', 1, 0, 'Active', 16, '2024-01-02 04:44:00', NULL, '2024-01-02 04:44:00'),
(2691, 1, 1, 4, 41, 'মোঃ জাকির হোসেন ', '10', '01716590582', '', 'মুলাদি ,বরিশাল ।', '৩৫ নং চরকালেখা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-02 04:45:01', NULL, '2024-01-02 04:45:01'),
(2692, 1, 1, 4, 42, 'Selina Akhter Baby', '10', '01797145224', '', 'Purbo Holdia Govt Primary School , Amtoli , Borguna', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 04:46:46', NULL, '2024-01-02 04:46:46'),
(2693, 1, 1, 4, 42, 'Momotaj Begum', '10', '01717014386', '', 'Chok Vadash Govt Primary School , Putia , Rajshahi', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 04:51:40', NULL, '2024-01-02 04:51:40'),
(2694, 1, 1, 4, 45, 'আবু বকর সিদ্দিক ( শিক্ষক )', '10', '01851453238', '', ' ঠিকানা-রহিমানগর বাজার, কচুয়া, চাঁদপুর', 'জুনাসার দারুসসুন্নাত ছালেহীয়া দীনিয়া মাদরাসা', 1, 0, 'Active', 45, '2024-01-02 04:53:58', NULL, '2024-01-02 04:53:58'),
(2695, 1, 1, 4, 42, 'Khokon Mia', '10', '01718621405', '', 'Netrokona Shadar , Netrokona.', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 04:55:18', NULL, '2024-01-02 04:55:18'),
(2696, 1, 1, 4, 42, 'Sufia Khatun', '10', '01737425362', '', 'Gotamari Govt Primary School, Hatibandha,Lalmonirhat, Post Office : Doi Khaoa , Code : 5530', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 05:06:06', NULL, '2024-01-02 05:06:06'),
(2697, 1, 1, 4, 47, 'শাহজাহান ভুয়া প্রাঃশিঃ', '10', '01747877845', '', 'জেলাঃ নরসিংদী উপজেলাঃপলাশ', 'জয়পুরা সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-02 05:09:07', NULL, '2024-01-02 05:09:07'),
(2698, 1, 1, 4, 42, 'Iunus Ali', '10', '01724383842', '', 'Tekala Govt Primary School , Dowlotpur , Khustia', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 05:19:38', NULL, '2024-01-02 05:19:38'),
(2699, 1, 1, 4, 49, 'ফোজয়াজ  করিম', '10', '01855480236', '', 'নোয়াখালী-সোনাইয় মোরি, বাংলাবাজার, আশা অফিস', '', 1, 0, 'Active', 16, '2024-01-02 05:22:02', NULL, '2024-01-02 05:22:02'),
(2700, 1, 1, 4, 41, 'এইচ এম ঝর্না খানম ', '10', '01710179450', '', 'গৌরনদী ,বরিশাল ', '৬ নং ভুরঘাটা সরকারি প্রথমিক বিদ্যালয়  ', 1, 0, 'Active', 43, '2024-01-02 05:42:03', NULL, '2024-01-02 05:42:03'),
(2701, 1, 1, 4, 49, 'সাম্মি আক্তার, প্রধান শিক্ষক', '10', '01712906166', '', 'এমইএস কলেজের পাশে ওমর গনি সরকারি প্রাথমিক বিদ্যালয়, ও আর নিজাম রোড, চট্টগ্রাম। উপজেলা: চট্টগ্রাম', '', 1, 0, 'Active', 16, '2024-01-02 05:44:16', NULL, '2024-01-02 05:44:16'),
(2702, 1, 1, 4, 45, 'মোসা: রেহেনা আক্তার ( প্রধান শিক্ষক )', '10', '01711905272', '', 'পোস্ট অফিস- ধান্যদৌল, কোড- ৩৫২৬, উপজেলা- ব্রাক্ষ্মনপাড়া, জেলা- কুমিল্লা', 'ধান্যদৌল সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-02 05:51:24', NULL, '2024-01-02 05:51:24'),
(2703, 1, 1, 4, 49, 'কাশেম বিন হাজী হাসিম', '10', '01720200677', '', 'হবিগঞ্জ,শায়েস্তাগঞ্জ  উপজেলা, হাজী নূর হাসিম একাডেমী', '', 1, 0, 'Active', 16, '2024-01-02 05:56:48', NULL, '2024-01-02 05:56:48'),
(2704, 1, 1, 4, 46, 'মো ফেরদোস ', '10', '01319662209', '', 'বিদ্যালয় -৪৭ নং গোরবন্দি সরকারি প্রাথমিক বিদ্যালয় , মাদারিপুর সদর', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2024-01-02 05:57:47', NULL, '2024-01-02 05:57:47'),
(2705, 1, 1, 4, 42, 'Kamrun Nahar', '10', '01716757983', '', 'Ramnogor Govt primary School , Mohongonj , Netrokona', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 06:01:31', NULL, '2024-01-02 06:01:31'),
(2706, 1, 1, 4, 42, 'Rina Begum', '10', '01724890668', '', 'Moddho Kalibari Govt Primary School , Amtoli , Borguna .', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 06:14:38', NULL, '2024-01-02 06:14:38'),
(2707, 1, 1, 4, 42, 'Nripen Chondro Kor', '10', '01718647597', '', 'Bondo Goalia Dokkhin Govt Primary School , Muktagacha , Mymensing', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 06:18:44', NULL, '2024-01-02 06:18:44'),
(2708, 1, 1, 4, 47, 'মনোহর রায়', '10', '01724758041', '', 'জেলাঃহবিগঞ্জ উপজেলাঃনবিগঞ্জ পোস্ট; রহিজগঞ্জ কোডঃ৩৩১০', 'শঙ্কর পুর সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-02 06:30:51', NULL, '2024-01-02 06:30:51'),
(2709, 1, 1, 4, 45, 'রেহেনা খাতুন ( প্রধান শিক্ষক )', '10', '01728298093', '', 'পোস্ট অফিস- হবখালী, কোড- ৭৫০০, উপজেলা- নড়াইল সদর, জেলা- নড়াইল', '৯ নং বাগডাংগা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-02 06:37:32', NULL, '2024-01-02 06:37:32'),
(2710, 1, 1, 4, 48, 'Tamanna Parvin', '10', '01737047854', '', 'Tasherpara govt.primary.school, P.O: Moydan deghee, Code:5010, Upo: Boda, Dis:Panchagarh', 'School', 1, 0, 'Active', 47, '2024-01-02 06:39:44', NULL, '2024-01-02 06:39:44'),
(2711, 1, 1, 4, 47, 'কৃশ রঞ্জন রায়', '10', '01733817271', '', 'জেলাঃহবিগঞ্জ উপজেলাঃনবিগঞ্জ পোস্ট; রহিজগঞ্জ কোডঃ৩৩১০', 'আলিপুর কান্দা পাড়া সঃ প্রাঃ বিঃ', 1, 0, 'Active', 48, '2024-01-02 06:49:44', NULL, '2024-01-02 06:49:44'),
(2712, 1, 1, 4, 45, 'শ্যামলী দাশ ( প্রধান শিক্ষক )', '10', '01713162614', '', 'ঠিকানা : নাছিরাবাদ, চট্টগ্রাম', 'মাদারবাড়ী এস কলোনি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-02 07:04:31', NULL, '2024-01-02 07:04:31'),
(2713, 1, 1, 4, 40, 'রাজীব অধিকারী', '10', '01716846855', '', 'Delphitex industries Ltd, house  377 4a,Road 06,Baridhara dohs dhaka', 'Delphitex industries Ltd, house  377 4a,Road 06,Baridhara dohs dhaka', 1, 0, 'Active', 38, '2024-01-02 07:06:24', NULL, '2024-01-02 07:06:24'),
(2714, 1, 1, 4, 46, 'মো আব্দুল জাব্বার ', '10', '01710723879', '', 'বিদ্যালয় - মোহরকায়া সরকারি প্রাথমিক বিদ্যালয় , লাল্পুর, নাটোর', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2024-01-02 07:09:11', NULL, '2024-01-02 07:09:11'),
(2715, 1, 1, 4, 49, 'তপন ত্রিপুরা', '10', ' 01837835141', '', 'বুরবুরিছড়া সঃপ্রা বি, বরকল উপজেলা, রাঙামাটি জেলা।', '', 1, 0, 'Active', 16, '2024-01-02 07:47:36', NULL, '2024-01-02 07:47:36'),
(2716, 1, 1, 4, 41, 'মোঃ নাজমুল ইসলাম ', '10', '01712007128', '', 'দেলদুয়ার, টাঙ্গাইল ।', 'বড়মৈস্টা সালেহাবানু সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-02 08:07:03', NULL, '2024-01-02 08:07:03'),
(2717, 1, 1, 4, 49, 'A K M Fazlul Huq Sarker', '10', '01711976670', '', 'একেএম ফজলুল হক সরকার, চেয়ারম্যান , আল ফারাবী ক্যাডেট স্কুল এন্ড কলেজ, সফিপুর ,কালিয়াকৈর  গাজীপুর। ', '', 1, 0, 'Active', 16, '2024-01-02 08:19:19', NULL, '2024-01-02 08:19:19'),
(2718, 1, 1, 4, 46, 'শাহনাজ পারভীন', '10', '01738550299', '', 'পোস্টফিস - গোয়ালন্দ  , কোড-৭৭১০, উপজেলা- গোয়ালন্দ , জেলা - রাজবাড়ি', 'বিদ্যালয় -রেলয়ে কলোনী সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2024-01-02 08:52:06', NULL, '2024-01-02 08:52:06'),
(2719, 1, 1, 4, 49, 'সুব্রত রয়', '10', '01719122207', '', '১৩০ নং দস্তন সরকারি প্রাথমিক বিদ্যালয়। কাশিয়ানী, গোপালগঞ্জ।', '', 1, 0, 'Active', 16, '2024-01-02 09:29:38', NULL, '2024-01-02 09:29:38'),
(2720, 1, 1, 4, 48, 'Ashraful Islam', '10', '01728502842', '', 'B.S.govt.primary.school, P.O: Madhobpur, Code:5110, Upo: Peerganj, Dis: Thakurgaon', 'School', 1, 0, 'Active', 47, '2024-01-02 09:34:49', NULL, '2024-01-02 09:34:49'),
(2721, 1, 1, 4, 48, 'Abdus Sattar', '10', '01754708274', '', 'Magontinogor govt primary school, P.O: Jolochotro, Code:1996, Upo:Modhupur, Dis: Tangail ', 'School', 1, 0, 'Active', 47, '2024-01-02 09:45:24', NULL, '2024-01-02 09:45:24'),
(2722, 1, 1, 4, 42, 'Shahnaz Begum', '10', '01718442699', '', 'Horipur Govt Primary School , Potnitola . Nowga .', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-02 10:11:41', NULL, '2024-01-02 10:11:41'),
(2723, 1, 1, 4, 41, 'মোঃ মাহবুবুর রহমান ', '10', '01721017154', '', 'মুলাদি ,বরিশাল ।', '৮ নং আলিমাবাদ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-02 10:55:45', NULL, '2024-01-02 10:55:45'),
(2724, 1, 1, 4, 45, 'সুব্রত সাহা ( লাইব্রেরীয়ান )', '10', '01922686003', '', 'ঠিকানা : সোনালী ব্যাংক লিমিটেডের নিচে, উপজেলা রোড, পলাশবাড়ী, গাইবান্ধা', 'এসএস ডিজিটাল পয়েন্ট এন্ড স্টেশনারি', 1, 0, 'Active', 45, '2024-01-03 03:11:38', NULL, '2024-01-03 03:11:38'),
(2725, 1, 1, 4, 49, 'Md Ridoy Khan', '10', '8801318567207 ', '', 'Najirpur aktarer mor pabna Rajshahi Pabna Pabna Sadar Pabna Bangladesh', '', 1, 0, 'Active', 16, '2024-01-03 03:12:45', NULL, '2024-01-03 03:12:45'),
(2726, 1, 1, 4, 49, 'Kamrul hasan', '10', '8801711286265', '', ' Shewesgari Rajshahi Bogura Bagura Sadar Bogura Bangladesh', '', 1, 0, 'Active', 16, '2024-01-03 03:38:34', NULL, '2024-01-03 03:38:34'),
(2727, 1, 1, 4, 47, 'সেলিনা আক্তার প্রাঃশিঃ', '10', '01712186730', '', 'জেলাঃ পটুয়াখালী সদর', 'আবাসিক সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-03 03:46:04', NULL, '2024-01-03 03:46:04'),
(2728, 1, 1, 4, 47, 'মোঃ আজিজ', '10', '01575564064', '', 'জেলাঃনারায়ানগঞ্জ উপজেলাঃবন্দর ,পুলিশ কোয়াটার কাছে', 'শাওন লাইব্রেরি', 1, 0, 'Active', 48, '2024-01-03 04:02:57', NULL, '2024-01-03 04:02:57'),
(2729, 1, 1, 4, 42, 'md . Rimon', '10', '01710498877', '', 'Dokkhin Shofipur Govt Primary School , Bamona , Borguna .', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-03 04:16:13', NULL, '2024-01-03 04:16:13'),
(2730, 1, 1, 4, 41, 'আশরাফুজ জামান ', '10', '01724078642', '', 'বানারীপাড়া , বরিশাল ।', '১১৭ নং উওর তেতলাস সরকারি প্রথমিক বিদ্যালয়', 1, 0, 'Active', 43, '2024-01-03 04:50:38', NULL, '2024-01-03 04:50:38'),
(2731, 1, 1, 4, 49, 'মীনা', '10', '01820316605', '', 'ওয়াগ্গা উচ্চ বিদ্যালয় পার্শে কাপ্তাই,রাঙ্গামাটি পার্বত্য জেলা। ', '', 1, 0, 'Active', 16, '2024-01-03 05:03:03', NULL, '2024-01-03 05:03:03'),
(2732, 1, 1, 4, 49, 'জেসমিন সুলতানা', '10', '01815332270', '', 'র্ব মুজাফরাবাদ সরকারি প্রাথমিক বিদ্যালয়। পটিয়া, চট্টগ্রাম', '', 1, 0, 'Active', 16, '2024-01-03 05:08:17', NULL, '2024-01-03 05:08:17'),
(2733, 1, 1, 4, 41, 'শামীমা আক্তার ', '10', '01733609507', '', 'কাউখালি, পিরোজপুর ।', '৫৩ নং উওর কেউন্দিয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-03 05:09:39', NULL, '2024-01-03 05:09:39'),
(2734, 1, 1, 4, 45, 'ডাক্তার কামরুল ইসলাম', '10', '01819426073', '', 'পোস্ট অফিস- রামকৃষ্ণপুর, কোড- ৩৫৪১, উপজেলা- হোমনা, জেলা- কুমিল্লা', 'তাতুয়াকান্দি সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-03 05:11:14', NULL, '2024-01-03 05:11:14'),
(2735, 1, 1, 4, 47, 'মোঃ আমিনুল ইসলাম   প্রাধান শিক্ষক', '10', '01827559633', '', 'জেলাঃহবিগঞ্জ উপজেলাঃনবিগঞ্জ পোস্ট; নবীগঞ্জ  কোডঃ৩৩৭০', 'চরগাও আমিনা বিবি', 1, 0, 'Active', 48, '2024-01-03 05:17:51', NULL, '2024-01-03 05:17:51'),
(2736, 1, 1, 4, 41, 'মেরীনা আক্তার ', '10', '01712217480', '', 'কাউখালি, পিরোজপুর ।', '৫৯ নং আসপদ্দী সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-03 05:28:26', NULL, '2024-01-03 05:28:26'),
(2737, 1, 1, 4, 47, ' মোঃআব্দুল হক', '10', '01671881704', '', 'জেলাঃহবিগঞ্জ উপজেলাঃনবিগঞ্জ পোস্ট; পানিউমদা কোডঃ৩৩১০', 'টেকইয়া সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-03 05:38:16', NULL, '2024-01-03 05:38:16'),
(2738, 1, 1, 4, 46, 'সুরাইয়া আক্তার ', '10', '01712419645', '', 'বিদ্যালয়- ডোমনপুকুর সুরকারি প্রাথমিক বিদ্যালয় ,উপজেলা- শাহজাহানপুর জেলা- বগুড়া', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2024-01-03 05:47:36', NULL, '2024-01-03 05:47:36'),
(2739, 1, 1, 4, 45, 'নারগিস বেগম ( প্রধান শিক্ষক)', '10', '01837210833', '', 'ঠিকানা: উপজেলা: সন্দ্বীপ, জেলা : চট্টগ্রাম', 'কালাপানিয়াস্থ দীর্ঘাপাড় সরকারী প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-03 06:18:37', NULL, '2024-01-03 06:18:37'),
(2740, 1, 1, 4, 41, 'মোঃ হাবিবুর রহমান ', '10', '01719562820', '', 'দশমিনা , পটুয়াখালি । ', 'সততা লাইব্ররী ', 1, 0, 'Active', 43, '2024-01-03 06:19:43', NULL, '2024-01-03 06:19:43'),
(2741, 1, 1, 4, 49, ' মোঃ রাশিদুল হাসান মাসুম', '10', '01912305684', '', 'এডভোকেট জজ কোর্ট, শরীয়তপুর।', '', 1, 0, 'Active', 16, '2024-01-03 06:30:47', NULL, '2024-01-03 06:30:47'),
(2742, 1, 1, 4, 42, 'Ferdowsi Begum', '10', '01736460188', '', ' Purbo Horimrittunjoy Govt Primary School ,Amtoli , Borguna', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-03 06:58:09', NULL, '2024-01-03 06:58:09'),
(2743, 1, 1, 4, 40, 'মা বই বিতান', '10', '01716366413', '', 'বোরহানুদ্দিন,(ভোলা)', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2024-01-03 07:07:32', NULL, '2024-01-03 07:07:32'),
(2744, 1, 1, 4, 49, 'মোঃ ইউনুছ', '10', '01714920511', '', 'প্রধান শিক্ষক  চরফৈজুদ্দিন গোমাতলি সরকারি প্রাথমিক বিদ্যালয় মনপুরা-ভোলা। ', '', 1, 0, 'Active', 16, '2024-01-03 07:27:49', NULL, '2024-01-03 07:27:49'),
(2745, 1, 1, 4, 47, 'গোলাম রাব্বনি প্রাঃশিঃ', '10', '01770321650', '', 'জেলাঃহবিগঞ্জ উপজেলাঃনবিগঞ্জ ', 'মাস্টার ভ্যারাটিস  লাইব্রেরি স্টোর', 1, 0, 'Active', 48, '2024-01-03 07:55:02', NULL, '2024-01-03 07:55:02'),
(2746, 1, 1, 4, 45, 'সপ্না রানী পাঠক ( প্রধান শিক্ষক )', '10', '01726278104/ 01905760999', '', 'ঠিকানা: নড়াইল সদর, নড়াইল', 'হাতিয়ারা সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-03 07:55:13', NULL, '2024-01-03 07:55:13'),
(2747, 1, 1, 4, 47, 'মহিবুর হক প্রাঃশি', '10', '01719239271', '', 'জেলাঃসিলেট সদর', 'সদয় গঞ্জ সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-03 08:05:16', NULL, '2024-01-03 08:05:16'),
(2748, 1, 1, 4, 42, 'shipra pal', '10', '01713560907', '', 'narayonpur govt primary school, kolmakanda, netrokona', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-03 08:22:41', NULL, '2024-01-03 08:22:41'),
(2749, 1, 1, 4, 49, 'মারুফা বেগম', '10', '01319119730', '', 'গ্রাম ঃশ্রীপতিপুর( মাষ্টার পাড়া ) পোস্ট ঃমহিমাগঞ্জ উপজেলা ঃগোবিন্দগঞ্জ জেলা ঃগাইবান্ধা', '', 1, 0, 'Active', 16, '2024-01-03 09:10:21', NULL, '2024-01-03 09:10:21'),
(2750, 1, 1, 4, 46, 'রেহেনা জেসমিন ', '10', '01728559735', '', 'বিদ্যালয় - ২৪ নং উওর দোলদিয়া সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- গোয়ালন্দ , জেলা রাজবাড়ি ', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2024-01-03 09:30:27', NULL, '2024-01-03 09:30:27'),
(2751, 1, 1, 4, 45, 'সানজিদা খানম', '10', '01782149809/ 01921284168', '', 'পোস্ট অফিস- গোবরা বাজার, কোড- ৭৫০০, উপজেলা- নড়াইল সদর, জেলা- নড়াইল', 'কলোড়া সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-03 09:48:16', NULL, '2024-01-03 09:48:16'),
(2752, 1, 1, 4, 46, 'আর্দশ লাইব্রেরি ', '10', '01757572944', '', 'শিবচর, মাদারিপুর', 'লাইব্রেরিয়ান', 1, 0, 'Active', 46, '2024-01-03 09:51:27', NULL, '2024-01-03 09:51:27'),
(2753, 1, 1, 4, 47, 'মোঃ আব্দুল আহাদ', '10', '01734461668', '', 'জেলাঃহবিগঞ্জ উপজেলাঃনবিগঞ্জ পোস্ট; মান্দার বাঁজার কোডঃ৩৩০০', 'রামপুর ১২৫ সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-03 10:01:30', NULL, '2024-01-03 10:01:30'),
(2754, 1, 1, 4, 45, 'জয়ন্তী বালা গোলদার ( প্রধান শিক্ষক )', '10', '01719766898', '', 'ঠিকানা: নড়াইল সদর, নড়াইল', 'গোবরাচর সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-03 10:02:59', NULL, '2024-01-03 10:02:59'),
(2755, 1, 1, 4, 49, 'Rakhin Mostafa', '10', '01877553077', '', 'Coxbazar সদর  ঝউতলা সুন্দর বন কুরিয়ার', '', 1, 0, 'Active', 16, '2024-01-03 10:48:59', NULL, '2024-01-03 10:48:59'),
(2756, 1, 1, 4, 48, 'Shupendro Nath Bormon', '10', '01744760644', '', 'Baroghoria govt.primary.school, P.O: Bamonkumar, Code: 5040, Upo: Atowari, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2024-01-03 10:51:02', NULL, '2024-01-03 10:51:02'),
(2757, 1, 1, 4, 48, 'Shahnewaz', '10', '01812963606/ 01715353163', '', 'Islamia Bekari Deghulee, Dokkhin Bazar, Upo: Sadar, Dis: Laxmipur', 'School', 1, 0, 'Active', 47, '2024-01-03 10:57:29', NULL, '2024-01-03 10:57:29'),
(2758, 1, 1, 4, 48, 'Shahidul Islam', '10', '01969818211', '', 'Vagoba Bonoful govt.primary.school, P.O: Channir chok, Code:9291, Upo: Koyra, Dis: Khulna', 'School', 1, 0, 'Active', 47, '2024-01-03 11:04:15', NULL, '2024-01-03 11:04:15'),
(2759, 1, 1, 4, 48, 'Abdur Rahman', '10', '01788146388', '', 'Telipara govt.primary.school, P.O: Amlahar, Code: 5041, Upozila: Sadar, District: Panchagarh', 'School', 1, 0, 'Active', 47, '2024-01-03 11:10:07', NULL, '2024-01-03 11:10:07'),
(2760, 1, 1, 4, 48, 'Mokhlesar Rahman', '10', '01721787044', '', 'Notunganj govt.primary.school, P.O: Bogduljhula, Code: 5010, Upo: Boda, Dis:Panchagarh', 'School', 1, 0, 'Active', 47, '2024-01-03 11:16:52', NULL, '2024-01-03 11:16:52'),
(2761, 1, 1, 4, 48, 'Asmaul Hasina', '10', '01731486016', '', 'Rehaichor govt.primary.school, P.O: Tikrampur, Code:6300, Upo: Sadar, Dis: ChapaiNababganj', 'School', 1, 0, 'Active', 47, '2024-01-03 11:22:35', NULL, '2024-01-03 11:22:35'),
(2762, 1, 1, 4, 49, 'বিশ্বজিত তঞ্চঙ্গ্যা', '10', '01840929850', '', ' বালাঘাটা,বান্দরবান।সুন্দরবন কুরিয়ার সার্ভিস,বান্দরবান সদর।', '', 1, 0, 'Active', 16, '2024-01-04 03:18:10', NULL, '2024-01-04 03:18:10'),
(2763, 1, 1, 4, 49, 'নাম : মো তানভির শরিফ ', '10', '01718164561', '', 'ঠিকানা: কক্সবাজার জেলা পুলিশ লাইন, কক্সবাজার', '', 1, 0, 'Active', 16, '2024-01-04 03:38:58', NULL, '2024-01-04 03:38:58'),
(2764, 1, 1, 4, 49, 'Md Rejowan', '10', '01885947208', '', 'ramraypur (kathalipara), chourasta bazar, Bhowanipur Rangpur Dinajpur Phulbari - Barapukuria Koylakh', '', 1, 0, 'Active', 16, '2024-01-04 04:03:18', NULL, '2024-01-04 04:03:18'),
(2765, 1, 1, 4, 41, 'তৈয়ুবুর রহমান ', '10', '01725681917', '', 'কলাপাড়া , পটুয়াখালি।', '৬ নং আনিপাড়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-04 04:16:08', NULL, '2024-01-04 04:16:08'),
(2766, 1, 1, 4, 42, 'Shopon Kumar Hawladar', '10', '01710626057', '', '48 Uttor Kakchira Bazar Govt Primary School , Bamona , Borguna . Post Office : Bamona , Code : 8730', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-04 04:52:10', NULL, '2024-01-04 04:52:10'),
(2767, 1, 1, 4, 42, 'Ronjon kanti Shorkar', '10', '01958643111', '', 'Kashipur Govt Primary School , Mohongonj , Netrokona , Post Office : Mohongonj , Code : 2446', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-04 05:02:31', NULL, '2024-01-04 05:02:31'),
(2768, 1, 1, 4, 42, 'Ronjon kanti Shorkar', '10', '01958643111', '', 'Kashipur Govt Primary School , Mohongonj , Netrokona , Post Office : Mohongonj , Code : 2446', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-04 05:02:31', NULL, '2024-01-04 05:02:31'),
(2769, 1, 1, 4, 49, 'রাহুল অনিক', '10', '01717592027', '', 'নগরকান্দা থানা ফরিদপুর ', '', 1, 0, 'Active', 16, '2024-01-04 05:08:37', NULL, '2024-01-04 05:08:37'),
(2770, 1, 1, 4, 41, 'প্রবীর কুমার দাস', '10', '01712052006', '', 'কলাপাড়া , পটুয়াখালি।', 'আলিগন্জ আমতা সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-04 05:22:54', NULL, '2024-01-04 05:22:54'),
(2771, 1, 1, 4, 42, 'Ikbal Vhuiya', '10', '01928351065', '', 'Tetolia Govt Primary Schoool , Mohongong , Netrokona , Post : Mohongonj , Code : 2446', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-04 05:47:56', NULL, '2024-01-04 05:47:56'),
(2772, 1, 1, 4, 41, 'সাহানা আক্তার ', '10', '01712477700', '', 'মির্জাগন্জ ,পটুয়াখালি', 'এন ডাব্লিউ সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-04 05:55:48', NULL, '2024-01-04 05:55:48'),
(2773, 1, 1, 4, 49, 'আফরোজা খাতুন ', '10', '01738608545', '', 'প্রধান শিক্ষক  সিন্দাইন সরকারি প্রাথমিক বিদ্যালয়।   দীঘা ইউনিয়ন।  মহম্মদপুর,মাগুরা। ', '', 1, 0, 'Active', 16, '2024-01-04 05:56:20', NULL, '2024-01-04 05:56:20'),
(2774, 1, 1, 4, 46, 'ফজলে আলী ', '10', '01740589310', '', 'চন্দ্রগঞ্জ, লক্ষীপুর ', 'প্রধান শিক্ষক', 1, 0, 'Active', 46, '2024-01-04 06:35:35', NULL, '2024-01-04 06:35:35'),
(2775, 1, 1, 4, 46, 'মাহফুজুর রহমান', '10', '01719510127', '', 'পোস্ট অফিস - শিবগঞ্জ , কোড- ৫৮১০ , জেলা - বগুড়া ', 'আলীগ্রাম সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 46, '2024-01-04 06:38:47', NULL, '2024-01-04 06:38:47'),
(2776, 1, 1, 4, 48, 'Taijul Islam', '10', '01711247495', '', 'Ramjibonpur govt.primary.school, P.O: Baliyadanga, Code:6300, Upo: Sadar, Dis: ChapaiNababganj', 'School', 1, 0, 'Active', 47, '2024-01-04 07:49:14', NULL, '2024-01-04 07:49:14'),
(2777, 1, 1, 4, 48, 'Nuruzzaman', '10', '01724677629', '', 'Rohomotpur Keramotpur govt.primary.school, P.O: Tepukuria, Code: 5010, Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2024-01-04 07:53:23', NULL, '2024-01-04 07:53:23'),
(2778, 1, 1, 4, 48, 'Aminul Islam', '10', '01745441553', '', 'Meem Photostate & Stationary, Upo: Shahjadpur, Dis: Shirajganj', 'School', 1, 0, 'Active', 47, '2024-01-04 07:56:05', NULL, '2024-01-04 07:56:05'),
(2779, 1, 1, 4, 40, 'পলি অন লাইন সার্ভিস এন্ড ডিজিটাল স্টুডিও', '10', '01711441839', '', 'তজুমদ্দিন(ভোলা)', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2024-01-04 08:15:09', NULL, '2024-01-04 08:15:09'),
(2780, 1, 1, 4, 47, 'জীবন  কৃষ্ণ দাশ', '10', '01714429051', '', 'জেলাঃসুনামগঞ্জ উপজেলাঃশান্তিগঞ্জ ', 'নোয়াখালী ইনামনগর সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-04 08:55:27', NULL, '2024-01-04 08:55:27'),
(2781, 1, 1, 4, 47, 'জীবন  কৃষ্ণ দাশ', '10', '01714429051', '', 'জেলাঃসুনামগঞ্জ উপজেলাঃশান্তিগঞ্জ ', 'নোয়াখালী ইনামনগর সঃপ্রাঃবিঃ', 1, 0, 'Active', 48, '2024-01-04 08:57:48', NULL, '2024-01-04 08:57:48'),
(2782, 1, 1, 4, 42, 'Md . Tarikujjaman', '10', '01745995668', '', 'Gopalpur Govt Primary School , Muktagacha , Mymensing .', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-04 09:00:10', NULL, '2024-01-04 09:00:10'),
(2783, 1, 1, 4, 47, 'সাতকড়ি রায়', '10', '01712957957', '', 'জেলাঃকুড়িগ্রাম উপজেলাঃসদর', '', 1, 0, 'Active', 48, '2024-01-04 09:32:25', NULL, '2024-01-04 09:32:25'),
(2784, 1, 1, 4, 40, 'নিউ জামাল পেপার', '10', '01715461295', '', 'বাংলাবাজার', 'লাইব্রেরী ', 1, 0, 'Active', 38, '2024-01-04 10:27:18', NULL, '2024-01-04 10:27:18'),
(2785, 1, 1, 4, 48, 'Aynun Nahar Johura', '10', '01716861587', '', 'Chilimpur.govt.primary.school, P.O: Chilimpur, Code: 1950, Upo: Shakhipur, Dis:Tangail', 'School', 1, 0, 'Active', 47, '2024-01-04 10:45:30', NULL, '2024-01-04 10:45:30'),
(2786, 1, 1, 4, 49, 'Nushrat Azad,', '10', '  01726441545', '', ' Patnitala,  Naogaon.High School ', '', 1, 0, 'Active', 16, '2024-01-04 13:18:30', NULL, '2024-01-04 13:18:30'),
(2787, 1, 1, 4, 49, 'Rayhan Kobir', '10', '01518474855', '', 'aliya mardasha Mullik bari 4 rasta road Khulna', '', 1, 0, 'Active', 16, '2024-01-06 05:10:07', NULL, '2024-01-06 05:10:07'),
(2788, 1, 1, 4, 49, 'isratjahan', '10', '01752769575', '', 'suboconi bazar Dhaka', '', 1, 0, 'Active', 16, '2024-01-06 05:13:34', NULL, '2024-01-06 05:13:34'),
(2789, 1, 1, 4, 49, 'Nisha alam', '10', '01780888439', '', 'matidali,sadar, bogura', '', 1, 0, 'Active', 16, '2024-01-06 05:33:26', NULL, '2024-01-06 05:33:26'),
(2790, 1, 1, 4, 49, 'Samiulankon ', '10', '01609-227326', '', 'উত্তরা সেক্টর ১৮ ঢাকা বোট ক্লাব এর বিপরীতে এমআরটি পুলিশ লাইন', '', 1, 0, 'Active', 16, '2024-01-06 06:09:03', NULL, '2024-01-06 06:09:03'),
(2791, 1, 1, 4, 47, 'পলাশ চন্দ্র দাস ', '10', '+8801820347879', '', 'জেলা: রাঙামাটি সদর ', 'নিউ দাশ ব্রাদার্স লাইব্রেরী ', 1, 0, 'Active', 48, '2024-01-06 06:52:24', NULL, '2024-01-06 06:52:24'),
(2792, 1, 1, 4, 49, 'ডা: আসিফ', '10', '01626690009', '', 'উত্তরা  ১০ নং সেন্টর, ১নং রোড,২৮ নং বাড়ি,ফুলবাড়িয়া রোড , ঢাকা ', '', 1, 0, 'Active', 16, '2024-01-06 08:20:54', NULL, '2024-01-06 08:20:54'),
(2793, 1, 1, 4, 5, 'xxxxx', '10', '', '', '', '', 1, 0, 'Active', 1, '2024-01-06 08:53:03', NULL, '2024-01-06 08:53:03'),
(2794, 1, 1, 4, 38, 'প্রভাত কুমার রায় ', '10', '01717438975', '', 'কেশবপুর, যশোর, ', 'উপজেলা শিক্ষা অফিসার ', 1, 0, 'Active', 38, '2024-01-06 09:20:44', NULL, '2024-01-06 09:20:44'),
(2795, 1, 1, 4, 40, 'প্রভাত কুমার রায় ', '10', '01717438975', '', 'কেশবপুর, যশোর', 'উপজেলা শিক্ষা অফিসার ', 1, 0, 'Active', 38, '2024-01-06 09:24:03', NULL, '2024-01-06 09:24:03'),
(2796, 1, 1, 4, 5, 'xxxxx', '10', '', '', '', '', 1, 0, 'Active', 1, '2024-01-06 09:31:29', NULL, '2024-01-06 09:31:29'),
(2797, 1, 1, 4, 49, 'Purobi Paul Chowdhury', '10', '01781154669', '', 'purabi  dey, khasa dighir par, beanibazar, sylhet', '', 1, 0, 'Active', 16, '2024-01-06 09:33:52', NULL, '2024-01-06 09:33:52'),
(2798, 1, 1, 4, 40, 'হারুনুর রশিদ, প্রধান শিক্ষক ', '10', '01713913841', '', 'স্কুল: রামনগর দক্ষিণপাড়া সরকারি প্রাথমিক বিদ্যালয় , উপজেলা: মুজিবনগর, জেলা: মেহেরপুর l', 'প্রধান শিক্ষক ', 1, 0, 'Active', 38, '2024-01-06 09:49:00', NULL, '2024-01-06 09:49:00'),
(2799, 1, 1, 4, 49, 'Ariyan Rasid', '10', '01609883680', '', 'Tannary mor, hotel Pratidin , zigatola  Dhaka - South Dhanmondi 2', '', 1, 0, 'Active', 16, '2024-01-08 03:25:23', NULL, '2024-01-08 03:25:23'),
(2800, 1, 1, 4, 41, 'চিনুমং মারমা', '10', '01550607615', '', 'মানিকছড়ি, খাগড়াছড়ি', 'ময়ূর খিলগিরি সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-08 04:10:38', NULL, '2024-01-08 04:10:38'),
(2801, 1, 1, 4, 41, 'রোকেয়া পারভীন ', '10', '01714901906', '', 'কাঠালিয়া, ঝালকাঠি।', '৮১নং  উওর আমুয়া সরকারি প্রথমিক বিদ্যালয় ', 1, 0, 'Active', 43, '2024-01-08 05:19:14', NULL, '2024-01-08 05:19:14'),
(2802, 1, 1, 4, 46, 'মো শাহজান আলী মন্ডল', '10', '01719790502', '', 'ঠিকানা- দুপচাচিয়া, বগুড়া ,কোড-৫৮৮০', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2024-01-08 05:39:23', NULL, '2024-01-08 05:39:23'),
(2803, 1, 1, 4, 42, 'Moni Rani Shaha', '10', '01734482140', '', 'Court Vhobon Powro Govt Primary School , Modon, Netrokona ,  ', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-08 05:40:38', NULL, '2024-01-08 05:40:38'),
(2804, 1, 1, 4, 46, 'অধীর চন্দ্র সরকার ', '10', '01716043938', '', 'বিদ্যালয় - চরকাকইর সাহারা সরকারি প্রাথমিক বিদ্যালয় , উপজেলা- শিবচর , জেলা- মাদারিপুর', 'প্রধান শিক্ষক ', 1, 0, 'Active', 46, '2024-01-08 05:42:46', NULL, '2024-01-08 05:42:46'),
(2805, 1, 1, 4, 42, 'Sanoar Hossain', '10', '01745594108', '', 'Kati Hali Govt Primary School , Modon , Netrokona . ', 'Head Teacher', 1, 0, 'Active', 42, '2024-01-08 06:04:06', NULL, '2024-01-08 06:04:06'),
(2806, 1, 1, 4, 48, 'Pronob Kumar Bormon', '10', '01715367207', '', 'Bonogram.govt.primary.school, P.O: Aamtola Kazipara, Code: 5000,Upo: Boda, Dis: Panchagarh', 'School', 1, 0, 'Active', 47, '2024-01-08 06:27:17', NULL, '2024-01-08 06:27:17'),
(2807, 1, 1, 4, 46, 'নুরজাহান বেগম ', '10', '01718321792', '', 'ঠিকানা- শিবচর, মাদারিপুর', '১৬৫নং চরচান্দ্রা সরকারি প্রাথমিক বিদ্যালয় ', 1, 0, 'Active', 46, '2024-01-08 06:39:33', 1, '2024-01-08 07:15:32'),
(2808, 1, 1, 4, 45, 'এস এম মিজানুর রহমান ( প্রধান শিক্ষক )', '10', '01731234023/01960039859', '', 'পোস্ট অফিস- শুক্তগ্রাম, কোড- ৭৫২০, উপজেলা- কালিয়া, জেলা- নড়াইল', 'উত্তর শুক্তগ্রাম সরকারি প্রাথমিক বিদ্যালয়', 1, 0, 'Active', 45, '2024-01-08 07:17:20', NULL, '2024-01-08 07:17:20'),
(2809, 1, 1, 4, 4, 'Jonayet', '10', '', '', '', '', 2, 0, 'Active', 1, '2024-04-07 08:39:17', NULL, '2024-04-07 08:39:17'),
(2810, 0, 2, 6, 9, 'RRP Agro froms ', '10', '017191412740', '', 'dhaka', '', 2, 0, 'Active', 1, '2024-04-08 05:15:54', 1, '2024-04-08 05:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `compid` int(11) NOT NULL,
  `com_pid` int(11) NOT NULL,
  `compName` varchar(100) NOT NULL,
  `compMobile` varchar(50) NOT NULL,
  `compEmail` varchar(100) DEFAULT NULL,
  `compAddress` mediumtext NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`compid`, `com_pid`, `compName`, `compMobile`, `compEmail`, `compAddress`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 1, 'Head Office', '01676918921', 'khoshrozonline@gmail.com', 'Eunus Tower, Motijheel', 'Active', 1, '2023-03-25 03:47:01', 1, '2023-09-06 11:26:23'),
(2, 1, 'Warehouse', '123456789', '', '15 Banglabazar Dhaka', 'Inactive', 1, '2023-03-27 06:47:36', 1, '2023-09-06 12:49:44'),
(4, 1, 'Store (Finish Goods)', '01324711304', 'Ibrahimmpmc@gmail.com', '15 Banglabazar Dhaka', 'Active', 1, '2023-08-13 09:50:08', 1, '2023-09-06 11:24:28'),
(6, 1, 'Showroom', '01711223344', '', '15 Banglabazar Dhaka', 'Active', 1, '2023-09-06 05:02:39', 1, '2023-09-06 11:26:39'),
(7, 1, 'Store (Raw Materials)', '01324711323', '', '15 Banglabazar Dhaka', 'Active', 1, '2023-09-06 11:24:14', 1, '2023-09-06 11:26:51'),
(8, 1, 'Factory Warehouse', '01324711323', '', '109, Hrishikesh Das Rd, Laxmi Bazar', 'Active', 1, '2023-09-06 11:25:50', NULL, '2023-09-06 11:25:50'),
(9, 1, 'Banglabazar', '01324711317', '', '15 Banglabazar Dhaka', 'Active', 1, '2023-09-06 11:44:41', NULL, '2023-09-06 11:44:41');

-- --------------------------------------------------------

--
-- Table structure for table `com_profile`
--

CREATE TABLE `com_profile` (
  `com_pid` int(11) NOT NULL,
  `compid` varchar(20) NOT NULL,
  `com_name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `com_address` varchar(250) NOT NULL,
  `com_mobile` varchar(200) NOT NULL,
  `com_email` varchar(50) DEFAULT NULL,
  `com_web` varchar(200) DEFAULT NULL,
  `com_fab` varchar(250) DEFAULT NULL,
  `com_vat` varchar(100) DEFAULT NULL,
  `com_logo` varchar(100) NOT NULL,
  `com_balance` double(10,2) DEFAULT NULL,
  `equipment` double(10,2) DEFAULT NULL,
  `com_bimg` varchar(100) DEFAULT NULL,
  `com_simg` varchar(100) DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `com_profile`
--

INSERT INTO `com_profile` (`com_pid`, `compid`, `com_name`, `com_address`, `com_mobile`, `com_email`, `com_web`, `com_fab`, `com_vat`, `com_logo`, `com_balance`, `equipment`, `com_bimg`, `com_simg`, `regby`, `regdt`) VALUES
(1, '1', 'COPILOT', 'Gulshan 2, Dhaka-1212', '+8801897715426', 'info@copiloterp.com', '', '', '', 'demo_logo1.jpg', 0.00, 0.00, NULL, 'demo_logo.jpg', 1, '2024-05-15 06:59:19'),
(2, '', 'Company 1', 'Tongi, Dhaka', '01897715425', '', NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, 1, '2024-05-15 07:30:30'),
(3, '', 'Company 2', 'Gazipur, Dhaka', '01897715424', '', NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, 1, '2024-05-15 07:30:50');

-- --------------------------------------------------------

--
-- Table structure for table `delivery`
--

CREATE TABLE `delivery` (
  `did` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `reqType` int(11) NOT NULL DEFAULT 0 COMMENT '1 for raw; 2 for finish',
  `rInvoice` varchar(30) NOT NULL,
  `dDate` date NOT NULL,
  `empid` int(11) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `notes` mediumtext DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `up_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_product`
--

CREATE TABLE `delivery_product` (
  `dpid` int(11) NOT NULL,
  `did` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `dptid` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `dptName` varchar(50) NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`dptid`, `compid`, `dptName`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 1, 'HR Admin', 'Active', 1, '2023-07-23 06:02:27', NULL, '2023-07-23 06:02:27'),
(2, 1, 'Marketing', 'Active', 1, '2023-07-23 06:03:52', NULL, '2023-07-23 06:03:52'),
(5, 1, 'IT-(Computer)', 'Active', 1, '2023-08-13 09:45:14', 1, '2023-08-30 11:19:15'),
(6, 1, 'Accounts & Finance', 'Active', 1, '2023-08-13 09:47:21', 1, '2023-09-17 09:44:37'),
(7, 1, 'Commercial', 'Active', 1, '2023-08-17 06:03:07', NULL, '2023-08-17 06:03:07'),
(8, 1, 'Administration', 'Active', 1, '2023-08-21 12:30:19', NULL, '2023-08-21 12:30:19'),
(9, 1, 'Production', 'Active', 1, '2023-08-23 04:04:13', NULL, '2023-08-23 04:04:13'),
(10, 1, 'Proof Section', 'Active', 1, '2023-08-23 05:05:01', NULL, '2023-08-23 05:05:01'),
(11, 1, 'Distribution', 'Active', 1, '2023-08-26 14:14:30', NULL, '2023-08-26 14:14:30'),
(12, 1, 'Store', 'Active', 1, '2023-08-26 14:54:03', NULL, '2023-08-26 14:54:03'),
(13, 1, 'DGM', 'Active', 1, '2023-08-30 06:27:42', NULL, '2023-08-30 06:27:42'),
(14, 1, 'Driving', 'Active', 1, '2023-08-30 11:36:08', NULL, '2023-08-30 11:36:08'),
(15, 1, 'Retainer', 'Active', 1, '2023-09-20 11:28:46', NULL, '2023-09-20 11:28:46'),
(16, 1, 'Office Staf', 'Active', 1, '2023-09-20 11:29:11', NULL, '2023-09-20 11:29:11');

-- --------------------------------------------------------

--
-- Table structure for table `designation`
--

CREATE TABLE `designation` (
  `dsId` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `dsName` varchar(100) NOT NULL,
  `status` varchar(15) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) NOT NULL,
  `up_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `designation`
--

INSERT INTO `designation` (`dsId`, `compid`, `dsName`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1, 1, 'CRO', 'Active', 1, '2023-08-12 07:24:04', 0, '2023-08-12 07:24:04'),
(6, 1, 'HR Admin', 'Active', 1, '2023-08-12 12:37:50', 0, '2023-08-12 12:37:50'),
(7, 1, 'Marketer ', 'Active', 1, '2023-08-12 12:38:58', 0, '2023-08-12 12:38:58'),
(8, 1, 'Banking & Accounts Officer', 'Active', 1, '2023-08-12 12:39:55', 1, '2023-08-19 13:35:49'),
(9, 1, 'Asst. Manager (Accounts Officer)', 'Active', 1, '2023-08-13 09:12:14', 1, '2023-09-17 09:36:22'),
(11, 1, 'IT Officer', 'Active', 1, '2023-08-16 10:19:11', 0, '2023-08-16 10:19:11'),
(12, 1, 'Graphic Designer', 'Active', 1, '2023-08-17 05:48:33', 0, '2023-08-17 05:48:33'),
(13, 1, 'Deputy Manager (CR)', 'Active', 1, '2023-08-17 05:55:13', 0, '2023-08-17 05:55:13'),
(14, 1, 'Sr. Officer (Commercial)', 'Active', 1, '2023-08-17 06:02:07', 0, '2023-08-17 06:02:07'),
(15, 1, 'Head of Operation', 'Active', 1, '2023-08-21 12:30:59', 0, '2023-08-21 12:30:59'),
(16, 1, 'Asst. Manager (Admin)', 'Active', 1, '2023-08-21 12:41:38', 0, '2023-08-21 12:41:38'),
(17, 1, 'Officer (Admin)', 'Active', 1, '2023-08-21 12:47:44', 0, '2023-08-21 12:47:44'),
(18, 1, 'Manager (Digital Marketing)', 'Active', 1, '2023-08-21 13:17:04', 0, '2023-08-21 13:17:04'),
(19, 1, 'Officer (Accounts)', 'Active', 1, '2023-08-22 13:19:43', 0, '2023-08-22 13:19:43'),
(20, 1, 'Production In-Charge (Publications)', 'Active', 1, '2023-08-23 04:03:34', 0, '2023-08-23 04:03:34'),
(21, 1, 'Proofreader', 'Active', 1, '2023-08-23 05:05:38', 1, '2023-08-23 05:07:42'),
(22, 1, 'Coordination (Group Director)', 'Active', 1, '2023-08-23 05:32:29', 0, '2023-08-23 05:32:29'),
(23, 1, 'Distribution Officer', 'Active', 1, '2023-08-26 14:14:49', 0, '2023-08-26 14:14:49'),
(24, 1, 'Store Officer', 'Active', 1, '2023-08-26 14:54:18', 0, '2023-08-26 14:54:18'),
(25, 1, 'DGM', 'Active', 1, '2023-08-30 06:28:16', 0, '2023-08-30 06:28:16'),
(26, 1, 'AGM', 'Active', 1, '2023-08-30 07:37:30', 0, '2023-08-30 07:37:30'),
(27, 1, 'Sr. Officer (Sales)', 'Active', 1, '2023-08-30 07:55:35', 0, '2023-08-30 07:55:35'),
(28, 1, 'Driver', 'Active', 1, '2023-08-30 11:18:40', 0, '2023-08-30 11:18:40'),
(29, 1, 'Officer Digital Marketing', 'Active', 1, '2023-09-04 07:57:54', 0, '2023-09-04 07:57:54'),
(30, 1, 'Receptionist', 'Active', 1, '2023-09-17 11:53:02', 0, '2023-09-17 11:53:02'),
(31, 1, 'Editor', 'Active', 1, '2023-09-18 03:58:28', 0, '2023-09-18 03:58:28'),
(32, 1, 'Manager', 'Active', 1, '2023-09-18 04:03:46', 0, '2023-09-18 04:03:46'),
(33, 1, 'Circulation Officer', 'Active', 1, '2023-09-18 04:04:57', 0, '2023-09-18 04:04:57'),
(34, 1, 'Delivery Incharge', 'Active', 1, '2023-09-18 04:05:31', 0, '2023-09-18 04:05:31'),
(35, 1, 'Computer Operator', 'Active', 1, '2023-09-18 04:05:58', 0, '2023-09-18 04:05:58'),
(36, 1, 'Sale\'s Assistant', 'Active', 1, '2023-09-18 04:06:30', 0, '2023-09-18 04:06:30'),
(37, 1, 'Supper(P&B)', 'Active', 1, '2023-09-18 04:07:03', 0, '2023-09-18 04:07:03'),
(38, 1, 'Office Peon', 'Active', 1, '2023-09-18 04:07:29', 0, '2023-09-18 04:07:29'),
(39, 1, 'Guard', 'Active', 1, '2023-09-18 04:08:45', 0, '2023-09-18 04:08:45'),
(40, 1, 'Cleaner', 'Active', 1, '2023-09-18 04:09:11', 0, '2023-09-18 04:09:11'),
(41, 1, 'Retainer', 'Active', 1, '2023-09-20 11:30:08', 0, '2023-09-20 11:30:08');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `docId` int(11) NOT NULL,
  `compid` varchar(50) NOT NULL,
  `empid` int(11) NOT NULL,
  `files` varchar(200) DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) NOT NULL,
  `up_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ds_product`
--

CREATE TABLE `ds_product` (
  `dpsid` int(11) NOT NULL,
  `compid` varchar(15) DEFAULT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `remark` mediumtext DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `empid` int(11) NOT NULL,
  `compid` varchar(20) NOT NULL,
  `company` varchar(50) NOT NULL,
  `empCode` varchar(15) DEFAULT NULL,
  `empType` int(11) DEFAULT NULL COMMENT '1 for Permanent, 2 for contractual',
  `gender` varchar(100) NOT NULL,
  `dpt_id` int(11) DEFAULT NULL,
  `designation` int(11) DEFAULT NULL,
  `empName` varchar(50) DEFAULT NULL,
  `empaddress` mediumtext DEFAULT NULL,
  `phone` varchar(14) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `joiningDate` date DEFAULT NULL,
  `salary` float DEFAULT NULL,
  `nid` varchar(20) DEFAULT NULL,
  `experience` mediumtext DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bid` varchar(50) DEFAULT NULL,
  `pAddress` varchar(255) DEFAULT NULL,
  `blood` varchar(20) DEFAULT NULL,
  `aStatus` varchar(100) DEFAULT NULL,
  `noc` varchar(50) DEFAULT NULL,
  `cCertificate` varchar(50) DEFAULT NULL,
  `documents` varchar(200) DEFAULT NULL,
  `fName` varchar(50) DEFAULT NULL,
  `fNid` varchar(50) DEFAULT NULL,
  `fPhone` varchar(20) DEFAULT NULL,
  `mName` varchar(50) DEFAULT NULL,
  `mNid` varchar(50) DEFAULT NULL,
  `mPhone` varchar(20) DEFAULT NULL,
  `mStatus` varchar(100) DEFAULT NULL COMMENT '1 for married, 2 for unmarried, 3 for widow, 4 for other',
  `childNo` int(11) NOT NULL,
  `sName` varchar(100) DEFAULT NULL,
  `sNid` varchar(50) DEFAULT NULL,
  `sPhone` varchar(20) DEFAULT NULL,
  `cl` varchar(20) DEFAULT NULL,
  `ml` varchar(20) DEFAULT NULL,
  `el` varchar(20) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`empid`, `compid`, `company`, `empCode`, `empType`, `gender`, `dpt_id`, `designation`, `empName`, `empaddress`, `phone`, `email`, `joiningDate`, `salary`, `nid`, `experience`, `photo`, `bid`, `pAddress`, `blood`, `aStatus`, `noc`, `cCertificate`, `documents`, `fName`, `fNid`, `fPhone`, `mName`, `mNid`, `mPhone`, `mStatus`, `childNo`, `sName`, `sNid`, `sPhone`, `cl`, `ml`, `el`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '1', '2', 'E-INF00001', 1, '1', 0, 11, 'Tibbat', 'Gha', '01700p0pppp', '', '2024-09-01', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 0, '', '', '', NULL, NULL, NULL, 'Active', 1, '2024-10-06 15:30:29', NULL, '2024-10-06 15:30:29');

-- --------------------------------------------------------

--
-- Table structure for table `emp_dev_attendance`
--

CREATE TABLE `emp_dev_attendance` (
  `autoid` int(11) NOT NULL,
  `accid` int(11) NOT NULL,
  `device_id` tinyint(4) NOT NULL,
  `ename` varchar(35) DEFAULT NULL,
  `adate` date DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `month` int(11) DEFAULT NULL,
  `ain` time DEFAULT NULL,
  `aout` time DEFAULT NULL,
  `late` varchar(80) DEFAULT NULL,
  `early` varchar(80) DEFAULT NULL,
  `off_start` time DEFAULT NULL,
  `off_end` time DEFAULT NULL,
  `oAddress` varchar(250) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdt` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `updt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emp_payment`
--

CREATE TABLE `emp_payment` (
  `empPid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `empid` int(11) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL,
  `month` varchar(5) DEFAULT NULL,
  `basic` float NOT NULL,
  `salary` float DEFAULT NULL,
  `fBonus` float NOT NULL,
  `cAllowance` float NOT NULL,
  `wAllowance` float NOT NULL,
  `waAmount` float DEFAULT NULL,
  `hAllowance` float NOT NULL,
  `haAmount` float DEFAULT NULL,
  `pFund` float NOT NULL,
  `aPayment` float NOT NULL,
  `lfAmount` float NOT NULL,
  `afAmount` float NOT NULL,
  `uLeave` int(11) DEFAULT NULL,
  `lAmount` float NOT NULL,
  `bAmount` float DEFAULT NULL,
  `ddAmount` float DEFAULT NULL,
  `tPayment` float NOT NULL,
  `accountType` varchar(50) DEFAULT NULL,
  `accountNo` int(11) DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL,
  `regby` int(11) DEFAULT NULL,
  `regdate` datetime NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emp_payment`
--

INSERT INTO `emp_payment` (`empPid`, `compid`, `empid`, `year`, `month`, `basic`, `salary`, `fBonus`, `cAllowance`, `wAllowance`, `waAmount`, `hAllowance`, `haAmount`, `pFund`, `aPayment`, `lfAmount`, `afAmount`, `uLeave`, `lAmount`, `bAmount`, `ddAmount`, `tPayment`, `accountType`, `accountNo`, `note`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, NULL, 1, '2024', '09', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 'L', 15, '1000', 1, '2024-10-06 21:34:09', NULL, '2024-10-06 15:34:09'),
(2, NULL, 1, '2024', '12', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 'L', 15, '', 1, '2024-12-09 12:47:12', NULL, '2024-12-09 06:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `festival_bonus`
--

CREATE TABLE `festival_bonus` (
  `fbid` int(11) NOT NULL,
  `festivalName` varchar(50) NOT NULL,
  `bAmount` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_apply`
--

CREATE TABLE `leave_apply` (
  `laid` int(11) NOT NULL,
  `compid` varchar(30) DEFAULT NULL,
  `leaveCode` varchar(20) DEFAULT NULL,
  `empid` int(11) NOT NULL,
  `ltid` int(11) NOT NULL,
  `fdate` date NOT NULL,
  `tdate` date NOT NULL,
  `afdate` date DEFAULT NULL,
  `atdate` date DEFAULT NULL,
  `apply_day` int(11) NOT NULL,
  `approve_day` int(11) NOT NULL,
  `leave_left` int(11) NOT NULL,
  `lsubject` varchar(100) NOT NULL,
  `lapplication` text NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Pending',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_limit`
--

CREATE TABLE `leave_limit` (
  `llid` int(11) NOT NULL,
  `ltid` int(11) NOT NULL,
  `empid` int(11) NOT NULL,
  `leave_left` int(11) NOT NULL,
  `leave_limit` int(11) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_type`
--

CREATE TABLE `leave_type` (
  `ltid` int(11) NOT NULL,
  `compid` varchar(30) DEFAULT NULL,
  `leaveType` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `leaveDays` int(11) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `major_atype`
--

CREATE TABLE `major_atype` (
  `matid` int(11) NOT NULL,
  `catid` int(11) NOT NULL,
  `scaType` varchar(100) NOT NULL,
  `mCode` varchar(30) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `up_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `major_atype`
--

INSERT INTO `major_atype` (`matid`, `catid`, `scaType`, `mCode`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1, 1, 'Non-current assets', '0', 'Active', 1, '2023-07-16 05:58:34', 1, '2024-04-08 07:58:58'),
(2, 2, 'Preliminary expenses', '0', 'Active', 1, '2023-07-16 05:59:00', 1, '2024-04-08 07:59:18'),
(3, 1, 'Long term investment', '0', 'Active', 1, '2023-07-16 06:00:13', NULL, '2023-07-16 06:00:13'),
(4, 1, 'Current assets', '0', 'Active', 1, '2023-07-16 06:00:24', NULL, '2023-07-16 06:00:24'),
(5, 2, 'Non-current Liabilities', '0', 'Active', 1, '2023-07-16 06:01:50', NULL, '2023-07-16 06:01:50'),
(6, 2, 'Current Liabilities', '0', 'Active', 1, '2023-07-16 06:02:07', NULL, '2023-07-16 06:02:07'),
(7, 3, 'Equity', '0', 'Active', 1, '2023-07-16 06:02:26', NULL, '2023-07-16 06:02:26'),
(8, 4, 'Sales Accounts', '0', 'Active', 1, '2023-07-23 04:43:57', NULL, '2023-07-23 04:43:57'),
(9, 5, 'Administrative & Other Expense', '0', 'Active', 1, '2023-07-23 04:45:37', 1, '2024-05-08 07:14:16'),
(10, 5, 'Selling & Distribution Expenses', '0', 'Active', 1, '2023-07-23 04:46:22', NULL, '2023-07-23 04:46:22'),
(11, 5, 'Financial Expenses', '0', 'Active', 1, '2023-07-23 04:47:25', NULL, '2023-07-23 04:47:25'),
(12, 5, 'Purchase Accounts', '0', 'Active', 1, '2023-07-23 06:16:25', NULL, '2023-07-23 06:16:25'),
(14, 1, 'Bank and other Blanch ', '0', 'Active', 1, '2023-10-28 01:53:34', NULL, '2023-10-28 01:53:34'),
(15, 1, 'Advance, Deposit & Prepayment', '14', 'Inactive', 1, '2023-12-21 10:11:57', 1, '2023-12-21 10:14:58'),
(16, 2, 'no', '0', 'Inactive', 1, '2023-12-21 10:12:07', 1, '2023-12-21 10:12:44'),
(17, 1, 'Sundry Detors', '0', 'Active', 1, '2024-01-06 11:00:56', 1, '2024-01-06 11:01:46'),
(18, 2, 'current liabilities', '0', 'Active', 1, '2024-04-06 05:21:50', NULL, '2024-04-06 05:21:50'),
(19, 1, '??????', '77', 'Active', 1, '2024-11-05 09:57:17', NULL, '2024-11-05 09:57:17');

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer`
--

CREATE TABLE `manufacturer` (
  `mfid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `mDate` date NOT NULL,
  `mCode` varchar(20) NOT NULL,
  `mtAmount` float NOT NULL,
  `tAmount` float NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Pending',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `r_date` date DEFAULT NULL,
  `r_note` text DEFAULT NULL,
  `r_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manufacturer`
--

INSERT INTO `manufacturer` (`mfid`, `compid`, `mDate`, `mCode`, `mtAmount`, `tAmount`, `note`, `status`, `regby`, `regdate`, `upby`, `update`, `r_date`, `r_note`, `r_by`) VALUES
(1, '1', '2024-06-02', 'M-INF00001', 0, 0, '', 'Pending', 1, '2024-06-02 09:01:54', NULL, '2024-06-02 09:01:54', NULL, NULL, NULL),
(2, '1', '2024-10-17', 'M-INF00002', 0, 0, '', 'Pending', 1, '2024-10-17 11:09:35', NULL, '2024-10-17 11:09:35', NULL, NULL, NULL),
(3, '1', '2024-11-05', 'M-INF00003', 0, 0, '', 'Pending', 1, '2024-11-05 10:08:53', NULL, '2024-11-05 10:08:53', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer_mproduct`
--

CREATE TABLE `manufacturer_mproduct` (
  `mnpid` int(11) NOT NULL,
  `mfid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `r_item` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manufacturer_mproduct`
--

INSERT INTO `manufacturer_mproduct` (`mnpid`, `mfid`, `pid`, `quantity`, `sprice`, `tprice`, `regby`, `regdate`, `r_item`) VALUES
(1, 1, 28, 155, 0, 0, 1, '2024-06-02 09:01:54', NULL),
(3, 3, 29, 0, 0, 0, 1, '2024-11-05 10:08:53', NULL),
(4, 2, 29, 1, 0, 0, 1, '2024-11-18 17:40:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer_product`
--

CREATE TABLE `manufacturer_product` (
  `mpid` int(11) NOT NULL,
  `mfid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tPrice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `c_item` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manufacturer_product`
--

INSERT INTO `manufacturer_product` (`mpid`, `mfid`, `pid`, `quantity`, `sprice`, `tPrice`, `regby`, `regdate`, `c_item`) VALUES
(1, 1, 395, 10, 0, 0, 1, '2024-06-02 09:01:54', NULL),
(2, 1, 396, 20, 0, 0, 1, '2024-06-02 09:01:54', NULL),
(5, 3, 396, 0, 0, 0, 1, '2024-11-05 10:08:53', NULL),
(6, 2, 396, 20, 0, 0, 1, '2024-11-18 17:40:58', NULL),
(7, 2, 398, 5, 0, 0, 1, '2024-11-18 17:40:58', NULL),
(8, 2, 397, 5, 0, 0, 1, '2024-11-18 17:40:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `m_manufacturer`
--

CREATE TABLE `m_manufacturer` (
  `mfid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `mDate` date NOT NULL,
  `mCode` varchar(20) NOT NULL,
  `mtAmount` float NOT NULL,
  `tAmount` float NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Pending',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `vendorID` int(11) NOT NULL,
  `r_date` date DEFAULT NULL,
  `r_note` text DEFAULT NULL,
  `r_by` int(11) DEFAULT NULL,
  `s_date` date DEFAULT NULL,
  `s_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `m_manufacturer`
--

INSERT INTO `m_manufacturer` (`mfid`, `compid`, `mDate`, `mCode`, `mtAmount`, `tAmount`, `note`, `status`, `regby`, `regdate`, `upby`, `update`, `vendorID`, `r_date`, `r_note`, `r_by`, `s_date`, `s_by`) VALUES
(1, '1', '2024-11-05', 'MF-INF00001', 0, 0, '', 'Pending', 1, '2024-11-05 09:58:31', NULL, '2024-11-05 09:58:31', 1, NULL, NULL, NULL, NULL, NULL),
(2, '1', '2024-11-05', 'MF-INF00002', 0, 0, '', 'Pending', 1, '2024-11-05 10:00:36', NULL, '2024-11-05 10:00:36', 2, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `m_manufacturer_mproduct`
--

CREATE TABLE `m_manufacturer_mproduct` (
  `mnpid` int(11) NOT NULL,
  `mfid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `vendorID` int(11) NOT NULL,
  `r_item` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `m_manufacturer_mproduct`
--

INSERT INTO `m_manufacturer_mproduct` (`mnpid`, `mfid`, `pid`, `quantity`, `sprice`, `tprice`, `regby`, `regdate`, `vendorID`, `r_item`) VALUES
(1, 1, 28, 89999, 0, 0, 1, '2024-11-05 09:58:31', 1, NULL),
(2, 2, 28, 70, 0, 0, 1, '2024-11-05 10:00:36', 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `m_manufacturer_product`
--

CREATE TABLE `m_manufacturer_product` (
  `mpid` int(11) NOT NULL,
  `mfid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tPrice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `vendorID` int(11) NOT NULL,
  `c_item` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `m_manufacturer_product`
--

INSERT INTO `m_manufacturer_product` (`mpid`, `mfid`, `pid`, `quantity`, `sprice`, `tPrice`, `regby`, `regdate`, `vendorID`, `c_item`) VALUES
(1, 1, 395, 70000, 0, 0, 1, '2024-11-05 09:58:31', 1, NULL),
(2, 2, 395, 70, 0, 0, 1, '2024-11-05 10:00:36', 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `office_time`
--

CREATE TABLE `office_time` (
  `ot_id` int(11) NOT NULL,
  `ot_category` varchar(50) NOT NULL,
  `off_start` varchar(30) NOT NULL,
  `off_end` varchar(60) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `office_time`
--

INSERT INTO `office_time` (`ot_id`, `ot_category`, `off_start`, `off_end`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 'General', '09:00:00', '06:00:00', 1, 1, '2023-07-15 05:57:10', 1, '2023-08-22 07:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `o_manufacturer`
--

CREATE TABLE `o_manufacturer` (
  `mfid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `mDate` date NOT NULL,
  `mCode` varchar(20) NOT NULL,
  `mtAmount` float NOT NULL,
  `tAmount` float NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Pending',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `vendorID` int(11) NOT NULL,
  `r_date` date DEFAULT NULL,
  `r_note` text DEFAULT NULL,
  `r_by` int(11) DEFAULT NULL,
  `s_date` date DEFAULT NULL,
  `s_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `o_manufacturer_mproduct`
--

CREATE TABLE `o_manufacturer_mproduct` (
  `mnpid` int(11) NOT NULL,
  `mfid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `vendorID` int(11) NOT NULL,
  `r_item` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `o_manufacturer_product`
--

CREATE TABLE `o_manufacturer_product` (
  `mpid` int(11) NOT NULL,
  `mfid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tPrice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `vendorID` int(11) NOT NULL,
  `c_item` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pquotation`
--

CREATE TABLE `pquotation` (
  `pqid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `rType` int(11) NOT NULL COMMENT '1 for row, 2 for finish products',
  `pqCode` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pqDate` date NOT NULL,
  `catid` int(11) DEFAULT NULL,
  `scatid` int(11) DEFAULT NULL,
  `custid` int(11) NOT NULL,
  `custType` varchar(5) NOT NULL,
  `instructedBy` int(11) DEFAULT NULL,
  `instructedFor` int(11) DEFAULT NULL,
  `tAmount` float NOT NULL,
  `tQuantity` int(11) NOT NULL,
  `note` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'On Process',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pquotation_product`
--

CREATE TABLE `pquotation_product` (
  `pqpid` int(11) NOT NULL,
  `pqid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `pprice` float NOT NULL,
  `quantity` int(11) NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `preturns`
--

CREATE TABLE `preturns` (
  `prid` int(11) NOT NULL,
  `compid` varchar(30) DEFAULT NULL,
  `prDate` date NOT NULL,
  `prCode` varchar(20) NOT NULL,
  `supid` int(11) NOT NULL,
  `supType` varchar(2) NOT NULL,
  `sLegder` int(11) NOT NULL,
  `slType` varchar(2) NOT NULL,
  `puType` varchar(10) NOT NULL,
  `challan` varchar(30) NOT NULL,
  `tAmount` float NOT NULL,
  `pAmount` float NOT NULL,
  `accountType` varchar(10) NOT NULL,
  `accountNo` int(11) NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `preturns_product`
--

CREATE TABLE `preturns_product` (
  `prpid` int(11) NOT NULL,
  `prid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `pPrice` float NOT NULL,
  `tPrice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prf_bonus`
--

CREATE TABLE `prf_bonus` (
  `pfid` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `empid` int(11) NOT NULL,
  `bonus` float NOT NULL,
  `note` varchar(200) DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `pid` int(11) NOT NULL,
  `compid` varchar(20) NOT NULL,
  `pName` varchar(100) NOT NULL,
  `pCode` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `catid` int(11) NOT NULL,
  `scatid` int(11) NOT NULL,
  `untid` int(11) NOT NULL,
  `ptid` int(11) NOT NULL,
  `pprice` float NOT NULL,
  `rprice` float DEFAULT NULL,
  `sprice` float DEFAULT NULL,
  `alertq` float NOT NULL,
  `showStock` float NOT NULL,
  `showStockR` float NOT NULL,
  `showStockF` float NOT NULL,
  `warranty` varchar(100) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`pid`, `compid`, `pName`, `pCode`, `catid`, `scatid`, `untid`, `ptid`, `pprice`, `rprice`, `sprice`, `alertq`, `showStock`, `showStockR`, `showStockF`, `warranty`, `image`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(28, '1', 'প্রাক-প্রাথমিক ও প্রাথমিক শিক্ষক নিয়োগ ডাইজেস্ট', 'KKML-F-0323', 19, 27, 2, 2, 0, 1100, 440, 10, 4, 0, 246, '', 'শিক্ষক_নিয়োগ_বই.jpg', 'Active', 1, '2023-08-10 11:45:54', 60, '2023-11-09 10:00:46'),
(29, '1', 'তাফসীরসহ ৩০ পারা পূর্ণাঙ্গ বাংলা কোরআন শরীফ (পাঁচ খন্ড) প্রতি খণ্ডের হাদিয়া ৫০০ টাকা। বর্তমানে প্রতি', 'KKML-F-0001', 9, 2, 2, 2, 500, 2500, 0, 10, 8, 0, 518, '', '1-1.jpg', 'Active', 1, '2023-05-21 06:12:09', 1, '2024-01-08 07:04:48'),
(30, '1', 'কালার কোডেড কোরআনুল কারীম ৫৫ সুরা (উচ্চারন, অনুবাদ, ও দোয়াসহ) আর্ট পেপার', 'KKML-F-0002', 9, 2, 2, 2, 0, 200, 130, 10, 18, 0, 3265, '', '03.jpg', 'Active', 1, '2023-05-21 06:15:06', 60, '2023-11-05 05:16:14'),
(31, '1', ' কালার কোডেড কোরআনুল কারীম বড় সাইজ আর্ট পেপার', 'KKML-F-0003', 9, 2, 2, 2, 0, 300, 260, 10, 21, 0, 1364, '', '', 'Active', 1, '2023-05-21 06:16:21', 60, '2023-11-11 03:57:51'),
(32, '1', 'কালার কোডেড কোরআনুল কারীম মধ্যম সাইজ', 'KKML-F-0004', 9, 2, 2, 2, 0, 250, 160, 10, 21, 0, 929, '', '', 'Active', 1, '2023-05-21 06:17:22', 1, '2023-10-03 03:12:36'),
(33, '1', 'ইংরেজি কোরআন মজিদ (মূল আরবীর সাথে ইংরেজি উচ্চারণসহ) বিদেশী অফসেট কাগজে ছাপা', 'KKML-F-0005', 9, 2, 2, 2, 0, 800, 400, 10, 13, 0, 312, '', '', 'Active', 1, '2023-05-21 06:19:50', 60, '2023-11-09 11:40:06'),
(34, '1', 'হলি কোরআন ইংরেজি কোরআন মজিদ (মূল আরবীর সাথে ইংরেজি এবং বাংলা অর্থসহ) বিদেশী অফসেট কাগজে ছাপা', 'KKML-F-0006', 9, 2, 2, 2, 0, 800, 400, 10, 15, 0, 85, '', '', 'Active', 1, '2023-05-21 06:20:58', 60, '2023-11-11 03:54:55'),
(35, '1', 'কোরআন শরীফ বঙ্গানুবাদ (৩০ পারা পূর্নাঙ্গ, পরিমার্জিত সংস্করন)', 'KKML-F-0007', 9, 2, 2, 2, 0, 325, 130, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 06:23:32', 1, '2023-09-16 10:24:06'),
(36, '1', 'কোরআন শরীফ বঙ্গানুবাদ (৩০ পারা পূর্নাঙ্গ, সুলভ সংস্করন)', 'KKML-F-0008', 9, 2, 2, 2, 0, 325, 130, 10, 53, 0, 244, '', '', 'Active', 1, '2023-05-21 06:24:25', 60, '2023-11-09 11:33:34'),
(37, '1', 'কোরআন শরীফ বঙ্গানুবাদ (৩০ পারা পূর্নাঙ্গ, পকেট সাইজ)', 'KKML-F-0009', 9, 2, 2, 2, 0, 190, 70, 10, 65, 0, 2192, '', '', 'Active', 1, '2023-05-21 06:25:14', 60, '2023-11-05 05:20:31'),
(38, '1', 'কে-25 বড় কোরআনুল কারীম (আরবী) বড় সাইজ, সাদা কাগজ', 'KKML-F-0010', 9, 2, 2, 2, 0, 300, 260, 10, 21, 0, 1364, '', '', 'Active', 1, '2023-05-21 06:26:56', 60, '2023-11-11 04:00:22'),
(39, '1', 'কোরআনুল কারীম (আরবী) বিদেশী অফসেট কাগজ', 'KKML-F-0011', 9, 2, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 06:27:59', 60, '2023-11-05 05:23:29'),
(40, '1', 'কে-25 ছোট কোরআনুল কারীম (আরবী) মধ্যম সাইজ সাদা কাগজ', 'KKML-F-0012', 9, 2, 2, 2, 0, 250, 160, 10, 21, 0, 684, '', '', 'Active', 1, '2023-05-21 06:29:20', 60, '2023-11-11 04:01:07'),
(41, '1', 'কোরআনুল কারীম (আরবী) মধ্যম সাইজ অফসেট কাগজ', 'KKML-F-0013', 9, 2, 2, 2, 0, 0, 450, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 06:30:17', 60, '2023-11-05 05:26:09'),
(42, '1', 'কোরআন শরীফ - (বাংলা অর্থসহ) সাদা কাগজ', 'KKML-F-0014', 9, 2, 2, 2, 0, 350, 260, 10, 15, 0, 90, '', '', 'Active', 1, '2023-05-21 06:32:54', 60, '2023-11-05 05:28:05'),
(43, '1', 'কোরআন শরীফ - (বাংলা অর্থসহ) অফসেট কাগজ', 'KKML-F-0015', 9, 2, 2, 2, 0, 0, 650, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 06:33:48', 60, '2023-11-05 05:29:39'),
(44, '1', 'কে-১১ কোরআন শরীফ (আরবীর সাথে বাংলা উচ্চারন ও অর্থসহ) সাদা কাগজ', 'KKML-F-0016', 9, 2, 2, 2, 0, 600, 320, 10, 16, 0, 371, '', '', 'Active', 1, '2023-05-21 06:35:33', 60, '2023-11-09 11:32:43'),
(45, '1', 'কে-১১ কোরআন শরীফ (আরবীর সাথে বাংলা উচ্চারন ও অর্থসহ) অফসেট কাগজ', 'KKML-F-0017', 9, 2, 2, 2, 0, 800, 380, 10, 18, 0, 126, '', '', 'Active', 1, '2023-05-21 06:36:14', 60, '2023-11-09 11:32:56'),
(46, '1', 'কে-২৩ কোরআন শরীফ (আরবীর সাথে বাংলা উচ্চারন ও অর্থসহ মধ্যম সাইজ সাদা কাগজ)', 'KKML-F-0018', 9, 2, 2, 2, 0, 290, 220, 10, 14, 0, 2063, '', '', 'Active', 1, '2023-05-21 06:39:51', 60, '2023-11-05 05:31:12'),
(47, '1', 'কে-২৩ কোরআন শরীফ (আরবীর সাথে বাংলা উচ্চারন ও অর্থসহ মধ্যম সাইজ অফসেট কাগজ', 'KKML-F-0019', 9, 2, 2, 2, 0, 0, 520, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 06:40:31', 60, '2023-11-05 05:31:36'),
(48, '1', 'কোরআন শরীফ (বড় সাইজ) সাদা কাগজ', 'KKML-F-0020', 9, 2, 2, 2, 0, NULL, 520, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 06:42:04', 1, '2023-08-28 04:26:30'),
(49, '1', 'কোরআন শরীফ (মধ্যম সাইজ) সাদা কাগজ', 'KKML-F-0021', 9, 2, 2, 2, 0, NULL, 390, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 06:42:59', 1, '2023-08-28 04:26:39'),
(50, '1', 'হাফেজী কোরআন শরীফ (মধ্যম সাইজ) সাদা কাগজ', 'KKML-F-0022', 9, 2, 2, 2, 0, 200, 160, 10, 11, 0, 68, '', '', 'Active', 1, '2023-05-21 06:44:08', 60, '2023-11-09 11:34:58'),
(51, '1', 'আল কুরআন বঙ্গানুবাদ ৩০ পারা পূর্ণাঙ্গ', 'KKML-F-0023', 9, 2, 2, 2, 0, 250, 130, 10, 12, 0, 303, '', '', 'Active', 1, '2023-05-21 06:45:25', 1, '2023-10-03 03:20:31'),
(52, '1', 'মোস্তফা চরিত', 'KKML-F-0024', 9, 30, 2, 2, 0, 700, 450, 10, 7, 0, 338, '', '', 'Active', 1, '2023-05-21 06:46:11', 60, '2023-11-09 10:00:06'),
(53, '1', 'রসূল মুহাম্মদ (স.) বিদেশী অফসেট কাগজ ৪ কালারে ছাপা', 'KKML-F-0025', 9, 49, 2, 2, 0, 600, 350, 10, 8, 0, 228, '', '', 'Active', 1, '2023-05-21 06:47:54', 1, '2023-10-03 03:21:35'),
(54, '1', 'রসূল মুহাম্মদ (স.) সুলভ সংস্করণ', 'KKML-F-0026', 9, 49, 2, 2, 0, 200, 80, 10, 13, 0, 490, '', '', 'Active', 1, '2023-05-21 06:50:22', 1, '2023-10-03 03:22:25'),
(55, '1', 'মানুষ ও রসূল (স.) মূলঃ আদিল সালাহি, বঙ্গানুবাদঃ আবু জাফর', 'KKML-F-0027', 9, 49, 2, 2, 0, 800, 480, 10, 9, 0, 184, '', '', 'Active', 1, '2023-05-21 06:52:02', 60, '2023-11-09 11:37:50'),
(56, '1', 'বুখারী শরীফ - দশ খন্ড একত্রে', 'KKML-F-0028', 9, 31, 2, 2, 0, 1150, 370, 10, 11, 0, 137, '', '', 'Active', 1, '2023-05-21 06:53:26', 1, '2023-10-03 03:24:07'),
(57, '1', 'আবু দাউদ শরীফ - পাঁচ খন্ড একত্রে', 'KKML-F-0029', 9, 31, 2, 2, 0, 850, 350, 10, 20, 0, 106, '', '', 'Active', 1, '2023-05-21 06:54:19', 60, '2023-11-05 05:34:02'),
(58, '1', 'মেশকাত শরীফ - এগার খন্ড একত্রে', 'KKML-F-0030', 9, 31, 2, 2, 0, 1000, 370, 10, 14, 0, 319, '', '', 'Active', 1, '2023-05-21 06:55:51', 60, '2023-11-09 09:49:21'),
(59, '1', 'সুদ সমস্যা', 'KKML-F-0031', 10, 33, 2, 2, 0, 50, 25, 10, 11, 0, 393, '', '', 'Active', 1, '2023-05-21 07:00:02', 1, '2023-10-03 03:26:06'),
(60, '1', 'সঙ্গীত সমস্যা', 'KKML-F-0032', 10, 33, 2, 2, 0, 60, 30, 10, 10, 0, 60, '', '', 'Active', 1, '2023-05-21 07:00:52', 60, '2023-11-09 11:30:07'),
(61, '1', 'ইসলামে নারীর মর্যাদা ও অধিকার', 'KKML-F-0033', 10, 33, 2, 2, 0, 70, 35, 10, 12, 0, 427, '', '', 'Active', 1, '2023-05-21 07:01:43', 1, '2023-10-03 03:27:05'),
(62, '1', 'চিত্রকলা ও এছলাম', 'KKML-F-0034', 10, 33, 2, 2, 0, 70, 35, 10, 6, 0, 164, '', '', 'Active', 1, '2023-05-21 07:02:24', 1, '2023-10-03 03:27:44'),
(63, '1', 'মওলানা আবুল কালাম আজাদঃ জীবন ও কর্ম', 'KKML-F-0035', 10, 33, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 07:03:33', 1, '2023-08-28 04:33:47'),
(64, '1', 'মওলানা আকরম খাঁ-এর জীবনী', 'KKML-F-0036', 10, 33, 2, 2, 0, 600, 300, 10, 13, 0, 262, '', '', 'Active', 1, '2023-05-21 07:04:58', 1, '2023-10-03 03:28:55'),
(65, '1', 'কোরআন প্রসঙ্গ', 'KKML-F-0037', 10, 34, 2, 2, 0, 0, 190, 0, 0, 0, 178, '', '', 'Active', 1, '2023-05-21 07:05:58', 60, '2023-11-09 09:10:49'),
(66, '1', 'নিয়ামুল কোরআন', 'KKML-F-0038', 10, 35, 2, 2, 0, 350, 120, 10, 6, 0, 1133, '', '', 'Active', 1, '2023-05-21 07:06:38', 60, '2023-11-09 11:37:34'),
(67, '1', 'উম্মুল মু\'মেনীন হযরত খাদিজাতুল কুরবা (রা.)', 'KKML-F-0039', 10, 35, 2, 2, 0, 100, 50, 10, 22, 0, 245, '', '', 'Active', 1, '2023-05-21 07:07:58', 1, '2023-10-03 03:29:53'),
(68, '1', 'হযরত ইবরাহিম (আ.)', 'KKML-F-0040', 10, 35, 2, 2, 0, 80, 40, 10, 6, 0, 447, '', '', 'Active', 1, '2023-05-21 07:09:21', 1, '2023-10-03 03:30:28'),
(69, '1', 'হযরত আদম ও হাওয়া (আ.) ', 'KKML-F-0041', 10, 35, 2, 2, 0, 120, 60, 10, 7, 0, 243, '', '', 'Active', 1, '2023-05-21 07:38:26', 1, '2023-10-03 03:31:02'),
(70, '1', 'হজরত নিজামুদ্দিন আওলিয়া (র.)', 'KKML-F-0042', 10, 35, 2, 2, 0, 130, 65, 10, 16, 0, 385, '', '', 'Active', 1, '2023-05-21 07:39:16', 1, '2023-10-03 03:31:38'),
(71, '1', 'বড় পীর হযরত আবদুল কাদের জিলানী (র.)', 'KKML-F-0043', 10, 35, 2, 2, 0, 150, 75, 10, 15, 0, 258, '', '', 'Active', 1, '2023-05-21 07:41:04', 60, '2023-11-09 09:05:22'),
(72, '1', 'হজরত মুসা (আ.)-এর জীবনী ', 'KKML-F-0044', 10, 35, 2, 2, 0, 120, 60, 10, 0, 0, 395, '', '', 'Active', 1, '2023-05-21 07:42:44', 1, '2023-10-03 03:33:00'),
(73, '1', 'ফী যিলালিল কুরআন, মূলঃ সায়্যিদ কুতুব শহীদ', 'KKML-F-0045', 10, 36, 2, 2, 0, 700, 350, 10, 10, 0, 343, '', '', 'Active', 1, '2023-05-21 07:45:13', 1, '2023-10-03 03:33:34'),
(74, '1', 'আল-কুরআনে হযরত ঈসা (আ.) ও হযরত মুহাম্মদ (সা.)', 'KKML-F-0046', 10, 36, 2, 2, 0, 330, 160, 10, 8, 0, 173, '', '', 'Active', 1, '2023-05-21 07:46:54', 1, '2023-10-03 03:34:02'),
(75, '1', 'ইসলামী আকীদা, মূলঃ শায়খ মোহাম্মদ আল-গাযযালী', 'KKML-F-0047', 10, 36, 2, 2, 0, 260, 120, 10, 44, 0, 321, '', '', 'Active', 1, '2023-05-21 07:48:07', 1, '2023-10-03 03:35:22'),
(76, '1', 'কলবের  রোগ এবং তার প্রতিষেধক, মূলঃ ইমাম তাইমিয়্যা (র.)', 'KKML-F-0048', 10, 36, 2, 2, 0, 150, 75, 10, 10, 0, 129, '', '', 'Active', 1, '2023-05-21 07:49:43', 1, '2023-10-03 03:35:45'),
(77, '1', 'কোরআন মজিদের কিছু গোপন রহস্য', 'KKML-F-0049', 10, 37, 2, 2, 0, 150, 75, 10, 10, 0, 179, '', '', 'Active', 1, '2023-05-21 07:53:18', 1, '2023-10-03 03:36:19'),
(78, '1', 'কোরআন থেকে জবাবঃ বাংলা সংস্করণ', 'KKML-F-0050', 10, 37, 2, 2, 0, 60, 30, 10, 4, 0, 180, '', '', 'Active', 1, '2023-05-21 07:54:32', 1, '2023-10-03 03:37:24'),
(79, '1', 'কোরআন থেকে জবাবঃ ইংরেজি সংস্করণ', 'KKML-F-0051', 10, 37, 2, 2, 0, 60, 30, 10, 2, 0, 27, '', '', 'Active', 1, '2023-05-21 07:55:57', 1, '2023-10-03 03:38:07'),
(80, '1', 'নূহ (আ.)-এর মহাপ্লাবন এবং নিমজ্জিত ফেরাউন', 'KKML-F-0052', 10, 37, 2, 2, 0, 300, 150, 10, 22, 0, 1526, '', '', 'Active', 1, '2023-05-21 07:57:14', 1, '2023-10-03 03:38:29'),
(81, '1', 'ভাবনার গভীরে', 'KKML-F-0053', 10, 37, 2, 2, 0, 160, 80, 10, 10, 0, 129, '', '', 'Active', 1, '2023-05-21 07:57:55', 1, '2023-10-03 03:38:54'),
(82, '1', 'কোরআনের অলৌকিকত্ত্ব', 'KKML-F-0054', 10, 37, 2, 2, 0, 150, 75, 10, 8, 0, 0, '', '', 'Active', 1, '2023-05-21 07:59:15', 1, '2023-10-03 03:39:17'),
(83, '1', 'শয়তানের হাতিয়ার রোমান্টিকতা', 'KKML-F-0055', 10, 37, 2, 2, 0, 90, 180, 0, 13, 0, 272, '', '', 'Active', 1, '2023-05-21 08:00:34', 1, '2023-10-03 03:39:46'),
(84, '1', 'সত্যের সন্ধানে', 'KKML-F-0056', 10, 37, 2, 2, 0, 200, 100, 10, 16, 0, 215, '', '', 'Active', 1, '2023-05-21 08:01:33', 1, '2023-10-03 03:40:10'),
(85, '1', 'কোরআন আমার পথ প্রদর্শক', 'KKML-F-0057', 10, 37, 2, 2, 0, 120, 60, 10, 6, 0, 694, '', '', 'Active', 1, '2023-05-21 08:03:02', 1, '2023-10-03 03:40:42'),
(86, '1', 'কোরআনের আলোকে এবাদত', 'KKML-F-0058', 10, 37, 2, 2, 0, 100, 50, 10, 5, 0, 720, '', '', 'Active', 1, '2023-05-21 08:04:03', 1, '2023-10-03 03:41:07'),
(87, '1', 'হযরত ইমাম মাহদীর আবির্ভাবের নিদর্শন', 'KKML-F-0059', 10, 37, 2, 2, 0, 120, 60, 10, 5, 0, 51, '', '', 'Active', 1, '2023-05-21 08:05:04', 1, '2023-10-03 03:41:38'),
(88, '1', 'কেয়ামতের আলামত', 'KKML-F-0060', 10, 37, 2, 2, 0, 150, 75, 10, 14, 0, 1482, '', '', 'Active', 1, '2023-05-21 08:05:54', 1, '2023-10-03 03:42:15'),
(89, '1', 'আশাহীনদের জন্য আল্লাহর প্রতিশ্রুতি', 'KKML-F-0061', 10, 37, 2, 2, 0, 110, 50, 10, 12, 0, 499, '', '', 'Active', 1, '2023-05-21 08:07:13', 1, '2023-10-03 03:42:46'),
(90, '1', 'রাসূল মুহাম্মদ (স.)-এর মুযেজা', 'KKML-F-0062', 10, 37, 2, 2, 0, 100, 50, 10, 18, 0, 252, '', '', 'Active', 1, '2023-05-21 08:08:12', 1, '2023-10-03 03:43:17'),
(91, '1', 'কোরআনের বৈজ্ঞানিক রহস্য', 'KKML-F-0063', 10, 37, 2, 2, 0, 150, 75, 10, 19, 0, 140, '', '', 'Active', 1, '2023-05-21 08:09:34', 1, '2023-10-03 03:43:42'),
(92, '1', 'আল্লাহর অস্তিত্ব', 'KKML-F-0064', 10, 37, 2, 2, 0, 150, 75, 10, 13, 0, 192, '', '', 'Active', 1, '2023-05-21 08:10:21', 1, '2023-10-03 03:44:07'),
(93, '1', 'শান্তির সন্ধানে', 'KKML-F-0065', 10, 38, 2, 2, 0, 200, 100, 10, 13, 0, 105, '', '', 'Active', 1, '2023-05-21 08:12:10', 1, '2023-10-03 03:44:32'),
(94, '1', 'পথ চলার পাথেয়', 'KKML-F-0066', 10, 38, 2, 2, 0, 100, 50, 10, 7, 0, 8, '', '', 'Active', 1, '2023-05-21 08:13:11', 1, '2023-10-03 03:45:02'),
(95, '1', 'গৌরবের সেনাবাহিনী', 'KKML-F-0067', 10, 38, 2, 2, 0, 250, 150, 10, 14, 0, 2, '', '', 'Active', 1, '2023-05-21 08:13:59', 1, '2023-10-03 03:45:21'),
(96, '1', 'সামরিক ইতিহাসের ছয় তারকা', 'KKML-F-0068', 10, 38, 2, 2, 0, 400, 200, 10, 6, 0, 57, '', '', 'Active', 1, '2023-05-21 08:15:12', 1, '2023-10-03 03:45:48'),
(97, '1', 'ইসলামের পঞ্চস্তম্ভ', 'KKML-F-0069', 10, 39, 2, 2, 0, 150, 75, 10, 12, 0, 27, '', '', 'Active', 1, '2023-05-21 08:16:20', 1, '2023-10-03 03:46:12'),
(98, '1', 'কোরআন ও সুন্নাহর আলোকে করণীয় আমল ও তার ফযীলত', 'KKML-F-0070', 10, 40, 2, 2, 0, 200, 100, 10, 10, 0, 325, '', '', 'Active', 1, '2023-05-21 08:17:36', 1, '2023-10-03 03:46:48'),
(99, '1', 'কুরআন ও হাদীসের আলোকে করনীয় দো\'আ ও আমল', 'KKML-F-0071', 10, 40, 2, 2, 0, 280, 140, 10, 13, 0, 430, '', '', 'Active', 1, '2023-05-21 08:19:50', 1, '2023-10-03 03:47:15'),
(100, '1', 'পূর্ণাঙ্গ নামাজ শিক্ষা ও কতিপয় প্রয়োজনীয় দো\'আ', 'KKML-F-0072', 10, 40, 2, 2, 0, 260, 100, 10, 20, 0, 1388, '', '', 'Active', 1, '2023-05-21 08:22:13', 60, '2023-11-09 11:38:22'),
(101, '1', 'দু’আউল কুরআন বা কুরআনে শেখানো দু‘আ', 'KKML-F-0073', 10, 41, 2, 2, 0, 350, 175, 10, 6, 0, 161, '', '', 'Active', 1, '2023-05-21 08:24:11', 60, '2023-11-09 08:51:49'),
(102, '1', 'পবিত্র কুরআন ও সুন্নাহর আলোকে জ্বীন ও ইবলিস শয়তান এবং পার্থিব জীবন', 'KKML-F-0074', 10, 41, 2, 2, 0, 500, 200, 10, 14, 0, 253, '', '', 'Active', 1, '2023-05-21 08:26:00', 1, '2023-10-03 03:50:30'),
(103, '1', 'মাকছুদুল মো\'মেনীন বা বেহেশতের চাবি (বড় সাইজ)', 'KKML-F-0075', 10, 42, 2, 2, 0, 450, 150, 10, 26, 0, 1010, '', '', 'Active', 1, '2023-05-21 08:30:27', 1, '2023-10-03 03:50:59'),
(104, '1', 'মাকছুদুল মো\'মেনীন বা বেহেশতের চাবি (ছোট সাইজ)', 'KKML-F-0076', 10, 42, 2, 2, 0, 300, 100, 10, 0, 0, 228, '', '', 'Active', 1, '2023-05-21 08:31:13', 1, '2023-10-03 03:51:23'),
(105, '1', 'ইসলামের ঐতিহাসিক অবদান', 'KKML-F-0077', 10, 43, 2, 2, 0, 80, 40, 10, 6, 0, 144, '', '', 'Active', 1, '2023-05-21 08:32:26', 1, '2023-10-03 03:51:57'),
(106, '1', 'বেহেশতী জেওর - এগার খন্ড একত্রে', 'KKML-F-0078', 10, 44, 2, 2, 0, 700, 350, 10, 11, 0, 88, '', '', 'Active', 1, '2023-05-21 08:33:48', 1, '2023-10-03 03:52:29'),
(107, '1', 'মহিলাদের ওয়াজ - প্রথম থেকে সপ্তম খন্ড', 'KKML-F-0079', 10, 44, 2, 2, 0, 0, 0, 0, 0, 0, 2, '', '', 'Active', 1, '2023-05-21 08:35:04', 1, '2023-10-03 03:53:08'),
(108, '1', 'মহিলাদের ওয়াজ - প্রথম থেকে তৃতীয় খন্ড', 'KKML-F-0080', 10, 44, 2, 2, 0, 350, 175, 5, 0, 0, 8, '', '', 'Active', 1, '2023-05-21 08:36:56', 60, '2023-11-09 09:17:11'),
(109, '1', 'সহজ পদ্ধতিতে শুদ্ধভাবে কোরআন শিখুন', 'KKML-F-0081', 10, 44, 2, 2, 0, 200, 80, 10, 16, 0, 451, '', '', 'Active', 1, '2023-05-21 08:39:57', 1, '2023-10-03 03:54:06'),
(110, '1', 'কাসাসুল আম্বিয়া - প্রথম থেকে পঞ্চম খন্ড', 'KKML-F-0082', 10, 44, 2, 2, 0, 700, 350, 5, 10, 0, 90, '', '', 'Active', 1, '2023-05-21 08:42:56', 1, '2023-10-03 03:54:39'),
(111, '1', 'ইসলামের শাশ্বত পয়গাম, মূলঃ অনুবাদঃ আবু জাফর', 'KKML-F-0083', 10, 44, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 08:43:59', 1, '2023-08-28 04:59:54'),
(112, '1', 'কোরআন-হাদিসের আলোকে ইহকাল ও পরকাল', 'KKML-F-0084', 10, 45, 2, 2, 0, 600, 300, 10, 6, 0, 433, '', '', 'Active', 1, '2023-05-21 08:44:46', 60, '2023-11-09 11:00:22'),
(113, '1', 'কোরআন শরীফ বঙ্গানুবাদ ৩০ পারা একত্রে', 'KKML-F-0085', 10, 46, 2, 2, 0, 400, 250, 10, 16, 0, 91, '', '', 'Active', 1, '2023-05-21 08:45:58', 1, '2023-10-03 03:56:21'),
(114, '1', 'হাদিস মেশকাত মসাবিহ বঙ্গানুবাদ প্রথম খন্ড', 'KKML-F-0086', 10, 46, 2, 2, 0, NULL, 130, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 08:47:28', 1, '2023-08-28 07:03:47'),
(115, '1', 'মহাপুরুষ মোহাম্মদ (স.) তৎপ্রবর্তিত এসলাম ধর্ম', 'KKML-F-0087', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 08:50:09', 1, '2023-08-28 07:04:03'),
(116, '1', 'চারিজন ধর্মনেতা (চার খলিফার জীবনী)', 'KKML-F-0088', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 08:51:32', 1, '2023-08-28 07:04:14'),
(117, '1', 'এমাম হাসান ও হোসায়ন (জীবনী)', 'KKML-F-0089', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 08:52:31', 1, '2023-08-28 07:04:31'),
(118, '1', 'মহাপুরুষ এব্রাহিমের জীবন চরিত', 'KKML-F-0090', 10, 46, 2, 2, 0, 100, 50, 10, 16, 0, 161, '', '', 'Active', 1, '2023-05-21 08:54:05', 1, '2023-10-03 03:57:07'),
(119, '1', 'মহাপুরুষ মূসার জীবন চরিত', 'KKML-F-0091', 10, 46, 2, 2, 0, 100, 50, 10, 9, 0, 164, '', '', 'Active', 1, '2023-05-21 08:55:17', 60, '2023-11-09 09:20:45'),
(120, '1', 'মহাপুরুষ দাউদের জীবন চরিত', 'KKML-F-0092', 10, 46, 2, 2, 0, 50, 30, 10, 28, 0, 144, '', '', 'Active', 1, '2023-05-21 08:57:24', 1, '2023-10-03 03:58:03'),
(121, '1', 'হাফেজ (মহাকবি হাফিজের দিওয়ান-ই-হাফিজ বঙ্গানুবাদ)', 'KKML-F-0093', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 08:59:10', 1, '2023-08-28 07:05:46'),
(122, '1', 'তাপসমালা - তাজকেরাতুল আউলিয়া বঙ্গানুবাদ প্রথম ভাগ', 'KKML-F-0094', 10, 46, 2, 2, 0, 120, 60, 5, 10, 0, 75, '', '', 'Active', 1, '2023-05-21 09:00:30', 1, '2023-10-03 03:58:40'),
(123, '1', 'তাপসমালা - তাজকেরাতুল আউলিয়া বঙ্গানুবাদ দ্বিতীয় ভাগ', 'KKML-F-0095', 10, 46, 2, 2, 0, 200, 100, 10, 12, 0, 79, '', '', 'Active', 1, '2023-05-21 09:01:11', 1, '2023-10-03 03:59:08'),
(124, '1', 'তাপসমালা - তাজকেরাতুল আউলিয়া বঙ্গানুবাদ তৃতীয় ভাগ', 'KKML-F-0096', 10, 46, 2, 2, 0, 120, 60, 5, 11, 0, 75, '', '', 'Active', 1, '2023-05-21 09:02:24', 1, '2023-10-03 03:59:37'),
(125, '1', 'তাপসমালা - তাজকেরাতুল আউলিয়া বঙ্গানুবাদ চতুর্থ ভাগ', 'KKML-F-0097', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:03:04', 1, '2023-08-28 07:06:58'),
(126, '1', 'তাপসমালা - তাজকেরাতুল আউলিয়া বঙ্গানুবাদ পঞ্চম ভাগ', 'KKML-F-0098', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:03:57', 1, '2023-08-28 07:07:10'),
(127, '1', 'তাপসমালা - তাজকেরাতুল আউলিয়া বঙ্গানুবাদ ষষ্ঠ ভাগ', 'KKML-F-0099', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:04:56', 1, '2023-08-28 07:07:23'),
(128, '1', 'হিতোপাখ্যানমালা - প্রথম খন্ড', 'KKML-F-0100', 10, 46, 2, 2, 0, 120, 60, 5, 1, 0, 119, '', '', 'Active', 1, '2023-05-21 09:07:03', 1, '2023-10-03 04:00:45'),
(129, '1', 'হিতোপাখ্যানমালা - দ্বিতীয় খন্ড', 'KKML-F-0101', 10, 46, 2, 2, 0, 200, 100, 10, 0, 0, 55, '', '', 'Active', 1, '2023-05-21 09:07:46', 1, '2023-10-03 04:01:15'),
(130, '1', 'চারজন সাদ্ধী মুসলমান নারী', 'KKML-F-0102', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:20:28', 1, '2023-08-28 07:08:20'),
(131, '1', 'ধর্ম-সাধন নীতি', 'KKML-F-0103', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:22:50', 1, '2023-08-28 07:09:37'),
(132, '1', 'ধর্মবন্ধুর প্রতি কর্তব্য', 'KKML-F-0104', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:23:58', 1, '2023-08-28 07:09:50'),
(133, '1', 'নীতিমালা - প্রথম ভাগ', 'KKML-F-0105', 10, 46, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:24:38', 1, '2023-08-28 07:10:03'),
(134, '1', 'মৌলভী ভাই গিরিশ্চন্দ্র সেন-এর আত্মজীবন', 'KKML-F-0106', 10, 46, 2, 2, 0, 0, 0, 5, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:26:12', 1, '2023-09-16 10:24:06'),
(135, '1', 'মৌলভী ভাই গিরিশ্চন্দ্র সেন-এর জীবন এবং কর্ম', 'KKML-F-0107', 10, 46, 2, 2, 0, 100, 65, 10, 10, 0, 1150, '', '', 'Active', 1, '2023-05-21 09:26:57', 1, '2023-10-03 04:04:10'),
(136, '1', 'ব্রাহ্মময়ী চরিত', 'KKML-F-0108', 10, 46, 2, 2, 0, 50, 30, 10, 11, 0, 101, '', '', 'Active', 1, '2023-05-21 09:27:53', 1, '2023-10-03 04:04:39'),
(137, '1', 'ফৌজদারি কার্যবিধির ভাষ্য', 'KKML-F-0109', 11, 50, 2, 2, 0, 2600, 1040, 10, 30, 0, 560, '', '', 'Active', 1, '2023-05-21 09:29:39', 60, '2023-11-09 10:43:13'),
(138, '1', 'দণ্ডবিধির ভাষ্য', 'KKML-F-0110', 11, 50, 2, 2, 0, 2600, 1040, 10, 22, 0, 498, '', '', 'Active', 1, '2023-05-21 09:31:00', 60, '2023-11-09 10:46:01'),
(139, '1', 'সাক্ষ্য আইনের ভাষ্য', 'KKML-F-0111', 11, 50, 2, 2, 0, 1300, 520, 10, 19, 0, 421, '', '', 'Active', 1, '2023-05-21 09:31:55', 60, '2023-11-09 10:39:17'),
(140, '1', 'দেওয়ানী কার্যবিধির ভাষ্য', 'KKML-F-0112', 11, 50, 2, 2, 0, 2600, 1040, 10, 26, 0, 347, '', '', 'Active', 1, '2023-05-21 09:33:54', 60, '2023-11-11 03:51:00'),
(141, '1', 'হিন্দু আইনের ভাষ্য (পূর্নাঙ্গ বই)', 'KKML-F-0113', 11, 50, 2, 2, 0, 1600, 640, 10, 50, 0, 100, '', '', 'Active', 1, '2023-05-21 09:35:20', 60, '2023-11-09 10:48:00'),
(142, '1', 'হিন্দু আইনে যৌথ সম্পত্তি ও উহার হস্তান্তর', 'KKML-F-0114', 11, 50, 2, 2, 0, 600, 240, 10, 28, 0, 132, '', '', 'Active', 1, '2023-05-21 09:36:34', 60, '2023-11-09 10:38:51'),
(143, '1', 'হিন্দু আইনে বিবাহ, দত্তক, অভিভাবক ও ভরণপোষণ', 'KKML-F-0115', 11, 50, 2, 2, 0, 700, 280, 10, 17, 0, 80, '', '', 'Active', 1, '2023-05-21 09:39:26', 60, '2023-11-09 10:37:50'),
(144, '1', 'হিন্দু আইনে উত্তরাধিকার', 'KKML-F-0116', 11, 50, 2, 2, 0, 500, 200, 10, 11, 0, 101, '', '', 'Active', 1, '2023-05-21 09:40:43', 60, '2023-11-09 10:38:17'),
(145, '1', 'চুক্তি আইনের ভাষ্য', 'KKML-F-0117', 11, 50, 2, 2, 0, 1000, 400, 10, 38, 0, 99, '', '', 'Active', 1, '2023-05-21 09:44:36', 1, '2023-10-03 04:12:54'),
(146, '1', 'সুনির্দিষ্ট প্রতিকার আইনের ভাষ্য', 'KKML-F-0118', 11, 50, 2, 2, 0, 550, 220, 10, 17, 0, 338, '', '', 'Active', 1, '2023-05-21 09:45:48', 60, '2023-11-09 10:36:12'),
(147, '1', 'মুসলিম পরিবার আইনসমূহের ভাষ্য', 'KKML-F-0119', 11, 50, 2, 2, 0, 500, 200, 10, 37, 0, 228, '', '', 'Active', 1, '2023-05-21 09:47:36', 60, '2023-11-09 10:48:20'),
(148, '1', 'মুসলিম আইনের ভাষ্য', 'KKML-F-0120', 11, 50, 2, 2, 0, 1000, 400, 10, 24, 0, 119, '', '', 'Active', 1, '2023-05-21 09:48:48', 60, '2023-11-09 10:41:39'),
(149, '1', 'ইসলামী আইনের ভাষ্য', 'KKML-F-0121', 11, 50, 2, 2, 0, 1200, 480, 10, 18, 0, 145, '', '', 'Active', 1, '2023-05-21 09:50:00', 60, '2023-11-09 10:31:14'),
(150, '1', 'নারী ও শিশু নির্যাতন আইনের ভাষ্য', 'KKML-F-0122', 11, 50, 2, 2, 0, 400, 160, 10, 10, 0, 98, '', '', 'Active', 1, '2023-05-21 09:51:17', 60, '2023-11-09 10:32:40'),
(151, '1', 'তামাদি আইনের ভাষ্য', 'KKML-F-0123', 11, 50, 2, 2, 0, 400, 160, 10, 23, 0, 257, '', '', 'Active', 1, '2023-05-21 09:52:35', 60, '2023-11-09 10:35:41'),
(152, '1', 'সরকারি পাওনা আদায় আইনের ভাষ্য', 'KKML-F-0124', 11, 50, 2, 2, 0, 325, 130, 10, 22, 0, 192, '', '', 'Active', 1, '2023-05-21 09:53:46', 60, '2023-11-09 10:31:46'),
(153, '1', 'সম্পত্তি হস্তান্তর আইনের ভাষ্য', 'KKML-F-0125', 11, 50, 2, 2, 0, 750, 300, 10, 29, 0, 160, '', '', 'Active', 1, '2023-05-21 09:55:24', 60, '2023-11-09 10:47:44'),
(154, '1', 'ভূমি আইনের ভাষ্য', 'KKML-F-0126', 11, 50, 2, 2, 0, 1500, 600, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 09:57:18', 1, '2023-10-03 04:17:39'),
(155, '1', 'রেজিস্ট্রেশন আইনের ভাষ্য', 'KKML-F-0127', 11, 50, 2, 2, 0, 600, 240, 10, 12, 0, 0, '', '', 'Active', 1, '2023-05-21 09:59:06', 1, '2023-10-03 04:18:19'),
(156, '1', 'চিকিৎসা আইনবিদ্যা ও বিষবিদ্যা', 'KKML-F-0128', 11, 50, 2, 2, 0, 700, 280, 10, 33, 0, 76, '', '', 'Active', 1, '2023-05-21 10:01:11', 60, '2023-11-09 10:44:59'),
(157, '1', 'ফারায়েয আইন', 'KKML-F-0129', 11, 50, 2, 2, 0, 450, 180, 10, 34, 0, 170, '', '', 'Active', 1, '2023-05-21 10:02:16', 60, '2023-11-09 10:38:33'),
(158, '1', 'বাংলাদেশ আইনের ভাষ্য', 'KKML-F-0130', 11, 50, 2, 2, 0, 0, 900, 10, 27, 0, 243, '', '', 'Active', 1, '2023-05-21 10:03:24', 60, '2023-11-09 10:34:58'),
(159, '1', 'জবানবন্দী ও জেরার আইনের ভাষ্য', 'KKML-F-0131', 11, 50, 2, 2, 0, 600, 240, 10, 26, 0, 59, '', '', 'Active', 1, '2023-05-21 10:04:51', 60, '2023-11-09 10:47:06'),
(160, '1', 'খুনের আইনের ভাষ্য', 'KKML-F-0132', 11, 50, 2, 2, 0, 700, 280, 10, 26, 0, 261, '', '', 'Active', 1, '2023-05-21 10:05:46', 60, '2023-11-09 10:47:19'),
(161, '1', 'বাণিজ্যিক আইনের ভাষ্য', 'KKML-F-0133', 11, 50, 2, 2, 0, 1000, 400, 10, 12, 0, 85, '', '', 'Active', 1, '2023-05-21 10:08:00', 60, '2023-11-09 10:46:46'),
(162, '1', 'রায় লেখার কৌশল', 'KKML-F-0134', 11, 50, 2, 2, 0, 600, 240, 10, 27, 0, 237, '', '', 'Active', 1, '2023-05-21 10:09:18', 1, '2023-10-03 04:22:54'),
(163, '1', 'আন্তর্জাতিক আইনের ভাষ্য', 'KKML-F-0135', 11, 50, 2, 2, 0, 780, 312, 10, 27, 0, 117, '', '', 'Active', 1, '2023-05-21 10:10:30', 60, '2023-11-09 10:40:00'),
(164, '1', 'আইনবিদ্যা', 'KKML-F-0136', 11, 50, 2, 2, 0, 350, 140, 10, 18, 0, 277, '', '', 'Active', 1, '2023-05-21 10:12:22', 1, '2023-10-03 05:00:21'),
(165, '1', 'অপরাধ বিদ্যা', 'KKML-F-0137', 11, 50, 2, 2, 0, 650, 260, 10, 15, 0, 67, '', '', 'Active', 1, '2023-05-21 10:14:52', 1, '2023-10-03 05:04:18'),
(166, '1', 'বাংলাদেশ পুলিশ হ্যান্ডবুক', 'KKML-F-0138', 11, 50, 2, 2, 0, 2500, 725, 10, 189, 0, 745, '', '', 'Active', 1, '2023-05-21 10:15:34', 60, '2023-11-09 11:21:05'),
(167, '1', 'মাইনর অ্যাক্টস (নতুন সংস্করণ)', 'KKML-F-0139', 11, 50, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 10:16:43', 1, '2023-09-04 12:01:07'),
(168, '1', 'মেজর অ্যাক্টস', 'KKML-F-0140', 11, 50, 2, 2, 0, 700, 280, 10, 0, 0, 58, '', '', 'Active', 1, '2023-05-21 10:18:16', 1, '2023-10-03 05:05:57'),
(169, '1', 'পি. আর. বি. (১ম খণ্ড)', 'KKML-F-0141', 11, 50, 2, 2, 0, 750, 300, 10, 38, 0, 400, '', '', 'Active', 1, '2023-05-21 10:27:13', 60, '2023-11-09 10:41:13'),
(170, '1', 'পি. আর. বি. (২য় খণ্ড)', 'KKML-F-0142', 11, 50, 2, 2, 0, 750, 300, 10, 37, 0, 458, '', '', 'Active', 1, '2023-05-21 10:27:45', 60, '2023-11-09 10:40:59'),
(171, '1', 'আইন বিষয়ক অভিধান ল\' ডিকশনারী -গাজী শামছুর রহমান', 'KKML-F-0143', 11, 50, 2, 2, 0, 500, 200, 10, 14, 0, 160, '', '', 'Active', 1, '2023-05-21 10:29:05', 60, '2023-11-05 07:03:22'),
(172, '1', 'স্ট্যাম্প আইনের ভাষ্য', 'KKML-F-0144', 11, 50, 2, 2, 0, 300, 120, 10, 21, 0, 201, '', '', 'Active', 1, '2023-05-21 10:29:51', 1, '2023-10-03 06:23:00'),
(173, '1', 'আইন দর্শনের ভাষ্য', 'KKML-F-0145', 11, 50, 2, 2, 0, 200, 80, 10, 9, 0, 146, '', '', 'Active', 1, '2023-05-21 10:30:57', 60, '2023-11-05 07:03:46'),
(174, '1', 'ট্রাস্ট আইনের ভাষ্য', 'KKML-F-0146', 11, 50, 2, 2, 0, 250, 100, 10, 19, 0, 99, '', '', 'Active', 1, '2023-05-21 10:32:15', 60, '2023-11-05 07:04:11'),
(175, '1', 'দলিলের মডেল ও আইন', 'KKML-F-0147', 11, 50, 2, 2, 0, 800, 320, 10, 19, 0, 51, '', '', 'Active', 1, '2023-05-21 10:36:49', 1, '2023-10-03 06:24:35'),
(176, '1', 'ওয়াকফ আইনের ভাষ্য', 'KKML-F-0148', 11, 50, 2, 2, 0, 250, 100, 10, 23, 0, 105, '', '', 'Active', 1, '2023-05-21 10:37:38', 60, '2023-11-09 10:33:33'),
(177, '1', 'প্রশাসনিক আইনের ভাষ্য', 'KKML-F-0149', 11, 50, 2, 2, 0, 550, 220, 10, 17, 0, 435, '', '', 'Active', 1, '2023-05-21 10:39:02', 60, '2023-11-09 10:32:34'),
(178, '1', 'কোম্পানি আইনের ভাষ্য', 'KKML-F-0150', 11, 50, 2, 2, 0, 1000, 400, 10, 14, 0, 82, '', '', 'Active', 1, '2023-05-21 10:40:00', 60, '2023-11-05 07:05:08'),
(179, '1', 'শুল্ক আইনের ভাষ্য', 'KKML-F-0151', 11, 50, 2, 2, 0, 700, 280, 10, 0, 0, 76, '', '', 'Active', 1, '2023-05-21 10:40:58', 1, '2023-10-03 06:26:33'),
(180, '1', 'শ্রম ও শিল্প আইনের ভাষ্য', 'KKML-F-0152', 11, 50, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 10:41:54', 1, '2023-09-04 03:33:16'),
(181, '1', 'অশ্লীলতা', 'KKML-F-0153', 11, 50, 2, 2, 0, 200, 40, 10, 41, 0, 0, '', '', 'Active', 1, '2023-05-21 10:42:30', 1, '2023-10-03 06:27:12'),
(182, '1', 'ঐতিহাসিক মামলার বিচার', 'KKML-F-0154', 11, 50, 2, 2, 0, 30, 12, 10, 41, 0, 87, '', '', 'Active', 1, '2023-05-21 10:44:16', 60, '2023-11-09 11:42:10'),
(183, '1', 'মানহানি', 'KKML-F-0155', 11, 50, 2, 2, 0, 200, 50, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 10:46:22', 1, '2023-10-03 06:30:28'),
(184, '1', 'রাষ্ট্রদ্রোহিতা', 'KKML-F-0156', 11, 50, 2, 2, 0, 200, 50, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 10:47:14', 1, '2023-10-03 06:30:54'),
(185, '1', '\'ট্রপিক অব ক্যান্সার\' ঐতিহাসিক গ্রন্থের মামলা', 'KKML-F-0157', 11, 50, 2, 2, 0, 25, 10, 10, 0, 0, 150, '', '', 'Active', 1, '2023-05-21 10:49:08', 60, '2023-11-09 11:42:26'),
(186, '1', 'পতিতার আত্মকথা এবং একটি ঐতিহাসিক মামলা', 'KKML-F-0158', 11, 50, 2, 2, 0, 25, 10, 10, 0, 0, 200, '', '', 'Active', 1, '2023-05-21 10:50:30', 60, '2023-11-09 11:40:36'),
(187, '1', 'রুচি বিকার কবিতা এবং মানহানির মামলা', 'KKML-F-0159', 11, 50, 2, 2, 0, 0, 0, 10, 0, 0, 100, '', '', 'Active', 1, '2023-05-21 10:52:15', 1, '2023-10-03 06:32:01'),
(188, '1', 'ঐতিহাসিক মামলার সূচনা ও সমাপ্তি - ১ম পর্ব', 'KKML-F-0160', 11, 50, 2, 2, 0, 25, 10, 10, 0, 0, 100, '', '', 'Active', 1, '2023-05-21 10:53:58', 1, '2023-10-03 06:33:31'),
(189, '1', 'ঐতিহাসিক মামলার সূচনা ও সমাপ্তি - ২য় পর্ব', 'KKML-F-0161', 11, 50, 2, 2, 0, 40, 16, 10, 0, 0, 167, '', '', 'Active', 1, '2023-05-21 10:54:40', 60, '2023-11-09 11:41:25'),
(190, '1', 'লেডী চ্যাটার্লির লাভার নিয়ে মামলা', 'KKML-F-0162', 11, 50, 2, 2, 0, 40, 16, 10, 0, 0, 280, '', '', 'Active', 1, '2023-05-21 10:56:20', 60, '2023-11-09 11:41:41'),
(191, '1', 'আইনের ফাঁকে', 'KKML-F-0163', 11, 50, 2, 2, 0, 200, 80, 10, 29, 0, 313, '', '', 'Active', 1, '2023-05-21 10:58:18', 1, '2023-10-03 06:36:35'),
(192, '1', 'রাহেলার মামলা', 'KKML-F-0164', 11, 50, 2, 2, 0, 200, 80, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 10:59:37', 1, '2023-10-03 06:38:39'),
(193, '1', 'পণ্য বিক্রয় আইনের ভাষ্য', 'KKML-F-0165', 11, 50, 2, 2, 0, 0, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:07:12', 1, '2023-10-03 06:39:44'),
(194, '1', 'পারিবারিক আদালত আইন', 'KKML-F-0166', 11, 50, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:07:47', 1, '2023-09-26 07:31:05'),
(195, '1', 'কোর্ট ফী ও স্যুট ভ্যালুয়েশন', 'KKML-F-0167', 11, 50, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:09:24', 1, '2023-08-28 09:53:57'),
(196, '1', 'আরজি জবাবের আইন ও মডেল', 'KKML-F-0168', 11, 50, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:10:24', 1, '2023-09-26 07:31:24'),
(197, '1', 'সাংবিধানিক আইনের ভাষ্য', 'KKML-F-0169', 11, 50, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:11:34', 1, '2023-09-26 07:31:46'),
(198, '1', 'অংশীদারী আইনের ভাষ্য', 'KKML-F-0170', 11, 50, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:16:13', 1, '2023-08-28 09:54:52'),
(199, '1', 'পিআরবি (PRB) ১ম খন্ড', 'KKML-F-0171', 11, 51, 2, 2, 0, 1300, 520, 10, 12, 0, 1000, '', '', 'Active', 1, '2023-05-21 11:19:00', 1, '2024-01-06 09:30:18'),
(200, '1', 'পিআরবি (PRB) ২য় খন্ড', 'KKML-F-0172', 11, 51, 2, 2, 0, 1300, 520, 10, 5, 0, 426, '', '', 'Active', 1, '2023-05-21 11:19:30', 60, '2023-11-09 10:48:58'),
(201, '1', 'পিআরবি (PRB) ৩য় খন্ড', 'KKML-F-0173', 11, 51, 2, 2, 0, 1300, 520, 10, 11, 0, 483, '', '', 'Active', 1, '2023-05-21 11:20:00', 60, '2023-11-09 10:49:13'),
(202, '1', 'সুনির্দিষ্ট প্রতিকার আইন', 'KKML-F-0174', 11, 52, 2, 2, 0, 500, 200, 10, 17, 0, 157, '', '', 'Active', 1, '2023-05-21 11:21:48', 1, '2023-10-03 07:05:42'),
(203, '1', 'ফৌজদারী আদালতে মামলা পরিচালনা', 'KKML-F-0175', 11, 52, 2, 2, 0, 700, 280, 10, 30, 0, 344, '', '', 'Active', 1, '2023-05-21 11:23:34', 60, '2023-11-09 11:19:01'),
(204, '1', 'জামিন আইন', 'KKML-F-0176', 11, 52, 2, 2, 0, 200, 80, 0, 0, 0, 105, '', '', 'Active', 1, '2023-05-21 11:25:24', 60, '2023-11-09 11:27:37'),
(205, '1', 'এজাহার, তদন্ত, তল্লাসি ও গ্রেফতার', 'KKML-F-0177', 11, 52, 2, 2, 0, 300, 120, 10, 36, 0, 190, '', '', 'Active', 1, '2023-05-21 11:30:18', 60, '2023-11-09 11:16:47'),
(206, '1', 'আইন বিষয়ক অভিধান ল\' ডিকশনারী  - ছিদ্দিকুর রহমান মিয়া', 'KKML-F-0178', 11, 52, 2, 2, 0, 350, 140, 10, 14, 0, 20, '', '', 'Active', 1, '2023-05-21 11:32:19', 60, '2023-11-05 07:10:58'),
(207, '1', 'জবানবন্দী ও জেরার নিয়ম-কানুন', 'KKML-F-0179', 11, 52, 2, 2, 0, 450, 180, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:39:13', 1, '2023-09-16 10:24:06'),
(208, '1', 'খুনের মামলার নিয়ম-কানুন', 'KKML-F-0180', 11, 52, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-21 11:40:32', 1, '2023-08-28 10:05:14'),
(209, '1', 'খুনের মামলায় উচ্চ আদালতের সিদ্ধান্তসমূহ', 'KKML-F-0181', 11, 52, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 04:30:27', 1, '2023-08-28 10:05:31'),
(210, '1', 'রেজিস্ট্রেশন আইন ও কার্যপদ্ধতি', 'KKML-F-0182', 11, 52, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 04:33:49', 1, '2023-08-28 10:05:54'),
(211, '1', 'অস্ত্র ও বিস্ফোরক বিষয়ক আইন', 'KKML-F-0183', 11, 52, 2, 2, 0, 500, 200, 10, 14, 0, 330, '', '', 'Active', 1, '2023-05-22 04:33:49', 1, '2023-10-03 07:14:23'),
(212, '1', 'অপরাধ ও কার্যক্রম', 'KKML-F-0184', 11, 52, 2, 2, 0, 1000, 400, 10, 5, 0, 218, '', '', 'Active', 1, '2023-05-22 04:35:56', 1, '2023-10-03 07:15:15'),
(213, '1', 'দেওয়ানী ও কার্যবিধি আইন', 'KKML-F-0185', 11, 52, 2, 2, 0, 2000, 800, 10, 0, 0, 452, '', '', 'Active', 1, '2023-05-22 04:36:50', 60, '2023-11-09 11:20:24'),
(214, '1', 'কোর্ট ফী ও স্যুট ভ্যালুয়েশন বিষয়ক আইন', 'KKML-F-0186', 11, 52, 2, 2, 0, NULL, 450, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 04:38:04', 1, '2023-08-28 10:08:52'),
(215, '1', 'দণ্ডবিধি', 'KKML-F-0187', 11, 53, 2, 2, 0, 300, 120, 10, 2, 0, 0, '', '', 'Active', 1, '2023-05-22 04:38:04', 1, '2023-10-03 07:37:25'),
(216, '1', 'ফৌজদারি কার্যবিধি', 'KKML-F-0188', 11, 53, 2, 2, 0, 1125, 450, 10, 0, 0, 25, '', '', 'Active', 1, '2023-05-22 04:40:12', 60, '2023-11-05 07:13:02'),
(218, '1', 'পুলিশ পরীক্ষার ১০০০ প্রশ্নোত্তর', 'KKML-F-0190', 11, 53, 2, 2, 0, 2625, 1050, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 04:43:04', 1, '2023-10-03 07:40:23'),
(219, '1', 'কনস্টেবল থেকে এ. এস. আই.পরীক্ষা', 'KKML-F-0191', 11, 53, 2, 2, 0, 400, 160, 10, 7, 0, 0, '', '', 'Active', 1, '2023-05-22 04:45:26', 60, '2023-11-05 07:14:34'),
(220, '1', 'এ. এস. আই. থেকে এস. আই. পরীক্ষা', 'KKML-F-0192', 11, 53, 2, 2, 0, 400, 160, 10, 14, 0, 18, '', '', 'Active', 1, '2023-05-22 04:46:38', 60, '2023-11-09 11:27:13'),
(221, '1', '৫০ মাইনর অ্যাক্টস', 'KKML-F-0193', 11, 53, 2, 2, 0, 2000, 800, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 04:48:11', 1, '2023-10-03 07:42:16'),
(222, '1', 'বাংলাদেশ শ্রম ও শিল্প আইন', 'KKML-F-0194', 11, 53, 2, 2, 0, 1000, 400, 10, 27, 0, 89, '', '', 'Active', 1, '2023-05-22 04:49:28', 60, '2023-11-09 11:13:20'),
(223, '1', 'দেউলিয়া বিষয়ক আইন ও বিধিমালা', 'KKML-F-0195', 11, 53, 2, 2, 0, 250, 100, 10, 7, 0, 226, '', '', 'Active', 1, '2023-05-22 04:51:11', 60, '2023-11-09 11:06:09'),
(224, '1', 'সালিশ আইন', 'KKML-F-0196', 11, 53, 2, 2, 0, 200, 80, 10, 13, 0, 391, '', '', 'Active', 1, '2023-05-22 04:52:46', 60, '2023-11-09 11:11:32'),
(225, '1', 'ক্রাইম অ্যাণ্ড পানিশমেন্ট', 'KKML-F-0197', 11, 53, 2, 2, 0, 500, 200, 10, 16, 0, 326, '', '', 'Active', 1, '2023-05-22 04:53:55', 1, '2023-10-03 07:44:19'),
(226, '1', 'দুর্নীতি বিষয়ক আইন ও বিধিমালা', 'KKML-F-0198', 11, 53, 2, 2, 0, 0, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 04:55:12', 1, '2023-10-03 07:44:49'),
(227, '1', 'The Women\'s Law', 'KKML-F-0199', 11, 53, 2, 2, 0, 1000, 400, 10, 12, 0, 272, '', '', 'Active', 1, '2023-05-22 04:56:10', 1, '2023-10-03 07:45:15'),
(228, '1', 'সড়ক পরিবহন আইন', 'KKML-F-0200', 11, 53, 2, 2, 0, 450, 180, 10, 35, 0, 145, '', '', 'Active', 1, '2023-05-22 04:56:58', 1, '2023-10-03 07:45:56'),
(229, '1', 'মাদকদ্রব্য নিয়ন্ত্রণ আইন', 'KKML-F-0201', 11, 53, 2, 2, 0, 450, 180, 10, 22, 0, 87, '', '', 'Active', 1, '2023-05-22 05:53:29', 60, '2023-11-09 11:09:05'),
(231, '1', 'অস্ত্র ও বিস্ফোরক বিষয়ক আইন - মুহাম্মদ সাইফুল আলম', 'KKML-F-0202', 11, 53, 2, 2, 0, NULL, 650, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 05:55:11', 1, '2023-08-28 11:05:25'),
(232, '1', 'ফৌজদারি কার্যবিধি বাংলা-ইংরেজি', 'KKML-F-0203', 11, 53, 2, 2, 0, 0, 0, 0, 15, 0, 25, '', '', 'Active', 1, '2023-05-22 05:55:11', 60, '2023-11-05 07:17:11'),
(233, '1', 'দণ্ডবিধি বাংলা-ইংরেজি', 'KKML-F-0204', 11, 53, 2, 2, 0, 0, 0, 10, 2, 0, 0, '', '', 'Active', 1, '2023-05-22 05:57:13', 1, '2023-10-03 07:48:00'),
(234, '1', 'সাক্ষ্য আইন বাংলা-ইংরেজি', 'KKML-F-0205', 11, 53, 2, 2, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 05:59:09', 1, '2023-08-28 11:07:19'),
(235, '1', 'দেওয়ানী কার্যবিধি বাংলা-ইংরেজি', 'KKML-F-0206', 11, 53, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 05:59:09', 1, '2023-09-02 10:13:42'),
(236, '1', 'মুসলমানী আইন', 'KKML-F-0207', 11, 54, 2, 2, 0, 350, 140, 10, 10, 0, 140, '', '', 'Active', 1, '2023-05-22 06:01:13', 1, '2023-10-03 07:49:00'),
(237, '1', 'বঙ্গবন্ধু হত্যা মামলা', 'KKML-F-0208', 11, 55, 2, 2, 0, 1200, 600, 20, 9, 0, 14, '', '', 'Active', 1, '2023-05-22 06:02:35', 1, '2023-10-03 07:51:33'),
(238, '1', 'পতিতা আইন', 'KKML-F-0209', 11, 55, 2, 2, 0, 400, 160, 10, 50, 0, 6, '', '', 'Active', 1, '2023-05-22 06:04:03', 1, '2023-10-03 07:51:55'),
(240, '1', 'মেডিক্যাল আইনবিজ্ঞান', 'KKML-F-0210', 11, 56, 2, 2, 0, 300, 120, 10, 29, 0, 135, '', '', 'Active', 1, '2023-05-22 06:05:02', 60, '2023-11-09 11:04:24'),
(242, '1', 'ভূমি জরিপ পদ্ধতি ও টেকনিক্যাল রুলস', 'KKML-F-0211', 11, 57, 2, 2, 0, 250, 100, 10, 66, 0, 69, '', '', 'Active', 1, '2023-05-22 06:07:09', 1, '2023-10-03 07:53:37'),
(243, '1', 'জমা-জমি রক্ষনাবেক্ষন পদ্ধতি', 'KKML-F-0212', 11, 57, 2, 2, 0, 150, 60, 10, 26, 0, 346, '', '', 'Active', 1, '2023-05-22 06:08:29', 1, '2023-10-03 07:54:50'),
(244, '1', 'ভূমি জরিপ ও আমিনশিপ', 'KKML-F-0213', 11, 58, 2, 2, 0, 250, 100, 10, 19, 0, 137, '', '', 'Active', 1, '2023-05-22 06:11:47', 60, '2023-11-09 11:08:49'),
(245, '1', 'পুলিশ রেগুলেশনস, বেঙ্গল', 'KKML-F-0214', 11, 59, 2, 2, 0, 800, 320, 10, 3, 0, 5, '', '', 'Active', 1, '2023-05-22 06:11:47', 60, '2023-11-09 11:14:42'),
(246, '1', 'পি.আর.বি. সূচি', 'KKML-F-0215', 11, 59, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:14:09', 1, '2023-09-04 05:30:10'),
(247, '1', 'সড়ক দুর্ঘটনা', 'KKML-F-0216', 11, 59, 2, 2, 0, 80, 32, 10, 0, 0, 295, '', '', 'Active', 1, '2023-05-22 06:15:12', 60, '2023-11-05 07:18:47'),
(248, '1', 'পুলিশ আইন সারগ্রন্থ', 'KKML-F-0217', 11, 60, 2, 2, 0, 0, 1600, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:18:48', 1, '2023-09-02 11:00:50'),
(249, '1', 'বাংলাদেশ পুলিশ উত্তরাধিকার ও ব্যবস্থাপনা', 'KKML-F-0218', 11, 60, 2, 2, 0, 500, 200, 10, 24, 0, 57, '', '', 'Active', 1, '2023-05-22 06:20:00', 1, '2023-10-03 07:58:09'),
(250, '1', 'পুলিশ আইন সহায়িকা', 'KKML-F-0219', 11, 60, 2, 2, 0, 0, 780, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:21:04', 1, '2023-09-02 11:01:24'),
(252, '1', 'পুলিশ একাডেমি সারদা ও ৭১-এর প্রতিরোধ যুদ্ধের ইতিহাস', 'KKML-F-0220', 11, 60, 2, 2, 0, 1000, 400, 10, 2, 0, 0, '', '', 'Active', 1, '2023-05-22 06:22:33', 1, '2023-10-03 07:59:25'),
(255, '1', 'বাংলাদেশ পুলিশ লেখক অভিধান', 'KKML-F-0221', 11, 60, 2, 2, 0, 300, 120, 10, 2, 0, 153, '', '', 'Active', 1, '2023-05-22 06:24:12', 60, '2023-11-09 11:09:30'),
(258, '1', 'নামিবিয়ার স্বাধীনতায় আমরা', 'KKML-F-0222', 11, 60, 2, 2, 0, 100, 40, 10, 24, 0, 79, '', '', 'Active', 1, '2023-05-22 06:26:10', 1, '2023-10-03 08:01:17'),
(260, '1', 'ইতিহাস ও ঐতিহ্য', 'KKML-F-0223', 11, 60, 2, 2, 0, 0, 325, 10, 14, 0, 55, '', '', 'Active', 1, '2023-05-22 06:27:27', 1, '2023-10-03 08:01:50'),
(261, '1', 'পুণ্যভূমি কাবার পথে', 'KKML-F-0224', 11, 60, 2, 2, 0, 150, 60, 10, 33, 0, 465, '', '', 'Active', 1, '2023-05-22 06:28:19', 1, '2023-10-03 08:02:16'),
(262, '1', 'ডাক-দিস্তান, ধাঁধা ও হাস্তুর', 'KKML-F-0225', 11, 60, 2, 2, 0, 150, 60, 10, 4, 0, 1, '', '', 'Active', 1, '2023-05-22 06:29:58', 60, '2023-11-09 08:42:59'),
(263, '1', 'চট্টগ্রামী বাংলার শব্দ সম্ভার', 'KKML-F-0226', 11, 60, 2, 2, 0, 250, 100, 10, 19, 0, 222, '', '', 'Active', 1, '2023-05-22 06:31:21', 1, '2023-10-03 13:29:03'),
(264, '1', 'চট্টগ্রাম বিচিত্রা', 'KKML-F-0227', 11, 60, 2, 2, 0, 150, 60, 10, 9, 0, 164, '', '', 'Active', 1, '2023-05-22 06:32:41', 1, '2023-10-03 13:29:26'),
(267, '1', 'পুলিশ পদোন্নতি গাইড', 'KKML-F-0228', 11, 61, 2, 2, 0, 0, 1100, 0, 0, 0, 34, '', '', 'Active', 1, '2023-05-22 06:34:13', 60, '2023-11-09 11:15:25'),
(268, '1', 'স্থাবর সম্পত্তি অধিগ্রহণ এবং হুকুম দখল ম্যানুয়াল', 'KKML-F-0229', 11, 62, 2, 2, 0, 350, 140, 10, 21, 0, 330, '', '', 'Active', 1, '2023-05-22 06:37:20', 1, '2023-10-03 13:30:13'),
(269, '1', 'ক্রিমিনলজী', 'KKML-F-0230', 11, 63, 2, 2, 0, 250, 100, 10, 13, 0, 58, '', '', 'Active', 1, '2023-05-22 06:38:27', 1, '2023-10-03 13:30:41'),
(270, '1', 'পুলিশের পেশাদারী কার্জপদ্ধতি ও সহায়ক আইন সার সংক্ষেপ', 'KKML-F-0231', 11, 64, 2, 2, 0, 1500, 600, 10, 7, 0, 416, '', '', 'Active', 1, '2023-05-22 06:40:52', 1, '2023-10-03 13:32:13'),
(274, '1', 'জেরার কলাকৌশল', 'KKML-F-0233', 11, 65, 2, 2, 0, 2000, 800, 10, 31, 0, 190, '', '', 'Active', 1, '2023-05-22 06:44:22', 60, '2023-11-09 11:17:06'),
(275, '1', 'জুরিসপ্রুডেন্স বা আইনবিজ্ঞান', 'KKML-F-0234', 11, 66, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:49:21', 1, '2023-09-02 11:23:18'),
(276, '1', 'চুক্তি আইন ও টর্ট আইন', 'KKML-F-0235', 11, 66, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:50:09', 1, '2023-09-02 11:22:54'),
(280, '1', 'মুসলিম আইন', 'KKML-F-0236', 11, 66, 2, 2, 0, 350, 140, 10, 0, 0, 170, '', '', 'Active', 1, '2023-05-22 06:51:03', 1, '2023-10-03 07:50:31'),
(281, '1', 'ইকুইটি, ট্রাস্ট, সুনির্দিষ্ট প্রতিকার ও হিন্দু আইন', 'KKML-F-0237', 11, 66, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:52:20', 1, '2023-09-02 11:24:24'),
(283, '1', 'সাংবিধানিক আইন', 'KKML-F-0238', 11, 66, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:53:29', 1, '2023-09-02 11:24:49'),
(284, '1', 'শ্রম আইন', 'KKML-F-0239', 11, 66, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:54:27', 1, '2023-09-02 11:25:08'),
(285, '1', 'রাজস্ব আইন', 'KKML-F-0240', 11, 66, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 06:55:43', 1, '2023-09-02 11:25:24'),
(288, '1', 'এলএল-বি প্রিলিমিনারী সাজেশনস ', 'KKML-F-0240', 11, 67, 2, 2, 0, 3000, 1500, 10, 5, 0, 143, '', '', 'Active', 1, '2023-05-22 07:11:12', 60, '2023-11-09 11:05:07'),
(289, '1', 'সম্পত্তি হস্তান্তর ও বুদ্ধিবৃত্তিক সমত্তি আইন', 'KKML-F-0241', 11, 67, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:16:12', 1, '2023-09-26 07:33:55'),
(290, '1', 'দেওয়ানী কার্যবিধি ও তামদি আইন', 'KKML-F-0242', 11, 67, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:17:18', 1, '2023-09-02 11:30:11'),
(291, '1', 'অপরাধ ও ফৌজদারী কার্যবিধি', 'KKML-F-0243', 11, 67, 2, 2, 0, 350, 140, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:19:19', 1, '2023-09-16 10:24:06'),
(292, '1', 'সাক্ষ্য আইন', 'KKML-F-0189', 11, 53, 2, 2, 0, 80, 32, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:19:51', 1, '2023-09-16 10:24:06'),
(293, '1', 'আন্তর্জাতিক আইন', 'KKML-F-0244', 11, 67, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:20:33', 1, '2023-09-26 07:34:18'),
(294, '1', 'কোম্পানি আইন ও বাংলাদেশের বাণিজ্যিক আইন', 'KKML-F-0245', 11, 67, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:21:12', 1, '2023-09-02 11:31:00'),
(295, '1', 'ভূমি আইন, রেজিস্ট্রেশন আইন এবং সরকারি দাবি আদায় আইন', 'KKML-F-0246', 11, 67, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:22:14', 1, '2023-09-26 07:34:43'),
(296, '1', 'লিগ্যাল (আইন) ড্রাফটিং প্রফেশনাল নীতিতত্ত্ব', 'KKML-F-0247', 11, 67, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:23:54', 1, '2023-09-02 11:31:21'),
(297, '1', 'দ্বিতীয় বর্ষঃ এলএল-বি ফাইনাল সাজেশনস একত্রে', 'KKML-F-0248', 11, 67, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 07:25:58', 1, '2023-09-02 11:31:41'),
(298, '1', 'রাজনীতির বাল্য শিক্ষা', 'KKML-F-0249', 12, 68, 2, 2, 0, 130, 65, 10, 0, 0, 246, '', '', 'Active', 1, '2023-05-22 07:28:13', 60, '2023-11-09 08:24:49'),
(299, '1', 'আধুনিকা স্ত্রী', 'KKML-F-0250', 12, 69, 2, 2, 0, 130, 65, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:05:44', 1, '2023-10-04 04:38:10'),
(300, '1', 'আধুনিক স্বামী', 'KKML-F-0251', 12, 69, 2, 2, 0, 0, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:06:23', 1, '2023-10-04 04:39:13'),
(302, '1', 'অতীত দিনের স্মৃতি', 'KKML-F-0252', 12, 70, 2, 2, 0, 400, 200, 10, 0, 0, 60, '', '', 'Active', 1, '2023-05-22 08:07:32', 1, '2023-10-04 04:39:56'),
(303, '1', 'পলাশী থেকে পাকিস্তান-বাংলাদেশ', 'KKML-F-0253', 12, 70, 2, 2, 0, 650, 260, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:08:42', 1, '2023-10-04 04:40:33'),
(305, '1', 'মুসলিম বাংলার সাংবাদিকতা', 'KKML-F-0254', 12, 70, 2, 2, 0, 0, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:09:45', 1, '2023-10-04 04:41:20'),
(306, '1', 'শেরেবাংলা এ. কে. ফজলুল হক ও বাংলার মুসলিম লীগের রাজনীতি', 'KKML-F-0255', 12, 71, 2, 2, 0, 250, 100, 10, 3, 0, 134, '', '', 'Active', 1, '2023-05-22 08:11:03', 60, '2023-11-09 09:23:49'),
(307, '1', 'রাজভবন থেকে বঙ্গভবন', 'KKML-F-0256', 12, 72, 2, 2, 0, 700, 420, 10, 15, 0, 613, '', '', 'Active', 1, '2023-05-22 08:11:57', 1, '2023-10-04 04:42:43'),
(308, '1', 'কালের সাক্ষীঃ ঢাকা', 'KKML-F-0257', 12, 72, 2, 2, 0, 150, 75, 10, 6, 0, 89, '', '', 'Active', 1, '2023-05-22 08:12:49', 60, '2023-11-09 08:33:31'),
(311, '1', 'কিছু স্মৃতি', 'KKML-F-0258', 12, 73, 2, 2, 0, 90, 45, 10, 11, 0, 432, '', '', 'Active', 1, '2023-05-22 08:13:36', 60, '2023-11-09 08:23:09'),
(312, '1', 'জাতীয় নেতা মাওলানা ভাসানীঃ জীবন ও সংগ্রাম', 'KKML-F-0259', 12, 74, 2, 2, 0, 0, 400, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:15:10', 1, '2023-10-04 04:44:18'),
(314, '1', 'মুসলিম বাংলার অপ্রকাশিত ইতিহাসঃ নওয়াব পরিবারের অবদান', 'KKML-F-0260', 12, 75, 2, 2, 0, 700, 350, 10, 12, 0, 15, '', '', 'Active', 1, '2023-05-22 08:16:43', 1, '2023-10-04 04:45:04'),
(315, '1', 'বাংলার মুসলমানদের শিক্ষা ও সমাজ জীবনে নওয়াব স্যার সলিমুল্লাহ', 'KKML-F-0261', 12, 75, 2, 2, 0, 600, 300, 10, 3, 0, 237, '', '', 'Active', 1, '2023-05-22 08:18:13', 1, '2023-10-04 04:45:33'),
(316, '1', 'ইতিহাস কথা কও', 'KKML-F-0262', 12, 76, 2, 2, 0, 650, 230, 10, 0, 0, 168, '', '', 'Active', 1, '2023-05-22 08:19:05', 60, '2023-11-09 09:27:59'),
(318, '1', 'চলার পথে দেখা না দেখা', 'KKML-F-0263', 12, 77, 2, 2, 0, 120, 70, 10, 11, 0, 82, '', '', 'Active', 1, '2023-05-22 08:19:54', 1, '2023-10-04 04:51:36'),
(319, '1', 'গল্পে গল্পে নীতিকথা', 'KKML-F-0264', 12, 77, 2, 2, 0, 100, 50, 10, 13, 0, 513, '', '', 'Active', 1, '2023-05-22 08:20:41', 60, '2023-11-09 11:01:03'),
(320, '1', 'দেওয়ান মোহাম্মদ আজরফ', 'KKML-F-0265', 12, 78, 2, 2, 0, 0, 200, 0, 0, 0, 38, '', '', 'Active', 1, '2023-05-22 08:22:15', 60, '2023-11-09 09:04:48'),
(321, '1', 'আমরা বাংলাদেশি আমারা বাঙ্গালী', 'KKML-F-0266', 12, 79, 2, 2, 0, 0, 200, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:23:06', 1, '2023-09-02 11:40:36'),
(323, '1', 'ইতিহাসের স্বীকৃতি বনাম বিকৃতি', 'KKML-F-0267', 12, 79, 2, 2, 0, 0, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:24:23', 1, '2023-09-02 11:42:25'),
(326, '1', 'পাকিস্তানঃ ১৯৪৬', 'KKML-F-0268', 12, 80, 2, 2, 0, 0, 150, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:25:30', 1, '2023-09-02 11:42:52'),
(327, '1', 'ব্যবস্থাপনা চিন্তাধারার ইতিহাস', 'KKML-F-0269', 12, 81, 2, 2, 0, 500, 325, 10, 8, 0, 98, '', '', 'Active', 1, '2023-05-22 08:27:04', 1, '2023-10-04 04:54:13'),
(328, '1', 'আমার দেখা রাজনীতির তিনকাল', 'KKML-F-0270', 12, 82, 2, 2, 0, 0, 325, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:28:23', 1, '2023-10-04 04:54:41'),
(329, '1', 'দি ইন্ডিয়ান মুসলমানস (বাংলা সংস্করন)', 'KKML-F-0271', 12, 83, 2, 2, 0, 150, 60, 10, 0, 0, 12, '', '', 'Active', 1, '2023-05-22 08:31:46', 1, '2023-10-04 04:55:15'),
(330, '1', 'দি ইন্ডিয়ান মুসলমানস (ইংরেজি সংস্করন)', 'KKML-F-0272', 12, 83, 2, 2, 0, 0, 200, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:34:40', 1, '2023-10-04 04:55:45'),
(331, '1', 'পল্লী বাংলার ইতিহাস', 'KKML-F-0273', 12, 83, 2, 2, 0, 400, 200, 10, 15, 0, 201, '', '', 'Active', 1, '2023-05-22 08:42:10', 60, '2023-11-09 09:18:51'),
(332, '1', 'সাহেবের কনে', 'KKML-F-0274', 12, 84, 2, 2, 0, 200, 80, 10, 9, 0, 117, '', '', 'Active', 1, '2023-05-22 08:43:01', 60, '2023-11-09 11:32:16'),
(333, '1', 'আব্দুল্লাহ উপন্যাস', 'KKML-F-0275', 12, 85, 2, 2, 0, 150, 75, 10, 25, 0, 52, '', '', 'Active', 1, '2023-05-22 08:43:53', 1, '2023-10-04 05:00:00'),
(334, '1', 'তোমার হৃদয়ে আমি', 'KKML-F-0276', 12, 86, 2, 2, 0, 100, 50, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:46:47', 1, '2023-10-04 05:00:24'),
(335, '1', 'রোধি বৃক্ষ', 'KKML-F-0277', 12, 86, 2, 2, 0, 520, 260, 10, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 08:47:43', 1, '2023-10-04 05:00:59'),
(336, '1', 'আমাদের বঙ্গবন্ধু (১ম খন্ড)', 'KKML-F-0278', 12, 87, 2, 2, 0, 120, 60, 10, 14, 0, 112, '', '', 'Active', 1, '2023-05-22 08:53:20', 60, '2023-11-09 10:22:42'),
(340, '1', 'আমাদের বঙ্গবন্ধু (২য় খন্ড)', 'KKML-F-0279', 32, 156, 2, 2, 0, 150, 90, 10, 16, 0, 261, '', '', 'Active', 1, '2023-05-22 08:53:47', 60, '2023-11-11 07:06:43'),
(341, '1', 'ঢাকা বিশ্ববিদ্যালয় এবং এলাকার ইতিহাস ১৫৯৯-২০১২', 'KKML-F-0280', 12, 88, 2, 2, 0, 800, 400, 10, 18, 0, 381, '', '', 'Active', 1, '2023-05-22 08:55:38', 1, '2023-10-04 05:06:29'),
(343, '1', 'আমাদের জাগরণের শতবর্ষ ১৯০৫-২০০৫', 'KKML-F-0281', 12, 88, 2, 2, 0, 150, 75, 10, 25, 0, 640, '', '', 'Active', 1, '2023-05-22 08:57:13', 60, '2023-11-09 11:00:46'),
(344, '1', 'হাতির ঝিলের হাতি', 'KKML-F-0282', 12, 88, 2, 2, 0, 260, 130, 10, 23, 0, 252, '', '', 'Active', 1, '2023-05-22 08:58:29', 1, '2023-10-04 06:03:51'),
(346, '1', 'বাংলা ভাষা আন্দোলন থেকে বাংলার স্বাধীনতা আন্দোলন', 'KKML-F-0283', 12, 89, 2, 2, 0, 600, 300, 10, 15, 0, 210, '', '', 'Active', 1, '2023-05-22 09:00:09', 1, '2023-10-04 06:04:41'),
(349, '1', 'অবিস্মরণীয় মানিক মিয়া', 'KKML-F-0284', 12, 90, 2, 2, 0, 0, 350, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 09:01:29', 1, '2023-09-02 11:48:31'),
(350, '1', 'মানষীর স্মৃতি', 'KKML-F-0285', 12, 91, 2, 2, 0, 120, 60, 10, 5, 0, 27, '', '', 'Active', 1, '2023-05-22 09:02:32', 1, '2023-10-04 06:05:21'),
(351, '1', 'ব্যাথার পাহাড়', 'KKML-F-0286', 12, 91, 2, 2, 0, 0, 150, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 09:04:48', 1, '2023-09-02 11:49:39'),
(354, '1', 'আত্মদহন', 'KKML-F-0287', 12, 91, 2, 2, 0, 0, 150, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 09:05:53', 1, '2023-09-02 11:49:51'),
(355, '1', 'বাংলাদেশ সামরিক বাহিনীর লেখক অভিধান', 'KKML-F-0288', 12, 92, 2, 2, 0, 0, 200, 0, 0, 0, 33, '', '', 'Active', 1, '2023-05-22 09:07:30', 60, '2023-11-09 11:31:11'),
(356, '1', 'সাংবাদিকের রোজনামচা', 'KKML-F-0289', 12, 93, 2, 2, 0, 300, 150, 10, 8, 0, 83, '', '', 'Active', 1, '2023-05-22 09:10:27', 1, '2023-10-04 06:06:21'),
(357, '1', 'মুসলীম বীরাঙ্গনা', 'KKML-F-0290', 12, 94, 2, 2, 0, 0, 200, 0, 0, 0, 195, '', '', 'Active', 1, '2023-05-22 09:11:18', 60, '2023-11-09 09:58:59'),
(358, '1', 'প্রাচীন বাংলা সাহিত্যে মুসলমানদের অবদান', 'KKML-F-0291', 12, 95, 2, 2, 0, 0, 450, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 09:12:34', 1, '2023-09-02 11:51:13'),
(359, '1', 'মৌলুদ শরীফ', 'KKML-F-0292', 12, 96, 2, 2, 0, 200, 100, 10, 15, 0, 203, '', '', 'Active', 1, '2023-05-22 09:13:36', 60, '2023-11-05 07:40:15'),
(360, '1', 'বসন্ত কুমারী', 'KKML-F-0293', 12, 96, 2, 2, 0, 120, 60, 10, 10, 0, 5, '', '', 'Active', 1, '2023-05-22 09:15:21', 60, '2023-11-09 08:50:36'),
(362, '1', 'বিষাদসিন্ধু', 'KKML-F-0294', 12, 96, 2, 2, 0, 300, 150, 10, 14, 0, 111, '', '', 'Active', 1, '2023-05-22 09:16:33', 1, '2023-10-04 06:58:39');
INSERT INTO `products` (`pid`, `compid`, `pName`, `pCode`, `catid`, `scatid`, `untid`, `ptid`, `pprice`, `rprice`, `sprice`, `alertq`, `showStock`, `showStockR`, `showStockF`, `warranty`, `image`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(363, '1', 'বিবি খোদেজার বিবাহ', 'KKML-F-0295', 12, 96, 2, 2, 0, 120, 60, 10, 17, 0, 204, '', '', 'Active', 1, '2023-05-22 09:18:34', 1, '2023-10-04 06:59:06'),
(364, '1', 'গাজী মিয়ার বস্তানী', 'KKML-F-0296', 12, 96, 2, 2, 0, 350, 175, 10, 16, 0, 87, '', '', 'Active', 1, '2023-05-22 09:20:13', 60, '2023-11-09 08:47:42'),
(365, '1', 'জমিদার দর্পণ', 'KKML-F-0297', 12, 96, 2, 2, 0, 100, 50, 10, 14, 0, 102, '', '', 'Active', 1, '2023-05-22 09:22:57', 60, '2023-11-09 08:50:55'),
(366, '1', 'আমার জীবনীর জীবনী', 'KKML-F-0298', 12, 96, 2, 2, 0, 180, 90, 10, 9, 0, 184, '', '', 'Active', 1, '2023-05-22 09:23:46', 60, '2023-11-09 08:48:29'),
(368, '1', 'রত্নবতী', 'KKML-F-0299', 12, 96, 2, 2, 0, 150, 75, 10, 19, 0, 190, '', '', 'Active', 1, '2023-05-22 09:24:50', 1, '2023-10-04 07:05:24'),
(369, '1', 'প্রশ্নবিদ্ধ ভালোবাসা', 'KKML-F-0300', 12, 97, 2, 2, 0, 200, 100, 10, 11, 0, 5, '', '', 'Active', 1, '2023-05-22 09:26:55', 1, '2023-10-04 11:21:07'),
(370, '1', 'হলদে পাতার গান', 'KKML-F-0301', 12, 97, 2, 2, 0, 200, 150, 10, 19, 0, 148, '', '', 'Active', 1, '2023-05-22 09:27:48', 1, '2023-10-04 11:22:28'),
(371, '1', 'মরু দুলাল', 'KKML-F-0302', 12, 98, 2, 2, 0, 200, 100, 10, 18, 0, 473, '', '', 'Active', 1, '2023-05-22 09:29:03', 1, '2023-10-04 11:22:49'),
(373, '1', 'বিচারক জীবনে স্মৃতিচারণ', 'KKML-F-0303', 12, 99, 2, 2, 0, 550, 220, 10, 19, 0, 144, '', '', 'Active', 1, '2023-05-22 09:37:15', 60, '2023-11-05 07:41:29'),
(374, '1', 'মোহক নদীর বাঁকে', 'KKML-F-0304', 12, 100, 2, 2, 0, 700, 420, 10, 2, 0, 174, '', '', 'Active', 1, '2023-05-22 09:38:40', 60, '2023-11-09 10:49:44'),
(375, '1', 'আদিগন্ত', 'KKML-F-0305', 12, 100, 2, 2, 0, 650, 400, 10, 8, 0, 94, '', '', 'Active', 1, '2023-05-22 09:39:29', 1, '2023-10-04 11:24:29'),
(377, '1', 'পদ্মা মেঘনা যমুনা', 'KKML-F-0306', 12, 101, 2, 2, 0, 0, 1200, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 09:40:36', 1, '2023-09-02 11:58:31'),
(378, '1', 'বাংলা ভাষা ও সাহিত্য টেস্ট', 'KKML-F-0307', 19, 26, 2, 2, 0, 600, 300, 10, 5, 0, 689, '', '', 'Active', 1, '2023-05-22 09:42:12', 60, '2023-11-09 11:43:08'),
(380, '1', 'বাংলা ভাষা ও সাহিত্য এমসিকিউ', 'KKML-F-0308', 19, 26, 2, 2, 0, 700, 350, 10, 8, 0, 700, '', '', 'Active', 1, '2023-05-22 09:43:14', 60, '2023-11-09 11:43:25'),
(381, '1', 'ইংলিশ লিটারেচার', 'KKML-F-0309', 19, 26, 2, 2, 0, 270, 135, 10, 13, 0, 645, '', '', 'Active', 1, '2023-05-22 09:45:17', 60, '2023-11-09 11:43:46'),
(383, '1', 'দি ক্যাটালগ ইংলিশ গ্রামার', 'KKML-F-0310', 19, 26, 2, 2, 0, 1400, 700, 10, 5, 0, 647, '', '', 'Active', 1, '2023-05-22 09:47:15', 60, '2023-11-09 11:44:06'),
(384, '1', 'গানিতিক যুক্তি', 'KKML-F-0311', 19, 26, 2, 2, 0, 1000, 500, 10, 7, 0, 676, '', '', 'Active', 1, '2023-05-22 09:48:26', 60, '2023-11-09 11:44:20'),
(385, '1', 'বাংলাদেশ বিষয়াবলী টেক্সট', 'KKML-F-0312', 19, 26, 2, 2, 0, 675, 337, 10, 9, 0, 699, '', '', 'Active', 1, '2023-05-22 09:49:20', 60, '2023-11-09 11:44:48'),
(386, '1', 'বাংলাদেশ বিষয়াবলী এমসিকিউ', 'KKML-F-0313', 19, 26, 2, 2, 0, 600, 300, 10, 11, 0, 662, '', '', 'Active', 1, '2023-05-22 09:50:12', 60, '2023-11-09 11:45:13'),
(387, '1', 'আন্তর্জাতিক বিষয়াবলী টেক্সট', 'KKML-F-0314', 19, 26, 2, 2, 0, 420, 210, 10, 13, 0, 658, '', '', 'Active', 1, '2023-05-22 09:52:31', 60, '2023-11-09 11:45:40'),
(388, '1', 'আন্তর্জাতিক বিষয়াবলী এমসিকিউ', 'KKML-F-0315', 19, 26, 2, 2, 0, 550, 275, 10, 12, 0, 653, '', '', 'Active', 1, '2023-05-22 09:53:17', 60, '2023-11-09 11:46:00'),
(389, '1', 'দৈনন্দিন বিজ্ঞান টেক্সট', 'KKML-F-0316', 19, 26, 2, 2, 0, 450, 225, 10, 16, 0, 688, '', '', 'Active', 1, '2023-05-22 09:54:50', 60, '2023-11-09 11:46:34'),
(390, '1', 'দৈনন্দিন বিজ্ঞান এমসিকিউ', 'KKML-F-0317', 19, 26, 2, 2, 0, 400, 200, 10, 11, 0, 695, '', '', 'Active', 1, '2023-05-22 09:55:45', 60, '2023-11-09 11:46:47'),
(391, '1', 'মানসিক দক্ষতা', 'KKML-F-0318', 19, 26, 2, 2, 0, 600, 300, 10, 19, 0, 670, '', '', 'Active', 1, '2023-05-22 09:57:22', 60, '2023-11-09 11:47:02'),
(392, '1', 'কম্পিউটার ও তথ্য প্রযুক্তি', 'KKML-F-0319', 19, 26, 2, 2, 0, 690, 345, 10, 9, 0, 691, '', '', 'Active', 1, '2023-05-22 09:59:00', 60, '2023-11-09 11:47:22'),
(393, '1', 'ভূগোল, পরিবেশ ও দুর্যোগ ব্যবস্থাপনা', 'KKML-F-0320', 19, 26, 2, 2, 0, 340, 170, 10, 16, 0, 699, '', '', 'Active', 1, '2023-05-22 10:00:51', 60, '2023-11-09 11:47:49'),
(394, '1', 'নৈতিকতা, মূল্যবোধ ও সুশাসন', 'KKML-F-0321', 19, 26, 2, 2, 0, 160, 80, 10, 11, 0, 655, '', '', 'Active', 1, '2023-05-22 10:02:05', 60, '2023-11-09 11:48:08'),
(395, '1', '৫০ জিএসএম ২০’’ X ৩০” সাদা কাগজ', 'KKML-R-0395', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:04:31', 17, '2023-08-27 05:29:37'),
(396, '1', '৫৫ জিএসএম ২০’’ X ৩০” সাদা কাগজ', 'KKML-R-0396', 4, 14, 3, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:05:51', 1, '2023-09-19 10:37:43'),
(397, '1', '৬১ জিএসএম ২০’’ X ৩০” সাদা কাগজ', 'KKML-R-0397', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:07:23', 17, '2023-08-27 05:29:12'),
(398, '1', '৬৫ জিএসএম ২০’’ X ৩০” সাদা কাগজ', 'KKML-R-0398', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:08:15', 17, '2023-08-27 05:28:59'),
(399, '1', '৭০ জিএসএম ২০’’ X ৩০” অফসেট কাগজ', 'KKML-R-0399', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:08:47', 17, '2023-08-27 05:12:41'),
(400, '1', '৮০ জিএসএম ২০’’ X ৩০” অফসেট কাগজ', 'KKML-R-0400', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:09:27', 17, '2023-08-27 05:11:45'),
(401, '1', '১০০ জিএসএম ২০’’ X ৩০” অফসেট কাগজ', 'KKML-R-0401', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:10:19', 17, '2023-08-27 05:18:31'),
(402, '1', '১২০ জিএসএম ২০’’ X ৩০” অফসেট কাগজ', 'KKML-R-0402', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:11:50', 17, '2023-08-27 05:18:13'),
(403, '1', '৪৫ জিএসএম ২৩’’ X ৩৬” সাদা কাগজ', 'KKML-R-0403', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:12:30', 17, '2023-08-27 05:28:34'),
(404, '1', '৪৫ জিএসএম ২৩’’ X ৩৬” সাদা কাগজ', 'KKML-R-0404', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:14:56', 17, '2023-08-27 05:26:08'),
(408, '1', '৫৫ জিএসএম ২৩’’ X ৩৬” সাদা কাগজ', 'KKML-R-0408', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:15:38', 17, '2023-08-27 05:25:51'),
(409, '1', '৫৫ জিএসএম ২৬’’ X ৩২” সাদা কাগজ', 'KKML-R-0409', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:16:23', 17, '2023-08-27 05:25:31'),
(410, '1', '৬১ জিএসএম ২৩’’ X ৩৬” সাদা কাগজ', 'KKML-R-0410', 4, 14, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:20:47', 17, '2023-08-27 05:25:12'),
(411, '1', '৬৫ জিএসএম ২৩’’ X ৩৬” সাদা কাগজ', 'KKML-R-0411', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:23:03', 17, '2023-08-27 05:10:05'),
(412, '1', '৭০ জিএসএম ২৩’’ X ৩৬” অফসেট কাগজ', 'KKML-R-0412', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:23:44', 17, '2023-08-27 05:09:32'),
(413, '1', '৮০ জিএসএম ২৩’’ X ৩৬” অফসেট কাগজ', 'KKML-R-0413', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:25:41', 17, '2023-08-27 05:09:14'),
(414, '1', '১০০ জিএসএম ২৩’’ X ৩৬” অফসেট কাগজ', 'KKML-R-0414', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:28:55', 17, '2023-08-27 05:08:53'),
(415, '1', '১২০ জিএসএম ২৩’’ X ৩৬” অফসেট কাগজ', 'KKML-R-0415', 4, 7, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:29:29', 17, '2023-08-27 05:08:37'),
(416, '1', '৬৪ জিএসএম ২০’’ X ৩০” আর্ট পেপার', 'KKML-R-0416', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:30:11', 17, '2023-08-27 05:08:14'),
(417, '1', '৮০ জিএসএম ২০’’ X ৩০” আর্ট পেপার', 'KKML-R-0417', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:31:52', 17, '2023-08-27 05:07:59'),
(418, '1', '১০০ জিএসএম ২০’’ X ৩০” আর্ট পেপার', 'KKML-R-0418', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:32:31', 17, '2023-08-27 05:07:37'),
(419, '1', '১২০ জিএসএম ২০’’ X ৩০” আর্ট পেপার', 'KKML-R-0419', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:33:41', 17, '2023-08-27 05:07:03'),
(420, '1', '১৫০ জিএসএম ২০’’ X ৩০” আর্ট পেপার', 'KKML-R-0420', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:34:25', 17, '2023-08-27 05:06:38'),
(421, '1', '৬৪ জিএসএম ২৩’’ X ৩৬” আর্ট পেপার', 'KKML-R-0421', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:35:35', 17, '2023-08-27 05:06:08'),
(422, '1', '৮০ জিএসএম ২৩’’ X ৩৬” আর্ট পেপার', 'KKML-R-0422', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:37:16', 17, '2023-08-27 05:05:39'),
(423, '1', '১০০ জিএসএম ২৩’’ X ৩৬” আর্ট পেপার', 'KKML-R-0423', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:39:46', 17, '2023-08-27 05:05:15'),
(424, '1', '১২০ জিএসএম ২৩’’ X ৩৬” আর্ট পেপার', 'KKML-R-0424', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:40:52', 17, '2023-08-27 05:04:51'),
(425, '1', '১৫০ জিএসএম ২৩’’ X ৩৬” আর্ট পেপার', 'KKML-R-0425', 4, 6, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:41:13', 17, '2023-08-27 05:04:31'),
(426, '1', '৪২ জিএসএম ১৮’’ X ২৩” কালার ডিমাই ব্লু', 'KKML-R-0426', 4, 12, 2, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:41:42', 17, '2023-08-27 05:04:09'),
(427, '1', '৪২ জিএসএম ১৮’’ X ২৩” কালার ডিমাই হলুদ', 'KKML-R-0427', 4, 12, 2, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:42:16', 17, '2023-08-27 05:03:45'),
(428, '1', '৪২ জিএসএম ১৮’’ X ২৩” কালার ডিমাই গোলাপী', 'KKML-R-0428', 4, 12, 5, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:42:47', 17, '2023-08-27 05:03:17'),
(429, '1', '৫৮ জিএসএম ১৭’’ X ২৭” লেজার কাগজ', 'KKML-R-0429', 4, 12, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:43:37', 17, '2023-08-27 05:02:46'),
(430, '1', '৬৮ জিএসএম ১৭’’ X ২৭” লেজার কাগজ', 'KKML-R-0430', 4, 12, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:44:05', 17, '2023-08-27 05:02:22'),
(431, '1', '২১০ জিএসএম ২২’’ X ২৮” আর্ট কার্ড', 'KKML-R-0431', 4, 9, 1, 1, 1000, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:44:35', 1, '2023-08-31 13:34:40'),
(432, '1', '২৭০ জিএসএম ২২’’ X ২৮” আর্ট কার্ড', 'KKML-R-0432', 4, 9, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:45:16', 17, '2023-08-27 05:01:28'),
(433, '1', '৩০০ জিএসএম ২২’’ X ২৮” আর্ট কার্ড', 'KKML-R-0433', 4, 9, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:45:42', 17, '2023-08-27 05:00:46'),
(434, '1', '৩৫০ জিএসএম ২২’’ X ২৮” আর্ট কার্ড', 'KKML-R-0434', 4, 9, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:46:07', 17, '2023-08-27 05:00:14'),
(435, '1', '৪৫০ জিএসএম ২২’’ X ২৮” আর্ট কার্ড', 'KKML-R-0435', 4, 9, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:46:41', 17, '2023-08-27 04:59:57'),
(436, '1', '২৪০ জিএসএম ২২’’ X ২৮” কালার কার্ড ব্লু', 'KKML-R-0436', 4, 12, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:47:10', 17, '2023-08-27 04:59:32'),
(437, '1', '২৪০ জিএসএম ২২’’ X ২৮” কালার কার্ড গোলাপী', 'KKML-R-0437', 4, 11, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:47:35', 17, '2023-08-27 04:54:16'),
(438, '1', '২১০ জিএসএম ২৮’’ X ৪৪” কালার কার্ড ব্লু', 'KKML-R-0438', 4, 11, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:53:08', 17, '2023-08-27 04:53:52'),
(439, '1', '২৭০ জিএসএম ২৮’’ X ৪৪” সুইডিস বোর্ড', 'KKML-R-0439', 4, 8, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:53:58', 17, '2023-08-27 04:20:37'),
(440, '1', '৩০০ জিএসএম ২৮’’ X ৪৪” সুইডিস বোর্ড', 'KKML-R-0440', 4, 8, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:54:51', 17, '2023-08-27 04:20:22'),
(441, '1', '৩৫০ জিএসএম ২৮’’ X ৪৪” সুইডিস বোর্ড', 'KKML-R-0441', 4, 8, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:55:32', 17, '2023-08-27 04:19:56'),
(442, '1', '৪৫০ জিএসএম ২৮’’ X ৪৪” সুইডিস বোর্ড', 'KKML-R-0442', 4, 8, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 11:57:27', 17, '2023-08-27 04:19:19'),
(443, '1', '৩০০ জিএসএম ৩১.৫’’ X ৪১.৫” ডুপ্লেক্স বোর্ড', 'KKML-R-0443', 4, 8, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 12:00:18', 17, '2023-08-27 04:18:40'),
(444, '1', '৩০০ জিএসএম ৩৫’’ X ৪৭” ডুপ্লেক্স বোর্ড', 'KKML-R-0444', 4, 8, 1, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 12:01:08', 17, '2023-08-27 04:16:38'),
(445, '1', '৪৫ জিএসএম ২০’’ X ৩০” নিউজ প্রিন্ট কাগজ', 'KKML-R-0445', 4, 10, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 12:01:32', 17, '2023-08-27 04:15:42'),
(446, '1', '৪৫ জিএসএম ২৩’’ X ৩৩” নিউজ প্রিন্ট কাগজ', 'KKML-R-0446', 4, 10, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 12:02:17', 17, '2023-08-27 04:15:26'),
(447, '1', '৪৫ জিএসএম ২৩’’ X ৩৬” নিউজ প্রিন্ট কাগজ', 'KKML-R-0447', 4, 10, 3, 1, 0, NULL, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-05-22 12:02:56', 17, '2023-08-27 04:14:47'),
(456, '1', 'সৌরজগতের মডেল', 'KKML-TLM-0456', 23, 29, 2, 3, 0, 2500, 0, 10, 0, 0, 0, '', 'IMG_20230618_124111.png', 'Active', 1, '2023-08-10 10:43:12', 1, '2023-11-06 07:00:02'),
(466, '1', 'শিশু শ্রেণি গণিত (উপকরণ)', 'KKML-TLM-0457', 23, 28, 2, 3, 0, 390, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-26 08:42:32', 1, '2023-11-06 06:59:33'),
(467, '1', 'শিশু শ্রেণি বাংলা (উপকরণ)', 'KKML-TLM-0467', 23, 28, 2, 3, 0, 390, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-26 10:57:02', 1, '2023-11-06 06:59:27'),
(468, '1', 'শিশু শ্রেণি ইংরেজি (উপকরণ)', 'KKML-TLM-0468', 23, 28, 2, 3, 0, 200, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-26 10:57:23', 1, '2023-11-06 06:59:18'),
(469, '1', 'কে-১১ আফসেট', 'KKML-F-0469', 9, 2, 2, 2, 0, 800, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-08-26 15:33:18', NULL, '2023-08-26 15:33:18'),
(470, '1', 'অপুর বিড়াল', 'KKML-F-0470', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 335, '', '', 'Active', 1, '2023-08-27 07:15:23', 60, '2023-11-09 10:02:34'),
(471, '1', 'মজার মামা', 'KKML-F-0471', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 348, '', '', 'Active', 1, '2023-08-27 07:16:10', 60, '2023-11-09 10:09:54'),
(472, '1', 'বেড়ানোর একদিন', 'KKML-F-0472', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 357, '', '', 'Active', 1, '2023-08-27 07:16:45', 60, '2023-11-09 10:15:36'),
(473, '1', 'বর্গরাজা ও ত্রিভূজরাণী', 'KKML-F-0473', 22, 15, 2, 2, 0, 0, 0, 0, 0, 0, 348, '', '', 'Active', 1, '2023-08-27 07:17:08', 60, '2023-11-09 10:13:57'),
(474, '1', 'ফুল ফোটার আনন্দ', 'KKML-F-0474', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 350, '', '', 'Active', 1, '2023-08-27 07:17:35', 60, '2023-11-09 10:11:22'),
(475, '1', 'টিং টং এর কান্ড', 'KKML-F-0475', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 358, '', '', 'Active', 1, '2023-08-27 07:18:07', 60, '2023-11-09 10:02:56'),
(476, '1', 'চাচা বাজারে জান', 'KKML-F-0476', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 353, '', '', 'Active', 1, '2023-08-27 07:18:26', 60, '2023-11-09 10:09:28'),
(477, '1', 'খুশি একদিন কুসুমপুরে', 'KKML-F-0477', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 345, '', '', 'Active', 1, '2023-08-27 07:18:56', 60, '2023-11-09 10:13:26'),
(478, '1', 'কোথায় আমার মা', 'KKML-F-0478', 22, 15, 2, 2, 0, 0, 0, 10, 0, 0, 346, '', '', 'Active', 1, '2023-08-27 07:19:22', 60, '2023-11-09 10:12:42'),
(479, '1', 'লাল পোকার গল্প', 'KKML-F-0479', 22, 15, 2, 2, 0, 0, 0, 0, 0, 0, 353, '', '', 'Active', 1, '2023-08-27 07:20:32', 60, '2023-11-09 10:16:33'),
(495, '1', 'শেখ রাসেল কর্ণার ফুল সেট বই', 'KKML-F-0495', 22, 116, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-28 09:52:41', 1, '2023-09-19 10:27:49'),
(497, '1', 'আনন্দে গণিত শিখি', 'KKML-F-0497', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-28 09:53:38', 1, '2023-09-19 10:14:23'),
(501, '1', 'পি আর বি -১ম ', 'KKML-F-0501', 11, 154, 2, 2, 0, 400, 160, 10, 23, 0, 105, '', '', 'Active', 1, '2023-08-28 12:04:23', 1, '2023-10-03 13:42:45'),
(502, '1', 'পি আর বি ', 'KKML-F-0502', 11, 53, 2, 2, 0, 500, 200, 10, 10, 0, 22, '', '', 'Active', 1, '2023-08-28 12:04:52', 1, '2023-10-03 13:44:37'),
(505, '1', 'ক্রয় বিক্রয়  হিসাব বহি-মূসক ৬.২.১', 'KKML-R-0505', 27, 122, 2, 1, 0, 0, 0, 10, 600, 0, 21, '', '', 'Active', 1, '2023-08-28 12:35:41', 60, '2023-11-04 08:58:05'),
(510, '1', 'সাভির্স বুক ', 'KKML-F-0510', 27, 122, 2, 2, 0, 20, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-28 12:38:58', 1, '2023-10-09 12:56:09'),
(511, '1', 'প্রথম শ্রেণি -বাংলা (উপকরণ)', 'KKML-TLM-0511', 23, 28, 2, 3, 0, 450, 0, 10, 0, 0, 963, '', '', 'Active', 1, '2023-08-29 07:08:34', 1, '2023-11-06 06:59:09'),
(512, '1', 'প্রথম শ্রেণি -গণিত  (উপকরণ)', 'KKML-TLM-0512', 23, 28, 2, 3, 0, 450, 0, 10, 0, 0, 938, '', '', 'Active', 1, '2023-08-29 07:09:34', 1, '2023-11-06 06:59:03'),
(513, '1', 'প্রথম শ্রেণি -ইংরেজি (উপকরণ)', 'KKML-TLM-0513', 23, 28, 2, 3, 0, 450, 0, 10, 0, 0, 1114, '', '', 'Active', 1, '2023-08-29 07:10:09', 1, '2023-11-06 06:58:55'),
(514, '1', 'দ্বিতীয় শ্রেণি-বাংলা (উপকরণ)', 'KKML-TLM-0514', 23, 28, 2, 3, 0, 400, 0, 10, 0, 0, 508, '', '', 'Active', 1, '2023-08-29 07:10:58', 1, '2023-11-06 06:58:45'),
(515, '1', 'দ্বিতীয় শ্রেণি-গণিত (উপকরণ)', 'KKML-TLM-0515', 23, 28, 2, 3, 0, 350, 0, 10, 0, 0, 467, '', '', 'Active', 1, '2023-08-29 07:11:31', 1, '2023-11-06 06:58:38'),
(516, '1', 'দ্বিতীয় শ্রেণি-ইংরেজি (উপকরণ)', 'KKML-TLM-0516', 23, 28, 2, 3, 0, 400, 0, 0, 0, 0, 487, '', '', 'Active', 1, '2023-08-29 07:12:06', 1, '2023-11-06 06:58:29'),
(517, '1', 'তৃতীয় শ্রেণি-বাংলা (উপকরণ)', 'KKML-TLM-0517', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 401, '', '', 'Active', 1, '2023-08-29 07:12:45', 1, '2023-11-06 06:58:22'),
(518, '1', 'তৃতীয় শ্রেণি-গণিত (উপকরণ)', 'KKML-TLM-0518', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 437, '', '', 'Active', 1, '2023-08-29 07:13:11', 1, '2023-11-06 06:58:16'),
(519, '1', 'তৃতীয় শ্রেণি-ইংরেজি (উপকরণ)', 'KKML-TLM-0519', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 3, '', '', 'Active', 1, '2023-08-29 07:13:40', 1, '2023-11-06 06:58:07'),
(520, '1', 'তৃতীয় শ্রেণি-বাংলাদেশ ও বিশ্ব পরিচয় (উপকরণ)', 'KKML-TLM-0520', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 62, '', '', 'Active', 1, '2023-08-29 07:14:19', 1, '2023-11-06 06:57:59'),
(521, '1', 'তৃতীয় শ্রেণি-বিজ্ঞান (উপকরণ)', 'KKML-TLM-0521', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 414, '', '', 'Active', 1, '2023-08-29 07:14:46', 1, '2023-11-06 06:57:44'),
(522, '1', 'চতুর্থ শ্রেণি-বাংলা (উপকরণ)', 'KKML-TLM-0522', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 28, '', '', 'Active', 1, '2023-08-29 07:15:33', 1, '2023-11-06 06:57:37'),
(523, '1', 'চতুর্থ শ্রেণি-গণিত (উপকরণ)', 'KKML-TLM-0523', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 337, '', '', 'Active', 1, '2023-08-29 07:16:03', 1, '2023-11-06 06:57:31'),
(524, '1', 'চতুর্থ শ্রেণি-ইংরেজি (উপকরণ)', 'KKML-TLM-0524', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 432, '', '', 'Active', 1, '2023-08-29 07:16:30', 1, '2023-11-06 06:57:24'),
(525, '1', 'চতুর্থ শ্রেণি-বাংলাদেশ ও বিশ্ব পরিচয় (উপকরণ)', 'KKML-TLM-0525', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 353, '', '', 'Active', 1, '2023-08-29 07:17:15', 1, '2023-11-06 06:57:18'),
(526, '1', 'চতুর্থ শ্রেণি-বিজ্ঞান (উপকরণ)', 'KKML-TLM-0526', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 428, '', '', 'Active', 1, '2023-08-29 07:18:15', 1, '2023-11-06 06:57:06'),
(527, '1', 'পঞ্চম শ্রেণি-বাংলা (উপকরণ)', 'KKML-TLM-0527', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 303, '', '', 'Active', 1, '2023-08-29 07:19:07', 1, '2023-11-06 06:56:55'),
(528, '1', 'পঞ্চম শ্রেণি-গণিত (উপকরণ)', 'KKML-TLM-0528', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 428, '', '', 'Active', 1, '2023-08-29 07:19:30', 1, '2023-11-06 06:56:48'),
(529, '1', 'পঞ্চম শ্রেণি-ইংরেজি (উপকরণ)', 'KKML-TLM-0529', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 303, '', '', 'Active', 1, '2023-08-29 07:20:04', 1, '2023-11-06 06:56:41'),
(530, '1', 'পঞ্চম শ্রেণি-বাংলাদেশ ও বিশ্ব পরিচয় (উপকরণ)', 'KKML-TLM-0530', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 252, '', '', 'Active', 1, '2023-08-29 07:20:46', 1, '2023-11-06 06:56:29'),
(531, '1', 'পঞ্চম শ্রেণি-বিজ্ঞান (উপকরণ)', 'KKML-TLM-0531', 23, 28, 2, 3, 0, 325, 0, 10, 0, 0, 74, '', '', 'Active', 1, '2023-08-29 07:21:30', 1, '2023-11-06 06:56:16'),
(532, '1', 'প্রথম শ্রেণি -বাংলা (পাঠটীকা)', 'KKML-F-0532', 22, 148, 2, 2, 0, 110, 60, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 07:58:58', 1, '2023-10-09 13:36:31'),
(533, '1', 'প্রথম শ্রেণি -আইপিটি  ইংরেজি (পাঠটীকা)', 'KKML-F-0533', 22, 148, 2, 2, 0, 150, 70, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 07:59:53', 1, '2023-09-19 10:19:08'),
(534, '1', 'প্রথম শ্রেণি - গণিত (পাঠটীকা)', 'KKML-F-0534', 22, 148, 2, 2, 0, 130, 60, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:00:18', 1, '2023-09-19 10:20:44'),
(535, '1', 'দ্বিতীয় শ্রেণি-বাংলা (পাঠটীকা)', 'KKML-F-0535', 22, 148, 2, 2, 0, 120, 60, 0, 0, 0, 400, '', '', 'Active', 1, '2023-08-29 08:01:31', 60, '2023-11-11 09:38:28'),
(536, '1', 'দ্বিতীয় শ্রেণি-আইপিটি ইংরেজি (পাঠটীকা)', 'KKML-F-0536', 22, 148, 2, 2, 0, 150, 70, 0, 0, 0, 8, '', '', 'Active', 1, '2023-08-29 08:02:20', 60, '2023-11-11 09:38:59'),
(537, '1', 'দ্বিতীয় শ্রেণি-গণিত (পাঠটীকা)', 'KKML-F-0537', 22, 148, 2, 2, 0, 130, 60, 0, 0, 0, 100, '', '', 'Active', 1, '2023-08-29 08:02:45', 60, '2023-11-11 09:39:19'),
(538, '1', 'তৃতীয় শ্রেণি-বাংলা (পাঠটীকা)', 'KKML-F-0538', 22, 148, 2, 2, 0, 140, 60, 0, 0, 0, 150, '', '', 'Active', 1, '2023-08-29 08:03:24', 60, '2023-11-11 09:39:42'),
(539, '1', 'তৃতীয় শ্রেণি- আইপিটি ইংরেজি (পাঠটীকা)', 'KKML-F-0539', 22, 148, 2, 2, 0, 150, 85, 10, 0, 0, 140, '', '', 'Active', 1, '2023-08-29 08:04:24', 60, '2023-11-11 09:39:57'),
(540, '1', 'তৃতীয় শ্রেণি-গণিত (পাঠটীকা)', 'KKML-F-0540', 22, 148, 2, 2, 0, 130, 60, 10, 0, 0, 270, '', '', 'Active', 1, '2023-08-29 08:04:53', 60, '2023-11-11 09:40:23'),
(541, '1', 'তৃতীয় শ্রেণি-বাংলাদেশ ও বিশ্ব পরিচয় (পাঠটীকা)', 'KKML-F-0541', 22, 148, 2, 2, 0, 130, 60, 10, 0, 0, 420, '', '', 'Active', 1, '2023-08-29 08:05:43', 60, '2023-11-11 09:40:59'),
(542, '1', 'তৃতীয় শ্রেণি-বিজ্ঞান (পাঠটীকা)', 'KKML-F-0542', 22, 148, 2, 2, 0, 130, 60, 10, 0, 0, 510, '', '', 'Active', 1, '2023-08-29 08:06:13', 60, '2023-11-11 09:41:20'),
(543, '1', 'চতুর্থ শ্রেণি-বাংলা (পাঠটীকা)', 'KKML-F-0543', 22, 148, 2, 2, 0, 140, 60, 10, 0, 0, 8, '', '', 'Active', 1, '2023-08-29 08:06:47', 60, '2023-11-11 09:41:42'),
(544, '1', 'চতুর্থ শ্রেণি-আইপিটি  ইংরেজি (পাঠটীকা)', 'KKML-F-0544', 22, 148, 2, 2, 0, 200, 85, 10, 0, 0, 60, '', '', 'Active', 1, '2023-08-29 08:07:25', 60, '2023-11-11 09:42:01'),
(545, '1', 'চতুর্থ শ্রেণি-গণিত (পাঠটীকা)', 'KKML-F-0545', 22, 148, 2, 2, 0, 160, 60, 10, 0, 0, 155, '', '', 'Active', 1, '2023-08-29 08:07:49', 60, '2023-11-11 09:42:50'),
(546, '1', 'চতুর্থ শ্রেণি-বাংলাদেশ ও বিশ্ব পরিচয় (পাঠটীকা)', 'KKML-F-0546', 22, 148, 2, 2, 0, 130, 60, 10, 0, 0, 180, '', '', 'Active', 1, '2023-08-29 08:08:37', 60, '2023-11-11 09:43:36'),
(547, '1', 'চতুর্থ শ্রেণি-বিজ্ঞান (পাঠটীকা)', 'KKML-F-0547', 22, 148, 2, 2, 0, 120, 60, 10, 0, 0, 112, '', '', 'Active', 1, '2023-08-29 08:09:11', 60, '2023-11-11 10:04:07'),
(548, '1', 'পঞ্চম শ্রেণি-বাংলা (পাঠটীকা)', 'KKML-F-0548', 22, 148, 2, 2, 0, 140, 60, 10, 0, 0, 40, '', '', 'Active', 1, '2023-08-29 08:09:43', 60, '2023-11-11 09:43:53'),
(549, '1', 'পঞ্চম শ্রেণি-আইপিটি  ইংরেজি (পাঠটীকা)', 'KKML-F-0549', 22, 148, 2, 2, 0, 200, 85, 10, 0, 0, 219, '', '', 'Active', 1, '2023-08-29 08:10:26', 60, '2023-11-11 09:44:11'),
(550, '1', 'পঞ্চম শ্রেণি-গণিত (পাঠটীকা)', 'KKML-F-0550', 22, 148, 2, 2, 0, 200, 60, 10, 0, 0, 180, '', '', 'Active', 1, '2023-08-29 08:10:46', 60, '2023-11-11 10:01:51'),
(551, '1', 'প্রথম শ্রেণি -বাংলাদেশ ও বিশ্ব পরিচয়  (পাঠটীকা)', 'KKML-F-0551', 22, 148, 2, 2, 0, 120, 60, 0, 0, 0, 1, '', '', 'Active', 1, '2023-08-29 08:11:32', 1, '2023-10-02 08:36:18'),
(552, '1', 'পঞ্চম শ্রেণি-বিজ্ঞান (পাঠটীকা)', 'KKML-F-0552', 22, 148, 2, 2, 0, 120, 60, 10, 0, 0, 100, '', '', 'Active', 1, '2023-08-29 08:12:06', 60, '2023-11-11 10:02:11'),
(553, '1', 'প্রাথমিক শিক্ষার লক্ষ্য-চার্ট', 'KKML-F-0553', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 26, '', '', 'Active', 1, '2023-08-29 08:16:24', 60, '2023-11-06 04:04:43'),
(554, '1', 'প্রাথমিক শিক্ষার উদ্দেশ্য-চার্ট', 'KKML-F-0554', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 23, '', '', 'Active', 1, '2023-08-29 08:17:06', 60, '2023-11-06 04:05:11'),
(555, '1', 'প্রান্তিক যোগ্যতার-চার্ট', 'KKML-F-0555', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 25, '', '', 'Active', 1, '2023-08-29 08:17:49', 60, '2023-11-06 04:05:31'),
(556, '1', 'বাংলা সংখ্যা গণনা - চার্ট', 'KKML-F-0556', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 2, '', '', 'Active', 1, '2023-08-29 08:18:32', 1, '2023-10-02 09:32:46'),
(557, '1', 'ইংরেজি সংখ্যা গণনা-চার্ট', 'KKML-F-0557', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 18, '', '', 'Active', 1, '2023-08-29 08:19:28', 60, '2023-11-06 04:16:06'),
(558, '1', 'গুণের ধারণা -চার্ট', 'KKML-F-0558', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 18, '', '', 'Active', 1, '2023-08-29 08:20:11', 60, '2023-11-06 04:16:35'),
(559, '1', 'ভাগের ধারণা -চার্ট', 'KKML-F-0559', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 15, '', '', 'Active', 1, '2023-08-29 08:20:45', 60, '2023-11-06 04:17:01'),
(560, '1', 'যোগের ধারণা চার্ট', 'KKML-F-0560', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 1, '', '', 'Active', 1, '2023-08-29 08:21:25', 60, '2023-11-06 04:20:48'),
(561, '1', 'বিয়োগের ধারণা চার্ট', 'KKML-F-0561', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 26, '', '', 'Active', 1, '2023-08-29 08:21:58', 60, '2023-11-11 05:01:05'),
(562, '1', 'ভগ্নাংশের ধারণা- চার্ট', 'KKML-F-0562', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 22, '', '', 'Active', 1, '2023-08-29 08:22:44', 60, '2023-11-06 04:21:12'),
(563, '1', 'সাত দিনের চার্ট', 'KKML-F-0563', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 6, '', '', 'Active', 1, '2023-08-29 08:23:12', 60, '2023-11-11 05:01:46'),
(564, '1', 'বার মাসের চার্ট', 'KKML-F-0564', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 08:23:39', 60, '2023-11-06 04:21:53'),
(565, '1', 'ছয় ঋতুর চার্ট', 'KKML-F-0565', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 10, '', '', 'Active', 1, '2023-08-29 08:24:07', 60, '2023-11-11 05:03:00'),
(566, '1', 'বাংলাদেশের পশুর চার্ট', 'KKML-F-0566', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 22, '', '', 'Active', 1, '2023-08-29 08:24:37', 60, '2023-11-06 04:25:02'),
(567, '1', 'বাংলাদেশের পাখির চার্ট', 'KKML-F-0567', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 08:25:04', 60, '2023-11-06 04:25:30'),
(568, '1', 'বাংলাদেশের মাছের চার্ট', 'KKML-F-0568', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 08:25:31', 60, '2023-11-06 04:25:50'),
(569, '1', 'বাংলাদেশের সবজির চার্ট', 'KKML-F-0569', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 14, '', '', 'Active', 1, '2023-08-29 08:27:25', 60, '2023-11-06 04:26:23'),
(570, '1', 'বাংলাদেশের ফলের চার্ট', 'KKML-F-0570', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:29:24', 1, '2023-11-06 03:47:01'),
(571, '1', 'বাংলাদেশের  ফুলের চার্ট', 'KKML-F-0571', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:30:02', 1, '2023-11-06 03:46:54'),
(572, '1', 'বাংলা বর্ণমালার চার্ট', 'KKML-F-0572', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 29, '', '', 'Active', 1, '2023-08-29 08:30:30', 60, '2023-11-11 05:03:59'),
(573, '1', 'জ্যামিতি চার্ট', 'KKML-F-0573', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 25, '', '', 'Active', 1, '2023-08-29 08:31:00', 60, '2023-11-06 04:27:04'),
(574, '1', 'ইংরেজি বর্ণমালার চার্ট', 'KKML-F-0574', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 29, '', '', 'Active', 1, '2023-08-29 08:31:55', 60, '2023-11-06 04:27:16'),
(575, '1', 'স্বরবর্ণের চার্ট', 'KKML-F-0575', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 24, '', '', 'Active', 1, '2023-08-29 08:32:31', 60, '2023-11-06 04:27:40'),
(576, '1', 'শিশু অধিকারের চার্ট', 'KKML-F-0576', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 35, '', '', 'Active', 1, '2023-08-29 08:33:15', 60, '2023-11-06 04:28:04'),
(577, '1', 'আরবী বর্ণমালার চার্ট', 'KKML-F-0577', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 11, '', '', 'Active', 1, '2023-08-29 08:34:07', 60, '2023-11-06 04:28:23'),
(578, '1', 'স্বাস্থ্য সুরক্ষার চার্ট', 'KKML-F-0578', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 3, '', '', 'Active', 1, '2023-08-29 08:34:46', 60, '2023-11-06 04:28:39'),
(579, '1', 'খাদ্য পুষ্টির চার্ট', 'KKML-F-0579', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 23, '', '', 'Active', 1, '2023-08-29 08:35:13', 60, '2023-11-06 04:29:01'),
(580, '1', 'নিরাপদ সড়কের চার্ট', 'KKML-F-0580', 23, 108, 2, 2, 0, 0, 0, 10, 0, 0, 15, '', '', 'Active', 1, '2023-08-29 08:35:42', 60, '2023-11-11 05:09:16'),
(581, '1', 'মুক্তিযোদ্ধা সেক্টর কমান্ডারের চার্ট', 'KKML-F-0581', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 24, '', '', 'Active', 1, '2023-08-29 08:36:27', 60, '2023-11-06 04:49:58'),
(582, '1', 'বীরশ্রেষ্ঠদের চার্ট', 'KKML-F-0582', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 12, '', '', 'Active', 1, '2023-08-29 08:37:05', 60, '2023-11-06 05:05:28'),
(583, '1', 'বুদ্ধিজীবিদের চার্ট', 'KKML-F-0583', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 23, '', '', 'Active', 1, '2023-08-29 08:37:43', 60, '2023-11-11 05:11:53'),
(584, '1', 'মাত্রাবিহীন এবং অর্ধমাত্রাযুক্ত বর্ণের চার্ট', 'KKML-F-0584', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 48, '', '', 'Active', 1, '2023-08-29 08:38:36', 1, '2023-11-06 03:45:24'),
(585, '1', 'যুক্তবর্ণ ভিবাজন চার্ট', 'KKML-F-0585', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 2, '', '', 'Active', 1, '2023-08-29 08:39:12', 1, '2023-11-06 03:45:17'),
(586, '1', 'মাত্রাযুক্ত বর্ণের চার্ট', 'KKML-F-0586', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:39:45', 1, '2023-11-06 03:45:07'),
(587, '1', 'গুণের নামতার চার্ট', 'KKML-F-0587', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 121, '', '', 'Active', 1, '2023-08-29 08:40:14', 1, '2023-11-06 03:44:51'),
(588, '1', 'শতকরা চার্ট', 'KKML-F-0588', 23, 108, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:40:37', NULL, '2023-08-29 08:40:37'),
(589, '1', 'লাভ ক্ষতি চার্ট', 'KKML-F-0589', 23, 108, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:41:03', NULL, '2023-08-29 08:41:03'),
(590, '1', 'তথ্য প্রবাহ চার্ট', 'KKML-F-0590', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 325, '', '', 'Active', 1, '2023-08-29 08:41:37', 60, '2023-11-11 05:14:45'),
(591, '1', 'গুণের নামতা ১ X ১০', 'KKML-F-0591', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:42:19', 1, '2023-11-21 04:42:23'),
(593, '1', 'যুক্ত বর্ণ চিনে নিই- যুক্তবর্ণ দিয়ে শব্দ তৈরি করি', 'KKML-F-0593', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:43:55', 1, '2023-11-06 03:43:57'),
(594, '1', 'আঁকিবুকি, স্বরবর্ণ ও ‘কার’ চিহ্ন লেখার কৌশল', 'KKML-F-0594', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 275, '', '', 'Active', 1, '2023-08-29 08:45:23', 60, '2023-11-11 05:15:12'),
(595, '1', 'ব্যঞ্জনবর্ণ লেখার কৌশল', 'KKML-F-0595', 23, 108, 2, 2, 0, 135, 0, 10, 0, 0, 100, '', '', 'Active', 1, '2023-08-29 08:46:11', 60, '2023-11-11 05:15:44'),
(596, '1', 'শিশুরা জীবন থেকে শিক্ষা গ্রহণ করে', 'KKML-F-0596', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 150, '', '', 'Active', 1, '2023-08-29 08:46:50', 60, '2023-11-11 05:16:02'),
(597, '1', 'Knowing Number 1-20', 'KKML-F-0597', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:47:24', 1, '2023-11-06 03:42:51'),
(598, '1', 'Learning Number ', 'KKML-F-0598', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 08:47:57', 1, '2023-11-06 03:42:42'),
(599, '1', 'The World Of Animals', 'KKML-F-0599', 23, 108, 2, 2, 0, 100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 09:49:24', 1, '2023-11-06 03:42:29'),
(600, '1', 'Computer Peripherals', 'KKML-F-0600', 23, 108, 2, 2, 0, 100, 0, 0, 0, 0, 275, '', '', 'Active', 1, '2023-08-29 09:50:02', 60, '2023-11-11 05:16:27'),
(601, '1', 'Solar System', 'KKML-F-0601', 23, 108, 2, 2, 0, 100, 0, 0, 0, 0, 200, '', '', 'Active', 1, '2023-08-29 09:50:36', 60, '2023-11-11 05:16:38'),
(602, '1', 'মানব দেহের চার্ট', 'KKML-F-0602', 23, 108, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 09:51:02', 1, '2023-11-06 03:41:54'),
(603, '1', 'আই টেস্ট চার্ট', 'KKML-F-0603', 23, 108, 2, 2, 0, 150, 0, 10, 0, 0, 56, '', '', 'Active', 1, '2023-08-29 09:51:48', 1, '2023-11-06 03:41:37'),
(604, '1', 'বাংলাদেশের ম্যাপ', 'KKML-F-0604', 23, 108, 2, 2, 0, 150, 0, 10, 0, 0, 100, '', '', 'Active', 1, '2023-08-29 09:52:17', 60, '2023-11-11 05:17:49'),
(605, '1', 'পৃথিবীর ম্যাপ', 'KKML-F-0605', 23, 108, 2, 2, 0, 150, 0, 10, 0, 0, 130, '', '', 'Active', 1, '2023-08-29 09:53:07', 60, '2023-11-11 05:18:05'),
(606, '1', 'বাংলাদেশের মানচিত্র (বই)', 'KKML-F-0606', 23, 108, 2, 2, 0, 100, 0, 0, 0, 0, 22, '', '', 'Active', 1, '2023-08-29 09:53:45', 60, '2023-11-11 05:18:35'),
(607, '1', 'পৃথিবীির মানচিত্র (বই)', 'KKML-F-0607', 23, 108, 2, 2, 0, 100, 0, 0, 0, 0, 14, '', '', 'Active', 1, '2023-08-29 09:55:23', 60, '2023-11-11 05:18:53'),
(608, '1', 'ঢাকা সিটি মানচিত্র', 'KKML-F-0608', 23, 108, 2, 2, 0, 100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 09:55:53', 1, '2023-11-06 03:40:50'),
(609, '1', 'সৌরজগত এর চার্ট', 'KKML-F-0609', 23, 108, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 09:56:38', 1, '2023-12-10 03:38:43'),
(610, '1', 'মানব কঙ্কাল', 'KKML-F-0610', 23, 108, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 09:57:29', 1, '2023-11-06 03:40:20'),
(611, '1', 'সার্কভূক্ত দেশসমূহের মানচিত্র (বই আকারে)', 'KKML-F-0611', 23, 108, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 09:58:26', 1, '2023-11-06 03:40:07'),
(612, '1', 'কবি কাজী নজরুল ইসলাম', 'KKML-F-0612', 23, 109, 2, 2, 0, 180, 0, 10, 0, 0, 30, '', '', 'Active', 1, '2023-08-29 10:00:14', 1, '2023-11-06 03:39:40'),
(613, '1', 'পল্লী কবি জসিম উদ্দীন ', 'KKML-F-0613', 23, 109, 2, 2, 0, 180, 0, 10, 0, 0, 27, '', '', 'Active', 1, '2023-08-29 10:01:10', 60, '2023-11-11 05:19:41'),
(614, '1', 'কবি সুফিয়া কামাল', 'KKML-F-0614', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 1, '', '', 'Active', 1, '2023-08-29 10:01:42', 60, '2023-11-11 05:20:06'),
(615, '1', 'কবি গোলাম মোস্তফা', 'KKML-F-0615', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:02:24', 1, '2023-11-06 03:38:30'),
(616, '1', 'মাইকেল মধুসূদন দত্ত', 'KKML-F-0616', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 10:03:30', 1, '2023-11-06 03:38:19'),
(617, '1', 'জীবনানন্দ দাস', 'KKML-F-0617', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 10:04:01', 1, '2023-11-06 03:38:13'),
(618, '1', 'শের-ই বাংলা এ.কে ফজলুল হক', 'KKML-F-0618', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 3, '', '', 'Active', 1, '2023-08-29 10:04:42', 60, '2023-11-11 05:21:15'),
(619, '1', 'মওলানা আবদুল হামিদ খান ভাসানী', 'KKML-F-0619', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:05:27', 1, '2023-11-06 03:37:59'),
(620, '1', 'বঙ্গবন্ধু শেখ মুজিবুর রহমান', 'KKML-F-0620', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:06:10', 1, '2023-11-06 03:37:52'),
(621, '1', 'শেখ হাসিনা', 'KKML-F-0621', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:06:33', 1, '2023-11-06 03:37:46'),
(622, '1', 'মাদার তেরেসা', 'KKML-F-0622', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 10:06:57', 1, '2023-11-06 03:37:38'),
(623, '1', 'রবীন্দ্রনাথ ঠাকুর', 'KKML-F-0623', 23, 109, 2, 2, 0, 180, 0, 10, 0, 0, 32, '', '', 'Active', 1, '2023-08-29 10:07:25', 60, '2023-11-11 05:22:23'),
(624, '1', 'বেগম রোকেয়া শাখাওয়াত', 'KKML-F-0624', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 2, '', '', 'Active', 1, '2023-08-29 10:07:58', 1, '2023-11-06 03:37:22'),
(625, '1', 'শরৎচন্দ্র চট্রোপাধ্যায়', 'KKML-F-0625', 23, 109, 2, 2, 0, 180, 0, 10, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 10:08:44', 1, '2023-11-06 03:37:13'),
(626, '1', 'কবি সুকান্ত ', 'KKML-F-0626', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:09:11', 1, '2023-11-06 03:36:50'),
(627, '1', 'কবি ফররুখ আহমেদ', 'KKML-F-0627', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:09:39', 1, '2023-11-06 06:24:01'),
(628, '1', 'শিল্পচার্য জয়নুল আবেদীন', 'KKML-F-0628', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 2, '', '', 'Active', 1, '2023-08-29 10:10:13', 1, '2023-11-06 06:23:53'),
(629, '1', 'হোসেন শহীদ সোহরাওয়ার্দী', 'KKML-F-0629', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:11:04', 1, '2023-11-06 06:23:47'),
(630, '1', 'বঙ্গবীর জেনারেল ওসমানী', 'KKML-F-0630', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:11:53', 1, '2023-11-06 06:23:40'),
(631, '1', 'জিয়াউর রহমান', 'KKML-F-0631', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:12:22', 1, '2023-11-06 06:23:25'),
(632, '1', 'বেগম খালেদা জিয়া', 'KKML-F-0632', 23, 109, 2, 2, 0, 180, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:13:03', 1, '2023-11-06 06:23:18'),
(633, '1', 'ওয়াশব্লক ব্যবহারে নির্দেশনা', 'KKML-F-0633', 23, 109, 2, 2, 0, 180, 0, 5, 0, 0, 8, '', '', 'Active', 1, '2023-08-29 10:13:42', 1, '2023-11-06 06:23:10'),
(634, '1', 'জাতীয় স্মৃতিসৌধ  ( ৩ ফুট X ৪ ফুট)', 'KKML-F-0634', 23, 110, 2, 2, 0, 450, 0, 0, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 10:16:11', 60, '2023-11-11 05:23:22'),
(635, '1', 'জাতীয় শহীদ  মিনার', 'KKML-F-0635', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 10, '', '', 'Active', 1, '2023-08-29 10:27:37', 60, '2023-11-11 05:23:35'),
(636, '1', 'সিলেটের চা বাগানের দৃশ্য', 'KKML-F-0636', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 11, '', '', 'Active', 1, '2023-08-29 10:28:18', 60, '2023-11-11 05:23:58'),
(637, '1', 'সুরমা নদীর দৃশ্য', 'KKML-F-0637', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 10:28:52', 60, '2023-11-11 05:24:12'),
(638, '1', 'সুন্দরবনের দৃশ্য', 'KKML-F-0638', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 8, '', '', 'Active', 1, '2023-08-29 10:29:38', 1, '2023-11-06 06:21:43'),
(639, '1', 'জাতীয় মসজিদ (বাইতুল মোকারম)', 'KKML-F-0639', 23, 110, 2, 2, 0, 450, 0, 3, 0, 0, 3, '', '', 'Active', 1, '2023-08-29 10:30:48', 60, '2023-11-11 05:24:50'),
(640, '1', 'জাতীয় জাদুঘর', 'KKML-F-0640', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 10:31:43', 60, '2023-11-11 05:25:20'),
(641, '1', 'মহাস্থানগড়', 'KKML-F-0641', 23, 110, 2, 2, 0, 450, 0, 3, 0, 0, 3, '', '', 'Active', 1, '2023-08-29 10:32:25', 1, '2023-11-06 06:20:16'),
(642, '1', 'লালবাগ দুর্গ', 'KKML-F-0642', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 2, '', '', 'Active', 1, '2023-08-29 10:32:54', 1, '2023-11-06 06:20:07'),
(643, '1', 'পাহাড়পুর বিহার', 'KKML-F-0643', 23, 110, 2, 2, 0, 450, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 10:33:28', 1, '2023-11-06 06:34:53'),
(644, '1', 'ময়নামতি পাহাড়', 'KKML-F-0644', 23, 110, 2, 2, 0, 450, 0, 2, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 10:34:05', 1, '2023-11-06 06:34:46'),
(645, '1', 'আহসান মঞ্জিল', 'KKML-F-0645', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 1, '', '', 'Active', 1, '2023-08-29 10:34:36', 1, '2023-11-06 06:34:38'),
(646, '1', 'সুপ্রীম কোর্ট', 'KKML-F-0646', 23, 110, 2, 2, 0, 150, 0, 5, 0, 0, 8, '', '', 'Active', 1, '2023-08-29 10:35:18', 60, '2023-11-11 05:25:52'),
(647, '1', 'কমলাপুর রেলষ্টেশন', 'KKML-F-0647', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 10:36:52', 60, '2023-11-11 05:26:22'),
(648, '1', 'যমুনা সেতু', 'KKML-F-0648', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 10, '', '', 'Active', 1, '2023-08-29 10:37:24', 60, '2023-11-11 05:26:40'),
(649, '1', 'পদ্মা সেতু', 'KKML-F-0649', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 18, '', '', 'Active', 1, '2023-08-29 10:37:55', 60, '2023-11-11 05:26:58'),
(650, '1', 'সিটিজেন চার্টার', 'KKML-F-0650', 23, 110, 2, 2, 0, 450, 0, 5, 0, 0, 10, '', '', 'Active', 1, '2023-08-29 10:38:33', 60, '2023-11-11 05:27:12'),
(651, '1', 'বাংলাদেশের জাতীয় প্রতকি (2.5’ X 4\')', 'KKML-F-0651', 23, 111, 2, 2, 0, 350, 0, 5, 0, 0, 2, '', '', 'Active', 1, '2023-08-29 13:42:42', 1, '2023-11-06 06:32:17'),
(652, '1', ' শুদ্ধাচার  পিভিসি (2.5’ X 4\')', 'KKML-F-0652', 23, 111, 2, 2, 0, 350, 0, 5, 0, 0, 2, '', '', 'Active', 1, '2023-08-29 13:44:26', 1, '2023-11-06 06:32:05'),
(653, '1', 'শিশুকে বিদ্যালয়ে শারীরিক শাস্তি দিলে যা যা হয়  (2.5’ X 4\')', 'KKML-F-0653', 23, 111, 2, 2, 0, 350, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 13:45:58', 1, '2023-11-06 06:31:56'),
(654, '1', 'মক্তিযুদ্ধ কর্ণার  (2.5’ X 4\')', 'KKML-F-0654', 23, 111, 2, 2, 0, 350, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 13:46:40', 1, '2023-11-06 06:31:46'),
(655, '1', 'বঙ্গবন্ধু কর্ণার  পিভিসি (2.5’ X 4\')', 'KKML-F-0655', 23, 111, 2, 2, 0, 350, 0, 5, 0, 0, 9, '', '', 'Active', 1, '2023-08-29 13:47:27', 1, '2023-11-06 06:31:36'),
(656, '1', 'গণহত্যা কর্ণার  (2.5’ X 4\')', 'KKML-F-0656', 23, 111, 2, 2, 0, 350, 0, 5, 0, 0, 1, '', '', 'Active', 1, '2023-08-29 13:48:02', 1, '2023-11-06 06:31:25'),
(657, '1', '৭ই মার্চের ভাষণ  (2.5’ X 4\')', 'KKML-F-0657', 23, 111, 2, 2, 0, 350, 0, 5, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 13:48:42', 1, '2023-11-06 06:31:16'),
(658, '1', 'ভাষা শহীদ  (2’ X 3\')', 'KKML-F-0658', 23, 112, 2, 2, 0, 250, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 13:49:55', 1, '2023-11-06 06:31:00'),
(659, '1', 'বীরশ্রেষ্ঠ পিবিসি (2.’ X 3\')', 'KKML-F-0659', 23, 112, 2, 2, 0, 250, 0, 5, 0, 0, 3, '', '', 'Active', 1, '2023-08-29 13:50:33', 60, '2023-11-11 05:34:39'),
(660, '1', 'জাতীয় চার নেতা (2.’ X 3\')', 'KKML-F-0660', 23, 112, 2, 2, 0, 250, 0, 0, 0, 0, 30, '', '', 'Active', 1, '2023-08-29 13:51:13', 60, '2023-11-11 05:35:39'),
(661, '1', 'পাকিস্তানি বাহিনীর আত্মসমর্পন ও বিজয় (2.’ X 3\')', 'KKML-F-0661', 23, 112, 2, 2, 0, 250, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 13:52:31', 1, '2023-11-06 06:30:20'),
(662, '1', 'জাতীয় শুদ্ধাচার পরিপত্র- শিক্ষকদের আত্মজিজ্ঞাসামূলক বাণী (2.’ X 3\')', 'KKML-F-0662', 23, 112, 2, 2, 0, 250, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 13:54:03', 1, '2023-11-06 06:30:11'),
(663, '1', 'আব্রাহাম লিঙ্কনের চিঠি (2.’ X 3\')', 'KKML-F-0663', 23, 112, 2, 2, 0, 250, 0, 5, 0, 0, 1, '', '', 'Active', 1, '2023-08-29 13:56:29', 1, '2023-11-06 06:30:03'),
(664, '1', 'বিজ্ঞানী ও আবিস্কার (2.’ X 3\')', 'KKML-F-0664', 23, 112, 2, 2, 0, 250, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-29 13:57:08', 1, '2023-11-06 06:29:56'),
(665, '1', 'বর্ষবরণ উৎসব (3.’ X 5\')', 'KKML-F-0665', 23, 113, 2, 2, 0, 500, 0, 5, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 13:59:40', 60, '2023-11-11 05:36:15'),
(666, '1', 'মহান স্বাধীনতা ও জাতীয় দিবস (3.’ X 5\')', 'KKML-F-0666', 23, 113, 2, 2, 0, 550, 0, 5, 0, 0, 4, '', '', 'Active', 1, '2023-08-29 14:00:29', 60, '2023-11-11 05:37:26'),
(667, '1', 'মহান বিজয়  দিবস (3.’ X 5\')', 'KKML-F-0667', 23, 113, 2, 2, 0, 550, 0, 2, 0, 0, 18, '', '', 'Active', 1, '2023-08-29 14:01:04', 60, '2023-11-11 05:38:03'),
(668, '1', 'অমর একুশে ফেব্রুয়ারি ও আন্তর্জাতিক মাতৃভাষা দিবস', 'KKML-F-0668', 23, 113, 2, 2, 0, 550, 0, 2, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 14:02:17', 60, '2023-11-11 05:38:24'),
(669, '1', 'বই বিতরণ উৎসব (3.’ X 5\')', 'KKML-F-0669', 23, 113, 2, 2, 0, 550, 0, 5, 0, 0, 3, '', '', 'Active', 1, '2023-08-29 14:03:08', 60, '2023-11-11 05:39:58'),
(670, '1', 'জাতীয় প্রাথমিক শিক্ষা সপ্তাহ (3.’ X 5\')', 'KKML-F-0670', 23, 113, 2, 2, 0, 550, 0, 3, 0, 0, 6, '', '', 'Active', 1, '2023-08-29 14:03:52', 60, '2023-11-11 05:40:29'),
(671, '1', 'মা ও অভিভাবক সমাবেশ (3.’ X 5\')', 'KKML-F-0671', 23, 113, 2, 2, 0, 550, 0, 2, 0, 0, 12, '', '', 'Active', 1, '2023-08-29 14:04:41', 60, '2023-11-11 05:40:49'),
(672, '1', 'উঠোন বৈঠক', 'KKML-F-0672', 23, 113, 2, 2, 0, 550, 0, 2, 0, 0, 8, '', '', 'Active', 1, '2023-08-29 14:05:25', 60, '2023-11-11 05:43:52'),
(673, '1', 'জাতীয় শোক দিবস (3.’ X 5\')', 'KKML-F-0673', 23, 113, 2, 2, 0, 550, 0, 3, 0, 0, 7, '', '', 'Active', 1, '2023-08-29 14:05:57', 60, '2023-11-11 05:44:08'),
(674, '1', 'বঙ্গবন্ধুর জন্মদিন ও জাতীয় শিশু দিবস (3.’ X 5\')', 'KKML-F-0674', 23, 113, 2, 2, 0, 550, 0, 5, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 14:06:53', 60, '2023-11-11 05:44:30'),
(675, '1', 'বিদায় অনুষ্ঠান ( ৫ম শ্রেণির ) (3.’ X 5\')', 'KKML-F-0675', 23, 113, 2, 2, 0, 550, 0, 5, 0, 0, 5, '', '', 'Active', 1, '2023-08-29 14:07:40', 1, '2023-11-06 06:27:34'),
(676, '1', 'নির্দেশিকা কাঠি', 'KKML-F-0676', 23, 114, 2, 2, 0, 130, 0, 10, 0, 0, 30, '', '', 'Active', 1, '2023-08-29 14:08:46', 60, '2023-11-11 05:59:15'),
(677, '1', 'PS Plate 16\" X 20\"', 'KKML-R-0677', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:21:37', NULL, '2023-08-31 13:21:37'),
(678, '1', 'PS Plate 30\" X 38\"', 'KKML-R-0678', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:25:44', NULL, '2023-08-31 13:25:44'),
(679, '1', 'CTP Plate 30\" X 38\"', 'KKML-R-0679', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:26:24', NULL, '2023-08-31 13:26:24'),
(680, '1', 'PS Plate 29\" X 36\"', 'KKML-R-0680', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:26:56', NULL, '2023-08-31 13:26:56'),
(681, '1', 'CTP Plate 29\" X 36\"', 'KKML-R-0681', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:27:33', NULL, '2023-08-31 13:27:33'),
(682, '1', 'PS Plate 28\" X 36\"', 'KKML-R-0682', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:28:29', NULL, '2023-08-31 13:28:29'),
(683, '1', 'CTP Plate 28\" X 36\"', 'KKML-R-0683', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:28:50', NULL, '2023-08-31 13:28:50'),
(684, '1', 'PS Plate 27\" X 33\"', 'KKML-R-0684', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:29:21', NULL, '2023-08-31 13:29:21'),
(685, '1', 'CTP Plate 27\" X 33\"', 'KKML-R-0685', 7, 134, 2, 1, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:29:41', NULL, '2023-08-31 13:29:41'),
(686, '1', 'PS Plate 19\" X 26\"', 'KKML-R-0686', 7, 134, 2, 1, 0, 220, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:30:35', NULL, '2023-08-31 13:30:35'),
(687, '1', 'CTP Plate 19\" X 26\"', 'KKML-R-0687', 7, 134, 2, 1, 0, 220, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:30:54', NULL, '2023-08-31 13:30:54'),
(688, '1', 'PS Plate 16\" X 20\"', 'KKML-R-0688', 7, 134, 2, 1, 0, 130, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:31:30', NULL, '2023-08-31 13:31:30'),
(689, '1', 'CTP Plate 16\" X 20\"', 'KKML-R-0689', 7, 134, 2, 1, 0, 120, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:31:50', NULL, '2023-08-31 13:31:50'),
(690, '1', 'হুকেন রেক্সিন ৫৪ ইঞ্চি X ৩০ মিটার	', 'KKML-R-0690', 7, 135, 6, 1, 0, 5000, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:36:16', NULL, '2023-08-31 13:36:16'),
(691, '1', 'রেক্সিন ১৯ মিলি X ৫১ ইঞ্চি X ৪৪ মিটার	', 'KKML-R-0691', 7, 135, 6, 1, 0, 4000, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:42:07', NULL, '2023-08-31 13:42:07'),
(692, '1', 'ফয়েল ব্লক', 'KKML-R-0692', 7, 136, 2, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:43:18', NULL, '2023-08-31 13:43:18'),
(693, '1', 'এম্বোস ব্লক', 'KKML-R-0693', 7, 136, 2, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-08-31 13:43:58', NULL, '2023-08-31 13:43:58'),
(695, '1', 'সাক্ষ্য আইন', 'KKML-F-0232', 11, 65, 2, 2, 0, 700, 280, 10, 25, 0, 237, '', '', 'Active', 1, '2023-09-02 11:17:33', 1, '2023-10-03 13:34:31'),
(696, '1', 'প্রাক-প্রাথমিক ও প্রাথমিক শিক্ষক নিয়োগ মডেল টেস্ট', 'KKML-F-0696', 19, 27, 2, 2, 0, 250, 225, 10, 6, 0, 59, '', '', 'Active', 1, '2023-09-02 12:01:00', 60, '2023-11-11 04:04:04'),
(697, '1', 'এ্যাবাকাস- ১০০গুটি', 'KKML-TLM-0697', 23, 115, 2, 3, 0, 600, 600, 10, 0, 0, 85, '', '', 'Active', 1, '2023-09-02 13:06:34', 60, '2023-11-11 06:38:14'),
(698, '1', 'প্লাষ্টিকের বর্ণমালা-ইংরেজি', 'KKML-TLM-0698', 23, 114, 2, 3, 0, 150, 150, 0, 0, 0, 15, '', '', 'Active', 1, '2023-09-02 13:16:14', 60, '2023-11-11 06:00:03'),
(699, '1', 'প্লাষ্টিকের বর্ণমালা-বাংলা', 'KKML-F-0699', 23, 114, 2, 2, 0, 150, 150, 0, 0, 0, 14, '', '', 'Active', 1, '2023-09-02 13:18:45', 60, '2023-11-11 06:00:51'),
(700, '1', 'গিটার', 'KKML-F-0700', 30, 149, 2, 2, 0, 95, 0, 0, 0, 0, 4, '', '', 'Active', 1, '2023-09-02 13:19:19', 60, '2023-11-11 06:01:47'),
(701, '1', 'চাবিওয়ালা মাছ', 'KKML-F-0701', 23, 114, 2, 2, 0, 100, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:20:41', 1, '2023-09-03 06:26:20'),
(702, '1', 'লতা মাছ', 'KKML-F-0702', 23, 114, 2, 2, 0, 60, 60, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:21:19', NULL, '2023-09-02 13:21:19'),
(703, '1', 'জোকার মুখোশ', 'KKML-F-0703', 23, 114, 2, 2, 0, 40, 40, 10, 0, 0, 8, '', '', 'Active', 1, '2023-09-02 13:21:47', 60, '2023-11-11 07:41:49'),
(704, '1', 'ঝুড়ি বল (৪৮ পিচ)', 'KKML-F-0704', 23, 114, 2, 2, 0, 350, 350, 10, 0, 0, 5, '', '', 'Active', 1, '2023-09-02 13:23:03', 1, '2023-10-02 09:50:03'),
(705, '1', 'লুডু (বড় সাইজের)', 'KKML-F-0705', 23, 114, 2, 2, 0, 60, 60, 0, 0, 0, 7, '', '', 'Active', 1, '2023-09-02 13:23:44', 60, '2023-11-11 06:03:52'),
(706, '1', 'কাগজের ফুল', 'KKML-F-0706', 23, 114, 2, 2, 0, 35, 35, 10, 0, 0, 36, '', '', 'Active', 1, '2023-09-02 13:24:20', 60, '2023-11-11 06:04:24'),
(707, '1', 'পশু সেট চায়না', 'KKML-F-0707', 23, 114, 2, 2, 0, 300, 300, 10, 0, 0, 11, '', '', 'Active', 1, '2023-09-02 13:25:00', 60, '2023-11-11 06:04:44'),
(708, '1', 'বর্ণের ব্লক', 'KKML-F-0708', 23, 114, 2, 2, 0, 160, 160, 0, 0, 0, 6, '', '', 'Active', 1, '2023-09-02 13:25:44', 60, '2023-11-11 06:05:15'),
(709, '1', 'লাইটিং ঘড়ি', 'KKML-F-0709', 23, 114, 2, 2, 0, 200, 200, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:26:26', NULL, '2023-09-02 13:26:26'),
(710, '1', 'থালা বাটি (ছোট)', 'KKML-F-0710', 23, 114, 2, 2, 0, 170, 170, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:27:03', NULL, '2023-09-02 13:27:03'),
(711, '1', 'প্লাস্টিকের থালা বাটি -বড়', 'KKML-F-0711', 23, 114, 2, 2, 0, 250, 250, 10, 0, 0, 17, '', '', 'Active', 1, '2023-09-02 13:27:35', 60, '2023-11-11 06:06:10'),
(713, '1', 'ঢোল', 'KKML-F-0713', 23, 114, 2, 2, 0, 150, 150, 0, 0, 0, 5, '', '', 'Active', 1, '2023-09-02 13:29:24', 60, '2023-11-11 06:07:11'),
(714, '1', 'টেলিফোন', 'KKML-F-0714', 23, 114, 2, 2, 0, 200, 200, 10, 0, 0, 20, '', '', 'Active', 1, '2023-09-02 13:29:54', 1, '2023-10-02 10:26:18'),
(715, '1', 'টিয়া পাখি', 'KKML-F-0715', 23, 114, 2, 2, 0, 150, 150, 10, 0, 0, 12, '', '', 'Active', 1, '2023-09-02 13:30:25', 60, '2023-11-11 06:08:08'),
(716, '1', 'রাবারের বল', 'KKML-F-0716', 23, 114, 2, 2, 0, 70, 70, 10, 0, 0, 15, '', '', 'Active', 1, '2023-09-02 13:30:55', 60, '2023-11-11 06:08:24'),
(717, '1', 'ফুটবল-বড়', 'KKML-F-0717', 23, 114, 2, 2, 0, 350, 350, 10, 0, 0, 6, '', '', 'Active', 1, '2023-09-02 13:32:26', 60, '2023-11-11 06:09:10'),
(718, '1', 'ইলিশ মাছ', 'KKML-F-0718', 23, 114, 2, 2, 0, 200, 200, 10, 0, 0, 30, '', '', 'Active', 1, '2023-09-02 13:33:13', 1, '2023-10-02 10:27:05'),
(719, '1', 'সিংহ', 'KKML-F-0719', 23, 114, 2, 2, 0, 350, 350, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:33:46', NULL, '2023-09-02 13:33:46');
INSERT INTO `products` (`pid`, `compid`, `pName`, `pCode`, `catid`, `scatid`, `untid`, `ptid`, `pprice`, `rprice`, `sprice`, `alertq`, `showStock`, `showStockR`, `showStockF`, `warranty`, `image`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(720, '1', 'বড় নৌকা', 'KKML-F-0720', 23, 114, 2, 2, 0, 170, 170, 10, 0, 0, 10, '', '', 'Active', 1, '2023-09-02 13:34:29', 60, '2023-11-11 06:10:28'),
(721, '1', 'বড় গাড়ী', 'KKML-F-0721', 23, 114, 2, 2, 0, 170, 170, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:35:07', NULL, '2023-09-02 13:35:07'),
(722, '1', 'পfঞ্চ বল', 'KKML-F-0722', 23, 114, 2, 2, 0, 90, 90, 10, 0, 0, 17, '', '', 'Active', 1, '2023-09-02 13:35:42', 1, '2023-11-06 04:02:05'),
(723, '1', 'ডাক্তারি সরঞ্জম সেট', 'KKML-F-0723', 23, 114, 2, 2, 0, 250, 250, 10, 0, 0, 16, '', '', 'Active', 1, '2023-09-02 13:36:29', 60, '2023-11-11 06:11:18'),
(724, '1', 'জাতীয় পতাকা', 'KKML-F-0724', 23, 115, 2, 2, 0, 250, 250, 5, 0, 0, 8, '', '', 'Active', 1, '2023-09-02 13:37:02', 1, '2023-11-09 11:49:38'),
(725, '1', 'ক্রিকেট ব্যাট ও বল (প্লাষ্টিক)', 'KKML-F-0725', 23, 114, 2, 2, 0, 120, 120, 0, 0, 0, 9, '', '', 'Active', 1, '2023-09-02 13:38:16', 60, '2023-11-11 06:11:35'),
(726, '1', 'গণনা কাঠি (৫০পিচ)', 'KKML-F-0726', 23, 114, 2, 2, 0, 150, 150, 10, 0, 0, 77, '', '', 'Active', 1, '2023-09-02 13:39:01', 1, '2023-10-02 09:49:35'),
(727, '1', 'চুম্বক', 'KKML-F-0727', 23, 114, 2, 2, 0, 80, 80, 0, 0, 0, 6, '', '', 'Active', 1, '2023-09-02 13:39:31', 60, '2023-11-11 06:12:47'),
(728, '1', 'টেলিফোন (প্লাস্টিক)', 'KKML-F-0728', 23, 114, 2, 2, 0, 120, 120, 0, 0, 0, 4, '', '', 'Active', 1, '2023-09-02 13:40:37', 60, '2023-11-11 06:13:25'),
(729, '1', 'প্লাষ্টিকের  বাস', 'KKML-F-0729', 23, 114, 2, 2, 0, 120, 120, 10, 0, 0, 10, '', '', 'Active', 1, '2023-09-02 13:41:59', 1, '2023-10-02 10:59:37'),
(730, '1', 'প্লাষ্টিকের পানি মাপার কৌটা (২৫০ মি:গ্রা:)', 'KKML-F-0730', 23, 114, 2, 2, 0, 35, 35, 10, 0, 0, 1, '', '', 'Active', 1, '2023-09-02 13:42:48', 60, '2023-11-11 08:12:43'),
(731, '1', 'বিল্ডিং ব্লক (বড়)', 'KKML-F-0731', 23, 114, 2, 2, 0, 500, 500, 10, 0, 0, 7, '', '', 'Active', 1, '2023-09-02 13:43:38', 1, '2023-10-02 10:44:48'),
(732, '1', 'বিল্ডিং ব্লক (মাঝারি)', 'KKML-F-0732', 23, 114, 2, 2, 0, 350, 350, 0, 0, 0, 6, '', '', 'Active', 1, '2023-09-02 13:44:25', 60, '2023-11-11 06:13:53'),
(733, '1', 'বিল্ডিং ব্লক (ছোট)', 'KKML-F-0733', 23, 114, 2, 2, 0, 250, 250, 10, 0, 0, 36, '', '', 'Active', 1, '2023-09-02 13:48:33', 60, '2023-11-11 06:14:17'),
(734, '1', 'বোতাম - ১ বৈয়াম', 'KKML-F-0734', 30, 150, 1, 2, 0, 210, 210, 0, 0, 0, 31, '', '', 'Active', 1, '2023-09-02 13:52:48', 60, '2023-11-11 06:16:23'),
(735, '1', 'ম্যাগনিফাইং গ্লাস (বড়)', 'KKML-F-0735', 23, 114, 2, 2, 0, 350, 350, 10, 0, 0, 10, '', '', 'Active', 1, '2023-09-02 13:55:20', 60, '2023-11-11 06:16:41'),
(736, '1', 'ম্যাগনিফাইং গ্লাস (ছোট)', 'KKML-F-0736', 23, 114, 2, 2, 0, 250, 250, 10, 0, 0, 7, '', '', 'Active', 1, '2023-09-02 13:55:59', 1, '2023-10-02 10:52:14'),
(737, '1', 'কেঁচি', 'KKML-F-0737', 23, 114, 2, 2, 0, 150, 150, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:56:34', NULL, '2023-09-02 13:56:34'),
(738, '1', 'পাঝেল বর্ণমালা পরিচিতি', 'KKML-F-0738', 23, 114, 2, 2, 0, 300, 300, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 13:58:01', NULL, '2023-09-02 13:58:01'),
(739, '1', 'বর্ণ কার্ড -ইংরেজি ', 'KKML-F-0739', 23, 114, 9, 2, 0, 250, 5, 0, 0, 0, 656, '', '', 'Active', 1, '2023-09-02 13:58:44', 1, '2023-11-12 10:55:30'),
(741, '1', 'বঙ্গবন্ধু শেখ মুজিবুর রহমান (বাঁধাই ছবি)', 'KKML-F-0741', 23, 115, 2, 2, 0, 350, 350, 0, 0, 0, 62, '', '', 'Active', 1, '2023-09-02 14:17:38', 60, '2023-11-11 06:37:34'),
(742, '1', 'প্রধানমন্ত্রী শেখ হাসিনা (বাঁধাই ছবি)', 'KKML-F-0742', 23, 115, 2, 2, 0, 350, 350, 0, 0, 0, 91, '', '', 'Active', 1, '2023-09-02 14:18:36', 60, '2023-11-11 06:37:52'),
(744, '1', 'এ্যবাকাস (১০০গুটি)', 'KKML-F-0744', 23, 115, 2, 2, 0, 600, 600, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 14:20:12', NULL, '2023-09-02 14:20:12'),
(745, '1', 'জ্যামিতি বক্স (কাঠের)', 'KKML-F-0745', 23, 115, 2, 2, 0, 850, 850, 10, 0, 0, 1, '', '', 'Active', 1, '2023-09-02 14:20:49', 60, '2023-11-11 06:38:30'),
(746, '1', 'ফাস্ট এইড বক্স', 'KKML-F-0746', 23, 115, 2, 2, 0, 900, 900, 10, 0, 0, 11, '', '', 'Active', 1, '2023-09-02 14:23:24', 60, '2023-11-11 06:38:48'),
(747, '1', 'শিক্ষক এপ্রোন', 'KKML-F-0747', 23, 115, 2, 2, 0, 400, 300, 0, 0, 0, 30, '', '', 'Active', 1, '2023-09-02 14:25:27', 1, '2023-12-19 06:40:56'),
(748, '1', 'এপ্রোন প্রতি পিচ (বড়)', 'KKML-F-0748', 23, 115, 2, 2, 0, 350, 350, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-02 14:26:16', NULL, '2023-09-02 14:26:16'),
(749, '1', 'কাব  ড্রেসের শার্ট ', 'KKML-F-0749', 23, 123, 2, 2, 0, 860, 600, 10, 0, 0, 49, '', '', 'Active', 1, '2023-09-02 14:27:25', 1, '2023-10-02 11:09:46'),
(750, '1', 'মতামত (অভিযোগ ও পরামর্শ) বক্স', 'KKML-F-0750', 23, 115, 2, 2, 0, 800, 800, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 03:12:34', 1, '2023-09-03 06:26:36'),
(751, '1', 'বর্নবৃক্ষ (বর্ণসহ) -৫০ বর্ণ', 'KKML-F-0751', 23, 29, 2, 2, 0, 1400, 1400, 10, 0, 0, 29, '', '', 'Active', 1, '2023-09-03 03:16:04', 60, '2023-11-11 06:39:24'),
(752, '1', 'কর্ণার র‌্যাক  (প্লাস্টিক)', 'KKML-F-0752', 23, 115, 2, 2, 0, 600, 550, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 03:24:45', 1, '2023-11-21 04:53:38'),
(753, '1', 'জাতীয় শহীদ মিনারের মডেল', 'KKML-F-0753', 23, 29, 2, 2, 0, 1000, 1000, 0, 0, 0, 20, '', '', 'Active', 1, '2023-09-03 03:27:00', 60, '2023-11-11 06:41:05'),
(754, '1', 'জাতীয় স্মৃতিসৌধের মডেল', 'KKML-F-0754', 23, 29, 2, 2, 0, 1200, 1200, 10, 0, 0, 20, '', '', 'Active', 1, '2023-09-03 03:27:56', 60, '2023-11-11 06:41:37'),
(755, '1', 'ওয়েট মেশিন (ছোট)', 'KKML-F-0755', 23, 115, 2, 2, 0, 1300, 1300, 0, 0, 0, 3, '', '', 'Active', 1, '2023-09-03 03:28:32', 60, '2023-11-11 06:42:12'),
(756, '1', 'ওয়েট মেশিন (বড়)', 'KKML-F-0756', 23, 115, 2, 2, 0, 1650, 1650, 0, 0, 0, 4, '', '', 'Active', 1, '2023-09-03 03:30:18', 60, '2023-11-11 06:42:22'),
(757, '1', 'ড্রাম সেট -২৩”-১টি, ১৮”-১টি, ২৪”-১টি', 'KKML-F-0757', 23, 115, 2, 2, 0, 6500, 6500, 0, 0, 0, 1, '', '', 'Active', 1, '2023-09-03 03:34:14', 60, '2023-11-11 06:42:38'),
(758, '1', 'ড্রাম সেট - ২৩\"-১টি, ১৮\"-১টি, ২৪\"-১টি', 'KKML-F-0758', 23, 115, 2, 2, 0, 6500, 6500, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 03:49:51', NULL, '2023-09-03 03:49:51'),
(759, '1', '১০০০ গ্রাম বা ১ কেজি ওজন পিতালের ঘণ্টা', 'KKML-F-0759', 23, 115, 2, 2, 0, 1050, 1050, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 03:51:02', NULL, '2023-09-03 03:51:02'),
(760, '1', '১৫০০ গ্রাম বা ১১২ কেজি ওজন ‍পিতলের ঘণ্টা', 'KKML-F-0760', 23, 115, 2, 2, 0, 1600, 1600, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 03:56:21', NULL, '2023-09-03 03:56:21'),
(761, '1', '২০০০ গ্রাম বা ২ কেজি ওজন পিতলের ঘন্টা', 'KKML-F-0761', 23, 115, 2, 2, 0, 2100, 2100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 03:57:27', NULL, '2023-09-03 03:57:27'),
(762, '1', 'কাঠের হাতুড়ি (ঘণ্টার জন্য)', 'KKML-F-0762', 23, 115, 2, 2, 50, 170, 0, 0, 0, 0, 3, '', '', 'Active', 1, '2023-09-03 03:58:33', 60, '2023-11-11 06:42:53'),
(763, '1', 'শিক্ষক পরিচিতি বোর্ড', 'KKML-F-0763', 23, 115, 2, 2, 0, 50, 50, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 03:59:50', NULL, '2023-09-03 03:59:50'),
(764, '1', 'পুশপিণ বোর্ডের পিন (১ বক্স)', 'KKML-F-0764', 23, 115, 2, 2, 0, 150, 150, 0, 0, 0, 10, '', '', 'Active', 1, '2023-09-03 04:00:59', 60, '2023-11-11 06:43:30'),
(765, '1', 'হোয়াইট বোর্ড মার্কার (বড়)', 'KKML-TLM-0765', 23, 115, 2, 3, 0, 50, 50, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:01:52', 1, '2023-11-06 06:54:58'),
(766, '1', 'হোয়াইট বোর্ডের ডাস্টার (বড়)', 'KKML-F-0766', 23, 115, 2, 2, 0, 60, 60, 10, 0, 0, 48, '', '', 'Active', 1, '2023-09-03 04:02:49', 60, '2023-11-11 06:43:57'),
(767, '1', 'হোয়াইট বোর্ডের হুক', 'KKML-F-0767', 23, 115, 2, 2, 0, 20, 20, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:03:38', NULL, '2023-09-03 04:03:38'),
(768, '1', 'হোয়াইট বোর্ড স্টান্ড (বড়)', 'KKML-F-0768', 23, 115, 2, 2, 0, 1300, 1300, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:05:08', NULL, '2023-09-03 04:05:08'),
(770, '1', 'রঙ্গিন কাগজ (A4 Size) ১ পিচ', 'KKML-F-0770', 23, 115, 2, 2, 0, 5, 5, 10, 0, 0, 20, '', '', 'Active', 1, '2023-09-03 04:07:19', 1, '2023-10-02 10:58:27'),
(771, '1', 'খাতা , কলম', 'KKML-F-0771', 23, 115, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:07:56', 1, '2023-09-04 11:45:01'),
(772, '1', 'পরিচয় আইডি কার্ড', 'KKML-F-0772', 23, 115, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:08:53', 1, '2023-10-09 14:19:23'),
(773, '1', 'রঙ্গিন কাগজ (পোস্টার সাইজ ) ১০ পিচ', 'KKML-F-0773', 23, 115, 2, 2, 0, 150, 150, 10, 0, 0, 230, '', '', 'Active', 1, '2023-09-03 04:09:55', 1, '2023-10-02 10:20:29'),
(774, '1', 'আর্ট পেপার (২২ X ২৮ ) সাদা', 'KKML-F-0774', 23, 115, 2, 2, 0, 30, 30, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:10:51', NULL, '2023-09-03 04:10:51'),
(775, '1', 'মার্কর কালি', 'KKML-F-0775', 23, 115, 2, 2, 0, 70, 70, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:11:29', NULL, '2023-09-03 04:11:29'),
(776, '1', 'আর্ট পেপার (২২  X ২৮) রঙ্গিন', 'KKML-F-0776', 23, 115, 2, 2, 0, 40, 40, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:12:21', 1, '2023-09-04 11:45:31'),
(777, '1', 'শেখ হাসিনার আদরের শেখ রাসেল', 'KKML-F-0777', 22, 116, 2, 2, 0, 260, 260, 0, 0, 0, 79, '', '', 'Active', 1, '2023-09-03 04:29:46', 60, '2023-11-09 10:18:22'),
(778, '1', 'শেখ রাসেল ও বঙ্গবন্ধু', 'KKML-F-0778', 32, 156, 2, 2, 0, 140, 84, 0, 0, 0, 73, '', '', 'Active', 1, '2023-09-03 04:30:34', 60, '2023-11-09 10:30:10'),
(779, '1', 'শেখ রাসেল স্মরণে কবিতা', 'KKML-F-0779', 32, 156, 2, 2, 0, 140, 84, 0, 0, 0, 87, '', '', 'Active', 1, '2023-09-03 04:32:35', 60, '2023-11-09 10:22:07'),
(780, '1', 'রক্তাক্ত রাসেল ও ১৫ আগস্ট', 'KKML-F-0780', 32, 156, 2, 2, 0, 200, 120, 0, 0, 0, 93, '', '', 'Active', 1, '2023-09-03 04:33:34', 60, '2023-11-09 10:27:28'),
(781, '1', 'শেখ রাসেলের ছড়া', 'KKML-F-0781', 32, 156, 2, 2, 0, 140, 84, 0, 0, 0, 37, '', '', 'Active', 1, '2023-09-03 04:34:40', 60, '2023-11-11 06:58:07'),
(782, '1', 'শেখ রাসেল ও বঙ্গমাতা শেখ ফজিলাতুন্নেছা', 'KKML-F-0782', 32, 156, 2, 2, 0, 250, 150, 0, 0, 0, 58, '', '', 'Active', 1, '2023-09-03 04:35:52', 60, '2023-11-09 10:30:26'),
(783, '1', 'আমাদের বঙ্গবন্ধু ১ম ভাগ', 'KKML-F-0783', 32, 156, 2, 2, 0, 120, 72, 0, 0, 0, 115, '', '', 'Active', 1, '2023-09-03 04:42:47', 60, '2023-11-11 07:11:56'),
(784, '1', 'আমদের বঙ্গবন্ধু ২য় ভাগ', 'KKML-F-0784', 22, 116, 2, 2, 0, 195, 195, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 04:43:39', NULL, '2023-09-03 04:43:39'),
(785, '1', 'শেখ মুজিবের ছড়া', 'KKML-F-0785', 32, 156, 2, 2, 0, 140, 84, 0, 0, 0, 491, '', '', 'Active', 1, '2023-09-03 04:44:20', 60, '2023-11-09 10:17:44'),
(786, '1', 'শেখ রাসেলের গল্প সমগ্র', 'KKML-F-0786', 32, 156, 2, 2, 0, 160, 96, 0, 0, 0, 120, '', '', 'Active', 1, '2023-09-03 05:00:04', 60, '2023-11-09 10:29:28'),
(787, '1', 'শেখ রাসেলের গল্প কথা', 'KKML-F-0787', 32, 156, 2, 2, 0, 160, 96, 0, 0, 0, 213, '', '', 'Active', 1, '2023-09-03 05:00:59', 60, '2023-11-09 10:19:44'),
(788, '1', 'ইতিহাসে বঙ্গবন্ধু ও শেখ রাসেল', 'KKML-F-0788', 32, 156, 2, 2, 0, 250, 150, 0, 0, 0, 61, '', '', 'Active', 1, '2023-09-03 05:20:08', 60, '2023-11-09 10:21:31'),
(789, '1', 'বিশ্ব রেকর্ডে শেখ রাসেল', 'KKML-F-0789', 32, 156, 2, 2, 0, 250, 150, 0, 0, 0, 50, '', '', 'Active', 1, '2023-09-03 05:20:45', 60, '2023-11-09 10:23:23'),
(790, '1', 'শেখ রাসেল ও বুদ্ধিজীবি হত্যা', 'KKML-F-0790', 32, 156, 2, 2, 0, 250, 150, 0, 0, 0, 91, '', '', 'Active', 1, '2023-09-03 05:21:54', 60, '2023-11-09 10:22:14'),
(791, '1', 'মোবাইল সেট-১টি', 'KKML-F-0791', 23, 114, 9, 2, 0, 120, 120, 10, 0, 0, 13, '', '', 'Active', 1, '2023-09-03 05:26:00', 1, '2023-10-02 10:24:45'),
(792, '1', 'লাফানোর দড়ি', 'KKML-F-0792', 23, 114, 2, 2, 0, 40, 40, 0, 0, 0, 34, '', '', 'Active', 1, '2023-09-03 05:27:06', 1, '2023-12-12 11:34:42'),
(793, '1', 'নৌকা-  ছোট', 'KKML-F-0793', 23, 114, 2, 2, 0, 50, 50, 10, 0, 0, 13, '', '', 'Active', 1, '2023-09-03 05:27:58', 1, '2023-10-02 11:03:42'),
(794, '1', 'পশু-১ সেট', 'KKML-F-0794', 23, 114, 2, 2, 0, 200, 200, 10, 0, 0, 4, '', '', 'Active', 1, '2023-09-03 05:28:37', 1, '2023-10-02 10:44:00'),
(795, '1', 'ফলের সেট-১ সেট', 'KKML-F-0795', 23, 114, 2, 2, 0, 200, 200, 10, 0, 0, 1, '', '', 'Active', 1, '2023-09-03 05:29:14', 1, '2023-10-02 10:43:12'),
(796, '1', 'টেনিস বল-১ টি', 'KKML-F-0796', 23, 114, 2, 2, 0, 35, 35, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:29:47', NULL, '2023-09-03 05:29:47'),
(797, '1', 'পাজেল- ১টি', 'KKML-F-0797', 23, 114, 2, 2, 0, 70, 70, 10, 0, 0, 1, '', '', 'Active', 1, '2023-09-03 05:39:25', 60, '2023-11-11 07:13:05'),
(798, '1', 'বিন ব্যাগ- ১টি', 'KKML-F-0798', 23, 114, 2, 2, 0, 30, 30, 10, 0, 0, 72, '', '', 'Active', 1, '2023-09-03 05:40:13', 60, '2023-11-11 07:13:26'),
(799, '1', 'পুতুল বড় -১টি', 'KKML-F-0799', 23, 114, 2, 2, 0, 150, 150, 0, 0, 0, 4, '', '', 'Active', 1, '2023-09-03 05:41:09', 60, '2023-11-11 07:14:05'),
(800, '1', 'পুতুল-ছোট', 'KKML-F-0800', 23, 114, 2, 2, 0, 80, 80, 0, 0, 0, 10, '', '', 'Active', 1, '2023-09-03 05:42:06', 1, '2023-12-19 06:43:01'),
(801, '1', 'মোমপেন্সিল-১ বক্স', 'KKML-F-0801', 23, 114, 2, 2, 0, 100, 100, 0, 0, 0, 33, '', '', 'Active', 1, '2023-09-03 05:43:09', 60, '2023-11-11 07:14:49'),
(802, '1', 'পেন্সিল-১ ডজন', 'KKML-F-0802', 23, 114, 2, 2, 0, 100, 100, 10, 0, 0, 144, '', '', 'Active', 1, '2023-09-03 05:44:02', 1, '2023-10-02 11:04:38'),
(803, '1', 'আর্ট পেপার-সাদা', 'KKML-F-0803', 23, 114, 2, 2, 0, 30, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:45:07', 1, '2023-12-19 04:26:29'),
(804, '1', 'বাঁশের বাশি', 'KKML-F-0804', 23, 114, 2, 2, 0, 20, 20, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:46:00', 1, '2023-11-06 06:51:43'),
(805, '1', 'গামলা', 'KKML-F-0805', 23, 114, 2, 2, 0, 180, 180, 5, 0, 0, 7, '', '', 'Active', 1, '2023-09-03 05:46:55', 1, '2023-11-06 06:53:47'),
(806, '1', 'হাড়ি পাতিল কড়াই (এ্যালমুনিয়াম)-১ সেট', 'KKML-F-0806', 23, 114, 2, 2, 0, 220, 220, 10, 0, 0, 23, '', '', 'Active', 1, '2023-09-03 05:48:09', 1, '2023-10-02 10:23:42'),
(807, '4', '৬৫ জিএসএম ২৩’’ X ৩৬” সাদা কাগজ', 'KKML-R-0001', 4, 14, 3, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 17, '2023-09-03 05:48:55', NULL, '2023-09-03 05:48:55'),
(808, '1', 'গাড়ী (ছোট)-১ টি', 'KKML-F-0807', 23, 114, 2, 2, 0, 50, 50, 5, 0, 0, 12, '', '', 'Active', 1, '2023-09-03 05:49:08', 1, '2023-10-02 12:20:57'),
(809, '1', 'বাচ্চাদের হাতঘড়ি', 'KKML-F-0809', 23, 114, 2, 2, 0, 130, 130, 0, 0, 0, 18, '', '', 'Active', 1, '2023-09-03 05:49:55', 1, '2023-11-21 05:19:44'),
(810, '1', 'গল্পের বই', 'KKML-F-0810', 23, 114, 2, 2, 0, 80, 80, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:50:52', 1, '2023-11-21 05:19:53'),
(811, '1', 'ছাকনী', 'KKML-F-0811', 23, 114, 2, 2, 0, 25, 25, 0, 0, 0, 30, '', '', 'Active', 1, '2023-09-03 05:51:37', 1, '2023-12-12 11:32:46'),
(812, '1', 'ইরেজfর', 'KKML-F-0812', 23, 114, 2, 2, 0, 10, 10, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:52:26', 1, '2023-11-06 06:43:22'),
(813, '1', 'সার্পনার', 'KKML-F-0813', 23, 114, 2, 2, 0, 10, 10, 10, 0, 0, 100, '', '', 'Active', 1, '2023-09-03 05:53:09', 1, '2023-11-21 05:20:06'),
(814, '1', 'থালা, বাটি, গ্লাস (প্লাষ্টিক)', 'KKML-F-0814', 23, 114, 2, 2, 0, 250, 250, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:54:02', 1, '2023-11-21 05:20:17'),
(815, '1', 'জ্যামিতি সেট', 'KKML-F-0815', 23, 114, 9, 2, 0, 100, 100, 10, 0, 0, 48, '', '', 'Active', 1, '2023-09-03 05:54:44', 1, '2023-11-21 05:20:30'),
(817, '1', 'গ্লোব 505- 5', 'KKML-F-0817', 23, 117, 2, 2, 0, 500, 500, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:56:36', 1, '2023-10-09 13:27:21'),
(818, '1', 'গ্লোব 606-6', 'KKML-F-0818', 23, 117, 2, 2, 0, 650, 650, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 05:57:33', 1, '2023-10-09 13:27:10'),
(819, '1', 'শিশু শেখ রাসেল ও মুক্তিযুদ্ধ', 'KKML-F-0819', 32, 156, 2, 2, 0, 200, 120, 0, 0, 0, 64, '', '', 'Active', 1, '2023-09-03 06:00:12', 60, '2023-11-11 06:45:14'),
(820, '1', 'গ্লোব 606 DLX = 6 ', 'KKML-F-0820', 23, 117, 2, 2, 0, 700, 700, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 06:02:48', 1, '2023-10-09 13:26:51'),
(821, '1', ' গ্লোব 808=8', 'KKML-F-0821', 23, 117, 2, 2, 0, 800, 800, 0, 0, 0, 145, '', '', 'Active', 1, '2023-09-03 06:03:46', 1, '2023-10-02 12:29:53'),
(822, '1', 'গ্লোব 808 DLX (Bengali)= 8', 'KKML-F-0822', 23, 117, 2, 2, 0, 900, 900, 0, 0, 0, 216, '', '', 'Active', 1, '2023-09-03 06:05:05', 60, '2023-11-11 07:21:02'),
(823, '1', 'গ্লোব 1001 (English)=8', 'KKML-F-0823', 23, 117, 2, 2, 0, 1000, 1000, 0, 0, 0, 12, '', '', 'Active', 1, '2023-09-03 06:06:08', 60, '2023-11-11 07:32:37'),
(824, '1', 'গ্লোব 1001 DLX (Bangali)=10', 'KKML-F-0824', 23, 117, 2, 2, 0, 1100, 1100, 3, 0, 0, 12, '', '', 'Active', 1, '2023-09-03 06:07:50', 1, '2023-10-09 13:26:09'),
(825, '1', ' গ্লোব 2001 N D2X=12', 'KKML-F-0825', 23, 117, 2, 2, 0, 1350, 1350, 0, 0, 0, 64, '', '', 'Active', 1, '2023-09-03 06:08:46', 60, '2023-11-11 07:21:52'),
(826, '1', 'গ্লোব 2001 N = 12', 'KKML-F-0826', 23, 117, 2, 2, 0, 1350, 1350, 0, 0, 0, 52, '', '', 'Active', 1, '2023-09-03 06:13:01', 60, '2023-11-11 07:34:17'),
(827, '1', 'গ্লোব 2001 এন = 12', 'KKML-F-0827', 23, 117, 2, 2, 0, 1200, 1200, 0, 0, 0, 52, '', '', 'Active', 1, '2023-09-03 06:13:41', 60, '2023-11-11 07:35:16'),
(828, '1', 'পুশপিন  বোর্ড ২ \' X ২.৫\' ', 'KKML-F-0828', 23, 178, 2, 2, 0, 550, 550, 3, 0, 0, 2, '', '', 'Active', 1, '2023-09-03 06:18:02', 1, '2023-10-09 13:40:05'),
(829, '1', 'পুশপিন বোর্ড ২\' X ৩\' ', 'KKML-F-0829', 23, 178, 2, 2, 0, 660, 660, 3, 0, 0, 7, '', '', 'Active', 1, '2023-09-03 06:18:35', 60, '2023-11-11 07:36:39'),
(830, '1', 'পুশপিন বোর্ড ২.৫\' X ৪\'', 'KKML-F-0830', 23, 178, 2, 2, 0, 1100, 1100, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 06:19:35', 1, '2023-10-09 13:46:56'),
(831, '1', 'পুশপিন বোর্ড ৩ \' X ৪\' ', 'KKML-F-0831', 23, 178, 2, 2, 0, 1320, 1320, 5, 0, 0, 4, '', '', 'Active', 1, '2023-09-03 06:20:20', 60, '2023-11-11 07:36:55'),
(832, '1', 'হোয়াইট বোর্ড ২\' X ২.৫\'', 'KKML-F-0832', 23, 178, 2, 2, 0, 600, 600, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 06:21:08', 1, '2023-10-09 13:58:23'),
(833, '1', 'হোয়াইট বোর্ড ২ \' X ৩\' ', 'KKML-F-0833', 23, 178, 2, 2, 0, 720, 720, 2, 0, 0, 1, '', '', 'Active', 1, '2023-09-03 06:21:47', 1, '2023-10-09 13:58:55'),
(834, '1', 'হোয়াইট বোর্ড ২.৫\' X ৪\'', 'KKML-F-0834', 23, 178, 2, 2, 0, 900, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 06:22:33', 1, '2023-10-09 13:59:56'),
(835, '1', 'হোয়াইট বোর্ড ৩\' X ৪\' ', 'KKML-F-0835', 23, 178, 2, 2, 0, 1440, 0, 2, 0, 0, 1, '', '', 'Active', 1, '2023-09-03 06:23:13', 1, '2023-10-09 14:00:39'),
(836, '1', 'শিক্ষক পরিচিতি বোর্ড ২\' X ৩\' ', 'KKML-F-0836', 23, 178, 2, 2, 0, 1300, 1300, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 06:23:56', 1, '2023-10-09 14:01:58'),
(837, '1', 'ছাত্র -ছাত্রী হাজিরা রেজিস্টার (বড়) ১৩৬ জন', 'KKML-F-0837', 27, 137, 2, 2, 0, 65, 65, 0, 307, 0, 0, '', '', 'Active', 1, '2023-09-03 06:44:37', 60, '2023-11-04 04:09:02'),
(838, '1', 'ছাত্র -ছাত্রী হাজিরা রেজিস্টার (মাঝারি) ১০২জন', 'KKML-F-0838', 27, 137, 2, 2, 0, 60, 60, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 06:45:25', 60, '2023-11-04 04:09:53'),
(839, '1', 'ছাত্র -ছাত্রী হাজিরা রেজিস্টার (ছোট) ৬৮ জন', 'KKML-F-0839', 27, 137, 2, 2, 0, 50, 50, 10, 262, 0, 5750, '', '', 'Active', 1, '2023-09-03 06:46:19', 60, '2023-11-04 04:10:29'),
(840, '1', 'বেতন আদায় সহ ছাত্র-ছাত্রী হাজিরা রেজিস্টার -(বড়) ২ জুস', 'KKML-F-0840', 27, 137, 2, 2, 0, 65, 65, 20, 57, 0, 85, '', '', 'Active', 1, '2023-09-03 07:00:02', 60, '2023-11-04 04:15:55'),
(841, '1', 'বেতন আদায় সহ ছাত্র-ছাত্রী হাজিরা রেজিস্টার - (ছোট) ১ জুস', 'KKML-F-0841', 27, 137, 2, 2, 0, 50, 50, 0, 70, 0, 600, '', '', 'Active', 1, '2023-09-03 07:00:35', 60, '2023-11-04 04:16:49'),
(842, '1', 'শিক্ষক হাজিরা রেজিস্টার - (স্পেশাল )  ২ ০০ পৃষ্ঠা', 'KKML-F-0842', 27, 137, 2, 2, 0, 550, 550, 10, 30, 0, 0, '', '', 'Active', 1, '2023-09-03 07:02:06', 60, '2023-11-04 10:07:46'),
(843, '1', 'শিক্ষক হাজিরা রেজিস্টার (DC বড়) -৩ জুস', 'KKML-F-0843', 27, 137, 2, 2, 0, 75, 75, 0, 45, 0, 3, '', '', 'Active', 1, '2023-09-03 07:03:09', 60, '2023-11-04 04:19:23'),
(844, '1', 'শিক্ষক হাজিরা রেজিস্টার - (DC ছোট )১ জুস', 'KKML-F-0844', 27, 137, 2, 2, 0, 65, 65, 10, 40, 0, 89, '', '', 'Active', 1, '2023-09-03 07:04:26', 60, '2023-11-04 04:21:00'),
(845, '1', 'শিক্ষক হাজিরা রেজিস্টার - ( বড়) ২ জুস', 'KKML-F-0845', 27, 137, 2, 2, 0, 65, 65, 10, 106, 0, 1109, '', '', 'Active', 1, '2023-09-03 07:07:30', 60, '2023-11-04 04:24:13'),
(846, '1', 'শিক্ষক হাজিরা রেজিস্টার (ছোট)', 'KKML-F-0846', 27, 137, 2, 2, 0, 50, 50, 0, 92, 0, 2229, '', '', 'Active', 1, '2023-09-03 07:07:57', 60, '2023-11-04 04:24:58'),
(847, '1', 'শিক্ষক হাজিরা রেজিস্টার (নতুন ছুটির তালিকা সহ বড়)', 'KKML-F-0847', 27, 137, 2, 2, 0, 65, 65, 0, 86, 0, 0, '', '', 'Active', 1, '2023-09-03 07:08:51', 60, '2023-11-04 04:25:58'),
(848, '1', 'শিক্ষক হাজিরা রেজিস্টার (নতুন ছুটির তালিকা সহ ছোট)', 'KKML-F-0848', 27, 137, 2, 2, 0, 50, 50, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 07:09:46', 60, '2023-11-04 04:26:19'),
(849, '1', 'মাধ্যমিক ফলাফল (সেস্পশাল) ২০০ পৃষ্ঠা', 'KKML-F-0849', 27, 137, 2, 2, 0, 600, 600, 10, 3, 0, 40, '', '', 'Active', 1, '2023-09-03 07:11:01', 60, '2023-11-04 04:26:57'),
(850, '1', 'পরিক্ষার ফলাফল রেজিস্টার - (DC বড় ) ২ জুস', 'KKML-F-0850', 27, 137, 2, 2, 0, 75, 75, 0, 15, 0, 178, '', '', 'Active', 1, '2023-09-03 07:12:32', 60, '2023-11-04 04:27:53'),
(853, '1', 'পরিক্ষার ফলাফল রেজিস্টার - ( ছোট) ১ জুস', 'KKML-F-0853', 27, 137, 2, 2, 0, 50, 50, 0, 0, 0, 2186, '', '', 'Active', 1, '2023-09-03 07:14:31', 60, '2023-11-11 10:10:45'),
(854, '1', 'মূল্যায়ন রেজিস্টার-', 'KKML-F-0854', 27, 137, 2, 2, 0, 100, 100, 0, 45, 0, 195, '', '', 'Active', 1, '2023-09-03 07:15:15', 60, '2023-11-04 04:33:13'),
(855, '1', ' প্রতিবেদন রেজিস্টার -২ জুস', 'KKML-F-0855', 27, 137, 2, 2, 0, 150, 150, 10, 0, 0, 174, '', '', 'Active', 1, '2023-09-03 07:16:38', 1, '2023-10-02 07:08:05'),
(856, '1', 'শিক্ষার্থীদের শিকন অগ্রগতির প্রতিবেদন রেজিস্টার (ছোট)', 'KKML-F-0856', 27, 137, 2, 2, 0, 120, 120, 0, 84, 0, 174, '', '', 'Active', 1, '2023-09-03 07:17:06', 60, '2023-11-11 04:12:11'),
(857, '1', 'ছাত্র-ছাত্রী ভর্তি রেজিস্টার (স্পেশাল) ২০০ পৃষ্ঠা', 'KKML-F-0857', 27, 137, 2, 2, 0, 140, 140, 0, 27, 0, 0, '', '', 'Active', 1, '2023-09-03 07:18:17', 60, '2023-11-04 04:38:25'),
(858, '1', 'ছাত্র-ছাত্রী হাজিরা রেজিস্টার (ছোট) ৬৮ জন', 'KKML-F-0858', 27, 137, 2, 2, 0, 50, 50, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 07:19:07', 1, '2023-10-11 12:38:15'),
(859, '1', 'ভর্তি রেজিস্টার  ঝরে পড়া-১ জুস', 'KKML-F-0859', 27, 137, 2, 2, 0, 65, 0, 0, 67, 0, 549, '', '', 'Active', 1, '2023-09-03 07:30:37', 60, '2023-11-16 06:52:43'),
(860, '1', 'ভর্তি রেজিস্টার  (বড়) ২ জুস', 'KKML-F-0860', 27, 137, 2, 2, 0, 75, 0, 0, 0, 0, 1984, '', '', 'Active', 1, '2023-09-03 07:32:05', 60, '2023-11-16 06:53:04'),
(861, '1', 'নৈমিত্তিক ছুটি রেজিস্টার (বড়)', 'KKML-F-0861', 27, 137, 2, 2, 0, 65, 65, 0, 19, 0, 9, '', '', 'Active', 1, '2023-09-03 07:33:44', 60, '2023-11-04 05:18:39'),
(862, '1', 'ঘোড়া (ছোট)', 'KKML-F-0862', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 12, '', '', 'Active', 1, '2023-09-03 07:35:50', 60, '2023-11-11 07:51:25'),
(863, '1', 'নৈমিত্তিক ছুটি রেজিস্টার (ছোট)', 'KKML-F-0863', 27, 137, 2, 2, 0, 50, 50, 10, 37, 0, 282, '', '', 'Active', 1, '2023-09-03 08:18:44', 60, '2023-11-04 05:19:06'),
(864, '1', 'মনোহরি মজুদ রেজিস্টার- ৪ জুস', 'KKML-F-0864', 27, 137, 2, 2, 0, 0, 0, 10, 110, 0, 300, '', '', 'Active', 1, '2023-09-03 08:19:43', 60, '2023-11-04 05:20:24'),
(865, '1', 'মনোহরি মজুদ রেজিস্টার -১ জুস', 'KKML-F-0865', 27, 137, 2, 2, 0, 50, 50, 0, 57, 0, 434, '', '', 'Active', 1, '2023-09-03 08:20:12', 60, '2023-11-04 05:21:14'),
(866, '1', 'স্থানীয় দ্রব্যের মজুদ রেজিস্টার -২ জুস', 'KKML-F-0866', 27, 137, 2, 2, 0, 65, 65, 0, 71, 0, 100, '', '', 'Active', 1, '2023-09-03 08:21:41', 60, '2023-11-04 05:22:08'),
(867, '1', 'নোটিশ রেজিস্টার ২ জুস', 'KKML-F-0867', 27, 137, 2, 2, 0, 65, 65, 0, 77, 0, 216, '', '', 'Active', 1, '2023-09-03 08:22:14', 60, '2023-11-04 05:24:39'),
(868, '1', 'নোটিশ রেজিস্টার -স্কুল -১ জুস', 'KKML-F-0868', 27, 137, 2, 2, 0, 50, 50, 0, 73, 0, 351, '', '', 'Active', 1, '2023-09-03 08:22:43', 60, '2023-11-04 05:26:29'),
(869, '1', 'উপস্থিতি তথ্য রেকর্ড রেজিস্টার (বড়)', 'KKML-F-0869', 27, 137, 2, 2, 0, 65, 65, 0, 90, 0, 0, '', '', 'Active', 1, '2023-09-03 08:23:41', 60, '2023-11-04 05:27:21'),
(870, '1', 'উপস্থিতি তথ্য রেকর্ড রেজিস্টার (ছোট)', 'KKML-F-0870', 27, 137, 2, 2, 0, 50, 50, 0, 109, 0, 124, '', '', 'Active', 1, '2023-09-03 08:24:21', 60, '2023-11-04 05:27:49'),
(871, '1', 'মুভমেন্ট রেজিস্টার (বড়)', 'KKML-F-0871', 27, 122, 2, 2, 0, 65, 65, 0, 122, 0, 120, '', '', 'Active', 1, '2023-09-03 08:25:56', 60, '2023-11-04 05:28:32'),
(872, '1', 'মুভমেন্ট রেজিস্টার-১ জুস', 'KKML-F-0872', 27, 122, 2, 2, 0, 50, 50, 0, 32, 0, 262, '', '', 'Active', 1, '2023-09-03 08:27:05', 60, '2023-11-04 05:29:13'),
(873, '1', 'ছুটিরত শিক্ষকদের দায়িত্ব বন্টন রেজিস্টার - ২ জুস', 'KKML-F-0873', 27, 137, 2, 2, 0, 65, 65, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 08:28:07', 60, '2023-11-04 05:34:48'),
(874, '1', 'কাবদল রেজিস্টার-১ জুস', 'KKML-F-0874', 27, 137, 2, 2, 0, 50, 50, 0, 34, 0, 396, '', '', 'Active', 1, '2023-09-03 08:30:05', 60, '2023-11-04 05:38:57'),
(875, '1', 'প্যাক মিটিং রেজিস্টার- ১ জুস', 'KKML-F-0875', 27, 137, 2, 2, 0, 50, 50, 0, 66, 0, 751, '', '', 'Active', 1, '2023-09-03 08:31:14', 60, '2023-11-04 05:40:31'),
(876, '1', 'শিক্ষক বেতন রেজিস্টার (বড়)', 'KKML-F-0876', 27, 137, 2, 2, 0, 65, 65, 10, 87, 0, 250, '', '', 'Active', 1, '2023-09-03 08:31:58', 60, '2023-11-04 05:42:31'),
(877, '1', 'শিক্ষক বেতন রেজিস্টার - ১ জুস', 'KKML-F-0877', 27, 137, 2, 2, 0, 50, 50, 0, 87, 0, 3439, '', '', 'Active', 1, '2023-09-03 08:33:13', 60, '2023-11-11 04:19:18'),
(878, '1', 'ছাত্র বেতন আদায় রেজিস্টার -২ জুস', 'KKML-F-0878', 27, 137, 2, 2, 0, 65, 65, 0, 0, 0, 100, '', '', 'Active', 1, '2023-09-03 08:34:26', 60, '2023-11-11 04:19:57'),
(879, '1', 'ছাত্র বেতন আদায় রেজিস্টার -১ জুস', 'KKML-F-0879', 27, 137, 2, 2, 0, 50, 50, 10, 0, 0, 238, '', '', 'Active', 1, '2023-09-03 08:35:10', 60, '2023-11-11 04:20:45'),
(880, '1', 'জমা -খরচ রেজিস্টার , সাদা (বড়) ৩ জুস', 'KKML-F-0880', 27, 137, 2, 2, 0, 90, 90, 0, 36, 0, 295, '', '', 'Active', 1, '2023-09-03 08:36:02', 60, '2023-11-04 05:45:09'),
(881, '1', 'ক্যাশ রেজিস্টার - ২ জুস ', 'KKML-F-0881', 27, 137, 2, 2, 0, 65, 65, 0, 36, 0, 90, '', '', 'Active', 1, '2023-09-03 08:36:39', 60, '2023-11-04 05:45:59'),
(882, '1', 'ক্যাশ রেজিস্টার - ১ জুস', 'KKML-F-0882', 27, 137, 2, 2, 0, 50, 50, 0, 51, 0, 727, '', '', 'Active', 1, '2023-09-03 08:37:22', 60, '2023-11-04 05:46:43'),
(883, '1', 'বই বিতরণ  রেজিস্টার (বড়)', 'KKML-F-0883', 27, 137, 2, 2, 0, 65, 65, 0, 156, 0, 1060, '', '', 'Active', 1, '2023-09-03 08:39:32', 60, '2023-11-04 05:47:57'),
(884, '1', 'বই বিতরণ রেজিস্টার -১ জুস', 'KKML-F-0884', 27, 137, 2, 2, 0, 50, 50, 0, 170, 0, 3671, '', '', 'Active', 1, '2023-09-03 08:40:36', 60, '2023-11-04 05:49:09'),
(885, '1', 'মাধ্যমিক বই বিতরণ রেজিস্টার ২ জুস', 'KKML-F-0885', 27, 137, 2, 2, 0, 65, 65, 10, 80, 0, 171, '', '', 'Active', 1, '2023-09-03 08:41:40', 60, '2023-11-11 04:23:19'),
(886, '1', 'আইডিয়াল পাঠপরিকল্পনা রেজিস্টার -২ জুস', 'KKML-F-0886', 27, 137, 2, 2, 0, 65, 65, 0, 59, 0, 146, '', '', 'Active', 1, '2023-09-03 08:42:55', 60, '2023-11-04 05:52:43'),
(887, '1', 'আই পি টি রেজিস্টার -২ জুস', 'KKML-F-0887', 27, 137, 2, 2, 0, 65, 65, 0, 80, 0, 346, '', '', 'Active', 1, '2023-09-03 08:43:46', 60, '2023-11-04 06:02:25'),
(888, '1', 'আইডিয়াল পাঠটিকা খাতা', 'KKML-F-0888', 27, 137, 2, 2, 0, 60, 60, 0, 91, 0, 0, '', '', 'Active', 1, '2023-09-03 08:44:39', 60, '2023-11-04 06:07:02'),
(889, '1', 'সুবিধাভোগী রেজিস্টার  -২ জুস', 'KKML-F-0889', 27, 137, 2, 2, 0, 65, 65, 0, 153, 0, 759, '', '', 'Active', 1, '2023-09-03 08:45:22', 60, '2023-11-04 06:09:22'),
(890, '1', 'সুবিধাভোগী রেজিস্টার -১ জুস', 'KKML-F-0890', 27, 137, 2, 2, 0, 50, 50, 0, 341, 0, 3944, '', '', 'Active', 1, '2023-09-03 08:45:55', 60, '2023-11-04 06:10:07'),
(891, '1', 'উপবৃত্তি রেজিস্টার -২ জুস', 'KKML-F-0891', 27, 137, 2, 2, 0, 75, 75, 0, 36, 0, 106, '', '', 'Active', 1, '2023-09-03 08:46:43', 60, '2023-11-04 06:56:20'),
(892, '1', 'উপবৃত্তি রেজিস্টার -১ জুস', 'KKML-F-0892', 27, 137, 2, 2, 0, 65, 65, 0, 113, 0, 170, '', '', 'Active', 1, '2023-09-03 08:47:17', 60, '2023-11-04 06:56:43'),
(893, '1', 'রুল রেজিস্টার (স্পশাল) ৩০০ পৃষ্ঠা', 'KKML-F-0893', 27, 122, 2, 2, 0, 200, 200, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 08:48:20', 60, '2023-11-04 06:57:35'),
(894, '1', 'রুল রেজিস্টার (স্পশাল) ২০০ পৃষ্ঠা', 'KKML-F-0894', 27, 122, 2, 2, 0, 135, 135, 0, 54, 0, 0, '', '', 'Active', 1, '2023-09-03 08:48:51', 60, '2023-11-04 06:58:15'),
(895, '1', 'রুল রেজিস্টার (বড়)', 'KKML-F-0895', 27, 122, 2, 2, 0, 65, 86, 0, 0, 0, 161, '', '', 'Active', 1, '2023-09-03 08:49:54', 60, '2023-11-04 06:59:11'),
(896, '1', 'রুল রেজিস্টার -১ জুস', 'KKML-F-0896', 27, 122, 2, 2, 0, 50, 50, 0, 84, 0, 534, '', '', 'Active', 1, '2023-09-03 08:50:22', 60, '2023-11-04 06:59:43'),
(897, '1', 'প্রোফাইল রেজিস্টার (লেজার কাগজ)', 'KKML-F-0897', 27, 122, 2, 2, 0, 175, 175, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 08:51:20', 60, '2023-11-04 07:02:13'),
(898, '1', 'দৈনিক হাজিরা সংরক্ষণ রেজিস্টার ২ জুস', 'KKML-F-0898', 27, 122, 2, 2, 0, 75, 75, 0, 48, 0, 268, '', '', 'Active', 1, '2023-09-03 08:52:14', 60, '2023-11-04 07:04:29'),
(899, '1', 'দৈনিক হাজিরা সংরক্ষণ রেজিস্টার (DC ছোট)', 'KKML-F-0899', 27, 122, 2, 2, 0, 65, 65, 0, 0, 0, 163, '', '', 'Active', 1, '2023-09-03 08:52:52', 60, '2023-11-04 07:04:49'),
(900, '1', 'পরিদর্শক রেজিস্টার- স্কুল-২ জুস', 'KKML-F-0900', 27, 122, 2, 2, 0, 65, 65, 0, 0, 0, 64, '', '', 'Active', 1, '2023-09-03 08:53:22', 1, '2023-10-02 04:04:36'),
(901, '1', 'সভারকার্য বিবরণী রেজিস্টার ২ জুস', 'KKML-F-0901', 27, 122, 2, 2, 0, 65, 65, 0, 109, 0, 204, '', '', 'Active', 1, '2023-09-03 08:54:09', 60, '2023-11-04 07:08:44'),
(902, '1', 'সভারকার্য বিবরণী রেজিস্টার -১ জুস', 'KKML-F-0902', 27, 122, 1, 2, 0, 50, 50, 10, 77, 0, 1313, '', '', 'Active', 1, '2023-09-03 08:54:37', 60, '2023-11-04 07:09:13'),
(903, '1', 'শিশু জরিপ রেজিস্টার ১ জুস', 'KKML-F-0903', 27, 122, 1, 2, 0, 50, 50, 0, 84, 0, 3567, '', '', 'Active', 1, '2023-09-03 08:55:12', 60, '2023-11-04 07:10:04'),
(904, '1', 'কলামনার ক্যাশ বুক (স্পেশাল) ২০০ পৃষ্ঠা', 'KKML-F-0904', 27, 122, 2, 2, 0, 600, 600, 0, 2, 0, 37, '', '', 'Active', 1, '2023-09-03 08:56:18', 60, '2023-11-04 07:10:34'),
(905, '1', 'ছাড়পত্র রঙিন (১০০ পৃষ্ঠা)', 'KKML-F-0905', 27, 137, 2, 2, 0, 100, 100, 0, 21, 0, 0, '', '', 'Active', 1, '2023-09-03 08:57:15', 60, '2023-11-04 07:11:40'),
(906, '1', 'ছাড়পত্র রঙিন (৫০পৃষ্ঠা)', 'KKML-F-0906', 27, 137, 2, 2, 0, 55, 55, 0, 71, 0, 0, '', '', 'Active', 1, '2023-09-03 08:58:11', 60, '2023-11-04 07:12:05'),
(907, '1', 'প্রশংসাপত্র (রঙিন) 50 সিটের', 'KKML-F-0907', 27, 137, 2, 2, 0, 200, 200, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 09:00:22', 60, '2023-11-04 07:12:42'),
(908, '1', 'প্রশংসাপত্র (রঙিন) ২৫ সিটের', 'KKML-F-0908', 27, 137, 2, 2, 0, 100, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 09:01:10', NULL, '2023-09-03 09:01:10'),
(909, '1', 'পাঠোন্নতি বিবরণী (রঙিন কার্ড)', 'KKML-F-0909', 27, 137, 2, 2, 0, 10, 10, 0, 1210, 0, 0, '', '', 'Active', 1, '2023-09-03 09:02:42', 60, '2023-11-04 07:15:06'),
(910, '1', 'পাঠোন্নতি বিবরণী (সাদা কার্ড)', 'KKML-F-0910', 27, 137, 2, 2, 0, 10, 10, 0, 50, 0, 0, '', '', 'Active', 1, '2023-09-03 09:03:23', 60, '2023-11-11 04:29:24'),
(911, '1', ' ফলাফল  বিবরণী কার্ড', 'KKML-F-0911', 27, 137, 2, 2, 0, 10, 10, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-03 09:04:09', 60, '2023-11-04 07:26:09'),
(912, '1', 'হোমভিজিট ফরম (১০০ পৃষ্ঠা)', 'KKML-F-0912', 27, 122, 2, 2, 6, 100, 0, 0, 950, 0, 0, '', '', 'Active', 1, '2023-09-03 09:04:53', 60, '2023-11-04 07:27:34'),
(913, '1', 'ত্রৈমাসিক ফরম)', 'KKML-F-0913', 27, 137, 2, 2, 0, 4, 4, 0, 520, 0, 0, '', '', 'Active', 1, '2023-09-03 09:05:37', 60, '2023-11-11 04:31:02'),
(914, '1', 'test raw', 'KKML-R-0914', 4, 14, 3, 1, 5, 10, 7, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-04 13:47:59', NULL, '2023-09-04 13:47:59'),
(916, '1', 'শিক্ষক ডায়েরি', 'KKML-F-0916', 23, 138, 2, 2, 0, 450, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-05 10:22:01', 1, '2023-12-19 10:29:35'),
(917, '1', 'স্কুল ডায়েরি', 'KKML-F-0917', 23, 138, 2, 2, 0, 100, 0, 10, 0, 0, 117, '', 'Book_Cover_Mockup.png', 'Active', 1, '2023-09-05 10:35:08', 1, '2023-11-21 05:23:25'),
(918, '1', 'ইউনিফর্ম - ছাত্র', 'KKML-F-0918', 23, 123, 9, 2, 0, 0, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-05 11:55:04', 1, '2023-10-09 14:17:28'),
(920, '1', 'ক্ষতি বা বিনষ্টির জন্য মুজুরী কর্তন রেজিঃ { ফরম -৩৯, ধারা-১২৭, বিধি-১১৬(১)}', 'KKML-F-0920', 27, 122, 2, 2, 0, 80, 0, 10, 66, 0, 289, '', '', 'Active', 1, '2023-09-07 06:56:30', 60, '2023-11-04 07:36:39'),
(921, '1', 'ক্ষতি পূরণমূলক সাপ্তাহিক ছুটি রেজিঃ { ফরম -৩৩, ধারা বিধি-১০১(৬) }', 'KKML-F-0921', 27, 122, 2, 2, 0, 80, 0, 10, 61, 0, 0, '', '', 'Active', 1, '2023-09-07 06:58:36', 60, '2023-11-04 07:37:46'),
(922, '1', 'দৈনিক হাজিরা হাজিরা ও অধিকাল  কাজের রেজিঃ {  ফরম -৩৪, ধারা-১০৮(৩), বিধি -১০২(৪) }', 'KKML-F-0922', 27, 122, 2, 2, 0, 120, 0, 10, 0, 0, 192, '', '', 'Active', 1, '2023-09-07 07:01:37', 60, '2023-11-11 04:33:22'),
(923, '1', 'মজুরি রেজিঃ ও মজুরি স্লীপ রেজিঃ [ ফরম -৩৮, ধারা-১২১(৩), বিধি -১১১(১)]', 'KKML-F-0923', 27, 122, 2, 2, 0, 80, 0, 10, 57, 0, 70, '', '', 'Active', 1, '2023-09-07 07:03:57', 60, '2023-11-04 07:39:04'),
(924, '1', 'ক্রেন ও অন্যান্য উত্তোলন যন্ত্রপাতি রেজিঃ ২ জুস[ ধারা-৬৮(ক-৩) ও ৬৯ (১-গ) এবং বিধি-৬০ (১-ঘ)]', 'KKML-F-0924', 27, 122, 2, 2, 0, 80, 0, 10, 31, 0, 25, '', '', 'Active', 1, '2023-09-07 07:06:08', 60, '2023-11-04 07:39:39'),
(925, '1', 'অগ্নি নির্বাপন সংক্রান্ত প্রশিক্ষণ রেজিঃ [ ফরম -২২ক, ধারা-৬২(৮), বিধি-৫৫ (১০)]', 'KKML-F-0925', 27, 122, 2, 2, 0, 80, 0, 10, 33, 0, 0, '', '', 'Active', 1, '2023-09-07 07:07:39', 60, '2023-11-04 07:40:29'),
(926, '1', 'অগ্নি নির্বাপন মহড়া রেকর্ড সংক্রান্ত রেজিঃ ২ জুস [ফরম -২২ ক, ধারা-৬২(৮), বিধি -৫৫(১০)]', 'KKML-F-0926', 27, 122, 2, 2, 0, 80, 0, 10, 45, 0, 130, '', '', 'Active', 1, '2023-09-07 07:10:18', 60, '2023-11-04 07:41:06'),
(927, '1', 'চুন-কাম ও রং করিবার (পরিচ্ছন্নতা) রেজিঃ[ ধারা-৫১, ৫৯ ও ৯২, বিধি -৪৪ ও ৮৭ (৮-ঙ) তফসিল -২ এ দফা ৪(খ)]', 'KKML-F-0927', 27, 122, 2, 2, 0, 80, 0, 10, 29, 0, 236, '', '', 'Active', 1, '2023-09-07 07:12:37', 60, '2023-11-04 07:41:41'),
(928, '1', 'ছুটির রেজিঃ ও ছুটির বহি রেজি[ ধারা-১০,১১৫,১১৬,১১৭ এবং বিধি ২৪ ও ১০৮(১)]', 'KKML-F-0928', 27, 122, 2, 2, 0, 80, 0, 10, 59, 0, 459, '', '', 'Active', 1, '2023-09-07 07:14:19', 60, '2023-11-04 08:06:29'),
(929, '1', 'শ্রমিক নিয়োগ পত্র , পরিচয়পত্র, সার্ভিস বুক রেজিঃ ২ জুস [ফরম -৬-ক, ধারা-৫ ও ৬, বিধি ২৪ ও ১০৮(১)]', 'KKML-F-0929', 27, 122, 2, 2, 0, 80, 0, 10, 66, 0, 954, '', '', 'Active', 1, '2023-09-07 07:16:11', 60, '2023-11-04 08:07:58'),
(930, '1', 'শ্রমিক রেজিঃ ২ জুস [ ফরম -৮, ধারা-৯(১-২), বিধি-২৩(১', 'KKML-F-0930', 27, 122, 2, 2, 0, 80, 0, 10, 70, 0, 275, '', '', 'Active', 1, '2023-09-07 07:21:28', 60, '2023-11-04 08:11:16'),
(931, '1', 'প্রেসার ভেসেল পরীক্ষার রেজিঃ [ ফরম-২৫(ক) , ধারা-৭১, বিধি-৬২(৮)', 'KKML-F-0931', 27, 122, 2, 2, 0, 80, 0, 10, 40, 0, 25, '', '', 'Active', 1, '2023-09-07 07:23:55', 60, '2023-11-04 08:20:02'),
(932, '1', 'অগ্রিম ও উসুলের রেজিঃ [ ফরম -৪০, ধারা-১২৯, বিধি-১১৭(৩)]', 'KKML-F-0932', 27, 122, 2, 2, 0, 80, 0, 10, 47, 0, 161, '', '', 'Active', 1, '2023-09-07 07:26:07', 60, '2023-11-04 08:21:06'),
(933, '1', 'কিশোর শ্রমিকের রেজিঃ [ ফরম -১৫-১৫(ক) , ধারা-৩৪, ৩৬, ৩৭  ও ২৭৭, বিধি -৩৪(১) ও ৩৩৬(৪)]', 'KKML-F-0933', 27, 122, 2, 2, 0, 80, 0, 10, 23, 0, 0, '', '', 'Active', 1, '2023-09-07 08:22:28', 60, '2023-11-04 08:22:52'),
(934, '1', 'প্রসূতি সুবিধা গ্রহণকারদের রেজিঃ [ ফরম-১৯, ধারা-৪৭, বিধি -৩৯(৪)]', 'KKML-F-0934', 27, 122, 2, 2, 0, 80, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 08:24:08', NULL, '2023-09-07 08:24:08'),
(935, '1', 'জরিমানা রেজিস্ট্রার [ ফরম -১২, ধারা-২৫, বিধি-৩০]', 'KKML-F-0935', 27, 122, 2, 2, 0, 80, 0, 10, 68, 0, 0, '', '', 'Active', 1, '2023-09-07 08:25:34', 60, '2023-11-04 08:24:37'),
(936, '1', 'সুবিধা তহবিল হিসাবের রেজিঃ[ ফরম-৫৩, ধারা-১৫৫(৭) , বিধি-১৬২]', 'KKML-F-0936', 27, 122, 2, 2, 0, 80, 0, 10, 35, 0, 187, '', '', 'Active', 1, '2023-09-07 08:27:51', 60, '2023-11-04 08:25:17'),
(937, '1', 'দুর্ঘটনা ও বিপদজনক দুর্ঘটনা রেজিঃ [ ফরম-২৮, ধারা-৮০, বিধি-৭৩(১০]', 'KKML-F-0937', 27, 122, 2, 2, 0, 80, 0, 10, 32, 0, 384, '', '', 'Active', 1, '2023-09-07 08:29:09', 60, '2023-11-04 08:26:23'),
(938, '1', 'চলমান যান্ত্রপাতি বা শ্রমিক নিরাপত্তা রেজিঃ[ ফরম-২৩, ধারা-৬৪(১), ৭৮ (১-ক), ৭৯(ঘ), বিধি-৫৭(১), ৬৭(৩),', 'KKML-F-0938', 27, 122, 2, 2, 0, 80, 0, 10, 0, 0, 82, '', '', 'Active', 1, '2023-09-07 08:31:24', 60, '2023-11-11 04:45:57'),
(939, '1', 'মহিলা শ্রমিকের রাত্রিকালিন কাজের সম্মতি রেজিঃ [ ফরম -৩৬, ধারা-১০৯, বিধি-১০৩(৪)]', 'KKML-F-0939', 27, 122, 2, 2, 0, 80, 0, 10, 57, 0, 118, '', '', 'Active', 1, '2023-09-07 08:57:24', 60, '2023-11-04 08:34:35'),
(940, '1', 'হাজিরা রেজিঃ ফরম(গ) [বিধি-১৩]', 'KKML-F-0940', 27, 122, 2, 2, 0, 120, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 08:58:06', NULL, '2023-09-07 08:58:06'),
(941, '1', 'কর্মচারী হাজিরা রেজিঃ ডিসি -২ জুস', 'KKML-F-0941', 27, 122, 2, 2, 0, 120, 0, 10, 0, 0, 82, '', '', 'Active', 1, '2023-09-07 08:58:55', 1, '2023-10-02 04:08:55'),
(942, '1', 'কর্মচারী হাজিরা রেজিঃ -২ জুস', 'KKML-F-0942', 27, 122, 2, 2, 0, 80, 0, 10, 46, 0, 0, '', '', 'Active', 1, '2023-09-07 08:59:33', 60, '2023-11-04 08:40:01'),
(943, '1', 'পরিদর্শন রেজিস্টার কারখানা-২ জুস বহি [ ফরম-বি, বিধি-১২]', 'KKML-F-0943', 27, 122, 2, 2, 0, 80, 0, 10, 44, 0, 0, '', '', 'Active', 1, '2023-09-07 09:00:22', 60, '2023-11-11 04:48:08'),
(944, '1', 'বেতন রেজিঃ [ ফরম-ডি, বিধি-১৪]', 'KKML-F-0944', 27, 122, 2, 2, 0, 80, 0, 10, 27, 0, 0, '', '', 'Active', 1, '2023-09-07 09:01:17', 60, '2023-11-04 08:42:16'),
(945, '1', 'সবেতন ছুটি রেজিঃ [ ফরম-১৬, বিধি -৭৭]', 'KKML-F-0945', 27, 122, 2, 2, 0, 80, 0, 10, 76, 0, 34, '', '', 'Active', 1, '2023-09-07 09:02:08', 60, '2023-11-04 08:42:50'),
(946, '1', 'ওভারটাইম রেজিঃ [ সাপ্তাহিক  , ফরম-২, বিধি-৭০-(২)]', 'KKML-F-0946', 27, 122, 2, 2, 0, 80, 0, 10, 57, 0, 90, '', '', 'Active', 1, '2023-09-07 09:03:36', 60, '2023-11-04 08:43:19'),
(947, '1', 'ওভার টাইম রেজিঃ [ মাসিক-২  , ফরম-২, বিধি-৭৩-(২)]', 'KKML-F-0947', 27, 122, 2, 2, 0, 80, 0, 10, 0, 0, 570, '', '', 'Active', 1, '2023-09-07 09:04:47', 1, '2023-10-02 04:18:30'),
(948, '1', 'মাস্টার রোল রেজিঃ [ ফরম-৩,বিধি-১৭]', 'KKML-F-0948', 27, 122, 2, 2, 0, 80, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:05:31', NULL, '2023-09-07 09:05:31'),
(949, '1', 'শ্রমিকদের শ্রেণি বিন্যাস রেজিঃ[২০০৬ সনে ৪ ধারা দ্রষ্টব্য]', 'KKML-F-0949', 27, 122, 2, 2, 0, 80, 0, 10, 36, 0, 0, '', '', 'Active', 1, '2023-09-07 09:06:53', 60, '2023-11-04 08:46:09'),
(950, '1', 'বয়স্ক শ্রমিকদের রেজিঃ ২ জুস [ ফরম-১৪, বিধি-৭৩]', 'KKML-F-0950', 27, 122, 2, 2, 0, 80, 0, 10, 0, 0, 67, '', '', 'Active', 1, '2023-09-07 09:07:46', 1, '2023-10-02 04:05:15'),
(951, '1', 'সাভির্স বুক [ ফরম-৭, ধারা-৭ এবং বিধি ২০(১) ও (২) বাংলাদেশ গেজেট, সেপ্টেম্বর-২০২২)', 'KKML-F-0951', 27, 122, 2, 2, 0, 30, 0, 5, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:09:21', NULL, '2023-09-07 09:09:21'),
(952, '1', 'চাকরি বিধিমালার রেজিঃ [ ফরম-৪, ধারা-৩, বিধি-৪(১৫) দ্রষ্টব্য]', 'KKML-F-0952', 27, 122, 2, 2, 0, 80, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:10:30', 60, '2023-11-04 08:50:07'),
(953, '1', 'আদ্রতা রেজিঃ[ ফরম-২১, ধারা-৫৫, বিধি-৪৮, এবং তফসিল -১, এর দফা ৯৫-খ) ল দ্রষ্টব্য]', 'KKML-F-0953', 27, 122, 2, 2, 0, 40, 0, 5, 13, 0, 0, '', '', 'Active', 1, '2023-09-07 09:12:36', 60, '2023-11-04 08:52:36'),
(954, '1', 'চাকরির প্রত্যায়নপত্র [ ফরম-১৩, ধারা ৩১, বিধি-৩১ দ্রষ্ট্রব্য]', 'KKML-F-0954', 27, 122, 2, 2, 0, 25, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:14:16', NULL, '2023-09-07 09:14:16'),
(955, '1', 'প্রতিষ্ঠান বিবরণী ফরম -এ (২০০৬)', 'KKML-F-0955', 27, 122, 2, 2, 0, 25, 0, 5, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:15:03', NULL, '2023-09-07 09:15:03'),
(956, '1', 'বাষির্ক ও অর্ধ বার্ষিক রিটার্ন [ ফরম-৮০, ধারা-৩৩৩(খ), ভিধি-৩৬২(২) (ক)', 'KKML-F-0956', 27, 122, 2, 2, 0, 25, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:16:30', NULL, '2023-09-07 09:16:30'),
(957, '1', 'বার্ষিক রিটার্ন [ ফরম-৮১, ধারা-৩৩৩(খ), বিধি -৩৬২(২) (খ)]', 'KKML-F-0957', 27, 122, 2, 2, 0, 25, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:17:51', NULL, '2023-09-07 09:17:51'),
(958, '1', 'কাজের সময়সূচি [ ফরম-১৩, রুল-৭২, ৭৪]', 'KKML-F-0958', 27, 122, 2, 2, 0, 25, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:19:03', NULL, '2023-09-07 09:19:03'),
(959, '1', 'প্রাপ্ত বয়স্ক শ্রমিকের নোটিশ ফরম [ ফরম-৩৭, ধারা-১১১(৮), বিধি -১০৫(১)]', 'KKML-F-0959', 27, 122, 2, 2, 0, 25, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:20:29', NULL, '2023-09-07 09:20:29'),
(960, '1', 'মুসক ৬.৩ :২ পাতা', 'KKML-F-0960', 27, 122, 2, 2, 0, 230, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:21:31', NULL, '2023-09-07 09:21:31'),
(961, '1', 'মুসক ৬.৩ : ৩ পাতা', 'KKML-F-0961', 27, 122, 2, 2, 0, 250, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:22:50', NULL, '2023-09-07 09:22:50'),
(962, '1', 'মুসক ৬.৫ : ২ পাতা', 'KKML-F-0962', 27, 122, 2, 2, 0, 230, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:23:35', NULL, '2023-09-07 09:23:35'),
(963, '1', 'মুসক ৬. ২ .১ পাতা', 'KKML-F-0963', 27, 122, 2, 2, 0, 700, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:24:28', NULL, '2023-09-07 09:24:28'),
(964, '1', 'মুসক ৯.১', 'KKML-F-0964', 27, 122, 2, 2, 0, 230, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:25:01', NULL, '2023-09-07 09:25:01'),
(965, '1', 'শেয়ার খতিয়ান ২ জুস', 'KKML-F-0965', 27, 141, 2, 2, 0, 130, 0, 10, 0, 0, 161, '', '', 'Active', 1, '2023-09-07 09:26:34', 1, '2023-10-02 03:37:46'),
(966, '1', 'আমানতের খতিয়ান', 'KKML-F-0966', 27, 141, 2, 2, 0, 130, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:27:15', NULL, '2023-09-07 09:27:15'),
(967, '1', 'টাকা ধারের খতিয়ান (ঋণ রেজিঃ)- ২ জুস', 'KKML-F-0967', 27, 141, 2, 2, 0, 130, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:27:58', 60, '2023-11-11 04:59:32'),
(968, '1', 'সাধারন খতিয়ান-২ জুস', 'KKML-F-0968', 27, 141, 2, 2, 0, 130, 0, 0, 54, 0, 0, '', '', 'Active', 1, '2023-09-07 09:28:32', 60, '2023-11-11 04:59:57'),
(969, '1', 'জমা খরচ রেজিঃ', 'KKML-F-0969', 27, 141, 2, 2, 0, 130, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:29:03', NULL, '2023-09-07 09:29:03'),
(970, '1', 'নোটিশ রেজিস্টার সমিতি -২ জুস', 'KKML-F-0970', 27, 141, 2, 2, 0, 130, 0, 0, 0, 0, 311, '', '', 'Active', 1, '2023-09-07 09:29:45', 1, '2023-10-02 03:36:54'),
(971, '1', 'সভার কার্যবিবরণী  রেজিঃ', 'KKML-F-0971', 27, 141, 2, 2, 0, 130, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:30:28', NULL, '2023-09-07 09:30:28'),
(972, '1', 'সভ্যগনের তালিকা ও মনোনীত ব্যক্তিদের রেজিঃ', 'KKML-F-0972', 27, 141, 2, 2, 0, 130, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-09-07 09:31:25', NULL, '2023-09-07 09:31:25'),
(973, '1', 'বেবি টেবিল', 'KKML-F-0973', 23, 115, 2, 2, 0, 300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-08 09:23:50', 1, '2023-09-17 04:10:06'),
(974, '1', 'বিসিএস ফুল সেট ', 'KKML-F-0974', 19, 26, 9, 2, 0, 8855, 2900, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-08 10:52:25', NULL, '2023-09-08 10:52:25'),
(977, '1', 'demo raw', 'KKML-R-0976', 4, 6, 2, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-08 19:11:09', 1, '2023-09-16 10:24:06'),
(978, '1', 'চরম ব্যর্থতা', 'KKML-F-0978', 10, 142, 2, 2, 0, 400, 160, 5, 9, 0, 94, '', '', 'Active', 1, '2023-09-10 05:20:38', 1, '2023-10-03 04:05:04'),
(979, '1', 'কালার কোডেড কোরআনুল কারীম ১৫ সূরা', 'KKML-F-0979', 10, 143, 2, 2, 0, 120, 100, 10, 26, 0, 2729, '', '', 'Active', 1, '2023-09-10 05:21:59', 1, '2023-10-03 04:07:13'),
(980, '1', 'সাইবার ক্রাইম', 'KKML-F-0980', 11, 144, 2, 2, 100, 400, 160, 10, 15, 0, 85, '', '', 'Active', 1, '2023-09-13 03:40:01', 60, '2023-11-09 11:01:23'),
(981, '1', 'জানুন পারিবারিক ৫০০ কানুন', 'KKML-F-0981', 11, 145, 2, 2, 150, 500, 200, 10, 9, 0, 23, '', '', 'Active', 1, '2023-09-13 03:42:31', 60, '2023-11-09 11:02:57'),
(983, '1', 'আল্লাহর সুন্দরতম ৯৯ নাম', 'KKML-F-0982', 9, 177, 1, 2, 0, 200, 0, 0, 0, 0, 715, '', '', 'Active', 1, '2023-09-16 05:30:35', 60, '2023-11-09 11:33:16'),
(984, '1', 'শিক্ষা উপকরণ (শিশু শ্রেণি থেকে পঞ্চম শ্রেণি)', 'KKML-F-0984', 23, 28, 9, 2, 0, 8355, 0, 10, 0, 0, 2, '', '', 'Active', 1, '2023-09-17 08:00:50', 1, '2023-10-02 09:12:37'),
(985, '1', 'শিক্ষা উপকরণ (প্রথম শ্রেণি থেকে পঞ্চম শ্রেণি)', 'KKML-F-0985', 23, 28, 9, 2, 0, 7375, 0, 10, 0, 0, 7, '', '', 'Active', 1, '2023-09-17 08:02:40', 1, '2023-10-02 09:12:21'),
(986, '1', 'এলুমিনিয়ামের হাড়ি, পাতিল, কড়াই,  কলস', 'KKML-F-0986', 30, 149, 2, 2, 70, 100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 06:47:31', 1, '2023-11-05 13:22:17'),
(987, '1', 'কল্পনার কর্ণার  সম্পূর্ণ সেট', 'KKML-F-0987', 30, 149, 9, 2, 0, 2000, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 07:00:42', 1, '2023-11-05 05:44:04'),
(988, '1', 'প্লাস্টিকের থালা বাটি, চামচ, গ্লাস', 'KKML-F-0988', 30, 149, 9, 2, 0, 135, 0, 10, 0, 0, 6, '', '', 'Active', 1, '2023-09-21 08:38:05', 60, '2023-11-11 07:38:24'),
(989, '1', 'প্লাস্টিকের আসবাবপত্র', 'KKML-F-0989', 30, 149, 9, 2, 100, 135, 0, 5, 0, 0, 6, '', '', 'Active', 1, '2023-09-21 08:39:30', 1, '2023-11-13 04:56:40'),
(990, '1', 'প্লাস্টিকের মোবাইল', 'KKML-F-0990', 30, 149, 9, 2, 70, 95, 0, 0, 0, 0, 32, '', '', 'Active', 1, '2023-09-21 08:40:59', 60, '2023-11-11 07:51:48'),
(992, '1', 'পুতুল (ছোট )', 'KKML-F-0992', 30, 149, 2, 2, 0, 60, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:02:55', NULL, '2023-09-21 09:02:55'),
(993, '1', 'পুতুল ( বড় )', 'KKML-F-0993', 30, 149, 2, 2, 0, 90, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:07:27', 1, '2023-11-05 05:29:11'),
(994, '1', 'টেনিস বল', 'KKML-F-0994', 30, 149, 2, 2, 0, 30, 0, 10, 0, 0, 15, '', '', 'Active', 1, '2023-09-21 09:08:17', 60, '2023-11-11 07:12:45'),
(995, '1', 'প্লাস্টিকের ফল সেট', 'KKML-F-0995', 30, 149, 9, 2, 80, 110, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:11:19', 1, '2023-11-05 13:22:31'),
(996, '1', 'প্লাস্টিকের গাড়ি-বাস', 'KKML-F-0996', 30, 149, 2, 2, 0, 120, 0, 0, 0, 0, 7, '', '', 'Active', 1, '2023-09-21 09:12:14', 60, '2023-11-11 08:12:27'),
(997, '1', 'প্লাস্টিকের পশু সেট', 'KKML-F-0997', 30, 149, 9, 2, 90, 120, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:13:44', 1, '2023-11-13 04:56:08'),
(998, '1', 'প্লাস্টিকের পাখি সেট', 'KKML-F-0998', 30, 149, 9, 2, 100, 120, 0, 10, 0, 0, 9, '', '', 'Active', 1, '2023-09-21 09:14:38', 1, '2023-10-02 11:48:58'),
(999, '1', 'প্লাস্টিকের মাছ-কিচেন সেট', 'KKML-F-0999', 30, 149, 2, 2, 0, 125, 0, 0, 0, 0, 10, '', '', 'Active', 1, '2023-09-21 09:16:55', 60, '2023-11-11 07:38:05'),
(1000, '1', 'প্লাস্টিকের ট্রাক', 'KKML-F-1000', 30, 149, 2, 2, 0, 150, 0, 10, 0, 0, 8, '', '', 'Active', 1, '2023-09-21 09:17:42', 60, '2023-11-11 08:12:09'),
(1001, '1', 'প্লাস্টিকের নৌকা', 'KKML-F-1001', 30, 149, 2, 2, 0, 100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:18:26', NULL, '2023-09-21 09:18:26'),
(1002, '1', 'প্লাস্টিকের হাত ঘড়ি', 'KKML-F-1002', 30, 149, 2, 2, 0, 95, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:19:18', NULL, '2023-09-21 09:19:18'),
(1003, '1', 'প্লাস্টিকের তৈরি কাঠি (৫০ পিচ)', 'KKML-F-1003', 30, 149, 9, 2, 0, 100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:22:46', NULL, '2023-09-21 09:22:46'),
(1004, '1', 'ট্যানগ্রাম', 'KKML-F-1004', 30, 150, 9, 2, 0, 480, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:33:06', 1, '2023-11-05 05:34:12'),
(1005, '1', 'পাজেল ', 'KKML-F-1005', 30, 150, 2, 2, 0, 110, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:33:48', 1, '2023-11-21 04:35:02'),
(1006, '1', 'বীন ব্যাগ', 'KKML-F-1006', 30, 150, 2, 2, 0, 30, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 09:40:49', NULL, '2023-09-21 09:40:49'),
(1007, '1', 'প্লাস্টিকের গামলা', 'KKML-F-1007', 30, 151, 2, 2, 0, 100, 0, 0, 0, 0, 18, '', '', 'Active', 1, '2023-09-21 09:43:12', 60, '2023-11-11 07:17:55'),
(1008, '1', 'প্লাস্টিকের লাইটিং মাছ (ইলিশ)', 'KKML-F-1008', 30, 151, 2, 2, 0, 150, 0, 0, 0, 0, 2, '', '', 'Active', 1, '2023-09-21 09:46:13', 60, '2023-11-11 06:10:01'),
(1009, '1', 'বিভিন্ন রঙ্গের পাথর/রঙ্গিন পাথর', 'KKML-F-1009', 30, 151, 9, 2, 0, 270, 0, 0, 0, 0, 29, '', '', 'Active', 1, '2023-09-21 09:47:44', 60, '2023-11-11 06:16:07'),
(1010, '1', 'বর্গাকার (১০ টি)', 'KKML-F-1010', 30, 150, 9, 2, 0, 270, 0, 0, 0, 0, 16, '', '', 'Active', 1, '2023-09-21 10:07:41', 1, '2023-11-25 09:30:25'),
(1011, '1', 'আয়তাকার (১০ টি)', 'KKML-F-1011', 30, 150, 9, 2, 0, 270, 0, 10, 0, 0, 23, '', '', 'Active', 1, '2023-09-21 10:08:17', 1, '2023-11-25 09:29:53'),
(1012, '1', 'ত্রিভুজ ', 'KKML-F-1012', 30, 150, 9, 2, 0, 27, 0, 10, 0, 0, 10, '', '', 'Active', 1, '2023-09-21 10:09:04', 1, '2023-11-18 09:05:25'),
(1013, '1', 'কলাম (১০ টি)', 'KKML-F-1013', 30, 150, 9, 2, 0, 270, 0, 0, 0, 0, 40, '', '', 'Active', 1, '2023-09-21 10:09:38', 1, '2023-11-25 09:30:48'),
(1014, '1', 'কিউভ', 'KKML-F-1014', 30, 150, 2, 2, 0, 110, 0, 0, 0, 0, 17, '', '', 'Active', 1, '2023-09-21 10:11:54', 60, '2023-11-11 07:42:08'),
(1015, '1', 'প্লাস্টিকের বিভিন্ন রঙ্গের বাটি ৪টি', 'KKML-F-1015', 30, 151, 2, 2, 0, 60, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 10:13:34', 1, '2023-11-05 13:30:28'),
(1016, '1', 'বিভিন্ন আকারের বোতল ৩টি (২৫০ মি:গ্রা:, ৫০০ মি:গ্রা:, ১০০০মি:গ্রা:)', 'KKML-F-1016', 30, 151, 9, 2, 0, 40, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 10:14:42', 1, '2023-11-05 13:31:17'),
(1017, '1', 'পানি মাপার কোঁটা ৩টি  (২৫০ মি:গ্রা:, ৫০০ মি:গ্রা:, ১০০০মি:গ্রা:)', 'KKML-F-1017', 30, 151, 9, 2, 0, 170, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 10:16:03', 1, '2023-11-05 13:33:02'),
(1018, '1', 'ক্রেয়ন বিভিন্ন রঙ্গের', 'KKML-F-1018', 30, 152, 9, 2, 0, 80, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 10:17:18', NULL, '2023-09-21 10:17:18'),
(1019, '1', 'পেন্সিল (১০ পিস)', 'KKML-F-1019', 30, 152, 1, 2, 0, 70, 0, 10, 0, 0, 31, '', '', 'Active', 1, '2023-09-21 10:18:08', 60, '2023-11-11 07:15:09'),
(1020, '1', 'রঙ্গিন কাগজ এ৪ (৫০ পিস)', 'KKML-F-1020', 30, 152, 1, 2, 0, 150, 0, 0, 0, 0, 7, '', '', 'Active', 1, '2023-09-21 10:19:07', 60, '2023-11-11 07:17:21'),
(1021, '1', 'মুখোশ', 'KKML-F-1021', 30, 152, 2, 2, 0, 40, 0, 0, 0, 0, 30, '', '', 'Active', 1, '2023-09-21 10:20:08', 60, '2023-11-11 06:02:30'),
(1022, '1', 'বর্নের কার্ড', 'KKML-F-1022', 30, 152, 9, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 10:20:51', 1, '2023-11-05 05:54:45'),
(1023, '1', 'সংখ্যা কার্ড (1 to 100)', 'KKML-F-1023', 30, 152, 9, 2, 0, 300, 0, 10, 0, 0, 215, '', '', 'Active', 1, '2023-09-21 10:25:02', 1, '2023-12-09 03:20:19'),
(1024, '1', 'আঁকার কর্নারের ১০টি শিশুতোষ বই', 'KKML-F-1024', 30, 152, 9, 2, 0, 600, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-21 10:43:44', 1, '2023-11-05 05:50:58'),
(1025, '1', 'মুজিব কোট', 'KKML-F-1025', 23, 123, 2, 2, 0, 400, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-26 07:25:10', NULL, '2023-09-26 07:25:10');
INSERT INTO `products` (`pid`, `compid`, `pName`, `pCode`, `catid`, `scatid`, `untid`, `ptid`, `pprice`, `rprice`, `sprice`, `alertq`, `showStock`, `showStockR`, `showStockF`, `warranty`, `image`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1026, '1', 'বিজ্ঞান বক্স ', 'KKML-F-1026', 23, 115, 2, 2, 0, 2990, 0, 10, 0, 0, 16, '', '', 'Active', 1, '2023-09-26 09:20:49', 1, '2023-11-21 05:22:59'),
(1027, '1', 'গণিত অফিম্পিয়ার্ড উপকরণ প্যাকেজ (১৩ পিস সেট)', 'KKML-F-1027', 23, 153, 9, 2, 0, 3300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-26 09:23:37', NULL, '2023-09-26 09:23:37'),
(1028, '1', 'গণিত অফিম্পিয়ার্ড উপকরণ প্যাকেজ (২১ পিস সেট)', 'KKML-F-1028', 23, 153, 9, 2, 0, 4900, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-26 09:24:11', NULL, '2023-09-26 09:24:11'),
(1029, '1', 'কল্পনার কর্ণার সম্পূর্ণ সেট', 'KKML-TLM-1029', 30, 149, 9, 3, 0, 2000, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-26 10:06:30', 1, '2023-11-06 06:54:37'),
(1030, '1', 'ব্লক ও নাড়াচাড়ার কর্ণার সম্পূর্ণ সেট', 'KKML-F-1030', 30, 150, 9, 2, 0, 2300, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-26 10:07:46', NULL, '2023-09-26 10:07:46'),
(1031, '1', 'বালি ও পানি কর্ণার সম্পূর্ণ সেট', 'KKML-F-1031', 30, 151, 9, 2, 0, 840, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-26 10:08:16', 1, '2023-11-05 05:32:25'),
(1032, '1', 'বই ও আঁকার কর্ণার সম্পূর্ণ সেট', 'KKML-F-1032', 30, 152, 9, 2, 0, 1460, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-26 10:09:18', 1, '2023-11-05 06:12:02'),
(1033, '1', 'বার্ষিক শিক্ষন পরিকল্পনা', 'KKML-F-1033', 22, 147, 2, 2, 0, 500, 400, 0, 0, 0, 3, '', '', 'Active', 1, '2023-09-27 05:15:56', 1, '2023-10-02 12:34:48'),
(1034, '1', 'কোরআন মাজিদ( With Arabic Text & English Translation)', 'KKML-F-1034', 9, 2, 2, 2, 0, 450, 400, 0, 0, 0, 0, '', '', 'Active', 1, '2023-09-27 06:42:33', NULL, '2023-09-27 06:42:33'),
(1035, '1', 'পকেট ব্যাচ', 'KKML-F-1035', 23, 123, 2, 2, 0, 12, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-01 05:41:55', NULL, '2023-10-01 05:41:55'),
(1036, '1', 'সোলডার ব্যাচ', 'KKML-F-1036', 23, 123, 2, 2, 0, 36, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-01 05:43:15', NULL, '2023-10-01 05:43:15'),
(1037, '1', 'লেজার প্রিন্ট টাই', 'KKML-F-1037', 23, 123, 2, 2, 0, 45, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-01 05:44:35', NULL, '2023-10-01 05:44:35'),
(1038, '1', 'নরমাল টাই', 'KKML-F-1038', 23, 123, 2, 2, 0, 40, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-01 05:45:45', NULL, '2023-10-01 05:45:45'),
(1039, '1', 'পরিক্ষার ফলাফল রেজিস্টার - ১ জুস নতুন', 'KKML-F-1039', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 27, '', '', 'Active', 1, '2023-10-02 04:22:51', NULL, '2023-10-02 04:22:51'),
(1040, '1', 'বেসরকারি শিক্ষা প্রতিষ্ঠানের রেজিস্টার-স্পেশাল', 'KKML-F-1040', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 42, '', '', 'Active', 1, '2023-10-02 06:06:18', NULL, '2023-10-02 06:06:18'),
(1041, '1', 'সেফটি রেকড রেজিস্টার', 'KKML-F-1041', 27, 122, 2, 2, 0, 0, 0, 10, 53, 0, 452, '', '', 'Active', 1, '2023-10-02 06:20:38', 60, '2023-11-04 08:58:35'),
(1042, '1', 'ভর্তি রেজিস্টার ঝরে পড়া ডিসি -৪ জুস', 'KKML-F-1042', 27, 137, 2, 2, 0, 0, 0, 10, 19, 0, 96, '', '', 'Active', 1, '2023-10-02 07:14:51', 60, '2023-11-04 04:47:47'),
(1043, '1', 'প্রতিবেদন রেজিস্টার ডিসি -৪ জুস', 'KKML-F-1043', 27, 122, 2, 2, 0, 0, 0, 10, 0, 0, 156, '', '', 'Active', 1, '2023-10-02 07:23:56', NULL, '2023-10-02 07:23:56'),
(1044, '1', 'পরিক্ষার ফলাফল রেজিস্টার-২ জুস পুরাতন', 'KKML-F-1044', 27, 137, 2, 2, 0, 0, 0, 10, 62, 0, 0, '', '', 'Active', 1, '2023-10-02 07:26:44', 60, '2023-11-11 10:12:23'),
(1045, '1', 'পঞ্চম শ্রেণি-বাংলাদেশ ও বিশ্ব পরিচয় (পাঠটীকা )', 'KKML-F-1045', 22, 148, 2, 2, 0, 0, 0, 10, 0, 0, 301, '', '', 'Active', 1, '2023-10-02 08:29:07', 60, '2023-11-11 10:02:24'),
(1046, '1', 'প্রাক প্রাথমিক শ্রেণি বাংলা', 'KKML-F-1046', 23, 28, 2, 2, 0, 0, 0, 10, 0, 0, 567, '', '', 'Active', 1, '2023-10-02 08:33:19', NULL, '2023-10-02 08:33:19'),
(1047, '1', 'প্রাক প্রাথমিক শ্রেণি ইংরেজি', 'KKML-F-1047', 23, 28, 2, 2, 0, 0, 0, 10, 0, 0, 428, '', '', 'Active', 1, '2023-10-02 08:34:57', NULL, '2023-10-02 08:34:57'),
(1048, '1', 'প্রাক প্রাথমিক শ্রেণি গণিত', 'KKML-F-1048', 23, 28, 2, 2, 0, 0, 0, 10, 0, 0, 480, '', '', 'Active', 1, '2023-10-02 08:35:29', NULL, '2023-10-02 08:35:29'),
(1049, '1', 'বাশের বাঁশি', 'KKML-F-1049', 30, 149, 2, 2, 0, 10, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-02 10:03:54', 1, '2023-10-09 12:05:32'),
(1050, '1', 'টেন গ্রাম ', 'KKML-F-1049', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 94, '', '', 'Active', 1, '2023-10-02 10:16:56', 60, '2023-11-11 07:45:51'),
(1051, '1', 'মুদ্রা পরিচিতি বোর্ড', 'KKML-F-1051', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 68, '', '', 'Active', 1, '2023-10-02 10:17:42', NULL, '2023-10-02 10:17:42'),
(1052, '1', 'বাটখারা', 'KKML-F-1052', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 4, '', '', 'Active', 1, '2023-10-02 10:18:19', NULL, '2023-10-02 10:18:19'),
(1053, '1', 'ঘড়ি দেখে সময় বলি', 'KKML-F-1053', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 21, '', '', 'Active', 1, '2023-10-02 10:22:00', NULL, '2023-10-02 10:22:00'),
(1054, '1', 'কেরাম + লুডু', 'KKML-F-1054', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 32, '', '', 'Active', 1, '2023-10-02 10:29:09', 60, '2023-11-11 08:38:05'),
(1055, '1', 'কেচি', 'KKML-F-1055', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 4, '', '', 'Active', 1, '2023-10-02 10:29:54', NULL, '2023-10-02 10:29:54'),
(1056, '1', 'ওজন মাপার মেশিন বড়', 'KKML-F-1056', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 1, '', '', 'Active', 1, '2023-10-02 10:31:17', NULL, '2023-10-02 10:31:17'),
(1057, '1', 'ওজন মাপার মেশিন ছোট', 'KKML-F-1057', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 2, '', '', 'Active', 1, '2023-10-02 10:32:12', NULL, '2023-10-02 10:32:12'),
(1058, '1', 'প্লাস্টিকের ব্যাট বল', 'KKML-F-1058', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 10, '', '', 'Active', 1, '2023-10-02 10:42:25', NULL, '2023-10-02 10:42:25'),
(1059, '1', 'প্লাস্টিকের সংখ্যা চুম্বক সহ', 'KKML-F-1059', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 8, '', '', 'Active', 1, '2023-10-02 10:48:33', 60, '2023-11-11 07:50:35'),
(1060, '1', 'স্কেল', 'KKML-F-1060', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 168, '', '', 'Active', 1, '2023-10-02 10:51:32', NULL, '2023-10-02 10:51:32'),
(1061, '1', 'ইরেজার', 'KKML-F-1061', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 168, '', '', 'Active', 1, '2023-10-02 10:53:26', NULL, '2023-10-02 10:53:26'),
(1062, '1', 'কিচেন সেট', 'KKML-F-1062', 23, 114, 9, 2, 0, 0, 0, 10, 0, 0, 4, '', '', 'Active', 1, '2023-10-02 10:55:04', NULL, '2023-10-02 10:55:04'),
(1063, '1', 'প্লাস্টিকের হাড়িপাতিল', 'KKML-F-1063', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 6, '', '', 'Active', 1, '2023-10-02 10:57:12', NULL, '2023-10-02 10:57:12'),
(1064, '1', 'পানি মাপার কৌটা- ৫০০ এম এল', 'KKML-F-1064', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 1, '', '', 'Active', 1, '2023-10-02 11:01:45', 60, '2023-11-11 08:13:03'),
(1065, '1', 'পানি মাপার কৌটা- ২৫০ এম এল', 'KKML-F-1065', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 12, '', '', 'Active', 1, '2023-10-02 11:02:25', NULL, '2023-10-02 11:02:25'),
(1066, '1', 'প্লাস্টিকের বোতল', 'KKML-F-1066', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 37, '', '', 'Active', 1, '2023-10-02 11:03:22', NULL, '2023-10-02 11:03:22'),
(1067, '1', 'কাব  ড্রেসের স্কার্ট', 'KKML-F-1067', 23, 123, 2, 2, 0, 0, 0, 10, 0, 0, 13, '', '', 'Active', 1, '2023-10-02 11:10:56', 60, '2023-11-11 06:40:41'),
(1068, '1', 'কাব  ড্রেসের প্যান্ট', 'KKML-F-1068', 23, 123, 2, 2, 0, 0, 0, 10, 0, 0, 3, '', '', 'Active', 1, '2023-10-02 11:11:44', NULL, '2023-10-02 11:11:44'),
(1069, '1', 'ক্ষুদে ডাক্তার ড্রেস', 'KKML-F-1069', 23, 123, 2, 2, 0, 350, 0, 10, 0, 0, 49, '', '', 'Active', 1, '2023-10-02 11:13:37', 1, '2023-12-19 06:37:15'),
(1070, '1', 'হলদে পাখির ড্রেস', 'KKML-F-1070', 23, 123, 2, 2, 0, 0, 0, 10, 0, 0, 11, '', '', 'Active', 1, '2023-10-02 11:14:41', 60, '2023-11-11 06:40:09'),
(1071, '1', 'জাতীয় সঙ্গীত ড্রেস', 'KKML-F-1071', 23, 123, 2, 2, 0, 0, 0, 10, 0, 0, 1, '', '', 'Active', 1, '2023-10-02 11:15:44', NULL, '2023-10-02 11:15:44'),
(1072, '1', 'জার্সি (সেট)', 'KKML-F-1072', 23, 123, 2, 2, 0, 0, 0, 5, 0, 0, 3, '', '', 'Active', 1, '2023-10-02 11:18:05', NULL, '2023-10-02 11:18:05'),
(1073, '1', 'সংখ্যা কার্ড- ইংরেজি', 'KKML-F-1073', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 567, '', '', 'Active', 1, '2023-10-02 11:22:41', NULL, '2023-10-02 11:22:41'),
(1074, '1', 'বর্ণ কার্ড বাংলা', 'KKML-F-1074', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 526, '', '', 'Active', 1, '2023-10-02 11:43:14', NULL, '2023-10-02 11:43:14'),
(1075, '1', 'সংখ্যা কার্ড বাংলা', 'KKML-F-1075', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 225, '', '', 'Active', 1, '2023-10-02 11:44:51', NULL, '2023-10-02 11:44:51'),
(1076, '1', 'কাপড়ের পুতুল বড়', 'KKML-F-1076', 23, 114, 2, 2, 0, 0, 0, 5, 0, 0, 8, '', '', 'Active', 1, '2023-10-02 11:47:24', NULL, '2023-10-02 11:47:24'),
(1077, '1', 'কাপড়ের পুতুল ছোট', 'KKML-F-1077', 23, 114, 2, 2, 0, 0, 0, 10, 0, 0, 16, '', '', 'Active', 1, '2023-10-02 11:48:06', NULL, '2023-10-02 11:48:06'),
(1078, '1', 'মুক্তিযুদ্ধের কর্ণার পিভিসি', 'KKML-F-1078', 23, 108, 2, 2, 0, 0, 0, 5, 0, 0, 30, '', '', 'Active', 1, '2023-10-02 11:59:20', 60, '2023-11-11 05:33:32'),
(1079, '1', 'সংসদ ভবন পিভিসি', 'KKML-F-1079', 23, 110, 2, 2, 0, 0, 0, 5, 0, 0, 9, '', '', 'Active', 1, '2023-10-02 12:07:58', NULL, '2023-10-02 12:07:58'),
(1080, '1', 'বৌদ্ধ বিহার-পিভিসি', 'KKML-F-1080', 23, 110, 2, 2, 0, 0, 0, 5, 0, 0, 1, '', '', 'Active', 1, '2023-10-02 12:10:31', NULL, '2023-10-02 12:10:31'),
(1081, '1', 'পরিদর্শন রেজিস্টার', 'KKML-F-1081', 27, 137, 2, 2, 0, 65, 0, 10, 59, 0, 114, '', '', 'Active', 1, '2023-10-03 06:01:47', 60, '2023-11-04 07:07:08'),
(1082, '1', 'ব্যঞ্জনবর্ণের চার্ট', 'KKML-F-1082', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-03 06:21:11', NULL, '2023-10-03 06:21:11'),
(1083, '1', 'ফলাফল কার্ড', 'KKML-F-1083', 27, 137, 2, 2, 0, 10, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-10-03 10:56:57', NULL, '2023-10-03 10:56:57'),
(1084, '1', 'বাঁশের বাশি', 'KKML-F-1084', 23, 114, 2, 2, 0, 15, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-04 04:20:49', NULL, '2023-10-04 04:20:49'),
(1085, '1', 'প্লাস্টিকের টেলিফোন', 'KKML-F-1085', 30, 149, 2, 2, 0, 95, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-04 04:28:35', NULL, '2023-10-04 04:28:35'),
(1086, '1', 'সড়ক দুর্ঘটনা মামলার তদন্ত', 'KKML-F-1086', 11, 59, 2, 2, 0, 450, 180, 10, 12, 0, 295, '', '', 'Active', 1, '2023-10-04 04:34:17', 60, '2023-11-09 11:26:21'),
(1087, '1', 'ম্যাগনেটিক ডিসপ্লে বোর্ড (ইংরেজি বর্ণমালা এবং সংখ্যা কার্ড সহ)', 'KKML-F-1087', 23, 0, 2, 2, 1300, 2000, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-10-04 09:57:54', 1, '2023-11-05 06:09:25'),
(1088, '1', 'শেখ রাসেল বুক কর্ণার সেট (১৫টি বই)', 'KKML-F-1088', 32, 156, 9, 2, 0, 2750, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:21:50', NULL, '2023-10-05 07:21:50'),
(1089, '1', 'শেখ হাসিনার আদরের শেখ রাসেল', 'KKML-F-1089', 32, 156, 2, 2, 0, 200, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:22:23', NULL, '2023-10-05 07:22:23'),
(1090, '1', 'শেখ রাসেল স্মৃতি এ্যালবাম', 'KKML-F-1090', 32, 158, 2, 2, 0, 2500, 1500, 0, 0, 0, 377, '', '', 'Active', 1, '2023-10-05 07:34:45', 60, '2023-11-11 05:27:54'),
(1091, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১', 'KKML-F-1091', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:36:24', NULL, '2023-10-05 07:36:24'),
(1092, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২', 'KKML-F-1092', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:40:41', NULL, '2023-10-05 07:40:41'),
(1093, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩', 'KKML-F-1093', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:41:51', NULL, '2023-10-05 07:41:51'),
(1094, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪', 'KKML-F-1094', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:42:33', NULL, '2023-10-05 07:42:33'),
(1095, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫', 'KKML-F-1095', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:43:32', NULL, '2023-10-05 07:43:32'),
(1096, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৬', 'KKML-F-1096', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:44:24', NULL, '2023-10-05 07:44:24'),
(1097, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৭', 'KKML-F-1097', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:45:02', NULL, '2023-10-05 07:45:02'),
(1098, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৮', 'KKML-F-1098', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:45:32', NULL, '2023-10-05 07:45:32'),
(1099, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -19', 'KKML-F-1099', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:47:53', 60, '2023-11-12 06:07:53'),
(1100, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২৬', 'KKML-F-1100', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:48:29', NULL, '2023-10-05 07:48:29'),
(1101, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২৭', 'KKML-F-1101', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:49:01', NULL, '2023-10-05 07:49:01'),
(1102, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩৮', 'KKML-F-1102', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:49:46', NULL, '2023-10-05 07:49:46'),
(1103, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩৯', 'KKML-F-1103', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:50:38', NULL, '2023-10-05 07:50:38'),
(1104, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪২', 'KKML-F-1104', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:51:14', NULL, '2023-10-05 07:51:14'),
(1105, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪৫', 'KKML-F-1105', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:51:39', NULL, '2023-10-05 07:51:39'),
(1106, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪৯', 'KKML-F-1106', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:52:15', NULL, '2023-10-05 07:52:15'),
(1107, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫১', 'KKML-F-1107', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:52:45', NULL, '2023-10-05 07:52:45'),
(1108, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫৩', 'KKML-F-1108', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:53:18', NULL, '2023-10-05 07:53:18'),
(1109, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫৪', 'KKML-F-1109', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:53:51', NULL, '2023-10-05 07:53:51'),
(1110, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫৭', 'KKML-F-1110', 32, 157, 2, 2, 0, 150, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 07:54:57', NULL, '2023-10-05 07:54:57'),
(1111, '1', 'মূদ্রা পরিচিতি চার্ট ', 'KKML-F-1111', 23, 108, 2, 2, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-05 08:20:46', NULL, '2023-10-05 08:20:46'),
(1112, '1', 'আইটেস্ট চার্ট', 'KKML-F-1112', 23, 108, 2, 2, 135, 135, 0, 0, 0, 0, 4, '', '', 'Active', 1, '2023-10-05 08:23:01', 60, '2023-11-11 05:16:57'),
(1113, '1', 'ছোটদের রবীন্দ্রাথ ', 'KKML-F-1113', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 08:57:40', NULL, '2023-10-07 08:57:40'),
(1114, '1', 'ছোটদের নজরুল', 'KKML-F-1114', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:01:32', NULL, '2023-10-07 09:01:32'),
(1115, '1', 'ছোটদের ঠাকুমার ঝুলি', 'KKML-F-1115', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:03:04', NULL, '2023-10-07 09:03:04'),
(1116, '1', 'ছোটদের ঈশাপের গল্প', 'KKML-F-1116', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:03:59', NULL, '2023-10-07 09:03:59'),
(1117, '1', 'টুনটুনির বই', 'KKML-F-1117', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:05:03', NULL, '2023-10-07 09:05:03'),
(1118, '1', 'ছোটদের মজার গল্প', 'KKML-F-1118', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:06:59', NULL, '2023-10-07 09:06:59'),
(1119, '1', 'টম এন্ড জেরি', 'KKML-F-1119', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:08:03', NULL, '2023-10-07 09:08:03'),
(1120, '1', 'মজার ধাঁধাঁ', 'KKML-F-1120', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:11:05', NULL, '2023-10-07 09:11:05'),
(1121, '1', 'মিনা রাজু', 'KKML-F-1121', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:11:45', NULL, '2023-10-07 09:11:45'),
(1122, '1', 'ছোট ছোট বিজ্ঞান', 'KKML-F-1122', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:12:31', NULL, '2023-10-07 09:12:31'),
(1123, '1', 'এক্সপেরিমেন্ট', 'KKML-F-1123', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:25:51', NULL, '2023-10-07 09:25:51'),
(1124, '1', 'বুদ্ধির খেলা', 'KKML-F-1124', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:27:50', NULL, '2023-10-07 09:27:50'),
(1125, '1', 'যতভূত ততভূত', 'KKML-F-1125', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:28:27', NULL, '2023-10-07 09:28:27'),
(1126, '1', 'সাদা ভূত', 'KKML-F-1126', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:29:40', NULL, '2023-10-07 09:29:40'),
(1127, '1', 'সেরা গোয়েন্দা', 'KKML-F-1127', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:30:24', NULL, '2023-10-07 09:30:24'),
(1128, '1', 'ডোরেমন', 'KKML-F-1128', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:30:57', NULL, '2023-10-07 09:30:57'),
(1129, '1', 'বিজ্ঞান ফুটেজ', 'KKML-F-1129', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:31:30', NULL, '2023-10-07 09:31:30'),
(1130, '1', 'অংক নিয়ে খেলা', 'KKML-F-1130', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:32:07', NULL, '2023-10-07 09:32:07'),
(1131, '1', 'অংক যত মজা তত', 'KKML-F-1131', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:32:39', NULL, '2023-10-07 09:32:39'),
(1132, '1', 'সুকুমার রায়', 'KKML-F-1132', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:33:14', NULL, '2023-10-07 09:33:14'),
(1133, '1', 'অ্যাডভেঞ্চার', 'KKML-F-1133', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:33:46', NULL, '2023-10-07 09:33:46'),
(1134, '1', 'ঈশ্বপের শ্রেষ্ঠ গল্প', 'KKML-F-1134', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:41:47', NULL, '2023-10-07 09:41:47'),
(1135, '1', 'বেগম রোকেয়া', 'KKML-F-1135', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 09:42:39', NULL, '2023-10-07 09:42:39'),
(1136, '1', 'গোপাল ভাড়', 'KKML-F-1136', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 10:03:03', NULL, '2023-10-07 10:03:03'),
(1137, '1', 'গল্পের আসর', 'KKML-F-1137', 22, 159, 2, 2, 0, 120, 100, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 10:03:41', NULL, '2023-10-07 10:03:41'),
(1139, '1', '(Forma) ৬১ জিএসএম ২০’’ X ৩০” সাদা কাগজ', 'KKML-R-1139', 4, 14, 8, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 13:22:43', NULL, '2023-10-07 13:22:43'),
(1140, '1', '( পোস্তানী) ৬১ জিএসএম ২০’’ X ৩০” অফসেট কাগজ', 'KKML-R-1140', 4, 7, 3, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 13:27:59', NULL, '2023-10-07 13:27:59'),
(1141, '1', '(পোস্তানী) ৮০  জিএসএম ২৩’’ X ৩৬” অফসেট  কাগজ', 'KKML-R-1141', 4, 7, 3, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 13:29:34', NULL, '2023-10-07 13:29:34'),
(1142, '1', '(পোস্তানী) ৭০  জিএসএম ২৩’’ X ৩৬” অফসেট  কাগজ', 'KKML-R-1142', 4, 7, 3, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 13:30:15', NULL, '2023-10-07 13:30:15'),
(1143, '1', '(পোস্তানী) ৫৫  জিএসএম ২৩’’ X ৩৬” সাদা  কাগজ', 'KKML-R-1143', 4, 14, 3, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-07 13:31:10', NULL, '2023-10-07 13:31:10'),
(1146, '1', 'বাংলাদেশের ম্যাপ', 'KKML-F-1146', 23, 108, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-08 10:31:54', NULL, '2023-10-08 10:31:54'),
(1147, '1', 'কাব ড্রেস ফুল সেট (ছেলে )', 'KKML-F-1147', 23, 123, 9, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 07:28:50', NULL, '2023-10-09 07:28:50'),
(1148, '1', 'কাব ড্রেস ফুল সেট (মেয়ে )', 'KKML-F-1148', 23, 123, 9, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 07:29:29', NULL, '2023-10-09 07:29:29'),
(1149, '1', 'জেল কভার', 'KKML-R-1149', 7, 160, 2, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 12:40:30', NULL, '2023-10-09 12:40:30'),
(1150, '1', 'জ্যাকেট কভার', 'KKML-R-1150', 7, 160, 2, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 12:40:54', NULL, '2023-10-09 12:40:54'),
(1151, '1', 'রেক্সিন কভার', 'KKML-R-1151', 7, 160, 2, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 12:41:28', NULL, '2023-10-09 12:41:28'),
(1153, '1', 'ব্লাক বোর্ড ২ \' X ২.৫\'', 'KKML-F-1153', 23, 178, 2, 2, 0, 550, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 13:50:28', NULL, '2023-10-09 13:50:28'),
(1154, '1', 'ব্লাক বোর্ড ২\' X ৩\'', 'KKML-F-1154', 23, 178, 2, 2, 0, 660, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 13:52:10', NULL, '2023-10-09 13:52:10'),
(1155, '1', 'ব্লাক বোর্ড ২.৫\' X ৪\'', 'KKML-F-1155', 23, 178, 2, 2, 0, 1100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 13:53:39', NULL, '2023-10-09 13:53:39'),
(1156, '1', 'ব্লাক বোর্ড ৩ \' X ৪\'', 'KKML-F-1156', 23, 178, 2, 2, 0, 1320, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 13:54:29', NULL, '2023-10-09 13:54:29'),
(1157, '1', 'ইউনিফর্ম - ছাত্রী', 'KKML-F-1157', 23, 123, 9, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-09 14:17:12', NULL, '2023-10-09 14:17:12'),
(1158, '1', 'ছাত্র -ছাত্রী হাজিরা রেজিস্টার (S) ৩৪ জন', 'KKML-F-1158', 27, 137, 2, 2, 0, 35, 35, 0, 122, 0, 0, '', '', 'Active', 1, '2023-10-11 12:47:47', 60, '2023-11-04 04:11:21'),
(1159, '1', 'পরিক্ষার ফলাফল  রেজিস্টার ( DC  ছোট)', 'KKML-F-1159', 27, 137, 2, 2, 0, 65, 65, 0, 64, 0, 600, '', '', 'Active', 1, '2023-10-11 13:01:07', 60, '2023-11-04 04:30:57'),
(1160, '1', 'পরিক্ষার ফলাফল রেজিস্টার ( বড়) ', 'KKML-F-1160', 27, 137, 2, 2, 0, 65, 65, 0, 0, 0, 500, '', '', 'Active', 1, '2023-10-11 13:04:23', 60, '2023-11-11 04:09:28'),
(1161, '1', 'শিক্ষার্থীদের শিকন অগ্রগতির প্রতিবেদন রেজিস্টার (বড়)', 'KKML-F-1161', 27, 137, 2, 2, 0, 150, 150, 0, 84, 0, 170, '', '', 'Active', 1, '2023-10-11 13:06:22', 60, '2023-11-04 04:34:14'),
(1162, '1', 'ছাত্র-ছাত্রী হাজিরা রেজিস্টার (S)  ৩৪জন', 'KKML-F-1162', 27, 137, 2, 2, 0, 50, 50, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-11 13:10:17', 1, '2023-10-30 07:17:34'),
(1163, '1', 'মূসক ৬.৩', 'KKML-F-1163', 27, 122, 2, 2, 15, 0, 0, 0, 199, 0, 0, '', '', 'Active', 1, '2023-10-12 05:05:03', 60, '2023-11-04 08:57:21'),
(1164, '1', 'কন্ডিশন চালান', 'KKML-F-1164', 27, 122, 2, 2, 15, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-12 05:08:21', NULL, '2023-10-12 05:08:21'),
(1165, '1', 'ক্যাশ মেমো', 'KKML-F-1165', 27, 122, 2, 2, 15, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-12 05:09:29', NULL, '2023-10-12 05:09:29'),
(1166, '1', 'বঙ্গবন্ধ কর্ণার সম্পূর্ণ সেট (১৫টি বই)', 'KKML-F-1166', 34, 179, 9, 2, 0, 1500, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-15 06:48:17', NULL, '2023-10-15 06:48:17'),
(1167, '1', 'মুক্তিযুদ্ধ কর্ণার সম্পূর্ণ সেট (১৫টি বই)', 'KKML-F-1167', 35, 180, 9, 2, 0, 1500, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-15 06:48:56', NULL, '2023-10-15 06:48:56'),
(1168, '1', 'স্কাউট ক্যাপ', 'KKML-F-1168', 23, 123, 2, 2, 0, 100, 90, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-18 05:43:31', NULL, '2023-10-18 05:43:31'),
(1169, '1', 'প্লাস্টিকের মাদুর ছোট', 'KKML-F-1169', 23, 114, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-19 05:57:01', NULL, '2023-10-19 05:57:01'),
(1170, '1', 'ম্যাট-প্লাস্টিকের মাদুর (৬ফুট x ৭ফুট)', 'KKML-F-1170', 23, 114, 2, 2, 0, 750, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-19 05:58:00', 1, '2023-11-06 07:10:44'),
(1171, '1', 'ফ্লিপ চার্ট', 'KKML-F-1171', 23, 108, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-19 06:15:07', NULL, '2023-10-19 06:15:07'),
(1172, '1', 'ফুটবল (রাবার)', 'KKML-F-1172', 23, 114, 2, 2, 0, 0, 0, 0, 0, 0, 15, '', '', 'Active', 1, '2023-10-19 06:24:41', 60, '2023-11-11 06:08:51'),
(1173, '1', 'ম্যাজিক শ্লেট', 'KKML-F-1173', 23, 115, 2, 2, 0, 180, 0, 0, 0, 0, 5, '', '', 'Active', 1, '2023-10-22 07:26:18', 60, '2023-11-11 08:37:48'),
(1174, '1', 'কাব পতাকা', 'KKML-F-1174', 23, 115, 2, 2, 0, 500, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-23 08:39:39', 1, '2023-11-06 07:08:21'),
(1175, '1', 'বোতল ৩টি (২৫০ মি:গ্রা:, ৫০০ মি: গ্রা:, ১০০০ মি:গ্রা:)', 'KKML-F-1175', 23, 114, 9, 2, 15, 40, 0, 10, 0, 0, 0, '', '', 'Active', 1, '2023-10-25 08:27:49', 1, '2023-11-06 07:08:00'),
(1176, '1', 'মধু মাপার বোতল ৫০০ মিলি', 'KKML-F-1176', 23, 114, 2, 2, 8, 0, 0, 5, 0, 0, 0, '', '', 'Active', 1, '2023-10-25 08:28:42', NULL, '2023-10-25 08:28:42'),
(1177, '1', 'মধু মাপার বোতল ২৫০ মিলি', 'KKML-F-1177', 23, 114, 2, 2, 7, 0, 0, 5, 0, 0, 0, '', '', 'Active', 1, '2023-10-25 08:29:18', NULL, '2023-10-25 08:29:18'),
(1178, '1', 'কাটুর্ন সাইজ ৩০ X ২০ X ২০', 'KKML-F-1178', 36, 181, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-25 13:02:08', NULL, '2023-10-25 13:02:08'),
(1179, '1', 'কাটুর্ন সাইজ ২৫ X ১৭ X ১৩', 'KKML-F-1179', 36, 181, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-25 13:02:45', NULL, '2023-10-25 13:02:45'),
(1180, '1', 'কাটুর্ন সাইজ ২২ X ২২X ১৫', 'KKML-F-1180', 36, 181, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-25 13:03:24', NULL, '2023-10-25 13:03:24'),
(1181, '1', 'কাটুর্ন সাইজ ১৮ X ১৮ X ১৪', 'KKML-F-1181', 36, 181, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-10-25 13:03:54', NULL, '2023-10-25 13:03:54'),
(1182, '1', 'ছাত্র-ছাত্রী ভর্তি রেজিস্টার (বড়)', 'KKML-F-1182', 27, 137, 2, 2, 0, 65, 0, 0, 56, 0, 634, '', '', 'Active', 1, '2023-10-31 05:41:19', 60, '2023-11-04 04:45:21'),
(1183, '1', 'ছাত্র-ছাত্রী ভর্তি রেজিস্টার (ছোট)', 'KKML-F-1183', 27, 137, 2, 2, 0, 50, 0, 0, 50, 0, 5281, '', '', 'Active', 1, '2023-10-31 05:41:53', 60, '2023-11-04 04:46:39'),
(1184, '1', 'প্লাস্টিকের কর্ণার রেক ', 'KKML-F-1184', 23, 115, 2, 2, 0, 670, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-01 04:30:39', 1, '2023-11-06 07:01:50'),
(1185, '1', 'ফ্লোর কার্পেট', 'KKML-F-1185', 23, 115, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-02 10:00:38', NULL, '2023-11-02 10:00:38'),
(1186, '4', 'বিপদজনক চালনায় স্বাস্থ্য পরীক্ষা রেজিঃ [ফরম-২৬-ক, ধারা-৭৯, বিধি-৬৮ (৬)]', 'KKML-F-0808', 27, 122, 2, 2, 0, 65, 0, 0, 49, 0, 500, '', '', 'Active', 60, '2023-11-04 08:31:45', NULL, '2023-11-04 08:31:45'),
(1187, '4', 'চলমান যন্ত্রপাতি বা শ্রমিক নিরাপত্তা রেজিঃ', 'KKML-F-1187', 27, 122, 2, 2, 0, 65, 0, 0, 69, 0, 13, '', '', 'Active', 60, '2023-11-04 08:33:47', NULL, '2023-11-04 08:33:47'),
(1188, '4', 'হাজিরা রেজিস্ট্রার ফরম (গ) [বিধি-১৩]', 'KKML-F-1188', 27, 0, 2, 2, 0, 65, 0, 0, 92, 0, 0, '', '', 'Active', 60, '2023-11-04 08:38:21', NULL, '2023-11-04 08:38:21'),
(1189, '4', 'ওভারটাইম রেজিঃ [মাসিক, ফরম-২, বিধি-৭৩(২)]', 'KKML-F-1189', 27, 122, 2, 2, 0, 65, 0, 0, 67, 0, 570, '', '', 'Active', 60, '2023-11-04 08:44:33', NULL, '2023-11-04 08:44:33'),
(1190, '4', 'মাষ্টাররোল রেজিঃ', 'KKML-F-1190', 27, 122, 2, 2, 0, 65, 0, 0, 82, 0, 0, '', '', 'Active', 60, '2023-11-04 08:45:31', NULL, '2023-11-04 08:45:31'),
(1191, '4', 'বয়স্ক শ্রমিকদের রেজিঃ', 'KKML-F-1191', 27, 122, 2, 2, 0, 65, 0, 0, 64, 0, 67, '', '', 'Active', 60, '2023-11-04 08:47:49', NULL, '2023-11-04 08:47:49'),
(1192, '4', 'সার্ভিস বুক [ফরম-৭, ধারা ৭ এবং বিধি ২০(১) ও (২) বাংলাদেশ গেজেট, সেপ্টেম্বর-২০১৫]', 'KKML-F-1192', 27, 122, 2, 2, 0, 20, 0, 0, 1900, 0, 0, '', '', 'Active', 60, '2023-11-04 08:49:44', NULL, '2023-11-04 08:49:44'),
(1193, '4', 'আইনের সারাংশ [২০০৬ সনের সংশোধিত আইন]', 'KKML-F-1193', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-04 08:53:50', NULL, '2023-11-04 08:53:50'),
(1194, '4', 'চাকরির প্রত্যায়নপত্র [ফরম-১৩, ধারা ৩১, বিধি ৩১ দ্রষ্ট্রব্য]', 'KKML-F-1194', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-04 08:55:27', NULL, '2023-11-04 08:55:27'),
(1195, '4', 'ছুটি রেজিস্টার(4জুস)', 'KKML-F-1195', 27, 122, 2, 2, 0, 130, 0, 0, 20, 0, 0, '', '', 'Active', 60, '2023-11-04 09:01:01', NULL, '2023-11-04 09:01:01'),
(1196, '4', 'চাদা আদায় রেজিস্টার (২জুস)', 'KKML-F-1196', 27, 122, 2, 2, 0, 0, 0, 0, 33, 0, 0, '', '', 'Active', 60, '2023-11-04 09:02:53', NULL, '2023-11-04 09:02:53'),
(1197, '4', 'স্টাফ হাজিরা', 'KKML-F-1197', 27, 122, 2, 2, 0, 65, 0, 0, 29, 0, 0, '', '', 'Active', 60, '2023-11-04 10:02:32', NULL, '2023-11-04 10:02:32'),
(1198, '4', 'ছুটি রেজিস্টার(৩০জুস)', 'KKML-F-1198', 27, 122, 2, 2, 0, 975, 0, 0, 1, 0, 0, '', '', 'Active', 60, '2023-11-04 10:04:08', NULL, '2023-11-04 10:04:08'),
(1199, '4', 'ক্রয় বিক্রয় বহি(স্পেশাল)', 'KKML-F-1199', 27, 122, 2, 2, 0, 600, 0, 0, 21, 0, 0, '', '', 'Active', 60, '2023-11-04 10:06:57', NULL, '2023-11-04 10:06:57'),
(1200, '4', 'শেয়ারেরে খতিয়ান(২জুস)', 'KKML-F-1200', 27, 122, 2, 2, 0, 90, 0, 0, 161, 0, 0, '', '', 'Active', 60, '2023-11-04 10:11:45', NULL, '2023-11-04 10:11:45'),
(1201, '4', 'বিয়োগের ধারণা চাট', 'KKML-TLM-1201', 23, 108, 2, 3, 0, 135, 0, 0, 0, 0, 26, '', '', 'Active', 60, '2023-11-06 04:20:11', 60, '2023-11-06 04:20:32'),
(1202, '4', 'ছয় ঋতুর চার্ট', 'KKML-TLM-1202', 23, 108, 2, 3, 0, 135, 0, 0, 0, 0, 10, '', '', 'Active', 60, '2023-11-06 04:24:13', 1, '2023-11-06 06:54:05'),
(1203, '4', 'নিরাপদ সড়কের চার্ট', 'KKML-TLM-1203', 23, 108, 2, 3, 0, 135, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-06 04:29:47', NULL, '2023-11-06 04:29:47'),
(1204, '4', 'বুদ্ধিজীবীদের চার্ট', 'KKML-TLM-1204', 23, 108, 2, 3, 0, 135, 0, 0, 0, 0, 23, '', '', 'Active', 60, '2023-11-06 05:08:03', 60, '2023-11-06 05:08:17'),
(1205, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৯', 'KKML-F-1186', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 08:57:23', NULL, '2023-11-07 08:57:23'),
(1206, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১০', 'KKML-F-1206', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 08:57:42', 1, '2023-11-07 09:00:07'),
(1207, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১১', 'KKML-F-1207', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 08:58:00', 1, '2023-11-07 09:00:24'),
(1208, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১২', 'KKML-F-1208', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 08:58:28', 1, '2023-11-07 09:39:20'),
(1209, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১৩', 'KKML-F-1209', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 08:58:46', 1, '2023-11-07 09:00:44'),
(1210, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১৪', 'KKML-F-1210', 32, 157, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 08:59:07', 1, '2023-11-07 09:01:47'),
(1211, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১৫', 'KKML-F-1211', 32, 157, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:02:15', NULL, '2023-11-07 09:02:15'),
(1212, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১৬', 'KKML-F-1212', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:02:37', NULL, '2023-11-07 09:02:37'),
(1213, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১৭', 'KKML-F-1213', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:02:56', NULL, '2023-11-07 09:02:56'),
(1214, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১৮', 'KKML-F-1214', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:03:32', NULL, '2023-11-07 09:03:32'),
(1215, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২০', 'KKML-F-1215', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:03:58', NULL, '2023-11-07 09:03:58'),
(1216, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২১', 'KKML-F-1216', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:04:21', NULL, '2023-11-07 09:04:21'),
(1217, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২২', 'KKML-F-1217', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:04:41', NULL, '2023-11-07 09:04:41'),
(1218, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২৩', 'KKML-F-1218', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:05:05', NULL, '2023-11-07 09:05:05'),
(1219, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২৪', 'KKML-F-1219', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:06:04', NULL, '2023-11-07 09:06:04'),
(1220, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২৫', 'KKML-F-1220', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:06:32', NULL, '2023-11-07 09:06:32'),
(1222, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২৯', 'KKML-F-1221', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:08:33', NULL, '2023-11-07 09:08:33'),
(1223, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩০', 'KKML-F-1223', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:09:10', NULL, '2023-11-07 09:09:10'),
(1224, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩১', 'KKML-F-1224', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:10:03', NULL, '2023-11-07 09:10:03'),
(1225, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩২', 'KKML-F-1225', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:10:46', NULL, '2023-11-07 09:10:46'),
(1226, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩৩', 'KKML-F-1226', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:11:29', NULL, '2023-11-07 09:11:29'),
(1227, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩৪', 'KKML-F-1227', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:11:48', NULL, '2023-11-07 09:11:48'),
(1228, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩৫', 'KKML-F-1228', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:12:30', NULL, '2023-11-07 09:12:30'),
(1229, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩৬', 'KKML-F-1229', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:12:53', NULL, '2023-11-07 09:12:53'),
(1230, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৩৭', 'KKML-F-1230', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:13:17', NULL, '2023-11-07 09:13:17'),
(1231, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪০', 'KKML-F-1231', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:17:28', 1, '2023-11-07 09:18:05'),
(1232, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪১', 'KKML-F-1232', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:18:42', NULL, '2023-11-07 09:18:42'),
(1234, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪৩', 'KKML-F-1234', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:19:28', NULL, '2023-11-07 09:19:28'),
(1235, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪৪', 'KKML-F-1235', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:19:46', NULL, '2023-11-07 09:19:46'),
(1236, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪৬', 'KKML-F-1236', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:20:05', 1, '2023-11-07 09:20:38'),
(1237, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪৭', 'KKML-F-1237', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:21:00', NULL, '2023-11-07 09:21:00'),
(1238, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৪৮', 'KKML-F-1238', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:21:27', 1, '2023-11-07 09:21:48'),
(1239, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫০', 'KKML-F-1239', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:22:31', NULL, '2023-11-07 09:22:31'),
(1240, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫২', 'KKML-F-1240', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:22:49', 1, '2023-11-07 09:23:41'),
(1242, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫৫', 'KKML-F-1242', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:24:23', NULL, '2023-11-07 09:24:23'),
(1243, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫৬', 'KKML-F-1243', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:24:46', NULL, '2023-11-07 09:24:46'),
(1244, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫৮', 'KKML-F-1244', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:25:10', NULL, '2023-11-07 09:25:10'),
(1245, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৫৯', 'KKML-F-1245', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:25:40', NULL, '2023-11-07 09:25:40'),
(1246, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -৬০', 'KKML-R-1246', 32, 157, 2, 1, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:26:12', NULL, '2023-11-07 09:26:12'),
(1247, '1', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -২৮', 'KKML-F-1247', 32, 157, 2, 2, 0, 150, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 09:27:39', NULL, '2023-11-07 09:27:39'),
(1248, '1', 'নোটিশ রেজিস্টার (৩ জুস)', 'KKML-F-1248', 27, 141, 2, 2, 0, 100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-07 11:24:27', NULL, '2023-11-07 11:24:27'),
(1249, '1', 'প্লাস্টিকের স্লাইডার', 'KKML-F-1249', 23, 114, 2, 2, 0, 3000, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-08 11:12:58', NULL, '2023-11-08 11:12:58'),
(1250, '1', 'ঘোড়া (বড়)', 'KKML-F-1250', 23, 114, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-08 11:14:14', NULL, '2023-11-08 11:14:14'),
(1251, '4', 'জীবন ও কর্ম', 'KKML-F-1205', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 1300, '', '', 'Active', 60, '2023-11-09 08:46:57', NULL, '2023-11-09 08:46:57'),
(1252, '4', 'বেহেশতের টিকিট', 'KKML-F-1252', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 110, '', '', 'Active', 60, '2023-11-09 09:26:53', NULL, '2023-11-09 09:26:53'),
(1253, '4', 'বেহেশতের পাসপোর্ট', 'KKML-F-1253', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 109, '', '', 'Active', 60, '2023-11-09 09:46:08', NULL, '2023-11-09 09:46:08'),
(1254, '4', 'বেহেশতের ভিসা', 'KKML-F-1254', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 500, '', '', 'Active', 60, '2023-11-09 09:46:35', NULL, '2023-11-09 09:46:35'),
(1255, '4', 'আল্লাহর হুকুম', 'KKML-F-1255', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 200, '', '', 'Active', 60, '2023-11-09 09:53:51', NULL, '2023-11-09 09:53:51'),
(1256, '4', 'নামাজ হজ্জ অজিফা ও মাসায়েল', 'KKML-F-1256', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 403, '', '', 'Active', 60, '2023-11-09 10:51:10', NULL, '2023-11-09 10:51:10'),
(1257, '4', 'দি-ওমেন্স ল', 'KKML-F-1257', 11, 0, 2, 2, 0, 0, 0, 0, 0, 0, 82, '', '', 'Active', 60, '2023-11-09 11:03:59', NULL, '2023-11-09 11:03:59'),
(1258, '4', 'দা  কোড অফ ক্রিমিনাল প্রসিডিউর', 'KKML-F-1258', 11, 0, 2, 2, 0, 0, 0, 0, 0, 0, 52, '', '', 'Active', 60, '2023-11-09 11:22:50', 60, '2023-11-09 11:23:38'),
(1259, '4', 'কোভিড-19', 'KKML-F-1259', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 195, '', '', 'Active', 60, '2023-11-09 11:25:50', NULL, '2023-11-09 11:25:50'),
(1260, '4', '55 সূরা', 'KKML-F-1260', 9, 0, 2, 2, 0, 0, 0, 0, 0, 0, 3178, '', '', 'Active', 60, '2023-11-09 11:39:23', NULL, '2023-11-09 11:39:23'),
(1261, '4', 'রকমারি', 'KKML-F-1261', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 556, '', '', 'Active', 60, '2023-11-09 14:04:23', NULL, '2023-11-09 14:04:23'),
(1262, '4', 'কে-25 কোরআনুল করীম (নিউজ প্রিন্ট)', 'KKML-F-1262', 9, 2, 2, 2, 0, 0, 0, 0, 0, 0, 203, '', '', 'Active', 60, '2023-11-09 14:06:48', NULL, '2023-11-09 14:06:48'),
(1263, '4', 'আল কোরআন পরিচিতি', 'KKML-F-1263', 9, 0, 2, 2, 0, 0, 0, 0, 0, 0, 57, '', '', 'Active', 60, '2023-11-09 14:08:18', NULL, '2023-11-09 14:08:18'),
(1264, '4', 'কে-25 কোরআনুল করীম (ছোট)', 'KKML-F-1264', 9, 2, 2, 2, 0, 0, 0, 0, 0, 0, 684, '', '', 'Active', 60, '2023-11-09 14:11:38', NULL, '2023-11-09 14:11:38'),
(1265, '4', 'ইসলামের মৌলিক ধারনা ও পূনাঙ্গ ইসলামের রুপরেখা', 'KKML-F-1265', 9, 0, 2, 2, 0, 0, 0, 0, 0, 0, 487, '', '', 'Active', 60, '2023-11-09 14:14:04', NULL, '2023-11-09 14:14:04'),
(1266, '4', 'ইসলাম আকিদা', 'KKML-F-1266', 9, 0, 2, 2, 0, 0, 0, 0, 0, 0, 321, '', '', 'Active', 60, '2023-11-09 14:16:12', NULL, '2023-11-09 14:16:12'),
(1267, '4', 'মানব কল্যানে কোরআন সুন্নার আলোকে গুরুত্বপূর্ন নির্দেশনা', 'KKML-F-1267', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 144, '', '', 'Active', 60, '2023-11-11 03:32:59', NULL, '2023-11-11 03:32:59'),
(1268, '4', 'শুভ বিবাহে স্বামী স্তির মধুর মিলন', 'KKML-F-1268', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 65, '', '', 'Active', 60, '2023-11-11 03:35:20', NULL, '2023-11-11 03:35:20'),
(1269, '4', 'আনন্দ গনিত শিখি প্রথম ও দ্বিতীয়', 'KKML-F-1269', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 363, '', '', 'Active', 60, '2023-11-11 03:38:24', NULL, '2023-11-11 03:38:24'),
(1270, '4', 'আনন্দ গনিত শিখি তৃতীয়', 'KKML-F-1270', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 387, '', '', 'Active', 60, '2023-11-11 03:41:00', 60, '2023-11-11 08:39:16'),
(1271, '4', 'আনন্দ গনিত শিখি  চতুর্থ', 'KKML-F-1271', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 355, '', '', 'Active', 60, '2023-11-11 03:41:40', NULL, '2023-11-11 03:41:40'),
(1272, '4', 'আনন্দ গনিত শিখি পঞ্চম', 'KKML-F-1272', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 400, '', '', 'Active', 60, '2023-11-11 03:44:56', NULL, '2023-11-11 03:44:56'),
(1273, '4', 'অরনী', 'KKML-F-1273', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 217, '', '', 'Active', 60, '2023-11-11 03:45:32', NULL, '2023-11-11 03:45:32'),
(1274, '4', 'জাতীয় ছড়া -প্রথম', 'KKML-F-1274', 35, 180, 2, 2, 0, 0, 0, 0, 0, 0, 374, '', '', 'Active', 60, '2023-11-11 03:47:09', NULL, '2023-11-11 03:47:09'),
(1275, '4', 'জাতীয় ছড়া -দ্বিতীয়', 'KKML-F-1275', 34, 179, 2, 2, 0, 0, 0, 0, 0, 0, 373, '', '', 'Active', 60, '2023-11-11 03:48:00', NULL, '2023-11-11 03:48:00'),
(1276, '4', 'জাতীয় ছড়া -তৃতীয়', 'KKML-F-1276', 35, 180, 2, 2, 0, 0, 0, 0, 0, 0, 368, '', '', 'Active', 60, '2023-11-11 03:48:39', NULL, '2023-11-11 03:48:39'),
(1277, '4', 'দি ইন্ডিয়ান মুসলমানস', 'KKML-F-1277', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 230, '', '', 'Active', 60, '2023-11-11 03:49:46', NULL, '2023-11-11 03:49:46'),
(1278, '4', 'জাতীয় ছড়া -চতুর্থ', 'KKML-F-1278', 34, 179, 2, 2, 0, 0, 0, 0, 0, 0, 379, '', '', 'Active', 60, '2023-11-11 03:50:17', NULL, '2023-11-11 03:50:17'),
(1279, '4', 'ই্উনিয়ন পরিশোধ ম্যনুয়াল', 'KKML-F-1279', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 28, '', '', 'Active', 60, '2023-11-11 03:52:02', NULL, '2023-11-11 03:52:02'),
(1280, '4', 'বীরঙ্গনা ও বীর শান্তির প্রতিকেরা', 'KKML-F-1280', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 1073, '', '', 'Active', 60, '2023-11-11 03:53:57', NULL, '2023-11-11 03:53:57'),
(1281, '4', 'বেহেস্তি জোত্তর', 'KKML-F-1281', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 87, '', '', 'Active', 60, '2023-11-11 03:55:58', NULL, '2023-11-11 03:55:58'),
(1282, '4', 'ছাত্র -ছাত্রী হাজিরা রেজিস্টার (ছোট) 34 জন', 'KKML-F-1282', 27, 137, 2, 2, 0, 0, 0, 0, 122, 0, 0, '', '', 'Active', 60, '2023-11-11 04:05:04', NULL, '2023-11-11 04:05:04'),
(1283, '4', 'আদর্শ শিক্ষার্থীদের শুদ্ধাচার', 'KKML-TLM-1283', 23, 111, 2, 3, 0, 0, 0, 0, 4, 0, 0, '', '', 'Active', 60, '2023-11-11 05:32:52', NULL, '2023-11-11 05:32:52'),
(1284, '4', 'প্লাস্টিকের সংখ্যা নরমাল', 'KKML-TLM-1284', 23, 28, 2, 3, 0, 0, 0, 0, 19, 0, 0, '', '', 'Active', 60, '2023-11-11 07:50:15', NULL, '2023-11-11 07:50:15'),
(1285, '4', 'বার্ষিক শিক্ষন পাঠপরিকল্পনা  প্রাক-প্রাথমিক', 'KKML-F-1285', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 400, '', '', 'Active', 60, '2023-11-11 08:42:16', NULL, '2023-11-11 08:42:16'),
(1286, '4', 'বার্ষিক শিক্ষন পাঠ পরিকল্পনা প্রথম শ্রেনী	', 'KKML-F-1286', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-11 08:43:13', NULL, '2023-11-11 08:43:13'),
(1287, '4', 'বার্ষিক শিক্ষন পাঠ পরিকল্পনা তৃতীয় ম্রেনী', 'KKML-F-1287', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 21, '', '', 'Active', 60, '2023-11-11 08:45:02', NULL, '2023-11-11 08:45:02'),
(1288, '4', 'বার্ষিক শিক্ষন পাঠ পরিকল্পনা চতুর্থ শ্রেনী', 'KKML-F-1288', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 22, '', '', 'Active', 60, '2023-11-11 08:45:59', NULL, '2023-11-11 08:45:59'),
(1289, '4', 'বার্ষিক শিক্ষন পাঠ পরিকল্পনা পষ্ণম শ্রেনী', 'KKML-F-1289', 22, 147, 2, 2, 0, 0, 0, 0, 0, 0, 1, '', '', 'Active', 60, '2023-11-11 08:47:11', NULL, '2023-11-11 08:47:11'),
(1290, '4', 'শিক্ষা উপকরন-প্রাক প্রাথমিক শ্রেনী -বাংলা', 'KKML-TLM-1290', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 700, '', '', 'Active', 60, '2023-11-11 08:50:22', 60, '2023-11-11 09:28:12'),
(1291, '4', 'শিক্ষা উপকরন-প্রাক প্রাথমিক শ্রেনী-ইংরেজি', 'KKML-TLM-1291', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 450, '', '', 'Active', 60, '2023-11-11 08:52:46', 60, '2023-11-11 09:28:40'),
(1292, '4', 'শিক্ষা উপকরন-প্রাক প্রাথমিক শ্রেনী -গনিত', 'KKML-TLM-1292', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 430, '', '', 'Active', 60, '2023-11-11 08:53:23', 60, '2023-11-11 09:29:00'),
(1293, '4', 'শিক্ষা উপকরন-প্রথম শ্রেনী -বাংলা', 'KKML-TLM-1293', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 720, '', '', 'Active', 60, '2023-11-11 08:54:51', 60, '2023-11-11 09:29:46'),
(1294, '4', 'শিক্ষা উপকরন-প্রথম শ্রেনী -ইংরেজি', 'KKML-TLM-1294', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 1070, '', '', 'Active', 60, '2023-11-11 08:56:26', 60, '2023-11-11 09:30:15'),
(1295, '4', 'শিক্ষা উপকরন-দ্বিতীয় শ্রেনী -বাংলা', 'KKML-TLM-1295', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 480, '', '', 'Active', 60, '2023-11-11 08:57:40', 60, '2023-11-11 09:30:29'),
(1296, '4', 'শিক্ষা উপকরন-প্রথম শ্রেনী -গনিত', 'KKML-TLM-1296', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 780, '', '', 'Active', 60, '2023-11-11 09:00:16', 60, '2023-11-11 09:30:43'),
(1297, '4', 'শিক্ষা উপকরন-দ্বিতীয় শ্রেনী -ইংরেজি', 'KKML-TLM-1297', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 460, '', '', 'Active', 60, '2023-11-11 09:00:51', 60, '2023-11-11 09:31:00'),
(1298, '4', 'শিক্ষা উপকরন-দ্বিতীয় শ্রেনী -গনিত', 'KKML-TLM-1298', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 435, '', '', 'Active', 60, '2023-11-11 09:01:33', 60, '2023-11-11 09:31:13'),
(1299, '4', 'শিক্ষা উপকরন-তৃতীয় শ্রেনী -বাংলা', 'KKML-TLM-1299', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 350, '', '', 'Active', 60, '2023-11-11 09:03:24', 60, '2023-11-11 09:31:27'),
(1300, '4', 'শিক্ষা উপকরন-তৃতীয শ্রেনী -্ইংরেজি', 'KKML-TLM-1300', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 18, '', '', 'Active', 60, '2023-11-11 09:04:25', 60, '2023-11-11 09:31:42'),
(1301, '4', 'শিক্ষা উপকরন-তৃতীয শ্রেনী -গনিত', 'KKML-TLM-1301', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 420, '', '', 'Active', 60, '2023-11-11 09:04:59', 60, '2023-11-11 09:31:54'),
(1302, '4', 'শিক্ষা উপকরন-তৃতীয শ্রেনী-বিজ্ঞান', 'KKML-TLM-1302', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 380, '', '', 'Active', 60, '2023-11-11 09:06:40', 60, '2023-11-11 09:32:09'),
(1303, '4', 'শিক্ষা উপকরন-তৃতীয শ্রেনী-বা:বিশ্ব পরিচয়', 'KKML-TLM-1303', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 35, '', '', 'Active', 60, '2023-11-11 09:07:33', 60, '2023-11-11 09:32:24'),
(1304, '4', 'শিক্ষা উপকরন-চতুর্থ শ্রেনী -বাংলা', 'KKML-TLM-1304', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 20, '', '', 'Active', 60, '2023-11-11 09:08:19', 60, '2023-11-11 09:32:37'),
(1305, '4', 'শিক্ষা উপকরন-চতুর্থ শ্রেনী -ইংরেজি', 'KKML-TLM-1305', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 400, '', '', 'Active', 60, '2023-11-11 09:08:56', 60, '2023-11-11 09:33:31'),
(1306, '4', 'শিক্ষা উপকরন-চতুর্থ শ্রেনী -গনিত', 'KKML-TLM-1306', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 280, '', '', 'Active', 60, '2023-11-11 09:09:26', 60, '2023-11-11 09:33:44'),
(1307, '4', 'শিক্ষা উপকরন-চতুর্থ শ্রেনী -বিজ্ঞান', 'KKML-TLM-1307', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 380, '', '', 'Active', 60, '2023-11-11 09:10:04', 60, '2023-11-11 09:33:59'),
(1308, '4', 'শিক্ষা উপকরন-চতুর্থ শ্রেনী -বা:বিশ্ব পরিচয়', 'KKML-TLM-1308', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 140, '', '', 'Active', 60, '2023-11-11 09:10:41', 60, '2023-11-11 09:34:18'),
(1309, '4', 'শিক্ষা উপকরন-পঞ্চম শ্রেনী -বাংলা', 'KKML-TLM-1309', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 291, '', '', 'Active', 60, '2023-11-11 09:23:16', 60, '2023-11-11 09:34:49'),
(1310, '4', 'শিক্ষা উপকরন-পঞ্চম শ্রেনী -ইংরেজি', 'KKML-TLM-1310', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 300, '', '', 'Active', 60, '2023-11-11 09:23:55', 60, '2023-11-11 09:35:06'),
(1311, '4', 'শিক্ষা উপকরন-পঞ্চম শ্রেনী -গনিত', 'KKML-TLM-1311', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 390, '', '', 'Active', 60, '2023-11-11 09:25:41', 60, '2023-11-11 09:35:21'),
(1312, '4', 'শিক্ষা উপকরন-পঞ্চম শ্রেনী -বিজ্ঞান', 'KKML-TLM-1312', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 36, '', '', 'Active', 60, '2023-11-11 09:26:44', 60, '2023-11-11 09:35:34'),
(1313, '4', 'শিক্ষা উপকরন-পঞ্চম শ্রেনী -বা:বিশ্ব পরিচয়', 'KKML-TLM-1313', 23, 28, 2, 3, 0, 0, 0, 0, 0, 0, 241, '', '', 'Active', 60, '2023-11-11 09:27:31', 60, '2023-11-11 09:36:15'),
(1314, '4', 'সভারকার্য বিবরণী রেজিস্টার 3 জুস', 'KKML-F-1314', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-11 13:13:16', NULL, '2023-11-11 13:13:16'),
(1315, '4', 'ভর্তি রেজিস্টার-৪ জুস', 'KKML-F-1315', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 03:33:17', NULL, '2023-11-12 03:33:17'),
(1316, '1', 'বিদ্যালয় পরিত্যাগের ছাড়পত্র (৫০ পাতা)', 'KKML-F-1251', 23, 115, 2, 2, 0, 100, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-12 05:27:39', NULL, '2023-11-12 05:27:39'),
(1317, '1', 'বিদ্যালয় পরিত্যাগের ছাড়পত্র (২৫ পাতা)', 'KKML-R-1317', 23, 115, 2, 1, 0, 50, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-12 05:28:08', NULL, '2023-11-12 05:28:08'),
(1318, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি -১9', 'KKML-TLM-1316', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:01:37', NULL, '2023-11-12 06:01:37'),
(1319, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-26', 'KKML-TLM-1319', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:02:03', NULL, '2023-11-12 06:02:03'),
(1320, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-27', 'KKML-TLM-1320', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:02:33', NULL, '2023-11-12 06:02:33'),
(1321, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-38', 'KKML-TLM-1321', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:02:57', NULL, '2023-11-12 06:02:57'),
(1322, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-39', 'KKML-TLM-1322', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:03:44', NULL, '2023-11-12 06:03:44'),
(1323, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-42', 'KKML-TLM-1323', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:04:09', NULL, '2023-11-12 06:04:09'),
(1324, '1', 'ছবি আঁকার প্রাথমিক বই', 'KKML-F-1318', 22, 159, 2, 2, 0, 60, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-12 06:04:24', NULL, '2023-11-12 06:04:24'),
(1325, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-45', 'KKML-TLM-1324', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:04:34', NULL, '2023-11-12 06:04:34'),
(1326, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-49', 'KKML-TLM-1326', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:05:13', NULL, '2023-11-12 06:05:13'),
(1327, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-49', 'KKML-TLM-1327', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:05:36', NULL, '2023-11-12 06:05:36'),
(1328, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-51', 'KKML-TLM-1328', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:06:01', NULL, '2023-11-12 06:06:01'),
(1329, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-53', 'KKML-TLM-1329', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:06:30', NULL, '2023-11-12 06:06:30'),
(1330, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-54', 'KKML-TLM-1330', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:07:03', NULL, '2023-11-12 06:07:03');
INSERT INTO `products` (`pid`, `compid`, `pName`, `pCode`, `catid`, `scatid`, `untid`, `ptid`, `pprice`, `rprice`, `sprice`, `alertq`, `showStock`, `showStockR`, `showStockF`, `warranty`, `image`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1331, '4', 'শেখ রাসেল বোর্ড বাঁধাই ছবি-57', 'KKML-TLM-1331', 23, 109, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 06:07:34', NULL, '2023-11-12 06:07:34'),
(1332, '4', 'ছুটির বহি', 'KKML-F-1332', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 07:03:11', NULL, '2023-11-12 07:03:11'),
(1333, '4', 'ছুটি রেজিস্টার(১০জুস)', 'KKML-F-1333', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 09:30:52', NULL, '2023-11-12 09:30:52'),
(1334, '4', 'বর্ণ কার্ড ইংরেজি', 'KKML-TLM-1334', 23, 114, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-12 10:53:59', NULL, '2023-11-12 10:53:59'),
(1335, '4', 'ছুটি রেজিস্টার(৬জুস)', 'KKML-F-1335', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-14 11:16:55', NULL, '2023-11-14 11:16:55'),
(1336, '4', 'ছুটির রেজিস্টার-4জুস', 'KKML-F-1336', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-15 04:02:31', NULL, '2023-11-15 04:02:31'),
(1337, '4', 'মুসলিম বীরাঙ্গনা', 'KKML-F-1337', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-15 04:18:00', NULL, '2023-11-15 04:18:00'),
(1338, '1', 'প্লাস্টিকের খাবার পরিবেশন করার সামগ্রী', 'KKML-F-1325', 30, 149, 2, 2, 0, 120, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-15 06:16:11', NULL, '2023-11-15 06:16:11'),
(1339, '1', 'ডিজিটাল পেন', 'KKML-F-1339', 23, 115, 9, 2, 0, 3500, 0, 0, 0, 0, 0, '1 Years ', '', 'Active', 1, '2023-11-18 09:08:35', NULL, '2023-11-18 09:08:35'),
(1340, '1', '১ম শ্রেণির শিক্ষক ডায়েরি ২০২৪ (৩৫জন)', 'KKML-F-1340', 23, 138, 9, 2, 0, 670, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-23 11:05:38', 1, '2023-12-19 10:28:28'),
(1341, '4', 'ভর্তি রেজিস্টার ঝরে পড়া-২ জুস', 'KKML-F-1338', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-25 07:27:44', NULL, '2023-11-25 07:27:44'),
(1342, '4', 'ভর্তি রেজিস্টার-১ জুস', 'KKML-F-1342', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-25 07:30:58', NULL, '2023-11-25 07:30:58'),
(1343, '4', 'হযরত মুহাম্মদ  (সো:)', 'KKML-R-1343', 10, 0, 2, 1, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-25 11:36:14', NULL, '2023-11-25 11:36:14'),
(1344, '4', 'হযরত ঈসা (আ:)', 'KKML-F-1344', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-25 11:37:04', NULL, '2023-11-25 11:37:04'),
(1345, '4', 'হযরত মুসা (আ:)', 'KKML-F-1345', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-25 11:37:37', NULL, '2023-11-25 11:37:37'),
(1346, '4', 'হযরত ইব্রাহীম (আ:)', 'KKML-F-1346', 10, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-25 11:38:25', NULL, '2023-11-25 11:38:25'),
(1347, '4', 'পেনাল কোড', 'KKML-F-1347', 11, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-26 06:46:18', NULL, '2023-11-26 06:46:18'),
(1348, '4', 'বাংলাদেশ আইনের ইতিহাস', 'KKML-F-1348', 11, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-26 10:44:14', NULL, '2023-11-26 10:44:14'),
(1349, '4', 'ভর্তি রেজিস্টার ঝরে পড়া ডিসি -২জুস', 'KKML-F-1349', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-11-26 11:51:39', NULL, '2023-11-26 11:51:39'),
(1350, '1', 'ছাত্র -ছাত্রী হাজিরা রেজিস্টার 90 জন', 'KKML-F-1341', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-27 05:05:39', NULL, '2023-11-27 05:05:39'),
(1351, '1', '১ম শ্রেণির শিক্ষক ডায়েরি ২০২৪ (২৫জন)', 'KKML-F-1351', 23, 138, 2, 2, 0, 530, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-27 06:31:04', 1, '2023-12-19 10:28:37'),
(1352, '1', 'ম্যাগনেটিক বোর্ড', 'KKML-F-1352', 23, 178, 2, 2, 0, 1800, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-29 05:04:43', NULL, '2023-11-29 05:04:43'),
(1353, '1', 'সুন্দর হাতের লেখার খাতা', 'KKML-F-1353', 23, 115, 2, 2, 0, 60, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-11-30 14:17:01', NULL, '2023-11-30 14:17:01'),
(1354, '1', 'ল্যাপটপ টেবিল', 'KKML-F-1354', 23, 115, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-02 05:05:37', NULL, '2023-12-02 05:05:37'),
(1355, '4', 'রুল রেজিস্টার -4 জুস', 'KKML-F-1350', 27, 122, 2, 2, 0, 130, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-03 07:37:31', NULL, '2023-12-03 07:37:31'),
(1356, '4', ' শেখ রাসেল ফেস্টুন', 'KKML-F-1356', 23, 112, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-03 10:19:50', 60, '2023-12-03 10:20:36'),
(1357, '4', 'যোগ্যতা ভিত্তিক পাঠটিকা', 'KKML-F-1357', 22, 148, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-04 10:42:46', NULL, '2023-12-04 10:42:46'),
(1358, '4', 'মারেকুল কোরআন', 'KKML-F-1358', 9, 2, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-07 04:37:56', NULL, '2023-12-07 04:37:56'),
(1359, '4', 'মনোহারি মজুদ রেজিস্টার-২ জুদ', 'KKML-F-1359', 27, 137, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-07 09:57:32', NULL, '2023-12-07 09:57:32'),
(1360, '1', 'জ্ঞানবক্স (১২ পিস)', 'KKML-F-1355', 23, 115, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-09 09:02:09', NULL, '2023-12-09 09:02:09'),
(1361, '1', 'জ্ঞানবক্স (১৮ পিস)', 'KKML-F-1361', 23, 115, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-09 09:02:50', NULL, '2023-12-09 09:02:50'),
(1362, '1', 'Necessary Law for Bangladesh Police', 'KKML-F-1362', 11, 50, 2, 2, 0, 1800, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-13 04:20:01', NULL, '2023-12-13 04:20:01'),
(1363, '1', 'কালার কোডেড কোরআনুল কারীম 1৫ সুরা (উচ্চারন, অনুবাদ, ও দোয়াসহ) আর্ট পেপার', 'KKML-F-1363', 9, 2, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-13 11:13:49', 1, '2023-12-13 11:24:49'),
(1364, '1', 'আর্ট খাতা (Drawing Book) ', 'KKML-F-1364', 23, 114, 2, 2, 60, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-14 05:26:24', NULL, '2023-12-14 05:26:24'),
(1365, '1', 'শিশুদের সুন্দর হাতের লেখার খাতা', 'KKML-F-1365', 23, 114, 2, 2, 60, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-14 05:27:29', NULL, '2023-12-14 05:27:29'),
(1366, '4', 'প্রথম সংগীত শিক্ষা', 'KKML-F-1360', 12, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-20 07:31:23', NULL, '2023-12-20 07:31:23'),
(1367, '4', 'ছুটি রেজিস্টার(৮জুস)', 'KKML-F-1367', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-20 10:25:33', NULL, '2023-12-20 10:25:33'),
(1368, '1', 'প্রথম সঙ্গীত শিক্ষা', 'KKML-F-1366', 12, 182, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-21 04:40:19', NULL, '2023-12-21 04:40:19'),
(1369, '1', 'আলোর জলক ', 'KKML-F-1369', 23, 114, 2, 2, 0, 925, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-23 11:29:46', NULL, '2023-12-23 11:29:46'),
(1370, '1', 'চুম্বকের চমক', 'KKML-F-1370', 23, 114, 2, 2, 0, 990, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-23 11:30:59', NULL, '2023-12-23 11:30:59'),
(1371, '1', 'ফোকাস চ্যালেঞ্জ ', 'KKML-F-1371', 23, 114, 2, 2, 0, 880, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-23 11:32:10', NULL, '2023-12-23 11:32:10'),
(1372, '4', 'গনিত অলিম্পিয়ার্ড উপকরন প্যাকেজ', 'KKML-TLM-1368', 23, 153, 9, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-24 05:35:02', NULL, '2023-12-24 05:35:02'),
(1373, '4', 'ছাত্র -ছাত্রী হাজিরা রেজিস্টার (বড়) ২০৪ জন', 'KKML-F-1373', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2023-12-26 04:06:53', NULL, '2023-12-26 04:06:53'),
(1374, '1', 'পার্মানেন্ট মার্কার ', 'KKML-TLM-1372', 23, 115, 2, 3, 50, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-26 09:19:55', NULL, '2023-12-26 09:19:55'),
(1375, '1', 'স্টেপলার মেশিন', 'KKML-TLM-1375', 23, 115, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-26 09:20:36', NULL, '2023-12-26 09:20:36'),
(1376, '1', 'স্টেপলার পিন', 'KKML-TLM-1376', 23, 115, 1, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-26 09:21:14', NULL, '2023-12-26 09:21:14'),
(1377, '1', 'সুই-সুতা', 'KKML-TLM-1377', 23, 115, 2, 3, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2023-12-26 09:21:56', NULL, '2023-12-26 09:21:56'),
(1378, '1', 'ওয়ান ডে ওয়ান ওয়ার্ড লার্নিং (ইংরেজি)', 'KKML-TLM-1378', 23, 114, 2, 3, 60, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2024-01-02 09:03:21', 1, '2024-01-02 09:10:41'),
(1379, '1', 'ওয়ান ডে ওয়ান ওয়ার্ড লর্নিং (বাংলা)', 'KKML-TLM-1379', 23, 114, 2, 3, 60, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2024-01-02 09:07:41', NULL, '2024-01-02 09:07:41'),
(1380, '4', 'ছুটি রেজিস্টার(৮জুস)', 'KKML-F-1374', 27, 122, 2, 2, 0, 0, 0, 0, 0, 0, 0, '', '', 'Active', 60, '2024-01-02 13:44:48', NULL, '2024-01-02 13:44:48'),
(1381, '1', 'প্লাস্টিক ফার্নেল ', 'KKML-TLM-1380', 23, 114, 2, 3, 25, 0, 0, 0, 0, 0, 0, '', '', 'Active', 1, '2024-01-04 04:44:54', NULL, '2024-01-04 04:44:54'),
(1382, '1', 'police Hand Book ', 'KKML-F-1382', 11, 50, 2, 2, 680, 750, 720, 50, 10, 0, 0, '', '', 'Active', 1, '2024-01-06 08:46:41', NULL, '2024-01-06 08:46:41'),
(1383, '1', 'PRB', 'KKML-F-1383', 11, 51, 2, 2, 500, 520, 390, 50, 15, 0, 0, '', '', 'Active', 1, '2024-01-06 09:27:36', NULL, '2024-01-06 09:27:36'),
(1384, '1', 'পিআরবি (PRB) ১ম খন্ড', 'KKML-F-1384', 11, 51, 2, 2, 0, 520, 390, 50, 50, 0, 0, '1000', '', 'Active', 1, '2024-01-06 09:29:32', NULL, '2024-01-06 09:29:32'),
(1385, '1', 'Bangabodhu 7th March', 'Jman-101', 34, 179, 2, 2, 500, 0, 0, 0, 4, 0, 0, '', '', 'Active', 1, '2024-04-06 05:57:43', NULL, '2024-04-06 05:57:43'),
(1386, '1', 'Bangabondhu Premier', 'JMB-001', 34, 179, 2, 2, 500, 0, 350, 0, 5, 0, 0, '', '', 'Active', 1, '2024-04-07 08:37:46', NULL, '2024-04-07 08:37:46'),
(1387, '1', 'stater RRP', 'KKML-F-1387', 37, 0, 2, 2, 3435, 3640, 3620, 299, 0, 0, 0, '', '', 'Active', 1, '2024-04-08 05:42:36', NULL, '2024-04-08 05:42:36');

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `puid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `puDate` date NOT NULL,
  `challan` varchar(20) NOT NULL,
  `qutid` int(11) NOT NULL DEFAULT 0,
  `supid` int(11) NOT NULL,
  `supType` varchar(2) NOT NULL,
  `sLegder` int(11) NOT NULL,
  `slType` varchar(2) NOT NULL,
  `puType` varchar(10) NOT NULL,
  `gAmount` float NOT NULL,
  `tax` varchar(10) NOT NULL,
  `txAmount` float NOT NULL,
  `tAmount` float NOT NULL,
  `pAmount` float NOT NULL,
  `dAmount` float NOT NULL,
  `accountType` varchar(15) NOT NULL,
  `accountNo` int(11) NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `status` int(11) NOT NULL COMMENT '0 not approved\r\n1 approved',
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `purchase`
--

INSERT INTO `purchase` (`puid`, `compid`, `puDate`, `challan`, `qutid`, `supid`, `supType`, `sLegder`, `slType`, `puType`, `gAmount`, `tax`, `txAmount`, `tAmount`, `pAmount`, `dAmount`, `accountType`, `accountNo`, `note`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '1', '2024-06-02', 'PO-INF00001', 0, 9, 'G', 82, 'G', 'L2', 0, '', 0, 0, 0, 0, '', 0, '', 0, 1, '2024-06-02 08:54:23', NULL, '2024-06-02 08:54:23');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_product`
--

CREATE TABLE `purchase_product` (
  `pupid` int(11) NOT NULL,
  `puid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `pprice` float NOT NULL,
  `quantity` int(11) NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `purchase_product`
--

INSERT INTO `purchase_product` (`pupid`, `puid`, `pid`, `pprice`, `quantity`, `tprice`, `regby`, `regdate`) VALUES
(1, 1, 399, 0, 1, 0, 1, '2024-06-02 08:54:23');

-- --------------------------------------------------------

--
-- Table structure for table `quotation`
--

CREATE TABLE `quotation` (
  `qutid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `qinvoice` varchar(20) NOT NULL,
  `qutDate` date NOT NULL,
  `custid` int(11) NOT NULL,
  `custType` varchar(5) NOT NULL,
  `pid` int(11) NOT NULL,
  `bSize` varchar(50) NOT NULL,
  `fSize` varchar(50) NOT NULL,
  `bQuantity` int(11) NOT NULL,
  `tAmount` float NOT NULL,
  `iMonth` int(11) DEFAULT NULL,
  `invest` varchar(10) DEFAULT NULL,
  `iAmount` float DEFAULT NULL,
  `oMonth` int(11) DEFAULT NULL,
  `overhCost` varchar(10) DEFAULT NULL,
  `ocAmount` float DEFAULT NULL,
  `rMonth` int(11) DEFAULT NULL,
  `officeRent` varchar(10) DEFAULT NULL,
  `rAmount` float DEFAULT NULL,
  `pMonth` int(11) DEFAULT NULL,
  `profit` varchar(20) DEFAULT NULL,
  `pAmount` float DEFAULT NULL,
  `nAmount` float NOT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `quotation`
--

INSERT INTO `quotation` (`qutid`, `compid`, `qinvoice`, `qutDate`, `custid`, `custType`, `pid`, `bSize`, `fSize`, `bQuantity`, `tAmount`, `iMonth`, `invest`, `iAmount`, `oMonth`, `overhCost`, `ocAmount`, `rMonth`, `officeRent`, `rAmount`, `pMonth`, `profit`, `pAmount`, `nAmount`, `note`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '1', 'Q-INF00001', '2024-11-18', 22, 'L', 28, '8', '45', 10, 2, 10, '1000', 16.67, 10, '500', 8.33, 10, '200', 3.33, 10, '200', 3.33, 33.66, '', 0, 1, '2024-11-18 08:51:45', NULL, '2024-11-18 08:51:45');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_product`
--

CREATE TABLE `quotation_product` (
  `qutpid` int(11) NOT NULL,
  `qutid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `quantity` int(11) NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_service`
--

CREATE TABLE `quotation_service` (
  `qsid` int(11) NOT NULL,
  `qutid` int(11) NOT NULL,
  `sid` int(11) NOT NULL,
  `pid` int(11) DEFAULT NULL,
  `pUnit` varchar(20) DEFAULT NULL,
  `sprice` float NOT NULL,
  `quantity` int(11) NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotation_service`
--

INSERT INTO `quotation_service` (`qsid`, `qutid`, `sid`, `pid`, `pUnit`, `sprice`, `quantity`, `tprice`, `regby`, `regdate`) VALUES
(1, 1, 4, 395, 'pcs', 2, 1, 2, 1, '2024-11-18 08:51:45');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_aproduct`
--

CREATE TABLE `requisition_aproduct` (
  `rpqid` int(11) NOT NULL,
  `pqid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` varchar(20) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `srid` int(11) NOT NULL,
  `srDate` date NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `srCode` varchar(30) NOT NULL,
  `custid` int(11) NOT NULL,
  `custType` varchar(2) NOT NULL,
  `sLegder` int(11) NOT NULL,
  `slType` varchar(2) NOT NULL,
  `said` int(11) NOT NULL,
  `invoice` varchar(30) NOT NULL,
  `tAmount` float NOT NULL,
  `pAmount` float NOT NULL,
  `scharge` varchar(15) DEFAULT NULL,
  `scAmount` float DEFAULT NULL,
  `accountType` varchar(15) NOT NULL,
  `accountNo` int(11) NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returns_product`
--

CREATE TABLE `returns_product` (
  `sprid` int(11) NOT NULL,
  `srid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salary_structure`
--

CREATE TABLE `salary_structure` (
  `ssid` int(11) NOT NULL,
  `basic` varchar(10) NOT NULL,
  `hrent` varchar(10) NOT NULL,
  `medical` varchar(10) NOT NULL,
  `transport` varchar(10) NOT NULL,
  `cl` varchar(10) NOT NULL,
  `el` varchar(10) NOT NULL,
  `ml` varchar(10) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_structure`
--

INSERT INTO `salary_structure` (`ssid`, `basic`, `hrent`, `medical`, `transport`, `cl`, `el`, `ml`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '60', '30', '4.5', '5.5', '10', '4', '15', 0, '2023-04-16 04:14:06', 1, '2023-08-21 20:16:26');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `said` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `invoice` varchar(30) NOT NULL,
  `qutid` int(11) NOT NULL DEFAULT 0,
  `saDate` date NOT NULL,
  `custid` int(11) NOT NULL,
  `custType` varchar(2) NOT NULL,
  `sLegder` int(11) NOT NULL,
  `slType` varchar(2) NOT NULL,
  `sType` int(11) NOT NULL,
  `eid` int(11) NOT NULL,
  `tAmount` float NOT NULL,
  `pAmount` float NOT NULL,
  `dAmount` float NOT NULL,
  `discount` varchar(20) DEFAULT NULL,
  `disAmount` float NOT NULL,
  `sdiscount` varchar(20) DEFAULT NULL,
  `sdisAmount` float NOT NULL,
  `delivery` float NOT NULL,
  `vat` varchar(10) DEFAULT NULL,
  `vAmount` float DEFAULT NULL,
  `aAmount` float DEFAULT NULL,
  `accountType` varchar(15) NOT NULL,
  `accountNo` int(11) NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `scType` int(11) NOT NULL,
  `sMethod` int(11) NOT NULL,
  `postCode` varchar(50) DEFAULT NULL,
  `courier` varchar(50) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '1 for general 2 for pos sale',
  `sstatus` int(11) NOT NULL COMMENT '0 not approved\r\n1 approved',
  `regby` int(11) DEFAULT NULL,
  `regdate` datetime DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`said`, `compid`, `invoice`, `qutid`, `saDate`, `custid`, `custType`, `sLegder`, `slType`, `sType`, `eid`, `tAmount`, `pAmount`, `dAmount`, `discount`, `disAmount`, `sdiscount`, `sdisAmount`, `delivery`, `vat`, `vAmount`, `aAmount`, `accountType`, `accountNo`, `note`, `scType`, `sMethod`, `postCode`, `courier`, `status`, `sstatus`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '1', 'INV-INF00001', 0, '2024-08-29', 110, 'L', 20, 'L', 2, 0, 0, 0, 0, '0', 0, NULL, 0, 0, NULL, 0, 0, '', 0, '', 0, 0, NULL, NULL, 2, 0, 1, '2024-08-29 20:22:15', NULL, '2024-08-29 20:22:15'),
(2, '1', 'INV-INF00002', 0, '2025-01-26', 21, 'L', 18, 'L', 1, 1, 400, 0, 400, NULL, 0, '0', 0, 0, '0', 0, 0, '', 0, '', 1, 4, '', '', 1, 0, 1, '2025-01-26 13:14:07', NULL, '2025-01-26 13:14:07'),
(3, '1', 'INV-INF00003', 0, '2025-02-12', 22, 'L', 39, 'G', 1, 1, 70, 0, 70, '10', 10, NULL, 0, 0, NULL, 50, 20, '', 0, '', 0, 0, NULL, NULL, 2, 0, 1, '2025-02-12 12:08:33', NULL, '2025-02-12 12:08:33'),
(4, '1', 'INV-INF00004', 0, '2025-08-18', 21, 'L', 8, 'M', 1, 0, 0, 0, 0, '0', 0, NULL, 0, 0, NULL, 0, 0, '', 0, '', 0, 0, NULL, NULL, 2, 0, 1, '2025-08-18 09:58:42', NULL, '2025-08-18 09:58:42');

-- --------------------------------------------------------

--
-- Table structure for table `sale_product`
--

CREATE TABLE `sale_product` (
  `spid` int(11) NOT NULL,
  `said` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `pdiscount` float NOT NULL,
  `sUnit` varchar(30) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `vat` float NOT NULL,
  `ait` float NOT NULL,
  `tax` float NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sale_product`
--

INSERT INTO `sale_product` (`spid`, `said`, `pid`, `sprice`, `pdiscount`, `sUnit`, `quantity`, `vat`, `ait`, `tax`, `tprice`, `regby`, `regdate`) VALUES
(1, 2, 399, 500, 60, 'Ream ', 2, 0, 0, 0, 400, 1, '2025-01-26 07:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `sid` int(11) NOT NULL,
  `compid` int(11) DEFAULT NULL,
  `sCode` varchar(30) NOT NULL,
  `sName` varchar(100) NOT NULL,
  `sprice` float NOT NULL,
  `sDetails` mediumtext DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`sid`, `compid`, `sCode`, `sName`, `sprice`, `sDetails`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(3, 4, 'SKHO00001', 'ডিজাইন কম্পোজ প্রুফ রিডিং', 1, '', 'Active', 17, '2023-08-28 03:29:22', NULL, '2023-08-28 03:29:22'),
(4, 4, 'SKHO00004', ' প্লেট মেকিং ', 2, '', 'Active', 17, '2023-08-28 03:30:11', NULL, '2023-08-28 03:30:11'),
(5, 4, 'SKHO00005', 'কভার প্লেট মেকিং', 3, '', 'Active', 17, '2023-08-28 03:30:24', NULL, '2023-08-28 03:30:24'),
(6, 4, 'SKHO00006', 'পুস্তিনি প্লেট', 4, '', 'Active', 1, '2023-08-28 03:30:35', NULL, '2023-09-16 07:39:24'),
(7, 4, 'SKHO00007', 'ফর্মা মুদ্রণ কাগজ', 5, '', 'Active', 17, '2023-08-28 03:30:48', NULL, '2023-08-28 03:30:48'),
(8, 4, 'SKHO00008', 'কভার মুদ্রণ কাগজ', 6, '', 'Active', 17, '2023-08-28 03:31:19', NULL, '2023-08-28 03:31:19'),
(9, 4, 'SKHO00009', 'পুস্তানির  কাগজ', 7, '', 'Active', 17, '2023-08-28 03:31:31', NULL, '2023-08-28 03:31:31'),
(10, 4, 'SKHO00010', 'ফর্মা মুদ্রণ বিল', 8, '', 'Active', 17, '2023-08-28 03:31:47', NULL, '2023-08-28 03:31:47'),
(11, 4, 'SKHO00011', 'কভার মুদ্রণ বিল', 9, '', 'Active', 17, '2023-08-28 03:32:22', NULL, '2023-08-28 03:32:22'),
(12, 4, 'SKHO00012', 'পুস্তানি মুদ্রণ বিল', 10, '', 'Active', 17, '2023-08-28 03:32:38', NULL, '2023-08-28 03:32:38'),
(13, 4, 'SKHO00013', 'কভার ফয়েল ডাইস', 11, '', 'Active', 17, '2023-08-28 03:33:00', NULL, '2023-08-28 03:33:00'),
(14, 4, 'SKHO00014', 'কভার এম্বোস ডাইস', 12, '', 'Active', 17, '2023-08-28 03:33:12', NULL, '2023-08-28 03:33:12'),
(15, 4, 'SKHO00015', 'কভার ফয়েল বিল', 14, '', 'Active', 17, '2023-08-28 03:33:27', NULL, '2023-08-28 03:33:27'),
(16, 4, 'SKHO00016', 'কভার এম্বোস বিল', 13, '', 'Active', 17, '2023-08-28 03:33:46', NULL, '2023-08-28 03:33:46'),
(17, 4, 'SKHO00017', 'কভার লেমিনেশন বিল', 15, '', 'Active', 17, '2023-08-28 03:34:13', NULL, '2023-08-28 03:34:13'),
(18, 4, 'SKHO00018', 'জেল বাঁধাই বিল', 1, '', 'Active', 17, '2023-08-28 03:35:00', NULL, '2023-08-28 03:35:00'),
(19, 4, 'SKHO00019', 'গুলু  বাঁধাই বিল', 2, '', 'Active', 1, '2023-08-28 03:35:15', NULL, '2023-10-16 07:55:42'),
(20, 4, 'SKHO00020', 'পিন বাঁধাই বিল', 3, '', 'Active', 17, '2023-08-28 03:35:33', NULL, '2023-08-28 03:35:33'),
(21, 4, 'SKHO00021', 'পরিবহন খরচ', 22, '', 'Active', 17, '2023-08-28 03:35:47', NULL, '2023-08-28 03:35:47'),
(22, 4, 'SKHO00022', 'অর্থ বিনিয়োগ ইন্টা: ৯%(৩ মাসের জন্য)', 3, '', 'Active', 17, '2023-08-28 03:36:02', NULL, '2023-08-28 03:36:02'),
(23, 4, 'SKHO00023', 'ওভারহেড কস্ট ৫% (৩ মাসের জন্য)', 4, '', 'Active', 17, '2023-08-28 03:36:12', NULL, '2023-08-28 03:36:12'),
(24, 4, 'SKHO00024', 'অফিস রেন্ট ৩%', 3, '', 'Active', 17, '2023-08-28 03:36:25', NULL, '2023-08-28 03:36:25'),
(25, 4, 'SKHO00025', 'বোনাস ৫%', 5, '', 'Active', 17, '2023-08-28 03:36:37', NULL, '2023-08-28 03:36:37'),
(26, 4, 'SKHO00026', 'কুরিয়ার চার্জ', 1, '', 'Active', 17, '2023-08-28 03:36:49', NULL, '2023-08-28 03:36:49'),
(27, 4, 'SKHO00027', 'জেল কভার কাগজ', 11, '', 'Active', 17, '2023-08-28 03:37:24', NULL, '2023-08-28 03:37:24');

-- --------------------------------------------------------

--
-- Table structure for table `sma_units`
--

CREATE TABLE `sma_units` (
  `untid` int(11) NOT NULL,
  `compid` varchar(20) DEFAULT NULL,
  `untName` varchar(50) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `sma_units`
--

INSERT INTO `sma_units` (`untid`, `compid`, `untName`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '1', 'Pack', 'Active', 1, '2023-03-25 05:36:34', 1, '2023-05-08 13:17:17'),
(2, '1', 'PCS', 'Active', 1, '2023-03-27 06:27:02', NULL, '2023-03-27 06:27:02'),
(3, '1', 'Ream ', 'Active', 1, '2023-04-09 06:02:07', NULL, '2023-04-09 06:02:07'),
(5, '1', 'Number', 'Active', 1, '2023-05-10 06:35:23', 1, '2023-08-12 12:41:04'),
(6, '1', 'Roll', 'Active', 1, '2023-05-22 12:04:01', NULL, '2023-05-22 12:04:01'),
(8, '1', 'Forma', 'Active', 1, '2023-08-27 08:14:06', NULL, '2023-08-27 08:14:06'),
(9, '1', 'Set ', 'Active', 1, '2023-09-08 10:51:11', NULL, '2023-09-08 10:51:11');

-- --------------------------------------------------------

--
-- Table structure for table `squotation`
--

CREATE TABLE `squotation` (
  `squid` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `sqCode` varchar(30) NOT NULL,
  `sqDate` date NOT NULL,
  `custid` int(11) NOT NULL,
  `custType` varchar(5) NOT NULL,
  `tAmount` float NOT NULL,
  `note` mediumtext DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `squotation`
--

INSERT INTO `squotation` (`squid`, `compid`, `sqCode`, `sqDate`, `custid`, `custType`, `tAmount`, `note`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 1, 'Q-INF00001', '2025-02-10', 21, 'L', 4400, '', 1, '2025-02-10 15:12:59', 1, '2025-02-10 15:13:14');

-- --------------------------------------------------------

--
-- Table structure for table `squotation_product`
--

CREATE TABLE `squotation_product` (
  `sqpid` int(11) NOT NULL,
  `squid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sprice` float NOT NULL,
  `tprice` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `squotation_product`
--

INSERT INTO `squotation_product` (`sqpid`, `squid`, `pid`, `quantity`, `sprice`, `tprice`, `regby`, `regdate`) VALUES
(2, 1, 28, 10, 440, 4400, 1, '2025-02-10 15:13:14');

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `stid` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `tquantity` float NOT NULL,
  `dtquantity` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `vendorID` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_product`
--

CREATE TABLE `store_product` (
  `spid` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` float NOT NULL,
  `notes` mediumtext DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_atype`
--

CREATE TABLE `sub_atype` (
  `satid` int(11) NOT NULL,
  `catid` int(11) NOT NULL,
  `matid` int(11) NOT NULL,
  `caType` varchar(100) NOT NULL,
  `caCode` varchar(30) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `up_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_atype`
--

INSERT INTO `sub_atype` (`satid`, `catid`, `matid`, `caType`, `caCode`, `status`, `regby`, `regdate`, `upby`, `up_date`) VALUES
(1, 1, 1, 'Property, Plant & Equipment', '0', 'Active', 1, '2023-07-23 04:53:13', NULL, '2023-07-23 04:53:13'),
(2, 1, 1, 'Accumulated Depreciation', '0', 'Active', 1, '2023-07-23 04:54:11', NULL, '2023-07-23 04:54:11'),
(3, 2, 6, 'Cash  Party (TLM)', '0', 'Active', 1, '2023-07-23 04:55:24', 56, '2023-10-25 05:20:14'),
(4, 1, 4, 'Advances, Deposits & Prepayments', '0', 'Active', 1, '2023-07-23 04:56:42', NULL, '2023-07-23 04:56:42'),
(5, 1, 4, 'Accounts Receivable (KKML)', '0', 'Active', 1, '2023-07-23 04:57:20', 1, '2023-08-13 06:33:24'),
(6, 1, 4, 'Inventories', '0', 'Active', 1, '2023-07-23 04:57:46', NULL, '2023-07-23 04:57:46'),
(7, 2, 5, 'Bank Loan', '0', 'Active', 1, '2023-07-23 04:58:12', NULL, '2023-07-23 04:58:12'),
(8, 2, 5, 'Other Loan Term Liability', '0', 'Active', 1, '2023-07-23 04:58:52', NULL, '2023-07-23 04:58:52'),
(9, 2, 6, 'Account Payables', '0', 'Active', 1, '2023-07-23 04:59:56', 1, '2023-08-13 07:13:12'),
(10, 2, 6, 'Liabilities for Expenses ', '0', 'Active', 1, '2023-07-23 05:00:46', NULL, '2023-07-23 05:00:46'),
(11, 2, 6, 'Provision for Income TAX', '0', 'Active', 1, '2023-07-23 05:01:33', NULL, '2023-07-23 05:01:33'),
(12, 3, 7, 'Share Capital', '0', 'Active', 1, '2023-07-23 05:02:03', NULL, '2023-07-23 05:02:03'),
(13, 3, 7, 'Share Money Deposit', '0', 'Active', 1, '2023-07-23 05:03:18', NULL, '2023-07-23 05:03:18'),
(14, 3, 7, 'Retained Earnings', '0', 'Active', 1, '2023-07-23 05:03:51', NULL, '2023-07-23 05:03:51'),
(15, 5, 9, 'Salary & Allowances', '0', 'Active', 1, '2023-07-23 05:05:57', NULL, '2023-07-23 05:05:57'),
(16, 5, 9, 'Festival Bonus', '0', 'Active', 1, '2023-07-23 05:06:26', NULL, '2023-07-23 05:06:26'),
(17, 5, 9, 'Audit Fees', '0', 'Active', 1, '2023-07-23 05:06:52', NULL, '2023-07-23 05:06:52'),
(18, 5, 9, 'Utility Bill', '0', 'Active', 1, '2023-07-23 05:07:19', NULL, '2023-07-23 05:07:19'),
(19, 5, 9, 'Royalty Expenses', '0', 'Active', 1, '2023-07-23 05:08:53', NULL, '2023-07-23 05:08:53'),
(20, 5, 9, 'Advertisement & Distribution Expenses', '0', 'Active', 1, '2023-07-23 05:09:50', NULL, '2023-07-23 05:09:50'),
(21, 5, 9, 'Repair & Maintenance', '0', 'Active', 1, '2023-07-23 05:10:33', NULL, '2023-07-23 05:10:33'),
(22, 5, 9, 'Wages & Others', '0', 'Active', 1, '2023-07-23 05:11:06', NULL, '2023-07-23 05:11:06'),
(23, 5, 9, 'Entertainment Expenses', '0', 'Active', 1, '2023-07-23 05:11:41', NULL, '2023-07-23 05:11:41'),
(24, 5, 9, 'License & Renewal Expenses ', '0', 'Active', 1, '2023-07-23 05:12:35', NULL, '2023-07-23 05:12:35'),
(25, 5, 9, 'Telephone, Fax & Internet Expenses', '0', 'Active', 1, '2023-07-23 05:13:33', NULL, '2023-07-23 05:13:33'),
(26, 5, 9, 'Legal Expenses (Adv. Nijam Uddin)', '0', 'Active', 1, '2023-07-23 05:13:56', 56, '2023-10-25 12:22:26'),
(27, 5, 9, 'Car Fuel, Repair & Maintenance Expenses', '0', 'Active', 1, '2023-07-23 05:14:55', NULL, '2023-07-23 05:14:55'),
(28, 5, 9, 'Depreciation Expenses', '0', 'Active', 1, '2023-07-23 05:15:28', NULL, '2023-07-23 05:15:28'),
(29, 5, 10, 'Travelling & Conveyance Expenses', '0', 'Active', 1, '2023-07-23 05:16:15', NULL, '2023-07-23 05:16:15'),
(30, 5, 10, 'Sales Development Expenses', '0', 'Active', 1, '2023-07-23 05:16:51', NULL, '2023-07-23 05:16:51'),
(31, 5, 10, 'Other Sales Expenses', '0', 'Active', 1, '2023-07-23 05:17:20', NULL, '2023-07-23 05:17:20'),
(32, 5, 11, 'Bank Charge ', '0', 'Active', 1, '2023-07-23 05:18:15', 1, '2023-08-13 06:54:57'),
(33, 5, 11, 'Bank Interest ', '0', 'Active', 1, '2023-07-23 05:18:50', NULL, '2023-07-23 05:18:50'),
(34, 5, 9, 'Daily  Expense', '0', 'Active', 1, '2023-08-12 09:29:45', 1, '2023-08-12 09:30:49'),
(36, 2, 5, 'Personal Loan', '0', 'Active', 1, '2023-08-12 10:18:23', NULL, '2023-08-12 10:18:23'),
(37, 1, 4, 'Bank & Bank Equivalents', '0', 'Active', 1, '2023-08-12 10:35:39', NULL, '2023-08-12 10:35:39'),
(38, 1, 4, 'Mobile Bank', '0', 'Active', 1, '2023-08-12 10:37:42', NULL, '2023-08-12 10:37:42'),
(39, 4, 8, 'Collection', '0', 'Active', 1, '2023-08-12 10:41:07', NULL, '2023-08-12 10:41:07'),
(40, 1, 4, 'Account Receivable (Farhana - CRO)', '0', 'Active', 1, '2023-08-12 12:17:39', NULL, '2023-08-12 12:17:39'),
(41, 1, 4, 'Account Receivable (SADIA - CRO)', '0', 'Active', 1, '2023-08-13 06:20:10', NULL, '2023-08-13 06:20:10'),
(42, 1, 4, 'Account Receivable (ZINAT - CRO)', '0', 'Active', 1, '2023-08-13 06:21:32', NULL, '2023-08-13 06:21:32'),
(43, 1, 4, 'Account Receivable (JANNATUL - CRO)', '0', 'Active', 1, '2023-08-13 06:22:22', 1, '2023-08-24 11:23:56'),
(44, 1, 4, 'Account Receivable (NOBINA- CRO)', '0', 'Active', 1, '2023-08-13 06:23:21', NULL, '2023-08-13 06:23:21'),
(45, 1, 4, 'Account Receivable (SABINA - CRO)', '0', 'Active', 1, '2023-08-13 06:24:02', NULL, '2023-08-13 06:24:02'),
(46, 1, 4, 'Account Receivable (ATIA - CRO)', '0', 'Active', 1, '2023-08-13 06:24:50', NULL, '2023-08-13 06:24:50'),
(47, 1, 4, 'Account Receivable ( Israt Jahan AKHI- CRO)', '0', 'Active', 1, '2023-08-13 06:30:18', 1, '2023-09-09 03:56:57'),
(48, 1, 4, 'Account Receivable (SUMAIA - CRO)', '0', 'Active', 1, '2023-08-13 06:30:58', 1, '2023-09-09 06:16:09'),
(49, 1, 4, 'Account Receivable (ABDUR RAHMAN- D. Marketing)', '0', 'Active', 1, '2023-08-13 06:31:45', 1, '2023-09-09 07:45:17'),
(50, 5, 9, 'OFFICE RENT', '0', 'Active', 1, '2023-08-13 06:51:48', NULL, '2023-08-13 06:51:48'),
(51, 5, 9, 'INTERNET BILL', '0', 'Active', 1, '2023-08-13 06:52:37', NULL, '2023-08-13 06:52:37'),
(52, 5, 9, 'TELEPHONE BILL', '0', 'Active', 1, '2023-08-13 06:53:30', NULL, '2023-08-13 06:53:30'),
(53, 5, 11, 'COMMISION', '0', 'Active', 1, '2023-08-13 06:56:08', NULL, '2023-08-13 06:56:08'),
(54, 5, 11, 'BKASH CHARGE', '0', 'Active', 1, '2023-08-13 06:57:22', NULL, '2023-08-13 06:57:22'),
(55, 5, 9, 'SALES RETURN', '0', 'Active', 1, '2023-08-13 06:57:58', NULL, '2023-08-13 06:57:58'),
(56, 1, 4, 'BCS - Account Receivable.', '0', 'Active', 1, '2023-08-23 13:38:38', NULL, '2023-08-23 13:38:38'),
(57, 5, 10, 'Selling Expense ', '0', 'Active', 1, '2023-08-24 13:17:30', 1, '2023-08-29 02:59:28'),
(58, 5, 11, 'CRV Honda Serviceing', '0', 'Active', 1, '2023-08-24 14:13:04', 1, '2023-08-28 14:17:58'),
(59, 5, 9, 'MAPL (মাগুরা এগরিকালচাল )', '0', 'Active', 1, '2023-08-29 02:57:23', 1, '2023-08-29 02:58:56'),
(60, 5, 9, 'Bangla Bazar Patty Cash ( বাংলাবাজার পেটি ক্যাশ)', '0', 'Active', 1, '2023-08-29 03:14:15', NULL, '2023-08-29 03:14:15'),
(61, 5, 9, 'MD Sir Honorium', '0', 'Active', 1, '2023-08-29 06:06:25', NULL, '2023-08-29 06:06:25'),
(62, 5, 9, 'Group Director-01 Honorium', '0', 'Active', 1, '2023-08-29 06:06:44', NULL, '2023-08-29 06:06:44'),
(63, 5, 9, 'Group Director-02  Honorium', '0', 'Active', 1, '2023-08-29 06:07:01', NULL, '2023-08-29 06:07:01'),
(64, 5, 9, 'Madam Honorium', '0', 'Active', 1, '2023-08-29 06:07:31', NULL, '2023-08-29 06:07:31'),
(65, 5, 9, 'Chairman Sir Honorium', '0', 'Active', 1, '2023-08-29 06:07:48', NULL, '2023-08-29 06:07:48'),
(66, 1, 4, 'Account Receivable (Ibrahim)', '0', 'Active', 1, '2023-09-09 08:11:01', NULL, '2023-09-09 08:11:01'),
(67, 1, 4, 'Account Receivable (Najmun Nahar-CRO)', '0', 'Active', 1, '2023-09-09 08:12:02', NULL, '2023-09-09 08:12:02'),
(68, 1, 4, 'Account Receivable (Sheema Khatun-CRO)', '0', 'Active', 1, '2023-09-09 08:12:54', NULL, '2023-09-09 08:12:54'),
(69, 1, 4, 'Account Receivable (Shila -CRO)', '0', 'Active', 1, '2023-09-09 08:13:23', NULL, '2023-09-09 08:13:23'),
(70, 1, 4, 'Account Receivable (Malek )', '0', 'Active', 1, '2023-09-09 10:45:44', NULL, '2023-09-09 10:45:44'),
(71, 1, 4, 'Account Receivable (Nowshin-CRO)', '0', 'Active', 1, '2023-09-09 11:34:33', NULL, '2023-09-09 11:34:33'),
(72, 1, 4, 'Account Receivable (Advance party).', '0', 'Active', 1, '2023-10-07 05:50:28', NULL, '2023-10-07 05:50:28'),
(73, 5, 11, 'Phoenix Finance & Investment Ltd ', '0', 'Active', 56, '2023-10-25 12:05:26', NULL, '2023-10-25 12:05:26'),
(74, 5, 10, 'CRO Incentive', '0', 'Active', 56, '2023-10-25 12:31:35', NULL, '2023-10-25 12:31:35'),
(75, 5, 9, 'House Rent (Sentral Road)', '0', 'Active', 56, '2023-10-25 14:08:56', NULL, '2023-10-25 14:08:56'),
(76, 5, 9, 'Services Charge ( Office Rent)', '0', 'Active', 1, '2023-10-26 10:12:30', NULL, '2023-10-26 10:12:30'),
(77, 1, 4, 'নায়েব আলি', '0', 'Active', 1, '2023-12-20 03:54:10', NULL, '2023-12-20 03:54:10'),
(78, 2, 5, 'Share capital', '001', 'Active', 1, '2023-12-20 08:07:19', 1, '2024-01-08 07:12:38'),
(79, 2, 5, 'Share capital', '001', 'Active', 1, '2024-01-08 07:13:36', NULL, '2024-01-08 07:13:36'),
(80, 2, 5, 'Share capital', '001', 'Active', 1, '2024-01-08 07:13:54', NULL, '2024-01-08 07:13:54'),
(81, 5, 9, 'Star Gate', '0', 'Active', 1, '2024-04-06 05:38:08', NULL, '2024-04-06 05:38:08'),
(82, 5, 12, 'Accessoriess', '0', 'Active', 1, '2024-05-11 07:35:03', NULL, '2024-05-11 07:35:03');

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

CREATE TABLE `sub_category` (
  `scatid` int(11) NOT NULL,
  `compid` varchar(50) DEFAULT NULL,
  `catid` int(11) NOT NULL,
  `scatName` varchar(50) NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_category`
--

INSERT INTO `sub_category` (`scatid`, `compid`, `catid`, `scatName`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(2, '1', 9, 'কোরআন', 'Active', 1, '2023-08-26 07:53:43', NULL, '2023-08-26 08:24:31'),
(6, '1', 4, 'Art Paper', 'Active', 1, '2023-08-27 04:08:36', NULL, '2023-08-27 04:08:36'),
(7, '1', 4, 'Offset Paper ', 'Active', 1, '2023-08-27 04:08:47', NULL, '2023-08-27 04:08:47'),
(8, '1', 4, 'Board', 'Active', 1, '2023-08-27 04:08:56', NULL, '2023-08-27 04:08:56'),
(9, '1', 4, 'Art Card', 'Active', 1, '2023-08-27 04:09:25', NULL, '2023-08-27 04:09:25'),
(10, '1', 4, 'News Print', 'Active', 1, '2023-08-27 04:09:39', 1, '2023-08-27 04:17:58'),
(11, '1', 4, 'Color Card', 'Active', 1, '2023-08-27 04:09:52', NULL, '2023-08-27 04:09:52'),
(12, '1', 4, 'Color Paper', 'Active', 1, '2023-08-27 04:10:34', NULL, '2023-08-27 04:10:34'),
(14, '1', 4, 'White Paper', 'Active', 1, '2023-08-27 05:23:28', NULL, '2023-08-27 05:23:28'),
(15, '1', 22, 'ছোট গল্প', 'Active', 1, '2023-08-27 07:10:34', 1, '2023-08-27 07:14:04'),
(26, '1', 19, 'বিসিএস প্রিলিমিনারি', 'Active', 1, '2023-08-27 10:23:26', NULL, '2023-08-27 10:23:26'),
(27, '1', 19, 'শিক্ষক নিয়োগ', 'Active', 1, '2023-08-27 10:23:44', NULL, '2023-08-27 10:23:44'),
(28, '1', 23, 'শিক্ষা উপকরণ', 'Active', 1, '2023-08-27 10:33:01', NULL, '2023-08-27 10:33:01'),
(29, '1', 23, 'মডেল', 'Active', 1, '2023-08-27 10:48:46', NULL, '2023-08-27 10:48:46'),
(30, '1', 9, 'রাসুল (স.) জীবনী', 'Active', 1, '2023-08-27 11:27:38', NULL, '2023-08-27 11:27:38'),
(31, '1', 9, 'হাদীস গ্রন্থ', 'Active', 1, '2023-08-27 11:27:52', NULL, '2023-08-27 11:27:52'),
(33, '1', 10, 'মাওলানা মোহাম্মদ আকরম খাঁ', 'Active', 1, '2023-08-27 11:29:03', NULL, '2023-08-27 11:29:03'),
(34, '1', 10, 'ড. মুহাম্মদ শহীদুল্লহ', 'Active', 1, '2023-08-27 11:29:22', NULL, '2023-08-27 11:29:22'),
(35, '1', 10, 'মাওলানা আ.ন.ম. আবদুল মান্নান', 'Active', 1, '2023-08-27 11:29:53', NULL, '2023-08-27 11:29:53'),
(36, '1', 10, 'মাওলানা মুহাম্মদ মূসা অনূদিত', 'Active', 1, '2023-08-27 11:30:08', NULL, '2023-08-27 11:30:08'),
(37, '1', 10, 'হারুন ইয়াহিয়ার ইসলামী গ্রন্থ', 'Active', 1, '2023-08-27 11:30:34', NULL, '2023-08-27 11:30:34'),
(38, '1', 10, 'আলহাজ্জ্ব কর্ণেল (অব.) মোঃ আবদুল হক', 'Active', 1, '2023-08-27 11:30:59', NULL, '2023-08-27 11:30:59'),
(39, '1', 9, 'গাজী শামছুর রহমান', 'Active', 1, '2023-08-27 11:31:12', NULL, '2023-08-27 11:31:12'),
(40, '1', 10, 'মোঃ আব্দুল জব্বার', 'Active', 1, '2023-08-27 11:31:21', NULL, '2023-08-27 11:31:21'),
(41, '1', 10, 'এ.কে এম. মাহবুবুর রহমান', 'Active', 1, '2023-08-27 11:31:32', 1, '2023-08-28 04:20:12'),
(42, '1', 10, 'মাওলানা আবদুল মাননান সুফী এমএম', 'Active', 1, '2023-08-27 11:31:48', NULL, '2023-08-27 11:31:48'),
(43, '1', 10, 'এম. এন. রায়', 'Active', 1, '2023-08-27 11:32:02', NULL, '2023-08-27 11:32:02'),
(44, '1', 10, 'মাসআলা মাসায়েল সম্পর্কিত বই', 'Active', 1, '2023-08-27 11:32:21', NULL, '2023-08-27 11:32:21'),
(45, '1', 10, 'অধ্যাপক মুহাম্মদ সিরাজ উদ্দীন', 'Active', 1, '2023-08-27 11:32:33', NULL, '2023-08-27 11:32:33'),
(46, '1', 10, 'ভাই গিরিশচন্দ্র সেন', 'Active', 1, '2023-08-27 11:32:47', NULL, '2023-08-27 11:32:47'),
(49, '1', 9, 'আবু জাফর', 'Active', 1, '2023-08-28 04:29:17', NULL, '2023-08-28 04:29:17'),
(50, '1', 11, 'গাজী শামছুর রহমান', 'Active', 1, '2023-08-28 05:01:01', NULL, '2023-08-28 05:01:01'),
(51, '1', 11, 'মোহাম্মদ শাহজাহান', 'Active', 1, '2023-08-28 05:01:14', NULL, '2023-08-28 05:01:14'),
(52, '1', 11, 'ছিদ্দিকুর রহমান মিয়, সাবেক বিচারপতি', 'Active', 1, '2023-08-28 05:01:31', NULL, '2023-08-28 05:01:31'),
(53, '1', 11, 'মুহাম্মদ সাইফুল আলম, অ্যাডভোকেট', 'Active', 1, '2023-08-28 05:02:19', 1, '2023-08-28 10:25:33'),
(54, '1', 11, 'ডি. এফ. মুল্লা', 'Active', 1, '2023-08-28 05:03:32', NULL, '2023-08-28 05:03:32'),
(55, '1', 11, 'সাহিদা বেগম', 'Active', 1, '2023-08-28 05:03:40', NULL, '2023-08-28 05:03:40'),
(56, '1', 11, 'এম. আনিসুজ্জামান', 'Active', 1, '2023-08-28 05:03:58', NULL, '2023-08-28 05:03:58'),
(57, '1', 11, 'অমৃত বাড়ৈ', 'Active', 1, '2023-08-28 05:04:12', NULL, '2023-08-28 05:04:12'),
(58, '1', 11, 'এ. জে. জিয়াউদ্দীন পাঠান', 'Active', 1, '2023-08-28 05:04:35', NULL, '2023-08-28 05:04:35'),
(59, '1', 11, 'ব্যারিস্টার মাহবুবুর রহমান', 'Active', 1, '2023-08-28 05:04:50', NULL, '2023-08-28 05:04:50'),
(60, '1', 11, 'আহমেদ আমীন চৌধুরী', 'Active', 1, '2023-08-28 05:05:03', NULL, '2023-08-28 05:05:03'),
(61, '1', 11, 'বি. এল. দাস', 'Active', 1, '2023-08-28 05:05:18', NULL, '2023-08-28 05:05:18'),
(62, '1', 11, 'বিবেকানন্দ সরকার', 'Active', 1, '2023-08-28 05:05:39', NULL, '2023-08-28 05:05:39'),
(63, '1', 11, 'হামজা হোসেন', 'Active', 1, '2023-08-28 05:05:48', NULL, '2023-08-28 05:05:48'),
(64, '1', 11, 'মোহাম্মদ আলী', 'Active', 1, '2023-08-28 05:05:57', NULL, '2023-08-28 05:05:57'),
(65, '1', 11, 'বাসুদেব গাঙ্গুলী', 'Active', 1, '2023-08-28 05:06:07', NULL, '2023-08-28 05:06:07'),
(66, '1', 11, 'এলএল-বি : প্রথম বর্ষ', 'Active', 1, '2023-08-28 05:06:40', NULL, '2023-08-28 05:06:40'),
(67, '1', 11, 'এলএল-বি : দ্বিতীয় বর্ষ', 'Active', 1, '2023-08-28 05:07:00', NULL, '2023-08-28 05:07:00'),
(68, '1', 12, 'আবুল মনসুর আহমদ', 'Active', 1, '2023-08-28 05:07:20', NULL, '2023-08-28 05:07:20'),
(69, '1', 12, 'আকিকুন্নেছা আহমদ', 'Active', 1, '2023-08-28 05:07:34', NULL, '2023-08-28 05:07:34'),
(70, '1', 12, 'আবুল কালাম শামসুদ্দীন', 'Active', 1, '2023-08-28 05:07:48', NULL, '2023-08-28 05:07:48'),
(71, '1', 12, 'ড. মো: এনামুল হক খান', 'Active', 1, '2023-08-28 05:08:08', NULL, '2023-08-28 05:08:08'),
(72, '1', 12, 'আবু জাফর', 'Active', 1, '2023-08-28 05:08:17', NULL, '2023-08-28 05:08:17'),
(73, '1', 12, 'বি. এম. আব্বাস এ. টি', 'Active', 1, '2023-08-28 05:08:39', NULL, '2023-08-28 05:08:39'),
(74, '1', 12, 'শাহ্ আহমদ রেজা', 'Active', 1, '2023-08-28 05:08:48', NULL, '2023-08-28 05:08:48'),
(75, '1', 12, 'ড. মোহাম্মদ আলমগীর', 'Active', 1, '2023-08-28 05:08:58', NULL, '2023-08-28 05:08:58'),
(76, '1', 12, 'সিরাজুদ্দীন হোসেন', 'Active', 1, '2023-08-28 05:09:11', NULL, '2023-08-28 05:09:11'),
(77, '1', 12, 'কাজী শফিকুল আযম', 'Active', 1, '2023-08-28 05:09:48', NULL, '2023-08-28 05:09:48'),
(78, '1', 12, 'ড. মোঃ রফিকুল ইসলাম', 'Active', 1, '2023-08-28 05:10:05', NULL, '2023-08-28 05:10:05'),
(79, '1', 12, 'মাহবুব আনাম', 'Active', 1, '2023-08-28 05:10:25', NULL, '2023-08-28 05:10:25'),
(80, '1', 12, 'হাবিবুল্লাহ বাহার', 'Active', 1, '2023-08-28 05:10:35', NULL, '2023-08-28 05:10:35'),
(81, '1', 12, 'ড. এম. শামসুর রহমান অনূদিত', 'Active', 1, '2023-08-28 05:11:04', NULL, '2023-08-28 05:11:04'),
(82, '1', 12, 'সা’দ আহমদ', 'Active', 1, '2023-08-28 05:32:53', NULL, '2023-08-28 05:32:53'),
(83, '1', 12, 'ডব্লিউ. ডব্লিউ. হান্টার', 'Active', 1, '2023-08-28 05:33:09', NULL, '2023-08-28 05:33:09'),
(84, '1', 12, 'খুশবন্ত সিং', 'Active', 1, '2023-08-28 05:33:27', NULL, '2023-08-28 05:33:27'),
(85, '1', 12, 'কাজী ইমদাদুল হক', 'Active', 1, '2023-08-28 05:33:54', NULL, '2023-08-28 05:33:54'),
(86, '1', 12, 'সুব্রত রঞ্জন মজুমদার', 'Active', 1, '2023-08-28 05:34:13', NULL, '2023-08-28 05:34:13'),
(87, '1', 12, 'ফারুক নওয়াজ', 'Active', 1, '2023-08-28 05:34:21', NULL, '2023-08-28 05:34:21'),
(88, '1', 12, 'মোহাম্মদ আশরাফুল ইসলাম', 'Active', 1, '2023-08-28 05:34:32', NULL, '2023-08-28 05:34:32'),
(89, '1', 12, 'মোঃ আইয়ুব আলী', 'Active', 1, '2023-08-28 05:35:01', NULL, '2023-08-28 05:35:01'),
(90, '1', 12, 'মইনুল হোসেন', 'Active', 1, '2023-08-28 05:35:13', NULL, '2023-08-28 05:35:13'),
(91, '1', 12, 'সুলতানা মুক্তা নাসরিন', 'Active', 1, '2023-08-28 05:35:35', NULL, '2023-08-28 05:35:35'),
(92, '1', 12, 'জাহিদুল গণি চৌধুরী', 'Active', 1, '2023-08-28 05:39:06', NULL, '2023-08-28 05:39:06'),
(93, '1', 12, 'মোহাম্মদ মোদাব্বের', 'Active', 1, '2023-08-28 05:39:23', NULL, '2023-08-28 05:39:23'),
(94, '1', 12, 'কবি মঈনুদ্দীন', 'Active', 1, '2023-08-28 05:39:35', NULL, '2023-08-28 05:39:35'),
(95, '1', 12, 'রায় বাহাদুর ড. দীনেশ চন্দ্র সেন', 'Active', 1, '2023-08-28 05:39:52', NULL, '2023-08-28 05:39:52'),
(96, '1', 12, 'মীর মশাররফ হোসেন', 'Active', 1, '2023-08-28 05:40:03', NULL, '2023-08-28 05:40:03'),
(97, '1', 12, 'ফরিদা মনি শহীদুল্লাহ', 'Active', 1, '2023-08-28 05:40:15', NULL, '2023-08-28 05:40:15'),
(98, '1', 12, 'গোলাম মোস্তফা', 'Active', 1, '2023-08-28 05:40:28', NULL, '2023-08-28 05:40:28'),
(99, '1', 12, 'গাজী শামছুর রহমান', 'Active', 1, '2023-08-28 05:40:48', NULL, '2023-08-28 05:40:48'),
(100, '1', 12, 'সানাউল্লাহ নূরী অনূদিত', 'Active', 1, '2023-08-28 05:41:15', NULL, '2023-08-28 05:41:15'),
(101, '1', 12, 'আবু জাফর শামসুদ্দীন', 'Active', 1, '2023-08-28 05:41:33', NULL, '2023-08-28 05:41:33'),
(108, '1', 23, 'চার্ট', 'Active', 1, '2023-08-29 07:26:27', NULL, '2023-08-29 07:26:27'),
(109, '1', 23, 'খ্যাতিমান ব্যক্তির ছবি', 'Active', 1, '2023-08-29 07:27:13', NULL, '2023-08-29 07:27:13'),
(110, '1', 23, 'ঐতিহাসিক দৃশ্যাবলী', 'Active', 1, '2023-08-29 07:27:42', NULL, '2023-08-29 07:27:42'),
(111, '1', 23, 'নতুন প্যানাফ্লেক্স 2.5’ X 4\'', 'Active', 1, '2023-08-29 07:27:56', 1, '2023-08-29 07:29:25'),
(112, '1', 23, 'নতুন প্যানাফ্লেক্স 2’ X 3\'', 'Active', 1, '2023-08-29 07:29:49', NULL, '2023-08-29 07:29:49'),
(113, '1', 23, 'বিভিন্ন দিবসের ব্যানার   3’ X 5\'', 'Active', 1, '2023-08-29 07:30:31', NULL, '2023-08-29 07:30:31'),
(114, '1', 23, 'শিশু শ্রেনির শিক্ষা উপকরণ (খেলনা)', 'Active', 1, '2023-08-29 07:32:15', NULL, '2023-08-29 07:32:15'),
(115, '1', 23, 'বিদ্যালয় ও অফিসের ব্যবহারের পণ্য', 'Active', 1, '2023-08-29 07:32:59', NULL, '2023-08-29 07:32:59'),
(116, '1', 22, 'শেখ রাসেল কর্ণার', 'Active', 1, '2023-08-29 07:35:09', NULL, '2023-08-29 07:35:09'),
(117, '1', 23, 'গ্লোব', 'Active', 1, '2023-08-29 07:43:42', NULL, '2023-08-29 07:43:42'),
(122, '1', 27, 'কলকারখানা রেজিস্টার', 'Active', 1, '2023-08-29 07:46:54', NULL, '2023-08-29 07:46:54'),
(123, '1', 23, 'ছাত্র/ছাত্রীদের ড্রেস ও অন্যান্য', 'Active', 1, '2023-08-29 07:50:29', NULL, '2023-08-29 07:50:29'),
(134, '1', 7, 'Plate', 'Active', 1, '2023-08-31 13:20:53', NULL, '2023-08-31 13:20:53'),
(136, '1', 7, 'ডাইস', 'Active', 1, '2023-08-31 13:33:27', NULL, '2023-08-31 13:33:27'),
(137, '1', 27, 'স্কুল/কলেজ রেজিস্টার', 'Active', 1, '2023-09-03 06:41:36', NULL, '2023-09-03 06:41:36'),
(138, '1', 23, 'ডায়েরী', 'Active', 1, '2023-09-05 10:33:11', NULL, '2023-09-05 10:33:11'),
(141, '1', 27, 'সমিতির রেজিস্টার', 'Active', 1, '2023-09-07 09:25:48', NULL, '2023-09-07 09:25:48'),
(142, '1', 10, 'মুস্তাফিজুর রহমান', 'Active', 1, '2023-09-10 05:18:10', NULL, '2023-09-10 05:18:10'),
(143, '1', 10, 'জিবিগনিউ ক্রেজেনসকি', 'Active', 1, '2023-09-10 05:19:06', NULL, '2023-09-10 05:19:06'),
(144, '1', 11, 'আনিসুর রহমান', 'Active', 1, '2023-09-12 14:43:56', NULL, '2023-09-12 14:43:56'),
(145, '1', 11, 'এ্যাডভকেট শামীমা আক্তার শিউলি', 'Active', 1, '2023-09-12 14:44:36', NULL, '2023-09-12 14:44:36'),
(147, '1', 22, 'পাঠ সহায়িকা বই', 'Active', 1, '2023-09-19 10:13:43', NULL, '2023-09-19 10:13:43'),
(148, '1', 22, 'আইডিয়াল পাঠটীকা	', 'Active', 1, '2023-09-19 10:18:17', NULL, '2023-09-19 10:18:17'),
(149, '1', 30, 'কল্পনার কর্ণার', 'Active', 1, '2023-09-21 04:51:26', NULL, '2023-09-21 04:51:26'),
(150, '1', 30, 'ব্লক ও নাড়াচাড়ার কর্ণার', 'Active', 1, '2023-09-21 04:51:44', NULL, '2023-09-21 04:51:44'),
(151, '1', 30, 'বালি ও পানির কর্ণার', 'Active', 1, '2023-09-21 04:51:58', NULL, '2023-09-21 04:51:58'),
(152, '1', 30, 'আকার কর্ণার', 'Active', 1, '2023-09-21 04:52:08', NULL, '2023-09-21 04:52:08'),
(153, '1', 23, 'গণিত অলিম্পিয়ার্ড উপকরণ', 'Active', 1, '2023-09-26 09:22:31', NULL, '2023-09-26 09:22:31'),
(154, '1', 11, 'আব্দুর রহিম', 'Active', 1, '2023-10-03 13:41:06', NULL, '2023-10-03 13:41:06'),
(156, '1', 32, 'বুক কর্ণার', 'Active', 1, '2023-10-05 07:17:21', NULL, '2023-10-05 07:17:21'),
(157, '1', 32, 'বোর্ড বাঁধাই ফেস্টুন', 'Active', 1, '2023-10-05 07:18:00', NULL, '2023-10-05 07:18:00'),
(158, '1', 32, 'শেখ রাসেল স্মৃতি এ্যালবাম', 'Active', 1, '2023-10-05 07:19:46', NULL, '2023-10-05 07:19:46'),
(159, '1', 22, 'শিশুতোষ ‍ বই (SRM)', 'Active', 1, '2023-10-07 08:55:46', NULL, '2023-10-07 08:55:46'),
(160, '1', 7, 'কভার', 'Active', 1, '2023-10-07 13:33:07', 1, '2023-10-09 12:39:10'),
(177, '1', 9, 'ধর্মীয় কার্ড	', 'Active', 1, '2023-10-09 13:13:24', NULL, '2023-10-09 13:13:24'),
(178, '1', 23, 'বোর্ড', 'Active', 1, '2023-10-09 13:34:50', NULL, '2023-10-09 13:34:50'),
(179, '1', 34, 'বই', 'Active', 1, '2023-10-15 06:46:50', NULL, '2023-10-15 06:46:50'),
(180, '1', 35, 'বই', 'Active', 1, '2023-10-15 06:47:06', NULL, '2023-10-15 06:47:06'),
(181, '1', 36, 'কাগজ কাটুর্ন ', 'Active', 56, '2023-10-25 12:58:22', NULL, '2023-10-25 12:58:22'),
(182, '1', 12, 'দিলীপ কুমার অধিকারী', 'Active', 1, '2023-12-21 04:39:28', NULL, '2023-12-21 04:39:28'),
(183, '1', 4, 'A4 Paper', 'Active', 1, '2024-11-05 05:33:50', NULL, '2024-11-05 05:33:50');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_f_permission`
--

CREATE TABLE `tbl_user_f_permission` (
  `f_id` int(11) NOT NULL,
  `utype` int(11) NOT NULL,
  `compid` varchar(15) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` datetime NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) NOT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `new_product` int(11) DEFAULT NULL,
  `edit_product` int(11) DEFAULT NULL,
  `delete_product` int(11) DEFAULT NULL,
  `store_product` int(11) DEFAULT NULL,
  `new_service` int(11) DEFAULT NULL,
  `edit_service` int(11) DEFAULT NULL,
  `delete_service` int(11) DEFAULT NULL,
  `all_purchase` int(11) DEFAULT NULL,
  `new_purchase` int(11) DEFAULT NULL,
  `edit_purchase` int(11) DEFAULT NULL,
  `delete_purchase` int(11) DEFAULT NULL,
  `approve_purchase` int(11) DEFAULT NULL,
  `all_sale` int(11) DEFAULT NULL,
  `new_sale` int(11) DEFAULT NULL,
  `edit_sale` int(11) DEFAULT NULL,
  `delete_sale` int(11) DEFAULT NULL,
  `approve_sale` int(11) DEFAULT NULL,
  `all_sreturn` int(11) DEFAULT NULL,
  `new_sreturn` int(11) DEFAULT NULL,
  `edit_sreturn` int(11) DEFAULT NULL,
  `delete_sreturn` int(11) DEFAULT NULL,
  `all_preturn` int(11) DEFAULT NULL,
  `new_preturn` int(11) DEFAULT NULL,
  `edit_preturn` int(11) DEFAULT NULL,
  `delete_preturn` int(11) DEFAULT NULL,
  `all_costing` int(11) DEFAULT NULL,
  `new_costing` int(11) DEFAULT NULL,
  `edit_costing` int(11) DEFAULT NULL,
  `delete_costing` int(11) DEFAULT NULL,
  `approve_costing` int(11) DEFAULT NULL,
  `all_requisition` int(11) DEFAULT NULL,
  `new_requisition` int(11) DEFAULT NULL,
  `edit_requisition` int(11) DEFAULT NULL,
  `delete_requisition` int(11) DEFAULT NULL,
  `approve_requisition` int(11) DEFAULT NULL,
  `all_rmdelivery` int(11) DEFAULT NULL,
  `new_rmdelivery` int(11) DEFAULT NULL,
  `edit_rmdelivery` int(11) DEFAULT NULL,
  `delete_rmdelivery` int(11) DEFAULT NULL,
  `all_fgrequisition` int(11) DEFAULT NULL,
  `new_fgrequisition` int(11) DEFAULT NULL,
  `edit_fgrequisition` int(11) DEFAULT NULL,
  `delete_fgrequisition` int(11) DEFAULT NULL,
  `approve_fgrequisition` int(11) DEFAULT NULL,
  `all_fgdelivery` int(11) DEFAULT NULL,
  `new_fgdelivery` int(11) DEFAULT NULL,
  `edit_fgdelivery` int(11) DEFAULT NULL,
  `delete_fgdelivery` int(11) DEFAULT NULL,
  `all_manufacture` int(11) DEFAULT NULL,
  `new_manufacture` int(11) DEFAULT NULL,
  `edit_manufacture` int(11) DEFAULT NULL,
  `delete_manufacture` int(11) DEFAULT NULL,
  `approve_manufacture` int(11) DEFAULT NULL,
  `all_vmanufacture` int(11) DEFAULT NULL,
  `new_vmanufacture` int(11) DEFAULT NULL,
  `edit_vmanufacture` int(11) DEFAULT NULL,
  `delete_vmanufacture` int(11) DEFAULT NULL,
  `approve_vmanufacture` int(11) DEFAULT NULL,
  `all_omanufacture` int(11) DEFAULT NULL,
  `new_omanufacture` int(11) DEFAULT NULL,
  `edit_omanufacture` int(11) DEFAULT NULL,
  `delete_omanufacture` int(11) DEFAULT NULL,
  `approve_omanufacture` int(11) DEFAULT NULL,
  `new_vendor` int(11) DEFAULT NULL,
  `edit_vendor` int(11) DEFAULT NULL,
  `delete_vendor` int(11) DEFAULT NULL,
  `new_mreceive` int(11) DEFAULT NULL,
  `edit_mreceive` int(11) DEFAULT NULL,
  `delete_mreceive` int(11) DEFAULT NULL,
  `new_rvoucher` int(11) DEFAULT NULL,
  `edit_rvoucher` int(11) DEFAULT NULL,
  `delete_rvoucher` int(11) DEFAULT NULL,
  `new_pvoucher` int(11) DEFAULT NULL,
  `edit_pvoucher` int(11) DEFAULT NULL,
  `delete_pvoucher` int(11) DEFAULT NULL,
  `new_cvoucher` int(11) DEFAULT NULL,
  `edit_cvoucher` int(11) DEFAULT NULL,
  `delete_cvoucher` int(11) DEFAULT NULL,
  `new_jvoucher` int(11) DEFAULT NULL,
  `edit_jvoucher` int(11) DEFAULT NULL,
  `delete_jvoucher` int(11) DEFAULT NULL,
  `new_group` int(11) DEFAULT NULL,
  `edit_group` int(11) DEFAULT NULL,
  `delete_group` int(11) DEFAULT NULL,
  `new_ledger` int(11) DEFAULT NULL,
  `edit_ledger` int(11) DEFAULT NULL,
  `delete_ledger` int(11) DEFAULT NULL,
  `new_particular` int(11) DEFAULT NULL,
  `edit_particular` int(11) DEFAULT NULL,
  `delete_particular` int(11) DEFAULT NULL,
  `new_employee` int(11) DEFAULT NULL,
  `edit_employee` int(11) DEFAULT NULL,
  `delete_employee` int(11) DEFAULT NULL,
  `new_user` int(11) DEFAULT NULL,
  `edit_user` int(11) DEFAULT NULL,
  `delete_user` int(11) DEFAULT NULL,
  `new_sstructure` int(11) DEFAULT NULL,
  `edit_sstructure` int(11) DEFAULT NULL,
  `delete_sstructure` int(11) DEFAULT NULL,
  `new_payment` int(11) DEFAULT NULL,
  `edit_payment` int(11) DEFAULT NULL,
  `delete_payment` int(11) DEFAULT NULL,
  `new_attendance` int(11) DEFAULT NULL,
  `out_attendance` int(11) DEFAULT NULL,
  `delete_attendance` int(11) DEFAULT NULL,
  `new_leave_day` int(11) DEFAULT NULL,
  `edit_leave_day` int(11) DEFAULT NULL,
  `delete_leave_day` int(11) DEFAULT NULL,
  `new_lapply` int(11) DEFAULT NULL,
  `edit_lapply` int(11) DEFAULT NULL,
  `delete_lapply` int(11) DEFAULT NULL,
  `approve_leave` int(11) DEFAULT NULL,
  `new_fbouns` int(11) DEFAULT NULL,
  `edit_fbouns` int(11) DEFAULT NULL,
  `delete_fbouns` int(11) DEFAULT NULL,
  `new_pbouns` int(11) DEFAULT NULL,
  `edit_pbouns` int(11) DEFAULT NULL,
  `delete_pbouns` int(11) DEFAULT NULL,
  `new_wday` int(11) DEFAULT NULL,
  `edit_wday` int(11) DEFAULT NULL,
  `delete_wday` int(11) DEFAULT NULL,
  `new_otime` int(11) DEFAULT NULL,
  `edit_otime` int(11) DEFAULT NULL,
  `delete_otime` int(11) DEFAULT NULL,
  `new_category` int(11) DEFAULT NULL,
  `edit_category` int(11) DEFAULT NULL,
  `delete_category` int(11) DEFAULT NULL,
  `new_sub_category` int(11) DEFAULT NULL,
  `edit_sub_category` int(11) DEFAULT NULL,
  `delete_sub_category` int(11) DEFAULT NULL,
  `new_unit` int(11) DEFAULT NULL,
  `edit_unit` int(11) DEFAULT NULL,
  `delete_unit` int(11) DEFAULT NULL,
  `new_utype` int(11) DEFAULT NULL,
  `edit_utype` int(11) DEFAULT NULL,
  `delete_utype` int(11) DEFAULT NULL,
  `new_location` int(11) DEFAULT NULL,
  `edit_location` int(11) DEFAULT NULL,
  `delete_location` int(11) DEFAULT NULL,
  `new_department` int(11) DEFAULT NULL,
  `edit_department` int(11) DEFAULT NULL,
  `delete_department` int(11) DEFAULT NULL,
  `new_designation` int(11) DEFAULT NULL,
  `edit_designation` int(11) DEFAULT NULL,
  `delete_designation` int(11) DEFAULT NULL,
  `new_book_size` int(11) DEFAULT NULL,
  `edit_book_size` int(11) DEFAULT NULL,
  `delete_book_size` int(11) DEFAULT NULL,
  `new_warehouse` int(11) DEFAULT NULL,
  `edit_warehouse` int(11) DEFAULT NULL,
  `delete_warehouse` int(11) DEFAULT NULL,
  `all_squotation` int(11) DEFAULT NULL,
  `new_squotation` int(11) DEFAULT NULL,
  `edit_squotation` int(11) DEFAULT NULL,
  `delete_squotation` int(11) DEFAULT NULL,
  `new_schedule` int(11) DEFAULT NULL,
  `edit_schedule` int(11) DEFAULT NULL,
  `delete_schedule` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_user_f_permission`
--

INSERT INTO `tbl_user_f_permission` (`f_id`, `utype`, `compid`, `regby`, `regdate`, `upby`, `update`, `new_product`, `edit_product`, `delete_product`, `store_product`, `new_service`, `edit_service`, `delete_service`, `all_purchase`, `new_purchase`, `edit_purchase`, `delete_purchase`, `approve_purchase`, `all_sale`, `new_sale`, `edit_sale`, `delete_sale`, `approve_sale`, `all_sreturn`, `new_sreturn`, `edit_sreturn`, `delete_sreturn`, `all_preturn`, `new_preturn`, `edit_preturn`, `delete_preturn`, `all_costing`, `new_costing`, `edit_costing`, `delete_costing`, `approve_costing`, `all_requisition`, `new_requisition`, `edit_requisition`, `delete_requisition`, `approve_requisition`, `all_rmdelivery`, `new_rmdelivery`, `edit_rmdelivery`, `delete_rmdelivery`, `all_fgrequisition`, `new_fgrequisition`, `edit_fgrequisition`, `delete_fgrequisition`, `approve_fgrequisition`, `all_fgdelivery`, `new_fgdelivery`, `edit_fgdelivery`, `delete_fgdelivery`, `all_manufacture`, `new_manufacture`, `edit_manufacture`, `delete_manufacture`, `approve_manufacture`, `all_vmanufacture`, `new_vmanufacture`, `edit_vmanufacture`, `delete_vmanufacture`, `approve_vmanufacture`, `all_omanufacture`, `new_omanufacture`, `edit_omanufacture`, `delete_omanufacture`, `approve_omanufacture`, `new_vendor`, `edit_vendor`, `delete_vendor`, `new_mreceive`, `edit_mreceive`, `delete_mreceive`, `new_rvoucher`, `edit_rvoucher`, `delete_rvoucher`, `new_pvoucher`, `edit_pvoucher`, `delete_pvoucher`, `new_cvoucher`, `edit_cvoucher`, `delete_cvoucher`, `new_jvoucher`, `edit_jvoucher`, `delete_jvoucher`, `new_group`, `edit_group`, `delete_group`, `new_ledger`, `edit_ledger`, `delete_ledger`, `new_particular`, `edit_particular`, `delete_particular`, `new_employee`, `edit_employee`, `delete_employee`, `new_user`, `edit_user`, `delete_user`, `new_sstructure`, `edit_sstructure`, `delete_sstructure`, `new_payment`, `edit_payment`, `delete_payment`, `new_attendance`, `out_attendance`, `delete_attendance`, `new_leave_day`, `edit_leave_day`, `delete_leave_day`, `new_lapply`, `edit_lapply`, `delete_lapply`, `approve_leave`, `new_fbouns`, `edit_fbouns`, `delete_fbouns`, `new_pbouns`, `edit_pbouns`, `delete_pbouns`, `new_wday`, `edit_wday`, `delete_wday`, `new_otime`, `edit_otime`, `delete_otime`, `new_category`, `edit_category`, `delete_category`, `new_sub_category`, `edit_sub_category`, `delete_sub_category`, `new_unit`, `edit_unit`, `delete_unit`, `new_utype`, `edit_utype`, `delete_utype`, `new_location`, `edit_location`, `delete_location`, `new_department`, `edit_department`, `delete_department`, `new_designation`, `edit_designation`, `delete_designation`, `new_book_size`, `edit_book_size`, `delete_book_size`, `new_warehouse`, `edit_warehouse`, `delete_warehouse`, `all_squotation`, `new_squotation`, `edit_squotation`, `delete_squotation`, `new_schedule`, `edit_schedule`, `delete_schedule`) VALUES
(1, 1, '1', 0, '2020-09-12 14:31:23', 1, '2023-10-19 09:23:37', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(2, 2, '1', 1, '2023-05-08 21:17:30', 1, '2023-10-19 09:24:31', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(3, 3, '1', 1, '2023-05-08 21:17:38', 1, '2023-10-09 04:10:50', 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 4, '1', 1, '2023-05-08 21:17:47', 1, '2023-10-09 04:28:00', 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 1, 1, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 5, '1', 1, '2023-05-08 21:17:53', 1, '2023-08-28 09:14:58', 0, 0, 0, 0, 0, 0, 0, NULL, 1, 1, 0, NULL, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 11, '1', 1, '2023-05-15 19:04:58', 1, '2023-12-09 07:40:05', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(7, 12, '1', 1, '2023-08-06 18:46:18', 1, '2023-10-14 03:37:58', 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 1, 1, 0, 1, NULL, 1, 1, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 1, 1, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0),
(8, 13, '1', 1, '2023-08-19 21:31:25', 1, '2023-10-26 11:49:11', 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 1, 0, 1, 1, 1, 1, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 0, 1, 1, 1, 0, 0, 0, 0, 0, 0, 1, 1, 0, 1, 1, 1, 1, 1, 0, 1, 1, 0, 1, 1, 0, 0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 1, 1, 0, 1, 1, 0, 1, 1, 0, 1, 1, 0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(9, 14, '1', 1, '2023-08-21 21:29:46', 1, '2023-10-09 04:42:32', 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 1, 1, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 15, '1', 1, '2023-08-26 14:07:22', 1, '2023-10-17 07:58:46', 1, 1, 0, 1, 1, 1, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, 1, 1, 1, 0, NULL, 1, 1, 0, 0, NULL, 1, 1, 0, NULL, 0, 0, 0, 0, NULL, 1, 1, 0, NULL, 1, 1, 1, 0, NULL, 1, 1, 0, 0, NULL, 1, 1, 0, 0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 1, 1, 0),
(11, 16, '1', 1, '2023-08-26 22:13:40', 1, '2023-11-29 12:13:50', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(12, 17, '1', 1, '2023-08-26 22:54:29', 1, '2023-10-24 07:20:14', 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 0, 0, 1, 1, 1, 0, 0, 1, 1, 0, 0, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(13, 18, '1', 1, '2023-09-04 22:09:16', 1, '2023-10-17 08:01:58', 0, 0, 0, 0, 0, 0, 0, NULL, 1, 1, 0, 0, NULL, 0, 0, 0, 0, NULL, 0, 0, 0, NULL, 1, 1, 0, NULL, 0, 0, 0, 0, NULL, 1, 1, 0, 1, NULL, 0, 0, 0, NULL, 1, 1, 0, 1, NULL, 0, 0, 0, NULL, 1, 1, 0, 0, NULL, 1, 1, 0, 0, NULL, 1, 1, 0, 0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 1, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 1, 1, 0, 0, 0, 0),
(14, 19, '1', 1, '2023-09-05 12:17:28', 1, '2023-10-21 05:00:25', 0, 0, 0, 1, 0, 0, 0, 1, 0, 0, 0, 0, 1, 1, 1, 0, 0, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(15, 20, '1', 1, '2023-10-09 14:32:49', 0, '2023-10-09 06:32:49', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_m_permission`
--

CREATE TABLE `tbl_user_m_permission` (
  `uperid` int(11) NOT NULL,
  `utype` int(11) NOT NULL,
  `compid` varchar(15) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) NOT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `inventory` int(11) DEFAULT NULL,
  `requisition` int(11) DEFAULT NULL,
  `manufacturer` int(11) DEFAULT NULL,
  `voucher` int(11) DEFAULT NULL,
  `accounting` int(11) DEFAULT NULL,
  `users` int(11) DEFAULT NULL,
  `payroll` int(11) DEFAULT NULL,
  `reports` int(11) DEFAULT NULL,
  `settings` int(11) DEFAULT NULL,
  `workschedule` int(11) DEFAULT NULL,
  `access_setup` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_user_m_permission`
--

INSERT INTO `tbl_user_m_permission` (`uperid`, `utype`, `compid`, `regby`, `regdate`, `upby`, `update`, `inventory`, `requisition`, `manufacturer`, `voucher`, `accounting`, `users`, `payroll`, `reports`, `settings`, `workschedule`, `access_setup`) VALUES
(1, 1, '1', 0, '2020-09-12 07:57:16', 1, '2023-10-12 08:55:52', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(2, 2, '1', 1, '2023-05-08 13:17:30', 1, '2023-10-12 08:56:20', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(3, 3, '1', 1, '2023-05-08 13:17:38', 1, '2023-10-09 04:10:50', 0, 0, 0, 0, 0, 0, 1, 0, 0, NULL, 0),
(4, 4, '1', 1, '2023-05-08 13:17:47', 1, '2023-10-09 04:28:00', 1, 0, 0, 0, 0, 0, 1, 1, 0, NULL, 0),
(5, 5, '1', 1, '2023-05-08 13:17:53', 1, '2023-08-28 09:14:58', 1, NULL, NULL, 0, 0, 0, 0, 1, 0, NULL, 0),
(6, 11, '1', 1, '2023-05-15 11:04:58', 1, '2023-10-31 10:21:07', 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(7, 12, '1', 1, '2023-08-06 10:46:18', 1, '2023-10-14 03:37:58', 1, 1, 0, 1, 0, 0, 1, 1, 0, 0, 0),
(8, 13, '1', 1, '2023-08-19 13:31:25', 1, '2023-10-14 03:35:54', 1, 0, 0, 1, 1, 0, 1, 1, 1, 0, 0),
(9, 14, '1', 1, '2023-08-21 13:29:46', 1, '2023-10-09 04:42:32', 1, 0, 0, 0, 0, 0, 1, 1, 0, NULL, 0),
(10, 15, '1', 1, '2023-08-26 06:07:22', 1, '2023-10-17 07:58:46', 1, 1, 1, 0, 0, 0, 1, 1, 0, 1, 0),
(11, 16, '1', 1, '2023-08-26 14:13:40', 1, '2023-10-19 11:39:28', 1, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0),
(12, 17, '1', 1, '2023-08-26 14:54:29', 1, '2024-05-08 08:41:13', 1, 1, 0, 0, 0, 0, 1, 1, 1, 0, 1),
(13, 18, '1', 1, '2023-09-04 14:09:16', 1, '2023-10-17 08:01:58', 1, 1, 1, 0, 0, 0, 1, 1, 1, 0, 0),
(14, 19, '1', 1, '2023-09-05 04:17:28', 1, '2023-10-21 05:00:25', 1, 0, 0, 1, 1, 0, 1, 1, 1, 0, 0),
(15, 20, '1', 1, '2023-10-09 06:32:49', 0, '2023-10-09 06:32:49', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_p_permission`
--

CREATE TABLE `tbl_user_p_permission` (
  `pr_id` int(11) NOT NULL,
  `utype` int(11) NOT NULL,
  `compid` varchar(15) NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` datetime NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) NOT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `product` int(11) DEFAULT NULL,
  `service` int(11) DEFAULT NULL,
  `purchase` int(11) DEFAULT NULL,
  `sales` int(11) DEFAULT NULL,
  `possale` int(11) DEFAULT NULL,
  `sreturn` int(11) DEFAULT NULL,
  `preturn` int(11) DEFAULT NULL,
  `costing` int(11) DEFAULT NULL,
  `rmrequisition` int(11) DEFAULT NULL,
  `rmdelivery` int(11) DEFAULT NULL,
  `fgrequisition` int(11) DEFAULT NULL,
  `fgdelivery` int(11) DEFAULT NULL,
  `omanufacturer` int(11) DEFAULT NULL,
  `vmanufacturer` int(11) DEFAULT NULL,
  `otmanufacturer` int(11) DEFAULT NULL,
  `vendor` int(11) DEFAULT NULL,
  `rmanufacturer` int(11) DEFAULT NULL,
  `rvoucher` int(11) DEFAULT NULL,
  `pvoucher` int(11) DEFAULT NULL,
  `cvoucher` int(11) DEFAULT NULL,
  `jvoucher` int(11) DEFAULT NULL,
  `groups` int(11) DEFAULT NULL,
  `ledgers` int(11) DEFAULT NULL,
  `particulars` int(11) DEFAULT NULL,
  `chart_account` int(11) DEFAULT NULL,
  `balance_sheet` int(11) DEFAULT NULL,
  `profit_account` int(11) DEFAULT NULL,
  `trail_balance` int(11) DEFAULT NULL,
  `general_ledger` int(11) DEFAULT NULL,
  `voucher_ledger` int(11) DEFAULT NULL,
  `employee` int(11) DEFAULT NULL,
  `user` int(11) DEFAULT NULL,
  `salarystructure` int(11) DEFAULT NULL,
  `emp_payment` int(11) DEFAULT NULL,
  `emp_attendance` int(11) DEFAULT NULL,
  `leave_day` int(11) DEFAULT NULL,
  `leave_apply` int(11) DEFAULT NULL,
  `leave_list` int(11) DEFAULT NULL,
  `festival_bonus` int(11) DEFAULT NULL,
  `performance_bonus` int(11) DEFAULT NULL,
  `working_day` int(11) DEFAULT NULL,
  `office_time` int(11) DEFAULT NULL,
  `sales_report` int(11) DEFAULT NULL,
  `purchase_report` int(11) DEFAULT NULL,
  `journal_report` int(11) DEFAULT NULL,
  `stock_report` int(11) DEFAULT NULL,
  `damage_report` int(11) DEFAULT NULL,
  `closing_inventory` int(11) DEFAULT NULL,
  `straight_report` int(11) DEFAULT NULL,
  `reducing_report` int(11) DEFAULT NULL,
  `equity_report` int(11) DEFAULT NULL,
  `attendance_report` int(11) DEFAULT NULL,
  `emp_pay_report` int(11) DEFAULT NULL,
  `saletype_report` int(11) DEFAULT NULL,
  `bestsale_report` int(11) DEFAULT NULL,
  `itemsale_report` int(11) DEFAULT NULL,
  `alert_report` int(11) DEFAULT NULL,
  `category` int(11) DEFAULT NULL,
  `sub_category` int(11) DEFAULT NULL,
  `units` int(11) DEFAULT NULL,
  `user_type` int(11) DEFAULT NULL,
  `location` int(11) DEFAULT NULL,
  `department` int(11) DEFAULT NULL,
  `designation` int(11) DEFAULT NULL,
  `book_size` int(11) DEFAULT NULL,
  `warehouse` int(11) DEFAULT NULL,
  `comprofile` int(11) DEFAULT NULL,
  `squotation` int(11) DEFAULT NULL,
  `schedule` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_user_p_permission`
--

INSERT INTO `tbl_user_p_permission` (`pr_id`, `utype`, `compid`, `regby`, `regdate`, `upby`, `update`, `product`, `service`, `purchase`, `sales`, `possale`, `sreturn`, `preturn`, `costing`, `rmrequisition`, `rmdelivery`, `fgrequisition`, `fgdelivery`, `omanufacturer`, `vmanufacturer`, `otmanufacturer`, `vendor`, `rmanufacturer`, `rvoucher`, `pvoucher`, `cvoucher`, `jvoucher`, `groups`, `ledgers`, `particulars`, `chart_account`, `balance_sheet`, `profit_account`, `trail_balance`, `general_ledger`, `voucher_ledger`, `employee`, `user`, `salarystructure`, `emp_payment`, `emp_attendance`, `leave_day`, `leave_apply`, `leave_list`, `festival_bonus`, `performance_bonus`, `working_day`, `office_time`, `sales_report`, `purchase_report`, `journal_report`, `stock_report`, `damage_report`, `closing_inventory`, `straight_report`, `reducing_report`, `equity_report`, `attendance_report`, `emp_pay_report`, `saletype_report`, `bestsale_report`, `itemsale_report`, `alert_report`, `category`, `sub_category`, `units`, `user_type`, `location`, `department`, `designation`, `book_size`, `warehouse`, `comprofile`, `squotation`, `schedule`) VALUES
(1, 1, '1', 0, '2020-09-12 14:26:04', 1, '2023-10-12 08:55:52', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(2, 2, '1', 1, '2023-05-08 21:17:30', 1, '2023-10-12 08:56:20', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(3, 3, '1', 1, '2023-05-08 21:17:38', 1, '2023-10-09 04:10:50', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL),
(4, 4, '1', 1, '2023-05-08 21:17:47', 1, '2023-10-09 04:28:00', 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 0, 1, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL),
(5, 5, '1', 1, '2023-05-08 21:17:53', 1, '2023-08-28 09:15:40', 0, 0, 1, 0, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL),
(6, 11, '1', 1, '2023-05-15 19:04:58', 1, '2023-10-31 10:21:07', 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(7, 12, '1', 1, '2023-08-06 18:46:18', 1, '2023-10-14 03:37:58', 0, 0, 0, 1, 1, 1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 0, 1, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(8, 13, '1', 1, '2023-08-19 21:31:25', 1, '2023-10-26 11:49:11', 1, 0, 0, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 1, 1, 1, 0, 1, 1, 0, 0, 1, 1, 1, 1, NULL, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 0, 0),
(9, 14, '1', 1, '2023-08-21 21:29:46', 1, '2023-10-09 04:42:32', 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 0, 1, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL),
(10, 15, '1', 1, '2023-08-26 14:07:22', 1, '2023-10-17 07:58:46', 1, 1, 0, 0, 0, 0, 0, 1, 1, 1, 0, 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1),
(11, 16, '1', 1, '2023-08-26 22:13:40', 1, '2023-10-24 07:14:14', 0, 0, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 0, 1, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(12, 17, '1', 1, '2023-08-26 22:54:29', 1, '2024-05-08 08:41:13', 1, 0, 0, 1, 0, 1, 0, 0, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 1, 0, 1, NULL, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1),
(13, 18, '1', 1, '2023-09-04 22:09:16', 1, '2023-10-17 08:01:58', 0, 0, 1, 0, 0, 0, 1, 0, 1, 0, 1, 0, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 1, 0),
(14, 19, '1', 1, '2023-09-05 12:17:28', 1, '2023-10-23 10:18:44', 0, 0, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 1, 0, 1, NULL, 0, 0, 0, 0, 1, 0, 1, 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(15, 20, '1', 1, '2023-10-09 14:32:49', 0, '2023-10-09 06:32:49', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uid` int(11) NOT NULL,
  `compid` varchar(15) NOT NULL,
  `empid` int(11) NOT NULL DEFAULT 0,
  `name` varchar(50) NOT NULL,
  `compname` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `password` varchar(20) NOT NULL,
  `userrole` int(11) NOT NULL DEFAULT 2,
  `photo` varchar(50) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `otp` varchar(6) DEFAULT NULL,
  `regby` int(11) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `compid`, `empid`, `name`, `compname`, `email`, `mobile`, `password`, `userrole`, `photo`, `status`, `otp`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, '1', 0, 'Admin', 'Inflame Solutions Ltd.', 'admin', '01897715426', '7855', 2, NULL, 'Active', '326614', NULL, '2020-08-11 11:42:04', 1, '2024-08-21 11:00:54');

-- --------------------------------------------------------

--
-- Table structure for table `vaucher`
--

CREATE TABLE `vaucher` (
  `vuid` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `vuDate` date NOT NULL,
  `vuCode` varchar(30) NOT NULL,
  `vuType` int(11) NOT NULL DEFAULT 0 COMMENT '1 for sale, 2 for purchase, 3 for sreturn, 4 for preturn, 5 for sales payment, 6 for p payment, 7 for receive voucher, 8 for payment voucher, 9 for contra voucher, 10 for journal',
  `tdAmount` float NOT NULL,
  `tcAmount` float NOT NULL,
  `notes` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `vstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1 for general entry others is hidden entry',
  `status` int(11) NOT NULL DEFAULT 0,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vaucher`
--

INSERT INTO `vaucher` (`vuid`, `compid`, `vuDate`, `vuCode`, `vuType`, `tdAmount`, `tcAmount`, `notes`, `vstatus`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 1, '2024-06-02', 'RV-INF00001', 7, 1000000, 1000000, '', 1, 0, 1, '2024-06-02 08:59:09', NULL, '2024-06-02 08:59:09'),
(2, 1, '2024-08-29', 'INV-INF00001', 1, 0, 0, '', 0, 0, 1, '2024-08-29 14:22:15', NULL, '2024-08-29 14:22:15'),
(3, 1, '2024-08-29', 'INV-INF00001', 2, 0, 0, '', 0, 0, 1, '2024-08-29 14:22:15', NULL, '2024-08-29 14:22:15');

-- --------------------------------------------------------

--
-- Table structure for table `vendor`
--

CREATE TABLE `vendor` (
  `vid` int(11) NOT NULL,
  `vName` varchar(100) NOT NULL,
  `vMobile` varchar(50) NOT NULL,
  `vEmail` varchar(100) DEFAULT NULL,
  `vAddress` mediumtext NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor`
--

INSERT INTO `vendor` (`vid`, `vName`, `vMobile`, `vEmail`, `vAddress`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 'vendor', '01996299672', 'alfazhossen@gmail.com', 'IT', 'Active', 1, '2023-08-22 03:16:38', 1, '2024-04-08 05:17:49'),
(2, 'রাজধানী  প্রিন্টিং প্রেস (ফিরোজ)', '01871-142035', '', 'পাটুয়াটুলি লেন, কোতয়ালী, ঢাকা -১১০০', 'Active', 1, '2023-08-26 06:04:17', 1, '2024-04-08 05:17:32'),
(3, 'আনাফ প্রিন্টিং প্রেস (আরিফ)', '01911-777951', '', 'শ্রীশদাস  লেন,বাংলাবাজার, ঢাকা -১১০০', 'Active', 17, '2023-08-26 13:05:10', 17, '2023-08-28 04:07:24'),
(4, 'আনাফ প্রিন্টিং প্রেস', '01911777951', '', 'শ্রীশদাস  লেন,বাংলাবাজার, ঢাকা -১১০০', 'Active', 17, '2023-08-26 13:05:28', NULL, '2023-08-26 13:05:28'),
(5, 'খন্দকার বুক বাইন্ডিং ওয়াকার্স (খন্দকার)', '01715-522005', '', '৬৬ নং লক্ষ্মীবাজার, সুত্রাপুর, ঢাকা ১১০০', 'Active', 17, '2023-08-27 06:45:26', 17, '2023-08-28 03:57:47'),
(6, 'হাফসা বুক বাইন্ডিং ওয়াকার্স (মনির)', '01934-392673', '', '৫ নং শ্রীশদান লেন, বাংলাবাজার, ঢাকা ১১০০', 'Active', 17, '2023-08-27 06:46:55', 17, '2023-08-28 04:06:11'),
(7, 'আজগর বুক বাইন্ডিং  ( আজগর আলী )', '01734-280508', '', '২০ নং প্যারীদাস রোড, বাংলাবাজার, ঢাকা ১১০০', 'Active', 17, '2023-08-27 06:48:24', 17, '2023-08-28 03:59:25'),
(8, 'সোলাইমান বুক বাইন্ডিং (সোলাইমান)', '01712-270832', '', '৩৫ নং জয়চন্দ্র ঘোষ লেন, বাংলাবাজার, ঢাকা ১১০০', 'Active', 17, '2023-08-27 06:50:23', 17, '2023-08-28 04:00:18'),
(9, 'এস. কে প্রিন্টিং এন্ড বাইন্ডিং (আ: কাদের)', '01728-960248', '', ' পি. কে. রায় রোড, বাংলাবাজর, ঢাকা ১১০০', 'Active', 17, '2023-08-27 08:08:52', 17, '2023-08-28 04:08:32'),
(10, 'জেড আর এন্টারপ্রাইজ (সাইমন)', '01717-113357', '', 'আরামবাগ, মতিঝিল, ঢাকা ১০০০', 'Active', 17, '2023-08-27 08:33:49', 17, '2023-08-28 04:01:16'),
(11, 'সোনাবারু প্রিন্টিং প্রেস (আলমগীর)', '01688-837081', '', '৭৪/১ পাতলাখান লেন, বাংলাবাজার, ঢাকা ১১০০', 'Active', 17, '2023-08-27 08:35:53', 17, '2023-08-28 04:01:34'),
(12, 'মুন প্রিন্টিং প্রেস (আ: জাফর)', '01715-730620', '', 'লোহারপুল নতুন রাস্তা, সুত্রাপুর, ঢাকা ১১০০', 'Active', 17, '2023-08-27 08:37:19', 17, '2023-08-28 04:01:48'),
(13, 'জি এস প্রিন্টার্স (শামছুল হক)', '01716-685904', '', 'শ্রীশদাস  লেন,বাংলাবাজার, ঢাকা -১১০০', 'Active', 17, '2023-08-28 04:02:45', 17, '2023-08-28 04:03:06'),
(14, 'এস. এ  প্রিন্টার্স (সোনামিয়া)', '01936-404621', '', 'পাটুয়াটুলি লেন, কোতয়ালী, ঢাকা -১১০০', 'Active', 17, '2023-08-28 04:04:31', NULL, '2023-08-28 04:04:31'),
(15, 'খন্দকার বুক বাইন্ডিং ওয়াকার্স (খন্দকার)', '01715-522005', '', '৬৬ নং লক্ষ্মীবাজার, সুত্রাপুর, ঢাকা ১১০০', 'Active', 17, '2023-09-03 12:29:43', NULL, '2023-09-03 12:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `voucher_particular`
--

CREATE TABLE `voucher_particular` (
  `vpid` int(11) NOT NULL,
  `vuid` int(11) NOT NULL,
  `vptype` int(11) NOT NULL COMMENT '1 for dr, 2 for cr',
  `catype` varchar(5) DEFAULT NULL COMMENT 'M for major, G for sub, L for child',
  `caid` int(11) NOT NULL,
  `dAmount` float NOT NULL,
  `cAmount` float NOT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `voucher_particular`
--

INSERT INTO `voucher_particular` (`vpid`, `vuid`, `vptype`, `catype`, `caid`, `dAmount`, `cAmount`, `regby`, `regdate`) VALUES
(1, 1, 1, 'L', 1393, 1000000, 0, 1, '2024-06-02 08:59:09'),
(2, 1, 2, 'L', 9, 0, 1000000, 1, '2024-06-02 08:59:09'),
(3, 2, 1, 'L', 110, 0, 0, 1, '2024-08-29 14:22:15'),
(4, 3, 2, 'L', 20, 0, 0, 1, '2024-08-29 14:22:15');

-- --------------------------------------------------------

--
-- Table structure for table `working_day`
--

CREATE TABLE `working_day` (
  `wdid` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `workday` int(11) NOT NULL,
  `note` varchar(100) DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `working_day`
--

INSERT INTO `working_day` (`wdid`, `year`, `month`, `workday`, `note`, `regby`, `regdate`, `upby`, `update`) VALUES
(1, 2023, 8, 31, 'test', 1, '2023-08-22 07:23:40', NULL, '2023-08-22 07:23:40'),
(2, 2023, 9, 30, 'Test', 1, '2023-08-24 12:39:39', NULL, '2023-08-24 12:39:39');

-- --------------------------------------------------------

--
-- Table structure for table `work_schedule`
--

CREATE TABLE `work_schedule` (
  `wsid` int(11) NOT NULL,
  `compid` int(11) NOT NULL,
  `wsDate` date NOT NULL,
  `wsTitle` mediumtext NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `upby` int(11) DEFAULT NULL,
  `update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_schedule`
--

INSERT INTO `work_schedule` (`wsid`, `compid`, `wsDate`, `wsTitle`, `status`, `regby`, `regdate`, `upby`, `update`) VALUES
(2, 1, '2023-10-12', 'বর্ণনা ', 0, 1, '2023-10-12 10:17:03', 1, '2023-10-15 12:43:55'),
(3, 1, '2023-10-15', 'Work Schedule Title ', 0, 1, '2023-10-15 12:46:30', NULL, '2023-10-15 12:46:30'),
(4, 8, '2023-10-22', 'অক্টোবর, ২০২৩ মাসের কাজের সিডিউল - ২', 0, 52, '2023-10-22 09:52:23', 52, '2023-10-22 10:02:49');

-- --------------------------------------------------------

--
-- Table structure for table `work_schedule_details`
--

CREATE TABLE `work_schedule_details` (
  `wsdid` int(11) NOT NULL,
  `wsid` int(11) NOT NULL,
  `wDetails` mediumtext NOT NULL,
  `pQuantity` varchar(30) NOT NULL,
  `kQuantity` varchar(30) NOT NULL,
  `psDate` varchar(30) DEFAULT NULL,
  `psName` varchar(100) DEFAULT NULL,
  `peDate` varchar(30) DEFAULT NULL,
  `fsDate` varchar(30) DEFAULT NULL,
  `bfName` varchar(100) DEFAULT NULL,
  `rdDate` varchar(30) DEFAULT NULL,
  `rQuantity` varchar(30) DEFAULT NULL,
  `lQuantity` varchar(30) DEFAULT NULL,
  `regby` int(11) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_schedule_details`
--

INSERT INTO `work_schedule_details` (`wsdid`, `wsid`, `wDetails`, `pQuantity`, `kQuantity`, `psDate`, `psName`, `peDate`, `fsDate`, `bfName`, `rdDate`, `rQuantity`, `lQuantity`, `regby`, `regdate`) VALUES
(7, 2, 'বর্ণনা ', '১০০', '১০০', '10/12/2023', 'বর্ণনা ', '10/12/2023', '10/12/2023', 'বর্ণনা ', '10/12/2023', '৫০', '৫০', 1, '2023-10-15 12:43:55'),
(8, 2, 'বর্ণনা ', '১০০', '১০০', '10/17/2023', '', '', '', '', '', '', '', 1, '2023-10-15 12:43:55'),
(9, 2, 'বর্ণনা ', '১০০', '১০০', '10/18/2023', '', '', '', '', '', '', '', 1, '2023-10-15 12:43:55'),
(10, 2, 'বর্ণনা ', '১০০', '১০০', '10/18/2023', '', '', '', '', '', '', '', 1, '2023-10-15 12:43:55'),
(11, 2, 'বর্ণনা ', '১০০', '১০০', '10/04/2023', '', '', '', '', '', '', '', 1, '2023-10-15 12:43:55'),
(12, 3, 'বর্ণনা ', '১০০', '১০০', '10/15/2023', '', '', '', '', '', '', '', 1, '2023-10-15 12:46:30'),
(13, 3, 'বর্ণনা ', '১০০', '১০০', '10/16/2023', '', '', '', '', '', '', '', 1, '2023-10-15 12:46:30'),
(15, 4, 'বাংরাদেশ পুলিশ হ্যান্ডবুক', '1000', '166', '10/12/2023', 'সোনাবরু প্রেস', '10/17/2023', '10/17/2023', 'খন্দকার বুক বাইন্ডিং', '10/23/2023', '', '', 52, '2023-10-22 10:02:49'),
(16, 4, 'শিক্ষক ডায়েরী', '500', '33', '10/12/2023', 'সোনাবরু প্রেস', '10/14/2023', '10/13/2023', 'সোলাইমান বুক বাইন্ডিং', '10/16/2023', '', '', 52, '2023-10-22 10:02:49'),
(17, 4, 'পুলিশ একাডেমি সারদা', '200', '5.25', '10/12/2023', 'জি এস প্রিন্টার্স', '10/19/2023', '10/19/2023', 'সোলাইমান বুক বাইন্ডিং', '10/22/2023', '', '', 52, '2023-10-22 10:02:49'),
(18, 4, 'ইতিহাস কথা কও', '200', '3.25', '10/14/2023', 'জি এস প্রিন্টার্স', '10/21/2023', '10/21/2023', 'সোলাইমান বুক বাইন্ডিং', '10/26/2023', '', '', 52, '2023-10-22 10:02:49'),
(19, 4, 'পল্লী বাংলার ইতিহাস', '200', '5.75', '10/14/2023', 'জি এস প্রিন্টার্স', '10/21/2023', '10/21/2023', 'সোলাইমান বুক বাইন্ডিং', '10/27/2023', '', '', 52, '2023-10-22 10:02:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_lavels`
--
ALTER TABLE `access_lavels`
  ADD PRIMARY KEY (`ax_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`att_id`);

--
-- Indexes for table `book_size`
--
ALTER TABLE `book_size`
  ADD PRIMARY KEY (`bsid`);

--
-- Indexes for table `caccount_type`
--
ALTER TABLE `caccount_type`
  ADD PRIMARY KEY (`catid`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`catid`);

--
-- Indexes for table `child_aledger`
--
ALTER TABLE `child_aledger`
  ADD PRIMARY KEY (`calid`);

--
-- Indexes for table `child_atype`
--
ALTER TABLE `child_atype`
  ADD PRIMARY KEY (`caid`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`compid`);

--
-- Indexes for table `com_profile`
--
ALTER TABLE `com_profile`
  ADD PRIMARY KEY (`com_pid`);

--
-- Indexes for table `delivery`
--
ALTER TABLE `delivery`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `delivery_product`
--
ALTER TABLE `delivery_product`
  ADD PRIMARY KEY (`dpid`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`dptid`);

--
-- Indexes for table `designation`
--
ALTER TABLE `designation`
  ADD PRIMARY KEY (`dsId`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`docId`);

--
-- Indexes for table `ds_product`
--
ALTER TABLE `ds_product`
  ADD PRIMARY KEY (`dpsid`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`empid`);

--
-- Indexes for table `emp_dev_attendance`
--
ALTER TABLE `emp_dev_attendance`
  ADD PRIMARY KEY (`autoid`);

--
-- Indexes for table `emp_payment`
--
ALTER TABLE `emp_payment`
  ADD PRIMARY KEY (`empPid`);

--
-- Indexes for table `festival_bonus`
--
ALTER TABLE `festival_bonus`
  ADD PRIMARY KEY (`fbid`);

--
-- Indexes for table `leave_apply`
--
ALTER TABLE `leave_apply`
  ADD PRIMARY KEY (`laid`);

--
-- Indexes for table `leave_limit`
--
ALTER TABLE `leave_limit`
  ADD PRIMARY KEY (`llid`);

--
-- Indexes for table `leave_type`
--
ALTER TABLE `leave_type`
  ADD PRIMARY KEY (`ltid`);

--
-- Indexes for table `major_atype`
--
ALTER TABLE `major_atype`
  ADD PRIMARY KEY (`matid`);

--
-- Indexes for table `manufacturer`
--
ALTER TABLE `manufacturer`
  ADD PRIMARY KEY (`mfid`);

--
-- Indexes for table `manufacturer_mproduct`
--
ALTER TABLE `manufacturer_mproduct`
  ADD PRIMARY KEY (`mnpid`);

--
-- Indexes for table `manufacturer_product`
--
ALTER TABLE `manufacturer_product`
  ADD PRIMARY KEY (`mpid`);

--
-- Indexes for table `m_manufacturer`
--
ALTER TABLE `m_manufacturer`
  ADD PRIMARY KEY (`mfid`);

--
-- Indexes for table `m_manufacturer_mproduct`
--
ALTER TABLE `m_manufacturer_mproduct`
  ADD PRIMARY KEY (`mnpid`);

--
-- Indexes for table `m_manufacturer_product`
--
ALTER TABLE `m_manufacturer_product`
  ADD PRIMARY KEY (`mpid`);

--
-- Indexes for table `office_time`
--
ALTER TABLE `office_time`
  ADD PRIMARY KEY (`ot_id`);

--
-- Indexes for table `o_manufacturer`
--
ALTER TABLE `o_manufacturer`
  ADD PRIMARY KEY (`mfid`);

--
-- Indexes for table `o_manufacturer_mproduct`
--
ALTER TABLE `o_manufacturer_mproduct`
  ADD PRIMARY KEY (`mnpid`);

--
-- Indexes for table `o_manufacturer_product`
--
ALTER TABLE `o_manufacturer_product`
  ADD PRIMARY KEY (`mpid`);

--
-- Indexes for table `pquotation`
--
ALTER TABLE `pquotation`
  ADD PRIMARY KEY (`pqid`);

--
-- Indexes for table `pquotation_product`
--
ALTER TABLE `pquotation_product`
  ADD PRIMARY KEY (`pqpid`);

--
-- Indexes for table `preturns`
--
ALTER TABLE `preturns`
  ADD PRIMARY KEY (`prid`);

--
-- Indexes for table `preturns_product`
--
ALTER TABLE `preturns_product`
  ADD PRIMARY KEY (`prpid`);

--
-- Indexes for table `prf_bonus`
--
ALTER TABLE `prf_bonus`
  ADD PRIMARY KEY (`pfid`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`puid`);

--
-- Indexes for table `purchase_product`
--
ALTER TABLE `purchase_product`
  ADD PRIMARY KEY (`pupid`);

--
-- Indexes for table `quotation`
--
ALTER TABLE `quotation`
  ADD PRIMARY KEY (`qutid`);

--
-- Indexes for table `quotation_product`
--
ALTER TABLE `quotation_product`
  ADD PRIMARY KEY (`qutpid`);

--
-- Indexes for table `quotation_service`
--
ALTER TABLE `quotation_service`
  ADD PRIMARY KEY (`qsid`);

--
-- Indexes for table `requisition_aproduct`
--
ALTER TABLE `requisition_aproduct`
  ADD PRIMARY KEY (`rpqid`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`srid`);

--
-- Indexes for table `returns_product`
--
ALTER TABLE `returns_product`
  ADD PRIMARY KEY (`sprid`);

--
-- Indexes for table `salary_structure`
--
ALTER TABLE `salary_structure`
  ADD PRIMARY KEY (`ssid`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`said`);

--
-- Indexes for table `sale_product`
--
ALTER TABLE `sale_product`
  ADD PRIMARY KEY (`spid`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `sma_units`
--
ALTER TABLE `sma_units`
  ADD PRIMARY KEY (`untid`);

--
-- Indexes for table `squotation`
--
ALTER TABLE `squotation`
  ADD PRIMARY KEY (`squid`);

--
-- Indexes for table `squotation_product`
--
ALTER TABLE `squotation_product`
  ADD PRIMARY KEY (`sqpid`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`stid`);

--
-- Indexes for table `store_product`
--
ALTER TABLE `store_product`
  ADD PRIMARY KEY (`spid`);

--
-- Indexes for table `sub_atype`
--
ALTER TABLE `sub_atype`
  ADD PRIMARY KEY (`satid`);

--
-- Indexes for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`scatid`);

--
-- Indexes for table `tbl_user_f_permission`
--
ALTER TABLE `tbl_user_f_permission`
  ADD PRIMARY KEY (`f_id`);

--
-- Indexes for table `tbl_user_m_permission`
--
ALTER TABLE `tbl_user_m_permission`
  ADD PRIMARY KEY (`uperid`);

--
-- Indexes for table `tbl_user_p_permission`
--
ALTER TABLE `tbl_user_p_permission`
  ADD PRIMARY KEY (`pr_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uid`);

--
-- Indexes for table `vaucher`
--
ALTER TABLE `vaucher`
  ADD PRIMARY KEY (`vuid`);

--
-- Indexes for table `vendor`
--
ALTER TABLE `vendor`
  ADD PRIMARY KEY (`vid`);

--
-- Indexes for table `voucher_particular`
--
ALTER TABLE `voucher_particular`
  ADD PRIMARY KEY (`vpid`);

--
-- Indexes for table `working_day`
--
ALTER TABLE `working_day`
  ADD PRIMARY KEY (`wdid`);

--
-- Indexes for table `work_schedule`
--
ALTER TABLE `work_schedule`
  ADD PRIMARY KEY (`wsid`);

--
-- Indexes for table `work_schedule_details`
--
ALTER TABLE `work_schedule_details`
  ADD PRIMARY KEY (`wsdid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_lavels`
--
ALTER TABLE `access_lavels`
  MODIFY `ax_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `att_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `book_size`
--
ALTER TABLE `book_size`
  MODIFY `bsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `caccount_type`
--
ALTER TABLE `caccount_type`
  MODIFY `catid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `catid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `child_aledger`
--
ALTER TABLE `child_aledger`
  MODIFY `calid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `child_atype`
--
ALTER TABLE `child_atype`
  MODIFY `caid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2811;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `compid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `com_profile`
--
ALTER TABLE `com_profile`
  MODIFY `com_pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `delivery`
--
ALTER TABLE `delivery`
  MODIFY `did` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_product`
--
ALTER TABLE `delivery_product`
  MODIFY `dpid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `dptid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `designation`
--
ALTER TABLE `designation`
  MODIFY `dsId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `docId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ds_product`
--
ALTER TABLE `ds_product`
  MODIFY `dpsid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `empid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `emp_dev_attendance`
--
ALTER TABLE `emp_dev_attendance`
  MODIFY `autoid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `emp_payment`
--
ALTER TABLE `emp_payment`
  MODIFY `empPid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `festival_bonus`
--
ALTER TABLE `festival_bonus`
  MODIFY `fbid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_apply`
--
ALTER TABLE `leave_apply`
  MODIFY `laid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_limit`
--
ALTER TABLE `leave_limit`
  MODIFY `llid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_type`
--
ALTER TABLE `leave_type`
  MODIFY `ltid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `major_atype`
--
ALTER TABLE `major_atype`
  MODIFY `matid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `manufacturer`
--
ALTER TABLE `manufacturer`
  MODIFY `mfid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `manufacturer_mproduct`
--
ALTER TABLE `manufacturer_mproduct`
  MODIFY `mnpid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `manufacturer_product`
--
ALTER TABLE `manufacturer_product`
  MODIFY `mpid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `m_manufacturer`
--
ALTER TABLE `m_manufacturer`
  MODIFY `mfid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `m_manufacturer_mproduct`
--
ALTER TABLE `m_manufacturer_mproduct`
  MODIFY `mnpid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `m_manufacturer_product`
--
ALTER TABLE `m_manufacturer_product`
  MODIFY `mpid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `office_time`
--
ALTER TABLE `office_time`
  MODIFY `ot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `o_manufacturer`
--
ALTER TABLE `o_manufacturer`
  MODIFY `mfid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `o_manufacturer_mproduct`
--
ALTER TABLE `o_manufacturer_mproduct`
  MODIFY `mnpid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `o_manufacturer_product`
--
ALTER TABLE `o_manufacturer_product`
  MODIFY `mpid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pquotation`
--
ALTER TABLE `pquotation`
  MODIFY `pqid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pquotation_product`
--
ALTER TABLE `pquotation_product`
  MODIFY `pqpid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `preturns`
--
ALTER TABLE `preturns`
  MODIFY `prid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `preturns_product`
--
ALTER TABLE `preturns_product`
  MODIFY `prpid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prf_bonus`
--
ALTER TABLE `prf_bonus`
  MODIFY `pfid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1388;

--
-- AUTO_INCREMENT for table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `puid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchase_product`
--
ALTER TABLE `purchase_product`
  MODIFY `pupid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `quotation`
--
ALTER TABLE `quotation`
  MODIFY `qutid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `quotation_product`
--
ALTER TABLE `quotation_product`
  MODIFY `qutpid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_service`
--
ALTER TABLE `quotation_service`
  MODIFY `qsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `requisition_aproduct`
--
ALTER TABLE `requisition_aproduct`
  MODIFY `rpqid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `srid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `returns_product`
--
ALTER TABLE `returns_product`
  MODIFY `sprid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salary_structure`
--
ALTER TABLE `salary_structure`
  MODIFY `ssid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `said` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sale_product`
--
ALTER TABLE `sale_product`
  MODIFY `spid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `sma_units`
--
ALTER TABLE `sma_units`
  MODIFY `untid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `squotation`
--
ALTER TABLE `squotation`
  MODIFY `squid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `squotation_product`
--
ALTER TABLE `squotation_product`
  MODIFY `sqpid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `stid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_product`
--
ALTER TABLE `store_product`
  MODIFY `spid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_atype`
--
ALTER TABLE `sub_atype`
  MODIFY `satid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `sub_category`
--
ALTER TABLE `sub_category`
  MODIFY `scatid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `tbl_user_f_permission`
--
ALTER TABLE `tbl_user_f_permission`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_user_m_permission`
--
ALTER TABLE `tbl_user_m_permission`
  MODIFY `uperid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_user_p_permission`
--
ALTER TABLE `tbl_user_p_permission`
  MODIFY `pr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `vaucher`
--
ALTER TABLE `vaucher`
  MODIFY `vuid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor`
--
ALTER TABLE `vendor`
  MODIFY `vid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `voucher_particular`
--
ALTER TABLE `voucher_particular`
  MODIFY `vpid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `working_day`
--
ALTER TABLE `working_day`
  MODIFY `wdid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `work_schedule`
--
ALTER TABLE `work_schedule`
  MODIFY `wsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `work_schedule_details`
--
ALTER TABLE `work_schedule_details`
  MODIFY `wsdid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
