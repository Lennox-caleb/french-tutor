<?php
/**
 * BICOFISE Video Gallery v2 — compact, uniform grid, lightbox player.
 * Requires $pageSlug. Shows first 6 cards, "Show more" reveals rest.
 */
if (!function_exists('getServiceVideos')) require_once __DIR__ . '/functions.php';
$vids = getServiceVideos($pageSlug);
if (empty($vids)) return;

$limit = 6; // cards visible before "Show more"

function vgThumb(array $v): string {
    if (!empty($v['thumbnail_path'])) return UPLOAD_URL . $v['thumbnail_path'];
    if ($v['video_type'] === 'youtube') {
        $id = youtubeId($v['video_url']);
        if ($id) return "https://img.youtube.com/vi/{$id}/mqdefault.jpg";
    }
    return '';
}
function vgPlayUrl(array $v): string {
    return $v['video_type'] === 'youtube' ? $v['video_url'] : UPLOAD_URL . $v['video_path'];
}
?>

<section class="vg-section" id="videos">
    <div class="container">

        <div class="vg-header reveal">
            <span class="section-label" style="color:var(--amber);">In Action</span>
            <h2>Watch Our Work</h2>
            <p>See BICOFISE professionals at work — conferences, sessions, and community moments.</p>
        </div>

        <div class="vg-grid-outer" id="vg-grid">
            <?php foreach ($vids as $i => $v):
                $thumb  = vgThumb($v);
                $url    = vgPlayUrl($v);
                $isYt   = $v['video_type'] === 'youtube';
                $hidden = $i >= $limit;
            ?>
            <div class="<?= $hidden ? 'vg-extra' : '' ?>">
                <button class="vg-card <?= $i === 0 ? 'vg-card--featured' : '' ?>"
                    data-type="<?= e($v['video_type']) ?>"
                    data-url="<?= e($url) ?>"
                    data-title="<?= e($v['title']) ?>"
                    data-caption="<?= e($v['caption']) ?>"
                    aria-label="Play: <?= e($v['title'] ?: 'Video ' . ($i+1)) ?>">

                    <!-- Thumbnail -->
                    <div class="vg-thumb">
                        <?php if ($thumb): ?>
                        <img src="<?= e($thumb) ?>" alt="<?= e($v['title']) ?>" loading="<?= $i < 3 ? 'eager' : 'lazy' ?>">
                        <?php else: ?>
                        <div class="vg-thumb-placeholder"></div>
                        <?php endif; ?>
                        <div class="vg-thumb-overlay"></div>
                        <div class="vg-play">
                            <div class="vg-play-circle">
                                <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="vg-foot">
                        <span class="vg-type-dot"></span>
                        <div class="vg-foot-text">
                            <p class="vg-foot-title"><?= e($v['title'] ?: 'Watch Video') ?></p>
                            <?php if ($v['caption']): ?>
                            <p class="vg-foot-caption"><?= e($v['caption']) ?></p>
                            <?php endif; ?>
                        </div>
                        <span class="vg-foot-tag"><?= $isYt ? 'YouTube' : 'Video' ?></span>
                    </div>
                </button>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($vids) > $limit): ?>
        <div style="text-align:center;">
            <button class="vg-more-btn" id="vg-more-btn" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                Show <?= count($vids) - $limit ?> more video<?= count($vids) - $limit > 1 ? 's' : '' ?>
            </button>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- Lightbox -->
<div class="vg-lightbox" id="vg-lightbox" role="dialog" aria-modal="true" aria-label="Video Player">
    <div class="vg-lb-backdrop" id="vg-lb-backdrop"></div>
    <div class="vg-lb-panel">
        <div class="vg-lb-bar">
            <div class="vg-lb-bar-left">
                <span class="vg-lb-tag" id="vg-lb-tag">Video</span>
                <p class="vg-lb-name" id="vg-lb-name"></p>
            </div>
            <button class="vg-lb-x" id="vg-lb-x" aria-label="Close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="vg-lb-player" id="vg-lb-player"></div>
        <div class="vg-lb-desc" id="vg-lb-desc" style="display:none;"></div>
    </div>
</div>

<script>
(function () {
    // ── Lightbox ──
    const lb      = document.getElementById('vg-lightbox');
    const player  = document.getElementById('vg-lb-player');
    const nameEl  = document.getElementById('vg-lb-name');
    const tagEl   = document.getElementById('vg-lb-tag');
    const descEl  = document.getElementById('vg-lb-desc');
    const closeX  = document.getElementById('vg-lb-x');
    const backdrop = document.getElementById('vg-lb-backdrop');

    function open(btn) {
        const type    = btn.dataset.type;
        const url     = btn.dataset.url;
        const title   = btn.dataset.title   || '';
        const caption = btn.dataset.caption || '';

        nameEl.textContent = title;
        tagEl.textContent  = type === 'youtube' ? 'YouTube' : 'Video';
        player.innerHTML   = '';

        if (caption) { descEl.textContent = caption; descEl.style.display = ''; }
        else           { descEl.style.display = 'none'; }

        if (type === 'youtube') {
            const sep = url.includes('?') ? '&' : '?';
            const ifr = document.createElement('iframe');
            ifr.src   = url + sep + 'autoplay=1&rel=0&modestbranding=1';
            ifr.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
            ifr.allowFullscreen = true;
            player.appendChild(ifr);
        } else {
            const vid       = document.createElement('video');
            vid.src         = url;
            vid.controls    = true;
            vid.autoplay    = true;
            vid.playsInline = true;
            player.appendChild(vid);
        }

        lb.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function close() {
        lb.classList.remove('is-open');
        document.body.style.overflow = '';
        setTimeout(() => { player.innerHTML = ''; }, 320);
    }

    document.querySelectorAll('.vg-card').forEach(b => b.addEventListener('click', () => open(b)));
    backdrop.addEventListener('click', close);
    closeX.addEventListener('click', close);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

    // ── Show more ──
    const moreBtn = document.getElementById('vg-more-btn');
    if (moreBtn) {
        moreBtn.addEventListener('click', function () {
            const extras = document.querySelectorAll('#vg-grid .vg-extra');
            const opening = !this.classList.contains('is-open');
            extras.forEach(el => el.classList.toggle('is-visible', opening));
            this.classList.toggle('is-open', opening);
            if (opening) {
                const count = extras.length;
                this.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg> Show less`;
            } else {
                const count = extras.length;
                this.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg> Show ${count} more video${count > 1 ? 's' : ''}`;
            }
        });
    }
})();
</script>
