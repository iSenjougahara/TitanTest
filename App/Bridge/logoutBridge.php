<?php

declare(strict_types=1);

require_once __DIR__ . '/../Controller/SessionController.php';
require_once __DIR__ . '/../Controller/LoginController.php';

use App\Controller\LoginController;
use App\Controller\SessionController;

SessionController::startSession();

$loginController = new LoginController();
$loginController->logout();

header('Location: ../View/login/login.php');
exit;
