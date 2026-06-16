<?php
require_once __DIR__ . '/config.php';

// Sanitize output
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Sanitize input
function clean(string $str): string {
    return trim(strip_tags($str));
}

// Get setting
function getSetting(string $key, string $default = ''): string {
    $db = getDB();
    $stmt = $db->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['setting_value'] : $default;
}

// Get about content
function getAboutSection(string $key): array {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM about_content WHERE section_key = ?');
    $stmt->execute([$key]);
    return $stmt->fetch() ?: ['title' => '', 'content' => ''];
}

// Get active hero slides
function getHeroSlides(): array {
    $db = getDB();
    $stmt = $db->query('SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC');
    return $stmt->fetchAll();
}

// Get active services
function getServices(): array {
    $db = getDB();
    $stmt = $db->query('SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC');
    return $stmt->fetchAll();
}

// Get active testimonials
function getTestimonials(): array {
    $db = getDB();
    $stmt = $db->query('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC');
    return $stmt->fetchAll();
}

// Validate email
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Format multiline content
function formatContent(string $text): string {
    return nl2br(e($text));
}

// Get image URL or empty string
function getImageUrl(?string $path): string {
    if (!empty($path)) {
        return UPLOAD_URL . $path;
    }
    return '';
}

// Flash message helper
function setFlash(string $type, string $message): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Get all service pages for admin list
function getAllServicePages(): array {
    $db = getDB();
    return $db->query('SELECT * FROM service_pages ORDER BY id ASC')->fetchAll();
}

// Get single service page by slug
function getServicePage(string $slug): ?array {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM service_pages WHERE page_slug = ?');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

// Save (insert or update) a service page
function saveServicePage(array $data): void {
    $db = getDB();
    $existing = getServicePage($data['page_slug']);
    if ($existing) {
        $stmt = $db->prepare('UPDATE service_pages SET
            page_title=?, hero_heading=?, hero_subheading=?,
            intro_title=?, intro_body=?, section2_title=?, section2_body=?,
            section3_title=?, section3_body=?, features=?,
            cta_text=?, cta_url=?, video_embed_url=?,
            image1_path=?, image2_path=?, image3_path=?,
            meta_title=?, meta_description=?, is_active=?
            WHERE page_slug=?');
        $stmt->execute([
            $data['page_title'], $data['hero_heading'], $data['hero_subheading'],
            $data['intro_title'], $data['intro_body'], $data['section2_title'], $data['section2_body'],
            $data['section3_title'], $data['section3_body'], $data['features'],
            $data['cta_text'], $data['cta_url'], $data['video_embed_url'],
            $data['image1_path'], $data['image2_path'], $data['image3_path'],
            $data['meta_title'], $data['meta_description'], $data['is_active'],
            $data['page_slug']
        ]);
    } else {
        $stmt = $db->prepare('INSERT INTO service_pages
            (page_slug, page_title, hero_heading, hero_subheading,
             intro_title, intro_body, section2_title, section2_body,
             section3_title, section3_body, features,
             cta_text, cta_url, video_embed_url,
             image1_path, image2_path, image3_path,
             meta_title, meta_description, is_active)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            $data['page_slug'], $data['page_title'], $data['hero_heading'], $data['hero_subheading'],
            $data['intro_title'], $data['intro_body'], $data['section2_title'], $data['section2_body'],
            $data['section3_title'], $data['section3_body'], $data['features'],
            $data['cta_text'], $data['cta_url'], $data['video_embed_url'],
            $data['image1_path'], $data['image2_path'], $data['image3_path'],
            $data['meta_title'], $data['meta_description'], $data['is_active']
        ]);
    }
}

// ── Video Gallery Functions ──────────────────────────────────────────────────

/** Return all active videos for a service page, ordered by sort_order */
function getServiceVideos(string $slug): array {
    $db = getDB();
    $stmt = $db->prepare(
        'SELECT * FROM service_videos WHERE page_slug = ? AND is_active = 1 ORDER BY sort_order ASC, id ASC'
    );
    $stmt->execute([$slug]);
    return $stmt->fetchAll();
}

/** Return all videos for admin (including inactive) */
function getServiceVideosAdmin(string $slug): array {
    $db = getDB();
    $stmt = $db->prepare(
        'SELECT * FROM service_videos WHERE page_slug = ? ORDER BY sort_order ASC, id ASC'
    );
    $stmt->execute([$slug]);
    return $stmt->fetchAll();
}

/** Insert a new video row */
function insertServiceVideo(array $d): int {
    $db = getDB();
    $stmt = $db->prepare(
        'INSERT INTO service_videos
         (page_slug, title, caption, video_type, video_url, video_path, thumbnail_path, sort_order, is_active)
         VALUES (?,?,?,?,?,?,?,?,?)'
    );
    $stmt->execute([
        $d['page_slug'], $d['title'], $d['caption'], $d['video_type'],
        $d['video_url'], $d['video_path'], $d['thumbnail_path'],
        $d['sort_order'], $d['is_active'],
    ]);
    return (int)$db->lastInsertId();
}

/** Update an existing video row */
function updateServiceVideo(int $id, array $d): void {
    $db = getDB();
    $stmt = $db->prepare(
        'UPDATE service_videos SET
         title=?, caption=?, video_type=?, video_url=?, video_path=?,
         thumbnail_path=?, sort_order=?, is_active=?
         WHERE id=?'
    );
    $stmt->execute([
        $d['title'], $d['caption'], $d['video_type'], $d['video_url'],
        $d['video_path'], $d['thumbnail_path'], $d['sort_order'], $d['is_active'],
        $id,
    ]);
}

/** Delete a video row */
function deleteServiceVideo(int $id): void {
    $db = getDB();
    $db->prepare('DELETE FROM service_videos WHERE id = ?')->execute([$id]);
}

/** Convert any YouTube URL to embed URL */
function youtubeToEmbed(string $url): string {
    $url = trim($url);
    if (empty($url)) return '';
    if (strpos($url, 'youtube.com/embed/') !== false) return $url;
    if (preg_match('#youtu\.be/([a-zA-Z0-9_-]+)#', $url, $m))
        return 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&modestbranding=1';
    if (preg_match('#[?&]v=([a-zA-Z0-9_-]+)#', $url, $m))
        return 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&modestbranding=1';
    return $url;
}

/** Get YouTube video ID from any YT URL */
function youtubeId(string $url): string {
    if (preg_match('#youtu\.be/([a-zA-Z0-9_-]+)#', $url, $m)) return $m[1];
    if (preg_match('#[?&]v=([a-zA-Z0-9_-]+)#', $url, $m))       return $m[1];
    if (preg_match('#embed/([a-zA-Z0-9_-]+)#', $url, $m))        return $m[1];
    return '';
}

/** Upload a video file and return its path relative to uploads/ */
function handleVideoUpload(string $field): string {
    if (empty($_FILES[$field]['tmp_name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return '';
    $tmp  = $_FILES[$field]['tmp_name'];
    $size = $_FILES[$field]['size'];
    if ($size > 256 * 1024 * 1024) return ''; // 256 MB cap

    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $realMime = $finfo->file($tmp);
    $allowed  = [
        'video/mp4'       => 'mp4',
        'video/webm'      => 'webm',
        'video/ogg'       => 'ogv',
        'video/quicktime' => 'mov',
    ];
    if (!isset($allowed[$realMime])) return '';

    $ext  = $allowed[$realMime];
    $name = 'vid_' . bin2hex(random_bytes(10)) . '.' . $ext;
    $dir  = UPLOAD_DIR . 'videos/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (move_uploaded_file($tmp, $dir . $name)) return 'videos/' . $name;
    return '';
}

/** Upload a thumbnail image and return its path relative to uploads/ */
function handleThumbUpload(string $field): string {
    if (empty($_FILES[$field]['tmp_name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return '';
    $tmp      = $_FILES[$field]['tmp_name'];
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $realMime = $finfo->file($tmp);
    $allowed  = ['image/jpeg' => 'jpg','image/png' => 'png','image/webp' => 'webp'];
    if (!isset($allowed[$realMime])) return '';
    $ext  = $allowed[$realMime];
    $name = 'thumb_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dir  = UPLOAD_DIR . 'videos/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (move_uploaded_file($tmp, $dir . $name)) return 'videos/' . $name;
    return '';
}
