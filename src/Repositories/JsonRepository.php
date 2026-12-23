<?php
declare(strict_types=1);

namespace EbookLibrary\Repositories;

use EbookLibrary\Contracts\Storable;
use RuntimeException;

abstract class JsonRepository
{
    public function __construct(protected string $file)
    {
        $directory = dirname($file);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Folder penyimpanan tidak dapat dibuat.');
        }
        if (!is_file($file)) {
            $this->write([]);
        }
    }

    /** @return array<int, array<string, mixed>> */
    protected function read(): array
    {
        $contents = file_get_contents($this->file);
        if ($contents === false) {
            throw new RuntimeException('File data tidak dapat dibaca.');
        }
        $data = json_decode($contents, true);
        if (!is_array($data)) {
            throw new RuntimeException('Format JSON penyimpanan tidak valid.');
        }

        return $data;
    }

    /** @param array<int, array<string, mixed>> $data */
    protected function write(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false || file_put_contents($this->file, $json, LOCK_EX) === false) {
            throw new RuntimeException('Data tidak dapat disimpan.');
        }
    }

    /** @param array<int, Storable> $items */
    protected function serializeItems(array $items): array
    {
        return array_map(static fn (Storable $item): array => $item->toArray(), $items);
    }
}
