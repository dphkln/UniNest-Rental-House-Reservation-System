
CREATE TABLE `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `role` ENUM('student', 'house owner') NOT NULL,
  `username` VARCHAR(50) UNIQUE NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL
);


CREATE TABLE `Property` (
  `property_id` INT AUTO_INCREMENT PRIMARY KEY,
  `owner_id` INT NOT NULL,
  `property_name` VARCHAR(255) NOT NULL,
  `address` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `residential_type` ENUM('Apartment','Landed House','Room') NOT NULL,
  `main_image` VARCHAR(255),
  `gallery_images` TEXT, -- comma-separated or JSON list of image filenames/URLs
  `posted_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('Available','Rented','Inactive') DEFAULT 'Available',
  FOREIGN KEY (`owner_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
);


CREATE TABLE `PropertyDetails` (
  `details_id` INT AUTO_INCREMENT PRIMARY KEY,
  `property_id` INT NOT NULL,
  `furnished` ENUM('Fully Furnished','Partially Furnished','Unfurnished'),
  `num_rooms` INT,
  `num_bathrooms` INT,
  `description` TEXT,
  `map_link` VARCHAR(1000),
  FOREIGN KEY (`property_id`) REFERENCES `Property`(`property_id`) ON DELETE CASCADE
);


CREATE TABLE `Cost` (
  `property_id` INT PRIMARY KEY,
  `security_depo` DECIMAL(10,2) NOT NULL,
  `utility_depo` DECIMAL(10,2) NOT NULL,
  `advanced_rent` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`property_id`) REFERENCES `Property`(`property_id`) ON DELETE CASCADE
);


CREATE TABLE `Reservation` (
  `reservation_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `property_id` INT NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `student_name` VARCHAR(100),
  `contact_number` VARCHAR(20),
  `student_card_image` VARCHAR(255),
  `uni_letter` VARCHAR(255),
  `reservation_status` ENUM('PENDING', 'ACCEPTED', 'REJECTED') DEFAULT 'PENDING',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_res_property` FOREIGN KEY (`property_id`) REFERENCES `Property`(`property_id`) ON DELETE CASCADE
);


CREATE TABLE `Feedback` (
  `feedback_id` INT AUTO_INCREMENT PRIMARY KEY,
  `property_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL CHECK (`rating` BETWEEN 0 AND 5),
  `comment` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`property_id`) REFERENCES `Property`(`property_id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
);


CREATE TABLE `Payment` (
  `payment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `property_id` INT NOT NULL,
  `reservation_id` INT,
  `amount` DECIMAL(10,2) NOT NULL,
  `payment_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `card_number` VARCHAR(20),
  `expiry_date` VARCHAR(7), -- MM/YYYY format
  `cvv` VARCHAR(4),
  `status` VARCHAR(20) DEFAULT 'pending',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`property_id`) REFERENCES `Property`(`property_id`) ON DELETE CASCADE,
  FOREIGN KEY (`reservation_id`) REFERENCES `Reservation`(`reservation_id`) ON DELETE SET NULL
);

