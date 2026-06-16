<?php
/**
 * Reusable hero section.
 * Expects (from the including page):
 *   $slides        – array from getHeroSlides()
 *   $heroLabel     – small caps label above the title
 *   $heroTitle     – main h1 HTML
 *   $heroSubtitle  – subtitle paragraph text
 *   $heroBtnPrimary   – ['text'=>'…','url'=>'…'] or null
 *   $heroBtnSecondary – ['text'=>'…','url'=>'…'] or null
 *   $heroShowSlideControls – bool, show dots/arrows (default false for inner pages)
 */
$heroShowSlideControls = $heroShowSlideControls ?? false;
$heroSlideCount        = count($slides);
?>
<section class="hero<?= $heroShowSlideControls ? '' : ' hero--static' ?>" id="hero">

    <?php if (empty($slides)): ?>
    <!-- Fallback: no slides in DB -->
    <div class="hero-slide active">
        <div class="hero-slide-bg"></div>
        <div class="hero-deco"></div>
        <div class="hero-content">
            <span class="hero-label"><?= e($heroLabel ?? 'Certified French Tutor') ?></span>
            <h1 class="hero-title"><?= $heroTitle ?? 'Speak French<br>with Confidence' ?></h1>
            <?php if (!empty($heroSubtitle)): ?>
            <p class="hero-subtitle"><?= e($heroSubtitle) ?></p>
            <?php endif; ?>
            <div class="hero-actions">
                <?php if (!empty($heroBtnPrimary)): ?>
                <a href="<?= e($heroBtnPrimary['url']) ?>" class="btn btn-amber"><?= e($heroBtnPrimary['text']) ?></a>
                <?php endif; ?>
                <?php if (!empty($heroBtnSecondary)): ?>
                <a href="<?= e($heroBtnSecondary['url']) ?>" class="btn btn-outline--light"><?= e($heroBtnSecondary['text']) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php else: foreach ($slides as $i => $slide): ?>
    <!-- Slide <?= $i + 1 ?> -->
    <div class="hero-slide <?= $i === 0 ? 'active' : '' ?>">
        <div class="hero-slide-bg">
            <?php if (!empty($slide['image_path'])): ?>
            <img
                src="<?= UPLOAD_URL . e($slide['image_path']) . '?v=' . (@filemtime(UPLOAD_DIR . $slide['image_path']) ?: time()) ?>"
                alt=""
                loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
            >
            <?php endif; ?>
        </div>
        <div class="hero-deco"></div>
        <div class="hero-content">
            <span class="hero-label"><?= e($heroLabel ?? 'Certified French Tutor') ?></span>
            <h1 class="hero-title"><?= $heroTitle ?? e($slide['title']) ?></h1>
            <?php if (!empty($heroSubtitle)): ?>
            <p class="hero-subtitle"><?= e($heroSubtitle) ?></p>
            <?php elseif (!empty($slide['subtitle'])): ?>
            <p class="hero-subtitle"><?= e($slide['subtitle']) ?></p>
            <?php endif; ?>
            <div class="hero-actions">
                <?php if (!empty($heroBtnPrimary)): ?>
                <a href="<?= e($heroBtnPrimary['url']) ?>" class="btn btn-amber"><?= e($heroBtnPrimary['text']) ?></a>
                <?php endif; ?>
                <?php if (!empty($heroBtnSecondary)): ?>
                <a href="<?= e($heroBtnSecondary['url']) ?>" class="btn btn-outline--light"><?= e($heroBtnSecondary['text']) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; endif; ?>

    <?php if ($heroShowSlideControls && $heroSlideCount > 1): ?>
    <!-- Arrows -->
    <button class="hero-arrow hero-arrow--prev" aria-label="Previous slide">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>
    </button>
    <button class="hero-arrow hero-arrow--next" aria-label="Next slide">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9,18 15,12 9,6"/></svg>
    </button>
    <?php endif; ?>

    <!-- Dots -->
    <div class="hero-dots">
        <?php $dotCount = max(1, $heroShowSlideControls ? $heroSlideCount : 1);
        for ($i = 0; $i < $dotCount; $i++): ?>
        <button class="hero-dot <?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i+1 ?>"></button>
        <?php endfor; ?>
    </div>

    <!-- Scroll cue -->
    <div class="hero-scroll">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>
