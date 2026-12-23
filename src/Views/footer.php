</main>
<?php if ($dashboardType !== ''): ?>
<footer class="dashboard-footer">© <?= date('Y') ?> Ruang Baca · Temukan cerita baru, baca di mana saja.</footer>
</div>
</div>
<?php else: ?>
<footer class="site-footer">
    <a class="brand footer-brand" href="index.php"><span class="brand-mark">rb.</span><span>ruang<span class="brand-light">baca</span></span></a>
    <p>Temukan cerita baru. Pinjam dengan mudah, baca di mana saja.</p>
    <span>© <?= date('Y') ?> Ruang Baca · Prototipe UTS</span>
</footer>
<?php endif; ?>
<script src="assets/js/app.js"></script>
</body>
</html>
