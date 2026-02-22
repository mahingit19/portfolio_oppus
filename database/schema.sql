-- Portfolio Database Schema
-- Run this SQL in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS `portfolio_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portfolio_db`;

-- Users table (Admin)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Settings table (Site-wide settings)
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Projects table
CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(200) NOT NULL UNIQUE,
    `description` TEXT DEFAULT NULL,
    `short_description` VARCHAR(500) DEFAULT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `category` VARCHAR(100) DEFAULT NULL,
    `technologies` VARCHAR(500) DEFAULT NULL,
    `live_url` VARCHAR(500) DEFAULT NULL,
    `github_url` VARCHAR(500) DEFAULT NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `sort_order` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Skills table
CREATE TABLE IF NOT EXISTS `skills` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `percentage` INT DEFAULT 0,
    `category` VARCHAR(100) DEFAULT 'General',
    `icon` VARCHAR(100) DEFAULT NULL,
    `sort_order` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Services table
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `icon` VARCHAR(100) DEFAULT NULL,
    `sort_order` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Experience table
CREATE TABLE IF NOT EXISTS `experiences` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `company` VARCHAR(200) DEFAULT NULL,
    `location` VARCHAR(200) DEFAULT NULL,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `is_current` TINYINT(1) DEFAULT 0,
    `description` TEXT DEFAULT NULL,
    `type` ENUM('work','education') DEFAULT 'work',
    `sort_order` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Testimonials table
CREATE TABLE IF NOT EXISTS `testimonials` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_name` VARCHAR(150) NOT NULL,
    `client_position` VARCHAR(200) DEFAULT NULL,
    `client_company` VARCHAR(200) DEFAULT NULL,
    `client_image` VARCHAR(255) DEFAULT NULL,
    `content` TEXT NOT NULL,
    `rating` INT DEFAULT 5,
    `sort_order` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Messages table (Contact Form)
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(200) NOT NULL,
    `subject` VARCHAR(300) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert Default Admin User (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`) VALUES
('Admin', 'admin@portfolio.com', '$2y$10$N.B65c3LGl49RS4itofUdOwE8XZCq7cZdF0xo6thgrSIDd/3BLZQy');

-- Insert Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'John Doe'),
('site_tagline', 'Full Stack Web Developer'),
('hero_title', 'Hi, I\'m <span class="gradient-text">John Doe</span>'),
('hero_subtitle', 'Full Stack Web Developer | Creative Problem Solver'),
('hero_description', 'I craft beautiful, performant web experiences with clean code and modern technologies. Let\'s build something amazing together.'),
('hero_image', ''),
('about_title', 'About Me'),
('about_description', 'I am a passionate full-stack web developer with expertise in building modern web applications. With deep knowledge of PHP, JavaScript, and modern frameworks, I create elegant solutions for complex problems. My approach combines clean architecture with stunning design to deliver exceptional user experiences.'),
('about_image', ''),
('about_experience_years', '5+'),
('about_projects_completed', '50+'),
('about_happy_clients', '30+'),
('about_awards', '10+'),
('resume_url', ''),
('email', 'hello@johndoe.com'),
('phone', '+1 234 567 890'),
('address', 'New York, USA'),
('github_url', 'https://github.com'),
('linkedin_url', 'https://linkedin.com'),
('twitter_url', 'https://twitter.com'),
('facebook_url', ''),
('instagram_url', ''),
('youtube_url', ''),
('footer_text', '© 2026 John Doe. Crafted with passion.'),
('meta_description', 'Professional portfolio of John Doe - Full Stack Web Developer specializing in PHP, JavaScript and modern web technologies.'),
('meta_keywords', 'web developer, PHP developer, full stack, portfolio, freelancer');

-- Insert Sample Skills
INSERT INTO `skills` (`name`, `percentage`, `category`, `icon`, `sort_order`) VALUES
('PHP', 95, 'Backend', 'fab fa-php', 1),
('JavaScript', 90, 'Frontend', 'fab fa-js-square', 2),
('HTML5', 95, 'Frontend', 'fab fa-html5', 3),
('CSS3', 90, 'Frontend', 'fab fa-css3-alt', 4),
('MySQL', 88, 'Backend', 'fas fa-database', 5),
('jQuery', 85, 'Frontend', 'fas fa-code', 6),
('Bootstrap', 92, 'Frontend', 'fab fa-bootstrap', 7),
('Git', 85, 'Tools', 'fab fa-git-alt', 8),
('React', 75, 'Frontend', 'fab fa-react', 9),
('Node.js', 70, 'Backend', 'fab fa-node-js', 10);

-- Insert Sample Services
INSERT INTO `services` (`title`, `description`, `icon`, `sort_order`) VALUES
('Web Development', 'Building responsive, high-performance websites and web applications using modern technologies and best practices.', 'fas fa-code', 1),
('UI/UX Design', 'Creating intuitive and visually stunning user interfaces that provide exceptional user experiences across all devices.', 'fas fa-paint-brush', 2),
('API Development', 'Designing and building robust RESTful APIs that power web and mobile applications with scalable architecture.', 'fas fa-server', 3),
('Database Design', 'Architecting efficient database solutions with optimized queries and proper indexing for maximum performance.', 'fas fa-database', 4),
('E-Commerce Solutions', 'Developing complete online store solutions with secure payment gateways, inventory management, and analytics.', 'fas fa-shopping-cart', 5),
('Maintenance & Support', 'Providing ongoing technical support, security updates, performance optimization, and feature enhancements.', 'fas fa-tools', 6);

-- Insert Sample Projects
INSERT INTO `projects` (`title`, `slug`, `description`, `short_description`, `category`, `technologies`, `live_url`, `github_url`, `is_featured`, `sort_order`) VALUES
('E-Commerce Platform', 'e-commerce-platform', 'A complete e-commerce solution with product management, shopping cart, payment integration, and admin dashboard. Built with PHP MVC architecture and modern frontend technologies.', 'Full-featured online store with admin panel', 'Web Application', 'PHP, MySQL, Bootstrap, jQuery, Stripe API', 'https://example.com', 'https://github.com', 1, 1),
('Task Management App', 'task-management-app', 'A collaborative project management tool featuring real-time updates, team assignments, progress tracking, and reporting dashboards.', 'Collaborative project management tool', 'Web Application', 'PHP, MySQL, JavaScript, REST API', 'https://example.com', 'https://github.com', 1, 2),
('Restaurant Website', 'restaurant-website', 'A modern restaurant website with online ordering, table reservations, menu management, and customer reviews integration.', 'Modern restaurant with online ordering', 'Website', 'PHP, HTML, CSS, JavaScript, Bootstrap', 'https://example.com', 'https://github.com', 1, 3),
('Blog Platform', 'blog-platform', 'A feature-rich blogging platform with markdown support, SEO optimization, comment system, and social media integration.', 'Feature-rich blogging platform', 'Web Application', 'PHP, MySQL, JavaScript, Markdown', 'https://example.com', 'https://github.com', 0, 4),
('Real Estate Portal', 'real-estate-portal', 'A comprehensive real estate listing portal with advanced search, virtual tours, agent profiles, and mortgage calculator.', 'Property listing and search portal', 'Web Application', 'PHP, MySQL, Bootstrap, Google Maps API', 'https://example.com', 'https://github.com', 0, 5),
('Fitness Tracker', 'fitness-tracker', 'A health and fitness tracking application with workout plans, nutrition logging, progress charts, and goal setting features.', 'Health and fitness tracking app', 'Web Application', 'PHP, MySQL, Chart.js, Bootstrap', 'https://example.com', 'https://github.com', 0, 6);

-- Insert Sample Experiences
INSERT INTO `experiences` (`title`, `company`, `location`, `start_date`, `end_date`, `is_current`, `description`, `type`, `sort_order`) VALUES
('Senior Web Developer', 'Tech Solutions Inc.', 'New York, USA', '2023-01-01', NULL, 1, 'Leading development of enterprise web applications. Managing a team of 5 developers. Implementing CI/CD pipelines and code review processes.', 'work', 1),
('Full Stack Developer', 'Digital Agency Co.', 'San Francisco, USA', '2021-03-01', '2022-12-31', 0, 'Developed 20+ client websites and web applications. Implemented responsive designs and optimized performance. Collaborated with design and marketing teams.', 'work', 2),
('Junior Web Developer', 'StartUp Hub', 'Remote', '2019-06-01', '2021-02-28', 0, 'Built and maintained PHP web applications. Worked with MySQL databases and REST APIs. Participated in agile development sprints.', 'work', 3),
('BSc in Computer Science', 'University of Technology', 'New York, USA', '2015-09-01', '2019-05-31', 0, 'Graduated with honors. Specialized in Software Engineering and Web Technologies. Dean\'s List for 6 semesters.', 'education', 4),
('Web Development Bootcamp', 'Code Academy', 'Online', '2019-01-01', '2019-05-31', 0, 'Intensive 20-week full-stack web development program covering modern technologies and best practices.', 'education', 5);

-- Insert Sample Testimonials
INSERT INTO `testimonials` (`client_name`, `client_position`, `client_company`, `content`, `rating`, `sort_order`) VALUES
('Sarah Johnson', 'CEO', 'Tech Startup Inc.', 'Exceptional work! The e-commerce platform exceeded our expectations. Clean code, beautiful design, and delivered on time. Highly recommended!', 5, 1),
('Michael Chen', 'Product Manager', 'Digital Solutions', 'An incredibly talented developer. The attention to detail and problem-solving skills are outstanding. Our project was in great hands.', 5, 2),
('Emily Davis', 'Marketing Director', 'Creative Agency', 'The website redesign transformed our online presence. Traffic increased by 150% and conversions doubled. Truly impressive results!', 5, 3);
