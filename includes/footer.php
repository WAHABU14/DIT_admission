<?php if (($layout ?? 'public') === 'public'): ?>
    <footer class="site-footer">
        <div class="container">
            <div class="row gy-5 align-items-start">
                <div class="col-lg-5">
                    <div class="brand-lockup brand-lockup-light">
                        <span class="brand-mark" aria-hidden="true">DIT</span>
                        <span class="brand-copy">
                            <span class="brand-name">Dar es Salaam Institute of Technology</span>
                            <span class="brand-sub">Admissions Portal</span>
                        </span>
                    </div>
                    <p class="footer-note mt-4">
                        Building practical, industry-ready professionals for Tanzania and beyond.
                    </p>
                </div>
                <div class="col-6 col-lg-2 offset-lg-1">
                    <h2 class="footer-heading">Admissions</h2>
                    <ul class="footer-links">
                        <li><a href="index.php">Apply online</a></li>
                        <li><a href="index.php#guide">Application guide</a></li>
                        <li><a href="index.php#programmes">Programmes</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="footer-heading">Support</h2>
                    <ul class="footer-links">
                        <li><a href="mailto:admissions@dit.ac.tz">admissions@dit.ac.tz</a></li>
                        <li><a href="tel:+255222150000">+255 22 215 0000</a></li>
                        <li><a href="login.php">Staff dashboard</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h2 class="footer-heading">Visit</h2>
                    <p class="footer-note mb-0">
                        Bibi Titi Mohamed Road,<br>
                        Dar es Salaam, Tanzania
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; <?= date('Y') ?> Dar es Salaam Institute of Technology.</span>
                <span>Admissions cycle <?= e(academic_year()) ?></span>
            </div>
        </div>
    </footer>
<?php elseif (($layout ?? 'public') === 'admin'): ?>
    <footer class="admin-footer">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span>DIT Admissions Office · Application manager</span>
            <span>&copy; <?= date('Y') ?> DIT</span>
        </div>
    </footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
