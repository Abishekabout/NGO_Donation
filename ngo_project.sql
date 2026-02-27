-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Feb 25, 2026 at 05:33 PM
-- Server version: 5.1.36
-- PHP Version: 5.3.0

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `ngo_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE IF NOT EXISTS `donations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `donation_type` enum('money','item') NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `item_details` varchar(255) DEFAULT NULL,
  `item_image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `user_id`, `donation_type`, `amount`, `item_details`, `item_image`, `status`, `created_at`) VALUES
(1, 1, 'item', '0.00', 'Food', '1770576557_IM.webp', 'approved', '2026-02-09 00:19:17'),
(2, 1, 'item', '0.00', 'Food', '1770576718_IM.webp', 'approved', '2026-02-09 00:21:58'),
(3, 1, 'item', '0.00', 'Food', '1770576726_images.jpg', 'approved', '2026-02-09 00:22:06'),
(4, 1, 'money', '98.00', '', '', 'rejected', '2026-02-09 00:36:35'),
(5, 2, 'item', '0.00', 'Toys', '1770579046_images (1).jpg', 'approved', '2026-02-09 01:00:46'),
(6, 1, 'item', '0.00', 'car', '1770630119_418259.jpg', 'approved', '2026-02-09 15:11:59'),
(7, 1, 'money', '99999999.99', '', '', 'rejected', '2026-02-10 18:03:54'),
(8, 1, 'money', '20000.00', '', '', 'approved', '2026-02-14 13:40:09'),
(9, 1, 'item', '0.00', 'Toys', '1771061881_418259.jpg', 'approved', '2026-02-14 15:08:01');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `status` varchar(20) DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reply` varchar(10) DEFAULT NULL,
  `user_reply` varchar(20) DEFAULT NULL,
  `user_reply_msg` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `status`, `created_at`, `reply`, `user_reply`, `user_reply_msg`) VALUES
(5, NULL, 'hi', 'unread', '2026-02-10 16:30:19', NULL, 'yes', 'i will not help you'),
(6, NULL, 'fu', 'unread', '2026-02-10 16:33:27', NULL, 'yes', 'ok'),
(7, NULL, 'i need food', 'unread', '2026-02-10 18:06:36', NULL, 'yes', 'i will help you'),
(8, NULL, 'hi', 'unread', '2026-02-14 13:41:13', NULL, 'yes', 'hi');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'Abishek', 'abishek@gmail.com', '123456789', '827ccb0eea8a706c4c34a16891f84e7b', '2026-02-08 23:06:36'),
(2, 'Gowthom', 'Gowtham@gmail.com', 'gowtham@gmail.c', '827ccb0eea8a706c4c34a16891f84e7b', '2026-02-09 00:53:20');
