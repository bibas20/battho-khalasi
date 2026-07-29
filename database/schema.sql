CREATE DATABASE battho_khalasi;

USE battho_khalasi;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL,
email VARCHAR(100) NOT NULL,
password VARCHAR(255) NOT NULL,
role ENUM('admin', 'user') DEFAULT 'user',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE routes(
id INT AUTO_INCREMENT PRIMARY KEY,
source VARCHAR(50) NOT NULL,
destination VARCHAR(50) NOT NULL,
fare INT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE buses(
id INT AUTO_INCREMENT PRIMARY KEY,
bus_number VARCHAR(50) NOT NULL,
capacity INT NOT NULL,
route_id INT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE SET NULL
);

CREATE TABLE contacts(
id INT AUTO_INCREMENT PRIMARY KEY,
first_name VARCHAR(50),
last_name VARCHAR(50),
email VARCHAR(100),
phone VARCHAR(20),
message TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE fares(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
source VARCHAR(50),
destination VARCHAR(50),
fare INT,
is_student BOOLEAN,
payment_status ENUM('pending', 'completed') DEFAULT 'pending',
transaction_ref VARCHAR(100) DEFAULT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE route_stops(
id INT AUTO_INCREMENT PRIMARY KEY,
route_id INT NOT NULL,
stop_name VARCHAR(100) NOT NULL,
stop_order INT NOT NULL,
latitude DECIMAL(10, 8) DEFAULT NULL,
longitude DECIMAL(11, 8) DEFAULT NULL,
fare_from_start INT DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE
);

-- Initial Seed Data
INSERT INTO routes (id, source, destination, fare) VALUES
(1, 'Chabahil', 'Kalanki', 35),
(2, 'Ratnapark', 'Bhaktapur', 40)
ON DUPLICATE KEY UPDATE fare=VALUES(fare);

-- Seed Route Stops
INSERT INTO route_stops (route_id, stop_name, stop_order, latitude, longitude, fare_from_start) VALUES
(1, 'Chabahil', 1, 27.7172, 85.3444, 0),
(1, 'Gaushala', 2, 27.7072, 85.3473, 15),
(1, 'Koteshwor', 3, 27.6789, 85.3468, 25),
(1, 'Satdobato', 4, 27.6548, 85.3242, 30),
(1, 'Balkhu', 5, 27.6841, 85.2974, 32),
(1, 'Kalanki', 6, 27.6938, 85.2817, 35),
(2, 'Ratnapark', 1, 27.7050, 85.3150, 0),
(2, 'Maitighar', 2, 27.6942, 85.3204, 15),
(2, 'Naya Baneshwor', 3, 27.6915, 85.3340, 20),
(2, 'Koteshwor', 4, 27.6789, 85.3468, 25),
(2, 'Thimi', 5, 27.6726, 85.3789, 35),
(2, 'Suryabinayak (Bhaktapur)', 6, 27.6708, 85.4294, 40)
ON DUPLICATE KEY UPDATE stop_name=VALUES(stop_name);