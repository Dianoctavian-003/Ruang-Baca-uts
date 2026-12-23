<?php
declare(strict_types=1);

namespace EbookLibrary\Repositories;

use EbookLibrary\Models\Ebook;

class EbookRepository extends JsonRepository
{
    /** @return Ebook[] */
    public function all(): array
    {
        return array_map(Ebook::fromArray(...), $this->read());
    }

    public function find(string $id): ?Ebook
    {
        foreach ($this->all() as $ebook) {
            if ($ebook->getId() === $id) {
                return $ebook;
            }
        }
        return null;
    }

    public function save(Ebook $ebook): void
    {
        $items = $this->all();
        $found = false;
        foreach ($items as $index => $item) {
            if ($item->getId() === $ebook->getId()) {
                $items[$index] = $ebook;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $items[] = $ebook;
        }
        $this->write($this->serializeItems($items));
    }

    public function delete(string $id): void
    {
        $items = array_values(array_filter(
            $this->all(),
            static fn (Ebook $ebook): bool => $ebook->getId() !== $id
        ));
        $this->write($this->serializeItems($items));
    }
}
