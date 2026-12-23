<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$user = require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.php'); }
verify_csrf();
try {
    $transaction = $loanService->borrow($user->getId(), (string) ($_POST['ebook_id'] ?? ''));
    flash('success', 'E-book berhasil dipinjam. Batas pengembalian: ' . (new DateTimeImmutable($transaction->getDueAt()))->format('d M Y') . '.');
} catch (\EbookLibrary\Exceptions\AppException $exception) {
    flash('error', $exception->getMessage());
}
redirect('index.php');
