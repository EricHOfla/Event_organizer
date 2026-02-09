-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 03, 2026 at 02:14 PM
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
-- Database: `royal_event`
--

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `permission` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `createuser` varchar(255) DEFAULT NULL,
  `deleteuser` varchar(255) DEFAULT NULL,
  `createbid` varchar(255) DEFAULT NULL,
  `updatebid` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `permission`, `createuser`, `deleteuser`, `createbid`, `updatebid`) VALUES
(1, 'Superuser', '1', '1', '1', '1'),
(2, 'Admin', '1', NULL, '1', '1'),
(3, 'User', NULL, NULL, '1', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL,
  `Staffid` varchar(255) DEFAULT NULL,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `FirstName` varchar(255) DEFAULT NULL,
  `LastName` varchar(255) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `EmailId` varchar(200) DEFAULT NULL,
  `Status` int(11) NOT NULL DEFAULT 1,
  `Photo` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT 'avatar15.jpg',
  `Password` varchar(120) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `Staffid`, `AdminName`, `UserName`, `FirstName`, `LastName`, `MobileNumber`, `Email`, `EmailId`, `Status`, `Photo`, `Password`, `AdminRegdate`) VALUES
(2, 'U002', 'Superuser', 'admin', 'Eric', 'Habumugisha', 785263931, 'ericofla1@gmail.com', 'ndbhalerao91@gmail.com', 1, 'b00b9362dedc22ec79b4c0c526a033c1.jpg', '0192023a7bbd73250516f069df18b500', '2022-07-21 10:18:39'),
(28, 'U001', 'User', 'user', 'Suraj', 'Amena', 942397933, 'Suraj@gmail.com', 'Suraj@gmail.com', 1, '148cb4fc341a4825443a0551f6ba6f8c.png', '6ad14ba9986e3615423dfca256d04e3f', '2022-07-25 19:45:45'),
(29, 'ADMIN1', 'Superuser', 'admin', 'Admin', 'Test', 1111111111, 'admin@test.com', NULL, 1, 'avatar15.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-01-29 10:17:46'),
(30, 'USER1', 'User', 'user', 'Test', 'User', 2222222222, 'user@test.com', NULL, 1, 'avatar15.jpg', '$2y$10.w8cI0vD8hc3hVY2/ZuYSVv.CHoq8/LewY5RAqKKm8bLzy3O5e', '2026-01-29 10:17:46'),
(31, 'U3536', 'User', 'kk', 'Eric', 'Habumugisha', 785263931, 'ericofla@gmail.com', NULL, 1, 'avatar15.jpg', '$2y$10$ABhlxf6ItMhBaeVSrmbuseruF/F3r/Jjr6ntbXw6z4llTPQN2UOmC', '2026-01-29 14:02:50');

-- --------------------------------------------------------

--
-- Table structure for table `tblbooking`
--

CREATE TABLE `tblbooking` (
  `ID` int(10) NOT NULL,
  `BookingID` int(10) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL,
  `ServiceID` int(10) DEFAULT NULL,
  `Name` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `EventDate` varchar(200) DEFAULT NULL,
  `EventStartingtime` varchar(200) DEFAULT NULL,
  `EventEndingtime` varchar(200) DEFAULT NULL,
  `VenueAddress` mediumtext DEFAULT NULL,
  `Venue` varchar(255) DEFAULT NULL,
  `NumberOfGuests` int(11) DEFAULT NULL,
  `Budget` varchar(255) DEFAULT NULL,
  `EventType` varchar(200) DEFAULT NULL,
  `AdditionalInformation` mediumtext DEFAULT NULL,
  `Notes` mediumtext DEFAULT NULL,
  `BookingDate` timestamp NULL DEFAULT current_timestamp(),
  `Remark` varchar(200) DEFAULT NULL,
  `Status` varchar(200) DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbooking`
--

INSERT INTO `tblbooking` (`ID`, `BookingID`, `UserID`, `ServiceID`, `Name`, `MobileNumber`, `Email`, `EventDate`, `EventStartingtime`, `EventEndingtime`, `VenueAddress`, `Venue`, `NumberOfGuests`, `Budget`, `EventType`, `AdditionalInformation`, `Notes`, `BookingDate`, `Remark`, `Status`, `UpdationDate`) VALUES
(14, 954554731, NULL, 1, 'Surabhi Kumawat', 8080808080, 'surabhi@gmail.cmo', '2022-03-22', '11 a.m', '12 p.m', 'Suyojeet Tower, near Relience Petrol Pump, Kinaara Hotel, Nashik', NULL, NULL, NULL, 'Birthday Party', 'Special Menu with Professional waiters', NULL, '2022-03-22 09:28:13', 'Done', 'Approved', '2022-03-22 09:37:17'),
(15, 977361722, NULL, 1, 'Jayesh Panghawane', 7070707070, 'jayesh768@gmail.com', '2022-03-24', '1 p.m', '5 p.m', 'Bansi Plaza, near Kumar Hotel, Nashik', NULL, NULL, NULL, 'Wedding', 'Special Menu', NULL, '2022-03-22 09:29:18', NULL, NULL, '2022-03-22 09:37:20'),
(16, NULL, 28, 2, 'kab', NULL, NULL, '2026-01-31', NULL, NULL, NULL, 'kigali', 90, '88888', 'Anniversary', NULL, 'jjj', '2026-01-29 10:18:52', 'ok', 'Approved', '2026-01-29 12:46:07'),
(17, NULL, 28, 3, 'kab', NULL, NULL, '2026-01-29', NULL, NULL, NULL, 'kigali', 700, '590', 'Religious', NULL, '6t5r5rry45e4', '2026-01-29 10:35:23', 'ok', 'Cancelled', '2026-01-29 12:47:14'),
(18, 589747850, 28, 0, 'Suraj kale', 942397933, 'Suraj@gmail.com', '2026-01-31', NULL, NULL, NULL, 'Kigali city', 90, '12345678', 'Wedding', NULL, 'hhh', '2026-01-29 12:37:52', 'ok', 'Approved', '2026-01-29 13:31:41'),
(19, 816065539, 2, 1, 'HABUMUGISHA Eric', 785263931, 'ericofla1@gmail.com', '2026-02-06', '6 PM', '4 PM', 'Kigali Rwanda\r\nSonatube,Kigali', NULL, NULL, NULL, 'Sangeet', 'hhhhhhhhhhhh', NULL, '2026-01-29 13:45:37', NULL, NULL, NULL),
(20, 254845621, 28, 0, 'Suraj Amena', 942397933, 'Suraj@gmail.com', '2026-01-31', NULL, NULL, NULL, 'Kigali city', 78, '8888', 'Charity', NULL, 'bnnnnnnnnnn', '2026-01-29 13:53:36', 'done', 'Approved', '2026-01-29 13:54:06'),
(21, 448234143, 28, 0, 'Suraj Amena', 942397933, 'Suraj@gmail.com', '2026-01-31', NULL, NULL, NULL, 'Kigali city', 8, '888', 'Engagement', NULL, 'jhhbj', '2026-01-29 13:56:12', 'ok', 'Cancelled', '2026-01-29 13:56:37');

-- --------------------------------------------------------

--
-- Table structure for table `tblcompany`
--

CREATE TABLE `tblcompany` (
  `id` int(11) NOT NULL,
  `regno` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `companyname` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `companyemail` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `companyphone` text NOT NULL,
  `companyaddress` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `companylogo` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT 'avatar15.jpg',
  `status` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '0',
  `creationdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcompany`
--

INSERT INTO `tblcompany` (`id`, `regno`, `companyname`, `companyemail`, `country`, `companyphone`, `companyaddress`, `companylogo`, `status`, `creationdate`) VALUES
(4, '43422332', 'Royal Event Software', 'dummy@royalevents.com', 'Rwanda', '+250 7888888', 'Kigali Rwanda', 'logo.jpg', '1', '2022-03-22 12:17:15');

-- --------------------------------------------------------

--
-- Table structure for table `tbleventtype`
--

CREATE TABLE `tbleventtype` (
  `ID` int(10) NOT NULL,
  `EventType` varchar(200) DEFAULT NULL,
  `EventTypeName` varchar(200) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbleventtype`
--

INSERT INTO `tbleventtype` (`ID`, `EventType`, `EventTypeName`, `CreationDate`) VALUES
(1, 'Anniversary', 'Anniversary', '2022-01-22 07:01:39'),
(2, 'Birthday Party', 'Birthday Party', '2022-01-22 07:02:34'),
(3, 'Charity', 'Charity', '2022-01-22 07:02:43'),
(4, 'Cocktail', 'Cocktail', '2022-01-22 07:03:00'),
(5, 'College', 'College', '2022-01-22 07:03:11'),
(6, 'Community', 'Community', '2022-01-22 07:03:24'),
(7, 'Concert', 'Concert', '2022-01-22 07:03:35'),
(8, 'Engagement', 'Engagement', '2022-01-22 07:03:51'),
(9, 'Get Together', 'Get Together', '2022-01-22 07:04:04'),
(10, 'Government', 'Government', '2022-01-22 07:04:15'),
(11, 'Night Club', 'Night Club', '2022-01-22 07:04:26'),
(13, 'Post Wedding', 'Post Wedding', '2022-01-22 07:05:01'),
(14, 'Pre Engagement', 'Pre Engagement', '2022-01-22 07:05:18'),
(15, 'Religious', 'Religious', '2022-01-22 07:05:27'),
(16, 'Sangeet', 'Sangeet', '2022-01-22 07:05:43'),
(17, 'Social', 'Social', '2022-01-22 07:05:58'),
(18, 'Wedding', 'Wedding', '2022-01-22 07:06:07');

-- --------------------------------------------------------

--
-- Table structure for table `tblnotifications`
--

CREATE TABLE `tblnotifications` (
  `ID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `BookingID` int(11) DEFAULT NULL,
  `Message` text DEFAULT NULL,
  `Status` int(1) DEFAULT 0,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblnotifications`
--

INSERT INTO `tblnotifications` (`ID`, `UserID`, `BookingID`, `Message`, `Status`, `CreationDate`) VALUES
(1, 28, 20, 'Your booking #254845621 has been approved.', 1, '2026-01-29 13:54:06'),
(2, 28, 21, 'Your booking #448234143 has been cancelled.', 1, '2026-01-29 13:56:37');

-- --------------------------------------------------------

--
-- Table structure for table `tblservice`
--

CREATE TABLE `tblservice` (
  `ID` int(10) NOT NULL,
  `ServiceName` varchar(200) DEFAULT NULL,
  `SerDes` varchar(250) NOT NULL,
  `ServicePrice` varchar(200) DEFAULT NULL,
  `CategoryName` varchar(200) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblservice`
--

INSERT INTO `tblservice` (`ID`, `ServiceName`, `SerDes`, `ServicePrice`, `CategoryName`, `CreationDate`) VALUES
(1, 'Party decorations', 'we finish designing 4 hours  before your ceremony .', '8000', 'Decorations', '2022-01-24 07:17:43'),
(2, 'Party DJ', '(we install the DJ equipment 1 hour before your selected event start time)', '700', 'Entertainment', '2022-01-24 07:18:32'),
(3, 'Ceremony Music', 'Our ceremony music service is a popular add on to our wedding DJ stay all day hire.', '650', 'Entertainment', '2022-01-24 07:19:14'),
(4, 'Photo Booth Hire', 'we install the DJ equipment before your ceremony ', '500', 'Photography', '2022-01-24 07:19:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblbooking`
--
ALTER TABLE `tblbooking`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ServiceID` (`ServiceID`),
  ADD KEY `EventType` (`EventType`(191));

--
-- Indexes for table `tblcompany`
--
ALTER TABLE `tblcompany`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbleventtype`
--
ALTER TABLE `tbleventtype`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `EventType` (`EventType`(191));

--
-- Indexes for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblservice`
--
ALTER TABLE `tblservice`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID` (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tblbooking`
--
ALTER TABLE `tblbooking`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tblcompany`
--
ALTER TABLE `tblcompany`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbleventtype`
--
ALTER TABLE `tbleventtype`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblservice`
--
ALTER TABLE `tblservice`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
