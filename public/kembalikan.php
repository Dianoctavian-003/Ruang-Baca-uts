<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$user = require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('riwayat.php'); }
verify_csrf();
try {
    $fine = $loanService->return($user->getId(), (string) ($_POST['transaction_id'] ?? ''));
    flash('success', $fine > 0 ? 'Buku dikembalikan. Simulasi denda keterlambatan: ' . money($fine) . '.' : 'Buku berhasil dikembalikan. Terima kasih!');
} catch (\EbookLibrary\Exceptions\AppException $exception) {
    flash('error', $exception->getMessage());
}
redirect('peminjaman.php');
