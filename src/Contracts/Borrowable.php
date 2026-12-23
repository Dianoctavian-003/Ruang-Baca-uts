<?php
declare(strict_types=1);

namespace EbookLibrary\Contracts;

interface Borrowable
{
    public function getLoanDays(): int;

    public function getLateFeePerDay(): int;
}
