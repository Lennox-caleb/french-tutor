-- BICOFISE Tutor Image Migration
-- Run after existing database.sql

USE french_tutor;

-- Add tutor_image field to about_content table
INSERT IGNORE INTO about_content (section_key, title, content)
VALUES ('tutor_image', 'Tutor/About Photo', '');

-- Add badge label setting
INSERT IGNORE INTO about_content (section_key, title, content)
VALUES ('badge_label', 'Credential Badge Label', 'DELF Certified Examiner');
