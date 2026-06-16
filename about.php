<?php
require_once __DIR__ . '/includes/functions.php';

$slides       = getHeroSlides();
$story        = getAboutSection('story');
$philosophy   = getAboutSection('philosophy');
$qualifs      = getAboutSection('qualifications');
$tutorName    = getAboutSection('hero_name');
$tutorTag     = getAboutSection('hero_tagline');
$testimonials = getTestimonials();
$tutorImgRow  = getAboutSection('tutor_image');
$badgeLabel   = getAboutSection('badge_label');
$tutorPhoto   = !empty($tutorImgRow['content']) ? UPLOAD_URL . $tutorImgRow['content'] : '';
$badgeText    = $badgeLabel['content'] ?? 'DELF Certified Examiner';

$pageTitle       = 'About BICOFISE LTD — Language & Consultancy Services';
$pageDescription = 'Learn about BICOFISE LTD — our story, approach, and qualifications as certified language and consultancy professionals.';
require_once __DIR__ . '/includes/header.php';
?>

<!--  Hero  -->
<?php
$heroLabel        = 'About Me';
$heroTitle        = 'Bonjour, I\'m <span style="font-style:italic;">' . e($tutorName['content'] ?? 'Lennox Caleb') . '</span>';
$heroSubtitle     = $tutorTag['content'] ?? 'Certified French Tutor & Language Coach';
$heroBtnPrimary   = ['text' => 'Book a Lesson',  'url' => 'contact.php'];
$heroBtnSecondary = ['text' => 'View Services',  'url' => 'services.php'];
$heroShowSlideControls = false;
require_once __DIR__ . '/includes/hero-section.php';
unset($heroLabel,$heroTitle,$heroSubtitle,$heroBtnPrimary,$heroBtnSecondary,$heroShowSlideControls);
?>

<!--  About Content  -->
<div class="container">
    <div class="about-grid">

        <!-- Photo & Credentials Column -->
        <div class="about-photo-col reveal reveal-left">
            <div class="about-photo-frame">
                <?php if ($tutorPhoto): ?>
                <div class="tutor-photo-real">
                    <img src="<?= e($tutorPhoto) ?>" alt="<?= e($tutorName['content'] ?? 'BICOFISE LTD') ?>">
                    <div class="tutor-photo-real__deco"></div>
                </div>
                <?php else: ?>
                <div class="tutor-photo-placeholder">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" style="color:rgba(255,255,255,.3)"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <p style="color:rgba(255,255,255,.4);font-size:.8rem;margin:12px 0 0;text-align:center;">Upload a photo<br>in Admin → About</p>
                </div>
                <?php endif; ?>
            </div>

            <div class="about-credentials">
                <div class="cred-badge">
                    <span class="num">12+</span>
                    <span class="lbl">Years Experience</span>
                </div>
                <div class="cred-badge">
                    <span class="num">500+</span>
                    <span class="lbl">Students</span>
                </div>
                <div class="cred-badge" style="grid-column:span 2;background:var(--amber);color:var(--plum);">
                    <span class="num" style="color:var(--plum);">DELF/DALF</span>
                    <span class="lbl" style="color:var(--plum);">Certified Examiner</span>
                </div>
            </div>
        </div>

        <!-- Text Column -->
        <div class="about-text-col">

            <!-- Story -->
            <div class="about-section reveal">
                <span class="section-label"><?= e($story['title'] ?? 'My Story') ?></span>
                <h3>How It All Began</h3>
                <?php
                $paragraphs = array_filter(explode("\n\n", $story['content'] ?? ''));
                if (empty($paragraphs)):
                ?>
                <p>Born in Lyon, France, I grew up surrounded by the beauty of the French language. After completing my Master's in French Linguistics, I moved abroad and discovered my passion for teaching  helping people fall in love with French just as I had.</p>
                <p>For over a decade, I've guided students through their French journeys, from tentative first greetings to confident, flowing conversations.</p>
                <?php else: foreach ($paragraphs as $para): ?>
                <p><?= e($para) ?></p>
                <?php endforeach; endif; ?>
            </div>

            <!-- Philosophy -->
            <div class="about-section reveal">
                <span class="section-label"><?= e($philosophy['title'] ?? 'Teaching Philosophy') ?></span>
                <h3>How I Teach</h3>
                <div class="philosophy-card">
                    <?php
                    $philParas = array_filter(explode("\n\n", $philosophy['content'] ?? ''));
                    if (empty($philParas)):
                    ?>
                    <p>Language is not a list of rules to memorize  it's a living, breathing means of connection. My approach blends structured grammar foundations with natural, communicative practice in a relaxed, encouraging environment.</p>
                    <?php else: foreach ($philParas as $para): ?>
                    <p><?= e($para) ?></p>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <!-- Qualifications -->
            <div class="about-section reveal">
                <span class="section-label"><?= e($qualifs['title'] ?? 'Qualifications') ?></span>
                <h3>Credentials & Experience</h3>
                <?php
                $lines = array_filter(array_map('trim', explode("\n", $qualifs['content'] ?? '')));
                if (!empty($lines)):
                ?>
                <ul class="qualifications-list">
                    <?php foreach ($lines as $line): ?>
                    <li><?= e(ltrim($line, '•·- ')) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <ul class="qualifications-list">
                    <li>Master's in French Linguistics  Université de Paris</li>
                    <li>DELF/DALF Certified Examiner</li>
                    <li>12+ Years of Teaching Experience</li>
                    <li>500+ Students Taught Worldwide</li>
                    <li>Specialist in Business French &amp; Exam Preparation</li>
                    <li>Former Lecturer at Alliance Française</li>
                </ul>
                <?php endif; ?>
            </div>

            <div class="reveal" style="margin-top:40px;">
                <a href="contact.php" class="btn btn-primary">Book a Lesson</a>
                &nbsp;&nbsp;
                <a href="services.php" class="btn btn-outline">View Services</a>
            </div>
        </div>

    </div>
</div>

<!--  Testimonials  -->
<?php if (!empty($testimonials)): ?>
<section class="testimonials section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Student Words</span>
            <h2>Lives Changed, One Lesson at a Time</h2>
        </div>
        <div class="testimonials-track">
            <?php foreach (array_slice($testimonials, 0, 3) as $i => $t): ?>
            <div class="testimonial-card reveal reveal-d<?= $i+1 ?>">
                <div class="stars"><?= str_repeat('', (int)($t['rating'] ?? 5)) ?></div>
                <p class="testimonial-quote">"<?= e($t['quote']) ?>"</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><?= e($t['avatar_initials']) ?></div>
                    <div>
                        <div class="author-name"><?= e($t['name']) ?></div>
                        <div class="author-location"><?= e($t['location']) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!--  CTA  -->
<section class="cta-banner">
    <div class="container" style="position:relative;z-index:1;">
        <span class="section-label" style="color:var(--amber);">Ready to Begin?</span>
        <h2>Let's Start Your French Journey</h2>
        <p>Book a free trial and experience the Lennox Caleb difference first-hand.</p>
        <div class="cta-actions">
            <a href="contact.php" class="btn btn-amber">Book Free Trial</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
