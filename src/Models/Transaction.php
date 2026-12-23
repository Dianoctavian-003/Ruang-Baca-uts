<?php
declare(strict_types=1);

namespace EbookLibrary\Models;

use EbookLibrary\Contracts\Storable;

class Transaction implements Storable
{
    public function __construct(
        private string $id,
        private string $userId,
        private string $ebookId,
        private string $borrowedAt,
        private string $dueAt,
        private ?string $returnedAt = null,
        private string $ebookTitle = '',
        private string $ebookAuthor = ''
    ) {
    }

    public function getId(): string { return $this->id; }
    public function getUserId(): string { return $this->userId; }
    public function getEbookId(): string { return $this->ebookId; }
    public function getBorrowedAt(): string { return $this->borrowedAt; }
    public function getDueAt(): string { return $this->dueAt; }
    public function getReturnedAt(): ?string { return $this->returnedAt; }
    public function getEbookTitle(): string { return $this->ebookTitle; }
    public function getEbookAuthor(): string { return $this->ebookAuthor; }
    public function isActive(): bool { return $this->returnedAt === null; }
    public function markReturned(string $date): void { $this->returnedAt = $date; }
    public function preserveEbookDetails(string $title, string $author): void
    {
        if ($this->ebookTitle === '') {
            $this->ebookTitle = $title;
        }
        if ($this->ebookAuthor === '') {
            $this->ebookAuthor = $author;
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->userId,
            'ebookId' => $this->ebookId,
            'borrowedAt' => $this->borrowedAt,
            'dueAt' => $this->dueAt,
            'returnedAt' => $this->returnedAt,
            'ebookTitle' => $this->ebookTitle,
            'ebookAuthor' => $this->ebookAuthor,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['id'] ?? ''),
            (string) ($data['userId'] ?? ''),
            (string) ($data['ebookId'] ?? ''),
            (string) ($data['borrowedAt'] ?? ''),
            (string) ($data['dueAt'] ?? ''),
            isset($data['returnedAt']) ? (string) $data['returnedAt'] : null,
            (string) ($data['ebookTitle'] ?? ''),
            (string) ($data['ebookAuthor'] ?? '')
        );
    }
}
