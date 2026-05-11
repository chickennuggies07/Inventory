-- Computer Laboratory Inventory System schema
-- MySQL / MariaDB

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) NULL,
  email VARCHAR(160) NULL,
  avatar_path VARCHAR(255) NULL,
  role VARCHAR(30) NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS laboratories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  location VARCHAR(120) NULL,
  image_path VARCHAR(255) NULL,
  status ENUM('in_use','available') NOT NULL DEFAULT 'available',
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS computers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  asset_tag VARCHAR(60) NOT NULL UNIQUE,
  laboratory_id INT NULL,
  status ENUM('in_use','under_maintenance','storage','critically_damaged') NOT NULL DEFAULT 'storage',
  brand VARCHAR(80) NULL,
  model VARCHAR(120) NULL,
  serial_no VARCHAR(120) NULL,
  acquired_date DATE NULL,
  mouse VARCHAR(120) NULL,
  mouse_spec TEXT NULL,
  mouse_serial VARCHAR(120) NULL,
  keyboard VARCHAR(120) NULL,
  keyboard_spec TEXT NULL,
  keyboard_serial VARCHAR(120) NULL,
  avr VARCHAR(120) NULL,
  avr_spec TEXT NULL,
  avr_serial VARCHAR(120) NULL,
  system_unit VARCHAR(120) NULL,
  system_unit_spec TEXT NULL,
  system_unit_serial VARCHAR(120) NULL,
  monitor VARCHAR(120) NULL,
  monitor_spec TEXT NULL,
  monitor_serial VARCHAR(120) NULL,
  others VARCHAR(120) NULL,
  others_spec TEXT NULL,
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_computers_laboratory
    FOREIGN KEY (laboratory_id) REFERENCES laboratories(id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS computer_borrows (
  id INT AUTO_INCREMENT PRIMARY KEY,
  computer_id INT NOT NULL,
  borrower_name VARCHAR(160) NOT NULL,
  borrowed_at DATETIME NOT NULL,
  purpose TEXT NULL,
  returned_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_borrow_computer
    FOREIGN KEY (computer_id) REFERENCES computers(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS inventory_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(80) NULL,
  quantity INT NOT NULL DEFAULT 0,
  unit VARCHAR(30) NULL,
  location ENUM('storage','laboratory') NOT NULL DEFAULT 'storage',
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS preventive_maintenance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  computer_id INT NOT NULL,
  laboratory_id INT NULL,
  scheduled_date DATE NOT NULL,
  performed_date DATE NULL,
  status ENUM('scheduled','done','cancelled') NOT NULL DEFAULT 'scheduled',
  subject VARCHAR(160) NULL,
  instructor VARCHAR(160) NULL,
  section VARCHAR(80) NULL,
  findings TEXT NULL,
  action_taken TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pm_computer
    FOREIGN KEY (computer_id) REFERENCES computers(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT fk_pm_laboratory
    FOREIGN KEY (laboratory_id) REFERENCES laboratories(id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Note:
-- Create your first admin user by visiting setup.php after importing this schema.

