-- Database Schema for Food Donation Application
-- Database: food_donation

CREATE DATABASE IF NOT EXISTS food_donation;
USE food_donation;

-- ----------------------------
-- Table: admins
-- ----------------------------
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Table: users
-- ----------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Table: donations
-- ----------------------------
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(100),
    food_type VARCHAR(100),
    quantity VARCHAR(100),
    pickup_location TEXT,
    contact_number VARCHAR(20),
    donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- Table: requests
-- ----------------------------
CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    requester_name VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    people_count INT NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    request_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
