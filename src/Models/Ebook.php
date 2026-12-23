<?php
declare(strict_types=1);

namespace EbookLibrary\Models;

use EbookLibrary\Contracts\Borrowable;

class Ebook extends Media implements Borrowable
{
    public function getLoanDays(): int { return 7; }
    public function getLateFeePerDay(): int { return 1000; }

    public static function fromArray(array $data): self
    {
        $arguments = [
            (string) ($data['id'] ?? ''),
            (string) ($data['title'] ?? ''),
            (string) ($data['author'] ?? ''),
            (string) ($data['description'] ?? ''),
            (string) ($data['category'] ?? 'Umum'),
            (string) ($data['cover'] ?? ''),
            (bool) ($data['available'] ?? true),
        ];

        return ($data['type'] ?? 'regular') === 'premium'
            ? new EbookPremium(...$arguments)
            : new self(...$arguments);
    }
}
