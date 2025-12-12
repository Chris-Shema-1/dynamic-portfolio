-- Create database
CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio;

-- Users table (admin login)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Profile table (portfolio owner info)
CREATE TABLE IF NOT EXISTS profile (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    title VARCHAR(100) NOT NULL,
    bio TEXT NOT NULL,
    profile_image VARCHAR(255),
    email VARCHAR(100),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Skills table
CREATE TABLE IF NOT EXISTS skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    skill_name VARCHAR(100) NOT NULL,
    skill_level INT NOT NULL,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects table
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    thumbnail VARCHAR(255),
    link VARCHAR(255),
    github_link VARCHAR(255),
    category VARCHAR(50),
    tech_stack VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    photo VARCHAR(255),
    message TEXT NOT NULL,
    role VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages table (contact form submissions)
CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO users (username, password, email) 
VALUES ('admin', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm', 'admin@portfolio.com');

-- Insert default profile data for Shema Christian
INSERT INTO profile (full_name, title, bio, email) 
VALUES ('Shema Christian', 'Full Stack Developer', 'Passionate about building amazing web applications with modern technologies. Experienced in PHP, JavaScript, and database design.', 'shema@portfolio.com');

-- Sample skills
INSERT INTO skills (skill_name, skill_level, category) VALUES
('PHP', 9, 'Backend'),
('JavaScript', 8, 'Frontend'),
('MySQL', 8, 'Database'),
('HTML5', 9, 'Frontend'),
('CSS3', 8, 'Frontend'),
('Git', 7, 'Tools');

-- Sample services
INSERT INTO services (title, description, icon) VALUES
('Web Development', 'Building responsive and dynamic websites using modern technologies.', 'fa-code'),
('Database Design', 'Creating efficient and scalable database architectures.', 'fa-database'),
('UI/UX Design', 'Designing beautiful and intuitive user interfaces.', 'fa-palette');

-- Sample projects
INSERT INTO projects (title, description, category, tech_stack) VALUES
('Portfolio System', 'Dynamic portfolio with admin dashboard', 'Web Development', 'PHP, MySQL, JavaScript'),
('E-commerce Platform', 'Full-featured online shopping system', 'Web Development', 'PHP, MySQL, PayPal API');

-- Sample testimonials
INSERT INTO testimonials (name, message, role) VALUES
('John Doe', 'Excellent work! Very professional and delivered on time.', 'CEO at TechCorp'),
('Jane Smith', 'Great developer with strong problem-solving skills.', 'Project Manager');
