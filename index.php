<?php
require_once __DIR__ . '/includes/functions.php';

$slides       = getHeroSlides();
$services     = getServices();
$testimonials = getTestimonials();
$tutor        = getAboutSection('story');
$tutorName    = getAboutSection('hero_name');
$tutorTag     = getAboutSection('hero_tagline');
$tutorImgRow  = getAboutSection('tutor_image');
$badgeLabel   = getAboutSection('badge_label');
$tutorPhoto   = !empty($tutorImgRow['content']) ? UPLOAD_URL . $tutorImgRow['content'] : '';
$badgeText    = $badgeLabel['content'] ?? 'DELF Certified Examiner';

$pageTitle       = 'Lennox Caleb  French Tutor | Expert Online French Lessons';
$pageDescription = 'Learn French with Lennox Caleb  certified French tutor offering personalized online lessons for all levels. Book your free trial lesson today.';
require_once __DIR__ . '/includes/header.php';
?>

<!--  Hero Slideshow  -->
<?php
$heroLabel             = 'Certified French Tutor';
$heroTitle             = null;  // use slide titles
$heroSubtitle          = null;  // use slide subtitles
$heroBtnPrimary        = null;  // use slide buttons
$heroBtnSecondary      = null;
$heroShowSlideControls = true;
require_once __DIR__ . '/includes/hero-section.php';
unset($heroLabel,$heroTitle,$heroSubtitle,$heroBtnPrimary,$heroBtnSecondary,$heroShowSlideControls);
?>

<!--  Stats Strip  -->
<div class="intro-strip">
    <div class="intro-strip-inner">
        <div class="intro-stat reveal reveal-d1">
            <div class="number"><span class="counter" data-target="500" data-suffix="+">0+</span></div>
            <div class="label">Students Taught</div>
        </div>
        <div class="intro-stat reveal reveal-d2">
            <div class="number"><span class="counter" data-target="12" data-suffix="+">0+</span></div>
            <div class="label">Years Experience</div>
        </div>
        <div class="intro-stat reveal reveal-d3">
            <div class="number"><span class="counter" data-target="98" data-suffix="%">0%</span></div>
            <div class="label">Student Satisfaction</div>
        </div>
    </div>
</div>

<!--  Tutor Intro  -->
<section class="tutor-intro section">
    <div class="container">
        <div class="tutor-intro-grid">
            <div class="tutor-intro-visual reveal reveal-left">
                <div class="tutor-photo-wrap">
                    <?php if ($tutorPhoto): ?>
                    <div class="tutor-photo-real">
                        <img src="<?= e($tutorPhoto) ?>" alt="<?= e($tutorName['content'] ?? 'BICOFISE LTD') ?>">
                        <div class="tutor-photo-real__deco"></div>
                    </div>
                    <?php else: ?>
                    <div class="tutor-photo-placeholder">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" style="color:rgba(255,255,255,.3)"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <p style="color:rgba(255,255,255,.4);font-size:.8rem;margin:8px 0 0;text-align:center;">Upload a photo<br>in Admin → About</p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="badge-cert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                    <span class="text"><?= e($badgeText) ?></span>
                </div>
            </div>
            <div class="tutor-intro-text reveal reveal-right">
                <span class="section-label">Meet Our Team</span>
                <h2><?= e($tutorName['content'] ?? 'Sophie Marchand') ?></h2>
                <p class="tutor-tagline" style="color:var(--text-muted);font-size:1rem;margin-bottom:20px;letter-spacing:0.04em;"><?= e($tutorTag['content'] ?? 'Certified French Tutor & Language Coach') ?></p>

                <blockquote class="tutor-quote">"Language is not a list of rules  it's a living, breathing means of connection."</blockquote>

                <?php
                $storyText = $tutor['content'] ?? '';
                $paragraphs = array_filter(explode("\n\n", $storyText));
                $shown = array_slice($paragraphs, 0, 2);
                foreach ($shown as $para): ?>
                <p><?= e($para) ?></p>
                <?php endforeach; ?>

                <div class="tutor-actions">
                    <a href="about.php" class="btn btn-primary">My Full Story</a>
                    <a href="contact.php" class="btn btn-outline">Book a Lesson</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!--  Services Preview  -->
<section class="services-preview section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">What I Offer</span>
            <h2>Lessons Shaped Around You</h2>
            <p>Every student learns differently. Each lesson is tailored to your goals, pace, and learning style.</p>
        </div>

        <div class="services-grid">
            <?php foreach (array_slice($services, 0, 6) as $i => $svc): ?>
            <div class="service-card <?= $svc['is_featured'] ? 'featured' : '' ?> reveal reveal-d<?= min($i+1, 4) ?>">
                <span class="service-icon"><?= e($svc['icon']) ?></span>
                <h3><?= e($svc['title']) ?></h3>
                <p><?= e($svc['description']) ?></p>
                <div class="service-price">
                    <span class="amount"><?= e($svc['price']) ?></span>
                    <span class="per">/session</span>
                    <span class="duration"><?= e($svc['duration']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="services-cta reveal">
            <a href="services.php" class="btn btn-primary">View All Services</a>
        </div>
    </div>
</section>

<!--  Testimonials  -->
<?php if (!empty($testimonials)): ?>
<section class="testimonials section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Student Stories</span>
            <h2>What My Students Say</h2>
            <p>Real words from real learners at every stage of their French journey.</p>
        </div>

        <div class="testimonials-track">
            <?php foreach ($testimonials as $i => $t): ?>
            <div class="testimonial-card reveal reveal-d<?= min($i+1,4) ?>">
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

<!--  CTA Banner  -->
<section class="cta-banner">
    <div class="container" style="position:relative;z-index:1;">
        <span class="section-label" style="color:var(--amber);">Start Today</span>
        <h2>Your First Lesson Is on Me</h2>
        <p>Book a free 30-minute trial session and discover how quickly French can feel natural.</p>
        <div class="cta-actions">
            <a href="contact.php" class="btn btn-amber">Book Free Trial</a>
            <a href="services.php" class="btn btn-outline--light">Explore Services</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
