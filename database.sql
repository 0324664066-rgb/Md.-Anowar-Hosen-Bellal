CREATE DATABASE attendance_system;

USE attendance_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    checkin DATETIME,
    checkout DATETIME,
    status VARCHAR(50),
    FOREIGN KEY(user_id) REFERENCES users(id)
);

INSERT INTO users(name,email,password)
VALUES('Admin User','admin@gmail.com','1234');
