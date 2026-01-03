-- SkillPro Institute Demo Data
-- Insert sample courses, users, and schedules

USE skillpro_institute;

INSERT INTO courses (title, description, category_id, instructor_id, duration_hours, prerequisites, fee, status, location_type, location, capacity, image_url) VALUES
('Professional Web Development with React', 'Learn to build modern web applications using React. This comprehensive course covers components, hooks, state management, and deployment strategies.', 1, 1, 120, 'Basic JavaScript knowledge', 499.99, 'published', 'online', 'Online', 30, 'https://images.pexels.com/photos/3729557/pexels-photo-3729557.jpeg'),
('Advanced JavaScript Fundamentals', 'Master JavaScript ES6+, async programming, and functional programming concepts. Perfect for aspiring web developers.', 1, 1, 80, 'HTML/CSS basics', 399.99, 'published', 'hybrid', 'Tech Center, Building A', 25, 'https://images.pexels.com/photos/4428679/pexels-photo-4428679.jpeg'),
('iOS App Development with Swift', 'Create native iOS applications using Swift. Learn from basics to advanced concepts including Core Data and Networking.', 2, 1, 160, 'Basic programming knowledge', 599.99, 'published', 'on-site', 'Tech Center, Room 305', 20, 'https://images.pexels.com/photos/6389101/pexels-photo-6389101.jpeg'),
('Python for Data Science', 'Comprehensive Python course for data analysis using pandas, numpy, and matplotlib. Includes real-world projects.', 3, 1, 100, 'Basic programming', 449.99, 'published', 'online', 'Online', 40, 'https://images.pexels.com/photos/4164622/pexels-photo-4164622.jpeg'),
('Machine Learning Fundamentals', 'Introduction to machine learning with scikit-learn, TensorFlow, and deep learning concepts.', 3, 1, 140, 'Python, Math basics', 699.99, 'published', 'online', 'Online', 30, 'https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg'),
('AWS Solutions Architect', 'Comprehensive course on AWS cloud services and architecture patterns. Prepare for AWS certification exams.', 4, 1, 120, 'Cloud computing basics', 549.99, 'published', 'hybrid', 'Tech Center, Room 201', 35, 'https://images.pexels.com/photos/3945683/pexels-photo-3945683.jpeg'),
('Cybersecurity Essentials', 'Learn network security, encryption, ethical hacking, and security best practices. Industry-recognized certification included.', 5, 1, 100, 'Basic networking', 599.99, 'published', 'on-site', 'Tech Center, Room 102', 25, 'https://images.pexels.com/photos/3825517/pexels-photo-3825517.jpeg'),
('AI & Deep Learning Advanced', 'Advanced course on artificial intelligence, neural networks, and practical AI applications.', 6, 1, 180, 'Python, Machine Learning basics', 799.99, 'published', 'online', 'Online', 25, 'https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg'),
('Full Stack Web Development', 'Complete web development course covering frontend, backend, databases, and deployment.', 1, 1, 240, 'JavaScript basics', 899.99, 'published', 'hybrid', 'Tech Center, Rooms 101-103', 20, 'https://images.pexels.com/photos/3729557/pexels-photo-3729557.jpeg'),
('Mobile App Design & UX', 'Learn UI/UX principles, design tools like Figma, and create compelling mobile interfaces.', 2, 1, 60, 'Design basics', 349.99, 'published', 'online', 'Online', 40, 'https://images.pexels.com/photos/6389101/pexels-photo-6389101.jpeg'),
('DevOps & Docker Mastery', 'Master containerization with Docker, Kubernetes, CI/CD pipelines, and deployment strategies.', 4, 1, 110, 'Linux basics', 449.99, 'published', 'online', 'Online', 30, 'https://images.pexels.com/photos/3945683/pexels-photo-3945683.jpeg'),
('Introduction to Blockchain', 'Understand blockchain technology, cryptocurrency, smart contracts, and practical applications.', 6, 1, 80, 'Programming basics', 499.99, 'published', 'online', 'Online', 35, 'https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg');

INSERT INTO schedules (course_id, instructor_id, start_date, end_date, location, capacity, enrolled_count, status) VALUES
(1, 1, '2024-02-01', '2024-04-15', 'Online', 30, 12, 'scheduled'),
(2, 1, '2024-01-15', '2024-02-28', 'Tech Center, Building A', 25, 18, 'ongoing'),
(3, 1, '2024-02-10', '2024-05-10', 'Tech Center, Room 305', 20, 15, 'scheduled'),
(4, 1, '2024-01-22', '2024-03-31', 'Online', 40, 28, 'ongoing'),
(5, 1, '2024-02-15', '2024-04-30', 'Online', 30, 22, 'scheduled'),
(6, 1, '2024-01-29', '2024-04-15', 'Tech Center, Room 201', 35, 31, 'ongoing'),
(7, 1, '2024-02-05', '2024-03-31', 'Tech Center, Room 102', 25, 19, 'scheduled'),
(8, 1, '2024-03-01', '2024-06-30', 'Online', 25, 8, 'scheduled');

INSERT INTO inquiries (name, email, phone, inquiry_type, message, status, created_at) VALUES
('John Smith', 'john.smith@email.com', '+1-555-0101', 'course_information', 'I am interested in the Web Development course. Can you provide more details about the curriculum and schedule?', 'new', NOW()),
('Sarah Johnson', 'sarah.johnson@email.com', '+1-555-0102', 'certification', 'Do your certifications count towards AWS certification? I am planning to take the AWS Solutions Architect exam.', 'new', NOW()),
('Mike Davis', 'mike.davis@email.com', '+1-555-0103', 'technical_support', 'I am having issues accessing the course materials. The videos are not loading properly.', 'in_progress', NOW()),
('Emily Wilson', 'emily.wilson@email.com', '+1-555-0104', 'job_placement', 'After completing the Full Stack course, what kind of job opportunities are available?', 'new', NOW()),
('Robert Brown', 'robert.brown@email.com', '+1-555-0105', 'course_information', 'Can I get a refund if I am not satisfied with the course within the first week?', 'resolved', NOW());
