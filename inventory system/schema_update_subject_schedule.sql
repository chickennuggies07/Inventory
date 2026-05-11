-- Run this if you already imported schema.sql before the subject schedule update.
-- In phpMyAdmin: select your DB -> Import -> choose this file.

ALTER TABLE preventive_maintenance
  ADD COLUMN subject VARCHAR(160) NULL AFTER status,
  ADD COLUMN instructor VARCHAR(160) NULL AFTER subject,
  ADD COLUMN section VARCHAR(80) NULL AFTER instructor;

