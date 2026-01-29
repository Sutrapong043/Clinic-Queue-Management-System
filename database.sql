
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff','patient') NOT NULL DEFAULT 'staff',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password_hash`, `full_name`, `role`) VALUES
('admin', '$2y$10$AULUnA48RH2hJ13eTdYbpOIaoaJyBpKUC3NE9zV4cVxBlVYInjcIq', 'System Administrator', 'admin'),
('staff', '$2y$10$tRrqTx9raZfsh5RCMp02EeMXINq61kBnHFRwbXs47AmRJo9.SOury', 'Clinic Staff', 'staff'),
('patient', '$2y$10$bR4MPE8sqeRVBcT1F35KiOO0pVHoBd1iG6oErjro7qLbtVLnRhIDq', 'Test Patient', 'patient');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `dob` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `past_treatments` text DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `full_name` (`full_name`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_patients_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `queue_logs`
--

CREATE TABLE `queue_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `queue_number` varchar(10) NOT NULL COMMENT 'e.g., P-001, V-001',
  `patient_id` int(11) DEFAULT NULL,
  `visitor_name` varchar(100) DEFAULT NULL,
  `staff_id` int(11) DEFAULT NULL COMMENT 'Staff member serving this queue',
  `status` enum('waiting','serving','completed','skipped','cancelled') NOT NULL DEFAULT 'waiting',
  `created_at` timestamp DEFAULT current_timestamp(),
  `updated_at` timestamp DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`),
  KEY `queue_number` (`queue_number`),
  KEY `staff_id` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('clinic_name', 'My Premium Clinic'),
('clinic_logo', 'assets/img/logo_placeholder.png'),
('google_sheet_url', 'https://script.google.com/macros/s/AKfycbyHZqU0JOXucxgNiwMv6iMLL-9AqDhMn2PshxPyPAZScSWCrrrzE1hNfYU1d0W6JTw45w/exec'),
('dnd_mode', '0'),
('operating_hours', '09:00 - 17:00');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `action` varchar(50) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `queue_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `staff_id` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `queue_number` varchar(10) NOT NULL,
  `visitor_name` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `booking_date` date NOT NULL,
  `status` enum('booked','called','completed','cancelled') NOT NULL DEFAULT 'booked',
  `created_at` timestamp DEFAULT current_timestamp(),
  `called_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_date` (`booking_date`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
