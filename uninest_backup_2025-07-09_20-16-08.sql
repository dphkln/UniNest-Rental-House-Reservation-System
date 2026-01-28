-- UniNest Database Backup
-- Created: 2025-07-09 20:16:08
-- Database: uninest

CREATE DATABASE IF NOT EXISTS `uninest`;
USE `uninest`;

-- Table structure for `cost`
DROP TABLE IF EXISTS `cost`;
CREATE TABLE `cost` (
  `house_id` int(11) NOT NULL,
  `security_depo` decimal(10,2) NOT NULL,
  `utility_depo` decimal(10,2) NOT NULL,
  `advanced_rent` decimal(10,2) NOT NULL,
  PRIMARY KEY (`house_id`),
  CONSTRAINT `cost_ibfk_1` FOREIGN KEY (`house_id`) REFERENCES `house` (`house_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table `cost`
INSERT INTO `cost` (`house_id`, `security_depo`, `utility_depo`, `advanced_rent`) VALUES ('2', '800.00', '400.00', '1400.00');
INSERT INTO `cost` (`house_id`, `security_depo`, `utility_depo`, `advanced_rent`) VALUES ('3', '900.00', '300.00', '1300.00');
INSERT INTO `cost` (`house_id`, `security_depo`, `utility_depo`, `advanced_rent`) VALUES ('4', '900.00', '500.00', '1500.00');
INSERT INTO `cost` (`house_id`, `security_depo`, `utility_depo`, `advanced_rent`) VALUES ('5', '450.00', '355.00', '1400.00');
INSERT INTO `cost` (`house_id`, `security_depo`, `utility_depo`, `advanced_rent`) VALUES ('6', '200.00', '150.00', '250.00');
INSERT INTO `cost` (`house_id`, `security_depo`, `utility_depo`, `advanced_rent`) VALUES ('7', '200.00', '155.00', '280.00');

-- Table structure for `feedback`
DROP TABLE IF EXISTS `feedback`;
CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `house_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL CHECK (`rating` between 0 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`feedback_id`),
  KEY `house_id` (`house_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`house_id`) REFERENCES `house` (`house_id`) ON DELETE CASCADE,
  CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table `feedback`
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('1', '3', '2', '5', 'Really clean! Very modern and even has a gym that is open 24/7.', '2025-07-10 00:48:32');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('2', '2', '5', '3', 'It was average. Nothing too special about this house.', '2025-07-10 00:55:26');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('3', '4', '5', '4', 'So good! Many spaces to exercise.', '2025-07-10 00:55:53');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('4', '7', '5', '2', 'Very isolated and quiet', '2025-07-10 00:56:31');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('5', '4', '2', '5', 'Love the size of the house! So spacious and it&#039;s clean.', '2025-07-10 00:57:54');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('6', '7', '2', '3', 'Clean but there is some mold around! hopefully the owner can take note of this', '2025-07-10 00:58:38');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('7', '4', '4', '4', 'Very wide and spacious! The kitchen was  clean and no presence of mold here!', '2025-07-10 01:00:06');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('8', '7', '4', '2', 'I&#039;d rather not stay here again.', '2025-07-10 01:00:30');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('9', '2', '4', '4', 'Quiet nice, but quiet small for my liking', '2025-07-10 01:01:11');
INSERT INTO `feedback` (`feedback_id`, `house_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES ('10', '2', '4', '1', 'Smells very bad.', '2025-07-10 01:55:28');

-- Table structure for `house`
DROP TABLE IF EXISTS `house`;
CREATE TABLE `house` (
  `house_id` int(11) NOT NULL AUTO_INCREMENT,
  `owner_id` int(11) NOT NULL,
  `house_name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `residential_type` enum('Apartment','Landed House','Room') NOT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `gallery_images` text DEFAULT NULL,
  `posted_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Available','Rented','Inactive') DEFAULT 'Available',
  PRIMARY KEY (`house_id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `house_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table `house`
INSERT INTO `house` (`house_id`, `owner_id`, `house_name`, `address`, `price`, `residential_type`, `main_image`, `gallery_images`, `posted_date`, `status`) VALUES ('2', '1', 'IKE Village PPAM Kota Samarahan', 'Kota Samarahan, Sarawak', '1400.00', 'Apartment', 'main_686e78a7ed82a_ikevillage.jpg', 'gallery_686e78a7ee382_PPA1M-Kota-Samarahan-IKE-Village-Samarahan-Malaysia.jpg', '2025-07-09 22:11:51', 'Available');
INSERT INTO `house` (`house_id`, `owner_id`, `house_name`, `address`, `price`, `residential_type`, `main_image`, `gallery_images`, `posted_date`, `status`) VALUES ('3', '1', 'D\'Millenia Residences', 'Kota Samarahan, Sarawak', '1300.00', 'Apartment', 'main_686e7a3c53770_DMillenia2.jpg', 'gallery_686e7a3c53dfd_dmilleniaroom.jpg', '2025-07-09 22:18:36', 'Rented');
INSERT INTO `house` (`house_id`, `owner_id`, `house_name`, `address`, `price`, `residential_type`, `main_image`, `gallery_images`, `posted_date`, `status`) VALUES ('4', '1', 'Uni Central Double Storey Semi-D ', 'Kota Samarahan, Sarawak', '1500.00', 'Landed House', 'main_686e7b841d619_unicentralhouse.jpg', 'gallery_686e7b841d85f_unicentralfront.jpg', '2025-07-09 22:24:04', 'Available');
INSERT INTO `house` (`house_id`, `owner_id`, `house_name`, `address`, `price`, `residential_type`, `main_image`, `gallery_images`, `posted_date`, `status`) VALUES ('5', '1', '1-storey Terraced House', 'Kota Samarahan, Sarawak', '1400.00', 'Landed House', 'main_686e7c6d3e44d_tamanhouse.jpg', 'gallery_686e7c6d3e697_tamaninside.jpg', '2025-07-09 22:27:57', 'Rented');
INSERT INTO `house` (`house_id`, `owner_id`, `house_name`, `address`, `price`, `residential_type`, `main_image`, `gallery_images`, `posted_date`, `status`) VALUES ('6', '1', 'Room For Rent Near Unimas & UiTM', 'Kota Samarahan, Sarawak', '250.00', 'Room', 'main_686e7db61c8f6_kwangtaihouse.jpg', 'gallery_686e7db61cb4d_kwangtairoom.jpg', '2025-07-09 22:33:26', 'Rented');
INSERT INTO `house` (`house_id`, `owner_id`, `house_name`, `address`, `price`, `residential_type`, `main_image`, `gallery_images`, `posted_date`, `status`) VALUES ('7', '1', 'Roxy Room', 'Kota Samarahan, Sarawak', '280.00', 'Room', 'main_686e7f271cff6_roxy.jpg', 'gallery_686e7f271d48b_roxyroom.jpg', '2025-07-09 22:39:35', 'Available');

-- Table structure for `housedetails`
DROP TABLE IF EXISTS `housedetails`;
CREATE TABLE `housedetails` (
  `details_id` int(11) NOT NULL AUTO_INCREMENT,
  `house_id` int(11) NOT NULL,
  `furnished` enum('Fully Furnished','Partially Furnished','Unfurnished') DEFAULT NULL,
  `num_rooms` int(11) DEFAULT NULL,
  `num_bathrooms` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `map_link` varchar(1000) DEFAULT NULL,
  PRIMARY KEY (`details_id`),
  KEY `house_id` (`house_id`),
  CONSTRAINT `housedetails_ibfk_1` FOREIGN KEY (`house_id`) REFERENCES `house` (`house_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table `housedetails`
INSERT INTO `housedetails` (`details_id`, `house_id`, `furnished`, `num_rooms`, `num_bathrooms`, `description`, `map_link`) VALUES ('1', '2', 'Fully Furnished', '3', '2', '-Next to UiTM\r\n-3rd Floor (Level 3A)\r\n-3 bedrooms 2 bathrooms\r\n-Bathroom attached with master\r\n-1,000sqft\r\n-FURNISHED as per picture\r\n**EASY Accessibility & close to MALLS & FOOD OUTLETS!!!\r\n', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.537544014615!2d110.4234846!3d1.4518084999999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba1000f4a0627%3A0xaee977ffd2300efe!2sIKE%20VILLAGE%20APARTMENT!5e0!3m2!1sen!2smy!4v1752070244213!5m2!1sen!2smy%22');
INSERT INTO `housedetails` (`details_id`, `house_id`, `furnished`, `num_rooms`, `num_bathrooms`, `description`, `map_link`) VALUES ('2', '3', 'Partially Furnished', '1', '1', '🌟Near to unimas\r\n\r\n-Level 5\r\n-Studio Unit\r\n-1 aircon\r\n-Cooking hood n hob\r\n-Working / Coffee Table', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.5229403302005!2d110.42793019999999!3d1.4600624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba35fd139d571%3A0x5472e34d895098a3!2sd Millenia%20 Residences!5e0!3m2!1 sen!2smy!4v1752070542943!5m2!1sen!2smy');
INSERT INTO `housedetails` (`details_id`, `house_id`, `furnished`, `num_rooms`, `num_bathrooms`, `description`, `map_link`) VALUES ('3', '4', 'Partially Furnished', '4', '3', 'Walking distance to Unimas. Has 4 bedrooms and 3 bathrooms. Has large outdoor area which is great for exercising.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1994.2542930491356!2d110.40602209839476!3d1.468130099999993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba1717d73028f%3A0xc3eb5b0c469151e7!2s856%2C%20Lorong%20Uni-Central%209F1A%2C%2094300%20Kota%20Samarahan%2C%20Sarawak!5e0!3m2!1sen!2smy!4v1752070950376!5m2!1sen!2smy');
INSERT INTO `housedetails` (`details_id`, `house_id`, `furnished`, `num_rooms`, `num_bathrooms`, `description`, `map_link`) VALUES ('4', '5', 'Fully Furnished', '3', '2', '-3 bedrooms 2 bathrooms\r\n-Bathroom attached with master\r\n-Partially furnished as per picture\r\n**EASY Accessibility & close to MALLS & FOOD OUTLETS!!!\r\n', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.4805812376258!2d110.40621132472484!3d1.4837437985023214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba14739c97c67%3A0x634d03d5855cb0a5!2sMidway%20Cresent%208Road%2C%20Midway%20Cresent%20Park%2C%20Samarahan%2C%20Sarawak.!5e0!3m2!1sen!2smy!4v1752071163539!5m2!1sen!2smy');
INSERT INTO `housedetails` (`details_id`, `house_id`, `furnished`, `num_rooms`, `num_bathrooms`, `description`, `map_link`) VALUES ('5', '6', 'Fully Furnished', '1', '1', 'Standard & Twin Room Available\r\nSuitable for Student & Working Adult\r\nFacilities Included:\r\n✔ Water & Electricity Bills Included\r\n✔ Free WiFi\r\n✔ Free Weekly Housekeeping Service\r\n✔ Shared Kitchen & Bathroom\r\n✔ Common Area CCTV & Access Card System\r\n✔ Management & Maintenance Team', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.4811345497815!2d110.4077635747248!3d1.4834368985026347!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba14391a3ae5d%3A0x434b761d2fa84709!2sKwang%20Tai%20Hostel%20%40%20Central%20Town!5e0!3m2!1sen!2smy!4v1752071530904!5m2!1sen!2smy');
INSERT INTO `housedetails` (`details_id`, `house_id`, `furnished`, `num_rooms`, `num_bathrooms`, `description`, `map_link`) VALUES ('6', '7', 'Fully Furnished', '1', '1', '-Queen bed, single bed, Double Decker Bed\r\n-Wall fan\r\n-Air-cond\r\n-Curtains\r\n-Washing Machine\r\n\r\nLocation:\r\nNear Roxy Hotel Samarahan\r\nNear Aiman Mall\r\nNear Lepapa Samarahan\r\n', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d419.24279131652935!2d110.44265330087065!3d1.454900632906932!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba33c56781def%3A0x1660f811a758c2de!2sRoxy%20Aiman%20Hotel!5e0!3m2!1sen!2smy!4v1752071858241!5m2!1sen!2smy');

-- Table structure for `payment`
DROP TABLE IF EXISTS `payment`;
CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `house_id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` datetime DEFAULT current_timestamp(),
  `card_number` varchar(20) DEFAULT NULL,
  `expiry_date` varchar(7) DEFAULT NULL,
  `cvv` varchar(4) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  PRIMARY KEY (`payment_id`),
  KEY `user_id` (`user_id`),
  KEY `house_id` (`house_id`),
  KEY `reservation_id` (`reservation_id`),
  CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `payment_ibfk_2` FOREIGN KEY (`house_id`) REFERENCES `house` (`house_id`) ON DELETE CASCADE,
  CONSTRAINT `payment_ibfk_3` FOREIGN KEY (`reservation_id`) REFERENCES `reservation` (`reservation_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table `payment`
INSERT INTO `payment` (`payment_id`, `user_id`, `house_id`, `reservation_id`, `amount`, `payment_date`, `card_number`, `expiry_date`, `cvv`, `status`) VALUES ('1', '2', '3', '1', '2500.00', '2025-07-10 00:02:36', '**** **** **** 2555', NULL, NULL, 'SUCCESSFUL');
INSERT INTO `payment` (`payment_id`, `user_id`, `house_id`, `reservation_id`, `amount`, `payment_date`, `card_number`, `expiry_date`, `cvv`, `status`) VALUES ('2', '5', '6', '4', '600.00', '2025-07-10 00:31:50', '**** **** **** 4322', NULL, NULL, 'SUCCESSFUL');
INSERT INTO `payment` (`payment_id`, `user_id`, `house_id`, `reservation_id`, `amount`, `payment_date`, `card_number`, `expiry_date`, `cvv`, `status`) VALUES ('3', '4', '3', '6', '2500.00', '2025-07-10 01:57:05', '**** **** **** 8899', NULL, NULL, 'SUCCESSFUL');

-- Table structure for `reservation`
DROP TABLE IF EXISTS `reservation`;
CREATE TABLE `reservation` (
  `reservation_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `house_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `student_card_image` varchar(255) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `reservation_status` enum('PENDING','ACCEPTED','REJECTED') DEFAULT 'PENDING',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `uni_letter` varchar(255) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  PRIMARY KEY (`reservation_id`),
  KEY `fk_res_user` (`user_id`),
  KEY `fk_res_house` (`house_id`),
  CONSTRAINT `fk_res_house` FOREIGN KEY (`house_id`) REFERENCES `house` (`house_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table `reservation`
INSERT INTO `reservation` (`reservation_id`, `user_id`, `house_id`, `start_date`, `end_date`, `student_card_image`, `contact_number`, `reservation_status`, `created_at`, `uni_letter`, `student_name`) VALUES ('1', '2', '3', '2025-07-10', '2025-09-10', 'student_card_1752074466_2.jpg', '01115963410', 'ACCEPTED', '2025-07-09 23:21:06', 'uni_letter_1752074466_2.jpg', 'Adhwa Syazwanie binti Mohamad Yatim');
INSERT INTO `reservation` (`reservation_id`, `user_id`, `house_id`, `start_date`, `end_date`, `student_card_image`, `contact_number`, `reservation_status`, `created_at`, `uni_letter`, `student_name`) VALUES ('2', '3', '7', '2025-10-10', '2025-11-25', 'student_card_1752077962_3.png', '011147475332', 'REJECTED', '2025-07-10 00:19:22', 'uni_letter_1752077962_3.jpg', 'emilysheryl');
INSERT INTO `reservation` (`reservation_id`, `user_id`, `house_id`, `start_date`, `end_date`, `student_card_image`, `contact_number`, `reservation_status`, `created_at`, `uni_letter`, `student_name`) VALUES ('3', '4', '2', '2025-09-10', '2026-03-10', 'student_card_1752078131_4.jpg', '01115963410', 'ACCEPTED', '2025-07-10 00:22:11', 'uni_letter_1752078131_4.jpg', 'Mastura binti Abdullah');
INSERT INTO `reservation` (`reservation_id`, `user_id`, `house_id`, `start_date`, `end_date`, `student_card_image`, `contact_number`, `reservation_status`, `created_at`, `uni_letter`, `student_name`) VALUES ('4', '5', '6', '2025-07-10', '2026-03-10', 'student_card_1752078317_5.png', '011159346377', 'ACCEPTED', '2025-07-10 00:25:17', 'uni_letter_1752078317_5.jpg', 'Sharifah Ain');
INSERT INTO `reservation` (`reservation_id`, `user_id`, `house_id`, `start_date`, `end_date`, `student_card_image`, `contact_number`, `reservation_status`, `created_at`, `uni_letter`, `student_name`) VALUES ('5', '6', '7', '2025-07-24', '2026-02-11', 'student_card_1752079112_6.jpg', '011234337374', 'PENDING', '2025-07-10 00:38:32', 'uni_letter_1752079112_6.jpg', 'Ain Nurul Nizam');
INSERT INTO `reservation` (`reservation_id`, `user_id`, `house_id`, `start_date`, `end_date`, `student_card_image`, `contact_number`, `reservation_status`, `created_at`, `uni_letter`, `student_name`) VALUES ('6', '4', '3', '2025-07-10', '2025-09-10', 'student_card_1752083535_4.jpg', '01115963410', 'ACCEPTED', '2025-07-10 01:52:15', 'uni_letter_1752083535_4.jpg', 'mastura');
INSERT INTO `reservation` (`reservation_id`, `user_id`, `house_id`, `start_date`, `end_date`, `student_card_image`, `contact_number`, `reservation_status`, `created_at`, `uni_letter`, `student_name`) VALUES ('7', '3', '5', '2025-07-10', '2025-08-10', 'student_card_1752084441_3.png', '01115377474', 'ACCEPTED', '2025-07-10 02:07:21', 'uni_letter_1752084441_3.jpg', 'Emily Sheryl');

-- Table structure for `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `role` enum('student','house owner') NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table `users`
INSERT INTO `users` (`user_id`, `role`, `username`, `email`, `password`) VALUES ('1', 'house owner', 'daphina', 'daphina.kulann@gmail.com', 'kulan28');
INSERT INTO `users` (`user_id`, `role`, `username`, `email`, `password`) VALUES ('2', 'student', 'adhwa', 'adhwa@gmail.com', 'adhwaruto');
INSERT INTO `users` (`user_id`, `role`, `username`, `email`, `password`) VALUES ('3', 'student', 'emilysheryl', 'sheryl@gmail.com', 'emilysas');
INSERT INTO `users` (`user_id`, `role`, `username`, `email`, `password`) VALUES ('4', 'student', 'mastura', 'mastura@gmail.com', 'masturawr');
INSERT INTO `users` (`user_id`, `role`, `username`, `email`, `password`) VALUES ('5', 'student', 'sharifahain', 'sharifah@gmail.com', 'ainain');
INSERT INTO `users` (`user_id`, `role`, `username`, `email`, `password`) VALUES ('6', 'student', 'ainbao', 'ain@gmail.com', 'ainbao');

