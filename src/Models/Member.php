<?php
declare(strict_types=1);

namespace EbookLibrary\Models;

class Member extends User
{
    public function __construct(string $id, string $name, string $email, string $passwordHash)
    {
        parent::__construct($id, $name, $email, $passwordHash, 'member');
    }
}
