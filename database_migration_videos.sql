-- BICOFISE Video Gallery Migration
-- Run AFTER database_migration_service_pages.sql

USE french_tutor;

-- Dedicated videos table: supports multiple videos per service page
CREATE TABLE IF NOT EXISTS service_videos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    page_slug     VARCHAR(100) NOT NULL COMMENT 'interpretation|consultancy|translation|jobs',
    title         VARCHAR(255) NOT NULL DEFAULT '',
    caption       VARCHAR(500) DEFAULT '',
    video_type    ENUM('youtube','upload') NOT NULL DEFAULT 'youtube',
    video_url     VARCHAR(500) DEFAULT '' COMMENT 'YouTube embed URL',
    video_path    VARCHAR(500) DEFAULT '' COMMENT 'Uploaded file path relative to uploads/',
    thumbnail_path VARCHAR(500) DEFAULT '' COMMENT 'Custom thumbnail (optional)',
    sort_order    INT DEFAULT 0,
    is_active     TINYINT(1) DEFAULT 1,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (page_slug),
    INDEX idx_order (page_slug, sort_order)
);

-- Remove old single video_embed_url column from service_pages (optional - keeps backward compat)
-- ALTER TABLE service_pages DROP COLUMN video_embed_url;
-- (Leaving it so existing data isn't lost; the template now uses service_videos table)
