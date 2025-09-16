# University Lost Items Portal

## Project Overview
This is a **University Lost Items Portal** built in PHP and MySQL. Students can register, login, post lost/found items, and manage their profiles. The portal includes dark mode styling and responsive design.

## Features
- Student login and registration
- Profile management (update info & profile picture)
- Posts with images
- Display posts with latest user profile image
- Responsive UI with dark mode
- Session-based authentication
- Prevent logged-in users from accessing login/register pages

## Requirements
- PHP >= 7.4
- MySQL or MariaDB
- Web server (XAMPP, MAMP, WAMP, or LAMP)
- Browser

## Installation & Setup
1. Clone or copy the project folder to your web server directory (e.g., `htdocs` for XAMPP).
2. Start your web server and MySQL server.
3. Create the database (see Database Setup below).
4. Update `config/db.php` with your database credentials.
5. Ensure `uploads/` and `uploads/profile/` folders exist and are writable.

## Database Setup

```sql
CREATE DATABASE lost_portal;
USE lost_portal;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    student_id VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'student',
    profile_img VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('lost',' found') DEFAULT 'lost',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    parent_id INT DEFAULT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
