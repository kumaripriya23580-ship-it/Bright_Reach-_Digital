CREATE DATABASE IF NOT EXISTS digital_marketing_agency
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE digital_marketing_agency;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NULL,
  company_name VARCHAR(150) NULL,
  service VARCHAR(100) NOT NULL,
  budget VARCHAR(50) NULL,
  message TEXT NOT NULL,
  status ENUM('New','Contacted','In Progress','Converted','Rejected') NOT NULL DEFAULT 'New',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_inquiries_email (email),
  INDEX idx_inquiries_status (status),
  INDEX idx_inquiries_created (created_at)
) ENGINE=InnoDB;

-- Create the first admin account with the one-time setup script:
-- php scripts/create_admin.php admin "ChangeThisPassword123!"
