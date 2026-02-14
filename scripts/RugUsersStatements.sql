-- Rahul Patel
-- IT202 Section 002
-- Phase 1 Assignment
-- 02/13/2026
-- rp2338@njit.edu

CREATE DATABASE rug;
USE rug;

CREATE TABLE rug_users (
    rug_user_id INT NOT NULL AUTO_INCREMENT,
    email_address VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(64) NOT NULL,
    pronouns VARCHAR(60) NOT NULL,
    first_name VARCHAR(60) NOT NULL,
    last_name VARCHAR(60) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    date_time_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_time_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (rug_user_id)
);

INSERT INTO rug_users
(email_address, password, pronouns, first_name, last_name, phone_number)
VALUES
('taylor@rugs.com', SHA2('Password123',256), 'She/Her', 'Taylor', 'Swift', '555-1111');

INSERT INTO rug_users
(email_address, password, pronouns, first_name, last_name, phone_number)
VALUES
('john@rugs.com', SHA2('Password123',256), 'He/Him', 'John', 'Smith', '555-2222');

INSERT INTO rug_users
(email_address, password, pronouns, first_name, last_name, phone_number)
VALUES
('emma@rugs.com', SHA2('Password123',256), 'She/Her', 'Emma', 'Johnson', '555-3333');
