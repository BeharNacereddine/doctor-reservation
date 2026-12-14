-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 16, 2024 at 09:36 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `damsmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `doctor_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `comment` text NOT NULL,
  `rating` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `doctor_id`, `username`, `comment`, `rating`) VALUES
(5, 1, 'aa', 'aa', 2),
(6, 6, 'nacer', 'good', 4),
(7, 9, 'mohamme', 'lolololol', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblappointment`
--

DROP TABLE IF EXISTS `tblappointment`;
CREATE TABLE IF NOT EXISTS `tblappointment` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `AppointmentNumber` int DEFAULT NULL,
  `Name` varchar(250) DEFAULT NULL,
  `MobileNumber` bigint DEFAULT NULL,
  `Email` varchar(250) DEFAULT NULL,
  `AppointmentDate` date DEFAULT NULL,
  `AppointmentTime` time DEFAULT NULL,
  `Specialization` varchar(250) DEFAULT NULL,
  `Doctor` int DEFAULT NULL,
  `Message` mediumtext,
  `ApplyDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `Remark` varchar(250) DEFAULT NULL,
  `Status` varchar(250) DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblappointment`
--

INSERT INTO `tblappointment` (`ID`, `AppointmentNumber`, `Name`, `MobileNumber`, `Email`, `AppointmentDate`, `AppointmentTime`, `Specialization`, `Doctor`, `Message`, `ApplyDate`, `Remark`, `Status`, `UpdationDate`) VALUES
(1, 141561395, 'Rajesh Kaur', 989, 'raj@gmail.com', '2022-11-12', '12:41:00', '2', 2, 'Thanks', '2022-11-10 06:11:50', 'Cancelled due to incorrect mobile number', 'Cancelled', '2022-11-10 12:40:35'),
(2, 499219152, 'Mukesh Yadav', 7977797979, 'mukesh@gmail.com', '2022-11-13', '12:30:00', '2', 2, 'bmnbmngfugwakJDiowhfdgr', '2022-11-10 07:08:58', 'Your appointment has been approved, kindly came at mention time', 'Approved', '2022-11-10 12:34:41'),
(3, 485109480, 'Tina Yadav', 4654564464, 'tina@gmail.com', '2022-11-11', '13:00:00', '1', 1, 'bjnbjh', '2022-11-10 12:08:51', 'Appointment request has been approved', 'Approved', '2022-11-10 14:32:29'),
(4, 611388102, 'Jyoti', 7897987987, 'jyoti@gmail.com', '2022-11-12', '02:00:00', '1', 1, 'Thanks', '2022-11-10 14:31:17', NULL, NULL, NULL),
(5, 607441873, 'Anuj kumar', 1425362514, 'anujkkk@hmak.com', '2022-11-16', '20:50:00', '1', 1, 'NA', '2022-11-11 01:19:37', NULL, NULL, NULL),
(6, 667282012, 'Rahul', 1425251414, 'rk@gmail.com', '2022-11-15', '18:31:00', '2', 2, 'NA', '2022-11-11 01:48:52', 'Approved', 'Approved', '2022-11-11 07:24:25'),
(7, 599829368, 'Anita', 4563214563, 'anta@test.com', '2022-11-25', '15:20:00', '2', 2, 'NA', '2022-11-11 01:49:54', NULL, NULL, NULL),
(8, 940019123, 'Amit Kumar', 1425362514, 'amitkr123@test.com', '2022-11-15', '12:30:00', '13', 4, 'NA', '2022-11-11 01:56:17', 'Your appointment has been approved.', 'Approved', '2022-11-11 01:56:55'),
(9, 927154814, 'ttttttt', 1233, 'SSSS@gmail.com', '2024-04-30', '08:30:00', '5', 5, 'emergency', '2024-04-28 15:22:13', 'okey', 'Approved', '2024-04-28 15:23:01'),
(10, 563351293, 'tqq', 1233, 'qqq@gmail.com', '2024-05-05', '12:05:00', '5', 6, 'ss', '2024-05-05 07:28:32', 'okey', 'Approved', '2024-05-05 07:29:09'),
(11, 659367096, 'sasas', 1233, 'asasa@gmail.com', '2024-05-05', '08:00:00', '6', 6, '', '2024-05-05 07:37:08', NULL, NULL, NULL),
(12, 409324361, 'ass', 12345, 'asas@gmail.com', '2024-05-05', '08:00:00', '6', 6, '', '2024-05-05 07:42:54', NULL, NULL, NULL),
(13, 188912042, 'asa', 123, 'addads@gmail.com', '2024-05-05', '08:00:00', '6', 6, '', '2024-05-05 07:44:57', NULL, NULL, NULL),
(14, 278742652, 'sasas', 123, 'asa@gmail.com', '2024-05-05', '08:00:00', '6', 6, '', '2024-05-05 07:47:33', NULL, NULL, NULL),
(15, 244662495, 'sasa', 1122, 'sa@gmail.com', '2024-05-05', '08:00:00', '6', 6, '', '2024-05-05 07:48:36', NULL, NULL, NULL),
(16, 392765552, 'aaa', 12121, 'aaa@gmail.com', '2024-05-05', '11:00:00', '6', 6, '', '2024-05-05 08:00:11', 'fatak lwa9t ', 'Approved', '2024-05-05 08:01:05'),
(17, 676016293, 'iiiaa', 1212, 'asas@gmail.com', '2024-05-07', '08:00:00', '6', 6, '', '2024-05-05 08:16:38', NULL, NULL, NULL),
(18, 187116135, 'yazidb', 1233, 'tarek@gmail.com', '2024-05-06', '09:00:00', '6', 6, 'jjjjjjjjjjjjjjjjjjjj', '2024-05-05 11:31:01', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbldoctor`
--

DROP TABLE IF EXISTS `tbldoctor`;
CREATE TABLE IF NOT EXISTS `tbldoctor` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `FullName` varchar(250) DEFAULT NULL,
  `MobileNumber` bigint DEFAULT NULL,
  `Email` varchar(250) DEFAULT NULL,
  `Specialization` varchar(250) DEFAULT NULL,
  `address` varchar(50) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `Password` varchar(259) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbldoctor`
--

INSERT INTO `tbldoctor` (`ID`, `FullName`, `MobileNumber`, `Email`, `Specialization`, `address`, `start_time`, `end_time`, `Password`, `CreationDate`) VALUES
(1, 'Dr. Anusakha Singh', 9787979798, 'anu@gmail.com', '1', '', '00:00:00', '00:00:00', 'f925916e2754e5e03f75dd58a5733251', '2022-11-09 15:01:11'),
(2, 'Dr. Pradeep Chauhan', 6464654646, 'pra@gmail.com', '2', '', '00:00:00', '00:00:00', '202cb962ac59075b964b07152d234b70', '2022-11-09 15:01:59'),
(3, 'Garima Singh', 14253625, 'gs123@test.com', '7', '', '00:00:00', '00:00:00', 'f925916e2754e5e03f75dd58a5733251', '2022-11-11 01:28:44'),
(4, 'Shiv Kumar Singh', 1231231230, 'skmr123@test.com', '4', '', '00:00:00', '00:00:00', 'f925916e2754e5e03f75dd58a5733251', '2022-11-11 01:54:44'),
(5, 'tarek saad', 672053135, 'tareksaadk@gmail.com', '5', '', '00:00:00', '12:00:00', '202cb962ac59075b964b07152d234b70', '2024-04-26 14:05:33'),
(6, 'yazid', 123456789, 'yazid@gmail.com', '6', 'alger', '08:00:00', '12:00:00', '202cb962ac59075b964b07152d234b70', '2024-04-28 13:35:31'),
(9, 'zz', 113, 'ee@gmail.com', '2', '', '03:54:00', '15:54:00', '202cb962ac59075b964b07152d234b70', '2024-04-28 13:56:17'),
(10, 'aa', 123456789, 'aa@gmail.com', '1', '', '09:02:00', '16:02:00', '202cb962ac59075b964b07152d234b70', '2024-04-28 14:02:26'),
(11, 'aaaaaa', 123456789, 'aaaa@gmail.com', '11', '', '10:00:00', '15:00:00', '202cb962ac59075b964b07152d234b70', '2024-04-28 14:15:57'),
(12, 'tarek saad', 123456789, 'nacwet@gmail.com', '2', '', '09:00:00', '18:00:00', '202cb962ac59075b964b07152d234b70', '2024-05-05 08:25:07');

-- --------------------------------------------------------

--
-- Table structure for table `tblpage`
--

DROP TABLE IF EXISTS `tblpage`;
CREATE TABLE IF NOT EXISTS `tblpage` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `PageType` varchar(200) DEFAULT NULL,
  `PageTitle` mediumtext,
  `PageDescription` mediumtext,
  `Email` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint DEFAULT NULL,
  `UpdationDate` date DEFAULT NULL,
  `Timing` varchar(200) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpage`
--

INSERT INTO `tblpage` (`ID`, `PageType`, `PageTitle`, `PageDescription`, `Email`, `MobileNumber`, `UpdationDate`, `Timing`) VALUES
(1, 'aboutus', 'About Us', '<div><font color=\"#202124\" face=\"arial, sans-serif\"><b>Our mission declares our purpose of existence as a company and our objectives.</b></font></div><div><font color=\"#202124\" face=\"arial, sans-serif\"><b><br></b></font></div><div><font color=\"#202124\" face=\"arial, sans-serif\"><b>To give every customer much more than what he/she asks for in terms of quality, selection, value for money and customer service, by understanding local tastes and preferences and innovating constantly to eventually provide an unmatched experience in jewellery shopping.</b></font></div>', NULL, NULL, NULL, ''),
(2, 'contactus', 'Contact Us', '890,Sector 62, Gyan Sarovar, GAIL Noida(Delhi/NCR)', 'info@gmail.com', 7896541239, NULL, '10:30 am to 7:30 pm');

-- --------------------------------------------------------

--
-- Table structure for table `tblspecialization`
--

DROP TABLE IF EXISTS `tblspecialization`;
CREATE TABLE IF NOT EXISTS `tblspecialization` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Specialization` varchar(250) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblspecialization`
--

INSERT INTO `tblspecialization` (`ID`, `Specialization`, `CreationDate`) VALUES
(1, 'Orthopedics', '2022-11-09 14:22:33'),
(2, 'Internal Medicine', '2022-11-09 14:23:42'),
(3, 'Obstetrics and Gynecology', '2022-11-09 14:24:14'),
(4, 'Dermatology', '2022-11-09 14:24:42'),
(5, 'Pediatrics', '2022-11-09 14:25:06'),
(6, 'Radiology', '2022-11-09 14:25:31'),
(7, 'General Surgery', '2022-11-09 14:25:52'),
(8, 'Ophthalmology', '2022-11-09 14:27:18'),
(9, 'Family Medicine', '2022-11-09 14:27:52'),
(10, 'Chest Medicine', '2022-11-09 14:28:32'),
(11, 'Anesthesia', '2022-11-09 14:29:12'),
(12, 'Pathology', '2022-11-09 14:29:51'),
(13, 'ENT', '2022-11-09 14:30:13');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
