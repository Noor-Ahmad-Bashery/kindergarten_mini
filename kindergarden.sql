-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2022 at 12:52 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kindergarden`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `incoming_msg_id` int(255) NOT NULL,
  `outgoing_msg_id` int(255) NOT NULL,
  `msg` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`msg_id`, `incoming_msg_id`, `outgoing_msg_id`, `msg`) VALUES
(12, 1448100790, 1579143899, 'salam'),
(13, 1448100790, 1579143899, 'khob aste'),
(14, 1579143899, 1448100790, 'Alk salam');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin_info`
--

CREATE TABLE `tbl_admin_info` (
  `user_id` int(11) NOT NULL,
  `name` varchar(150) COLLATE utf8_bin NOT NULL,
  `father_name` varchar(150) COLLATE utf8_bin NOT NULL,
  `gender` varchar(50) COLLATE utf8_bin NOT NULL,
  `phone_number` int(11) NOT NULL,
  `address` varchar(255) COLLATE utf8_bin NOT NULL,
  `qualification_id` tinyint(4) NOT NULL,
  `province` varchar(100) COLLATE utf8_bin NOT NULL,
  `image` varchar(255) COLLATE utf8_bin NOT NULL,
  `start_date` date NOT NULL,
  `date_of_birth` date NOT NULL,
  `user_status` varchar(50) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_admin_info`
--

INSERT INTO `tbl_admin_info` (`user_id`, `name`, `father_name`, `gender`, `phone_number`, `address`, `qualification_id`, `province`, `image`, `start_date`, `date_of_birth`, `user_status`) VALUES
(1, 'shirzai Hanifi', 'Gulam Rasool', 'Male', 788909075, 'Kabul Afghanistan ', 1, 'Kandahar', 'images/user-images/1670255857IMG_48300.jpg', '2022-01-14', '2022-01-14', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admission`
--

CREATE TABLE `tbl_admission` (
  `id` int(11) NOT NULL,
  `sid` mediumint(9) NOT NULL,
  `month` varchar(64) COLLATE utf8_bin NOT NULL,
  `year` year(4) NOT NULL,
  `admission_start_date` date NOT NULL,
  `admission_end_date` date NOT NULL,
  `amount_paid` smallint(6) NOT NULL,
  `fee` smallint(6) NOT NULL,
  `admission_status_id` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_admission`
--

INSERT INTO `tbl_admission` (`id`, `sid`, `month`, `year`, `admission_start_date`, `admission_end_date`, `amount_paid`, `fee`, `admission_status_id`) VALUES
(12, 17, '11', 2022, '2022-12-06', '2022-12-14', 80, 80, 1),
(13, 18, '10', 2022, '2022-12-06', '2022-12-08', 80, 80, 1),
(14, 19, '11', 2022, '2022-12-06', '2021-11-01', 60, 80, 2),
(15, 19, '12', 2022, '2022-12-06', '2023-01-06', 80, 80, 1),
(16, 20, '11', 2022, '2022-12-06', '2021-11-01', 80, 80, 1),
(17, 20, '12', 2022, '2022-12-06', '2023-01-06', 80, 80, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admission_status`
--

CREATE TABLE `tbl_admission_status` (
  `admission_status_id` tinyint(4) NOT NULL,
  `name` varchar(64) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_admission_status`
--

INSERT INTO `tbl_admission_status` (`admission_status_id`, `name`) VALUES
(1, 'Paid'),
(2, 'Half Paid'),
(3, 'Not Paid');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_class`
--

CREATE TABLE `tbl_class` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `user_id_first` int(11) DEFAULT NULL,
  `user_id_second` int(11) DEFAULT NULL,
  `class_age` tinyint(4) NOT NULL,
  `student_total` tinyint(4) NOT NULL,
  `class_timetable_status` varchar(3) COLLATE utf8_bin NOT NULL,
  `class_employee_id_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_class`
--

INSERT INTO `tbl_class` (`id`, `class_id`, `user_id_first`, `user_id_second`, `class_age`, `student_total`, `class_timetable_status`, `class_employee_id_status`) VALUES
(24, 1, 54, 55, 3, 25, 'yes', 1),
(25, 2, 55, 56, 3, 25, 'yes', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_doctor_attendance`
--

CREATE TABLE `tbl_doctor_attendance` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `doctor_status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_doctor_info`
--

CREATE TABLE `tbl_doctor_info` (
  `user_id` int(11) NOT NULL,
  `name` varchar(150) COLLATE utf8_bin NOT NULL,
  `father_name` varchar(150) COLLATE utf8_bin NOT NULL,
  `gender` varchar(50) COLLATE utf8_bin NOT NULL,
  `phone_number` int(11) NOT NULL,
  `address` varchar(255) COLLATE utf8_bin NOT NULL,
  `qualification_id` tinyint(4) NOT NULL,
  `province` varchar(100) COLLATE utf8_bin NOT NULL,
  `image` varchar(255) COLLATE utf8_bin NOT NULL,
  `start_date` date NOT NULL,
  `date_of_birth` date NOT NULL,
  `user_status` varchar(25) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_doctor_info`
--

INSERT INTO `tbl_doctor_info` (`user_id`, `name`, `father_name`, `gender`, `phone_number`, `address`, `qualification_id`, `province`, `image`, `start_date`, `date_of_birth`, `user_status`) VALUES
(6, 'doctor jan', 'khan', 'Male', 738494234, 'kabul', 5, 'kabul', 'images/doctor-images/1670280496docor.jpg', '2022-03-29', '1981-09-06', 'yes'),
(7, 'Hanif jan', 'khan', 'Male', 788989434, 'kabul', 1, 'kabul', 'images/doctor-images/16702806241670245371hanif.jpg', '2022-09-20', '1989-10-06', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_attendance`
--

CREATE TABLE `tbl_employee_attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `employee_status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_employee_attendance`
--

INSERT INTO `tbl_employee_attendance` (`id`, `employee_id`, `date`, `employee_status`) VALUES
(7, 8, '2022-12-05', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_info`
--

CREATE TABLE `tbl_employee_info` (
  `user_id` int(11) NOT NULL,
  `name` varchar(150) COLLATE utf8_bin NOT NULL,
  `father_name` varchar(150) COLLATE utf8_bin NOT NULL,
  `gender` varchar(50) COLLATE utf8_bin NOT NULL,
  `phone_number` int(11) NOT NULL,
  `address` varchar(255) COLLATE utf8_bin NOT NULL,
  `qualification_id` tinyint(4) NOT NULL,
  `province` varchar(100) COLLATE utf8_bin NOT NULL,
  `image` varchar(255) COLLATE utf8_bin NOT NULL,
  `start_date` date NOT NULL,
  `date_of_birth` date NOT NULL,
  `class_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_employee_info`
--

INSERT INTO `tbl_employee_info` (`user_id`, `name`, `father_name`, `gender`, `phone_number`, `address`, `qualification_id`, `province`, `image`, `start_date`, `date_of_birth`, `class_id`) VALUES
(8, 'wali jan', 'khan', 'Male', 738494234, 'kabul', 7, 'kabul', 'images/employee-images/1670280395hjk.jpg', '2022-08-16', '1996-06-06', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expire_admission`
--

CREATE TABLE `tbl_expire_admission` (
  `id` int(11) NOT NULL,
  `sid` mediumint(9) NOT NULL,
  `month` varchar(64) COLLATE utf8_bin NOT NULL,
  `year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finance_attendance`
--

CREATE TABLE `tbl_finance_attendance` (
  `id` int(11) NOT NULL,
  `finance_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `finance_status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_finance_attendance`
--

INSERT INTO `tbl_finance_attendance` (`id`, `finance_id`, `date`, `finance_status`) VALUES
(5, 12, '2022-12-05', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finance_info`
--

CREATE TABLE `tbl_finance_info` (
  `user_id` int(11) NOT NULL,
  `name` varchar(150) COLLATE utf8_bin NOT NULL,
  `father_name` varchar(150) COLLATE utf8_bin NOT NULL,
  `gender` varchar(50) COLLATE utf8_bin NOT NULL,
  `phone_number` int(11) NOT NULL,
  `address` varchar(255) COLLATE utf8_bin NOT NULL,
  `qualification_id` tinyint(4) NOT NULL,
  `province` varchar(100) COLLATE utf8_bin NOT NULL,
  `image` varchar(255) COLLATE utf8_bin NOT NULL,
  `start_date` date NOT NULL,
  `date_of_birth` date NOT NULL,
  `user_status` varchar(50) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_finance_info`
--

INSERT INTO `tbl_finance_info` (`user_id`, `name`, `father_name`, `gender`, `phone_number`, `address`, `qualification_id`, `province`, `image`, `start_date`, `date_of_birth`, `user_status`) VALUES
(12, 'finance jan', 'khan', 'Male', 708783270, 'kabul', 3, 'kabul', 'images/doctor-images/16702801421670245281afg.jpg', '2022-07-12', '1989-10-06', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_month`
--

CREATE TABLE `tbl_month` (
  `mid` tinyint(4) NOT NULL,
  `name` varchar(120) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_month`
--

INSERT INTO `tbl_month` (`mid`, `name`) VALUES
(1, 'January'),
(2, 'February'),
(3, 'March'),
(4, 'April'),
(5, 'May'),
(6, 'June'),
(7, 'July'),
(8, 'August'),
(9, 'September'),
(10, 'October'),
(11, 'November'),
(12, 'December');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_plane_book`
--

CREATE TABLE `tbl_plane_book` (
  `plane_id` int(11) NOT NULL,
  `time` varchar(100) COLLATE utf8_bin NOT NULL,
  `subject` varchar(255) COLLATE utf8_bin NOT NULL,
  `topic` text COLLATE utf8_bin NOT NULL,
  `goal` text COLLATE utf8_bin NOT NULL,
  `material` text COLLATE utf8_bin NOT NULL,
  `activities` longtext COLLATE utf8_bin NOT NULL,
  `evaluation` text COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_plane_book`
--

INSERT INTO `tbl_plane_book` (`plane_id`, `time`, `subject`, `topic`, `goal`, `material`, `activities`, `evaluation`) VALUES
(1, '02:09:15', 'تربیت بدنی درس دوم برای کودکان', 'اجرای حرکت', 'رشد عضالت', 'بیرق چاوکی', 'تربیت بدنی درس دوم برای کودکان', 'All done for tody');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student_attendance`
--

CREATE TABLE `tbl_student_attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `student_status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_student_attendance`
--

INSERT INTO `tbl_student_attendance` (`id`, `student_id`, `date`, `student_status`) VALUES
(14, 17, '2022-12-06', 1),
(15, 18, '2022-12-06', 1),
(16, 19, '2022-12-06', 0),
(17, 20, '2022-12-06', 1),
(18, 21, '2022-12-06', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student_health_records`
--

CREATE TABLE `tbl_student_health_records` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `month` tinyint(4) NOT NULL,
  `year` year(4) NOT NULL,
  `weight` float NOT NULL,
  `height` smallint(6) NOT NULL,
  `health_result` text COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_student_health_records`
--

INSERT INTO `tbl_student_health_records` (`id`, `user_id`, `month`, `year`, `weight`, `height`, `health_result`) VALUES
(5, 17, 10, 2022, 1.02, 0, 'lock of blood should eat food and fruit'),
(6, 17, 11, 2022, 1.09, 1, 'No problom found.'),
(7, 17, 8, 2022, 1.02, 3, 'workout eat less ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student_info`
--

CREATE TABLE `tbl_student_info` (
  `user_id` int(11) NOT NULL,
  `name` varchar(150) COLLATE utf8_bin NOT NULL,
  `father_name` varchar(150) COLLATE utf8_bin NOT NULL,
  `gender` varchar(50) COLLATE utf8_bin NOT NULL,
  `phone_number` int(11) NOT NULL,
  `address` varchar(255) COLLATE utf8_bin NOT NULL,
  `class_id` tinyint(4) NOT NULL,
  `province` varchar(100) COLLATE utf8_bin NOT NULL,
  `image` varchar(255) COLLATE utf8_bin NOT NULL,
  `start_date` date NOT NULL,
  `date_of_birth` date NOT NULL,
  `user_status` varchar(25) COLLATE utf8_bin NOT NULL,
  `admission_status_id` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_student_info`
--

INSERT INTO `tbl_student_info` (`user_id`, `name`, `father_name`, `gender`, `phone_number`, `address`, `class_id`, `province`, `image`, `start_date`, `date_of_birth`, `user_status`, `admission_status_id`) VALUES
(17, 'student jan', 'khan', 'Male', 738494234, 'kabul', 1, 'kabul', 'images/student_images/16702792731670244906ro.jpg', '2022-07-06', '2022-07-06', 'yes', 2),
(18, 'maryam jan', 'khan', 'Female', 738494234, 'kabul', 2, 'kabul', 'images/student_images/16702797631670245888jan.jpg', '2020-06-06', '2019-06-06', 'no', 1),
(19, 'omer jan', 'kahn', 'Male', 738494234, 'kabul', 1, 'kabul', 'images/student_images/1670279870kid.jpg', '2022-10-18', '2022-12-06', 'no', 1),
(20, 'sama jan', 'khan', 'Female', 798789478, 'kabul', 2, 'kabul', 'images/student_images/1670279983mj.jpg', '2022-11-05', '2020-06-06', 'no', 1),
(21, 'wajya jan', 'khan', 'Female', 708783270, 'kabul', 1, 'kabul', 'images/student_images/16702800581670245787khan.jpg', '2022-10-18', '2018-07-06', 'no', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_teacher_attendance`
--

CREATE TABLE `tbl_teacher_attendance` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `teacher_status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_teacher_attendance`
--

INSERT INTO `tbl_teacher_attendance` (`id`, `teacher_id`, `date`, `teacher_status`) VALUES
(77, 54, '2022-12-05', 1),
(78, 55, '2022-12-05', 0),
(79, 56, '2022-12-05', 1),
(80, 57, '2022-12-05', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_teacher_info`
--

CREATE TABLE `tbl_teacher_info` (
  `user_id` int(11) NOT NULL,
  `name` varchar(150) COLLATE utf8_bin NOT NULL,
  `father_name` varchar(150) COLLATE utf8_bin NOT NULL,
  `gender` varchar(50) COLLATE utf8_bin NOT NULL,
  `phone_number` int(11) NOT NULL,
  `address` varchar(255) COLLATE utf8_bin NOT NULL,
  `qualification_id` tinyint(4) NOT NULL,
  `province` varchar(100) COLLATE utf8_bin NOT NULL,
  `image` varchar(255) COLLATE utf8_bin NOT NULL,
  `start_date` date NOT NULL,
  `date_of_birth` date NOT NULL,
  `user_status` varchar(25) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_teacher_info`
--

INSERT INTO `tbl_teacher_info` (`user_id`, `name`, `father_name`, `gender`, `phone_number`, `address`, `qualification_id`, `province`, `image`, `start_date`, `date_of_birth`, `user_status`) VALUES
(54, 'teacher jan', 'khan', 'Male', 788989434, 'kabul', 1, 'kabul', 'images/user-images/16702784531670243080waseem.jpg', '2022-08-15', '1988-02-06', 'yes'),
(55, 'Mohsen jan', 'khan', 'Male', 738494234, 'kabul', 1, 'kabul', 'images/user-images/16702786801670244484mohsen.jpg', '2022-06-28', '1985-06-06', 'no'),
(56, 'abdullah jan', 'khan', 'Male', 798789478, 'kabul', 3, 'kabul', 'images/user-images/16702787811670244118abdullah.jpg', '2022-06-06', '1993-07-06', 'no'),
(57, 'shirzai jan', 'khan', 'Male', 738494234, 'kabul', 5, 'kabul', 'images/user-images/1670278843shirzai.jpg', '2022-07-17', '1999-06-06', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_timetable`
--

CREATE TABLE `tbl_timetable` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `saturday` varchar(64) COLLATE utf8_bin NOT NULL,
  `sunday` varchar(64) COLLATE utf8_bin NOT NULL,
  `monday` varchar(64) COLLATE utf8_bin NOT NULL,
  `tuesday` varchar(64) COLLATE utf8_bin NOT NULL,
  `wednesday` varchar(64) COLLATE utf8_bin NOT NULL,
  `thursday` varchar(64) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_timetable`
--

INSERT INTO `tbl_timetable` (`id`, `class_id`, `saturday`, `sunday`, `monday`, `tuesday`, `wednesday`, `thursday`) VALUES
(4, 1, 'Dari,phashto,English', 'Islamic,Dari,Math', 'English,Dari,workout', 'khat,English,Pashto', 'workout,English,Art', 'Art,khat,Dari'),
(5, 2, 'Khat,Art,English', 'Islamic,Dari,Math', 'Math,Dari,workout', 'Math,English,Dari', 'workout,Math,Art', 'Art,khat,Dari');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_track`
--

CREATE TABLE `tbl_track` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `latitude` float NOT NULL,
  `longtitude` float NOT NULL,
  `accuracy` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_username_admin`
--

CREATE TABLE `tbl_username_admin` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_bin NOT NULL,
  `password` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_username_admin`
--

INSERT INTO `tbl_username_admin` (`id`, `user_id`, `username`, `password`) VALUES
(1, 1, 'shirzaihanifi3@gmail.com', 'information');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_username_doctor`
--

CREATE TABLE `tbl_username_doctor` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_bin NOT NULL,
  `password` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_username_doctor`
--

INSERT INTO `tbl_username_doctor` (`id`, `user_id`, `username`, `password`) VALUES
(8, 6, 'doctor@gmail.com', 'information');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_username_finance`
--

CREATE TABLE `tbl_username_finance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_bin NOT NULL,
  `password` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_username_finance`
--

INSERT INTO `tbl_username_finance` (`id`, `user_id`, `username`, `password`) VALUES
(2, 12, 'finance@gmail.com', 'information');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_username_student`
--

CREATE TABLE `tbl_username_student` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_bin NOT NULL,
  `password` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_username_student`
--

INSERT INTO `tbl_username_student` (`id`, `user_id`, `username`, `password`) VALUES
(6, 17, 'student@gmail.com', 'information');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_username_teacher`
--

CREATE TABLE `tbl_username_teacher` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_bin NOT NULL,
  `password` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_username_teacher`
--

INSERT INTO `tbl_username_teacher` (`id`, `user_id`, `username`, `password`) VALUES
(43, 54, 'teacher@gmail.com', 'information');

-- --------------------------------------------------------

--
-- Table structure for table `tb_account_type`
--

CREATE TABLE `tb_account_type` (
  `account_id` tinyint(4) NOT NULL,
  `account_name` varchar(80) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tb_account_type`
--

INSERT INTO `tb_account_type` (`account_id`, `account_name`) VALUES
(1, 'Admin'),
(2, 'Teacher'),
(3, 'Student'),
(4, 'Doctor'),
(5, 'Employee'),
(6, 'Music Teacher');

-- --------------------------------------------------------

--
-- Table structure for table `tb_qualification`
--

CREATE TABLE `tb_qualification` (
  `qualification_id` tinyint(4) NOT NULL,
  `qualification_name` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tb_qualification`
--

INSERT INTO `tb_qualification` (`qualification_id`, `qualification_name`) VALUES
(1, 'Computer Science'),
(2, 'Business And Accounting '),
(3, 'Law'),
(4, 'Art'),
(5, 'Medical'),
(6, 'Military'),
(7, 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `unique_id` int(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `unique_id`, `fname`, `lname`, `email`, `password`, `img`, `status`) VALUES
(6, 1579143899, 'teacher', 'jan', 'teacher@gmail.com', '202cb962ac59075b964b07152d234b70', '1670277949New.jpg', 'Offline now'),
(7, 1448100790, 'student', 'jan', 'student@gmail.com', '202cb962ac59075b964b07152d234b70', '1670277993waseem.jpg', 'Offline now');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`);

--
-- Indexes for table `tbl_admin_info`
--
ALTER TABLE `tbl_admin_info`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_admission`
--
ALTER TABLE `tbl_admission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_class`
--
ALTER TABLE `tbl_class`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_id` (`class_id`);

--
-- Indexes for table `tbl_doctor_attendance`
--
ALTER TABLE `tbl_doctor_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_doctor_info`
--
ALTER TABLE `tbl_doctor_info`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_employee_attendance`
--
ALTER TABLE `tbl_employee_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_employee_info`
--
ALTER TABLE `tbl_employee_info`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_expire_admission`
--
ALTER TABLE `tbl_expire_admission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_finance_attendance`
--
ALTER TABLE `tbl_finance_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_finance_info`
--
ALTER TABLE `tbl_finance_info`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_plane_book`
--
ALTER TABLE `tbl_plane_book`
  ADD PRIMARY KEY (`plane_id`);

--
-- Indexes for table `tbl_student_attendance`
--
ALTER TABLE `tbl_student_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_student_health_records`
--
ALTER TABLE `tbl_student_health_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_student_info`
--
ALTER TABLE `tbl_student_info`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_teacher_attendance`
--
ALTER TABLE `tbl_teacher_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_teacher_info`
--
ALTER TABLE `tbl_teacher_info`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_timetable`
--
ALTER TABLE `tbl_timetable`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_id` (`class_id`);

--
-- Indexes for table `tbl_track`
--
ALTER TABLE `tbl_track`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_username_admin`
--
ALTER TABLE `tbl_username_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_username_doctor`
--
ALTER TABLE `tbl_username_doctor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_username_finance`
--
ALTER TABLE `tbl_username_finance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_username_student`
--
ALTER TABLE `tbl_username_student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_username_teacher`
--
ALTER TABLE `tbl_username_teacher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_account_type`
--
ALTER TABLE `tb_account_type`
  ADD PRIMARY KEY (`account_id`);

--
-- Indexes for table `tb_qualification`
--
ALTER TABLE `tb_qualification`
  ADD PRIMARY KEY (`qualification_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_admin_info`
--
ALTER TABLE `tbl_admin_info`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_admission`
--
ALTER TABLE `tbl_admission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbl_class`
--
ALTER TABLE `tbl_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_doctor_attendance`
--
ALTER TABLE `tbl_doctor_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_doctor_info`
--
ALTER TABLE `tbl_doctor_info`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_employee_attendance`
--
ALTER TABLE `tbl_employee_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_employee_info`
--
ALTER TABLE `tbl_employee_info`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_expire_admission`
--
ALTER TABLE `tbl_expire_admission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_finance_attendance`
--
ALTER TABLE `tbl_finance_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_finance_info`
--
ALTER TABLE `tbl_finance_info`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_plane_book`
--
ALTER TABLE `tbl_plane_book`
  MODIFY `plane_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_student_attendance`
--
ALTER TABLE `tbl_student_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_student_health_records`
--
ALTER TABLE `tbl_student_health_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_student_info`
--
ALTER TABLE `tbl_student_info`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_teacher_attendance`
--
ALTER TABLE `tbl_teacher_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `tbl_teacher_info`
--
ALTER TABLE `tbl_teacher_info`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `tbl_timetable`
--
ALTER TABLE `tbl_timetable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_track`
--
ALTER TABLE `tbl_track`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_username_admin`
--
ALTER TABLE `tbl_username_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_username_doctor`
--
ALTER TABLE `tbl_username_doctor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_username_finance`
--
ALTER TABLE `tbl_username_finance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_username_student`
--
ALTER TABLE `tbl_username_student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_username_teacher`
--
ALTER TABLE `tbl_username_teacher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `tb_account_type`
--
ALTER TABLE `tb_account_type`
  MODIFY `account_id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_qualification`
--
ALTER TABLE `tb_qualification`
  MODIFY `qualification_id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
