    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <a href="<?= SITE_URL ?>/index.php" class="logo logo--light">
                    <span class="logo-text">
                        <strong>BICOFISE LTD</strong>
                        <em>Language & Consultancy Services</em>
                    </span>
                </a>
                <p>Bridging language barriers and empowering careers across Africa and beyond.</p>
                <div class="social-links">
                    <a href="<?= e(getSetting('instagram', '#')) ?>" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="<?= e(getSetting('facebook', '#')) ?>" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="<?= e(getSetting('linkedin', '#')) ?>" aria-label="LinkedIn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                    </a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php">About</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/interpretation.php">Interpretation</a></li>
                    <li><a href="<?= SITE_URL ?>/consultancy.php">Consultancy (BA.Theo / BA.Phl)</a></li>
                    <li><a href="<?= SITE_URL ?>/translation.php">Translation</a></li>
                    <li><a href="<?= SITE_URL ?>/jobs.php">Bilingual Job Opportunities</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>Get in Touch</h4>
                <p>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <a href="mailto:<?= e(getSetting('contact_email')) ?>"><?= e(getSetting('contact_email', 'info@bicofiseltd.com')) ?></a>
                </p>
                <p>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.53 3.49 2 2 0 0 1 3.5 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.02A16 16 0 0 0 15 16.09l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <?= e(getSetting('phone', '+254 700 000 000')) ?>
                </p>
                <p>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?= e(getSetting('location', 'Nairobi, Kenya')) ?>
                </p>
                <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-sm">Send a Message</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> BICOFISE LTD. All rights reserved. | Designed by Sahihi Media Creation</p>
        </div>
    </footer>

    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
    <?= $extraScripts ?? '' ?>
</body>
</html>
