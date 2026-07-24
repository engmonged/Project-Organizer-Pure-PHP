-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2017 at 03:54 PM
-- Server version: 10.1.21-MariaDB
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stcp`
--
CREATE DATABASE IF NOT EXISTS `stcp` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `stcp`;

-- --------------------------------------------------------

--
-- Table structure for table `externallink`
--

CREATE TABLE `externallink` (
  `ExternalLinkID` int(11) NOT NULL,
  `Name` varchar(255) DEFAULT NULL,
  `Link` varchar(500) DEFAULT NULL,
  `FKDepartmentID` varchar(255) DEFAULT NULL,
  `SupervisorID` int(11) NOT NULL,
  `SupervisorName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `externallink`
--

INSERT INTO `externallink` (`ExternalLinkID`, `Name`, `Link`, `FKDepartmentID`, `SupervisorID`, `SupervisorName`) VALUES
(1, 'wikipedia', 'https://ar.wikipedia.org', '1', 22, 'Najwa Ali'),
(2, 'w3schools', 'https://www.w3schools.com/', '1', 22, 'Najwa Ali'),
(3, 'google', 'https://www.google.com.sa', '1', 22, 'Najwa Ali'),
(4, 'microsoft', 'https://www.microsoft.com/ar-sa/', '1', 22, 'Najwa Ali'),
(5, 'Yahoo', 'https://maktoob.yahoo.com/?p=us', '1', 22, 'Najwa Ali'),
(6, 'Books library', 'http://www.kutub.info/library', '1', 22, 'Najwa Ali'),
(7, 'Apple', 'https://www.apple.com/', '1', 22, 'Najwa Ali');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `no` int(11) NOT NULL,
  `senderID` int(11) NOT NULL,
  `RecieverID` int(11) NOT NULL,
  `SenderName` varchar(255) NOT NULL,
  `RecieverName` varchar(255) NOT NULL,
  `Subject` varchar(120) NOT NULL,
  `Message` varchar(300) NOT NULL,
  `Priority` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`no`, `senderID`, `RecieverID`, `SenderName`, `RecieverName`, `Subject`, `Message`, `Priority`) VALUES
(15, 22, 14, 'Najwa Ali', 'Hanof Ali Baham', 'Welcome', 'Hi Girls Welcome in new term.', ''),
(16, 22, 17, 'Najwa Ali', 'Munira Al Mohsen', 'Welcome', 'Hi Girls Welcome in new term.', ''),
(17, 22, 1, 'Najwa Ali', 'shaimaa abdullah al-youbi', 'Welcome', 'Hi Girls Welcome in new term.', ''),
(18, 22, 3, 'Najwa Ali', 'May Salem almazroie', 'Welcome', 'Hi Girls Welcome in new term.', ''),
(19, 22, 4, 'Najwa Ali', 'Mawdah Ahmed Al - Sabban', 'Welcome', 'Hi Girls Welcome in new term.', ''),
(20, 22, 13, 'Najwa Ali', 'Nouf Abdullah Al Naim', 'Welcome', 'Hi Girls Welcome in new term.', ''),
(21, 22, 16, 'Najwa Ali', 'Nada Mohammed Al - Radadi', 'Welcome', 'Hi Girls Welcome in new term.', ''),
(22, 22, 14, 'Najwa Ali', 'Hanof Ali Baham', 'hellow', 'hih hi hi ', ''),
(23, 22, 17, 'Najwa Ali', 'Munira Al Mohsen', 'hellow', 'hih hi hi ', ''),
(24, 22, 3, 'Najwa Ali', 'May Salem almazroie', 'hellow', 'hih hi hi ', ''),
(25, 22, 4, 'Najwa Ali', 'Mawdah Ahmed Al - Sabban', 'hellow', 'hih hi hi ', '');

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `ProjectID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` varchar(500) NOT NULL,
  `PYear` year(4) DEFAULT NULL,
  `SupervisorID` int(11) DEFAULT NULL,
  `SupervisorName` varchar(255) DEFAULT NULL,
  `GrpID` int(11) NOT NULL,
  `GroupName` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`ProjectID`, `Title`, `Description`, `PYear`, `SupervisorID`, `SupervisorName`, `GrpID`, `GroupName`) VALUES
(1, 'inventrer media data', 'kjhgdfhiu', 2025, 22, 'Najwa Ali', 1, 'inveter media daata'),
(2, 'new', 'asdfnsd sd', 2017, 22, 'Najwa Ali', 9, 'new');

-- --------------------------------------------------------

--
-- Table structure for table `projectarchive`
--

CREATE TABLE `projectarchive` (
  `ArchiveID` int(11) NOT NULL,
  `Title` varchar(255) DEFAULT NULL,
  `Abstract` text,
  `Authors` varchar(400) DEFAULT NULL,
  `PYear` year(4) DEFAULT NULL,
  `FilePath` varchar(400) DEFAULT NULL,
  `Supervisor` int(11) DEFAULT NULL,
  `SupervisorName` varchar(255) NOT NULL,
  `ProjectID` int(11) NOT NULL,
  `ProjectName` varchar(120) NOT NULL,
  `Department` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `projectarchive`
--

INSERT INTO `projectarchive` (`ArchiveID`, `Title`, `Abstract`, `Authors`, `PYear`, `FilePath`, `Supervisor`, `SupervisorName`, `ProjectID`, `ProjectName`, `Department`) VALUES
(1, 'asdsadssa', 'dasdssadsa', 'Hanof Ali Baham\nMunira Al Mohsen\nshaimaa abdullah al-youbi\nMay Salem almazroie\nMawdah Ahmed Al - Sabban\nNouf Abdullah Al Naim\nNada Mohammed Al - Radadi\n', 2025, 'http://localhost/projectorganizer/uploads/New Text Document.txt', 22, 'Najwa Ali', 1, 'inventrer media data', 1),
(4, 'sasddsasd', 'saddsa', 'fi muhammad aleaqil\r\nDana Mohammed Al Dhokair\r\n', 2017, 'http://localhost/projectorganizer/uploads/Mohamed Mostafa menj ed .txt', 22, 'Najwa Ali', 2, 'new', 1);

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `ScheduleTD` int(11) NOT NULL,
  `TaskName` varchar(255) DEFAULT NULL,
  `Deadline` date DEFAULT NULL,
  `Deliverable` varchar(400) DEFAULT NULL,
  `FKDepartmentID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`ScheduleTD`, `TaskName`, `Deadline`, `Deliverable`, `FKDepartmentID`) VALUES
(1, 'Review GP', '2017-05-12', 'in one week', 1),
(2, 'Get Next Time To Provide your Idea', '2017-05-11', 'two weeks', 1),
(3, 'download your new template', '2017-05-11', 'two days', 2),
(4, 'near meeting ', '2017-05-25', 'one day', 2),
(5, 'meet Dean Of Faculty', '2017-05-23', 'three hours', 3),
(6, 'Pay remainder', '2017-05-19', '3 days', 3),
(7, 'hi', '2017-05-15', 'juist greating', 3),
(8, 'take you time ', '2017-05-05', 'study', 1),
(9, 'news', '2017-06-01', 'two days', 1),
(10, 'criminal of internet ', '2017-05-13', '20 days', 1),
(11, 'review new topics', '2017-05-27', '3 days', 1),
(12, 'how to safe your data', '2017-05-20', 'two days', 1);

-- --------------------------------------------------------

--
-- Table structure for table `students_groups`
--

CREATE TABLE `students_groups` (
  `No` int(11) NOT NULL,
  `GroupNumber` int(11) NOT NULL,
  `GroupName` varchar(255) DEFAULT NULL,
  `supervisorID` int(11) NOT NULL,
  `supervisorName` varchar(255) NOT NULL,
  `StudentID` int(11) NOT NULL,
  `StudentName` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `students_groups`
--

INSERT INTO `students_groups` (`No`, `GroupNumber`, `GroupName`, `supervisorID`, `supervisorName`, `StudentID`, `StudentName`) VALUES
(1, 1, 'inveter media daata', 22, 'Najwa Ali', 14, 'Hanof Ali Baham'),
(2, 1, 'inveter media daata', 22, 'Najwa Ali', 17, 'Munira Al Mohsen'),
(4, 1, 'inveter media daata', 22, 'Najwa Ali', 3, 'May Salem almazroie'),
(5, 1, 'inveter media daata', 22, 'Najwa Ali', 4, 'Mawdah Ahmed Al - Sabban'),
(6, 9, 'lan networking', 22, 'Najwa Ali', 10, 'fi muhammad aleaqil'),
(7, 9, 'lan networking', 22, 'Najwa Ali', 12, 'Dana Mohammed Al Dhokair'),
(8, 1, 'inveter media daata', 22, 'Najwa Ali', 13, 'Nouf Abdullah Al Naim');

-- --------------------------------------------------------

--
-- Table structure for table `supervisor_groups`
--

CREATE TABLE `supervisor_groups` (
  `GroupID` int(11) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `supervisorID` int(11) NOT NULL,
  `supervisorName` varchar(255) NOT NULL,
  `DepartmentNo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `supervisor_groups`
--

INSERT INTO `supervisor_groups` (`GroupID`, `Name`, `supervisorID`, `supervisorName`, `DepartmentNo`) VALUES
(1, 'inveter media daata', 22, 'Najwa', 2),
(7, 'optical vibres ', 22, 'Najwa', 1),
(9, 'lan networking', 22, 'Najwa', 1),
(10, 'new', 22, 'Najwa Ali', 0),
(41, 'qqqqq', 22, 'Najwa Ali', 1);

-- --------------------------------------------------------

--
-- Table structure for table `templates`
--

CREATE TABLE `templates` (
  `TemplateID` int(11) NOT NULL,
  `Name` varchar(255) DEFAULT NULL,
  `Description` text,
  `FileLink` varchar(400) DEFAULT NULL,
  `FKDepartmentID` varchar(255) DEFAULT NULL,
  `SupervisorID` int(11) NOT NULL,
  `SupervisorName` varchar(255) NOT NULL,
  `groupid` int(11) NOT NULL,
  `GroupName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `templates`
--

INSERT INTO `templates` (`TemplateID`, `Name`, `Description`, `FileLink`, `FKDepartmentID`, `SupervisorID`, `SupervisorName`, `groupid`, `GroupName`) VALUES
(1, 'fsfdfds', 'sdfdsf', 'http://localhost/projectorganizer/uploads/WhatsApp Image 2017-04-30 at 1.36.06 AM(1).jpeg', '1', 22, 'Najwa Ali', 1, 'inveter media daata'),
(2, 'sadsa', 'sadssa', 'http://localhost/projectorganizer../uploads/haxm-windows_v6_1_2.zip', '1', 22, 'Najwa Ali', 1, 'inveter media daata');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `UniverstyID` int(11) NOT NULL,
  `user_login` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `user_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `allowed` int(11) NOT NULL,
  `Name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_pass` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `user_Type` int(11) DEFAULT '0',
  `PhoneNo` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `MatriculationBumber` int(11) DEFAULT NULL,
  `FKDepartmentID` int(11) DEFAULT NULL,
  `GPA` int(11) DEFAULT NULL,
  `Expertise` int(11) DEFAULT NULL,
  `user_url` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`ID`, `UniverstyID`, `user_login`, `user_email`, `allowed`, `Name`, `user_pass`, `user_registered`, `user_Type`, `PhoneNo`, `MatriculationBumber`, `FKDepartmentID`, `GPA`, `Expertise`, `user_url`) VALUES
(1, 1233535, '35', 'shaayoom.alharbi@hotmail.com', 1, 'shaimaa abdullah al-youbi', 'password', '2017-05-25 10:29:23', 1, '966 55 047 4791', 1, 1, 4, 0, ''),
(2, 1336771, '71', 'shimoo7-_-@hotmail.com', 1, 'Shaimaa Bandar Alyoubi', 'asd', '2017-05-04 12:23:52', 1, '966 56 103 5349', 1, 1, 4, 0, ''),
(3, 1336797, '97', 'mo0o-1414@hotmail.com', 1, 'May Salem almazroie', 'aasdsq', '2017-05-04 12:29:11', 1, 'mo0o-1414@hotmail.com', 1, 1, 4, 0, ''),
(4, 1336001, 't12000', 't1@gmail.com1', 1, 'Mawdah Ahmed Al - Sabban Omar', 'password', '2017-05-07 03:56:31', 1, '966121212121215', 1, 1, 4, 0, ''),
(6, 1336002, 'azx', 'aqdsv#@gmail.com', 1, 'Nouf Abdul Gmeijan', '12', '2017-05-13 10:20:44', 1, '94985845848', 4, 1, 1, 0, ''),
(7, 1336003, 't3', 't3@gmail.com', 1, 'Al Jawhara Al Mansoor', 't3', '2017-05-05 19:57:20', 1, '96612121212120', 1, 1, 1, 0, ''),
(8, 1336004, 't4', 't4@gmail.com', 1, 'Ghada Awad Al - Rashidi', 't4', '2017-05-05 19:58:37', 1, '96612121212120', 1, 1, 1, 0, ''),
(9, 1336005, 't5', 't5@gmail.com', 1, 'Anoud Mansour Al - Awaji', 't4', '2017-05-05 20:00:00', 1, '96612121212120', 1, 1, 1, 0, ''),
(10, 1336006, 't6', 't6@gmil.com', 1, 'fi muhammad aleaqil', 't6', '2017-05-05 20:02:00', 1, '96612121212120', 1, 1, 2, 0, ''),
(11, 1336007, 't7', 't7@gmail.com', 1, 'Malak Shawky al - Jufi', 't7', '2017-05-05 20:13:29', 1, '96612121212120', 1, 2, 1, 0, ''),
(12, 1336008, 't8', 't8@gmail.com', 1, 'Dana Mohammed Al Dhokair', 't8', '2017-05-05 20:15:02', 1, '96612121212120', 1, 2, 1, 0, ''),
(13, 1336009, 't9', 't9@gm.com', 1, 'Nouf Abdullah Al Naim', 't9', '2017-05-05 20:30:23', 1, '96612121212120', 1, 2, 1, 0, ''),
(14, 1336010, 't10', 't10@gm.d', 1, 'Hanof Ali Baham', 'password', '2017-05-05 20:38:04', 1, '96612121212120', 1, 2, 1, 0, ''),
(15, 1336011, 't11', 't11@gghfgh.dfsf', 1, 'Noura Ahmed Al - Bukhari', 'password', '2017-05-05 20:40:24', 1, '96612121212120', 1, 2, 1, 0, ''),
(16, 1336012, 't12', 't12@fdgfjkd.gg', 1, 'Nada Mohammed Al - Radadi', 'password', '2017-05-05 20:41:58', 1, '96612121212120', 1, 2, 1, 0, ''),
(17, 1336013, 't13', 't13@fg.g', 1, 'Munira Al Mohsen', 'password', '2017-05-05 20:43:17', 1, '96612121212120', 1, 2, 1, 0, ''),
(18, 5000, 'asd', 'supervisor@gmail.com', 1, 'Nada El Ofi', 'asd', '2017-05-06 01:12:27', 4, '9', 0, 1, 0, 12, ''),
(20, 5001, 'assdf', 'supervisor1@gmail.com', 1, 'Maha Nosair', 'password', '2017-05-06 01:19:08', 3, '54445', 0, 2, 0, 12, ''),
(21, 5002, 'asdasd', 'supervisor2@gmail.com', 1, 'Maysaa Hani', 'password', '2017-05-06 01:22:36', 2, '655545454', 0, 1, 0, 4125, ''),
(22, 5003, 'cv', 'najwalai@gmail.com', 1, 'Najwa Ali', '12', '2017-05-13 10:14:34', 2, '96656545454515', 0, 1, 0, 23, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `externallink`
--
ALTER TABLE `externallink`
  ADD PRIMARY KEY (`ExternalLinkID`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`ProjectID`),
  ADD UNIQUE KEY `GrpID` (`GrpID`),
  ADD UNIQUE KEY `GroupName` (`GroupName`);

--
-- Indexes for table `projectarchive`
--
ALTER TABLE `projectarchive`
  ADD PRIMARY KEY (`ArchiveID`),
  ADD UNIQUE KEY `ProjectID` (`ProjectID`),
  ADD UNIQUE KEY `ProjectName` (`ProjectName`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`ScheduleTD`);

--
-- Indexes for table `students_groups`
--
ALTER TABLE `students_groups`
  ADD PRIMARY KEY (`No`),
  ADD UNIQUE KEY `StudentID` (`StudentID`),
  ADD UNIQUE KEY `StudentName` (`StudentName`);

--
-- Indexes for table `supervisor_groups`
--
ALTER TABLE `supervisor_groups`
  ADD PRIMARY KEY (`GroupID`),
  ADD UNIQUE KEY `Name` (`Name`);

--
-- Indexes for table `templates`
--
ALTER TABLE `templates`
  ADD PRIMARY KEY (`TemplateID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `UniverstyID_2` (`UniverstyID`),
  ADD UNIQUE KEY `user_email_2` (`user_email`),
  ADD UNIQUE KEY `user_login` (`user_login`),
  ADD KEY `user_login_key` (`user_login`),
  ADD KEY `user_email` (`user_email`),
  ADD KEY `UniverstyID` (`UniverstyID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `externallink`
--
ALTER TABLE `externallink`
  MODIFY `ExternalLinkID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `ProjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `projectarchive`
--
ALTER TABLE `projectarchive`
  MODIFY `ArchiveID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `ScheduleTD` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `students_groups`
--
ALTER TABLE `students_groups`
  MODIFY `No` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `supervisor_groups`
--
ALTER TABLE `supervisor_groups`
  MODIFY `GroupID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
--
-- AUTO_INCREMENT for table `templates`
--
ALTER TABLE `templates`
  MODIFY `TemplateID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
