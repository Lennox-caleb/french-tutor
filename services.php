<?php
// services.php now redirects to the interpretation page as the primary service
// or shows a services overview linking to all 4 service pages
require_once __DIR__ . '/includes/functions.php';

$slides = getHeroSlides();

$pageTitle       = 'Our Services — BICOFISE LTD';
$pageDescription = 'BICOFISE LTD offers Interpretation, Consultancy (BA.Theo & BA.Phl), Translation, and Bilingual Job Opportunities across East Africa and beyond.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="svc-hero">
    <div class="svc-hero__bg svc-hero__bg--pattern"></div>
    <div class="svc-hero__overlay"></div>
    <div class="container svc-hero__content">
        <span class="section-label" style="color:var(--amber);">What We Offer</span>
        <h1>BICOFISE Services</h1>
        <p class="svc-hero__sub">Four specialist divisions. One trusted partner for language, consultancy, and careers across Africa and beyond.</p>
    </div>
</section>

<!-- Services Grid -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">All Services</span>
            <h2>Choose a Service</h2>
            <p>Each division is staffed by certified professionals dedicated to delivering excellence in their field.</p>
        </div>

        <div class="services-overview-grid">

            <a href="<?= SITE_URL ?>/interpretation.php" class="svc-overview-card reveal">
                <div class="svc-overview-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                </div>
                <div class="svc-overview-body">
                    <h3>Interpretation Services</h3>
                    <p>Simultaneous, consecutive, and whispered interpretation for conferences, legal proceedings, medical appointments, and diplomatic events.</p>
                    <span class="svc-overview-link">Explore Service →</span>
                </div>
            </a>

            <a href="<?= SITE_URL ?>/consultancy.php" class="svc-overview-card reveal reveal-d2">
                <div class="svc-overview-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                </div>
                <div class="svc-overview-body">
                    <h3>Consultancy — BA.Theo & BA.Phl</h3>
                    <p>Expert advisory within Theology and Philosophy disciplines for institutions, churches, NGOs, and academic researchers.</p>
                    <span class="svc-overview-link">Explore Service →</span>
                </div>
            </a>

            <a href="<?= SITE_URL ?>/translation.php" class="svc-overview-card reveal reveal-d3">
                <div class="svc-overview-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                </div>
                <div class="svc-overview-body">
                    <h3>Translation Services</h3>
                    <p>Certified, culturally-accurate translation in French, English, and Swahili for legal, academic, medical, and business documents.</p>
                    <span class="svc-overview-link">Explore Service →</span>
                </div>
            </a>

            <a href="<?= SITE_URL ?>/jobs.php" class="svc-overview-card reveal reveal-d4">
                <div class="svc-overview-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/></svg>
                </div>
                <div class="svc-overview-body">
                    <h3>Bilingual Job Opportunities</h3>
                    <p>Connecting skilled French–English and French–Swahili professionals with employers across Kenya, East Africa, and international organisations.</p>
                    <span class="svc-overview-link">Explore Service →</span>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-banner">
    <div class="container" style="position:relative;z-index:1;">
        <span class="section-label" style="color:var(--amber);">Work With Us</span>
        <h2>Not Sure Which Service You Need?</h2>
        <p>Contact us and we will connect you with the right specialist.</p>
        <div class="cta-actions">
            <a href="contact.php" class="btn btn-amber">Get in Touch</a>
            <a href="about.php" class="btn btn-outline--light">About BICOFISE</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
