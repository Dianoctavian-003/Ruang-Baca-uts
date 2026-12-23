<?php
declare(strict_types=1);

namespace EbookLibrary\Contracts;

interface Storable
{
    public function toArray(): array;
}
