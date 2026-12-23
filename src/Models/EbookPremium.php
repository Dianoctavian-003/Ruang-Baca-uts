<?php
declare(strict_types=1);

namespace EbookLibrary\Models;

class EbookPremium extends Ebook
{
    public function getLoanDays(): int { return 14; }
    public function getLateFeePerDay(): int { return 500; }
}
