CREATE DATABASE IF NOT EXISTS library;
USE library;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    roll_number VARCHAR(30) UNIQUE NOT NULL,
    department VARCHAR(100),
    semester INT,
    address TEXT
);
CREATE TABLE IF NOT EXISTS  book (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(150) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    edition VARCHAR(50),
    publisher VARCHAR(100),
    publication_year YEAR,
    author VARCHAR(100),
    category VARCHAR(100),
    description TEXT,
    cover_img VARCHAR(255)
);
CREATE TABLE IF NOT EXISTS issue (
    issue_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    student_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,

    FOREIGN KEY (book_id) REFERENCES book(id),
    FOREIGN KEY (student_id) REFERENCES student(id)
);
CREATE TABLE IF NOT EXISTS issue_history (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    book_title VARCHAR(150) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    roll_number VARCHAR(30) NOT NULL,
    issue_date DATE NOT NULL,
    return_date DATE NOT NULL,
    received_by VARCHAR(100) NOT NULL
);
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    admin_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (admin_id) REFERENCES admin(id)
);