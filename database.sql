CREATE DATABASE IF NOT EXISTS university_db;
USE university_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    major VARCHAR(100) NOT NULL
);

INSERT INTO students (name, email, major) VALUES
('Ahmed Mohamed', 'ahmed@example.com', 'Computer Science'),
('Sara Khalid', 'sara@example.com', 'Software Engineering'),
('Mohammed Ali', 'mohammed@example.com', 'Cyber Security'),
('Fatima Hassan', 'fatima@example.com', 'Graphic Design');