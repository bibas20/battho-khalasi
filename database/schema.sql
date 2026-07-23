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