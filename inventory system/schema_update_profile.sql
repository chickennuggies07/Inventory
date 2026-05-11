-- Run this if you already imported schema.sql before the profile update.
-- In phpMyAdmin: select your DB -> Import -> choose this file.

ALTER TABLE users
  ADD COLUMN full_name VARCHAR(120) NULL AFTER password_hash,
  ADD COLUMN email VARCHAR(160) NULL AFTER full_name,
  ADD COLUMN avatar_path VARCHAR(255) NULL AFTER email;

