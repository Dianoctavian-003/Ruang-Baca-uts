<?php
declare(strict_types=1);

namespace EbookLibrary\Services;

use EbookLibrary\Exceptions\AppException;
use EbookLibrary\Models\Member;
use EbookLibrary\Models\User;
use EbookLibrary\Repositories\UserRepository;

class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }

    public function register(string $name, string $email, string $password): User
    {
        $name = trim($name);
        $email = strtolower(trim($email));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            throw new AppException('Lengkapi nama, gunakan email valid, dan kata sandi minimal 8 karakter.');
        }
        if ($this->users->findByEmail($email) !== null) {
            throw new AppException('Email tersebut sudah terdaftar.');
        }

        $user = new Member(bin2hex(random_bytes(8)), $name, $email, password_hash($password, PASSWORD_DEFAULT));
        $this->users->save($user);
        return $user;
    }

    public function login(string $email, string $password, string $requestedRole): User
    {
        if (!in_array($requestedRole, ['customer', 'admin'], true)) {
            throw new AppException('Pilih jenis akun yang valid.');
        }

        $user = $this->users->findByEmail(trim($email));
        if ($user === null || !password_verify($password, $user->getPasswordHash())) {
            throw new AppException('Email atau kata sandi tidak sesuai.');
        }
        if (($requestedRole === 'admin') !== $user->isAdmin()) {
            throw new AppException('Jenis akun tidak sesuai dengan pilihan login. Silakan pilih jenis akun yang benar.');
        }

        return $user;
    }
}
