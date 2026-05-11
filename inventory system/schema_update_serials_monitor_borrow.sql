-- Run once on existing databases (after schema.sql / equipment update).
-- phpMyAdmin: select DB -> Import -> this file.

ALTER TABLE computers
  ADD COLUMN mouse_serial VARCHAR(120) NULL AFTER mouse_spec,
  ADD COLUMN keyboard_serial VARCHAR(120) NULL AFTER keyboard_spec,
  ADD COLUMN avr_serial VARCHAR(120) NULL AFTER avr_spec,
  ADD COLUMN system_unit_serial VARCHAR(120) NULL AFTER system_unit_spec,
  ADD COLUMN monitor VARCHAR(120) NULL AFTER system_unit_serial,
  ADD COLUMN monitor_spec TEXT NULL AFTER monitor,
  ADD COLUMN monitor_serial VARCHAR(120) NULL AFTER monitor_spec;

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
