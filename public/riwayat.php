<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$user = require_login();
$pageTitle = 'Riwayat peminjaman';
$dashboardType = $user->isAdmin() ? 'admin' : 'member';
$history = array_values(array_filter(
    $transactions->all(),
    static fn ($item) => $item->getUserId() === $user->getId() && !$item->isActive()
));
usort($history, static fn ($a, $b) => strcmp($b->getBorrowedAt(), $a->getBorrowedAt()));
require dirname(__DIR__) . '/src/Views/header.php';
?>
<section class="page-intro dashboard-history-intro"><span class="eyebrow">BUKU YANG SUDAH SELESAI</span><h1>Riwayat <em>peminjaman.</em></h1><p>Daftar buku yang sudah kamu kembalikan ke Ruang Baca.</p></section>
<?php if ($history === []): ?><div class="empty-state dashboard-history-empty"><span>↗</span><h3>Belum ada riwayat pengembalian</h3><p>Buku yang sudah kamu kembalikan akan tampil di sini.</p><a class="button" href="index.php#katalog">Jelajahi katalog</a></div>
<?php else: ?><div class="history-list" id="history-list">
<?php foreach ($history as $item): $book = $ebooks->find($item->getEbookId()); $bookTitle = $book?->getTitle() ?: ($item->getEbookTitle() ?: 'E-book sudah dihapus'); $bookAuthor = $book?->getAuthor() ?: ($item->getEbookAuthor() ?: 'Detail buku tidak tersedia'); ?>
<article class="history-card" data-search="<?= e(strtolower($bookTitle . ' ' . $bookAuthor . ' selesai dikembalikan')) ?>"><div class="history-cover"><?php if ($book?->getCover()): ?><img src="<?= e($book->getCover()) ?>" alt="Sampul <?= e($bookTitle) ?>"><?php else: ?>rb.<?php endif; ?></div><div class="history-details"><span class="status-pill status-done">Sudah dikembalikan</span><h2><?= e($bookTitle) ?></h2><p><?= e($bookAuthor) ?><?= $book ? '' : ' · Dihapus dari katalog' ?></p><div class="history-dates"><span>Dipinjam <strong><?= e((new DateTimeImmutable($item->getBorrowedAt()))->format('d M Y')) ?></strong></span><span>Dikembalikan <strong><?= e((new DateTimeImmutable((string) $item->getReturnedAt()))->format('d M Y')) ?></strong></span></div></div></article>
<?php endforeach; ?></div><p class="no-results" id="history-no-results" hidden>Tidak ada riwayat yang cocok dengan pencarian.</p><?php endif; ?>
<?php require dirname(__DIR__) . '/src/Views/footer.php'; ?>
