-- Users table (workers and employers)
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `type` ENUM('worker', 'employer') NOT NULL,
    `phone` VARCHAR(20),
    `location` VARCHAR(100),
    `skills` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jobs table
CREATE TABLE `jobs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `employer_id` INT NOT NULL,
    `title` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `skill` VARCHAR(100) NOT NULL,
    `location` VARCHAR(100) NOT NULL,
    `salary` VARCHAR(50),
    `experience` VARCHAR(50),
    `job_type` ENUM('Full-time', 'Part-time', 'Contract', 'Internship') DEFAULT 'Full-time',
    `category` VARCHAR(100),
    `posted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`employer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Applications table
CREATE TABLE `applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `job_id` INT NOT NULL,
    `worker_id` INT NOT NULL,
    `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`worker_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Companies table
CREATE TABLE IF NOT EXISTS `companies` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `mission` TEXT,
    `culture` TEXT,
    `values` TEXT,
    `benefits` TEXT,
    `website` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Company Reviews table
CREATE TABLE IF NOT EXISTS `company_reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `worker_id` INT NOT NULL,
    `rating_culture` TINYINT NOT NULL,
    `rating_ceo` TINYINT NOT NULL,
    `rating_growth` TINYINT NOT NULL,
    `review_text` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `employer_response` TEXT,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`worker_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Company Salaries table
CREATE TABLE IF NOT EXISTS `company_salaries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `worker_id` INT NOT NULL,
    `role` VARCHAR(100) NOT NULL,
    `salary_amount` DECIMAL(12,2) NOT NULL,
    `currency` VARCHAR(10) DEFAULT 'INR',
    `experience_years` DECIMAL(4,1),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`worker_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Company Interviews table
CREATE TABLE IF NOT EXISTS `company_interviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `worker_id` INT NOT NULL,
    `role` VARCHAR(100) NOT NULL,
    `questions` TEXT,
    `experience_text` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`worker_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Feedback table for user-submitted stories
CREATE TABLE IF NOT EXISTS `feedback` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `role` ENUM('worker','employer') NOT NULL,
    `story` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Job Alert Subscribers table
CREATE TABLE IF NOT EXISTS job_alert_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact VARCHAR(100) NOT NULL,
    keywords VARCHAR(255),
    location VARCHAR(100),
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- In-app Messages table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT(1) DEFAULT 0,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
); 