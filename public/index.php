<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$pageTitle = 'Perpustakaan digital';
$memberViewer = current_user();
$dashboardType = $memberViewer !== null && !$memberViewer->isAdmin() ? 'member' : 'guest';
$catalog = $ebooks->all();
$categories = array_values(array_unique(array_map(static fn ($book) => $book->getCategory(), $catalog)));
require dirname(__DIR__) . '/src/Views/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> PERPUSTAKAAN DIGITAL UNTUK IDE BESAR</span>
        <h1>Setiap buku punya<br><em>tempat untuk pulang.</em></h1>
        <p>Jelajahi koleksi pilihan, pinjam buku favoritmu, dan beri ruang untuk cerita baru.</p>
        <a class="button" href="#katalog">Temukan bacaan <span aria-hidden="true">↘</span></a>
        <div class="hero-proof"><div class="avatar-stack"><span>R</span><span>A</span><span>D</span><span>+</span></div><span>Tempat nyaman untuk mulai membaca</span></div>
    </div>
    <div class="hero-art" aria-label="Ilustrasi tumpukan buku">
        <div class="sun-disc"></div><div class="plant plant-one">✳</div><div class="plant plant-two">✳</div>
        <div class="book-stack"><div class="book book-back"><span>THE ART OF<br>STILLNESS</span></div><div class="book book-middle"><span>THE<br>CREATIVE<br>ACT</span></div><div class="book book-front"><span>HOW TO<br>DO NOTHING</span><small>JENNY ODELL</small></div></div>
        <div class="hero-caption">Jeda sejenak,<br>temukan duniamu.</div>
        <div class="sparkle">✳</div>
    </div>
</section>
<?php if (in_array($dashboardType, ['guest', 'member'], true)): ?>
<section class="dashboard-shortcuts" aria-labelledby="member-menu-title">
    <div class="dashboard-shortcuts-heading"><span class="eyebrow">MULAI DARI SINI</span><h2 id="member-menu-title">Menu Utama</h2></div>
    <div class="dashboard-shortcut-grid">
        <a class="dashboard-shortcut-card" href="#katalog"><span class="shortcut-icon shortcut-blue">▤</span><strong>Katalog Buku</strong><small>Temukan bacaan berikutnya</small></a>
        <a class="dashboard-shortcut-card" href="#katalog"><span class="shortcut-icon shortcut-green">↗</span><strong>Pinjam Buku</strong><small>Pilih buku dan mulai membaca</small></a>
        <a class="dashboard-shortcut-card" href="<?= $memberViewer ? 'peminjaman.php' : 'login.php' ?>"><span class="shortcut-icon shortcut-orange">◷</span><strong>Peminjaman</strong><small>Lihat buku yang belum dikembalikan</small></a>
    </div>
</section>
<?php endif; ?>
<section class="catalog-section" id="katalog">
    <div class="section-heading">
        <div><span class="eyebrow">PILIHAN UNTUKMU</span><h2>Rak buku pilihan</h2><p>Koleksi kecil, cerita yang tinggal lebih lama.</p></div>
    </div>
    <div class="filter-row" role="group" aria-label="Filter kategori">
        <button class="filter-chip is-active" type="button" data-category="all">Semua</button>
        <?php foreach ($categories as $category): ?><button class="filter-chip" type="button" data-category="<?= e($category) ?>"><?= e($category) ?></button><?php endforeach; ?>
    </div>
    <?php if ($catalog === []): ?>
        <div class="empty-state"><span>✳</span><h3>Rak masih kosong</h3><p>Admin dapat menambahkan koleksi dari dashboard.</p></div>
    <?php else: ?>
    <div class="book-grid" id="book-grid">
        <?php foreach ($catalog as $book): ?>
        <article class="book-card" data-category="<?= e($book->getCategory()) ?>" data-search="<?= e(strtolower($book->getTitle() . ' ' . $book->getAuthor())) ?>">
            <div class="cover-wrap">
                <?php if ($book->getCover() !== ''): ?><img src="<?= e($book->getCover()) ?>" alt="Sampul <?= e($book->getTitle()) ?>" loading="lazy"><?php else: ?><div class="cover-placeholder">rb.</div><?php endif; ?>
                <?php if ($book instanceof \EbookLibrary\Models\EbookPremium): ?><span class="premium-badge">Pilihan</span><?php endif; ?>
                <span class="availability <?= $book->isAvailable() ? 'available' : 'unavailable' ?>"><?= $book->isAvailable() ? 'Tersedia' : 'Dipinjam' ?></span>
            </div>
            <div class="book-info"><span class="book-category"><?= e($book->getCategory()) ?></span><h3><?= e($book->getTitle()) ?></h3><p><?= e($book->getAuthor()) ?></p><div class="book-card-bottom"><span>⏱ <?= $book->getLoanDays() ?> hari</span>
                <?php if ($book->isAvailable() && current_user()): ?><form action="pinjam.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="ebook_id" value="<?= e($book->getId()) ?>"><button class="borrow-button" type="submit">Pinjam <span>↗</span></button></form>
                <?php elseif ($book->isAvailable()): ?><a class="borrow-button" href="login.php">Pinjam <span>↗</span></a>
                <?php else: ?><span class="borrow-disabled">Tidak tersedia</span><?php endif; ?>
            </div></div>
        </article>
        <?php endforeach; ?>
    </div>
    <p class="no-results" id="no-results" hidden>Buku yang kamu cari belum ada di rak.</p>
    <?php endif; ?>
</section>
<section class="join-banner"><div><span class="eyebrow">MEMBACA LEBIH DEKAT</span><h2>Satu akun, banyak kemungkinan.</h2><p>Jadi member dan mulai meminjam e-book favoritmu hari ini.</p></div><a class="button button-light" href="<?= $memberViewer ? 'peminjaman.php' : 'register.php' ?>"><?= $memberViewer ? 'Lihat pinjaman' : 'Daftar sebagai member' ?> <span>↗</span></a></section>
<?php require dirname(__DIR__) . '/src/Views/footer.php'; ?>
