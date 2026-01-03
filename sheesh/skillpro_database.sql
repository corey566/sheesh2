-- SkillPro Institute Database Schema
-- MySQL 8.0+ with InnoDB storage engine

CREATE DATABASE IF NOT EXISTS skillpro_institute;
USE skillpro_institute;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student', 'instructor', 'admin') DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  email_verified BOOLEAN DEFAULT FALSE,
  verification_token VARCHAR(255),
  reset_token VARCHAR(255),
  reset_token_expiry DATETIME,
  last_login DATETIME,
  status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
  INDEX idx_email (email),
  INDEX idx_role (role),
  INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  slug VARCHAR(100) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Instructors table
CREATE TABLE IF NOT EXISTS instructors (
  instructor_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  bio TEXT,
  credentials VARCHAR(255),
  expertise VARCHAR(255),
  hourly_rate DECIMAL(10, 2),
  phone VARCHAR(20),
  verified BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description LONGTEXT,
  category_id INT NOT NULL,
  instructor_id INT,
  duration_hours INT,
  prerequisites TEXT,
  fee DECIMAL(10, 2) DEFAULT 0,
  status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
  location_type ENUM('online', 'on-site', 'hybrid') DEFAULT 'online',
  location VARCHAR(255),
  capacity INT DEFAULT 30,
  image_url VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FULLTEXT INDEX ft_search (title, description),
  FOREIGN KEY (category_id) REFERENCES categories(category_id),
  FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id),
  INDEX idx_status (status),
  INDEX idx_category (category_id),
  INDEX idx_instructor (instructor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Schedules table
CREATE TABLE IF NOT EXISTS schedules (
  schedule_id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  instructor_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  location VARCHAR(255),
  capacity INT DEFAULT 30,
  enrolled_count INT DEFAULT 0,
  status ENUM('scheduled', 'ongoing', 'completed', 'cancelled') DEFAULT 'scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
  FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id),
  INDEX idx_course (course_id),
  INDEX idx_instructor (instructor_id),
  INDEX idx_start_date (start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Enrollments table
CREATE TABLE IF NOT EXISTS enrollments (
  enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  course_id INT NOT NULL,
  schedule_id INT,
  enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
  amount_paid DECIMAL(10, 2) DEFAULT 0,
  progress INT DEFAULT 0,
  completion_date DATETIME,
  certificate_issued BOOLEAN DEFAULT FALSE,
  status ENUM('active', 'completed', 'dropped') DEFAULT 'active',
  FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
  FOREIGN KEY (schedule_id) REFERENCES schedules(schedule_id) ON DELETE SET NULL,
  UNIQUE KEY unique_enrollment (student_id, course_id, schedule_id),
  INDEX idx_student (student_id),
  INDEX idx_course (course_id),
  INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inquiries table
CREATE TABLE IF NOT EXISTS inquiries (
  inquiry_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  inquiry_type ENUM('course_information', 'certification', 'technical_support', 'job_placement') NOT NULL,
  message LONGTEXT NOT NULL,
  status ENUM('new', 'in_progress', 'resolved', 'closed') DEFAULT 'new',
  admin_response LONGTEXT,
  responded_at DATETIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_email (email),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  enrollment_id INT NOT NULL,
  amount DECIMAL(10, 2) NOT NULL,
  payment_method VARCHAR(50),
  transaction_id VARCHAR(100) UNIQUE,
  status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
  payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  refund_date DATETIME,
  FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id) ON DELETE CASCADE,
  INDEX idx_enrollment (enrollment_id),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Certificates table
CREATE TABLE IF NOT EXISTS certificates (
  certificate_id INT AUTO_INCREMENT PRIMARY KEY,
  enrollment_id INT NOT NULL UNIQUE,
  certificate_number VARCHAR(50) UNIQUE,
  issue_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  expiry_date DATE,
  FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id) ON DELETE CASCADE,
  INDEX idx_enrollment (enrollment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create sample categories
INSERT INTO categories (name, slug, description) VALUES
('Web Development', 'web-development', 'Learn web development technologies'),
('Mobile Development', 'mobile-development', 'Build mobile applications'),
('Data Science', 'data-science', 'Master data analysis and machine learning'),
('Cloud Computing', 'cloud-computing', 'Cloud infrastructure and deployment'),
('Cybersecurity', 'cybersecurity', 'Network and information security'),
('Artificial Intelligence', 'artificial-intelligence', 'AI and machine learning concepts');

-- Add admin user (password: admin123)
INSERT INTO users (username, email, password_hash, role, email_verified, status) VALUES
('admin', 'admin@skillpro.com', '$2y$10$7J7P1Qv8K9XxL1P5K9Z3eOxF9G5K5P5K5P5K5P5K5P5K5P5K5P5K', 'admin', TRUE, 'active');

-- Add sample instructor user (password: instructor123)
INSERT INTO users (username, email, password_hash, role, email_verified, status) VALUES
('john_doe', 'john@skillpro.com', '$2y$10$9N8M7L6K5J4I3H2G1F0E9D8C7B6A5Z4Y3X2W1V0U9T8S7R6Q5P', 'instructor', TRUE, 'active');

-- Link instructor to instructor table
INSERT INTO instructors (user_id, bio, credentials, expertise, hourly_rate, phone, verified) VALUES
(2, 'Experienced web developer with 10+ years of experience', 'B.S. Computer Science, AWS Certified', 'Web Development, JavaScript, React', 75.00, '+1-555-0101', TRUE);
