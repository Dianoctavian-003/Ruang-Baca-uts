<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$user = require_login();
$pageTitle = 'Peminjaman aktif';
$dashboardType = $user->isAdmin() ? 'admin' : 'member';
$loans = array_values(array_filter(
    $transactions->all(),
    static fn ($item) => $item->getUserId() === $user->getId() && $item->isActive()
));
usort($loans, static fn ($a, $b) => strcmp($a->getDueAt(), $b->getDueAt()));
require dirname(__DIR__) . '/src/Views/header.php';
?>
<section class="page-intro dashboard-history-intro">
    <span class="eyebrow">BUKU YANG SEDANG KAMU BACA</span>
    <h1>Peminjaman <em>aktif.</em></h1>
    <p>Daftar buku yang belum kamu kembalikan. Kembalikan buku di sini setelah selesai dibaca.</p>
</section>
<?php if ($loans === []): ?>
    <div class="empty-state dashboard-history-empty">
        <span>↗</span>
        <h3>Tidak ada buku yang sedang dipinjam</h3>
        <p>Buku yang kamu pinjam dan belum dikembalikan akan tampil di sini.</p>
        <a class="button" href="index.php#katalog">Jelajahi katalog</a>
    </div>
<?php else: ?>
    <div class="history-list" id="history-list">
        <?php foreach ($loans as $item):
            $book = $ebooks->find($item->getEbookId());
            $bookTitle = $book?->getTitle() ?: ($item->getEbookTitle() ?: 'E-book sudah dihapus');
            $bookAuthor = $book?->getAuthor() ?: ($item->getEbookAuthor() ?: 'Detail buku tidak tersedia');
            $dueAt = new DateTimeImmutable($item->getDueAt());
            $isOverdue = $dueAt < new DateTimeImmutable();
        ?>
            <article class="history-card" data-search="<?= e(strtolower($bookTitle . ' ' . $bookAuthor . ' sedang dipinjam belum dikembalikan')) ?>">
                <div class="history-cover">
                    <?php if ($book?->getCover()): ?><img src="<?= e($book->getCover()) ?>" alt="Sampul <?= e($bookTitle) ?>"><?php else: ?>rb.<?php endif; ?>
                </div>
                <div class="history-details">
                    <span class="status-pill <?= $isOverdue ? 'status-overdue' : 'status-active' ?>"><?= $isOverdue ? 'Terlambat dikembalikan' : 'Belum dikembalikan' ?></span>
                    <h2><?= e($bookTitle) ?></h2>
                    <p><?= e($bookAuthor) ?><?= $book ? '' : ' · Dihapus dari katalog' ?></p>
                    <div class="history-dates">
                        <span>Dipinjam <strong><?= e((new DateTimeImmutable($item->getBorrowedAt()))->format('d M Y')) ?></strong></span>
                        <span>Batas pengembalian <strong><?= e($dueAt->format('d M Y')) ?></strong></span>
                    </div>
                </div>
                <form method="post" action="kembalikan.php" data-confirm="Kembalikan buku ini sekarang?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="transaction_id" value="<?= e($item->getId()) ?>">
                    <button class="button button-outline" type="submit">Kembalikan</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="no-results" id="history-no-results" hidden>Tidak ada pinjaman yang cocok dengan pencarian.</p>
<?php endif; ?>
<?php require dirname(__DIR__) . '/src/Views/footer.php'; ?>
