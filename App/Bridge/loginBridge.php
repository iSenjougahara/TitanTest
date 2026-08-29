<?php

declare(strict_types=1);

require_once __DIR__ . '/../Controller/LoginController.php';
require_once __DIR__ . '/../Controller/SessionController.php';

use App\Controller\LoginController;
use App\Controller\SessionController;

SessionController::startSession();

if (isset($_POST['email'], $_POST['password'])) {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $loginController = new LoginController();
    $ok = $loginController->attemptLogin($email, $password);

    if ($ok) {
        header('Location: ../View/dashboard/dashboard.php');
        exit;
    } else {
        SessionController::setErrorMessage('Ops, Email ou Senha inválido');
        header('Location: ../View/login/login.php');
        exit;
    }
}

header('Location: ../View/login/login.php');
exit;