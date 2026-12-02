-- ============================================================================
-- AKSHU CAREER - Complete HRMS & Recruitment Management System
-- MySQL Database Schema & Initial Seed Data (cPanel / phpMyAdmin Ready)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:30";

-- ----------------------------------------------------------------------------
-- 1. Users & Role-Based Access Control Table
-- Default Password for all demo accounts is: Akshu@2026
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'manager', 'recruiter') NOT NULL DEFAULT 'recruiter',
  `phone` VARCHAR(30) DEFAULT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `last_login` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `phone`, `status`) VALUES
(1, 'Akshay Sharma (Director)', 'admin@akshucareer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+91-98110-10001', 'active'),
(2, 'Priya Verma (Account Manager)', 'manager@akshucareer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', '+91-98110-10002', 'active'),
(3, 'Rahul Mehta (Senior Recruiter)', 'recruiter@akshucareer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'recruiter', '+91-98110-10003', 'active'),
(4, 'Sneha Kapoor (IT Recruiter)', 'sneha@akshucareer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'recruiter', '+91-98110-10004', 'active');

-- ----------------------------------------------------------------------------
-- 2. Clients Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clients` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `company_name` VARCHAR(160) NOT NULL,
  `industry` VARCHAR(100) NOT NULL,
  `contact_person` VARCHAR(120) NOT NULL,
  `contact_email` VARCHAR(150) NOT NULL,
  `contact_phone` VARCHAR(30) DEFAULT NULL,
  `city` VARCHAR(80) DEFAULT 'Noida / NCR',
  `fee_percentage` DECIMAL(5,2) DEFAULT 8.33,
  `status` ENUM('active', 'on_hold', 'closed') DEFAULT 'active',
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_client_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `clients` (`id`, `company_name`, `industry`, `contact_person`, `contact_email`, `contact_phone`, `city`, `fee_percentage`, `status`, `created_by`) VALUES
(1, 'TechNova Systems Pvt Ltd', 'IT & SaaS', 'Vikram Malhotra', 'vikram@technovasys.in', '+91-98765-43210', 'Noida, UP', 8.33, 'active', 1),
(2, 'FinEdge Capital Services', 'BFSI & FinTech', 'Ananya Deshmukh', 'hr@finedgecap.com', '+91-98220-11223', 'Gurugram, HR', 10.00, 'active', 2),
(3, 'Apex Retail & Logistics', 'Supply Chain & E-Commerce', 'Suresh Nair', 'suresh.nair@apexretail.in', '+91-99100-55443', 'Greater Noida, UP', 8.33, 'active', 2);

-- ----------------------------------------------------------------------------
-- 3. Job Openings (JDs) Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `department` VARCHAR(100) DEFAULT 'General',
  `location` VARCHAR(100) NOT NULL,
  `min_exp` DECIMAL(4,1) NOT NULL DEFAULT 0.0,
  `max_exp` DECIMAL(4,1) NOT NULL DEFAULT 5.0,
  `salary_range` VARCHAR(80) DEFAULT 'As per market',
  `openings_count` INT NOT NULL DEFAULT 1,
  `required_skills` TEXT NOT NULL,
  `jd_description` TEXT NOT NULL,
  `assigned_recruiter_id` INT UNSIGNED DEFAULT NULL,
  `status` ENUM('open', 'urgent', 'filled', 'closed') DEFAULT 'open',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_job_client` FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_job_recruiter` FOREIGN KEY (`assigned_recruiter_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `jobs` (`id`, `client_id`, `title`, `department`, `location`, `min_exp`, `max_exp`, `salary_range`, `openings_count`, `required_skills`, `jd_description`, `assigned_recruiter_id`, `status`) VALUES
(1, 1, 'Senior Full Stack Developer (PHP / React / MySQL)', 'Engineering', 'Noida / Hybrid', 3.0, 6.0, '12 - 18 LPA', 2, 'PHP, MySQL, JavaScript, React, REST API, HTML, CSS, Git', 'Looking for an experienced Full Stack Engineer proficient in PHP 8+, MySQL query optimization, React.js frontend architecture, and RESTful API integration for enterprise SaaS products.', 3, 'urgent'),
(2, 2, 'B2B Corporate Sales Manager', 'Sales & Growth', 'Gurugram', 4.0, 8.0, '10 - 15 LPA', 3, 'B2B Sales, Enterprise Sales, CRM, Lead Generation, Negotiation, Key Account Management', 'Drive corporate client acquisition across NCR for FinTech lending solutions. Must have strong B2B enterprise sales track record, CRM pipeline discipline, and C-level negotiation skills.', 4, 'open'),
(3, 3, 'HR Generalist & Talent Acquisition Specialist', 'Human Resources', 'Greater Noida', 2.0, 5.0, '5.5 - 8.5 LPA', 1, 'Recruitment, Onboarding, Payroll, HR Policies, Attendance, Statutory Compliance, Excel', 'Manage end-to-end hiring, employee onboarding, payroll inputs, PF/ESIC compliance, and employee engagement for our Greater Noida regional hub.', 3, 'open');

-- ----------------------------------------------------------------------------
-- 4. Candidates & Parsed Resume Database Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `candidates` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(140) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `current_role` VARCHAR(140) DEFAULT NULL,
  `current_company` VARCHAR(140) DEFAULT NULL,
  `total_experience` DECIMAL(4,1) NOT NULL DEFAULT 0.0,
  `current_ctc` VARCHAR(50) DEFAULT NULL,
  `expected_ctc` VARCHAR(50) DEFAULT NULL,
  `notice_period` VARCHAR(50) DEFAULT '30 Days',
  `location` VARCHAR(100) DEFAULT NULL,
  `education` VARCHAR(200) DEFAULT NULL,
  `skills` TEXT NOT NULL,
  `summary` TEXT DEFAULT NULL,
  `work_history` TEXT DEFAULT NULL,
  `raw_resume_text` LONGTEXT DEFAULT NULL,
  `source` VARCHAR(80) DEFAULT 'Direct / Portal',
  `added_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_cand_user` FOREIGN KEY (`added_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `candidates` (`id`, `full_name`, `email`, `phone`, `current_role`, `current_company`, `total_experience`, `current_ctc`, `expected_ctc`, `notice_period`, `location`, `education`, `skills`, `summary`, `work_history`, `source`, `added_by`) VALUES
(1, 'Rohan Kulkarni', 'rohan.kulkarni@example.com', '+91-98181-22334', 'Senior PHP & React Developer', 'CloudPulse IT', 4.5, '10.5 LPA', '14.5 LPA', '15 Days', 'Noida', 'B.Tech Computer Science - AKTU', 'PHP, MySQL, React, JavaScript, REST API, Laravel, HTML, CSS, Git, AWS', 'Full stack web engineer with 4.5 years building high-traffic SaaS portals using PHP, Laravel, React, and MySQL.', 'Senior Web Developer at CloudPulse IT (2023-Present) | Software Engineer at WebCraft Solutions (2021-2023)', 'Naukri', 3),
(2, 'Meenakshi Iyer', 'meenakshi.iyer@example.com', '+91-98992-33445', 'Enterprise Sales Lead', 'PaySwift FinTech', 5.5, '9.2 LPA', '13.0 LPA', '30 Days', 'Gurugram', 'MBA Marketing - IMT Ghaziabad', 'B2B Sales, Enterprise Sales, CRM, Salesforce, Negotiation, Key Account Management, Revenue Growth', 'Result-driven B2B sales manager with 5.5 years closing SaaS & FinTech enterprise accounts in North India.', 'Enterprise Sales Lead at PaySwift FinTech (2022-Present) | Corporate Sales Executive at IndiServe (2020-2022)', 'LinkedIn', 4),
(3, 'Karan Malhotra', 'karan.hr@example.com', '+91-97170-44556', 'HR Executive', 'NexGen Logistics', 3.0, '4.8 LPA', '6.8 LPA', 'Immediate', 'Greater Noida', 'MBA HR - Amity University', 'Recruitment, Onboarding, Payroll, Statutory Compliance, Excel, HR Policies, Attendance', 'HR practitioner experienced in bulk & lateral hiring, payroll processing, and PF/ESIC compliance.', 'HR Executive at NexGen Logistics (2023-Present) | Talent Acquisition Associate at HireRight (2022-2023)', 'Referral', 3),
(4, 'Divya Sharma', 'divya.dev@example.com', '+91-98105-66778', 'Full Stack Engineer', 'ByteBridge Labs', 3.5, '8.5 LPA', '12.0 LPA', '30 Days', 'Ghaziabad', 'MCA - GGSIPU', 'JavaScript, React, Node.js, PHP, MySQL, HTML, CSS, REST API', 'Versatile web application developer specializing in responsive frontends and scalable MySQL database architectures.', 'Full Stack Engineer at ByteBridge Labs (2022-Present)', 'Naukri', 4);

-- ----------------------------------------------------------------------------
-- 5. Applications / ATS Pipeline Stages Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `applications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `candidate_id` INT UNSIGNED NOT NULL,
  `job_id` INT UNSIGNED NOT NULL,
  `stage` ENUM('Sourced', 'Screening', 'Interview', 'Offer', 'Joined', 'Rejected') NOT NULL DEFAULT 'Sourced',
  `ai_match_score` INT DEFAULT 0,
  `recruiter_notes` TEXT DEFAULT NULL,
  `assigned_to` INT UNSIGNED DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_cand_job` (`candidate_id`, `job_id`),
  CONSTRAINT `fk_app_cand` FOREIGN KEY (`candidate_id`) REFERENCES `candidates`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_app_job` FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_app_user` FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `applications` (`id`, `candidate_id`, `job_id`, `stage`, `ai_match_score`, `recruiter_notes`, `assigned_to`) VALUES
(1, 1, 1, 'Interview', 94, 'Strong PHP + React architecture skills. Technical Round 2 scheduled with client.', 3),
(2, 4, 1, 'Screening', 86, 'Good MySQL & JS fundamentals. Initial HR screening cleared.', 4),
(3, 2, 2, 'Offer', 92, 'Client approved 12.8 LPA CTC offer. Expecting acceptance by Friday.', 4),
(4, 3, 3, 'Joined', 91, 'Joined Apex Retail Greater Noida branch on 1st of month.', 3);

-- ----------------------------------------------------------------------------
-- 6. Audit / Activity Logs Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action_type` VARCHAR(60) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `activity_logs` (`user_id`, `action_type`, `description`) VALUES
(3, 'PIPELINE', 'Moved Rohan Kulkarni to Interview stage for Senior Full Stack Developer'),
(4, 'OFFER', 'Generated client offer status for Meenakshi Iyer at FinEdge Capital'),
(3, 'JOINED', 'Marked Karan Malhotra as Joined at Apex Retail & Logistics');

COMMIT;
