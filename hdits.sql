-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Nov 03, 2022 at 12:38 PM
-- Server version: 5.5.8
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `hdits`
--

-- --------------------------------------------------------

--
-- Table structure for table `device`
--

CREATE TABLE IF NOT EXISTS `device` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(1000) NOT NULL,
  `description` varchar(2000) NOT NULL,
  `cpu` varchar(1000) NOT NULL,
  `hdd` varchar(100) NOT NULL,
  `ram` varchar(100) NOT NULL,
  `ssize` varchar(100) NOT NULL,
  `os` varchar(1000) NOT NULL,
  `remark` varchar(1000) NOT NULL,
  `rp` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `device`
--

INSERT INTO `device` (`id`, `type`, `description`, `cpu`, `hdd`, `ram`, `ssize`, `os`, `remark`, `rp`) VALUES
(3, 'Tablet', 'Dell Desktop', 'Core (R) i3', '1TB ', '8GB up', '20 ', 'Windows 10', 'Test', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `printer`
--

CREATE TABLE IF NOT EXISTS `printer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(100) NOT NULL,
  `item` varchar(100) NOT NULL,
  `remark` varchar(1000) NOT NULL,
  `rp` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `printer`
--

INSERT INTO `printer` (`id`, `type`, `item`, `remark`, `rp`) VALUES
(1, 'Sumsung', 'Samsun ML 20', 'Test ML', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE IF NOT EXISTS `request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `issue` varchar(2000) NOT NULL,
  `reqDate` varchar(100) NOT NULL,
  `reqTime` varchar(100) NOT NULL,
  `status` int(11) NOT NULL,
  `remark` varchar(2000) NOT NULL,
  `responseDescription` varchar(2000) NOT NULL,
  `timeTaken` varchar(100) NOT NULL,
  `requester` varchar(100) NOT NULL,
  `responsegivebby` varchar(100) NOT NULL,
  `sound` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=29 ;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`id`, `issue`, `reqDate`, `reqTime`, `status`, `remark`, `responseDescription`, `timeTaken`, `requester`, `responsegivebby`, `sound`) VALUES
(1, 'HCMIS', '', '', 0, 'Test', '', '', 'admin', '', 0),
(2, 'Printer', '', '', 0, 'delivery note', '', '', 'markos', '', 0),
(3, 'Sage 50', '', '', 0, '', '', '', 'yoseph', '', 0),
(4, 'Operating System', '16:45:34', '', 0, '', '', '', 'admin', '', 0),
(5, 'Printer', '30-12-2014', '16:49:23', 0, '', '', '', 'admin', '', 0),
(6, 'Network', '30-12-20146', '16:53:50', 0, '', '', '', 'admin', '', 0),
(7, 'Printer', '30-12-2014', '16:54:40', 2, '', '', '', 'yosef', '', 0),
(8, 'Network', '30-12-2014', '20:16:104', 1, '', '', '', 'yosef', '', 0),
(9, 'HCMIS', '30-12-2014', '10:08:27', 0, '', '', '', 'yosef', '', 0),
(10, 'Network', '30-12-2014', '21:23:20', 0, 'My Network is not responding.', '', '', 'yosef', '', 0),
(11, 'Operating System', '30-12-2014', '22:08:36', 0, 'wow', '', '', '', '', 0),
(12, 'Operating System', '30-12-2014', '22:09:58', 4, 'wow2', '', '', '', '', 0),
(13, 'HCMIS', '30-12-2014', '22:11:45', 0, '', '', '', '', '', 0),
(15, 'Network', '30-12-2014', '22:16:10', 4, '', '', '', '', '', 0),
(16, 'Network', '30-12-2014', '22:18:33', 3, '', 'Unsloved b/c none', '00:20:00', '', 'admin', 0),
(17, 'HCMIS', '30-12-2014', '22:18:41', 2, '', 'Test Solved', '00:09:00', 'admin', 'admin', 0),
(18, 'Other', '30-12-2014', '22:20:32', 1, 'ok 5', 'Test 2', '00:00:00', 'yosef', 'admin', 0),
(19, 'HCMIS', '02-13-2014', '14:27:52', 2, 'á‰ á‹µáŒ‹á á‹¨á‰°áŒˆáŠ˜', 'Your issue is Unsolved', '', 'yosef', 'admin', 0),
(20, 'Network', '02-13-2014', '15:50:17', 0, '', '', '', 'yosef', '', 0),
(21, 'Software', '02-13-2014', '15:50:51', 0, '', '', '', 'yosef', '', 0),
(22, 'Operating System', '02-13-2014', '15:51:39', 0, '', '', '', 'yosef', '', 0),
(23, 'Software', '02-13-2014', '15:51:53', 0, '', '', '', 'yosef', '', 0),
(24, 'Network', '02-13-2014', '15:56:15', 0, '', '', '', 'yosef', '', 0),
(25, 'Operating System', '02-13-2014', '16:01:48', 0, '', '', '', 'yosef', '', 0),
(26, 'HCMIS', '03-13-2014', '12:09:41', 0, '', '', '', 'yosef', '', 0),
(27, 'Software', '03-13-2014', '12:10:51', 2, '', 'Test', '00:12:00', 'yosef', 'admin', 0),
(28, 'HCMIS', '23-02-2015', '15:14:38', 0, 'test test', '', '', 'admin', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `empID` int(11) NOT NULL,
  `datecreated` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `un` varchar(200) NOT NULL,
  `pw` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL,
  `rp` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=24 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `empID`, `datecreated`, `role`, `un`, `pw`, `status`, `rp`) VALUES
(1, 8, '06-11-2013', 'Admin', 'admin', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(2, 42, '06-11-2013', 'HR', 'markos', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(4, 43, '06-11-2013', 'Manager', 'zemen', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(5, 44, '06-11-2013', 'Storekeeper', 'tariku', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(9, 46, '06-11-2013', 'GS', 'yehualaeshet', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(10, 36, '06-11-2013', 'HR', 'haymanot', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(12, 26, '06-11-2013', 'GS', 'qq', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(13, 38, '06-11-2013', 'Storekeeper', 'tariku', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(14, 13, '06-11-2013', 'GS', 'tt', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(15, 45, '09-11-2013', 'Manager', 'gebre', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(16, 33, '09-11-2013', 'Management', 'test', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(17, 41, '10-12-2013', 'Planning and Monitoring', 'meseret', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(18, 41, '24-01-2014', 'Planning and Monitoring', 'meseret', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(19, 66, '07-02-2014', 'Finance', 'duguna', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(20, 14, '23-06-2014', 'employee', 'yosef', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(21, 97, '11-09-2014', 'Archive', 'azenegash', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(22, 98, '11-09-2014', 'Archive', 'mahilet', '202cb962ac59075b964b07152d234b70', 'active', 'admin'),
(23, 74, '23/02/2015', 'Admin', 'tigist', '202cb962ac59075b964b07152d234b70', 'active', 'admin');
