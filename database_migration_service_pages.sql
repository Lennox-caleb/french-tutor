-- BICOFISE Service Pages Migration
-- Run this after existing database.sql

USE french_tutor;

-- Service pages table: stores editable content for each of the 4 service pages
CREATE TABLE IF NOT EXISTS service_pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_slug VARCHAR(100) NOT NULL UNIQUE COMMENT 'interpretation|consultancy|translation|jobs',
    page_title VARCHAR(255) NOT NULL,
    hero_heading VARCHAR(255),
    hero_subheading TEXT,
    intro_title VARCHAR(255),
    intro_body TEXT,
    section2_title VARCHAR(255),
    section2_body TEXT,
    section3_title VARCHAR(255),
    section3_body TEXT,
    features TEXT COMMENT 'JSON array of feature strings',
    cta_text VARCHAR(255),
    cta_url VARCHAR(255) DEFAULT 'contact.php',
    video_embed_url VARCHAR(500) COMMENT 'YouTube embed URL',
    image1_path VARCHAR(500),
    image2_path VARCHAR(500),
    image3_path VARCHAR(500),
    meta_title VARCHAR(255),
    meta_description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO service_pages (page_slug, page_title, hero_heading, hero_subheading, intro_title, intro_body, section2_title, section2_body, section3_title, section3_body, features, cta_text, cta_url, video_embed_url, meta_title, meta_description) VALUES

('interpretation', 'BICOFISE Interpretation Services',
'Professional Interpretation Services', 'Bridging languages, connecting worlds — from conference halls to courtrooms, we deliver precision interpretation in real time.',
'What We Offer', 'BICOFISE Interpretation Services provides expert simultaneous, consecutive, and whispered interpretation for conferences, legal proceedings, medical appointments, diplomatic events, and business negotiations. Our certified interpreters are fluent across French, English, Swahili, and other African languages.',
'Our Interpretation Modes', 'Simultaneous Interpretation: Our interpreters deliver real-time spoken translation in a sound-proof booth or via wireless systems — ideal for large conferences and international events.\n\nConsecutive Interpretation: The speaker pauses periodically and the interpreter renders the message — preferred for legal proceedings, diplomatic meetings, and interviews.\n\nWhispered Interpretation (Chuchotage): The interpreter sits beside the listener and whispers the translation — perfect for small groups or VIP delegates.',
'Why Choose BICOFISE?', 'Every interpreter we field is a trained language professional with subject-matter expertise. We prepare thoroughly for every assignment — reviewing terminology, briefing materials, and glossaries — so your event runs flawlessly.',
'["Simultaneous & Consecutive Interpretation","Conference & Event Interpretation","Legal & Court Interpretation","Medical Interpretation","Diplomatic & Government Interpretation","Community Interpretation","Remote Video Interpretation (VRI)","Whispered Interpretation (Chuchotage)"]',
'Request an Interpreter', 'contact.php', '',
'BICOFISE Interpretation Services | BICOFISE LTD', 'Professional interpretation services in French, English, Swahili and more. Simultaneous, consecutive, and remote interpretation for conferences, legal, and business events.'),

('consultancy', 'BICOFISE Consultancy — BA.Theo & BA.Phl Fields',
'Consultancy in Theology & Philosophy', 'Expert guidance at the intersection of faith, reason, and practice — for institutions, researchers, and individuals navigating complex ethical and theological landscapes.',
'Our Consultancy Services', 'BICOFISE Consultancy specialises in advisory and academic consultancy within the BA.Theology and BA.Philosophy disciplines. We work with churches, NGOs, educational institutions, and individuals seeking structured guidance on theological ethics, philosophical reasoning, academic writing, and curriculum development.',
'Theology Consultancy (BA.Theo)', 'We provide expert consultancy for theological research, church programmes, seminary curriculum design, faith-based organisational strategy, and ethical advisory for religious institutions. Our consultants hold accredited qualifications in Theology and bring both academic rigour and pastoral sensitivity to every engagement.',
'Philosophy Consultancy (BA.Phl)', 'Our philosophy consultancy covers applied ethics, critical thinking frameworks, philosophical counselling, research mentorship, and curriculum support for educational institutions. We help organisations reason clearly, communicate values effectively, and navigate moral complexity with confidence.',
'["Theological Research & Advisory","Church & Ministry Programme Design","Seminary Curriculum Development","Faith-Based Organisational Strategy","Applied Ethics & Moral Philosophy","Critical Thinking & Reasoning Frameworks","Philosophical Counselling","Academic Writing & Research Support","Interfaith Dialogue Facilitation","Ethics Audits for NGOs & Institutions"]',
'Book a Consultation', 'contact.php', '',
'BICOFISE Consultancy | BA.Theo & BA.Phl | BICOFISE LTD', 'Expert consultancy in Theology and Philosophy fields. Academic advisory, curriculum design, ethical guidance, and research support for institutions and individuals.'),

('translation', 'BICOFISE Translation Services',
'Accurate Translation Services', 'Every word matters. Our certified translators deliver precise, culturally-attuned translations that preserve meaning, tone, and intent across every language pair.',
'Professional Translation You Can Trust', 'BICOFISE Translation Services provides certified translation across a broad range of document types and language pairs. Specialising in French–English, French–Swahili, and English–Swahili, our translators ensure your message is not only accurately rendered but culturally appropriate for your target audience.',
'Document Translation', 'We translate legal documents, academic transcripts, certificates, contracts, immigration documents, manuals, and reports. All translations can be certified and notarised on request. Turnaround times are flexible, with express options available.',
'Specialised Translation', 'Our team includes translators with expertise in legal, medical, theological, technical, and academic fields. We also offer localisation services for websites, software interfaces, and marketing materials — ensuring your brand resonates with local audiences.',
'["French ↔ English Translation","French ↔ Swahili Translation","English ↔ Swahili Translation","Legal Document Translation","Academic & Diploma Translation","Medical & Health Document Translation","Business & Financial Translation","Technical Manuals & Guides","Website & Software Localisation","Certified & Notarised Translation"]',
'Request a Translation Quote', 'contact.php', '',
'BICOFISE Translation Services | BICOFISE LTD', 'Certified translation in French, English, and Swahili. Legal, academic, medical, and business document translation with cultural accuracy and fast turnaround.'),

('jobs', 'BICOFISE Bilingual Job Opportunities',
'Bilingual Job Opportunities', 'Your language skills are an asset. Explore career opportunities where being bilingual is not just a bonus — it is the core of the role.',
'Build a Career with Language', 'BICOFISE Bilingual Job Opportunities connects skilled bilingual professionals with employers across Kenya, East Africa, and the French-speaking world. Whether you are seeking your first role or looking to advance, we match your language skills with meaningful career opportunities.',
'For Job Seekers', 'Register with BICOFISE to access our network of bilingual job listings, receive placement support, and benefit from our career development resources. We work with candidates at all levels — from fresh graduates to experienced professionals — across public sector, private sector, NGOs, and international organisations.',
'For Employers', 'Looking to hire bilingual talent? BICOFISE maintains a vetted pool of French–English and French–Swahili professionals ready to step into roles in translation, interpretation, diplomacy, education, customer service, and international development. Contact us to post a vacancy or commission a recruitment search.',
'["French–English Bilingual Placements","French–Swahili Bilingual Placements","Interpretation & Translation Roles","Diplomatic & International Relations","Education & Academic Positions","NGO & Development Sector Roles","Customer Service & Hospitality","Government & Public Sector","Career Coaching & CV Review","Job Placement Support"]',
'Submit Your CV / Post a Vacancy', 'contact.php', '',
'Bilingual Job Opportunities | BICOFISE LTD', 'Bilingual job placements for French, English, and Swahili speakers. Connect with employers across Kenya, East Africa, and international organisations. Register with BICOFISE today.');

