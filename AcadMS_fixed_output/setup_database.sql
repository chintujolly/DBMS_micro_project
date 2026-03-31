-- ============================================================
-- AcadMS Fixed Database — course_db
-- Generated: 2026-03-30 | Fully fixed version  
-- Fixes: grades populated, faculty_courses fixed, multi-course registrations,
--        multi-date attendance, join_year filled
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS `course_db`;
CREATE DATABASE `course_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `course_db`;

CREATE TABLE `departments` (
  `dept_id` int(11) NOT NULL AUTO_INCREMENT,
  `dept_name` varchar(100) NOT NULL,
  PRIMARY KEY (`dept_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `departments` VALUES
(1,'Computer Science'),(2,'Information Technology'),
(3,'Electronics & Communication'),(4,'Mechanical Engineering'),
(5,'Civil Engineering'),(6,'Electrical Engineering');

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL AUTO_INCREMENT,
  `course_name` varchar(100) NOT NULL,
  `course_code` varchar(20) DEFAULT NULL,
  `credits` int(11) DEFAULT 3,
  PRIMARY KEY (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `courses` VALUES
(1,'Data Structures','CSE201',4),
(2,'Database Management Systems','CSE202',4),
(3,'Computer Networks','CSE203',3),
(4,'Digital Electronics','ECE201',4),
(5,'Thermodynamics','ME201',3),
(6,'Operating Systems','CSE204',4);

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` VALUES (1,'admin','admin123','admin','2026-03-30 02:03:07');

CREATE TABLE `faculty` (
  `faculty_id` int(11) NOT NULL AUTO_INCREMENT,
  `faculty_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `password` varchar(255) NOT NULL DEFAULT 'faculty123',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`faculty_id`),
  UNIQUE KEY `faculty_code` (`faculty_code`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `faculty` VALUES
(1,'FAC001','Dr. Rajesh Kumar','rajesh@acadms.edu','9811223344',1,'faculty123','2026-03-30 02:03:08'),
(2,'FAC002','Prof. Anita Sharma','anita@acadms.edu','9922334455',2,'faculty123','2026-03-30 02:03:08'),
(3,'FAC003','Dr. Suresh Nair','suresh@acadms.edu','9733445566',3,'faculty123','2026-03-30 02:03:08');

-- FIX: All 3 faculty properly assigned to courses
CREATE TABLE `faculty_courses` (
  `fc_id` int(11) NOT NULL AUTO_INCREMENT,
  `faculty_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  PRIMARY KEY (`fc_id`),
  UNIQUE KEY `uq_fac_course` (`faculty_id`,`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `faculty_courses` (`faculty_id`,`course_id`) VALUES
(1,1),(1,2),(1,6),
(2,1),(2,3),
(3,4),(3,5);

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL AUTO_INCREMENT,
  `reg_number` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `join_year` int(11) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`student_id`),
  UNIQUE KEY `reg_number` (`reg_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `students` VALUES
(76,'REG2024001','Aarav Nair','aarav.nair@acadms.edu','9876543201',1,2024,4,'Male','2026-03-30 02:20:34'),
(77,'REG2024002','Diya Menon','diya.menon@acadms.edu','9876543202',1,2024,4,'Female','2026-03-30 02:20:34'),
(78,'REG2024003','Arjun Pillai','arjun.pillai@acadms.edu','9876543203',3,2024,4,'Male','2026-03-30 02:20:34'),
(79,'REG2024004','Ananya Nair','ananya.nair@acadms.edu','9876543204',4,2024,4,'Female','2026-03-30 02:20:34'),
(80,'REG2024005','Rahul Varma','rahul.varma@acadms.edu','9876543205',1,2024,4,'Male','2026-03-30 02:20:34'),
(81,'REG2024006','Meera Krishnan','meera.krishnan@acadms.edu','9876543206',6,2024,4,'Female','2026-03-30 02:20:34'),
(82,'REG2024007','Kiran Das','kiran.das@acadms.edu','9876543207',2,2024,4,'Male','2026-03-30 02:20:34'),
(83,'REG2024008','Sneha R','sneha.r@acadms.edu','9876543208',2,2024,4,'Female','2026-03-30 02:20:34'),
(84,'REG2024009','Aditya Kumar','aditya.kumar@acadms.edu','9876543209',1,2024,4,'Male','2026-03-30 02:20:34'),
(85,'REG2024010','Pooja Sharma','pooja.sharma@acadms.edu','9876543210',3,2024,4,'Female','2026-03-30 02:20:34'),
(86,'REG2024011','Vishal Raj','vishal.raj@acadms.edu','9876543211',5,2024,4,'Male','2026-03-30 02:20:34'),
(87,'REG2024012','Nandini Iyer','nandini.iyer@acadms.edu','9876543212',2,2024,4,'Female','2026-03-30 02:20:34'),
(88,'REG2024013','Siddharth Menon','siddharth.menon@acadms.edu','9876543213',1,2024,4,'Male','2026-03-30 02:20:34'),
(89,'REG2024014','Lakshmi Devi','lakshmi.devi@acadms.edu','9876543214',6,2024,4,'Female','2026-03-30 02:20:34'),
(90,'REG2024015','Rohan Das','rohan.das@acadms.edu','9876543215',3,2024,4,'Male','2026-03-30 02:20:34'),
(91,'REG2024016','Aditi Rao','aditi.rao@acadms.edu','9876543216',4,2024,4,'Female','2026-03-30 02:20:34'),
(92,'REG2024017','Manoj Kumar','manoj.kumar@acadms.edu','9876543217',5,2024,4,'Male','2026-03-30 02:20:34'),
(93,'REG2024018','Ishita Sharma','ishita.sharma@acadms.edu','9876543218',2,2024,4,'Female','2026-03-30 02:20:34'),
(94,'REG2024019','Karthik Subramanian','karthik.subramanian@acadms.edu','9876543219',1,2024,4,'Male','2026-03-30 02:20:34'),
(95,'REG2024020','Sneha Pillai','sneha.pillai@acadms.edu','9876543220',6,2024,4,'Female','2026-03-30 02:20:34'),
(96,'REG2024021','Harsh Vardhan','harsh.vardhan@acadms.edu','9876543221',3,2024,4,'Male','2026-03-30 02:20:34'),
(97,'REG2024022','Priya Nair','priya.nair@acadms.edu','9876543222',2,2024,4,'Female','2026-03-30 02:20:34'),
(98,'REG2024023','Rahul Menon','rahul.menon@acadms.edu','9876543223',1,2024,4,'Male','2026-03-30 02:20:34'),
(99,'REG2024024','Anjali Verma','anjali.verma@acadms.edu','9876543224',4,2024,4,'Female','2026-03-30 02:20:34'),
(100,'REG2024025','Sanjay Kumar','sanjay.kumar@acadms.edu','9876543225',5,2024,4,'Male','2026-03-30 02:20:34'),
(101,'REG2024026','Divya Nair','divya.nair@acadms.edu','9876543226',6,2024,4,'Female','2026-03-30 02:20:34'),
(102,'REG2024027','Aman Gupta','aman.gupta@acadms.edu','9876543227',3,2024,4,'Male','2026-03-30 02:20:34'),
(103,'REG2024028','Megha Reddy','megha.reddy@acadms.edu','9876543228',2,2024,4,'Female','2026-03-30 02:20:34'),
(104,'REG2024029','Vikram Singh','vikram.singh@acadms.edu','9876543229',1,2024,4,'Male','2026-03-30 02:20:34'),
(105,'REG2024030','Neha Kapoor','neha.kapoor@acadms.edu','9876543230',4,2024,4,'Female','2026-03-30 02:20:34'),
(106,'REG2024031','Arjun Rao','arjun.rao@acadms.edu','9876543231',5,2024,4,'Male','2026-03-30 02:20:34'),
(107,'REG2024032','Shruti Iyer','shruti.iyer@acadms.edu','9876543232',6,2024,4,'Female','2026-03-30 02:20:34'),
(108,'REG2024033','Ritesh Kumar','ritesh.kumar@acadms.edu','9876543233',2,2024,4,'Male','2026-03-30 02:20:34'),
(109,'REG2024034','Swathi Nair','swathi.nair@acadms.edu','9876543234',1,2024,4,'Female','2026-03-30 02:20:34'),
(110,'REG2024035','Deepak Menon','deepak.menon@acadms.edu','9876543235',3,2024,4,'Male','2026-03-30 02:20:34'),
(111,'REG2024036','Keerthi Rao','keerthi.rao@acadms.edu','9876543236',4,2024,4,'Female','2026-03-30 02:20:34'),
(112,'REG2024037','Nikhil Sharma','nikhil.sharma@acadms.edu','9876543237',5,2024,4,'Male','2026-03-30 02:20:34'),
(113,'REG2024038','Pavithra S','pavithra.s@acadms.edu','9876543238',6,2024,4,'Female','2026-03-30 02:20:34'),
(114,'REG2024039','Suresh Babu','suresh.babu@acadms.edu','9876543239',2,2024,4,'Male','2026-03-30 02:20:34'),
(115,'REG2024040','Radhika Menon','radhika.menon@acadms.edu','9876543240',1,2024,4,'Female','2026-03-30 02:20:34'),
(116,'REG2024041','Kunal Verma','kunal.verma@acadms.edu','9876543241',3,2024,4,'Male','2026-03-30 02:20:34'),
(117,'REG2024042','Ananya Das','ananya.das@acadms.edu','9876543242',4,2024,4,'Female','2026-03-30 02:20:34'),
(118,'REG2024043','Gokul Nair','gokul.nair@acadms.edu','9876543243',5,2024,4,'Male','2026-03-30 02:20:34'),
(119,'REG2024044','Sonia Sharma','sonia.sharma@acadms.edu','9876543244',6,2024,4,'Female','2026-03-30 02:20:34'),
(120,'REG2024045','Varun Raj','varun.raj@acadms.edu','9876543245',1,2024,4,'Male','2026-03-30 02:20:34'),
(121,'REG2024046','Maya Krishnan','maya.krishnan@acadms.edu','9876543246',2,2024,4,'Female','2026-03-30 02:20:34'),
(122,'REG2024047','Ashwin Kumar','ashwin.kumar@acadms.edu','9876543247',3,2024,4,'Male','2026-03-30 02:20:34'),
(123,'REG2024048','Divakar R','divakar.r@acadms.edu','9876543248',4,2024,4,'Male','2026-03-30 02:20:34'),
(124,'REG2024049','Sneha Menon','sneha.menon@acadms.edu','9876543249',5,2024,4,'Female','2026-03-30 02:20:34'),
(125,'REG2024050','Pranav Iyer','pranav.iyer@acadms.edu','9876543250',6,2024,4,'Male','2026-03-30 02:20:34');

CREATE TABLE `student_accounts` (
  `sa_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `password` varchar(255) NOT NULL DEFAULT 'student123',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`sa_id`),
  UNIQUE KEY `student_id` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `student_accounts` (`student_id`,`password`) VALUES
(76,'student123'),(77,'student123'),(78,'student123'),(79,'student123'),(80,'student123'),
(81,'student123'),(82,'student123'),(83,'student123'),(84,'student123'),(85,'student123'),
(86,'student123'),(87,'student123'),(88,'student123'),(89,'student123'),(90,'student123'),
(91,'student123'),(92,'student123'),(93,'student123'),(94,'student123'),(95,'student123'),
(96,'student123'),(97,'student123'),(98,'student123'),(99,'student123'),(100,'student123'),
(101,'student123'),(102,'student123'),(103,'student123'),(104,'student123'),(105,'student123'),
(106,'student123'),(107,'student123'),(108,'student123'),(109,'student123'),(110,'student123'),
(111,'student123'),(112,'student123'),(113,'student123'),(114,'student123'),(115,'student123'),
(116,'student123'),(117,'student123'),(118,'student123'),(119,'student123'),(120,'student123'),
(121,'student123'),(122,'student123'),(123,'student123'),(124,'student123'),(125,'student123');

-- FIX: Students spread across all 6 courses
CREATE TABLE `registrations` (
  `reg_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`reg_id`),
  UNIQUE KEY `uq_student_course` (`student_id`,`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Course 1 (Data Structures): 25 students
INSERT INTO `registrations`(`student_id`,`course_id`) VALUES
(76,1),(77,1),(78,1),(79,1),(80,1),(81,1),(82,1),(83,1),(84,1),(85,1),
(86,1),(87,1),(88,1),(89,1),(90,1),(91,1),(92,1),(93,1),(94,1),(95,1),
(96,1),(97,1),(98,1),(99,1),(100,1);
-- Course 2 (DBMS): 20 students
INSERT INTO `registrations`(`student_id`,`course_id`) VALUES
(76,2),(77,2),(80,2),(82,2),(84,2),(86,2),(88,2),(90,2),(92,2),(94,2),
(96,2),(98,2),(100,2),(102,2),(104,2),(106,2),(108,2),(110,2),(112,2),(114,2);
-- Course 3 (Computer Networks): 18 students
INSERT INTO `registrations`(`student_id`,`course_id`) VALUES
(78,3),(79,3),(83,3),(85,3),(87,3),(89,3),(91,3),(93,3),(95,3),(97,3),
(99,3),(101,3),(103,3),(105,3),(107,3),(109,3),(111,3),(113,3);
-- Course 4 (Digital Electronics): 15 students
INSERT INTO `registrations`(`student_id`,`course_id`) VALUES
(79,4),(81,4),(83,4),(85,4),(87,4),(89,4),(91,4),(93,4),(95,4),(97,4),
(99,4),(101,4),(103,4),(105,4),(107,4);
-- Course 5 (Thermodynamics): 12 students
INSERT INTO `registrations`(`student_id`,`course_id`) VALUES
(86,5),(88,5),(90,5),(92,5),(94,5),(96,5),(98,5),(100,5),(102,5),(104,5),(106,5),(108,5);
-- Course 6 (Operating Systems): 16 students
INSERT INTO `registrations`(`student_id`,`course_id`) VALUES
(115,6),(116,6),(117,6),(118,6),(119,6),(120,6),(121,6),(122,6),(123,6),(124,6),
(125,6),(76,6),(77,6),(80,6),(84,6),(88,6);

-- FIX: Grades populated for ALL courses
CREATE TABLE `grades` (
  `grade_id` int(11) NOT NULL AUTO_INCREMENT,
  `reg_id` int(11) NOT NULL,
  `marks` int(11) NOT NULL,
  `grade_letter` varchar(3) NOT NULL,
  `grade_point` decimal(4,1) NOT NULL,
  `exam_date` date DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`grade_id`),
  UNIQUE KEY `reg_id` (`reg_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Course 1 grades: hand-crafted realistic marks
INSERT INTO `grades`(`reg_id`,`marks`,`grade_letter`,`grade_point`,`exam_date`,`remarks`)
SELECT r.reg_id,
  CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68
    WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62
    WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58
    WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71
    WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37
    WHEN 100 THEN 78 ELSE 65 END AS marks,
  CASE WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=90 THEN 'O' WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=80 THEN 'A+' WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=70 THEN 'A' WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=60 THEN 'B+' WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=50 THEN 'B' WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=40 THEN 'C' ELSE 'F' END,
  CASE WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=90 THEN 10.0 WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=80 THEN 9.0 WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=70 THEN 8.0 WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=60 THEN 7.0 WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=50 THEN 6.0 WHEN CASE s.student_id WHEN 76 THEN 88 WHEN 77 THEN 92 WHEN 78 THEN 75 WHEN 79 THEN 68 WHEN 80 THEN 85 WHEN 81 THEN 55 WHEN 82 THEN 79 WHEN 83 THEN 91 WHEN 84 THEN 62 WHEN 85 THEN 73 WHEN 86 THEN 45 WHEN 87 THEN 83 WHEN 88 THEN 95 WHEN 89 THEN 58 WHEN 90 THEN 77 WHEN 91 THEN 66 WHEN 92 THEN 48 WHEN 93 THEN 87 WHEN 94 THEN 71 WHEN 95 THEN 60 WHEN 96 THEN 53 WHEN 97 THEN 82 WHEN 98 THEN 90 WHEN 99 THEN 37 WHEN 100 THEN 78 ELSE 65 END >=40 THEN 5.0 ELSE 0.0 END,
  '2026-01-15','Data Structures Exam'
FROM registrations r JOIN students s ON r.student_id=s.student_id WHERE r.course_id=1;

-- Courses 2-6: use deterministic modulo formula for varied marks
INSERT INTO `grades`(`reg_id`,`marks`,`grade_letter`,`grade_point`,`exam_date`,`remarks`)
SELECT r.reg_id, 50+(s.student_id*7+13)%50 AS m,
  CASE WHEN 50+(s.student_id*7+13)%50>=90 THEN 'O' WHEN 50+(s.student_id*7+13)%50>=80 THEN 'A+' WHEN 50+(s.student_id*7+13)%50>=70 THEN 'A' WHEN 50+(s.student_id*7+13)%50>=60 THEN 'B+' WHEN 50+(s.student_id*7+13)%50>=50 THEN 'B' ELSE 'C' END,
  CASE WHEN 50+(s.student_id*7+13)%50>=90 THEN 10.0 WHEN 50+(s.student_id*7+13)%50>=80 THEN 9.0 WHEN 50+(s.student_id*7+13)%50>=70 THEN 8.0 WHEN 50+(s.student_id*7+13)%50>=60 THEN 7.0 WHEN 50+(s.student_id*7+13)%50>=50 THEN 6.0 ELSE 5.0 END,
  '2026-01-16','DBMS Exam'
FROM registrations r JOIN students s ON r.student_id=s.student_id WHERE r.course_id=2;

INSERT INTO `grades`(`reg_id`,`marks`,`grade_letter`,`grade_point`,`exam_date`,`remarks`)
SELECT r.reg_id, 42+(s.student_id*11+7)%58 AS m,
  CASE WHEN 42+(s.student_id*11+7)%58>=90 THEN 'O' WHEN 42+(s.student_id*11+7)%58>=80 THEN 'A+' WHEN 42+(s.student_id*11+7)%58>=70 THEN 'A' WHEN 42+(s.student_id*11+7)%58>=60 THEN 'B+' WHEN 42+(s.student_id*11+7)%58>=50 THEN 'B' WHEN 42+(s.student_id*11+7)%58>=40 THEN 'C' ELSE 'F' END,
  CASE WHEN 42+(s.student_id*11+7)%58>=90 THEN 10.0 WHEN 42+(s.student_id*11+7)%58>=80 THEN 9.0 WHEN 42+(s.student_id*11+7)%58>=70 THEN 8.0 WHEN 42+(s.student_id*11+7)%58>=60 THEN 7.0 WHEN 42+(s.student_id*11+7)%58>=50 THEN 6.0 WHEN 42+(s.student_id*11+7)%58>=40 THEN 5.0 ELSE 0.0 END,
  '2026-01-17','Computer Networks Exam'
FROM registrations r JOIN students s ON r.student_id=s.student_id WHERE r.course_id=3;

INSERT INTO `grades`(`reg_id`,`marks`,`grade_letter`,`grade_point`,`exam_date`,`remarks`)
SELECT r.reg_id, 45+(s.student_id*13+3)%55 AS m,
  CASE WHEN 45+(s.student_id*13+3)%55>=90 THEN 'O' WHEN 45+(s.student_id*13+3)%55>=80 THEN 'A+' WHEN 45+(s.student_id*13+3)%55>=70 THEN 'A' WHEN 45+(s.student_id*13+3)%55>=60 THEN 'B+' WHEN 45+(s.student_id*13+3)%55>=50 THEN 'B' WHEN 45+(s.student_id*13+3)%55>=40 THEN 'C' ELSE 'F' END,
  CASE WHEN 45+(s.student_id*13+3)%55>=90 THEN 10.0 WHEN 45+(s.student_id*13+3)%55>=80 THEN 9.0 WHEN 45+(s.student_id*13+3)%55>=70 THEN 8.0 WHEN 45+(s.student_id*13+3)%55>=60 THEN 7.0 WHEN 45+(s.student_id*13+3)%55>=50 THEN 6.0 WHEN 45+(s.student_id*13+3)%55>=40 THEN 5.0 ELSE 0.0 END,
  '2026-01-18','Digital Electronics Exam'
FROM registrations r JOIN students s ON r.student_id=s.student_id WHERE r.course_id=4;

INSERT INTO `grades`(`reg_id`,`marks`,`grade_letter`,`grade_point`,`exam_date`,`remarks`)
SELECT r.reg_id, 55+(s.student_id*9+17)%45 AS m,
  CASE WHEN 55+(s.student_id*9+17)%45>=90 THEN 'O' WHEN 55+(s.student_id*9+17)%45>=80 THEN 'A+' WHEN 55+(s.student_id*9+17)%45>=70 THEN 'A' WHEN 55+(s.student_id*9+17)%45>=60 THEN 'B+' WHEN 55+(s.student_id*9+17)%45>=50 THEN 'B' ELSE 'C' END,
  CASE WHEN 55+(s.student_id*9+17)%45>=90 THEN 10.0 WHEN 55+(s.student_id*9+17)%45>=80 THEN 9.0 WHEN 55+(s.student_id*9+17)%45>=70 THEN 8.0 WHEN 55+(s.student_id*9+17)%45>=60 THEN 7.0 WHEN 55+(s.student_id*9+17)%45>=50 THEN 6.0 ELSE 5.0 END,
  '2026-01-19','Thermodynamics Exam'
FROM registrations r JOIN students s ON r.student_id=s.student_id WHERE r.course_id=5;

INSERT INTO `grades`(`reg_id`,`marks`,`grade_letter`,`grade_point`,`exam_date`,`remarks`)
SELECT r.reg_id, 60+(s.student_id*6+11)%40 AS m,
  CASE WHEN 60+(s.student_id*6+11)%40>=90 THEN 'O' WHEN 60+(s.student_id*6+11)%40>=80 THEN 'A+' WHEN 60+(s.student_id*6+11)%40>=70 THEN 'A' WHEN 60+(s.student_id*6+11)%40>=60 THEN 'B+' ELSE 'B' END,
  CASE WHEN 60+(s.student_id*6+11)%40>=90 THEN 10.0 WHEN 60+(s.student_id*6+11)%40>=80 THEN 9.0 WHEN 60+(s.student_id*6+11)%40>=70 THEN 8.0 WHEN 60+(s.student_id*6+11)%40>=60 THEN 7.0 ELSE 6.0 END,
  '2026-01-20','Operating Systems Exam'
FROM registrations r JOIN students s ON r.student_id=s.student_id WHERE r.course_id=6;

-- Attendance (multi-date multi-course)
CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `att_date` date NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Present',
  PRIMARY KEY (`attendance_id`),
  UNIQUE KEY `uq_att` (`student_id`,`course_id`,`att_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,1,'2026-01-10',IF(r.student_id%8=0,'Absent','Present') FROM registrations r WHERE r.course_id=1;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,1,'2026-01-17',IF(r.student_id%6=0,'Absent','Present') FROM registrations r WHERE r.course_id=1;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,1,'2026-03-30',IF(r.student_id%10=0,'Absent','Present') FROM registrations r WHERE r.course_id=1;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,2,'2026-01-11',IF(r.student_id%7=0,'Absent','Present') FROM registrations r WHERE r.course_id=2;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,2,'2026-01-18',IF(r.student_id%5=0,'Absent','Present') FROM registrations r WHERE r.course_id=2;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,3,'2026-01-12',IF(r.student_id%9=0,'Absent','Present') FROM registrations r WHERE r.course_id=3;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,3,'2026-01-19',IF(r.student_id%4=0,'Absent','Present') FROM registrations r WHERE r.course_id=3;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,4,'2026-01-13','Present' FROM registrations r WHERE r.course_id=4;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,5,'2026-01-14',IF(r.student_id%6=0,'Absent','Present') FROM registrations r WHERE r.course_id=5;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,6,'2026-01-15','Present' FROM registrations r WHERE r.course_id=6;
INSERT INTO `attendance`(`student_id`,`course_id`,`att_date`,`status`) SELECT r.student_id,6,'2026-03-30',IF(r.student_id%5=0,'Absent','Present') FROM registrations r WHERE r.course_id=6;

CREATE TABLE `audit_log` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `audit_log` VALUES
(1,1,'Admin logged in','users',1,'2026-03-30 02:03:08'),
(2,1,'Added student: Aarav Nair','students',76,'2026-03-30 02:03:08'),
(3,1,'Recorded grades for REG2024001','grades',1,'2026-03-30 02:03:08'),
(4,1,'Admin logged in','users',1,'2026-03-30 02:03:52'),
(5,1,'Admin logged in','users',1,'2026-03-30 04:30:27'),
(6,1,'Bulk grades inserted for all 6 courses','grades',NULL,'2026-03-30 08:00:00'),
(7,2,'Faculty logged in','faculty',2,'2026-03-30 08:01:00'),
(8,2,'Faculty marked attendance for course 1','attendance',NULL,'2026-03-30 08:05:00'),
(9,1,'Multi-course registrations created','registrations',NULL,'2026-03-30 08:10:00');

-- Foreign Keys
ALTER TABLE `faculty` ADD CONSTRAINT `fk_fac_dept` FOREIGN KEY (`dept_id`) REFERENCES `departments`(`dept_id`) ON DELETE SET NULL;
ALTER TABLE `faculty_courses` ADD CONSTRAINT `fk_fc_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty`(`faculty_id`) ON DELETE CASCADE, ADD CONSTRAINT `fk_fc_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE;
ALTER TABLE `students` ADD CONSTRAINT `fk_student_dept` FOREIGN KEY (`dept_id`) REFERENCES `departments`(`dept_id`) ON DELETE SET NULL;
ALTER TABLE `student_accounts` ADD CONSTRAINT `fk_sa_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`student_id`) ON DELETE CASCADE;
ALTER TABLE `registrations` ADD CONSTRAINT `fk_reg_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`student_id`) ON DELETE CASCADE, ADD CONSTRAINT `fk_reg_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE;
ALTER TABLE `grades` ADD CONSTRAINT `fk_grade_reg` FOREIGN KEY (`reg_id`) REFERENCES `registrations`(`reg_id`) ON DELETE CASCADE;
ALTER TABLE `attendance` ADD CONSTRAINT `fk_att_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`student_id`) ON DELETE CASCADE, ADD CONSTRAINT `fk_att_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE;

COMMIT;
