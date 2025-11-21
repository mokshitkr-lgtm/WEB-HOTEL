-- ------------------------------------------------------
-- DATABASE
-- ------------------------------------------------------
CREATE DATABASE IF NOT EXISTS web_hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web_hotel;

-- ------------------------------------------------------
-- BOOKINGS TABLE (Guest Registrations)
-- ------------------------------------------------------
CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guest_name VARCHAR(150) NOT NULL,
  age INT NULL,
  gender ENUM('Male','Female','Other') DEFAULT 'Male',
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(150) NULL,
  room_type VARCHAR(100) NULL,
  room_number VARCHAR(50) NULL,
  check_in DATE NULL,
  check_out DATE NULL,
  special_requests TEXT NULL,
  booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------
-- STAFF TABLE
-- ------------------------------------------------------
CREATE TABLE IF NOT EXISTS staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  role VARCHAR(150) NULL,
  phone VARCHAR(50) NULL,
  email VARCHAR(150) NULL,
  bio TEXT NULL
) ENGINE=InnoDB;

INSERT INTO staff (name, role, phone, email, bio) VALUES
('siva ', 'G M', '9876543210', 'siva@gmail.com', '12 years of  experience.'),
('uday', 'A G M', '9123456780', 'uday@gmail.com', '9 years of  experience.');

-- ------------------------------------------------------
-- HOTEL SERVICES TABLE
-- ------------------------------------------------------
CREATE TABLE IF NOT EXISTS hotel_services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NULL
) ENGINE=InnoDB;

INSERT INTO hotel_services (title, description) VALUES
('Room Service', '24x7 room service for all guests.'),
('Restaurant', 'Multi-cuisine dining with breakfast, lunch, and dinner.'),
('Laundry Service', 'Fast and affordable laundry facility.');

-- ------------------------------------------------------
-- ROOMS TABLE
-- ------------------------------------------------------
CREATE TABLE IF NOT EXISTS rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_number VARCHAR(50) NOT NULL,
  room_type VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  status ENUM('Available','Booked','Maintenance') DEFAULT 'Available'
) ENGINE=InnoDB;

INSERT INTO rooms (room_number, room_type, price, status) VALUES
('101', 'Deluxe', 3500.00, 'Available'),
('102', 'Deluxe', 3500.00, 'Available'),
('201', 'Suite', 5500.00, 'Available'),
('202', 'Suite', 5500.00, 'Maintenance'),
('301', 'Standard', 2500.00, 'Available');

-- ------------------------------------------------------
-- CONTACT MESSAGES TABLE
-- ------------------------------------------------------
CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
