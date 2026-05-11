-- Run this if you already imported schema.sql before the equipment update.
-- In phpMyAdmin: select your DB (e.g. lab_inventory) -> Import -> choose this file.

ALTER TABLE computers
  ADD COLUMN mouse VARCHAR(120) NULL AFTER acquired_date,
  ADD COLUMN mouse_spec TEXT NULL AFTER mouse,
  ADD COLUMN keyboard VARCHAR(120) NULL AFTER mouse_spec,
  ADD COLUMN keyboard_spec TEXT NULL AFTER keyboard,
  ADD COLUMN avr VARCHAR(120) NULL AFTER keyboard_spec,
  ADD COLUMN avr_spec TEXT NULL AFTER avr,
  ADD COLUMN system_unit VARCHAR(120) NULL AFTER avr_spec,
  ADD COLUMN system_unit_spec TEXT NULL AFTER system_unit,
  ADD COLUMN others VARCHAR(120) NULL AFTER system_unit_spec,
  ADD COLUMN others_spec TEXT NULL AFTER others;

