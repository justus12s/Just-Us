<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span class="logo-mark">JU</span>
            <div>
                <strong>Just Us</strong>
                <p><?= SITE_SLOGAN ?></p>
            </div>
        </div>

        <div class="footer-links">
            <?php foreach ($nav as $anchor => $label): ?>
                <a href="#<?= $anchor ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </div>

        <div class="footer-bottom">
            <p>© <?= date('Y') ?> <?= SITE_NAME ?> — Bénin. Document confidentiel — diffusion restreinte.</p>
            <p>Version <?= SITE_VERSION ?> · Décembre 2026</p>
        </div>
    </div>
</footer>

<button class="back-top" id="back-top" aria-label="Retour en haut">Haut</button>

<script src="assets/js/main.js"></script>
</body>
</html>