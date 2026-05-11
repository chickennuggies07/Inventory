-- Run this if you already imported schema.sql before the laboratory image update.
-- In phpMyAdmin: select your DB -> Import -> choose this file.

ALTER TABLE laboratories
  ADD COLUMN image_path VARCHAR(255) NULL AFTER location;

