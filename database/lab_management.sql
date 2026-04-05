-- Database structure for Local Diagnostic Lab Test and Report Management System
-- Database name: lab_management

CREATE DATABASE IF NOT EXISTS lab_management;
USE lab_management;

-- PATIENT TABLE
CREATE TABLE IF NOT EXISTS patient (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    gender VARCHAR(10),
    age INT,
    contact VARCHAR(15),
    address VARCHAR(255)
);

-- ADMIN TABLE
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

-- INJECT DEFAULT ADMIN ACCOUNT
-- Login: admin | Password: 123
INSERT INTO admin (username, password) VALUES ('admin', '123') ON DUPLICATE KEY UPDATE username='admin';

-- LAB STAFF TABLE
CREATE TABLE IF NOT EXISTS lab_staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    role VARCHAR(50)
);

-- TEST TABLE
CREATE TABLE IF NOT EXISTS test (
    test_id INT AUTO_INCREMENT PRIMARY KEY,
    test_name VARCHAR(100),
    test_type VARCHAR(50),
    test_price DECIMAL(10,2)
);

-- SAMPLE TABLE
CREATE TABLE IF NOT EXISTS sample (
    sample_id INT AUTO_INCREMENT PRIMARY KEY,
    sample_type VARCHAR(50),
    collection_date DATE,
    test_id INT,
    FOREIGN KEY (test_id) REFERENCES test(test_id)
);

-- REPORT TABLE
CREATE TABLE IF NOT EXISTS report (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    result TEXT,
    status VARCHAR(30),
    report_date DATE,
    sample_id INT,
    FOREIGN KEY (sample_id) REFERENCES sample(sample_id)
);

-- BILLING TABLE
CREATE TABLE IF NOT EXISTS billing (
    bill_id INT AUTO_INCREMENT PRIMARY KEY,
    bill_date DATE,
    amount DECIMAL(10,2),
    payment_status VARCHAR(30),
    patient_id INT,
    FOREIGN KEY (patient_id) REFERENCES patient(patient_id)
);
