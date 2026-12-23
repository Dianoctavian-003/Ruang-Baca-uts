<?php
declare(strict_types=1);

namespace EbookLibrary\Repositories;

use EbookLibrary\Models\Transaction;

class TransactionRepository extends JsonRepository
{
    /** @return Transaction[] */
    public function all(): array
    {
        return array_map(Transaction::fromArray(...), $this->read());
    }

    public function find(string $id): ?Transaction
    {
        foreach ($this->all() as $transaction) {
            if ($transaction->getId() === $id) {
                return $transaction;
            }
        }
        return null;
    }

    public function save(Transaction $transaction): void
    {
        $items = $this->all();
        $found = false;
        foreach ($items as $index => $item) {
            if ($item->getId() === $transaction->getId()) {
                $items[$index] = $transaction;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $items[] = $transaction;
        }
        $this->write($this->serializeItems($items));
    }
}
