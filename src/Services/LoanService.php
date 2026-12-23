<?php
declare(strict_types=1);

namespace EbookLibrary\Services;

use EbookLibrary\Exceptions\AppException;
use EbookLibrary\Models\Transaction;
use EbookLibrary\Repositories\EbookRepository;
use EbookLibrary\Repositories\TransactionRepository;

class LoanService
{
    public function __construct(
        private EbookRepository $ebooks,
        private TransactionRepository $transactions
    ) {
    }

    public function borrow(string $userId, string $ebookId): Transaction
    {
        $ebook = $this->ebooks->find($ebookId);
        if ($ebook === null) {
            throw new AppException('E-book tidak ditemukan.');
        }
        if (!$ebook->isAvailable()) {
            throw new AppException('E-book sedang dipinjam pengguna lain.');
        }

        $borrowedAt = new \DateTimeImmutable();
        $dueAt = $borrowedAt->modify('+' . $ebook->getLoanDays() . ' days');
        $transaction = new Transaction(
            bin2hex(random_bytes(8)),
            $userId,
            $ebookId,
            $borrowedAt->format(DATE_ATOM),
            $dueAt->format(DATE_ATOM),
            null,
            $ebook->getTitle(),
            $ebook->getAuthor()
        );
        $ebook->setAvailable(false);
        $this->ebooks->save($ebook);
        $this->transactions->save($transaction);
        return $transaction;
    }

    public function return(string $userId, string $transactionId): int
    {
        $transaction = $this->transactions->find($transactionId);
        if ($transaction === null || $transaction->getUserId() !== $userId || !$transaction->isActive()) {
            throw new AppException('Transaksi aktif tidak ditemukan.');
        }
        $ebook = $this->ebooks->find($transaction->getEbookId());
        if ($ebook === null) {
            throw new AppException('Data e-book untuk transaksi ini tidak ditemukan.');
        }

        $now = new \DateTimeImmutable();
        $due = new \DateTimeImmutable($transaction->getDueAt());
        $lateDays = max(0, (int) $due->diff($now)->format('%r%a'));
        $fine = $lateDays * $ebook->getLateFeePerDay();
        $transaction->markReturned($now->format(DATE_ATOM));
        $ebook->setAvailable(true);
        $this->transactions->save($transaction);
        $this->ebooks->save($ebook);
        return $fine;
    }
}
