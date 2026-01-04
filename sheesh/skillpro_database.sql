-- SkillPro Institute Database Schema
-- MySQL 8.0+ with InnoDB storage engine


-- Users table
CREATE TABLE IF NOT EXISTS users (
  user_id SERIAL PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  email_verified BOOLEAN DEFAULT FALSE,
  verification_token VARCHAR(255),
  reset_token VARCHAR(255),
  reset_token_expiry TIMESTAMP,
  last_login TIMESTAMP,
  status VARCHAR(50) DEFAULT 'active',
  
  
  

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
  category_id SERIAL PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  slug VARCHAR(100) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  

-- Instructors table
CREATE TABLE IF NOT EXISTS instructors (
  instructor_id SERIAL PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  bio TEXT,
  credentials VARCHAR(255),
  expertise VARCHAR(255),
  hourly_rate DECIMAL(10, 2),
  phone VARCHAR(20),
  verified BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
  course_id SERIAL PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  category_id INT NOT NULL,
  instructor_id INT,
  duration_hours INT,
  prerequisites TEXT,
  fee DECIMAL(10, 2) DEFAULT 0,
  status VARCHAR(50) DEFAULT 'draft',
  location_type VARCHAR(50) DEFAULT 'online',
  location VARCHAR(255),
  capacity INT DEFAULT 30,
  image_url VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN (category_id) REFERENCES categories(category_id),
  FOREIGN (instructor_id) REFERENCES instructors(instructor_id),
  
  
  

-- Schedules table
CREATE TABLE IF NOT EXISTS schedules (
  schedule_id SERIAL PRIMARY KEY,
  course_id INT NOT NULL,
  instructor_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  location VARCHAR(255),
  capacity INT DEFAULT 30,
  enrolled_count INT DEFAULT 0,
  status VARCHAR(50) DEFAULT 'scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
  FOREIGN (instructor_id) REFERENCES instructors(instructor_id),
  
  
  

-- Enrollments table
CREATE TABLE IF NOT EXISTS enrollments (
  enrollment_id SERIAL PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  schedule_id INT,
  enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  payment_status VARCHAR(50) DEFAULT 'pending',
  amount_paid DECIMAL(10, 2) DEFAULT 0,
  progress INT DEFAULT 0,
  completion_date TIMESTAMP,
  certificate_issued BOOLEAN DEFAULT FALSE,
  status VARCHAR(50) DEFAULT 'active',
  FOREIGN (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
  FOREIGN (schedule_id) REFERENCES schedules(schedule_id) ON DELETE SET NULL,
  UNIQUE unique_enrollment (user_id, course_id, schedule_id),
  
  
  

-- Inquiries table
CREATE TABLE IF NOT EXISTS inquiries (
  inquiry_id SERIAL PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  inquiry_type VARCHAR(50) NOT NULL,
  message TEXT NOT NULL,
  status VARCHAR(50) DEFAULT 'new',
  admin_response TEXT,
  responded_at TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  
  

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
  payment_id SERIAL PRIMARY KEY,
  enrollment_id INT NOT NULL,
  amount DECIMAL(10, 2) NOT NULL,
  payment_method VARCHAR(50),
  transaction_id VARCHAR(100) UNIQUE,
  status VARCHAR(50) DEFAULT 'pending',
  payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  refund_date TIMESTAMP,
  FOREIGN (enrollment_id) REFERENCES enrollments(enrollment_id) ON DELETE CASCADE,
  
  

-- Certificates table
CREATE TABLE IF NOT EXISTS certificates (
  certificate_id SERIAL PRIMARY KEY,
  enrollment_id INT NOT NULL UNIQUE,
  certificate_number VARCHAR(50) UNIQUE,
  issue_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  expiry_date DATE,
  FOREIGN (enrollment_id) REFERENCES enrollments(enrollment_id) ON DELETE CASCADE,
  

-- Create sample categories
INSERT INTO categories (name, slug, description) VALUES
('Web Development', 'web-development', 'Learn web development technologies'),
('Mobile Development', 'mobile-development', 'Build mobile applications'),
('Data Science', 'data-science', 'Master data analysis and machine learning'),
('Cloud Computing', 'cloud-computing', 'Cloud infrastructure and deployment'),
('Cybersecurity', 'cybersecurity', 'Network and information security'),
('Artificial Intelligence', 'artificial-intelligence', 'AI and machine learning concepts');

-- Add admin user (password: admin123)
INSERT INTO users (username, email, password, role, email_verified, status) VALUES
('admin', 'admin@skillpro.com', '$2y$10$7J7P1Qv8K9XxL1P5K9Z3eOxF9G5K5P5K5P5K5P5K5P5K5P5K5P5K', 'admin', TRUE, 'active');

-- Add sample instructor user (password: instructor123)
INSERT INTO users (username, email, password, role, email_verified, status) VALUES
('john_doe', 'john@skillpro.com', '$2y$10$9N8M7L6K5J4I3H2G1F0E9D8C7B6A5Z4Y3X2W1V0U9T8S7R6Q5P', 'instructor', TRUE, 'active');

-- Link instructor to instructor table
INSERT INTO instructors (user_id, bio, credentials, expertise, hourly_rate, phone, verified) VALUES
(2, 'Experienced web developer with 10+ years of experience', 'B.S. Computer Science, AWS Certified', 'Web Development, JavaScript, React', 75.00, '+1-555-0101', TRUE);
