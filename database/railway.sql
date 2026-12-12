-- Railway Reservation System Database Schema
-- Database: railway_reservation

CREATE DATABASE IF NOT EXISTS `railway_reservation` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `railway_reservation`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Trains Table
CREATE TABLE IF NOT EXISTS `trains` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `train_number` VARCHAR(20) NOT NULL UNIQUE,
    `train_name` VARCHAR(120) NOT NULL,
    `source` VARCHAR(100) NOT NULL,
    `destination` VARCHAR(100) NOT NULL,
    `departure_time` TIME NOT NULL,
    `arrival_time` TIME NOT NULL,
    `duration` VARCHAR(30) NOT NULL,
    `total_seats` INT NOT NULL,
    `available_seats` INT NOT NULL,
    `ticket_price` DECIMAL(10, 2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Bookings Table
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `pnr` VARCHAR(15) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `train_id` INT NOT NULL,
    `journey_date` DATE NOT NULL,
    `num_passengers` INT NOT NULL,
    `total_amount` DECIMAL(10, 2) NOT NULL,
    `status` ENUM('CONFIRMED', 'CANCELLED') NOT NULL DEFAULT 'CONFIRMED',
    `booked_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_train` FOREIGN KEY (`train_id`) REFERENCES `trains`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Passengers Table
CREATE TABLE IF NOT EXISTS `passengers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT NOT NULL,
    `passenger_name` VARCHAR(100) NOT NULL,
    `age` INT NOT NULL,
    `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
    `seat_number` VARCHAR(15) NOT NULL,
    CONSTRAINT `fk_passengers_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample User (Password: password123)
INSERT INTO `users` (`full_name`, `email`, `phone`, `password_hash`) VALUES
('Demo Passenger', 'demo@railway.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Train Records
INSERT INTO `trains` (`train_number`, `train_name`, `source`, `destination`, `departure_time`, `arrival_time`, `duration`, `total_seats`, `available_seats`, `ticket_price`) VALUES
('12951', 'Rajdhani Express', 'Mumbai', 'New Delhi', '17:00:00', '08:32:00', '15h 32m', 120, 84, 1850.00),
('12953', 'August Kranti Rajdhani', 'Mumbai', 'New Delhi', '17:10:00', '09:43:00', '16h 33m', 100, 62, 1720.00),
('12009', 'Shatabdi Express', 'Mumbai', 'Ahmedabad', '06:20:00', '12:40:00', '06h 20m', 150, 110, 980.00),
('12301', 'Howrah Rajdhani', 'Kolkata', 'New Delhi', '16:50:00', '10:05:00', '17h 15m', 140, 95, 2100.00),
('12627', 'Karnataka Express', 'Bengaluru', 'New Delhi', '19:20:00', '09:00:00', '37h 40m', 180, 120, 1650.00),
('12007', 'Shatabdi Express', 'Chennai', 'Bengaluru', '06:00:00', '10:50:00', '04h 50m', 160, 105, 790.00),
('12621', 'Tamil Nadu Express', 'Chennai', 'New Delhi', '22:00:00', '06:35:00', '32h 35m', 200, 140, 1590.00),
('12123', 'Deccan Queen', 'Mumbai', 'Pune', '17:10:00', '20:25:00', '03h 15m', 180, 132, 420.00),
('12124', 'Deccan Queen Return', 'Pune', 'Mumbai', '07:15:00', '10:25:00', '03h 10m', 180, 145, 420.00),
('12259', 'Duronto Express', 'New Delhi', 'Kolkata', '19:55:00', '12:45:00', '16h 50m', 130, 78, 1950.00);
