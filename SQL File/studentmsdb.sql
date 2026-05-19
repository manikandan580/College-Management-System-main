-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 09, 2026 at 02:01 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `studentmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

DROP TABLE IF EXISTS `tbladmin`;
CREATE TABLE IF NOT EXISTS `tbladmin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Password` varchar(200) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`id`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'Admin', 'admin', 9876543214, 'Abc@college.edu', 'f925916e2754e5e03f75dd58a5733251', '2026-02-28 18:00:00'),
(2, 'Fees Admin', 'fees', 9876543215, 'abc@college.edu', 'f925916e2754e5e03f75dd58a5733251', '2026-02-28 18:00:00'),
(3, 'Transport Admin', 'transport', 9876543216, 'abc@college.edu', 'f925916e2754e5e03f75dd58a5733251', '2026-02-28 18:00:00'),
(4, 'Sports Admin', 'sports', 9876543217, 'abc@college.edu', 'f925916e2754e5e03f75dd58a5733251', '2026-02-28 18:00:00'),
(5, 'Placement Admin', 'placement', 9876543218, 'abc@college.edu', 'f925916e2754e5e03f75dd58a5733251', '2026-02-28 18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblattendance`
--

DROP TABLE IF EXISTS `tblattendance`;
CREATE TABLE IF NOT EXISTS `tblattendance` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `StudentId` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `AttendanceDate` date DEFAULT NULL,
  `Status` enum('P','A','L') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `StaffId` int DEFAULT NULL,
  `DepartmentId` int DEFAULT NULL,
  `CourseId` int DEFAULT NULL,
  `Year` int DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblattendance`
--

INSERT INTO `tblattendance` (`ID`, `StudentId`, `AttendanceDate`, `Status`, `StaffId`, `DepartmentId`, `CourseId`, `Year`) VALUES
(1, '2', '2026-03-01', 'P', 2, 2, 2, 1),
(2, '3', '2026-03-01', 'P', 3, 3, 3, 1),
(3, '4', '2026-03-01', 'A', 4, 4, 4, 2),
(4, '5', '2026-03-01', 'P', 5, 5, 5, 2),
(5, '6', '2026-03-01', 'L', 6, 6, 6, 3),
(6, '7', '2026-02-28', 'P', 1, 1, 1, 1),
(7, '8', '2026-02-28', 'P', 2, 2, 2, 1),
(8, '9', '2026-02-28', 'A', 3, 3, 3, 2),
(9, '10', '2026-02-28', 'P', 4, 4, 4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblbus`
--

DROP TABLE IF EXISTS `tblbus`;
CREATE TABLE IF NOT EXISTS `tblbus` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `BusName` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `BusImage` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `DriverName` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `DriverContact` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `StartPoint` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `EndPoint` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Route` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblbus`
--

INSERT INTO `tblbus` (`ID`, `BusName`, `BusImage`, `DriverName`, `DriverContact`, `StartPoint`, `EndPoint`, `Route`, `PostingDate`) VALUES
(1, 'College Bus 1', 'bus1.jpg', 'Suresh Kumar', '9876543311', 'University Gate', 'City Mall', 'University Gate → Library → Bus Stand → City Mall', '2026-02-28 18:00:00'),
(2, 'College Bus 2', 'bus2.jpg', 'Mahesh Singh', '9876543322', 'Railway Station', 'Medical College', 'Railway Station → Market → Temple → Medical College', '2026-02-28 18:00:00'),
(3, 'College Bus 3', 'bus3.jpg', 'Ramesh Yadav', '9876543333', 'Airport', 'IT Park', 'Airport → Hotel → Signal → IT Park', '2026-02-28 18:00:00'),
(4, 'College Bus 4', 'bus4.jpg', 'Dinesh Patel', '9876543344', 'Old City', 'New Campus', 'Old City → Bridge → Mall → New Campus', '2026-02-28 18:00:00'),
(5, 'College Bus 5', 'bus5.jpg', 'Ganesh Rao', '9876543355', 'Beach Road', 'University', 'Beach Road → Garden → Circle → University', '2026-02-28 18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblcourse`
--

DROP TABLE IF EXISTS `tblcourse`;
CREATE TABLE IF NOT EXISTS `tblcourse` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `CourseName` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DepartmentID` int DEFAULT NULL,
  `Year` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblcourse`
--

INSERT INTO `tblcourse` (`ID`, `CourseName`, `DepartmentID`, `Year`, `Status`) VALUES
(1, 'B.Sc', 1, '1st Year', 'active'),
(2, 'IT', 1, '1nd Year', 'active'),
(3, 'B.Sc', 1, '3rd Year', 'active'),
(4, 'BCA', 1, '1st Year', 'active'),
(5, 'BCA', 1, '2nd Year', 'active'),
(6, 'BCA', 1, '3rd Year', 'active'),
(7, 'B.Com', 2, '1st Year', 'active'),
(8, 'B.Com', 2, '2nd Year', 'active'),
(9, 'B.Com', 2, '3rd Year', 'active'),
(10, 'BBA', 2, '1st Year', 'active'),
(11, 'BBA', 2, '2nd Year', 'active'),
(12, 'BBA', 2, '3rd Year', 'active'),
(13, 'M.Sc ', 1, '1st Year', 'active'),
(14, 'M.Sc ', 1, '2nd Year', 'active'),
(15, 'M.Com', 2, '1st Year', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartments`
--

DROP TABLE IF EXISTS `tbldepartments`;
CREATE TABLE IF NOT EXISTS `tbldepartments` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `DepartmentName` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbldepartments`
--

INSERT INTO `tbldepartments` (`ID`, `DepartmentName`) VALUES
(1, 'Computer Science'),
(2, 'Information Technology'),
(3, 'Commerce'),
(4, 'Business Administration'),
(5, 'Mathematics'),
(6, 'Physics'),
(7, 'Chemistry'),
(8, 'English'),
(9, 'Tamil'),
(10, 'History'),
(11, 'Economics'),
(12, 'Microbiology'),
(13, 'Biotechnology'),
(14, 'Electronics'),
(15, 'Management Studies');

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

DROP TABLE IF EXISTS `tblemployees`;
CREATE TABLE IF NOT EXISTS `tblemployees` (
  `id` int NOT NULL AUTO_INCREMENT,
  `EmpId` varchar(100) NOT NULL,
  `FirstName` varchar(150) DEFAULT NULL,
  `LastName` varchar(150) DEFAULT NULL,
  `EmailId` varchar(200) DEFAULT NULL,
  `CourseId` int DEFAULT NULL,
  `DepartmentId` int DEFAULT NULL,
  `Password` varchar(180) DEFAULT NULL,
  `Gender` varchar(100) DEFAULT NULL,
  `Dob` varchar(100) DEFAULT NULL,
  `Subjects` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `City` varchar(200) DEFAULT NULL,
  `Country` varchar(150) DEFAULT NULL,
  `Phonenumber` char(11) DEFAULT NULL,
  `Status` int DEFAULT NULL,
  `RegDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`id`, `EmpId`, `FirstName`, `LastName`, `EmailId`, `CourseId`, `DepartmentId`, `Password`, `Gender`, `Dob`, `Subjects`, `Address`, `City`, `Country`, `Phonenumber`, `Status`, `RegDate`) VALUES
(1, 'EMP001', 'Arun', 'Kumar', 'arun@college.com', 1, 1, 'f925916e2754e5e03f75dd58a5733251', 'Male', '1985-05-10', 'Programming, Data Structures', '12 Anna Nagar', 'Madurai', 'India', '9876543210', 1, '2026-03-04 01:33:15'),
(2, 'EMP002', 'Priya', 'Sharma', 'priya@college.com', 2, 1, 'f925916e2754e5e03f75dd58a5733251', 'Female', '1988-08-15', 'Database, PHP', '45 KK Nagar', 'Madurai', 'India', '9876543211', 1, '2026-03-04 01:33:15'),
(3, 'EMP003', 'Ramesh', 'Babu', 'ramesh@college.com', 3, 3, 'f925916e2754e5e03f75dd58a5733251', 'Male', '1982-02-20', 'Accounting, Finance', '22 Simmakkal', 'Madurai', 'India', '9876543212', 1, '2026-03-04 01:33:15'),
(4, 'EMP004', 'Lakshmi', 'Devi', 'lakshmi@college.com', 4, 4, 'f925916e2754e5e03f75dd58a5733251', 'Female', '1990-11-05', 'Management, Marketing', '78 Alagarkoil Road', 'Madurai', 'India', '9876543213', 1, '2026-03-04 01:33:15'),
(5, 'EMP005', 'Suresh', 'Kannan', 'suresh@college.com', 5, 5, 'f925916e2754e5e03f75dd58a5733251', 'Male', '1987-07-12', 'Algebra, Calculus', '90 Thirunagar', 'Madurai', 'India', '9876543214', 1, '2026-03-04 01:33:15'),
(6, 'EMP006', 'Meena', 'Ravi', 'meena@college.com', 6, 6, 'f925916e2754e5e03f75dd58a5733251', 'Female', '1991-03-25', 'Physics Theory, Lab', '14 Bypass Road', 'Madurai', 'India', '9876543215', 1, '2026-03-04 01:33:15'),
(7, 'EMP007', 'Karthik', 'Raj', 'karthik@college.com', 7, 7, 'f925916e2754e5e03f75dd58a5733251', 'Male', '1984-09-18', 'Organic Chemistry', '5 Mattuthavani', 'Madurai', 'India', '9876543216', 1, '2026-03-04 01:33:15'),
(8, 'EMP008', 'Divya', 'Mohan', 'divya@college.com', 8, 8, 'f925916e2754e5e03f75dd58a5733251', 'Female', '1989-01-30', 'English Literature', '33 Anna Bus Stand', 'Madurai', 'India', '9876543217', 1, '2026-03-04 01:33:15'),
(9, 'EMP009', 'Vignesh', 'Prabhu', 'vignesh@college.com', 9, 9, 'f925916e2754e5e03f75dd58a5733251', 'Male', '1986-06-14', 'Tamil Grammar', '10 Goripalayam', 'Madurai', 'India', '9876543218', 1, '2026-03-04 01:33:15'),
(10, 'EMP010', 'Anitha', 'Joseph', 'anitha@college.com', 10, 10, 'f925916e2754e5e03f75dd58a5733251', 'Female', '1992-12-08', 'Economics', '67 Teppakulam', 'Madurai', 'India', '9876543219', 1, '2026-03-04 01:33:15');

-- --------------------------------------------------------

--
-- Table structure for table `tblfeespayments`
--

DROP TABLE IF EXISTS `tblfeespayments`;
CREATE TABLE IF NOT EXISTS `tblfeespayments` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `StudentID` int DEFAULT NULL,
  `FeesStructureID` int DEFAULT NULL,
  `PaidAmount` decimal(10,2) DEFAULT NULL,
  `PaymentDate` date DEFAULT NULL,
  `PaymentMode` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Remark` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`ID`),
  KEY `StudentID` (`StudentID`),
  KEY `FeesStructureID` (`FeesStructureID`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblfeespayments`
--

INSERT INTO `tblfeespayments` (`ID`, `StudentID`, `FeesStructureID`, `PaidAmount`, `PaymentDate`, `PaymentMode`, `Remark`) VALUES
(1, 1, 1, 15000.00, '2026-01-10', 'Cash', 'First Installment'),
(2, 1, 1, 10000.00, '2026-02-15', 'Online', 'Second Installment'),
(3, 2, 4, 20000.00, '2026-01-12', 'UPI', 'Admission Fees'),
(4, 2, 4, 15000.00, '2026-03-01', 'Cash', 'Semester Fees'),
(5, 3, 7, 10000.00, '2026-01-20', 'Online', 'First Installment'),
(6, 3, 7, 10000.00, '2026-02-25', 'Online', 'Second Installment'),
(7, 4, 10, 25000.00, '2026-01-18', 'Cash', 'Half Payment'),
(8, 5, 5, 15000.00, '2026-01-22', 'UPI', 'First Installment'),
(9, 5, 5, 15000.00, '2026-02-28', 'Cash', 'Second Installment'),
(10, 6, 2, 18000.00, '2026-01-30', 'Online', 'Initial Payment'),
(11, 3, 1, 5000.00, '2026-03-01', 'Cash', NULL),
(12, 20, 1, 5000.00, '2026-03-01', 'Cash', NULL),
(13, 3, 1, 5000.00, '2026-03-09', 'Cash', NULL),
(14, 1, 1, 2000.00, '2026-03-09', 'UPI', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblfeesstructure`
--

DROP TABLE IF EXISTS `tblfeesstructure`;
CREATE TABLE IF NOT EXISTS `tblfeesstructure` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `CourseID` int DEFAULT NULL,
  `DepartmentID` int DEFAULT NULL,
  `Year` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `TotalFees` decimal(10,2) DEFAULT NULL,
  `CreatedDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblfeesstructure`
--

INSERT INTO `tblfeesstructure` (`ID`, `CourseID`, `DepartmentID`, `Year`, `TotalFees`, `CreatedDate`) VALUES
(1, 1, 1, '1st Year', 35000.00, '2026-03-01 08:43:16'),
(2, 2, 1, '2nd Year', 36000.00, '2026-03-01 08:43:16'),
(3, 3, 1, '3rd Year', 37000.00, '2026-03-01 08:43:16'),
(4, 4, 1, '1st Year', 40000.00, '2026-03-01 08:43:16'),
(5, 5, 1, '2nd Year', 42000.00, '2026-03-01 08:43:16'),
(6, 6, 1, '3rd Year', 45000.00, '2026-03-01 08:43:16'),
(7, 7, 3, '1st Year', 30000.00, '2026-03-01 08:43:16'),
(8, 8, 3, '2nd Year', 32000.00, '2026-03-01 08:43:16'),
(9, 9, 3, '3rd Year', 34000.00, '2026-03-01 08:43:16'),
(10, 10, 4, '1st Year', 50000.00, '2026-03-01 08:43:16'),
(11, 11, 4, '2nd Year', 52000.00, '2026-03-01 08:43:16'),
(12, 12, 4, '3rd Year', 54000.00, '2026-03-01 08:43:16'),
(15, 2, 2, '1', 50000.00, '2026-03-09 09:52:07');

-- --------------------------------------------------------

--
-- Table structure for table `tblleaves`
--

DROP TABLE IF EXISTS `tblleaves`;
CREATE TABLE IF NOT EXISTS `tblleaves` (
  `id` int NOT NULL AUTO_INCREMENT,
  `LeaveType` varchar(110) DEFAULT NULL,
  `ToDate` varchar(120) DEFAULT NULL,
  `FromDate` varchar(120) DEFAULT NULL,
  `Description` mediumtext,
  `PostingDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `AdminRemark` mediumtext,
  `AdminRemarkDate` varchar(120) DEFAULT NULL,
  `Status` int DEFAULT NULL,
  `IsRead` int DEFAULT NULL,
  `empid` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `empid` (`empid`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblleaves`
--

INSERT INTO `tblleaves` (`id`, `LeaveType`, `ToDate`, `FromDate`, `Description`, `PostingDate`, `AdminRemark`, `AdminRemarkDate`, `Status`, `IsRead`, `empid`) VALUES
(1, 'Sick Leave', '2026-01-12', '2026-01-10', 'Fever and cold', '2026-03-01 08:45:41', 'Approved - Take rest', '2026-01-09', 1, 1, 1),
(2, 'Casual Leave', '2026-02-05', '2026-02-04', 'Personal work', '2026-03-01 08:45:41', 'Approved', '2026-02-03', 1, 1, 2),
(3, 'Medical Leave', '2026-03-15', '2026-03-10', 'Hospital treatment', '2026-03-01 08:45:41', 'Approved - Medical certificate submitted', '2026-03-09', 1, 1, 3),
(4, 'Emergency Leave', '2026-04-02', '2026-04-01', 'Family emergency', '2026-03-01 08:45:41', 'Approved', '2026-03-31', 1, 1, 4),
(5, 'Sick Leave', '2026-05-06', '2026-05-05', 'Viral fever', '2026-03-01 08:45:41', 'Rejected - No documents provided', '2026-05-04', 2, 1, 5),
(6, 'Casual Leave', '2026-06-12', '2026-06-10', 'Personal function', '2026-03-01 08:45:41', NULL, NULL, 0, 0, 6),
(7, 'Medical Leave', '2026-07-20', '2026-07-18', 'Surgery recovery', '2026-03-01 08:45:41', 'Approved', '2026-07-17', 1, 1, 7),
(8, 'On Duty Leave', '2026-08-03', '2026-08-01', 'Seminar attendance', '2026-03-01 08:45:41', 'Approved', '2026-07-30', 1, 1, 8),
(9, 'Casual Leave', '2026-09-11', '2026-09-10', 'Bank work', '2026-03-01 08:45:41', NULL, NULL, 0, 0, 9),
(10, 'Sick Leave', '2026-10-15', '2026-10-13', 'Back pain', '2026-03-01 08:45:41', 'Approved', '2026-10-12', 1, 1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `tblleavess`
--

DROP TABLE IF EXISTS `tblleavess`;
CREATE TABLE IF NOT EXISTS `tblleavess` (
  `id` int NOT NULL AUTO_INCREMENT,
  `LeaveType` varchar(110) DEFAULT NULL,
  `ToDate` varchar(120) DEFAULT NULL,
  `FromDate` varchar(120) DEFAULT NULL,
  `Description` mediumtext,
  `ClassId` int NOT NULL,
  `PostingDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `AdminRemark` mediumtext,
  `AdminRemarkDate` varchar(120) DEFAULT NULL,
  `Status` int DEFAULT NULL,
  `IsRead` int DEFAULT NULL,
  `stuid` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stuid` (`stuid`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblleavess`
--

INSERT INTO `tblleavess` (`id`, `LeaveType`, `ToDate`, `FromDate`, `Description`, `ClassId`, `PostingDate`, `AdminRemark`, `AdminRemarkDate`, `Status`, `IsRead`, `stuid`) VALUES
(1, 'Sick Leave', '2026-01-12', '2026-01-10', 'High fever', 1, '2026-03-01 08:47:02', 'Approved - Take rest', '2026-01-09', 1, 1, 1),
(2, 'Casual Leave', '2026-02-05', '2026-02-04', 'Family function', 2, '2026-03-01 08:47:02', 'Approved', '2026-02-03', 1, 1, 2),
(3, 'Medical Leave', '2026-03-15', '2026-03-12', 'Hospital checkup', 3, '2026-03-01 08:47:02', 'Approved - Medical proof submitted', '2026-03-11', 1, 1, 3),
(4, 'Emergency Leave', '2026-04-02', '2026-04-01', 'Family emergency', 1, '2026-03-01 08:47:02', 'Approved', '2026-03-31', 1, 1, 4),
(5, 'Sick Leave', '2026-05-06', '2026-05-05', 'Viral fever', 2, '2026-03-01 08:47:02', 'Rejected - No proper reason', '2026-05-04', 2, 1, 5),
(6, 'Casual Leave', '2026-06-12', '2026-06-10', 'Personal work', 3, '2026-03-01 08:47:02', NULL, NULL, 0, 0, 6),
(7, 'On Duty Leave', '2026-07-20', '2026-07-18', 'Sports event participation', 1, '2026-03-01 08:47:02', 'Approved', '2026-07-17', 1, 1, 7),
(8, 'Medical Leave', '2026-08-03', '2026-08-01', 'Dental treatment', 2, '2026-03-01 08:47:02', NULL, NULL, 0, 1, 8);

-- --------------------------------------------------------

--
-- Table structure for table `tblleavetype`
--

DROP TABLE IF EXISTS `tblleavetype`;
CREATE TABLE IF NOT EXISTS `tblleavetype` (
  `id` int NOT NULL AUTO_INCREMENT,
  `LeaveType` varchar(200) DEFAULT NULL,
  `Description` mediumtext,
  `CreationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblleavetype`
--

INSERT INTO `tblleavetype` (`id`, `LeaveType`, `Description`, `CreationDate`) VALUES
(1, 'Sick Leave', 'Leave taken due to illness or medical reasons', '2026-03-01 08:48:27'),
(2, 'Casual Leave', 'Short-term personal leave', '2026-03-01 08:48:27'),
(3, 'Medical Leave', 'Leave for medical treatment or hospitalization', '2026-03-01 08:48:27'),
(4, 'Emergency Leave', 'Leave due to sudden emergency situations', '2026-03-01 08:48:27'),
(5, 'On Duty Leave', 'Leave for official work, seminar, workshop, etc.', '2026-03-01 08:48:27'),
(6, 'Maternity Leave', 'Leave for maternity purposes', '2026-03-01 08:48:27'),
(7, 'Paternity Leave', 'Leave for father after child birth', '2026-03-01 08:48:27'),
(8, 'Bereavement Leave', 'Leave due to death in family', '2026-03-01 08:48:27'),
(9, 'Compensatory Leave', 'Leave granted for working extra hours', '2026-03-01 08:48:27'),
(10, 'Study Leave', 'Leave granted for exams or higher studies', '2026-03-01 08:48:27');

-- --------------------------------------------------------

--
-- Table structure for table `tblnotice`
--

DROP TABLE IF EXISTS `tblnotice`;
CREATE TABLE IF NOT EXISTS `tblnotice` (
  `id` int NOT NULL AUTO_INCREMENT,
  `NoticeTitle` mediumtext,
  `CourseId` int DEFAULT NULL,
  `NoticeMsg` mediumtext,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblnotice`
--

INSERT INTO `tblnotice` (`id`, `NoticeTitle`, `CourseId`, `NoticeMsg`, `CreationDate`) VALUES
(1, 'Semester Exam Notification', 1, 'Semester 1 exams will start from 15th March 2026. All students must pay exam fees before 10th March.', '2026-03-01 08:49:41'),
(2, 'Internal Test Schedule', 2, 'Internal test for 2nd year students will be conducted from 5th April 2026.', '2026-03-01 08:49:41'),
(3, 'Project Submission Date', 3, 'Final year students must submit their project report on or before 25th April 2026.', '2026-03-01 08:49:41'),
(4, 'Workshop Announcement', 4, 'One-day workshop on Web Development will be held on 12th May 2026.', '2026-03-01 08:49:41'),
(5, 'Guest Lecture Notice', 5, 'Guest lecture on Artificial Intelligence scheduled on 20th May 2026.', '2026-03-01 08:49:41'),
(6, 'Sports Day Celebration', 6, 'Annual sports day celebration will be conducted on 10th June 2026.', '2026-03-01 08:49:41'),
(7, 'Holiday Notice', 7, 'College will remain closed on 15th August 2026 for Independence Day.', '2026-03-01 08:49:41'),
(8, 'Cultural Fest', 8, 'Annual cultural fest will be held from 1st September to 3rd September 2026.', '2026-03-01 08:49:41'),
(9, 'Fee Payment Reminder', 9, 'Students are requested to complete fee payment before 30th June 2026.', '2026-03-01 08:49:41'),
(10, 'Library Notice', 10, 'Library will remain closed for maintenance from 5th July to 7th July 2026.', '2026-03-01 08:49:41'),
(11, 'Placement Drive', 11, 'Campus placement drive will start from 15th October 2026.', '2026-03-01 08:49:41'),
(12, 'University Exam Form Submission', 12, 'Students must submit university exam forms before 20th November 2026.', '2026-03-01 08:49:41');

-- --------------------------------------------------------

--
-- Table structure for table `tblpage`
--

DROP TABLE IF EXISTS `tblpage`;
CREATE TABLE IF NOT EXISTS `tblpage` (
  `id` int NOT NULL AUTO_INCREMENT,
  `PageType` varchar(200) DEFAULT NULL,
  `PageTitle` mediumtext,
  `PageDescription` mediumtext,
  `Email` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint DEFAULT NULL,
  `UpdationDate` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpage`
--

INSERT INTO `tblpage` (`id`, `PageType`, `PageTitle`, `PageDescription`, `Email`, `MobileNumber`, `UpdationDate`) VALUES
(1, 'aboutus', 'About Our College', 'Our college was established in 1995 with the aim of providing quality education. We offer various undergraduate and postgraduate courses with experienced faculty members and modern infrastructure facilities.', 'info@college.com', 9876543210, '2026-01-01'),
(2, 'contactus', 'Contact Us', 'For admission enquiries, fee details, and general information, please contact us through the below details or visit our campus during working hours.', 'contact@college.com', 9876501234, '2026-01-01');

-- --------------------------------------------------------

--
-- Table structure for table `tblpublicnotice`
--

DROP TABLE IF EXISTS `tblpublicnotice`;
CREATE TABLE IF NOT EXISTS `tblpublicnotice` (
  `id` int NOT NULL AUTO_INCREMENT,
  `NoticeTitle` varchar(200) DEFAULT NULL,
  `NoticeMessage` mediumtext,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpublicnotice`
--

INSERT INTO `tblpublicnotice` (`id`, `NoticeTitle`, `NoticeMessage`, `CreationDate`) VALUES
(1, 'College Admission Open 2026', 'Admissions for the academic year 2026-2027 are now open. Interested candidates can apply online through the official website.', '2026-03-01 08:52:13'),
(2, 'Scholarship Announcement', 'Government scholarship applications are open for eligible students. Last date to apply is 30th April 2026.', '2026-03-01 08:52:13'),
(3, 'COVID-19 Guidelines', 'All students and staff are requested to follow safety guidelines inside the campus.', '2026-03-01 08:52:13'),
(4, 'Holiday Notice', 'College will remain closed on 1st May 2026 on account of Labour Day.', '2026-03-01 08:52:13'),
(5, 'Campus Recruitment Drive', 'Top IT companies will visit the campus for recruitment on 15th October 2026.', '2026-03-01 08:52:13'),
(6, 'Library Membership Renewal', 'Students must renew their library membership before 31st July 2026.', '2026-03-01 08:52:13'),
(7, 'Sports Meet Registration', 'Annual sports meet registration is open till 20th August 2026.', '2026-03-01 08:52:13'),
(8, 'Hostel Admission Notice', 'Hostel admission forms are available at the office. Contact hostel warden for more details.', '2026-03-01 08:52:13');

-- --------------------------------------------------------

--
-- Table structure for table `tblresult`
--

DROP TABLE IF EXISTS `tblresult`;
CREATE TABLE IF NOT EXISTS `tblresult` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `StudentID` int DEFAULT NULL,
  `SubjectID` int DEFAULT NULL,
  `Marks` int DEFAULT NULL,
  `Grade` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `StudentID` (`StudentID`),
  KEY `SubjectID` (`SubjectID`)
) ENGINE=MyISAM AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblresult`
--

INSERT INTO `tblresult` (`ID`, `StudentID`, `SubjectID`, `Marks`, `Grade`) VALUES
(1, 1, 1, 85, 'A'),
(2, 1, 2, 78, 'B+'),
(3, 1, 3, 91, 'A+'),
(4, 1, 4, 74, 'B'),
(5, 1, 5, 88, 'A'),
(6, 2, 6, 81, 'A'),
(7, 2, 7, 69, 'B'),
(8, 2, 8, 73, 'B'),
(9, 2, 9, 90, 'A+'),
(10, 2, 10, 77, 'B+'),
(11, 3, 11, 65, 'C'),
(12, 3, 12, 72, 'B'),
(13, 3, 13, 88, 'A'),
(14, 3, 14, 91, 'A+'),
(15, 3, 15, 79, 'B+'),
(16, 4, 16, 84, 'A'),
(17, 4, 17, 76, 'B+'),
(18, 4, 18, 68, 'B'),
(19, 4, 19, 82, 'A'),
(20, 4, 20, 75, 'B+'),
(21, 5, 21, 90, 'A+'),
(22, 5, 22, 87, 'A'),
(23, 5, 23, 70, 'B'),
(24, 5, 24, 66, 'C'),
(25, 5, 25, 78, 'B+'),
(26, 6, 26, 88, 'A'),
(27, 6, 27, 74, 'B'),
(28, 6, 28, 81, 'A'),
(29, 6, 29, 69, 'B'),
(30, 6, 30, 92, 'A+'),
(31, 7, 31, 73, 'B'),
(32, 7, 32, 85, 'A'),
(33, 7, 33, 78, 'B+'),
(34, 7, 34, 88, 'A'),
(35, 7, 35, 91, 'A+'),
(36, 8, 36, 67, 'C'),
(37, 8, 37, 72, 'B'),
(38, 8, 38, 80, 'A'),
(39, 8, 39, 76, 'B+'),
(40, 8, 40, 89, 'A'),
(41, 9, 41, 93, 'A+'),
(42, 9, 42, 84, 'A'),
(43, 9, 43, 71, 'B'),
(44, 9, 44, 68, 'B'),
(45, 9, 45, 77, 'B+'),
(46, 10, 46, 82, 'A'),
(47, 10, 47, 75, 'B+'),
(48, 10, 48, 69, 'B'),
(49, 10, 49, 88, 'A'),
(50, 10, 50, 91, 'A+');

-- --------------------------------------------------------

--
-- Table structure for table `tblsemester`
--

DROP TABLE IF EXISTS `tblsemester`;
CREATE TABLE IF NOT EXISTS `tblsemester` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `SemesterName` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblsemester`
--

INSERT INTO `tblsemester` (`ID`, `SemesterName`) VALUES
(1, 'Semester 1'),
(2, 'Semester 2'),
(3, 'Semester 3'),
(4, 'Semester 4'),
(5, 'Semester 5'),
(6, 'Semester 6'),
(7, 'Semester 7'),
(8, 'Semester 8');

-- --------------------------------------------------------

--
-- Table structure for table `tblstudent`
--

DROP TABLE IF EXISTS `tblstudent`;
CREATE TABLE IF NOT EXISTS `tblstudent` (
  `StudentId` int NOT NULL AUTO_INCREMENT,
  `StudentName` varchar(200) DEFAULT NULL,
  `StudentEmail` varchar(200) DEFAULT NULL,
  `RollId` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `CourseId` int NOT NULL,
  `DepartmentId` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Year` int NOT NULL,
  `Gender` varchar(50) DEFAULT NULL,
  `DOB` date DEFAULT NULL,
  `StuID` varchar(200) DEFAULT NULL,
  `FatherName` mediumtext,
  `MotherName` mediumtext,
  `ContactNumber` bigint DEFAULT NULL,
  `AltenateNumber` bigint DEFAULT NULL,
  `Address` mediumtext,
  `UserName` varchar(200) DEFAULT NULL,
  `Password` varchar(200) DEFAULT NULL,
  `Image` varchar(200) DEFAULT NULL,
  `RegDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `DateofAdmission` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `Status` int DEFAULT NULL,
  PRIMARY KEY (`StudentId`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstudent`
--

INSERT INTO `tblstudent` (`StudentId`, `StudentName`, `StudentEmail`, `RollId`, `CourseId`, `DepartmentId`, `Year`, `Gender`, `DOB`, `StuID`, `FatherName`, `MotherName`, `ContactNumber`, `AltenateNumber`, `Address`, `UserName`, `Password`, `Image`, `RegDate`, `DateofAdmission`, `Status`) VALUES
(1, 'Arun Kumar', 'arun1@mail.com', 'CS001', 1, '1', 1, 'Male', '2005-01-10', 'STU001', 'Ravi', 'Lakshmi', 9876500001, 9876600001, 'Madurai', 'arun1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(2, 'Bala Murugan', 'bala1@mail.com', 'CS002', 1, '1', 1, 'Male', '2005-02-12', 'STU002', 'Suresh', 'Meena', 9876500002, 9876600002, 'Madurai', 'bala1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(3, 'Charan Raj', 'charan1@mail.com', 'CS003', 1, '1', 1, 'Male', '2005-03-14', 'STU003', 'Kumar', 'Revathi', 9876500003, 9876600003, 'Madurai', 'charan1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(4, 'Deepak', 'deepak1@mail.com', 'CS004', 1, '1', 1, 'Male', '2005-04-11', 'STU004', 'Mani', 'Kala', 9876500004, 9876600004, 'Madurai', 'deepak1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(5, 'Ezhil', 'ezhil1@mail.com', 'CS005', 1, '1', 1, 'Male', '2005-05-09', 'STU005', 'Babu', 'Radha', 9876500005, 9876600005, 'Madurai', 'ezhil1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(6, 'Farhana', 'farhana1@mail.com', 'CS006', 1, '1', 1, 'Female', '2005-06-10', 'STU006', 'Rahman', 'Ayesha', 9876500006, 9876600006, 'Madurai', 'farhana1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(7, 'Gokul', 'gokul1@mail.com', 'CS007', 1, '1', 1, 'Male', '2005-07-18', 'STU007', 'Murali', 'Devi', 9876500007, 9876600007, 'Madurai', 'gokul1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(8, 'Harini', 'harini1@mail.com', 'CS008', 1, '1', 1, 'Female', '2005-08-15', 'STU008', 'Sathish', 'Priya', 9876500008, 9876600008, 'Madurai', 'harini1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(9, 'Irfan', 'irfan1@mail.com', 'CS009', 1, '1', 1, 'Male', '2005-09-13', 'STU009', 'Ali', 'Fathima', 9876500009, 9876600009, 'Madurai', 'irfan1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(10, 'Janani', 'janani1@mail.com', 'CS010', 1, '1', 1, 'Female', '2005-10-20', 'STU010', 'Prakash', 'Geetha', 9876500010, 9876600010, 'Madurai', 'janani1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(11, 'Karthik', 'karthik1@mail.com', 'CS011', 1, '1', 1, 'Male', '2005-11-11', 'STU011', 'Ramesh', 'Latha', 9876500011, 9876600011, 'Madurai', 'karthik1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(12, 'Lavanya', 'lavanya1@mail.com', 'CS012', 1, '1', 1, 'Female', '2005-12-12', 'STU012', 'Sekar', 'Jaya', 9876500012, 9876600012, 'Madurai', 'lavanya1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(13, 'Manoj', 'manoj1@mail.com', 'CS013', 1, '1', 1, 'Male', '2005-01-19', 'STU013', 'Raj', 'Uma', 9876500013, 9876600013, 'Madurai', 'manoj1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(14, 'Nivetha', 'nivetha1@mail.com', 'CS014', 1, '1', 1, 'Female', '2005-02-22', 'STU014', 'Vijay', 'Rani', 9876500014, 9876600014, 'Madurai', 'nivetha1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(15, 'Om Prakash', 'om1@mail.com', 'CS015', 1, '1', 1, 'Male', '2005-03-21', 'STU015', 'Anand', 'Selvi', 9876500015, 9876600015, 'Madurai', 'om1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(16, 'Pavithra', 'pavi1@mail.com', 'CS016', 1, '1', 1, 'Female', '2005-04-17', 'STU016', 'Gopi', 'Anitha', 9876500016, 9876600016, 'Madurai', 'pavi1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(17, 'Qadir', 'qadir1@mail.com', 'CS017', 1, '1', 1, 'Male', '2005-05-16', 'STU017', 'Hussain', 'Nisha', 9876500017, 9876600017, 'Madurai', 'qadir1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(18, 'Roshini', 'roshini1@mail.com', 'CS018', 1, '1', 1, 'Female', '2005-06-25', 'STU018', 'Arul', 'Meera', 9876500018, 9876600018, 'Madurai', 'roshini1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(19, 'Sathish', 'sathish1@mail.com', 'CS019', 1, '1', 1, 'Male', '2005-07-26', 'STU019', 'Mohan', 'Kalaivani', 9876500019, 9876600019, 'Madurai', 'sathish1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(20, 'Tharun', 'tharun1@mail.com', 'CS020', 1, '1', 1, 'Male', '2005-08-29', 'STU020', 'Siva', 'Priya', 9876500020, 9876600020, 'Madurai', 'tharun1', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:16:10', '2026-03-04 01:16:10', 1),
(21, 'Aravind', 'aravind2@mail.com', 'IT001', 2, '2', 1, 'Male', '2005-01-05', 'STU021', 'Kannan', 'Lalitha', 9876500021, 9876600021, 'Madurai', 'aravind2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(22, 'Bhavani', 'bhavani2@mail.com', 'IT002', 2, '2', 1, 'Female', '2005-02-06', 'STU022', 'Ravi', 'Meena', 9876500022, 9876600022, 'Madurai', 'bhavani2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(23, 'Chandru', 'chandru2@mail.com', 'IT003', 2, '2', 1, 'Male', '2005-03-07', 'STU023', 'Suresh', 'Kala', 9876500023, 9876600023, 'Madurai', 'chandru2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(24, 'Divya', 'divya2@mail.com', 'IT004', 2, '2', 1, 'Female', '2005-04-08', 'STU024', 'Mani', 'Radha', 9876500024, 9876600024, 'Madurai', 'divya2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(25, 'Elango', 'elango2@mail.com', 'IT005', 2, '2', 1, 'Male', '2005-05-09', 'STU025', 'Raj', 'Uma', 9876500025, 9876600025, 'Madurai', 'elango2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(26, 'Fathima', 'fathima2@mail.com', 'IT006', 2, '2', 1, 'Female', '2005-06-10', 'STU026', 'Ali', 'Ayesha', 9876500026, 9876600026, 'Madurai', 'fathima2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(27, 'Girish', 'girish2@mail.com', 'IT007', 2, '2', 1, 'Male', '2005-07-11', 'STU027', 'Murali', 'Priya', 9876500027, 9876600027, 'Madurai', 'girish2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(28, 'Hema', 'hema2@mail.com', 'IT008', 2, '2', 1, 'Female', '2005-08-12', 'STU028', 'Vijay', 'Rani', 9876500028, 9876600028, 'Madurai', 'hema2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(29, 'Imran', 'imran2@mail.com', 'IT009', 2, '2', 1, 'Male', '2005-09-13', 'STU029', 'Rahman', 'Nisha', 9876500029, 9876600029, 'Madurai', 'imran2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(30, 'Janarthan', 'jana2@mail.com', 'IT010', 2, '2', 1, 'Male', '2005-10-14', 'STU030', 'Sekar', 'Latha', 9876500030, 9876600030, 'Madurai', 'jana2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(31, 'Kavitha', 'kavitha2@mail.com', 'IT011', 2, '2', 1, 'Female', '2005-11-15', 'STU031', 'Prakash', 'Geetha', 9876500031, 9876600031, 'Madurai', 'kavitha2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(32, 'Lokesh', 'lokesh2@mail.com', 'IT012', 2, '2', 1, 'Male', '2005-12-16', 'STU032', 'Arul', 'Selvi', 9876500032, 9876600032, 'Madurai', 'lokesh2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(33, 'Madhumitha', 'madhu2@mail.com', 'IT013', 2, '2', 1, 'Female', '2005-01-17', 'STU033', 'Gopi', 'Anitha', 9876500033, 9876600033, 'Madurai', 'madhu2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(34, 'Naveen', 'naveen2@mail.com', 'IT014', 2, '2', 1, 'Male', '2005-02-18', 'STU034', 'Anand', 'Kalaivani', 9876500034, 9876600034, 'Madurai', 'naveen2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(35, 'Oviya', 'oviya2@mail.com', 'IT015', 2, '2', 1, 'Female', '2005-03-19', 'STU035', 'Mohan', 'Revathi', 9876500035, 9876600035, 'Madurai', 'oviya2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(36, 'Praveen', 'praveen2@mail.com', 'IT016', 2, '2', 1, 'Male', '2005-04-20', 'STU036', 'Ramesh', 'Jaya', 9876500036, 9876600036, 'Madurai', 'praveen2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(37, 'Queen Mary', 'queen2@mail.com', 'IT017', 2, '2', 1, 'Female', '2005-05-21', 'STU037', 'Joseph', 'Mary', 9876500037, 9876600037, 'Madurai', 'queen2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(38, 'Rithik', 'rithik2@mail.com', 'IT018', 2, '2', 1, 'Male', '2005-06-22', 'STU038', 'Siva', 'Lakshmi', 9876500038, 9876600038, 'Madurai', 'rithik2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(39, 'Sneha', 'sneha2@mail.com', 'IT019', 2, '2', 1, 'Female', '2005-07-23', 'STU039', 'Kumar', 'Uma', 9876500039, 9876600039, 'Madurai', 'sneha2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1),
(40, 'Thanish', 'thanish2@mail.com', 'IT020', 2, '2', 1, 'Male', '2005-08-24', 'STU040', 'Babu', 'Priya', 9876500040, 9876600040, 'Madurai', 'thanish2', 'f925916e2754e5e03f75dd58a5733251', NULL, '2026-03-04 01:30:08', '2026-03-04 01:30:08', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblstudentfees`
--

DROP TABLE IF EXISTS `tblstudentfees`;
CREATE TABLE IF NOT EXISTS `tblstudentfees` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `StuID` int NOT NULL,
  `CourseID` int NOT NULL,
  `DepartmentID` int NOT NULL,
  `Year` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TotalFees` decimal(10,2) NOT NULL,
  `PaidFees` decimal(10,2) DEFAULT '0.00',
  `BalanceFees` decimal(10,2) GENERATED ALWAYS AS ((`TotalFees` - `PaidFees`)) STORED,
  `CreatedDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblstudentfees`
--

INSERT INTO `tblstudentfees` (`ID`, `StuID`, `CourseID`, `DepartmentID`, `Year`, `TotalFees`, `PaidFees`, `CreatedDate`) VALUES
(1, 1, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(2, 2, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(3, 3, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(4, 4, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(5, 5, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(6, 6, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(7, 7, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(8, 8, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(9, 9, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(10, 10, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(11, 11, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(12, 12, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(13, 13, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(14, 14, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(15, 15, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(16, 16, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(17, 17, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(18, 18, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(19, 19, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(20, 20, 1, 1, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(21, 21, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(22, 22, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(23, 23, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(24, 24, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(25, 25, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(26, 26, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(27, 27, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(28, 28, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(29, 29, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(30, 30, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(31, 31, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(32, 32, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(33, 33, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(34, 34, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(35, 35, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(36, 36, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(37, 37, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(38, 38, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(39, 39, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(40, 40, 2, 2, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(41, 41, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(42, 42, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(43, 43, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(44, 44, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(45, 45, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(46, 46, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(47, 47, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(48, 48, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(49, 49, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(50, 50, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(51, 51, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(52, 52, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(53, 53, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(54, 54, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(55, 55, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(56, 56, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(57, 57, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(58, 58, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(59, 59, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(60, 60, 3, 3, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(61, 61, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(62, 62, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(63, 63, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(64, 64, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(65, 65, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(66, 66, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(67, 67, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(68, 68, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(69, 69, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(70, 70, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(71, 71, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(72, 72, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(73, 73, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(74, 74, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(75, 75, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(76, 76, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(77, 77, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(78, 78, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(79, 79, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(80, 80, 4, 4, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(81, 81, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(82, 82, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(83, 83, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(84, 84, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(85, 85, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(86, 86, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(87, 87, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(88, 88, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(89, 89, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(90, 90, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(91, 91, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(92, 92, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(93, 93, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(94, 94, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(95, 95, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(96, 96, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(97, 97, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(98, 98, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(99, 99, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37'),
(100, 100, 5, 5, '1', 50000.00, 20000.00, '2026-03-01 09:29:37');

-- --------------------------------------------------------

--
-- Table structure for table `tblsubjectcombination`
--

DROP TABLE IF EXISTS `tblsubjectcombination`;
CREATE TABLE IF NOT EXISTS `tblsubjectcombination` (
  `id` int NOT NULL AUTO_INCREMENT,
  `CourseId` int DEFAULT NULL,
  `DepartmentId` int DEFAULT NULL,
  `SubjectId` int DEFAULT NULL,
  `status` int DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `Updationdate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblsubjectcombination`
--

INSERT INTO `tblsubjectcombination` (`id`, `CourseId`, `DepartmentId`, `SubjectId`, `status`, `CreationDate`, `Updationdate`) VALUES
(1, 1, 1, 1, 1, '2026-03-01 09:32:03', NULL),
(2, 1, 1, 2, 1, '2026-03-01 09:32:03', NULL),
(3, 1, 1, 3, 1, '2026-03-01 09:32:03', NULL),
(4, 1, 1, 4, 1, '2026-03-01 09:32:03', NULL),
(5, 1, 1, 5, 1, '2026-03-01 09:32:03', NULL),
(6, 2, 2, 6, 1, '2026-03-01 09:32:03', NULL),
(7, 2, 2, 7, 1, '2026-03-01 09:32:03', NULL),
(8, 2, 2, 8, 1, '2026-03-01 09:32:03', NULL),
(9, 2, 2, 9, 1, '2026-03-01 09:32:03', NULL),
(10, 2, 2, 10, 1, '2026-03-01 09:32:03', NULL),
(11, 3, 3, 11, 1, '2026-03-01 09:32:03', NULL),
(12, 3, 3, 12, 1, '2026-03-01 09:32:03', NULL),
(13, 3, 3, 13, 1, '2026-03-01 09:32:03', NULL),
(14, 3, 3, 14, 1, '2026-03-01 09:32:03', NULL),
(15, 3, 3, 15, 1, '2026-03-01 09:32:03', NULL),
(16, 4, 4, 16, 1, '2026-03-01 09:32:03', NULL),
(17, 4, 4, 17, 1, '2026-03-01 09:32:03', NULL),
(18, 4, 4, 18, 1, '2026-03-01 09:32:03', NULL),
(19, 4, 4, 19, 1, '2026-03-01 09:32:03', NULL),
(20, 4, 4, 20, 1, '2026-03-01 09:32:03', NULL),
(21, 5, 5, 21, 1, '2026-03-01 09:32:03', NULL),
(22, 5, 5, 22, 1, '2026-03-01 09:32:03', NULL),
(23, 5, 5, 23, 1, '2026-03-01 09:32:03', NULL),
(24, 5, 5, 24, 1, '2026-03-01 09:32:03', NULL),
(25, 5, 5, 25, 1, '2026-03-01 09:32:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblsubjects`
--

DROP TABLE IF EXISTS `tblsubjects`;
CREATE TABLE IF NOT EXISTS `tblsubjects` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `DepartmentID` int DEFAULT NULL,
  `CourseID` int DEFAULT NULL,
  `Year` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SemesterID` int DEFAULT NULL,
  `SubjectName` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `DepartmentID` (`DepartmentID`),
  KEY `CourseID` (`CourseID`),
  KEY `SemesterID` (`SemesterID`)
) ENGINE=MyISAM AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblsubjects`
--

INSERT INTO `tblsubjects` (`ID`, `DepartmentID`, `CourseID`, `Year`, `SemesterID`, `SubjectName`) VALUES
(1, 1, 1, '1', 1, 'Mathematics I'),
(2, 1, 1, '1', 1, 'Physics'),
(3, 1, 1, '1', 1, 'Chemistry'),
(4, 1, 1, '1', 1, 'Programming in C'),
(5, 1, 1, '1', 1, 'English'),
(6, 2, 2, '1', 1, 'Data Structures'),
(7, 2, 2, '1', 1, 'Digital Logic'),
(8, 2, 2, '1', 1, 'Operating Systems'),
(9, 2, 2, '1', 1, 'Computer Networks'),
(10, 2, 2, '1', 1, 'Discrete Mathematics'),
(11, 3, 3, '1', 1, 'Electronic Devices'),
(12, 3, 3, '1', 1, 'Circuit Theory'),
(13, 3, 3, '1', 1, 'Signals and Systems'),
(14, 3, 3, '1', 1, 'Electromagnetics'),
(15, 3, 3, '1', 1, 'Engineering Mathematics'),
(16, 4, 4, '1', 1, 'Thermodynamics'),
(17, 4, 4, '1', 1, 'Fluid Mechanics'),
(18, 4, 4, '1', 1, 'Engineering Graphics'),
(19, 4, 4, '1', 1, 'Material Science'),
(20, 4, 4, '1', 1, 'Manufacturing Process'),
(21, 5, 5, '1', 1, 'Engineering Mechanics'),
(22, 5, 5, '1', 1, 'Strength of Materials'),
(23, 5, 5, '1', 1, 'Machine Drawing'),
(24, 5, 5, '1', 1, 'Industrial Engineering'),
(25, 5, 5, '1', 1, 'Environmental Science');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
