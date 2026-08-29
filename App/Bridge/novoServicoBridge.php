<?php

declare(strict_types=1);

require_once __DIR__ . '/../Controller/SessionController.php';
require_once __DIR__ . '/../Controller/DashboardController.php';

use App\Controller\DashboardController;
use App\Controller\SessionController;

SessionController::startSession();

if (SessionController::getSession('is_logged_in') !== true) {
    header('Location: ../View/login/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dashboardController = new DashboardController();

    $data = [
        'description' => trim((string) ($_POST['description'] ?? '')),
        'status' => trim((string) ($_POST['status'] ?? 'pendente')),
        'price' => (float) ($_POST['price'] ?? 0),
        'comission_user' => (float) (0),
    ];

    $dashboardController->createService($data);
    header('Location: ../View/dashboard/dashboard.php');
    exit;
}

header('Location: ../View/novo-servico/novo-servico.php');
exit;
