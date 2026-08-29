<?php

declare(strict_types=1);

namespace App\Controller;

require_once __DIR__ . '/../Repository/UserRepository.php';
require_once __DIR__ . '/SessionController.php';

use App\Controller\SessionController;
use App\Repository\UserRepository;

final class LoginController
{
    public function attemptLogin(string $email, string $password): bool
    {
        $email = trim($email);
        $password = (string) $password;

        if ($email === '' || $password === '') {
            return false;
        }

        $userRepository = new UserRepository();
        $user = $userRepository->findByEmail($email);

        if (!$user) {
            return false;
        }

        if ((int) ($user['ativo'] ?? 0) !== 1) {
            return false;
        }

        $storedPassword = (string) ($user['password'] ?? '');
        $passwordMatches = false;

        if (!$passwordMatches && $storedPassword !== '' && password_verify($password, $storedPassword)) {
            $passwordMatches = true;
        }

        if (!$passwordMatches) {
            return false;
        }

        SessionController::setUserSession(
            (int) ($user['id_user'] ?? 0),
            (string) ($user['name'] ?? ''),
            (string) ($user['email'] ?? '')
        );

        return true;
    }

  public function logout(): void
    {
        SessionController::destroySession();
    }
}
