-- Fox Lab Database Schema
-- Cybersecurity Education Platform
-- Version 1.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Create Database
CREATE DATABASE IF NOT EXISTS `fox_lab` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `fox_lab`;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `avatar_url` VARCHAR(255) DEFAULT NULL,
    `role` ENUM('student', 'instructor', 'admin') DEFAULT 'student',
    `is_verified` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_email` (`email`),
    INDEX `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `blogs`
-- --------------------------------------------------------
CREATE TABLE `blogs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `category` VARCHAR(50) NOT NULL,
    `author_id` INT UNSIGNED NOT NULL,
    `author_name` VARCHAR(100) NOT NULL,
    `read_time` INT DEFAULT 5,
    `excerpt` TEXT,
    `content` LONGTEXT NOT NULL,
    `image_url` VARCHAR(255) DEFAULT NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `views` INT UNSIGNED DEFAULT 0,
    `status` ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    `published_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_category` (`category`),
    INDEX `idx_author` (`author_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_featured` (`is_featured`),
    FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `organizations`
-- --------------------------------------------------------
CREATE TABLE `organizations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `type` ENUM('school', 'enterprise', 'global', 'nonprofit') NOT NULL,
    `tagline` VARCHAR(255) DEFAULT NULL,
    `description` TEXT,
    `logo_url` VARCHAR(255) DEFAULT NULL,
    `cover_url` VARCHAR(255) DEFAULT NULL,
    `website_url` VARCHAR(255) DEFAULT NULL,
    `features_json` JSON DEFAULT NULL,
    `contact_email` VARCHAR(100) DEFAULT NULL,
    `is_partner` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_type` (`type`),
    INDEX `idx_partner` (`is_partner`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `terminologies`
-- --------------------------------------------------------
CREATE TABLE `terminologies` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `term` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `pronunciation` VARCHAR(100) DEFAULT NULL,
    `definition` TEXT NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `key_concepts_json` JSON DEFAULT NULL,
    `related_terms_json` JSON DEFAULT NULL,
    `usage_examples_json` JSON DEFAULT NULL,
    `common_threats_json` JSON DEFAULT NULL,
    `learning_resources_json` JSON DEFAULT NULL,
    `views` INT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_term` (`term`),
    INDEX `idx_category` (`category`),
    FULLTEXT INDEX `idx_search` (`term`, `definition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `projects` (Code Compiler)
-- --------------------------------------------------------
CREATE TABLE `projects` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `filename` VARCHAR(100) NOT NULL,
    `code_content` LONGTEXT,
    `language` VARCHAR(20) NOT NULL DEFAULT 'python',
    `is_public` TINYINT(1) DEFAULT 0,
    `share_token` VARCHAR(64) DEFAULT NULL,
    `last_run_at` TIMESTAMP NULL,
    `last_modified` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_language` (`language`),
    INDEX `idx_share` (`share_token`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `phishing_emails` (Phishing Simulator)
-- --------------------------------------------------------
CREATE TABLE `phishing_emails` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sender_email` VARCHAR(150) NOT NULL,
    `sender_name` VARCHAR(100) NOT NULL,
    `recipient_template` VARCHAR(150) DEFAULT 'john.doe@company.com',
    `subject` VARCHAR(255) NOT NULL,
    `body_html` LONGTEXT NOT NULL,
    `red_flags_json` JSON DEFAULT NULL,
    `is_phishing` TINYINT(1) NOT NULL,
    `difficulty` ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
    `category` VARCHAR(50) DEFAULT 'general',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_difficulty` (`difficulty`),
    INDEX `idx_phishing` (`is_phishing`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `user_sessions` (Phishing Training Progress)
-- --------------------------------------------------------
CREATE TABLE `user_sessions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `session_token` VARCHAR(64) NOT NULL,
    `session_type` ENUM('phishing', 'quiz', 'practice') NOT NULL,
    `total_items` INT DEFAULT 10,
    `completed_items` INT DEFAULT 0,
    `correct_answers` INT DEFAULT 0,
    `started_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `completed_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_token` (`session_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `security_tips`
-- --------------------------------------------------------
CREATE TABLE `security_tips` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `icon` VARCHAR(50) DEFAULT 'shield',
    `category` VARCHAR(50) DEFAULT 'general',
    `order_index` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_category` (`category`),
    INDEX `idx_order` (`order_index`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Insert Sample Data
-- --------------------------------------------------------

-- Sample Users
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
('admin', 'admin@foxlab.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('charlie_kirk', 'charlie@foxlab.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('csia_author', 'author@csia.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor');

-- Sample Organizations
INSERT INTO `organizations` (`name`, `type`, `tagline`, `description`, `features_json`) VALUES
('CSIA', 'school', 'Cybersecurity Intelligence Alliance', 'Leading cybersecurity education organization focused on training the next generation of security professionals.', '["500+ Member Companies", "Industrial Automation Focus", "Professional Certification"]'),
('CISCO', 'enterprise', 'Networking Technology Leader', 'Global leader in networking infrastructure and cybersecurity solutions for enterprises worldwide.', '["Networking Infrastructure", "Cybersecurity Solutions", "Cloud Technologies"]'),
('GDG', 'global', 'Google Developers Group on Campus', 'Student-led developer community focused on Google technologies and modern development practices.', '["Student Developer Community", "Google Technologies", "Regular Workshops & Events"]');

-- Sample Blog Posts
INSERT INTO `blogs` (`title`, `slug`, `category`, `author_id`, `author_name`, `read_time`, `excerpt`, `content`, `is_featured`, `status`, `published_at`) VALUES
('The Future of Cybersecurity: Trends to Watch in 2026', 'future-cybersecurity-2026', 'Technology', 3, 'CSIA', 6, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Full article content here...', 1, 'published', '2026-01-15 10:00:00'),
('The Future of Cybersecurity: Trends to Watch in 2026', 'future-cybersecurity-design', 'Design', 3, 'Access Point', 5, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.', 'Full article content here...', 0, 'published', '2025-03-12 10:00:00'),
('The Future of Cybersecurity: Trends to Watch in 2026', 'future-cybersecurity-business', 'Business', 3, 'CSIA', 7, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.', 'Full article content here...', 0, 'published', '2025-03-10 10:00:00'),
('The Future of Cybersecurity: Trends to Watch in 2026', 'future-cybersecurity-tech', 'Technology', 3, 'Access Point', 6, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.', 'Full article content here...', 0, 'published', '2025-03-08 10:00:00'),
('The Future of Cybersecurity: Trends to Watch in 2026', 'future-cybersecurity-design-2', 'Design', 3, 'CSIA', 4, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.', 'Full article content here...', 0, 'published', '2025-03-05 10:00:00'),
('The Future of Cybersecurity: Trends to Watch in 2026', 'future-cybersecurity-tech-2', 'Technology', 3, 'Access Point', 9, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.', 'Full article content here...', 0, 'published', '2025-03-03 10:00:00');

-- Sample Terminologies
INSERT INTO `terminologies` (`term`, `slug`, `pronunciation`, `definition`, `category`, `key_concepts_json`, `related_terms_json`, `usage_examples_json`, `common_threats_json`) VALUES
('API Security', 'api-security', 'ey-pee-ahy si-kyoor-i-tee', 'API Security refers to the practices, protocols, and tools used to protect Application Programming Interfaces (APIs) from malicious attacks, unauthorized access, and data breaches. It encompasses authentication, authorization, encryption, rate limiting, input validation, and monitoring to ensure that APIs remain secure throughout their lifecycle.\n\nAs APIs serve as the backbone of modern applications and facilitate communication between different software systems, securing them is critical to maintaining the integrity, confidentiality, and availability of data and services.', 'Protocols', '["Authentication & Authorization: Verifying the identity of API consumers and ensuring they have proper permissions to access specific resources.", "Rate Limiting & Throttling: Controlling the number of API requests to prevent abuse and ensure fair resource allocation.", "Input Validation: Sanitizing and validating all incoming data to prevent injection attacks and malformed requests.", "Encryption: Using TLS/SSL to encrypt data in transit and protecting sensitive information at rest."]', '["OAuth 2.0", "REST API", "JWT Token", "API Gateway", "Rate Limiting", "TLS/SSL"]', '["Example 1: Our team implemented comprehensive API security measures including OAuth 2.0 authentication and JWT tokens to protect our RESTful services.", "Example 2: The security audit revealed vulnerabilities in our API security framework, prompting immediate implementation of rate limiting and enhanced logging."]', '["Injection Attacks: SQL, NoSQL, or command injection through API endpoints.", "Broken Authentication: Weak or compromised authentication mechanisms.", "Data Exposure: Sensitive data leaked through API responses.", "DDoS Attacks: Overwhelming API endpoints with requests."]'),
('Access Control', 'access-control', 'ak-ses kuhn-trohl', 'Access Control is a security technique that regulates who or what can view or use resources in a computing environment.', 'Threats', '["Role-Based Access Control (RBAC)", "Attribute-Based Access Control (ABAC)", "Mandatory Access Control (MAC)"]', '["Authentication", "Authorization", "Identity Management"]', '["Implementing strict access control policies reduced unauthorized access attempts by 80%."]', '["Privilege Escalation", "Unauthorized Access"]'),
('Advanced Persistent Threat', 'advanced-persistent-threat', 'ad-vanst per-sis-tuhnt thret', 'An Advanced Persistent Threat (APT) is a prolonged and targeted cyberattack in which an intruder gains access to a network and remains undetected for an extended period.', 'Threats', '["Reconnaissance", "Initial Compromise", "Lateral Movement", "Data Exfiltration"]', '["Zero-Day Exploit", "Malware", "Spear Phishing"]', '["The APT campaign targeted government agencies over a period of 18 months."]', '["Nation-State Attacks", "Corporate Espionage"]'),
('Antivirus', 'antivirus', 'an-tee-vahy-ruhs', 'Antivirus software is a program designed to detect, prevent, and remove malware from computers and networks.', 'Tools', '["Signature-Based Detection", "Heuristic Analysis", "Real-Time Protection"]', '["Malware", "Firewall", "Endpoint Protection"]', '["Regular antivirus updates are essential for protection against new threats."]', '["Zero-Day Malware", "Ransomware"]'),
('Authentication', 'authentication', 'aw-then-ti-key-shuhn', 'Authentication is the process of verifying the identity of a user, device, or system before granting access to resources.', 'Protocols', '["Multi-Factor Authentication", "Biometric Authentication", "Token-Based Authentication"]', '["Authorization", "SSO", "OAuth"]', '["Implementing MFA significantly improved our authentication security."]', '["Credential Stuffing", "Brute Force Attacks"]');

-- Sample Phishing Emails
INSERT INTO `phishing_emails` (`sender_email`, `sender_name`, `subject`, `body_html`, `red_flags_json`, `is_phishing`, `difficulty`) VALUES
('security@paypa1-verification.com', 'PayPal Security Team', 'Urgent: Verify Your PayPal Account - Action Required NOW!!!', '<p>Dear Valued Customers,</p><p>We have detected unusual activity on your PayPal account. For your security, we have temporarily limited access to your account.</p><p>To restore full access to your account, please verify your identity by click the button below:</p><button style="background: #0070ba; color: white; padding: 10px 20px; border: none; cursor: pointer;">Verify Account Now</button><p>This verification must be completed within 24 hours to avoid permanent account suspension.</p><p>PayPal Security Team<br>Email: security@paypa1-verification.com<br>Reference ID: PP-012-2025-0315-7891</p>', '["Suspicious Domain: The sender domain paypal-verification.com uses a capital I instead of lowercase l to mimic PayPals official domain.", "Urgency Tactics: The email creates false urgency by threatening account suspension within 24 hours.", "Suspicious Call-to-Action: The Verify Account Now button likely leads to a malicious website designed to steal credentials."]', 1, 'easy'),
('noreply@amazon.com', 'Amazon Customer Service', 'Your Amazon Order #112-4567890-1234567 Has Shipped', '<p>Hello,</p><p>Your order has shipped and is on its way!</p><p>Order Details:<br>Order #: 112-4567890-1234567<br>Estimated Delivery: March 15, 2025</p><p>Track your package in your Amazon account.</p><p>Thank you for shopping with us!<br>Amazon Customer Service</p>', '[]', 0, 'easy');

-- Sample Security Tips
INSERT INTO `security_tips` (`title`, `description`, `icon`, `order_index`) VALUES
('Verify Sender Addresses', 'Always check the email senders address carefully. Phishers often use addresses that look similar to legitimate ones.', 'mail-check', 1),
('Think Before You Click', 'Hover over links to preview the URL before clicking. Be wary of shortened URLs or suspicious domains.', 'mouse-pointer', 2),
('Enable Two-Factor Authentication', 'Add an extra layer of security to your accounts with 2FA. This significantly reduces the risk of unauthorized access.', 'shield-check', 3);

-- Sample Projects
INSERT INTO `projects` (`user_id`, `name`, `filename`, `code_content`, `language`) VALUES
(2, 'Hello World', 'HelloWorld.py', 'def greet(name):\n    return f"Hello, {name}!"\n\nif __name__ == "__main__":\n    name = input("Enter your name: ")\n    message = greet(name)\n    print(message)\n\n# Output: Hello, [Your Name]!', 'python'),
(2, 'Calculator', 'Calculator.js', 'function add(a, b) {\n    return a + b;\n}\n\nconsole.log(add(5, 3));', 'javascript'),
(2, 'Web Scraper', 'WebScraper.py', 'import requests\nfrom bs4 import BeautifulSoup\n\nurl = "https://example.com"\nresponse = requests.get(url)\nsoup = BeautifulSoup(response.text, "html.parser")\nprint(soup.title.string)', 'python'),
(2, 'API Test', 'APITest.java', 'public class APITest {\n    public static void main(String[] args) {\n        System.out.println("API Test Running...");\n    }\n}', 'java');

COMMIT;
