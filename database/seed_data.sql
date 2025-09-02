-- Seed data for Freelance Management System
USE freelance_management;

-- Insert sample skills
INSERT INTO skills (name, category) VALUES
('PHP', 'Programming'),
('JavaScript', 'Programming'),
('HTML/CSS', 'Web Development'),
('React', 'Frontend'),
('Node.js', 'Backend'),
('MySQL', 'Database'),
('Python', 'Programming'),
('Java', 'Programming'),
('Graphic Design', 'Design'),
('Logo Design', 'Design'),
('UI/UX Design', 'Design'),
('Content Writing', 'Writing'),
('Copywriting', 'Writing'),
('SEO', 'Marketing'),
('Social Media Marketing', 'Marketing'),
('Data Entry', 'Administrative'),
('Virtual Assistant', 'Administrative'),
('Translation', 'Language'),
('Video Editing', 'Multimedia'),
('Photography', 'Multimedia');

-- Insert admin user
INSERT INTO users (email, password, role, status, email_verified) VALUES
('admin@freelanceplatform.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', TRUE);

-- Insert sample client users
INSERT INTO users (email, password, role, status, email_verified) VALUES
('client1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'active', TRUE),
('client2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'active', TRUE);

-- Insert sample freelancer users
INSERT INTO users (email, password, role, status, email_verified) VALUES
('freelancer1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'freelancer', 'active', TRUE),
('freelancer2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'freelancer', 'active', TRUE);

-- Insert client profiles
INSERT INTO client_profiles (user_id, company_name, first_name, last_name, phone, description) VALUES
(2, 'Tech Solutions Inc', 'John', 'Smith', '+1234567890', 'We are a growing tech company looking for talented freelancers to help with our projects.'),
(3, 'Creative Agency', 'Sarah', 'Johnson', '+1234567891', 'A creative agency specializing in digital marketing and design solutions.');

-- Insert freelancer profiles
INSERT INTO freelancer_profiles (user_id, first_name, last_name, phone, title, description, hourly_rate, experience_level) VALUES
(4, 'Mike', 'Developer', '+1234567892', 'Full Stack Web Developer', 'Experienced web developer with 5+ years in PHP, JavaScript, and modern frameworks.', 45.00, 'expert'),
(5, 'Lisa', 'Designer', '+1234567893', 'UI/UX Designer', 'Creative designer passionate about creating beautiful and functional user interfaces.', 35.00, 'intermediate');

-- Insert freelancer skills
INSERT INTO freelancer_skills (freelancer_id, skill_id, proficiency_level) VALUES
(1, 1, 'expert'), -- Mike - PHP
(1, 2, 'advanced'), -- Mike - JavaScript
(1, 3, 'advanced'), -- Mike - HTML/CSS
(1, 4, 'intermediate'), -- Mike - React
(1, 6, 'advanced'), -- Mike - MySQL
(2, 9, 'expert'), -- Lisa - Graphic Design
(2, 10, 'advanced'), -- Lisa - Logo Design
(2, 11, 'expert'), -- Lisa - UI/UX Design
(2, 3, 'intermediate'); -- Lisa - HTML/CSS**/
