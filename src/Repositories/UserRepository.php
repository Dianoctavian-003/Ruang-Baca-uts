<?php
declare(strict_types=1);

namespace EbookLibrary\Repositories;

use EbookLibrary\Models\User;

class UserRepository extends JsonRepository
{
    /** @return User[] */
    public function all(): array
    {
        return array_map(User::fromArray(...), $this->read());
    }

    public function findByEmail(string $email): ?User
    {
        foreach ($this->all() as $user) {
            if (strtolower($user->getEmail()) === strtolower($email)) {
                return $user;
            }
        }
        return null;
    }

    public function find(string $id): ?User
    {
        foreach ($this->all() as $user) {
            if ($user->getId() === $id) {
                return $user;
            }
        }
        return null;
    }

    public function save(User $user): void
    {
        $users = $this->all();
        $found = false;
        foreach ($users as $index => $item) {
            if ($item->getId() === $user->getId()) {
                $users[$index] = $user;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $users[] = $user;
        }
        $this->write($this->serializeItems($users));
    }
}
