<?php
declare(strict_types=1);

namespace EbookLibrary\Models;

use EbookLibrary\Contracts\Storable;

abstract class Media implements Storable
{
    public function __construct(
        private string $id,
        private string $title,
        private string $author,
        private string $description,
        private string $category,
        private string $cover,
        private bool $available = true
    ) {
    }

    public function getId(): string { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getAuthor(): string { return $this->author; }
    public function getDescription(): string { return $this->description; }
    public function getCategory(): string { return $this->category; }
    public function getCover(): string { return $this->cover; }
    public function isAvailable(): bool { return $this->available; }
    public function setAvailable(bool $available): void { $this->available = $available; }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'description' => $this->description,
            'category' => $this->category,
            'cover' => $this->cover,
            'available' => $this->available,
            'type' => $this instanceof EbookPremium ? 'premium' : 'regular',
        ];
    }
}
