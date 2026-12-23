<?php
declare(strict_types=1);

namespace EbookLibrary\Models;

use EbookLibrary\Contracts\Storable;

class User implements Storable
{
    public function __construct(
        private string $id,
        private string $name,
        private string $email,
        private string $passwordHash,
        private string $role = 'member'
    ) {
    }

    public function getId(): string { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getPasswordHash(): string { return $this->passwordHash; }
    public function getRole(): string { return $this->role; }
    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->passwordHash,
            'role' => $this->role,
        ];
    }

    public static function fromArray(array $data): User
    {
        $arguments = [
            (string) ($data['id'] ?? ''),
            (string) ($data['name'] ?? ''),
            (string) ($data['email'] ?? ''),
            (string) ($data['password'] ?? ''),
        ];

        return ($data['role'] ?? 'member') === 'admin'
            ? new Admin(...$arguments)
            : new Member(...$arguments);
    }
}
