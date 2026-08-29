<?php

declare(strict_types=1);

namespace App\Controller;

require_once __DIR__ . '/../Repository/UserRepository.php';

use App\Repository\UserRepository;

final class RegisterController
{
    public function register(string $name, string $email, string $password): bool
    {
        $name = trim($name);
        $email = trim($email);
        $password = (string) $password;

        if ($name === '' || $email === '' || $password === '') {
            return false;
        }

        $userRepository = new UserRepository();
        return $userRepository->create($name, $email, $password);
    }
}
