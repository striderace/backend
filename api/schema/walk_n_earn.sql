-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2025 at 11:54 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `walk_n_earn`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cms_pages`
--

CREATE TABLE `tbl_cms_pages` (
  `id` bigint(20) NOT NULL,
  `page_name` text NOT NULL,
  `title` text NOT NULL,
  `contents` longblob NOT NULL,
  `insertdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_cms_pages`
--

INSERT INTO `tbl_cms_pages` (`id`, `page_name`, `title`, `contents`, `insertdate`, `updated_at`) VALUES
(1, 'terms_conditions', 'Terms & Conditions', 0x3c703e3c7374726f6e673e5465726d732026616d703b20436f6e646974696f6e733c6272202f3e3c2f7374726f6e673e3c2f703e0d0a3c703e3c7374726f6e673e4c6f72656d20497073756d3c2f7374726f6e673e2069732073696d706c792064756d6d792074657874206f6620746865207072696e74696e6720616e64207479706573657474696e6720696e6475737472792e204c6f72656d20497073756d20686173206265656e2074686520696e6475737472792773207374616e646172642064756d6d79207465787420657665722073696e6365207468652031353030732c207768656e20616e20756e6b6e6f776e207072696e74657220746f6f6b20612067616c6c6579206f66207479706520616e6420736372616d626c656420697420746f206d616b65206120747970652073706563696d656e20626f6f6b2e20497420686173207375727669766564206e6f74206f6e6c7920666976652063656e7475726965732c2062757420616c736f20746865206c65617020696e746f20656c656374726f6e6963207479706573657474696e672c2072656d61696e696e6720657373656e7469616c6c7920756e6368616e6765642e2049742077617320706f70756c61726973656420696e207468652031393630732077697468207468652072656c65617365206f66204c657472617365742073686565747320636f6e7461696e696e67204c6f72656d20497073756d2070617373616765732c20616e64206d6f726520726563656e746c792077697468206465736b746f70207075626c697368696e6720736f667477617265206c696b6520416c64757320506167654d616b657220696e636c7564696e672076657273696f6e73206f66204c6f72656d20497073756d2e3c2f703e, '2021-05-25 05:04:07', '2022-11-14 06:20:16'),
(2, 'help_faq', 'Help & FAQ\'s', 0x3c703e3c7374726f6e673e48656c702026616d703b2046415127733c6272202f3e3c2f7374726f6e673e3c2f703e0d0a3c703e3c7374726f6e673e4c6f72656d20497073756d3c2f7374726f6e673e266e6273703b69732073696d706c792064756d6d792074657874206f6620746865207072696e74696e6720616e64207479706573657474696e6720696e6475737472792e204c6f72656d20497073756d20686173206265656e2074686520696e6475737472792773207374616e646172642064756d6d79207465787420657665722073696e6365207468652031353030732c207768656e20616e20756e6b6e6f776e207072696e74657220746f6f6b20612067616c6c6579206f66207479706520616e6420736372616d626c656420697420746f206d616b65206120747970652073706563696d656e20626f6f6b2e20497420686173207375727669766564206e6f74206f6e6c7920666976652063656e7475726965732c2062757420616c736f20746865206c65617020696e746f20656c656374726f6e6963207479706573657474696e672c2072656d61696e696e6720657373656e7469616c6c7920756e6368616e6765642e2049742077617320706f70756c61726973656420696e207468652031393630732077697468207468652072656c65617365206f66204c657472617365742073686565747320636f6e7461696e696e67204c6f72656d20497073756d2070617373616765732c20616e64206d6f726520726563656e746c792077697468206465736b746f70207075626c697368696e6720736f667477617265206c696b6520416c64757320506167654d616b657220696e636c7564696e672076657273696f6e73206f66204c6f72656d20497073756d2e3c2f703e, '2021-05-25 08:12:10', '2021-05-27 12:48:52'),
(3, 'about_us', 'About Us', 0x3c703e3c7374726f6e673e41626f75742055733c6272202f3e3c2f7374726f6e673e3c2f703e0d0a3c703e3c7374726f6e673e4c6f72656d20497073756d3c2f7374726f6e673e266e6273703b69732073696d706c792064756d6d792074657874206f6620746865207072696e74696e6720616e64207479706573657474696e6720696e6475737472792e204c6f72656d20497073756d20686173206265656e2074686520696e6475737472792773207374616e646172642064756d6d79207465787420657665722073696e6365207468652031353030732c207768656e20616e20756e6b6e6f776e207072696e74657220746f6f6b20612067616c6c6579206f66207479706520616e6420736372616d626c656420697420746f206d616b65206120747970652073706563696d656e20626f6f6b2e20497420686173207375727669766564206e6f74206f6e6c7920666976652063656e7475726965732c2062757420616c736f20746865206c65617020696e746f20656c656374726f6e6963207479706573657474696e672c2072656d61696e696e6720657373656e7469616c6c7920756e6368616e6765642e2049742077617320706f70756c61726973656420696e207468652031393630732077697468207468652072656c65617365206f66204c657472617365742073686565747320636f6e7461696e696e67204c6f72656d20497073756d2070617373616765732c20616e64206d6f726520726563656e746c792077697468206465736b746f70207075626c697368696e6720736f667477617265206c696b6520416c64757320506167654d616b657220696e636c7564696e672076657273696f6e73206f66204c6f72656d20497073756d2e3c2f703e, '2021-05-26 22:29:39', '2021-05-27 12:49:06'),
(4, 'privacy_policy', 'Privacy Policy', 0x3c703e3c7374726f6e673e5072697661637920506f6c6963793c6272202f3e3c2f7374726f6e673e3c2f703e0d0a3c703e3c7374726f6e673e4c6f72656d20497073756d3c2f7374726f6e673e2069732073696d706c792064756d6d792074657874206f6620746865207072696e74696e6720616e64207479706573657474696e6720696e6475737472792e204c6f72656d20497073756d20686173206265656e2074686520696e6475737472792773207374616e646172642064756d6d79207465787420657665722073696e6365207468652031353030732c207768656e20616e20756e6b6e6f776e207072696e74657220746f6f6b20612067616c6c6579206f66207479706520616e6420736372616d626c656420697420746f206d616b65206120747970652073706563696d656e20626f6f6b2e20497420686173207375727669766564206e6f74206f6e6c7920666976652063656e7475726965732c2062757420616c736f20746865206c65617020696e746f20656c656374726f6e6963207479706573657474696e672c2072656d61696e696e6720657373656e7469616c6c7920756e6368616e6765642e2049742077617320706f70756c61726973656420696e207468652031393630732077697468207468652072656c65617365206f66204c657472617365742073686565747320636f6e7461696e696e67204c6f72656d20497073756d2070617373616765732c20616e64206d6f726520726563656e746c792077697468206465736b746f70207075626c697368696e6720736f667477617265206c696b6520416c64757320506167654d616b657220696e636c7564696e672076657273696f6e73206f66204c6f72656d20497073756d2e3c2f703e, '2022-05-23 07:52:13', '2022-05-23 10:07:13');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_us`
--

CREATE TABLE `tbl_contact_us` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `email` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` enum('Pending','Resolved','Escalated') NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `insertdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact_us`
--

INSERT INTO `tbl_contact_us` (`id`, `user_id`, `subject`, `email`, `description`, `status`, `updated_at`, `insertdate`) VALUES
(1, 1, 'login', 'abc@gmail.com', 'how to login and logout..', 'Pending', '2022-12-29 11:56:55', '2022-11-14 06:03:12');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notification`
--

CREATE TABLE `tbl_notification` (
  `id` bigint(20) NOT NULL,
  `sender_id` bigint(20) NOT NULL DEFAULT 0,
  `receiver_id` bigint(20) NOT NULL,
  `reference_id` bigint(20) NOT NULL,
  `message` text NOT NULL,
  `notification_type` varchar(50) NOT NULL,
  `status` enum('Read','Unread') NOT NULL DEFAULT 'Unread',
  `insertdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_notification`
--

INSERT INTO `tbl_notification` (`id`, `sender_id`, `receiver_id`, `reference_id`, `message`, `notification_type`, `status`, `insertdate`) VALUES
(13, 0, 2, 1, 'Your phone is hacked!!', 'Rating', 'Unread', '2022-12-20 08:50:07'),
(18, 0, 1, 1, 'Your phone is hacked!!', 'Rating', 'Unread', '2022-12-20 09:15:00'),
(22, 0, 1, 1, 'Your property request has been declined by admin.', 'Admin_notification', 'Unread', '2022-12-21 11:35:51'),
(23, 0, 1, 2, 'Your property request has been accepted by admin.', 'Admin_notification', 'Unread', '2022-12-21 11:36:09'),
(24, 0, 2, 2, 'afafsvf', 'Admin_notification', 'Unread', '2022-12-21 13:42:48'),
(25, 0, 2, 3, 'vsav', 'Admin_notification', 'Unread', '2022-12-21 13:43:43'),
(26, 0, 1, 3, 'vsav', 'Admin_notification', 'Unread', '2022-12-21 13:43:44'),
(27, 0, 2, 4, 'sdfbvdfbdfbe', 'Admin_notification', 'Unread', '2022-12-21 13:44:38'),
(28, 0, 1, 4, 'sdfbvdfbdfbe', 'Admin_notification', 'Unread', '2022-12-21 13:44:38'),
(29, 1, 2, 11, 'Your booking has been confirmed.', 'Booking_customer', 'Unread', '2022-12-28 10:12:05'),
(30, 2, 1, 11, 'You have a new booking.', 'Booking_owner', 'Unread', '2022-12-28 10:12:05'),
(31, 1, 2, 14, 'Your booking has been confirmed.', 'Booking_customer', 'Unread', '2023-02-02 06:46:58'),
(32, 2, 1, 14, 'You have a new booking.', 'Booking_owner', 'Unread', '2023-02-02 06:46:58');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_settings`
--

CREATE TABLE `tbl_settings` (
  `id` int(11) NOT NULL,
  `attribute_name` varchar(32) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `attribute_value` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `updatedate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `insertdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_settings`
--

INSERT INTO `tbl_settings` (`id`, `attribute_name`, `attribute_value`, `updatedate`, `insertdate`) VALUES
(1, 'commission', '15', '2022-12-26 05:27:22', '2022-06-30 07:15:17'),
(2, 'taxes_service', '100', '2022-12-26 05:27:22', '2022-06-30 07:15:33'),
(3, 'cancellation_fee', '50', '2022-12-26 05:26:45', '2022-06-30 07:15:33');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(11) NOT NULL,
  `social_id` varchar(64) NOT NULL,
  `parent_id` bigint(20) NOT NULL DEFAULT 0,
  `first_name` varchar(64) NOT NULL,
  `last_name` varchar(64) NOT NULL,
  `country_code` varchar(8) NOT NULL,
  `phone` varchar(32) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `user_type` enum('Customer','Hotel_Owner','Sub_User') NOT NULL COMMENT '''Customer'',''Hotel_Owner'',''Sub_User''',
  `profile_image` varchar(64) DEFAULT 'default_user_image.jpg',
  `latitude` varchar(64) NOT NULL,
  `longitude` varchar(64) NOT NULL,
  `signup_type` enum('Normal','Facebook','Google','Apple') NOT NULL COMMENT '''Normal'',''Facebook'',''Google'',''Apple''',
  `owner_id_proof` text DEFAULT NULL,
  `hotel_license` text DEFAULT NULL,
  `login` enum('Offline','Online') NOT NULL,
  `last_login` datetime NOT NULL,
  `wallet_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('Active','Inactive','Pending','Deleted') NOT NULL COMMENT '''Active'',''Inactive'',''Pending'',''Deleted''',
  `insertdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `social_id`, `parent_id`, `first_name`, `last_name`, `country_code`, `phone`, `email`, `password`, `user_type`, `profile_image`, `latitude`, `longitude`, `signup_type`, `owner_id_proof`, `hotel_license`, `login`, `last_login`, `wallet_balance`, `status`, `insertdate`, `updatetime`) VALUES
(1, '', 0, 'local', 'Users', '+91', '9874563210', 'abc@gmail.com', 'UZ1WbBV3pb5iWVRVcy+XWQ==', 'Hotel_Owner', '389325684.jpg', '20.398694587231322', '72.83188471766913', 'Normal', '215403314.jpg', '150601813.jpg', 'Offline', '2022-11-14 10:56:11', '0.00', 'Active', '2022-11-08 12:01:40', '2022-12-26 09:31:56'),
(2, '', 0, 'Tom', 'parker', '+91', '123456789', 'xyz@gmail.com', 'UZ1WbBV3pb5iWVRVcy+XWQ==', 'Customer', '389325684.jpg', '21.220949340896116', '72.86607040634239', 'Normal', NULL, NULL, 'Offline', '2022-11-09 15:32:40', '0.00', 'Active', '2022-11-08 12:01:40', '2022-12-27 06:45:02'),
(3, '', 1, 'jerry update', 'patel', '+91', '987452136', 'abcd@gmail.com', 'GIyQf382L9n5nnsaXKS3Pg==', 'Sub_User', 'default_user_image.jpg', '', '', 'Normal', NULL, NULL, 'Offline', '2022-12-16 15:27:22', '0.00', 'Inactive', '2022-12-08 12:02:15', '2022-12-28 10:50:17'),
(4, '', 1, 'Homey', '', '+91', '9874521321_Deleted', 'abcd1@gmail.com_Deleted', 'GIyQf382L9n5nnsaXKS3Pg==', 'Sub_User', 'default_user_image.jpg', '', '', 'Normal', NULL, NULL, 'Online', '2022-12-16 16:23:07', '0.00', 'Active', '2022-12-16 10:53:07', '2022-12-28 07:22:06'),
(12, '', 1, 'harsh', 'patel', '+91', '9874521361', 'fewoy39800@pro5g.com', 'GIyQf382L9n5nnsaXKS3Pg==', 'Sub_User', 'default_user_image.jpg', '', '', 'Normal', NULL, NULL, 'Online', '2022-12-28 19:04:17', '0.00', 'Active', '2022-12-28 13:34:17', '2022-12-28 13:34:17'),
(13, '', 0, 'Tony', 'Stark', '+91', '1234567890', 'tony@gmail.com', 'UZ1WbBV3pb5iWVRVcy+XWQ==', 'Customer', '389325684.jpg', '21.220949340896116', '72.86607040634239', 'Normal', NULL, NULL, 'Offline', '2022-11-09 15:32:40', '0.00', 'Active', '2022-11-08 12:01:40', '2023-01-09 09:38:31'),
(14, '', 0, 'owner', 'Users', '+91', '6568798654', 'owner@gmail.com', 'UZ1WbBV3pb5iWVRVcy+XWQ==', 'Hotel_Owner', '389325684.jpg', '20.398694587231322', '72.83188471766913', 'Normal', '215403314.jpg', '150601813.jpg', 'Offline', '2022-11-14 10:56:11', '0.00', 'Active', '2022-11-08 12:01:40', '2022-12-26 09:31:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_device`
--

CREATE TABLE `tbl_user_device` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `language` varchar(10) NOT NULL,
  `timezone` varchar(64) NOT NULL,
  `currency` varchar(128) NOT NULL COMMENT '''Dollar'',''SAR''',
  `token` text NOT NULL,
  `device_id` text NOT NULL,
  `device_type` char(1) NOT NULL,
  `uuid` varchar(64) NOT NULL,
  `os_version` varchar(8) NOT NULL,
  `app_version` varchar(8) NOT NULL,
  `version_name` varchar(8) NOT NULL,
  `device_name` varchar(64) NOT NULL,
  `model_name` varchar(64) NOT NULL,
  `ip` varchar(32) NOT NULL,
  `insertdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_user_device`
--

INSERT INTO `tbl_user_device` (`id`, `user_id`, `language`, `timezone`, `currency`, `token`, `device_id`, `device_type`, `uuid`, `os_version`, `app_version`, `version_name`, `device_name`, `model_name`, `ip`, `insertdate`) VALUES
(1, 1, 'en', 'Asia/Kolkata', 'Dollar', '16684035713rN9BVtlnJtOd35fkVcpUw1va', 'fP1WympkTTO-koOUaRkyVc:APA91bHTXowUDPKsbjnl2dJRekPEYwCdqXLcBoevTpd-7m0tqpjHljQ_Z37dX35KXzrNZC45i7oKBsv1kW6dnnQgrscxmIrI4BUEM7ggBH8DuULlu0wMXmra30rHGExwRkjUdy2LuAVA', 'A', '', '', '', '', '', '', '', '2022-11-08 12:01:40'),
(2, 2, 'en', 'Asia/Kolkata', 'Dollar', '16684035713rN9BVtlnJtOd35fkVcpUw1su', 'fP1WympkTTO-koOUaRkyVc:APA91bHTXowUDPKsbjnl2dJRekPEYwCdqXLcBoevTpd-7m0tqpjHljQ_Z37dX35KXzrNZC45i7oKBsv1kW6dnnQgrscxmIrI4BUEM7ggBH8DuULlu0wMXmra30rHGExwRkjUdy2LuAVA', 'A', '', '', '', '', '', '', '', '2022-11-08 12:01:40'),
(3, 3, 'ar', 'Asia/Kolkata', 'Dollar', '', 'dqdqd', 'A', '', '', '', '', '', '', '', '2022-12-08 12:02:15'),
(4, 4, 'en', 'Asia/Kolkata', 'Dollar', '', '', 'A', '', '', '', '', '', '', '', '2022-12-16 10:53:07'),
(6, 11, 'en', 'Asia/Kolkata', '', '16722327605xBUr6BPCcKkFnk7568GWFqXP', 'wefwef', 'A', '', '', '', '', '', '', '', '2022-12-28 13:05:59'),
(7, 12, 'en', 'Asia/Kolkata', '', '16722344584iEcun5a8FvJHRatDsEVWdMoF', 'wefwef', 'A', '', '', '', '', '', '', '', '2022-12-28 13:34:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_cms_pages`
--
ALTER TABLE `tbl_cms_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact_us`
--
ALTER TABLE `tbl_contact_us`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `full_name` (`first_name`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `tbl_user_device`
--
ALTER TABLE `tbl_user_device`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`,`user_id`,`device_type`,`insertdate`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_cms_pages`
--
ALTER TABLE `tbl_cms_pages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_contact_us`
--
ALTER TABLE `tbl_contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_user_device`
--
ALTER TABLE `tbl_user_device`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
