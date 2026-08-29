<?php

declare(strict_types=1);

require_once __DIR__ . '/../Controller/RegisterController.php';
require_once __DIR__ . '/../Controller/SessionController.php';
require_once __DIR__ . '/../Repository/UserRepository.php';

use App\Controller\RegisterController;
use App\Controller\SessionController;
use App\Repository\UserRepository;

SessionController::startSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $registerController = new RegisterController();
    $ok = $registerController->register($name, $email, $password);

    if ($ok) {
        $userRepository = new UserRepository();
        $user = $userRepository->findByEmail($email);

        SessionController::setUserSession(
            (int) ($user['id_user'] ?? 0),
            (string) ($user['name'] ?? ''),
            (string) ($user['email'] ?? '')
        );
        header('Location: ../View/dashboard/dashboard.php');
        exit;
    }

    SessionController::setErrorMessage('Unable to create account.');
    header('Location: ../View/register/register.php');
    exit;
}

header('Location: ../View/register/register.php');
exit;
