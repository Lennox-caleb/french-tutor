-- French Tutor Website Database Setup
-- Run this file in your MySQL client or phpMyAdmin

CREATE DATABASE IF NOT EXISTS french_tutor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE french_tutor;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (username: admin, password: Admin@1234)
INSERT INTO admin_users (username, password_hash) VALUES
('admin', '$2y$12$Qp/2GRbh9Pl0Wg5ztOiLGuRFfkK57lYdlddnM6L.gJKgYYYYzv98C');

-- Hero slides table
CREATE TABLE IF NOT EXISTS hero_slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(500),
    button_text VARCHAR(100) DEFAULT 'Book a Lesson',
    button_url VARCHAR(255) DEFAULT 'contact.php',
    image_path VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO hero_slides (title, subtitle, button_text, button_url, image_path, sort_order) VALUES
('Speak French with Confidence', 'Personalized lessons crafted for every level  from first words to fluent conversation.', 'Book a Free Trial', 'contact.php', '', 1),
('Learn French the Natural Way', 'Immersive, communicative teaching that makes language feel like second nature.', 'Explore Services', 'services.php', '', 2),
('Your French Journey Starts Here', 'Expert guidance, warm encouragement, and lessons that actually stick.', 'Meet Your Tutor', 'about.php', '', 3);

-- About page content
CREATE TABLE IF NOT EXISTS about_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_key VARCHAR(100) NOT NULL UNIQUE,
    title VARCHAR(255),
    content TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO about_content (section_key, title, content) VALUES
('story', 'My Story', 'Born in Lyon, France, I grew up surrounded by the beauty of the French language  its rhythm, its nuance, its warmth. After completing my Master''s in French Linguistics at the Université de Paris, I moved abroad and discovered a passion that would define my career: helping people fall in love with French just as I had.

For over a decade, I''ve had the privilege of guiding students through their French journeys  from tentative first greetings to confident, flowing conversations. Each student brings a unique story, and I believe great teaching begins with listening.'),
('philosophy', 'Teaching Philosophy', 'Language is not a list of rules to memorize  it''s a living, breathing means of connection. My approach blends structured grammar foundations with natural, communicative practice. I create a relaxed, encouraging environment where making mistakes is part of the process, and progress is always celebrated.

I draw from the CEFR framework while keeping lessons dynamic, culturally rich, and genuinely enjoyable. Whether you''re preparing for the DELF exam or planning a trip to Paris, your lessons are shaped entirely around your goals.'),
('qualifications', 'Qualifications & Experience', '• Master''s in French Linguistics  Université de Paris\n• DELF/DALF Certified Examiner\n• 12+ Years of Teaching Experience\n• 500+ Students Taught Worldwide\n• Specialist in Business French & Exam Preparation\n• Former Lecturer at Alliance Française'),
('hero_name', 'Tutor Name', 'Sophie Marchand'),
('hero_tagline', 'Tagline', 'Certified French Tutor & Language Coach');

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    features TEXT COMMENT 'JSON array of feature strings',
    price VARCHAR(100),
    duration VARCHAR(100),
    icon VARCHAR(50) DEFAULT '',
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO services (title, description, features, price, duration, icon, is_featured, sort_order) VALUES
('Beginner French', 'Start your French journey with a solid, confident foundation. Perfect for complete beginners or those returning after a long break.', '["Alphabet & pronunciation","Essential vocabulary","Basic grammar structures","Everyday phrases & greetings","Cultural context & etiquette"]', '$35', '60 min', '', 0, 1),
('Conversational French', 'Break through the intermediate plateau and start speaking naturally. Focus is on fluency, confidence, and real-world communication.', '["Fluid everyday conversation","Advanced vocabulary building","Idiomatic expressions","French culture & current events","Pronunciation refinement"]', '$45', '60 min', '', 1, 2),
('Exam Preparation', 'Targeted, strategic preparation for DELF, DALF, TCF, or TEF examinations with a certified examiner.', '["Full exam format walkthrough","Past paper practice","Time management strategies","Written & oral expression coaching","Mock exam sessions"]', '$55', '90 min', '', 0, 3),
('Business French', 'Professional French for the workplace  presentations, emails, meetings, and negotiations.', '["Professional vocabulary & tone","Email & report writing","Meeting & negotiation language","Industry-specific terminology","LinkedIn & CV in French"]', '$60', '60 min', '', 0, 4),
('French for Kids', 'Fun, playful lessons designed for young learners aged 5–14. Games, songs, and stories make language learning an adventure.', '["Age-appropriate curriculum","Songs, games & storytelling","Reading & writing fundamentals","Building confidence early","Parent progress updates"]', '$30', '45 min', '', 0, 5),
('Intensive Immersion', 'Accelerated learning for those with a deadline  travel, relocation, or a big event. Flexible scheduling, rapid results.', '["Daily or multi-day sessions","Custom fast-track curriculum","Real-world scenario practice","Cultural immersion content","Rapid progress tracking"]', '$200', '5 hrs/week', '', 0, 6);

-- Contact submissions table
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    ip_address VARCHAR(45),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(100),
    rating TINYINT DEFAULT 5,
    quote TEXT NOT NULL,
    avatar_initials VARCHAR(5),
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0
);

INSERT INTO testimonials (name, location, rating, quote, avatar_initials, sort_order) VALUES
('Emma R.', 'London, UK', 5, 'Sophie has completely transformed my relationship with French. I went from dreading conversations to actually enjoying them. Her patience and warmth make every lesson feel effortless.', 'ER', 1),
('James T.', 'Toronto, Canada', 5, 'I passed my DELF B2 on the first attempt thanks to Sophie''s targeted exam prep. Her insight as a certified examiner is invaluable  she knows exactly what examiners look for.', 'JT', 2),
('Amara K.', 'Nairobi, Kenya', 5, 'The online lessons are incredibly well-structured. Sophie adapts to your pace perfectly, and her cultural insights bring the language to life. I feel like I''m actually in France!', 'AK', 3),
('Daniel M.', 'New York, USA', 5, 'I needed Business French quickly for a new role. Sophie had me presenting confidently in French within six weeks. Absolutely worth every session.', 'DM', 4),
('Chloé B.', 'Brussels, Belgium', 5, 'My daughter absolutely loves her lessons. She went from shy to excited about French homework. Sophie has a real gift for making children feel capable and confident.', 'CB', 5);

-- Site settings table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_title', 'Sophie Marchand  French Tutor'),
('contact_email', 'hello@sophiemarchand.com'),
('phone', '+1 (555) 234-5678'),
('location', 'Online & Paris, France'),
('instagram', '#'),
('facebook', '#'),
('linkedin', '#');
