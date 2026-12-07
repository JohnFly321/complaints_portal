-- Create the database
CREATE DATABASE IF NOT EXISTS complaints_portal_recovery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE complaints_portal_recovery;

-- 1. Users Table (Students, Staff, Admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matric_no VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'staff', 'admin') DEFAULT 'student',
    department VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Categories Table (To route tickets to the right department)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    department_head_id INT DEFAULT NULL,
    FOREIGN KEY (department_head_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 3. Tickets Table (The core complaints)
CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_no VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    evidence_file VARCHAR(255) DEFAULT NULL,
    is_anonymous TINYINT(1) DEFAULT 0,
    priority ENUM('Low', 'Medium', 'High') DEFAULT 'Medium',
    status ENUM('Pending', 'Under Review', 'In Progress', 'Resolved', 'Closed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- 4. Ticket Logs Table (Audit trail for replies and status changes)
CREATE TABLE ticket_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    user_id INT DEFAULT NULL,
    message TEXT NOT NULL,
    action_type ENUM('reply', 'status_change', 'routed', 'created') DEFAULT 'reply',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 5. Notifications Table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    ticket_id INT DEFAULT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
);

-- Insert Default Categories
INSERT INTO categories (name, description) VALUES 
('Academics', 'Issues related to courses, lectures, and grading.'),
('Facilities', 'Issues with classrooms, laboratories, and campus infrastructure.'),
('Finance', 'Issues regarding school fees, scholarships, and refunds.'),
('Hostels', 'Issues related to accommodation and hostel facilities.'),
('General', 'Other administrative or general feedback.');

-- Insert a Default Admin User 
-- Note: The password hash below corresponds to the word 'password'. 
-- If you want it to be 'admin123', run the reset_admin.php script we created earlier.
INSERT INTO users (matric_no, full_name, email, password, role, department) VALUES 
('ADMIN001', 'System Administrator', 'admin@portal.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Management');