-- init.sql for MambuRide v2
CREATE DATABASE IF NOT EXISTS mamburide CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mamburide;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  contact_number VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS drivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  plate_no VARCHAR(50),
  van_brand VARCHAR(100),
  contact VARCHAR(50),
  route VARCHAR(255),
  start_time VARCHAR(50),
  end_time VARCHAR(50),
  seats INT DEFAULT 12,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  driver_id INT NOT NULL,
  from_location VARCHAR(150) NOT NULL,
  to_location VARCHAR(150) NOT NULL,
  trip_type ENUM('one_way','round_trip') DEFAULT 'one_way',
  date DATE NOT NULL,
  num_passengers INT NOT NULL,
  status ENUM('confirmed','cancelled','completed') DEFAULT 'confirmed',
  payment_method VARCHAR(50) DEFAULT 'cash',
  booking_ref VARCHAR(50) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE
);

INSERT INTO drivers (name, plate_no, van_brand, contact, route, start_time, end_time, seats) VALUES
('Jerry Magramo', 'DAF 2575', 'Toyota Hiace', '09535363779', 'Sablayan — Mamburao — San Jose', '05:00', NULL, 12),
('Alexander Capillo', 'NCN 290', 'Toyota Hiace', '09534616007', 'Sablayan — Mamburao — San Jose', '05:30', NULL, 12),
('Nolasco Nutanawan', 'DAG 1546', 'Toyota Hiace', '091687810485', 'Sablayan — Mamburao — San Jose', '06:00', '07:00', 12),
('Randy Salvador', 'NAY 9006', 'Toyota Hiace', '09380728803', 'Mamburao — Abra', '06:30', '12:00', 12),
('J. Garcia', 'TMD 2545', 'Toyota Hiace', '09175501342', 'Mamburao — Paluan', '09:30', '17:00', 12);
