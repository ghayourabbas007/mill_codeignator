-- Adminer 4.8.0 MySQL 5.5.5-10.4.17-MariaDB dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

DROP TABLE IF EXISTS `admin_user`;
CREATE TABLE `admin_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email_address` varchar(250) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `login_pass` varchar(60) NOT NULL,
  `user_type` enum('admin','visitor') NOT NULL,
  `account_status` enum('Enable','Disabled') NOT NULL DEFAULT 'Enable',
  `add_date` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `admin_user` (`id`, `type_id`, `full_name`, `user_name`, `email_address`, `contact_no`, `login_pass`, `user_type`, `account_status`, `add_date`) VALUES
(1,	3,	'Admin User',	'admin',	'admin@gmail.com',	'0123456789',	'a66abb5684c45962d887564f08346e8d',	'admin',	'Enable',	'2021-02-20 12:25:36');

DROP TABLE IF EXISTS `bags_weight_tbl`;
CREATE TABLE `bags_weight_tbl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bags_weight` int(11) NOT NULL,
  `category_id` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `bags_weight_tbl` (`id`, `bags_weight`, `category_id`) VALUES
(61,	20,	0),
(63,	40,	0),
(64,	80,	0),
(66,	49,	0),
(67,	85,	0),
(68,	100,	0);

DROP TABLE IF EXISTS `banks_section`;
CREATE TABLE `banks_section` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(250) NOT NULL,
  `account_no` varchar(250) NOT NULL,
  `branch_address` varchar(250) NOT NULL,
  `contact_no` varchar(25) NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `banks_section` (`id`, `full_name`, `account_no`, `branch_address`, `contact_no`, `add_date`) VALUES
(1,	'UBL',	'',	'Multan',	'',	'2020-03-06 17:04:38'),
(2,	'HBL',	'',	'Multan',	'',	'2020-03-06 17:12:46'),
(3,	'MCB',	'',	'Charsadda',	'',	'2020-03-06 17:12:54'),
(4,	'Allied Bank Ltd',	'',	'Multan',	'',	'2020-03-06 17:13:04'),
(5,	'HBL',	'',	'Multan',	'',	'2020-03-11 12:39:00');

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `category_code` varchar(30) NOT NULL,
  `sort_field` tinyint(3) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `categories` (`id`, `category_name`, `category_code`, `sort_field`) VALUES
(24,	'Kajor',	'01',	0),
(25,	'Fine Atta',	'2',	0),
(26,	'Chokar',	'3',	0),
(27,	'Govt. Atta',	'4',	0),
(28,	'Refrection',	'12',	0);

DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_code` varchar(20) NOT NULL,
  `full_name` varchar(250) NOT NULL,
  `email_address` varchar(250) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `date_of_birth` date NOT NULL,
  `province` varchar(30) NOT NULL,
  `city_name` varchar(30) NOT NULL,
  `resident_address` varchar(200) NOT NULL,
  `notes_message` text NOT NULL,
  `previous_balance` int(11) NOT NULL DEFAULT 0,
  `prev_order_date` date NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `customers` (`id`, `customer_code`, `full_name`, `email_address`, `contact_no`, `gender`, `date_of_birth`, `province`, `city_name`, `resident_address`, `notes_message`, `previous_balance`, `prev_order_date`, `add_date`) VALUES
(134,	'CS-2020386',	'Haji Burhan Ali ',	'sayarfcc@gmail.com',	'091-2043344,03339365',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'PESHAWAR',	'Landi Sarak Peshawar',	'',	464204,	'2020-10-18',	'2020-10-17 09:45:00'),
(135,	'CS-2020520',	'Haji Munsif Ali ',	'Mumsif@gmail.com',	'091-5339024,03369986',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Peshawar',	'Sardaryab Charsadda',	'',	1386102,	'2020-10-18',	'2020-10-17 09:53:35'),
(136,	'CS-2020521',	'Shakeel Pakwala',	'shakeel@gmail.com',	'03049655688',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'',	'Charsadda',	'',	30720,	'2020-10-18',	'2020-10-17 13:35:02'),
(137,	'CS-2020522',	'Abdullah Shakh no 6',	'abc@gmail.com',	'03003165021',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Shakh No 6',	'',	1503915,	'2020-10-22',	'2020-10-18 11:15:34'),
(138,	'CS-2020523',	'Iran Shah',	'iran@gmail.com',	'031505267722',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'serdheri',	'',	18905,	'2020-10-18',	'2020-10-18 11:20:15'),
(142,	'CS-2020527',	'Izat Khan',	'Izat@gmail.com',	'03134450052, 0916611',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Umerzai',	'',	16577425,	'2020-10-18',	'2020-10-18 11:54:58'),
(140,	'CS-2020524',	'Hazrat Ali',	'hazrat@gmail.com',	'03149087123',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'charsadda',	'',	1795,	'2020-10-18',	'2020-10-18 11:21:02'),
(141,	'CS-2020526',	'Nasar Khan',	'nasar@gmail.com',	'03159018038',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Shiekh Kali',	'',	82330,	'2020-10-18',	'2020-10-18 11:42:30'),
(143,	'CS-2020528',	'Ahmad Gul',	'Ahmad@gmail.com',	'',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'',	'',	'',	1330,	'2020-10-18',	'2020-10-18 11:55:53'),
(144,	'CS-2020529',	'Muhammad Zada',	'zada@gmail.com',	'',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Agra',	'',	4950,	'2020-10-18',	'2020-10-18 11:57:31'),
(145,	'CS-2020530',	'Niaz Gul',	'Niaz@gmail.com',	'03139269742',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Land Mark school',	'',	11020,	'2020-10-18',	'2020-10-18 11:58:42'),
(146,	'CS-2020531',	'Ali Haider',	'Alihaider@gmail.com',	'03013103480',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Nawagi',	'Nawagi Mohmand',	'',	78737,	'2020-10-18',	'2020-10-18 12:00:36'),
(147,	'CS-2020532',	'Sadiq Corporation Buner  ',	'sadiq@gmail.com',	'03329692216',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Buner',	'Suwary Buner',	'',	911040,	'2020-10-18',	'2020-10-18 12:02:17'),
(148,	'CS-2020533',	'Khanzada',	'khanzad@gmail.com',	'03109766237',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Jala jela',	'',	1200,	'2020-10-18',	'2020-10-18 12:09:06'),
(149,	'CS-2020534',	'Niaz Ali',	'Niazali@gmail.com',	'03469143230',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'charsadda',	'Utmanzai',	'',	126185,	'2020-10-18',	'2020-10-18 12:28:39'),
(150,	'CS-2020535',	'Shabeer jan',	'Shabeerjan@gmail.com',	'03439811707',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Shabaqadar',	'Shabaqadar',	'',	30000,	'2020-10-18',	'2020-10-18 12:30:10'),
(151,	'CS-2020536',	'Attiq Khan',	'attiq@gmail.com',	'03135685806',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'',	'',	'',	5755,	'2020-10-18',	'2020-10-18 12:31:20'),
(152,	'CS-2020537',	'Zarwali jamrud',	'zarwali@gmail.com',	'03339129550',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Jamrud',	'',	'',	3033,	'2020-10-18',	'2020-10-18 12:32:38'),
(153,	'CS-2020538',	'Imtiaz Ali',	'Imtiaz@gmail.com',	'03115472009, 0315913',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Rajjar Bazar',	'',	337580,	'2020-10-18',	'2020-10-18 12:34:57'),
(154,	'CS-2020539',	'Tahir Khan',	'tahir@gmail.com',	'03139837590',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Peshawar',	'Bahshi pul',	'',	55265,	'2020-10-18',	'2020-10-18 12:36:04'),
(155,	'CS-2020540',	'Jamshid Khan',	'Jamshid@gmail.com',	'03216671875,03006671',	'Male',	'0000-00-00',	'Punjab',	'Faisal abad',	'',	'',	341940,	'2020-10-18',	'2020-10-18 14:38:41'),
(156,	'CS-2020541',	'Abdullah Shah',	'Abdullah@gmail.com',	'03149966549',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'chuty pul',	'',	145710,	'2020-10-18',	'2020-10-18 14:39:52'),
(157,	'CS-2020542',	'Hameed Ullah',	'Hameed@gmail.com',	'03012035703,03039491',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Shabaqadar',	'Haji Zai',	'',	4523,	'2020-10-18',	'2020-10-18 14:56:50'),
(158,	'CS-2020543',	'Ajmal Khan',	'Ajmal@gmail.com',	'03130960960',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Chuty Pul',	'',	169525,	'2020-10-18',	'2020-10-18 15:01:21'),
(203,	'CS-2020588',	'Iftikhar and Co',	'iftikhar1@gmail.com',	'0916512307',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Charsadda',	'',	0,	'2020-12-10',	'2020-10-24 09:56:15'),
(160,	'CS-2020545',	'Haji Dilbar ',	'Dilbar@gmial.com',	'03335805957,03061695',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Shabqadar',	'Bazar',	'',	260910,	'2020-10-19',	'2020-10-19 13:58:42'),
(161,	'CS-2020546',	'Rahim Corporetion ',	'Rahim@gmial.com',	'0946814020,034594592',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Mingora Swat',	'Mingora Bazar Swat',	'',	29500,	'2020-10-19',	'2020-10-19 14:02:32'),
(162,	'CS-2020547',	'Waqas Khan',	'Waqas@gmial.com',	'03013021507',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Choti Pul',	'choipul',	'',	5415,	'2020-10-19',	'2020-10-19 14:57:03'),
(163,	'CS-2020548',	'Reedar Gul',	'Reedar@gmail.com',	'091-6950328,03159930',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Utmanzai Bazar ',	'Utmanzai Bazar Charsadda',	'',	8455,	'2020-10-20',	'2020-10-20 12:35:41'),
(164,	'CS-2020549',	'Mian Khalil ',	'Khalil@gmail.com',	'091-6281408,03005876',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Shabqadar Bazar',	'Shabqadar Charsadda',	'',	123826,	'2020-10-20',	'2020-10-20 12:37:21'),
(165,	'CS-2020550',	'Wali Khan ',	'Wali@gmail.com',	'03159487271',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Choti Pull Charsadda',	'',	32830,	'2020-10-20',	'2020-10-20 12:38:38'),
(166,	'CS-2020551',	'Basit Ali',	'Basit@gmail.com',	'03127171275',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Agra',	'',	48975,	'2020-10-20',	'2020-10-20 12:39:27'),
(167,	'CS-2020552',	'Mohsin Shah',	'Mohsin@gmail.com',	'03459420058',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Shabqadar Matta Mughal Khalil',	'',	21060,	'2020-08-10',	'2020-10-20 12:41:54'),
(168,	'CS-2020553',	'Jan Alam',	'Janalam@gmail.com',	'03009016422',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Agra',	'',	52255,	'2020-08-10',	'2020-10-20 12:42:44'),
(169,	'CS-2020554',	'Abid Shabqadar',	'Abid@gmail.com',	'03444212692',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'shabaqadar Katozai Road',	'',	147318,	'2020-08-10',	'2020-10-20 12:43:55'),
(170,	'CS-2020555',	'Hayat khan',	'Hayat@gmail.com',	'03005967737',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Agra',	'',	6000,	'2020-08-10',	'2020-10-20 12:56:48'),
(171,	'CS-2020556',	'Haider',	'Haisershab@gmail.com',	'03337386199',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Shabaqadar',	'Shabaqadar',	'',	43858,	'2020-10-20',	'2020-10-20 12:58:13'),
(172,	'CS-2020557',	'Waqar Sukar',	'Waqar@gmail.com',	'03005835250',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Sukar ',	'',	21240,	'2020-08-10',	'2020-10-20 12:59:28'),
(173,	'CS-2020558',	'Aziz Ullah',	'AzizUllah@gmail.com',	'03039050133',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Nawagai',	'Nawagai Bajawar',	'',	736575,	'2020-10-20',	'2020-10-20 13:00:46'),
(174,	'CS-2020559',	'Faheem Khan',	'Fahim@gmail.com',	'03430510147',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Shabaqadar ',	'Sarikh',	'',	386437,	'2020-10-20',	'2020-10-20 13:02:07'),
(175,	'CS-2020560',	'Shehreyar Tarnab',	'shahreyar@gmail.com',	'03119411160',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Tarnab Adda charsadda',	'',	94350,	'2020-10-20',	'2020-10-20 13:04:16'),
(176,	'CS-2020561',	'Jamal Khan',	'Jamal@gmail.com',	'03039014114,03469862',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Peshawar',	'Landi Sarak Peshawar',	'',	10722,	'2020-10-20',	'2020-10-20 13:06:50'),
(177,	'CS-2020562',	'Haji Ihsan Ullah',	'Ihsan@gmail.com',	'',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charssadda',	'Charsadda',	'',	11835,	'2020-10-20',	'2020-10-20 13:08:03'),
(178,	'CS-2020563',	'Ishaq Karim Corporation Swat',	'Ishaq@gmail.com',	'03469488792,03452719',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Swat',	'Swat',	'',	893325,	'2020-10-20',	'2020-10-20 13:11:46'),
(179,	'CS-2020564',	'Ashfaq Tarnab',	'ishfaq@gmail.com',	'03149109091',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Tarnab',	'',	7770,	'2020-10-20',	'2020-10-20 13:13:34'),
(180,	'CS-2020565',	'Rehan Gul',	'Rehan@gmail.com',	'03008599480',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Sherpio ',	'',	11355,	'2020-10-20',	'2020-10-20 13:16:40'),
(181,	'CS-2020566',	'Imran Landi Kotal',	'Imran@gmail.com',	'03065985080',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Landi kotal',	'',	'',	38350,	'2020-10-22',	'2020-10-22 12:19:36'),
(182,	'CS-2020567',	'Ghafar Ali',	'Ghafar@gmail.com',	'03445000048',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Kalyas',	'',	64500,	'2020-10-22',	'2020-10-22 12:20:21'),
(183,	'CS-2020568',	'Garan Nisata',	'Garan@gmail.com',	'03160947102',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Nisata',	'',	154103,	'2020-10-22',	'2020-10-22 12:21:20'),
(184,	'CS-2020569',	'Haji Mehmood Jan',	'Mehmmod@gmail.com',	'03044000685, 0300951',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Bajawar',	'Bajawar Inayat kali',	'',	5000,	'2020-10-22',	'2020-10-22 12:23:09'),
(185,	'CS-2020570',	'Haji Mushtaq',	'Mushtaq@gmail.com',	'03009023160',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Kamangra Mills',	'',	'',	11000,	'2020-10-22',	'2020-10-22 12:24:10'),
(186,	'CS-2020571',	'Hilal khan',	'Hilal@gmail.com',	'03108346963',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Chuti pul',	'',	833767,	'2020-10-22',	'2020-10-22 12:25:11'),
(187,	'CS-2020572',	'iftikhar Kalyas',	'Ifti@gmail.com',	'03139151045',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Kalyas',	'',	41600,	'2020-10-22',	'2020-10-22 12:26:32'),
(188,	'CS-2020573',	'Abdul Qari',	'qari@gmail.com',	'03169074925',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Charsadda',	'Agra',	'',	23600,	'2020-10-22',	'2020-10-22 12:27:55'),
(189,	'CS-2020574',	'Sadiq Dulat pura',	'Sadiq@gmail.com',	'03109744509',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'',	'Dulat Pura',	'',	10000,	'2020-10-22',	'2020-10-22 12:32:05'),
(190,	'CS-2020575',	'Hussian Shah',	'Shahkhalid@gmail.com',	'03429351510',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Matta',	'Matta',	'',	11160,	'2020-10-22',	'2020-10-22 12:33:14'),
(191,	'CS-2020576',	'Sadiq Bajaqar',	'Sadeeq@gmail.com',	'03018980225,03009868',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Bajawar',	'Bajawar',	'',	409166,	'2020-10-22',	'2020-10-22 12:34:44'),
(192,	'CS-2020577',	'Haji Sultan Zeb',	'sultan@gmail.com',	'03038452845',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Nawagai',	'Nawagai',	'',	22870,	'2020-10-22',	'2020-10-22 12:37:09'),
(193,	'CS-2020578',	'Amjid Pashat',	'Amjid@gmail.com',	'03015256756',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Bajawar',	'Bajawar',	'',	460640,	'2020-10-22',	'2020-10-22 12:38:28'),
(194,	'CS-2020579',	'Kifayat Khan',	'Kifayat@gmail.com',	'03002856643,03463595',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Bajawar',	'Bajawar',	'',	680151,	'2020-10-22',	'2020-10-22 12:58:56'),
(195,	'CS-2020580',	'Tahir Bajawar',	'Tahirbajwar@gmail.com',	'03009040686,03059187',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Bajawar',	'Bajawar',	'',	44770,	'2020-10-22',	'2020-10-22 13:00:34'),
(196,	'CS-2020581',	'Kaleem Jan',	'Kaleem@gmail.com',	'',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'',	'',	'C/o Babar Ali Khan',	5840,	'2020-10-22',	'2020-10-22 13:03:19'),
(197,	'CS-2020582',	'Mian Ghulam Said',	'ghulam@gmail.com',	'03005830146',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'',	'',	'',	16000,	'2020-10-22',	'2020-10-22 13:04:22'),
(198,	'CS-2020583',	'Haji Faraz ',	'faraz@gmail.com',	'03459111282',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Galani',	'Galani Mohmand',	'',	333530,	'2020-10-22',	'2020-10-22 13:07:18'),
(199,	'CS-2020584',	'Nowsher khan ',	'Nowsher@gmail.com',	'03085710059',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Mardan',	'Mardan',	'',	81300,	'2020-10-22',	'2020-10-22 13:09:09'),
(200,	'CS-2020585',	'Haji Lal Muhammad',	'LalMuhammad@gmail.com',	'03003956669,03025565',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Landi kotal',	'Landi Kotal',	'',	901885,	'2020-10-22',	'2020-10-22 13:10:46'),
(201,	'CS-2020586',	'Haji Madar Khan',	'Madar@gmail.com',	'03075655881',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Bajawar',	'Bajawar',	'',	4671440,	'2020-10-22',	'2020-10-22 13:13:50'),
(202,	'CS-2020587',	'Zia Ullah',	'zia@gmail.com',	'03102990564',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Sardheri Carsadda',	'Sardheri',	'',	9030,	'2020-10-22',	'2020-10-22 13:15:09'),
(204,	'CS-2020589',	'khalid Bajawar',	'khalid1@gmail.com',	'03039428650',	'Male',	'0000-00-00',	'Khyber Pakhtunkhwa',	'Bajawar',	'Bajawar',	'',	19545,	'2020-10-24',	'2020-10-24 10:02:58'),
(207,	'CS-2021592',	'New',	'babaralikhan801@gmail.com',	'03149040600',	'Male',	'0000-00-00',	'Punjab',	'Charsadda`',	'Sardaryab',	'',	0,	'1970-01-01',	'2021-02-14 08:14:14'),
(206,	'CS-2020591',	'test',	'babaralikhan801@gmail.com',	'03039428650',	'Male',	'0000-00-00',	'Punjab',	'Charsadda`',	'Sardaryab',	'',	0,	'2020-12-12',	'2020-12-05 15:46:05'),
(208,	'CS-2021593',	'Demo Test Customer',	'demotest@gamil.com',	'123665589',	'Male',	'0000-00-00',	'Punjab',	'ISB',	'',	'',	0,	'2021-02-20',	'2021-02-20 17:05:44');

DROP TABLE IF EXISTS `customer_khata`;
CREATE TABLE `customer_khata` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT 0,
  `customer_id` int(11) NOT NULL,
  `bank_id` int(11) NOT NULL DEFAULT 0,
  `order_amount` double NOT NULL,
  `received_amount` double NOT NULL,
  `remaining_amount` double NOT NULL,
  `remaining_received` double NOT NULL,
  `received_mode` enum('RC','VB','VC') NOT NULL DEFAULT 'RC',
  `cheque_no` varchar(40) NOT NULL DEFAULT '0',
  `transaction_comments` text NOT NULL,
  `received_date` date NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  `return_amount` double DEFAULT 0,
  `amount_type` enum('REC','RET') DEFAULT 'REC',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `customer_khata` (`id`, `order_id`, `customer_id`, `bank_id`, `order_amount`, `received_amount`, `remaining_amount`, `remaining_received`, `received_mode`, `cheque_no`, `transaction_comments`, `received_date`, `add_date`, `return_amount`, `amount_type`) VALUES
(49,	0,	159,	0,	0,	5000,	0,	0,	'RC',	'',	'Cash Payment',	'2020-10-19',	'2020-10-19 12:00:31',	NULL,	NULL),
(50,	0,	159,	0,	0,	50000,	0,	0,	'RC',	'',	'',	'2020-10-19',	'2020-10-19 12:05:13',	NULL,	NULL),
(51,	260,	205,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-11-03',	'2020-11-03 10:36:28',	0,	'REC'),
(52,	0,	205,	0,	0,	500,	0,	0,	'RC',	'',	'',	'2020-11-03',	'2020-11-03 10:36:36',	0,	'REC'),
(53,	0,	205,	0,	0,	0,	0,	0,	'RC',	'',	'',	'2020-11-03',	'2020-11-03 11:52:18',	150,	'RET'),
(54,	260,	205,	0,	0,	10000,	0,	0,	'RC',	'',	'',	'2020-11-17',	'2020-11-17 22:17:24',	0,	'REC'),
(55,	262,	205,	0,	0,	6090,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-11-18',	'2020-11-18 12:53:35',	0,	'REC'),
(56,	261,	205,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-11-17',	'2020-11-18 13:06:45',	0,	'REC'),
(57,	262,	205,	0,	0,	16590,	0,	0,	'RC',	'',	'',	'2020-11-18',	'2020-11-18 15:12:43',	0,	'REC'),
(58,	0,	205,	0,	0,	0,	0,	0,	'RC',	'',	'',	'2020-11-29',	'2020-11-29 08:20:13',	15000,	'RET'),
(59,	0,	205,	0,	0,	16590,	0,	0,	'RC',	'',	'',	'2020-11-29',	'2020-11-29 08:24:55',	0,	'REC'),
(60,	0,	205,	0,	0,	50000,	0,	0,	'RC',	'',	'Cash',	'2020-12-01',	'2020-12-01 13:35:29',	0,	'REC'),
(61,	0,	205,	0,	0,	0,	0,	0,	'RC',	'',	'',	'2020-12-01',	'2020-12-01 13:36:01',	50000,	'RET'),
(62,	0,	205,	0,	0,	18000,	0,	0,	'RC',	'',	'',	'2020-12-01',	'2020-12-01 13:39:08',	0,	'REC'),
(63,	0,	205,	0,	0,	0,	0,	0,	'RC',	'',	'',	'2020-12-01',	'2020-12-01 13:39:28',	50000,	'RET'),
(64,	264,	205,	0,	0,	67532,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-12-01',	'2020-12-01 13:40:36',	0,	'REC'),
(65,	263,	205,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-11-29',	'2020-12-02 12:12:38',	0,	'REC'),
(66,	265,	206,	0,	0,	40000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-12-05',	'2020-12-05 15:47:38',	0,	'REC'),
(67,	266,	206,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-12-09',	'2020-12-09 09:19:31',	0,	'REC'),
(68,	0,	206,	0,	0,	85600,	0,	0,	'RC',	'',	'',	'2020-12-09',	'2020-12-09 09:34:37',	0,	'REC'),
(69,	267,	206,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2020-12-13',	'2020-12-13 10:10:47',	0,	'REC'),
(70,	268,	206,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-01-25',	'2021-01-25 08:53:08',	0,	'REC'),
(71,	270,	206,	0,	0,	45000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-01-25',	'2021-01-25 08:57:13',	0,	'REC'),
(72,	0,	206,	0,	0,	150000,	0,	0,	'RC',	'',	'',	'2021-02-01',	'2021-02-01 08:25:06',	0,	'REC'),
(73,	271,	207,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-02-14',	'2021-02-14 08:14:54',	0,	'REC'),
(74,	272,	207,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-02-14',	'2021-02-14 08:18:01',	0,	'REC'),
(75,	278,	208,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-02-20',	'2021-02-20 17:18:03',	0,	'REC'),
(76,	280,	208,	0,	0,	25000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-02-20',	'2021-02-20 17:19:10',	0,	'REC'),
(77,	281,	208,	0,	0,	45000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-02-20',	'2021-02-20 17:19:42',	0,	'REC'),
(78,	0,	208,	0,	0,	0,	0,	0,	'RC',	'',	'Cash amount has return',	'2021-02-20',	'2021-02-20 21:28:02',	12000,	'RET'),
(79,	0,	208,	0,	0,	6500,	0,	0,	'RC',	'',	'',	'2021-02-22',	'2021-02-22 09:57:22',	0,	'REC'),
(80,	0,	208,	0,	0,	0,	0,	0,	'RC',	'',	'',	'2021-02-22',	'2021-02-22 10:11:23',	3500,	'RET'),
(82,	283,	208,	0,	0,	55000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-03-07',	'2021-03-07 11:36:26',	0,	'REC'),
(83,	273,	207,	0,	0,	200000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-02-14',	'2021-03-07 12:17:47',	0,	'REC'),
(84,	284,	208,	0,	0,	95000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-03-07',	'2021-03-07 17:10:11',	0,	'REC'),
(85,	285,	208,	0,	0,	98000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-03-07',	'2021-03-07 17:19:08',	0,	'REC'),
(86,	286,	208,	0,	0,	57000,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-04-06',	'2021-04-06 23:05:45',	0,	'REC'),
(87,	0,	208,	0,	0,	75000,	0,	0,	'RC',	'',	'Cash amount received',	'2021-04-06',	'2021-04-06 23:06:42',	0,	'REC'),
(88,	0,	208,	0,	0,	0,	0,	0,	'RC',	'',	'Cash amount is return',	'2021-04-06',	'2021-04-06 23:07:06',	15000,	'RET'),
(89,	287,	208,	0,	0,	6940,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-04-21',	'2021-04-21 23:03:14',	0,	'REC'),
(90,	288,	208,	0,	0,	0,	0,	0,	'RC',	'0',	'Khata added during new order',	'2021-05-02',	'2021-05-02 15:28:07',	0,	'REC');

DROP TABLE IF EXISTS `daily_expenses`;
CREATE TABLE `daily_expenses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `expnese_month` varchar(20) NOT NULL,
  `exp_add_date` date NOT NULL,
  `total_expense` double NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `daily_expenses_detail`;
CREATE TABLE `daily_expenses_detail` (
  `expense_id` int(11) NOT NULL,
  `expense_detail` varchar(350) NOT NULL,
  `total_amount` double NOT NULL,
  `paid_date` varchar(20) NOT NULL,
  `expense_comments` varchar(400) NOT NULL,
  `add_date` date NOT NULL,
  KEY `expense_id` (`expense_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `daily_production`;
CREATE TABLE `daily_production` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `row_id` int(11) NOT NULL,
  `process_time` varchar(20) NOT NULL,
  `wheat_weight` double NOT NULL,
  `flour_item` double NOT NULL,
  `super_item` double NOT NULL,
  `fine_item` double NOT NULL,
  `suji_item` double NOT NULL,
  `meda_item` double NOT NULL,
  `time_status` char(3) NOT NULL,
  `date_id` int(11) NOT NULL,
  `add_date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `time_id` (`row_id`),
  KEY `date_id` (`date_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `employees_record`;
CREATE TABLE `employees_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `designation_id` int(11) NOT NULL,
  `qualification_id` int(11) NOT NULL,
  `full_name` varchar(250) NOT NULL,
  `email_address` varchar(250) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `date_of_birth` date NOT NULL,
  `joining_date` date NOT NULL,
  `years_of_exp` varchar(10) NOT NULL,
  `province` varchar(30) NOT NULL,
  `city_name` varchar(30) NOT NULL,
  `permanent_address` varchar(200) DEFAULT NULL,
  `profile_detail` text NOT NULL,
  `basic_pay` double NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `qualification_id` (`qualification_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `employee_salaries`;
CREATE TABLE `employee_salaries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `designation_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `basic_salary` double DEFAULT NULL,
  `over_time` double DEFAULT NULL,
  `bonus` double DEFAULT NULL,
  `allowences` double DEFAULT NULL,
  `fine_amount` double DEFAULT NULL,
  `deduction_amount` double DEFAULT NULL,
  `net_salary` double DEFAULT NULL,
  `paid_status` enum('YES','NO') DEFAULT 'NO',
  `salary_month` varchar(40) DEFAULT NULL,
  `paid_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `emp_designation`;
CREATE TABLE `emp_designation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `designation_title` varchar(120) NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `emp_designation` (`id`, `designation_title`, `add_date`) VALUES
(3,	'Administration',	'2017-12-31 19:07:21'),
(4,	'Manager',	'2017-12-31 19:07:26'),
(5,	'Assistant Manager',	'2017-12-31 19:07:31'),
(6,	'Supervior',	'2017-12-31 19:07:37'),
(7,	'Fourmen',	'2017-12-31 19:07:41'),
(8,	'Helper',	'2017-12-31 19:07:44'),
(9,	'Machine Operator',	'2017-12-31 19:07:50'),
(10,	'Pakeer',	'2018-03-18 06:43:52'),
(11,	'Miller',	'2018-03-18 06:44:21'),
(12,	'Washing Man',	'2018-03-18 06:44:28'),
(13,	'Chokidar',	'2018-03-18 06:44:36'),
(14,	'Babu',	'2018-03-18 06:44:44'),
(15,	'Accountant',	'2018-03-18 06:44:56'),
(16,	'Rollman',	'2018-03-18 06:45:06'),
(17,	'Fitter',	'2018-03-18 06:45:14'),
(18,	'Electriation',	'2018-03-18 06:45:59'),
(19,	'Imam Masjid',	'2018-03-18 06:46:09');

DROP TABLE IF EXISTS `maintain_stock`;
CREATE TABLE `maintain_stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `total_weight` int(11) NOT NULL,
  `production_date` date NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `maintain_stock_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `menu_pages_links`;
CREATE TABLE `menu_pages_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) NOT NULL,
  `child_id` int(11) NOT NULL,
  `menu_title` varchar(200) NOT NULL,
  `menu_link` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `menu_pages_links` (`id`, `parent_id`, `child_id`, `menu_title`, `menu_link`) VALUES
(1,	0,	0,	'Users Management',	'#'),
(2,	0,	0,	'Product Management',	'#'),
(3,	0,	0,	'Purchase Management',	'#'),
(4,	0,	0,	'Production Section',	'#'),
(5,	0,	0,	'Sales Management',	'#'),
(6,	0,	0,	'Stock Management',	'#'),
(7,	0,	0,	'Accounts Section',	'#'),
(8,	0,	0,	'Payroll Section',	'#'),
(9,	0,	0,	'Expense Section',	'#'),
(10,	0,	0,	'Reports Section',	'#'),
(11,	1,	0,	'Customer Management',	'customer_mgmt/lists'),
(12,	1,	0,	'Vendors Management',	'vendors_mgmt/lists'),
(13,	1,	0,	'Employees Management',	'employees_mgmt/lists'),
(14,	1,	0,	'Admin Users',	'users_mgmt/lists'),
(15,	2,	0,	'Product Items',	'product_mgmt/product_category'),
(16,	2,	0,	'Product Bags',	'product_mgmt/product_bags'),
(17,	3,	0,	'Purchase Wheat',	'purchase_wheat/add'),
(18,	3,	0,	'Purchase Wheat List',	'purchase_wheat/lists'),
(19,	3,	0,	'Purchase Machinery',	'purchase_mgmt/machinery'),
(20,	4,	0,	'Add Stock',	'production_section/add_stock'),
(21,	4,	0,	'Stock Balance',	'production_section/stock_balance'),
(22,	5,	0,	'New Order',	'sales_mgmt/sales_voucher'),
(23,	5,	0,	'Issue Order',	'sales_mgmt/issued_order_page'),
(24,	5,	0,	'Orders List',	'sales_mgmt/order_list'),
(25,	6,	0,	'Stock for Sale',	'stock_mgmt/stock_for_sales'),
(27,	5,	0,	'Customer Khata',	'account_mgmt/customer_khata'),
(28,	7,	0,	'Add Salaries',	'employee_salaries/add'),
(29,	8,	0,	'Salaries Records',	'employee_salaries/records'),
(30,	9,	0,	'Add Daily Expenses',	'expense_sections/add_expenses/0/add'),
(31,	9,	0,	'Expense List',	'expense_sections/expense_lists'),
(32,	10,	0,	'Sales Reports',	'#'),
(33,	10,	0,	'Purchase Wheat',	'purchase_reports/purchase_wheat'),
(34,	10,	0,	'Employee Reports',	'#'),
(35,	10,	0,	'Expense Reports',	'expense_reports/reports'),
(36,	10,	32,	'Daily Sales ',	'sales_reports/daily_report'),
(37,	10,	32,	'Weekly Sales',	'sales_reports/weekly_report '),
(38,	10,	32,	'Monthly Sales',	'sales_reports/monthly_report'),
(39,	10,	32,	'Annual Sales',	'#'),
(40,	10,	34,	'Employee List',	'employee_reports/list_report'),
(41,	10,	34,	'Employee Salary',	'employee_reports/salary_report'),
(42,	1,	0,	'User Permissions',	'users_mgmt/user_permissions'),
(43,	10,	0,	'Production Report',	'#'),
(44,	10,	43,	'Daily Production',	'production_reports/daily_production'),
(45,	10,	0,	'Final Summary',	'#'),
(46,	10,	45,	'Sold Items',	'final_summary/sold_item_detail'),
(47,	10,	0,	'Profit & Loss Statement',	'final_reports/profit_loss_statement'),
(49,	1,	0,	'Bank List',	'banks/lists'),
(50,	5,	0,	'Customer Order',	'sales_mgmt/customer_order_details'),
(51,	2,	0,	'Product Price',	'product_mgmt/set_product_price'),
(52,	4,	0,	'Production History',	'production_section/stock_history'),
(53,	4,	0,	'Monthly Report',	'production_section/monthly_report'),
(54,	4,	0,	'Production Lists',	'production_section/lists');

DROP TABLE IF EXISTS `menu_permission`;
CREATE TABLE `menu_permission` (
  `user_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  KEY `user_id` (`user_id`),
  KEY `menu_id` (`menu_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `menu_permission` (`user_id`, `menu_id`) VALUES
(2,	1),
(1,	1),
(1,	11),
(1,	12),
(1,	13),
(1,	14),
(1,	42),
(1,	49),
(1,	2),
(1,	15),
(1,	16),
(1,	51),
(1,	3),
(1,	17),
(1,	18),
(1,	19),
(1,	4),
(1,	20),
(1,	21),
(1,	52),
(1,	53),
(1,	54),
(1,	5),
(1,	22),
(1,	23),
(1,	24),
(1,	27),
(1,	50),
(1,	6),
(1,	25),
(1,	7),
(1,	28),
(1,	8),
(1,	29),
(1,	9),
(1,	30),
(1,	31),
(1,	10),
(1,	32),
(1,	36),
(1,	37),
(1,	38),
(1,	39),
(1,	33),
(1,	34),
(1,	40),
(1,	41),
(1,	35),
(1,	43),
(1,	44),
(1,	47);

DROP TABLE IF EXISTS `m_wheat_stock`;
CREATE TABLE `m_wheat_stock` (
  `wgrains_stock_id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_wheat` double NOT NULL,
  `process_wheat` double NOT NULL,
  `available_stock` double NOT NULL,
  `purchased_update` datetime NOT NULL,
  `processed_update` datetime NOT NULL,
  PRIMARY KEY (`wgrains_stock_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `production_stock`;
CREATE TABLE `production_stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `wheat_consum` int(11) NOT NULL,
  `production_time` varchar(20) NOT NULL,
  `production_date` date NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `production_stock` (`id`, `wheat_consum`, `production_time`, `production_date`, `created_date`, `updated_date`) VALUES
(1,	215,	'',	'2020-11-04',	'2020-11-04 09:44:44',	'0000-00-00 00:00:00'),
(2,	1200,	'05 - 06',	'2020-11-15',	'2021-03-07 17:45:35',	'2021-03-07 18:02:24'),
(3,	2600,	'06 - 07',	'2020-11-29',	'2020-11-29 08:39:14',	'2021-03-07 17:49:36'),
(4,	10100,	'14 - 15',	'2021-03-05',	'2021-03-05 17:21:18',	'2021-03-07 17:53:40'),
(5,	2720,	'05 - 06',	'2021-03-05',	'2021-03-05 17:20:24',	'2021-03-07 17:53:53'),
(6,	1180,	'05 - 06',	'2021-03-05',	'2021-03-05 17:22:40',	'0000-00-00 00:00:00'),
(7,	9192,	'16 - 17',	'2021-03-06',	'2021-03-06 17:29:02',	'0000-00-00 00:00:00'),
(8,	15600,	'05 - 06',	'2021-03-07',	'2021-03-07 17:20:12',	'0000-00-00 00:00:00'),
(9,	1,	'05 - 06',	'2021-07-01',	'2021-07-01 12:06:49',	'2021-07-01 12:06:49'),
(10,	240,	'05 - 06',	'2021-07-01',	'2021-07-01 12:06:55',	'2021-07-01 12:06:56'),
(11,	4680,	'05 - 06',	'2021-07-02',	'2021-07-02 11:37:00',	'2021-07-02 11:37:00');

DROP TABLE IF EXISTS `product_prices`;
CREATE TABLE `product_prices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `bags_id` int(11) NOT NULL,
  `price` double NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `product_prices` (`id`, `product_id`, `bags_id`, `price`) VALUES
(2,	27,	61,	837);

DROP TABLE IF EXISTS `proudction_stock_detail`;
CREATE TABLE `proudction_stock_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `production_stock_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `bags_id` int(11) NOT NULL,
  `production_qty` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `production_stock_id` (`production_stock_id`),
  KEY `product_id` (`product_id`),
  KEY `bags_id` (`bags_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `proudction_stock_detail` (`id`, `production_stock_id`, `product_id`, `bags_id`, `production_qty`) VALUES
(1,	2,	26,	61,	10),
(2,	2,	27,	61,	50),
(3,	3,	24,	61,	30),
(4,	4,	26,	68,	12),
(5,	5,	26,	66,	40),
(6,	6,	26,	68,	2),
(7,	3,	27,	61,	100),
(8,	3,	24,	61,	30),
(9,	4,	26,	61,	14),
(10,	4,	26,	63,	25),
(11,	4,	26,	66,	10),
(12,	4,	26,	64,	36),
(13,	4,	26,	67,	50),
(14,	4,	26,	68,	12),
(15,	5,	26,	61,	18),
(16,	5,	26,	63,	10),
(17,	5,	26,	66,	40),
(18,	6,	26,	61,	5),
(19,	6,	26,	63,	6),
(20,	6,	26,	64,	8),
(21,	6,	26,	68,	2),
(22,	7,	25,	61,	25),
(23,	7,	25,	63,	14),
(24,	7,	25,	66,	18),
(25,	7,	25,	67,	10),
(26,	7,	27,	61,	20),
(27,	7,	27,	63,	25),
(28,	7,	27,	64,	40),
(29,	7,	27,	68,	18),
(30,	8,	25,	61,	250),
(31,	8,	25,	63,	100),
(32,	8,	25,	64,	20),
(33,	8,	25,	68,	50),
(34,	10,	26,	61,	12),
(35,	11,	26,	61,	234);

DROP TABLE IF EXISTS `purchase_detail_voucher`;
CREATE TABLE `purchase_detail_voucher` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `voucher_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `bag_weight` tinyint(3) NOT NULL,
  `purchased_qty` smallint(6) NOT NULL,
  `price_per_kg` double NOT NULL,
  `price_per_bag` double NOT NULL,
  `discount` double NOT NULL,
  `total_amount` double NOT NULL,
  `payable_amount` double NOT NULL,
  `purchaseDate` date NOT NULL,
  `purchase_time` varchar(30) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `voucher_id` (`voucher_id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `purchase_vouchers`;
CREATE TABLE `purchase_vouchers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_numb` bigint(20) NOT NULL,
  `total_amount` double NOT NULL,
  `net_discount` double NOT NULL,
  `net_disc_amount` double NOT NULL,
  `service_charges` double NOT NULL,
  `payable_amount` double NOT NULL,
  `paid_amount` double NOT NULL,
  `remain_amount` double NOT NULL,
  `purchase_status` enum('Y','N') NOT NULL,
  `description` varchar(250) NOT NULL,
  `purchase_date` date NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `purchase_wheat`;
CREATE TABLE `purchase_wheat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `invoice_number` double NOT NULL,
  `total_payable` double DEFAULT 0,
  `total_discount` float DEFAULT 0,
  `purchase_date` date NOT NULL,
  `date_id` double NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `date_id` (`date_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `purchase_wheat` (`id`, `vendor_id`, `invoice_number`, `total_payable`, `total_discount`, `purchase_date`, `date_id`, `add_date`) VALUES
(33,	29,	2020505,	NULL,	NULL,	'2020-10-19',	20201019,	'2020-10-19 08:37:07'),
(34,	29,	2020505,	NULL,	NULL,	'2020-11-04',	20201104,	'2020-11-04 09:33:40'),
(37,	29,	2020506,	2021500,	0,	'2020-12-09',	20201209,	'2020-12-09 09:39:12'),
(38,	30,	2021510,	211300,	0,	'2021-02-22',	20210222,	'2021-02-22 10:55:15'),
(39,	30,	2021511,	359000,	0,	'2021-03-02',	20210302,	'2021-03-02 17:49:46'),
(40,	30,	2021512,	123900,	0,	'2021-03-03',	20210303,	'2021-03-03 15:11:56'),
(41,	30,	2021513,	70050,	0,	'2021-03-07',	20210307,	'2021-03-07 15:46:20'),
(42,	30,	2021513,	109950,	0,	'2021-03-04',	20210307,	'2021-03-07 15:48:28'),
(43,	31,	2021515,	414450,	0,	'2021-06-30',	20210701,	'2021-06-30 10:06:25');

DROP TABLE IF EXISTS `purchase_wheat_detail`;
CREATE TABLE `purchase_wheat_detail` (
  `purchase_id` int(11) NOT NULL,
  `gari_no` varchar(20) NOT NULL,
  `bags_qty` int(11) NOT NULL,
  `bori_qty` int(11) NOT NULL,
  `cotla_no` varchar(30) NOT NULL,
  `weight` double NOT NULL,
  `total_weight` double NOT NULL,
  `total_price` double NOT NULL,
  `price_per_kg` float DEFAULT 0,
  `rent_expense` double NOT NULL,
  `kanta_expense` double NOT NULL,
  KEY `purchase_id` (`purchase_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `purchase_wheat_detail` (`purchase_id`, `gari_no`, `bags_qty`, `bori_qty`, `cotla_no`, `weight`, `total_weight`, `total_price`, `price_per_kg`, `rent_expense`, `kanta_expense`) VALUES
(24,	'C-3529',	264,	130,	'1',	13210,	13210,	5030,	NULL,	3500,	0),
(25,	'K-4990',	260,	130,	'2',	12920,	12920,	5030,	NULL,	3500,	0),
(26,	'GLT-1747',	259,	130,	'3',	12970,	12970,	5030,	NULL,	3500,	0),
(27,	'C-8855',	278,	139,	'',	13901,	13901,	0,	NULL,	4500,	0),
(28,	'C-4990',	299,	150,	'',	14960,	14960,	5200,	NULL,	5000,	0),
(29,	'C-3529',	292,	146,	'',	14600,	14600,	5200,	NULL,	5000,	0),
(30,	'C-2274',	300,	150,	'',	14991,	14991,	5220,	NULL,	9000,	0),
(31,	'P-6786',	705,	352,	'',	35230,	35230,	5250,	NULL,	104470,	0),
(32,	'LSB-3558',	730,	365,	'',	36500,	36500,	5250,	NULL,	80400,	0),
(33,	'501',	685,	343,	'50',	34273,	33950,	57,	NULL,	50000,	250),
(34,	'2535',	100,	50,	'25325',	5000,	5400,	52352,	NULL,	500,	150),
(37,	'414',	788,	394,	'525',	39400,	39400,	1970000,	50,	51000,	500),
(38,	'9856',	80,	40,	'5569',	4000,	4000,	84000,	21,	3500,	1200),
(38,	'3652',	60,	30,	'5548',	3000,	3000,	62000,	20.67,	2500,	800),
(38,	'1234',	50,	25,	'6589',	2500,	2500,	55000,	22,	1800,	500),
(39,	'2556',	250,	125,	'8698',	12500,	12500,	356000,	28.48,	1200,	1800),
(40,	'5569',	0,	0,	'8748',	1400,	1400,	27300,	19.5,	3500,	0),
(40,	'2256',	0,	0,	'485',	2500,	2500,	46250,	18.5,	2200,	0),
(40,	'3658',	0,	0,	'8875',	1800,	1800,	39150,	21.75,	5500,	0),
(41,	'3652',	0,	0,	'5548',	2500,	2500,	66250,	26.5,	3800,	0),
(42,	'6589',	0,	0,	'8845',	3800,	3800,	105450,	27.75,	4500,	0),
(43,	'KP8569',	0,	0,	'55458',	4500,	4500,	185850,	41.3,	4000,	0),
(43,	'TP55698',	0,	0,	'55869',	4000,	4000,	170000,	42.5,	3600,	0),
(43,	'DP',	0,	0,	'5698',	1200,	1200,	51000,	42.5,	0,	0);

DROP TABLE IF EXISTS `qualification`;
CREATE TABLE `qualification` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `qualification_name` varchar(100) NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `qualification` (`id`, `qualification_name`, `add_date`) VALUES
(1,	'Primary',	'2018-01-01 14:23:58'),
(2,	'Middle',	'2018-01-01 14:24:04'),
(3,	'Matric',	'2018-01-01 14:24:11'),
(4,	'Intermediate',	'2018-01-01 14:24:17'),
(5,	'Bachelor',	'2018-01-01 14:24:22'),
(6,	'Master',	'2018-01-01 14:24:29'),
(7,	'Other',	'2018-01-01 14:24:34');

DROP TABLE IF EXISTS `sales_detail_voucher`;
CREATE TABLE `sales_detail_voucher` (
  `voucher_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `bags_id` int(11) NOT NULL,
  `price_per_bag` double NOT NULL,
  `sales_qty` smallint(6) NOT NULL,
  `discount` double NOT NULL,
  `total_amount` double NOT NULL DEFAULT 0,
  `receivable_amount` double NOT NULL DEFAULT 0,
  `add_date` date NOT NULL,
  KEY `voucher_id` (`voucher_id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `sales_detail_voucher` (`voucher_id`, `category_id`, `bags_id`, `price_per_bag`, `sales_qty`, `discount`, `total_amount`, `receivable_amount`, `add_date`) VALUES
(267,	26,	20,	680,	44,	0,	29920,	29920,	'2020-12-13'),
(272,	26,	49,	1700,	6,	0,	10200,	10200,	'2021-02-14'),
(268,	25,	20,	1300,	120,	0,	156000,	156000,	'2021-01-25'),
(271,	25,	66,	2600,	50,	0,	130000,	130000,	'2021-03-07'),
(270,	24,	20,	1200,	40,	0,	48000,	48000,	'2021-01-25'),
(272,	26,	20,	690,	10,	0,	6900,	6900,	'2021-02-14'),
(272,	24,	20,	1150,	130,	0,	149500,	149500,	'2021-02-14'),
(265,	26,	49,	1680,	25,	0,	42000,	42000,	'2020-12-05'),
(265,	26,	20,	690,	25,	0,	17250,	17250,	'2020-12-05'),
(266,	26,	20,	680,	100,	0,	68000,	68000,	'2020-12-09'),
(266,	27,	20,	837,	100,	0,	83700,	83700,	'2020-12-09'),
(278,	25,	63,	1450,	25,	0,	36250,	36250,	'2021-03-07'),
(280,	25,	63,	1650,	24,	0,	39600,	39600,	'2021-03-07'),
(281,	27,	66,	1680,	30,	0,	50400,	50400,	'2021-03-07'),
(281,	25,	63,	1750,	25,	0,	43750,	43750,	'2021-03-07'),
(283,	25,	64,	3680,	20,	0,	73600,	73600,	'2021-03-07'),
(283,	27,	66,	2982,	35,	0,	104370,	104370,	'2021-03-07'),
(273,	25,	63,	1680,	20,	0,	33600,	33600,	'2021-03-07'),
(284,	27,	63,	2275,	40,	0,	91000,	91000,	'2021-03-07'),
(284,	25,	61,	1050,	25,	0,	26250,	26250,	'2021-03-07'),
(285,	25,	61,	45,	1150,	0,	51750,	51750,	'2021-03-07'),
(286,	25,	61,	980,	25,	0,	24500,	24500,	'2021-04-06'),
(286,	27,	61,	837,	40,	0,	33480,	33480,	'2021-04-06'),
(287,	25,	61,	850,	12,	0,	10200,	10200,	'2021-04-21'),
(287,	27,	61,	837,	20,	0,	16740,	16740,	'2021-04-21'),
(288,	27,	61,	837,	25,	0,	20925,	20925,	'2021-05-02'),
(288,	25,	63,	1840,	35,	0,	64400,	64400,	'2021-05-02');

DROP TABLE IF EXISTS `sales_dv_backup`;
CREATE TABLE `sales_dv_backup` (
  `voucher_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `bags_weight` smallint(3) NOT NULL,
  `price_per_bag` double NOT NULL,
  `sales_qty` smallint(6) NOT NULL,
  `discount` double NOT NULL,
  `total_amount` double NOT NULL DEFAULT 0,
  `receivable_amount` double NOT NULL DEFAULT 0,
  `add_date` date NOT NULL,
  KEY `voucher_id` (`voucher_id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `sales_dv_backup` (`voucher_id`, `category_id`, `bags_weight`, `price_per_bag`, `sales_qty`, `discount`, `total_amount`, `receivable_amount`, `add_date`) VALUES
(215,	10,	19,	650,	25,	0,	16250,	16250,	'2018-05-07'),
(216,	9,	20,	690,	25,	0,	17250,	17250,	'2018-05-07'),
(217,	9,	20,	690,	40,	0,	27600,	27600,	'2018-05-07'),
(218,	6,	40,	1400,	25,	0,	35000,	35000,	'2018-05-07'),
(219,	9,	20,	690,	25,	0,	17250,	17250,	'2018-05-07'),
(221,	9,	20,	650,	25,	0,	16250,	16250,	'2018-05-07'),
(221,	9,	40,	1400,	20,	0,	28000,	28000,	'2018-05-07'),
(222,	9,	20,	680,	25,	0,	17000,	17000,	'2018-05-07'),
(223,	10,	20,	650,	140,	0,	91000,	91000,	'2018-06-18'),
(244,	24,	20,	1170,	150,	0,	175500,	175500,	'2020-09-03'),
(244,	26,	49,	1650,	1,	0,	1650,	1650,	'2020-09-03'),
(264,	26,	20,	775,	1,	0,	775,	775,	'2020-12-02'),
(263,	27,	20,	837,	44,	0,	36828,	36828,	'2020-12-02'),
(263,	25,	20,	1270,	10,	0,	12700,	12700,	'2020-12-02'),
(263,	26,	20,	680,	10,	0,	6800,	6800,	'2020-12-02'),
(260,	25,	20,	1250,	5,	0,	6250,	6250,	'2020-12-02'),
(260,	26,	20,	600,	2,	0,	1200,	1200,	'2020-12-02'),
(261,	26,	20,	770,	1,	0,	770,	770,	'2020-12-02'),
(262,	27,	20,	837,	10,	0,	8370,	8370,	'2020-12-02');

DROP TABLE IF EXISTS `sales_vbackup`;
CREATE TABLE `sales_vbackup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `invoice_numb` bigint(20) NOT NULL,
  `total_amount` double NOT NULL DEFAULT 0,
  `net_discount` double NOT NULL,
  `net_disc_amount` double NOT NULL,
  `service_charges` double NOT NULL,
  `previous_remaining` double NOT NULL,
  `previous_receivable` double NOT NULL DEFAULT 0,
  `total_receivable` double NOT NULL DEFAULT 0,
  `received_amount` double NOT NULL,
  `remain_amount` double NOT NULL DEFAULT 0,
  `sales_status` enum('Y','N') NOT NULL,
  `issue_status` enum('Yes','No') NOT NULL DEFAULT 'No',
  `description` varchar(250) NOT NULL,
  `sales_date` date NOT NULL,
  `invoice_type` varchar(10) NOT NULL DEFAULT 'NEW',
  `previous_balance_status` varchar(10) NOT NULL DEFAULT 'NA',
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `sales_vbackup` (`id`, `customer_id`, `invoice_numb`, `total_amount`, `net_discount`, `net_disc_amount`, `service_charges`, `previous_remaining`, `previous_receivable`, `total_receivable`, `received_amount`, `remain_amount`, `sales_status`, `issue_status`, `description`, `sales_date`, `invoice_type`, `previous_balance_status`, `add_date`) VALUES
(244,	133,	2020478,	177150,	0,	0,	0,	0,	0,	177150,	177150,	0,	'Y',	'No',	'',	'2020-09-03',	'NEW',	'NA',	'2020-09-03 16:34:19'),
(264,	205,	2020742,	775,	0,	0,	0,	0,	-67532,	775,	67532,	-66757,	'Y',	'No',	'',	'2020-12-01',	'NEW',	'NA',	'2020-12-02 12:12:36'),
(263,	205,	2020741,	56328,	0,	0,	0,	0,	-55860,	56328,	0,	56328,	'Y',	'Yes',	'',	'2020-11-29',	'NEW',	'NA',	'2020-12-02 12:12:38'),
(260,	205,	2020478,	7450,	0,	0,	0,	7450,	0,	7450,	0,	7450,	'Y',	'Yes',	'',	'2020-11-03',	'NEW',	'NA',	'2020-12-02 12:12:43'),
(261,	205,	2020739,	770,	0,	0,	0,	0,	6950,	770,	0,	770,	'Y',	'Yes',	'',	'2020-11-17',	'NEW',	'NA',	'2020-12-02 12:12:41'),
(262,	205,	2020740,	8370,	0,	0,	0,	0,	-2280,	8370,	6090,	2280,	'Y',	'Yes',	'',	'2020-11-18',	'NEW',	'NA',	'2020-12-02 12:12:39');

DROP TABLE IF EXISTS `sales_vouchers`;
CREATE TABLE `sales_vouchers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `invoice_numb` bigint(20) NOT NULL,
  `total_amount` double NOT NULL DEFAULT 0,
  `net_discount` double NOT NULL DEFAULT 0,
  `net_disc_amount` double NOT NULL DEFAULT 0,
  `service_charges` double NOT NULL DEFAULT 0,
  `previous_remaining` double NOT NULL,
  `previous_receivable` double NOT NULL DEFAULT 0,
  `total_receivable` double NOT NULL DEFAULT 0,
  `received_amount` double NOT NULL DEFAULT 0,
  `remain_amount` double NOT NULL DEFAULT 0,
  `sales_status` enum('Y','N') NOT NULL,
  `issue_status` enum('Yes','No') NOT NULL DEFAULT 'No',
  `description` varchar(250) NOT NULL,
  `sales_date` date NOT NULL,
  `invoice_type` varchar(10) NOT NULL DEFAULT 'NEW',
  `previous_balance_status` varchar(10) NOT NULL DEFAULT 'NA',
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `sales_vouchers` (`id`, `customer_id`, `invoice_numb`, `total_amount`, `net_discount`, `net_disc_amount`, `service_charges`, `previous_remaining`, `previous_receivable`, `total_receivable`, `received_amount`, `remain_amount`, `sales_status`, `issue_status`, `description`, `sales_date`, `invoice_type`, `previous_balance_status`, `add_date`) VALUES
(271,	207,	2021749,	130000,	0,	0,	0,	130000,	0,	130000,	0,	130000,	'Y',	'Yes',	'',	'2021-02-14',	'NEW',	'NA',	'2021-02-14 08:14:54'),
(267,	206,	2020745,	29920,	0,	0,	0,	29920,	45350,	29920,	0,	0,	'Y',	'Yes',	'',	'2020-12-13',	'NEW',	'NA',	'2020-12-13 10:10:47'),
(270,	206,	2021748,	48000,	0,	0,	0,	0,	81270,	48000,	45000,	3000,	'Y',	'Yes',	'',	'2021-01-25',	'NEW',	'NA',	'2021-01-25 08:57:13'),
(268,	206,	2021746,	156000,	0,	0,	0,	156000,	75270,	156000,	0,	0,	'Y',	'Yes',	'',	'2021-01-25',	'NEW',	'NA',	'2021-01-25 08:53:08'),
(269,	206,	2021747,	0,	0,	0,	0,	0,	231270,	0,	150000,	-150000,	'Y',	'Yes',	'',	'2021-01-25',	'NEW',	'NA',	'2021-01-25 08:54:57'),
(265,	206,	2020743,	59250,	0,	0,	0,	19250,	0,	59250,	40000,	0,	'Y',	'No',	'',	'2020-12-05',	'NEW',	'NA',	'2020-12-05 15:48:49'),
(266,	206,	2020744,	151700,	0,	0,	0,	151700,	-20750,	151700,	0,	0,	'Y',	'Yes',	'',	'2020-12-09',	'NEW',	'NA',	'2020-12-09 09:19:31'),
(272,	207,	2021750,	166600,	0,	0,	0,	166600,	130000,	166600,	0,	0,	'Y',	'Yes',	'',	'2021-02-14',	'NEW',	'NA',	'2021-02-14 08:18:01'),
(273,	207,	2021751,	33600,	0,	0,	0,	0,	296600,	33600,	200000,	-166400,	'Y',	'No',	'',	'2021-02-14',	'NEW',	'NA',	'2021-03-07 12:17:47'),
(278,	208,	2021756,	36250,	0,	0,	0,	36250,	0,	36250,	0,	0,	'Y',	'No',	'',	'2021-02-20',	'NEW',	'NA',	'2021-03-07 12:15:44'),
(280,	208,	2021757,	39600,	0,	0,	0,	14600,	36250,	39600,	25000,	0,	'Y',	'No',	'',	'2021-02-20',	'NEW',	'NA',	'2021-03-07 12:05:24'),
(281,	208,	2021759,	94150,	0,	0,	0,	49150,	25850,	94150,	45000,	0,	'Y',	'No',	'',	'2021-02-20',	'NEW',	'NA',	'2021-03-07 12:05:06'),
(283,	208,	2021760,	177970,	0,	0,	0,	122970,	212650,	177970,	55000,	0,	'Y',	'No',	'',	'2021-03-07',	'NEW',	'NA',	'2021-03-07 17:06:20'),
(285,	208,	2021763,	51750,	0,	0,	0,	0,	254220,	51750,	98000,	-46250,	'Y',	'No',	'',	'2021-03-07',	'NEW',	'NA',	'2021-03-07 17:19:08'),
(284,	208,	2021762,	117250,	0,	0,	0,	22250,	231970,	117250,	95000,	0,	'Y',	'No',	'',	'2021-03-07',	'NEW',	'NA',	'2021-03-07 17:10:11'),
(286,	208,	2021764,	57980,	0,	0,	0,	980,	207970,	57980,	57000,	0,	'Y',	'No',	'',	'2021-04-06',	'NEW',	'NA',	'2021-04-06 23:05:45'),
(287,	208,	2021765,	26940,	0,	0,	0,	20000,	148950,	26940,	6940,	0,	'Y',	'No',	'',	'2021-04-21',	'NEW',	'NA',	'2021-04-21 23:03:14'),
(288,	208,	2021766,	85325,	0,	0,	0,	0,	254275,	85325,	0,	85325,	'Y',	'No',	'',	'2021-05-02',	'NEW',	'NA',	'2021-05-02 15:28:07');

DROP TABLE IF EXISTS `total_daily_production`;
CREATE TABLE `total_daily_production` (
  `wheat_weight` double NOT NULL,
  `flour_item` double NOT NULL,
  `super_item` double NOT NULL,
  `fine_item` double NOT NULL,
  `suji_item` double NOT NULL,
  `meda_item` double NOT NULL,
  `date_id` double NOT NULL,
  `add_date` date NOT NULL,
  KEY `date_id` (`date_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `vendors_record`;
CREATE TABLE `vendors_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_code` varchar(20) NOT NULL,
  `full_name` varchar(250) NOT NULL,
  `email_address` varchar(250) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `date_of_birth` date NOT NULL,
  `province` varchar(30) NOT NULL,
  `city_name` varchar(30) NOT NULL,
  `resident_address` varchar(200) NOT NULL,
  `notes_message` text NOT NULL,
  `previous_balance` double NOT NULL DEFAULT 0,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `vendors_record` (`id`, `vendor_code`, `full_name`, `email_address`, `contact_no`, `gender`, `date_of_birth`, `province`, `city_name`, `resident_address`, `notes_message`, `previous_balance`, `add_date`) VALUES
(29,	'VD-2020264',	'Faisa',	'',	'',	'Male',	'0000-00-00',	'Punjab',	'',	'',	'',	0,	'2020-10-19 08:36:11'),
(30,	'VD-2021293',	'Demo Test Vendor',	'testvendor@gmail.com',	'',	'Male',	'0000-00-00',	'Punjab',	'',	'Multan',	'',	0,	'2021-02-22 10:51:58'),
(31,	'VD-2021294',	'New Vendor Test',	'vendortestcheck@gmail.com',	'12366589875',	'Male',	'0000-00-00',	'Punjab',	'New City',	'Lahore',	'',	0,	'2021-06-30 10:05:07');

DROP TABLE IF EXISTS `vendors_vehicles`;
CREATE TABLE `vendors_vehicles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `vehicle_no` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `vendor_khata`;
CREATE TABLE `vendor_khata` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT 0,
  `vendor_id` int(11) NOT NULL,
  `bank_id` int(11) NOT NULL DEFAULT 0,
  `paid_amount` double NOT NULL,
  `paid_mode` enum('PC','VB','VC','NP') DEFAULT NULL,
  `cheque_no` varchar(40) NOT NULL DEFAULT '0',
  `transaction_comments` text NOT NULL,
  `paid_date` date NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `vendor_khata` (`id`, `order_id`, `vendor_id`, `bank_id`, `paid_amount`, `paid_mode`, `cheque_no`, `transaction_comments`, `paid_date`, `add_date`) VALUES
(1,	0,	29,	0,	40000,	NULL,	'',	'',	'2020-11-04',	'2020-11-04 09:35:52'),
(2,	0,	29,	0,	409,	NULL,	'',	'',	'2020-11-19',	'2020-11-19 11:40:49'),
(5,	37,	29,	0,	0,	'NP',	'',	'Purchase Wheat',	'2020-12-09',	'2020-12-09 09:39:12'),
(6,	0,	30,	0,	25000,	'PC',	'',	'Cash amount paid',	'2021-02-22',	'2021-02-22 10:53:06'),
(7,	38,	30,	0,	0,	'NP',	'',	'Purchase Wheat',	'2021-02-22',	'2021-02-22 10:55:15'),
(8,	39,	30,	0,	0,	'NP',	'',	'Purchase Wheat',	'2021-03-02',	'2021-03-02 17:49:47'),
(9,	40,	30,	0,	0,	'NP',	'',	'Purchase Wheat',	'2021-03-03',	'2021-03-03 15:11:56'),
(10,	41,	30,	0,	0,	'NP',	'',	'Purchase Wheat',	'2021-03-07',	'2021-03-07 15:46:20'),
(11,	42,	30,	0,	0,	'NP',	'',	'Purchase Wheat',	'2021-03-07',	'2021-03-07 15:48:28'),
(12,	43,	31,	0,	0,	'NP',	'',	'Purchase Wheat',	'2021-06-30',	'2021-06-30 10:06:25'),
(13,	0,	31,	0,	65450,	'PC',	'',	'Cash amount paid now',	'2021-06-30',	'2021-06-30 10:11:32'),
(14,	0,	31,	0,	35800,	'PC',	'',	'Cash paid today',	'2021-07-01',	'2021-07-01 11:43:49');

DROP TABLE IF EXISTS `wheat_processed`;
CREATE TABLE `wheat_processed` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `available_wheat` double NOT NULL,
  `processed_wheat` double NOT NULL,
  `remaining_wheat` double NOT NULL,
  `processing_date` date NOT NULL,
  `add_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `wheat_processed` (`id`, `available_wheat`, `processed_wheat`, `remaining_wheat`, `processing_date`, `add_date`) VALUES
(1,	0,	250,	0,	'2021-03-05',	'2021-03-06 11:41:17');

-- 2021-08-10 06:28:27
