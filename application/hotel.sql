-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 06:11 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` varchar(11) DEFAULT NULL,
  `user_name` varchar(200) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `entity` varchar(50) NOT NULL,
  `bill_no` varchar(100) DEFAULT NULL,
  `bill_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `user_name`, `action`, `entity`, `bill_no`, `bill_id`, `details`, `created_at`) VALUES
(1, '1', 'Vaijinath', 'delete', 'bill_item', 'BILL-1759331635', 17, 'Deleted bill item', '2025-10-02 14:05:45'),
(2, '1', 'Vaijinath', 'delete', 'bill_item', 'BILL-1759331625', 16, '{\"menu_id\":4,\"menu_name\":\"Item 4\",\"menu_rate\":10,\"quantity\":1}', '2025-10-02 14:11:00'),
(3, '1', 'Vaijinath', 'update', 'bill_item', 'BILL-1759331625', 15, '{\"menu_id\":3,\"menu_name\":\"Item 3\",\"menu_rate\":25,\"quantity\":3,\"total\":75}', '2025-10-02 14:11:00'),
(4, '1', 'Vaijinath', 'update', 'bill_item', 'BILL-1759331625', 15, '{\"menu_id\":3,\"menu_name\":\"Item 3\",\"menu_rate\":25,\"old_quantity\":3,\"new_quantity\":4,\"old_total\":75,\"new_total\":100}', '2025-10-02 14:12:30'),
(5, '1', 'Vaijinath', 'update', 'bill_item', 'BILL-1759331625', 15, '{\"menu_id\":3,\"menu_name\":\"Item 3\",\"menu_rate\":25,\"old_quantity\":4,\"new_quantity\":1,\"old_total\":100,\"new_total\":25}', '2025-10-02 14:12:56'),
(6, '1', 'Vaijinath', 'create', 'bill_item', 'BILL-1759331625', 25, '{\"menu_id\":4,\"menu_name\":\"Item 4\",\"menu_rate\":10,\"quantity\":1}', '2025-10-02 14:12:56'),
(7, '1', 'Vaijinath', 'create', 'bill_item', 'BILL-1759427014', 26, '{\"menu_id\":3,\"menu_name\":\"Item 3\",\"menu_rate\":25,\"quantity\":1}', '2025-10-02 14:13:34'),
(8, '1', 'Vaijinath', 'create', 'bill_item', 'BILL-1759427014', 27, '{\"menu_id\":3,\"menu_name\":\"Item 3\",\"menu_rate\":25,\"quantity\":1}', '2025-10-02 14:13:34'),
(9, '1', 'Vaijinath', 'create', 'bill_item', 'BILL-1759427014', 28, '{\"menu_id\":2,\"menu_name\":\"Item 2\",\"menu_rate\":55,\"quantity\":1}', '2025-10-02 14:13:34'),
(10, '1', 'Vaijinath', 'create', 'bill_item', 'BILL-1759427014', 29, '{\"menu_id\":3,\"menu_name\":\"Item 3\",\"menu_rate\":25,\"quantity\":1}', '2025-10-02 14:13:34'),
(11, '1', 'Vaijinath', 'create', 'bill_item', 'BILL-1759427014', 30, '{\"menu_id\":3,\"menu_name\":\"Item 3\",\"menu_rate\":25,\"quantity\":1}', '2025-10-02 14:13:34'),
(12, '1', 'Vaijinath', 'create', 'bill', 'BILL-1759427014', NULL, 'Created bill (AJAX)', '2025-10-02 14:13:34');

-- --------------------------------------------------------

--
-- Table structure for table `bill`
--

CREATE TABLE `bill` (
  `bill_id` int(11) NOT NULL,
  `bill_no` varchar(100) NOT NULL,
  `table_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `menu_rate` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL,
  `added_by` varchar(11) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `updated_by` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill`
--

INSERT INTO `bill` (`bill_id`, `bill_no`, `table_id`, `menu_id`, `menu_name`, `menu_rate`, `quantity`, `total`, `created_at`, `added_by`, `is_deleted`, `deleted_at`, `updated_by`) VALUES
(4, 'BILL-1732379488', 1, 3, 'Item 3', 25.00, 1, 25.00, '2024-11-24 17:31:28', '1', 0, NULL, NULL),
(5, 'BILL-1732379488', 1, 4, 'Item 4', 25.00, 4, 25.00, '2024-11-24 17:31:28', '1', 0, NULL, NULL),
(6, 'BILL-1732422626', 2, 3, 'Item 3', 25.00, 1, 25.00, '2024-11-24 05:30:26', '1', 0, NULL, NULL),
(7, 'BILL-1759220210', 2, 3, 'Item 3', 25.00, 1, 25.00, '2025-09-30 10:16:50', '1', 0, NULL, NULL),
(8, 'BILL-1759220210', 2, 4, 'Item 4', 10.00, 1, 10.00, '2025-09-30 10:16:50', '1', 0, NULL, NULL),
(9, 'BILL-1759237056', 3, 3, 'Item 3', 25.00, 1, 25.00, '2025-09-30 14:57:36', '1', 0, NULL, NULL),
(10, 'BILL-1759238157', 13, 3, 'Item 3', 25.00, 1, 25.00, '2025-09-30 15:15:57', '1', 0, NULL, NULL),
(11, 'BILL-1759238250', 1, 3, 'Item 3', 25.00, 1, 25.00, '2025-09-30 15:17:30', '1', 0, NULL, NULL),
(12, 'BILL-1759238267', 8, 3, 'Item 3', 25.00, 1, 25.00, '2025-09-30 15:17:47', '1', 0, NULL, NULL),
(13, 'BILL-1759238286', 1, 3, 'Item 3', 25.00, 1, 25.00, '2025-09-30 15:18:06', '1', 0, NULL, NULL),
(14, 'BILL-1759238481', 1, 2, 'Item 2', 55.00, 1, 55.00, '2025-09-30 15:21:21', '1', 0, NULL, NULL),
(15, 'BILL-1759331625', 1, 3, 'Item 3', 25.00, 1, 25.00, '2025-10-01 17:13:45', '1', 0, NULL, '1'),
(16, 'BILL-1759331625', 1, 4, 'Item 4', 10.00, 1, 10.00, '2025-10-01 17:13:45', '1', 1, '2025-10-02 19:41:00', '1'),
(17, 'BILL-1759331635', 1, 3, 'Item 3', 25.00, 3, 75.00, '2025-10-01 17:13:55', '1', 1, '2025-10-02 19:35:45', '1'),
(18, 'BILL-1759331635', 1, 4, 'Item 4', 10.00, 1, 10.00, '2025-10-01 17:13:55', '1', 1, '2025-10-02 14:20:15', '1'),
(19, 'BILL-1759331648', 1, 3, 'Item 3', 25.00, 3, 75.00, '2025-10-01 17:14:08', '1', 1, '2025-10-02 14:01:34', '1'),
(20, 'BILL-1759331648', 1, 4, 'Item 4', 10.00, 1, 10.00, '2025-10-01 17:14:08', '1', 1, '2025-10-02 19:19:59', '1'),
(21, 'BILL-1759331674', 3, 2, 'Item 2', 55.00, 1, 55.00, '2025-10-01 17:14:34', '1', 1, '2025-10-02 14:01:14', '1'),
(22, 'BILL-1759331876', 2, 3, 'Item 3', 25.00, 1, 25.00, '2025-10-01 17:17:56', '1', 1, '2025-10-02 13:46:41', NULL),
(24, 'BILL-1759331674', 3, 2, 'Item 2', 55.00, 1, 55.00, '2025-10-02 13:51:05', '1', 1, '2025-10-02 14:00:39', '1'),
(25, 'BILL-1759331625', 1, 4, 'Item 4', 10.00, 1, 10.00, '2025-10-02 19:42:56', '1', 0, NULL, NULL),
(26, 'BILL-1759427014', 1, 3, 'Item 3', 25.00, 1, 25.00, '2025-10-02 19:43:34', '1', 0, NULL, NULL),
(27, 'BILL-1759427014', 1, 3, 'Item 3', 25.00, 1, 25.00, '2025-10-02 19:43:34', '1', 0, NULL, NULL),
(28, 'BILL-1759427014', 1, 2, 'Item 2', 55.00, 1, 55.00, '2025-10-02 19:43:34', '1', 0, NULL, NULL),
(29, 'BILL-1759427014', 1, 3, 'Item 3', 25.00, 1, 25.00, '2025-10-02 19:43:34', '1', 0, NULL, NULL),
(30, 'BILL-1759427014', 1, 3, 'Item 3', 25.00, 1, 25.00, '2025-10-02 19:43:34', '1', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bill_temp`
--

CREATE TABLE `bill_temp` (
  `id` int(11) NOT NULL,
  `table_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` varchar(10) NOT NULL,
  `ready_status` tinyint(1) NOT NULL DEFAULT 0,
  `ready_at` timestamp NULL DEFAULT NULL,
  `added_by` varchar(11) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill_temp`
--

INSERT INTO `bill_temp` (`id`, `table_id`, `menu_id`, `quantity`, `status`, `ready_status`, `ready_at`, `added_by`, `note`, `created_at`) VALUES
(79, 1, 2, 1, '', 0, NULL, '1', '', '2025-10-28 04:26:24');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `delete_status` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `name`, `delete_status`) VALUES
(1, 'Admin', ''),
(6, 'Captain', '');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(11) NOT NULL,
  `expense_type` varchar(255) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `rent_amount` decimal(10,2) DEFAULT NULL,
  `gas_details` varchar(255) DEFAULT NULL,
  `other_details` varchar(255) DEFAULT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `payment_mode` varchar(50) DEFAULT NULL,
  `light_bill` varchar(255) DEFAULT NULL,
  `payment_screenshot` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`expense_id`, `expense_type`, `staff_id`, `rent_amount`, `gas_details`, `other_details`, `payment_amount`, `payment_mode`, `light_bill`, `payment_screenshot`, `created_at`, `added_by`) VALUES
(1, 'Staff Salary', 1, 0.00, '', '', 1.00, 'Cash', NULL, NULL, '2024-11-18 06:23:36', ''),
(2, 'Light Bill', 0, 0.00, '', '', 2.00, 'Online', NULL, NULL, '2024-11-18 06:24:54', ''),
(3, 'Staff Salary', 1, 0.00, '', '', 3.00, 'Cash', NULL, NULL, '2024-11-18 06:25:50', ''),
(4, 'Other', 0, 0.00, '', 'dfsd', 4.00, 'Cash', NULL, NULL, '2024-11-18 06:27:16', ''),
(5, 'Other', 0, 0.00, '', 'dfsd', 5.00, 'Cash', NULL, NULL, '2024-11-18 06:27:57', ''),
(6, 'Other', 0, 0.00, '', '2312', 6.00, 'Cash', NULL, NULL, '2024-11-18 06:28:09', ''),
(7, 'Rent', 0, 7.00, '', '', 0.00, 'Online', NULL, '1731911529_fitness_certificate.pdf', '2024-11-18 06:32:09', ''),
(8, 'Light Bill', 0, 0.00, '', '', 8.00, 'Online', '1731911547_fitness_certificate.pdf', '1731911547_fitness_certificate1.pdf', '2024-11-18 06:32:27', ''),
(9, 'Rent', 0, 10.00, '', '', 0.00, 'Cash', NULL, NULL, '2024-11-18 06:33:34', ''),
(10, 'Rent', 0, 11.00, '', '', 0.00, 'Cash', NULL, NULL, '2024-11-18 06:34:57', ''),
(11, 'Staff Salary', 1, 0.00, '', '', 9.00, 'Cash', NULL, NULL, '2024-11-24 04:28:03', '1'),
(12, 'Staff Salary', 1, 0.00, '', '', 2323.00, 'Cash', NULL, NULL, '2025-09-30 07:59:41', '1');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `menu_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `rate` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `kitchen_alert` varchar(10) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `added_by` varchar(11) NOT NULL,
  `updated_by` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`menu_id`, `name`, `rate`, `category`, `kitchen_alert`, `stock_quantity`, `created_at`, `updated_at`, `added_by`, `updated_by`) VALUES
(2, 'Item 2', 55.00, 'Food', 'Yes', 0, '2024-11-14 18:59:37', '2024-11-23 06:04:02', '', ''),
(3, 'Item 3', 25.00, 'Food', 'Yes', 0, '2024-11-14 18:59:37', '2024-11-23 06:04:06', '', ''),
(4, 'Item 4', 10.00, 'Drink', 'No', 0, '2024-11-14 18:59:37', '2024-11-23 06:08:12', '', '1'),
(6, 'Item 10', 123.00, 'Food', 'Yes', 0, '2024-11-22 16:02:44', '2024-11-23 06:04:15', '1', '');

-- --------------------------------------------------------

--
-- Table structure for table `mess_members`
--

CREATE TABLE `mess_members` (
  `member_id` int(11) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `membership_type` varchar(20) NOT NULL,
  `fee_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `start_date` date DEFAULT NULL,
  `end_by_date` date DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `payment_screenshot` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mess_members`
--

INSERT INTO `mess_members` (`member_id`, `full_name`, `mobile`, `address`, `membership_type`, `fee_amount`, `start_date`, `end_by_date`, `payment_method`, `payment_screenshot`, `status`, `created_at`, `updated_at`) VALUES
(1, 'vaijinath', '9552529424', 'test', 'both', 2500.00, '2025-10-03', '2025-12-02', 'Online', '1759429562_Screenshot_2025-10-01_102220.png', 'Active', '2025-10-02 18:26:02', '2025-10-02 18:26:02');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `parent_mobile` varchar(15) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `aadhar` varchar(12) DEFAULT NULL,
  `aadhar_file` longblob DEFAULT NULL,
  `photo` longblob DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `added_by` varchar(11) NOT NULL,
  `updated_by` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `name`, `mobile`, `parent_mobile`, `category`, `gender`, `dob`, `email`, `address`, `aadhar`, `aadhar_file`, `photo`, `joining_date`, `created_at`, `updated_on`, `added_by`, `updated_by`) VALUES
(1, 'vaijinath', '1234567890', '1234567890', 'Property Manager', 'Male', '2024-11-11', 'test@test.test', 'test', '123456789098', NULL, NULL, '2024-11-11', '2024-11-22 15:57:27', '2024-11-22 15:57:27', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `table_id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `category` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `added_by` varchar(11) NOT NULL,
  `updated_by` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`table_id`, `name`, `category`, `created_at`, `updated_on`, `added_by`, `updated_by`) VALUES
(1, '1', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(2, '2', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(3, '3', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(4, '4', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(5, '5 five', 'Regular', '2024-11-22 15:58:34', '2025-10-01 18:00:29', '', ''),
(6, '6', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(7, '7', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(8, '8', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(9, '9', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(10, '10', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(11, '11', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(12, '12', 'Regular', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(13, '1', 'Parcel', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(14, '2', 'Parcel', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', ''),
(15, '3', 'Parcel', '2024-11-22 15:58:34', '2024-11-22 15:58:34', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `mobile` bigint(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `department_id` int(11) NOT NULL,
  `delete_status` varchar(1) NOT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `added_by` varchar(11) NOT NULL,
  `updated_by` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `mobile`, `password`, `department_id`, `delete_status`, `added_on`, `updated_on`, `added_by`, `updated_by`) VALUES
(1, 'Vaijinath', 9552529424, '123456', 1, '', '2024-11-17 06:58:26', '2024-11-17 06:58:54', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_log_bill_no` (`bill_no`),
  ADD KEY `idx_activity_log_user_id` (`user_id`);

--
-- Indexes for table `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`bill_id`);

--
-- Indexes for table `bill_temp`
--
ALTER TABLE `bill_temp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`menu_id`);

--
-- Indexes for table `mess_members`
--
ALTER TABLE `mess_members`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`table_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `bill`
--
ALTER TABLE `bill`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `bill_temp`
--
ALTER TABLE `bill_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `menu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `mess_members`
--
ALTER TABLE `mess_members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tables`
--
ALTER TABLE `tables`
  MODIFY `table_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
