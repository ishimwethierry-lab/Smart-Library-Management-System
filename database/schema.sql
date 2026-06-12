-- CREATE DATABASE slms;
USE slms_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('library', 'student'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    author VARCHAR(100),
    category VARCHAR(50),
    quantity INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address VARCHAR(100)
);

CREATE TABLE Borrowings (
        borrow_id INT AUTO_INCREMENT PRIMARY KEY,
        member_id INT,
        book_id INT,
        borrow_date DATE,
        return_date DATE,
        FOREIGN KEY (borrow_id) REFERENCES Members(member_id),
        FOREIGN KEY (borrow_id) REFERENCES Books(book_id),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




