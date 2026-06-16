<?php
/**
 * Shared template for BICOFISE service pages.
 * Requires $pageSlug to be set before inclusion.
 */
require_once __DIR__ . '/functions.php';

$slides = getHeroSlides();

function getServicePageContent(string $slug): array {
    $db   = getDB();
    $stmt = $db->prepare('SELECT * FROM service_pages WHERE page_slug = ? AND is_active = 1');
    $stmt->execute([$slug]);
    $row  = $stmt->fetch();
    if (!$row) {
        return [
            'page_slug'        => $slug,
            'page_title'       => 'BICOFISE Service',
            'hero_heading'     => 'Our Services',
            'hero_subheading'  => '',
            'intro_title'      => '',
            'intro_body'       => '',
            'section2_title'   => '',
            'section2_body'    => '',
            'section3_title'   => '',
            'section3_body'    => '',
            'features'         => '[]',
            'cta_text'         => 'Contact Us',
            'cta_url'          => 'contact.php',
            'video_embed_url'  => '',
            'image1_path'      => null,
            'image2_path'      => null,
            'image3_path'      => null,
            'meta_title'       => 'BICOFISE LTD',
            'meta_description' => '',
            'is_active'        => 1,
        ];
    }
    return $row;
}

$sp       = getServicePageContent($pageSlug);
$features = json_decode($sp['features'] ?? '[]', true) ?: [];

// Safe image URL — returns '' for null, empty, or whitespace-only paths
function svcImg(?string $path): string {
    $p = trim($path ?? '');
    if ($p === '') return '';
    return UPLOAD_URL . ltrim($p, '/');
}

$imgHero    = svcImg($sp['image1_path'] ?? null);
$imgIntro   = svcImg($sp['image2_path'] ?? null);
$imgSection = svcImg($sp['image3_path'] ?? null);

// Per-slug icon SVG
$icons = [
    'interpretation' => '<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>',
    'consultancy'    => '<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>',
    'translation'    => '<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>',
    'jobs'           => '<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/></svg>',
];
$icon = $icons[$pageSlug] ?? '';

$pageTitle       = e(($sp['meta_title'] ?: $sp['page_title'] . ' — BICOFISE LTD'));
$pageDescription = $sp['meta_description'] ?? '';

require_once __DIR__ . '/header.php';
?>

<!-- ============================================================
     HERO
     ============================================================ -->
<section class="svc-hero">
    <?php if ($imgHero): ?>
    <div class="svc-hero__bg" style="background-image:url('<?= e($imgHero) ?>')"></div>
    <?php else: ?>
    <div class="svc-hero__bg svc-hero__bg--pattern"></div>
    <?php endif; ?>
    <div class="svc-hero__overlay"></div>

    <div class="container svc-hero__content">
        <div class="svc-hero__icon"><?= $icon ?></div>
        <span class="section-label" style="color:var(--amber);">BICOFISE Services</span>
        <h1><?= e($sp['hero_heading']) ?></h1>
        <?php if (!empty($sp['hero_subheading'])): ?>
        <p class="svc-hero__sub"><?= e($sp['hero_subheading']) ?></p>
        <?php endif; ?>
        <div class="cta-actions" style="margin-top:36px;">
            <a href="<?= SITE_URL ?>/<?= e($sp['cta_url']) ?>" class="btn btn-amber"><?= e($sp['cta_text'] ?: 'Get in Touch') ?></a>
            <a href="<?= SITE_URL ?>/index.php" class="btn btn-outline--light">Back to Home</a>
        </div>
    </div>
</section>

<!-- ============================================================
     INTRO
     ============================================================ -->
<?php if (!empty($sp['intro_title']) || !empty($sp['intro_body'])): ?>
<section class="section">
    <div class="container">

        <?php if ($imgIntro): ?>
        <!-- Image available: text left, image right -->
        <div class="svc-two-col">
            <div class="svc-two-col__text reveal">
                <span class="section-label">Overview</span>
                <h2><?= e($sp['intro_title']) ?></h2>
                <div class="svc-prose"><?= nl2br(e($sp['intro_body'])) ?></div>
                <a href="<?= SITE_URL ?>/<?= e($sp['cta_url']) ?>" class="btn btn-primary" style="margin-top:28px;"><?= e($sp['cta_text'] ?: 'Get in Touch') ?></a>
            </div>
            <div class="svc-two-col__media reveal reveal-d2">
                <div class="svc-img-frame">
                    <img src="<?= e($imgIntro) ?>" alt="<?= e($sp['intro_title']) ?>" loading="lazy">
                    <div class="svc-img-frame__accent"></div>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- No image: text + features box -->
        <div class="svc-two-col">
            <div class="svc-two-col__text reveal">
                <span class="section-label">Overview</span>
                <h2><?= e($sp['intro_title']) ?></h2>
                <div class="svc-prose"><?= nl2br(e($sp['intro_body'])) ?></div>
            </div>
            <?php if (!empty($features)): ?>
            <div class="svc-feat-box reveal reveal-d2">
                <h3>What's Included</h3>
                <ul class="svc-feat-list">
                    <?php foreach ($features as $f): ?>
                    <li>
                        <span class="svc-feat-check">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <?= e($f) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?= SITE_URL ?>/<?= e($sp['cta_url']) ?>" class="btn btn-primary" style="margin-top:24px;"><?= e($sp['cta_text'] ?: 'Get in Touch') ?></a>
            </div>
            <?php else: ?>
            <div class="svc-stat-box reveal reveal-d2">
                <div class="svc-stat-icon"><?= $icon ?></div>
                <p class="svc-stat-label"><?= e($sp['hero_heading']) ?></p>
                <a href="<?= SITE_URL ?>/<?= e($sp['cta_url']) ?>" class="btn btn-amber" style="margin-top:20px;"><?= e($sp['cta_text'] ?: 'Contact Us') ?></a>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     FEATURES GRID  (shown when intro image IS uploaded)
     ============================================================ -->
<?php if ($imgIntro && !empty($features)): ?>
<section class="section section--bg-mint" style="padding-top:70px;">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Scope of Work</span>
            <h2>What's Included</h2>
        </div>
        <div class="svc-chips-grid">
            <?php foreach ($features as $i => $f): ?>
            <div class="svc-chip reveal reveal-d<?= min($i % 4 + 1, 4) ?>">
                <span class="svc-feat-check">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
                <?= e($f) ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     VIDEO GALLERY
     ============================================================ -->
<?php require_once __DIR__ . '/video-gallery.php'; ?>

<!-- ============================================================
     SECTION 2
     ============================================================ -->
<?php if (!empty($sp['section2_title']) || !empty($sp['section2_body'])): ?>
<section class="section section--bg-cream">
    <div class="container">
        <div class="svc-centered-block reveal">
            <span class="section-label">Details</span>
            <h2><?= e($sp['section2_title']) ?></h2>
            <div class="svc-prose svc-prose--wide"><?= nl2br(e($sp['section2_body'])) ?></div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     SECTION 3  (text + image or accent block)
     ============================================================ -->
<?php if (!empty($sp['section3_title']) || !empty($sp['section3_body'])): ?>
<section class="section">
    <div class="container">

        <?php if ($imgSection): ?>
        <!-- Image available: image left, text right -->
        <div class="svc-two-col svc-two-col--reverse">
            <div class="svc-two-col__media reveal">
                <div class="svc-img-frame svc-img-frame--alt">
                    <img src="<?= e($imgSection) ?>" alt="<?= e($sp['section3_title']) ?>" loading="lazy">
                    <div class="svc-img-frame__accent"></div>
                </div>
            </div>
            <div class="svc-two-col__text reveal reveal-d2">
                <span class="section-label">More</span>
                <h2><?= e($sp['section3_title']) ?></h2>
                <div class="svc-prose"><?= nl2br(e($sp['section3_body'])) ?></div>
                <a href="<?= SITE_URL ?>/<?= e($sp['cta_url']) ?>" class="btn btn-primary" style="margin-top:28px;"><?= e($sp['cta_text'] ?: 'Contact Us') ?></a>
            </div>
        </div>

        <?php else: ?>
        <!-- No image: text + accent panel -->
        <div class="svc-two-col">
            <div class="svc-two-col__text reveal">
                <span class="section-label">More</span>
                <h2><?= e($sp['section3_title']) ?></h2>
                <div class="svc-prose"><?= nl2br(e($sp['section3_body'])) ?></div>
                <a href="<?= SITE_URL ?>/<?= e($sp['cta_url']) ?>" class="btn btn-primary" style="margin-top:28px;"><?= e($sp['cta_text'] ?: 'Contact Us') ?></a>
            </div>
            <div class="svc-stat-box reveal reveal-d2">
                <div class="svc-stat-icon"><?= $icon ?></div>
                <p class="svc-stat-label"><?= e($sp['hero_heading']) ?></p>
                <p style="color:rgba(255,255,255,.6);font-size:.85rem;margin:0;">BICOFISE LTD — Professional. Precise. Trusted.</p>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     CTA BANNER
     ============================================================ -->
<section class="cta-banner">
    <div class="container" style="position:relative;z-index:1;">
        <span class="section-label" style="color:var(--amber);">Work With Us</span>
        <h2><?= e($sp['cta_text'] ?: 'Get in Touch Today') ?></h2>
        <p>Reach out to BICOFISE LTD and let us connect you with the right language professional or service.</p>
        <div class="cta-actions">
            <a href="<?= SITE_URL ?>/<?= e($sp['cta_url']) ?>" class="btn btn-amber"><?= e($sp['cta_text'] ?: 'Contact Us') ?></a>
            <a href="<?= SITE_URL ?>/index.php" class="btn btn-outline--light">Explore All Services</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
