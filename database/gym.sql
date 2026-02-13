CREATE DATABASE gym_management;
USE gym_management;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255)
);

INSERT INTO admins (username, password)
VALUES ('admin', MD5('admin123'));

CREATE TABLE plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(50),
    duration INT,
    price DECIMAL(10,2)
);

CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_code INT UNIQUE,
    name VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    plan_id INT,
    join_date DATE,
    expiry_date DATE,
    status ENUM('Active','Expired') DEFAULT 'Active'
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    amount DECIMAL(10,2),
    payment_date DATE
);
