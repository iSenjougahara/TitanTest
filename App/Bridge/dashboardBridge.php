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

    if (isset($_POST['finalizar'])) {
        $id = (int) ($_POST['finalizar'] ?? 0);
        $dashboardController->finalizeServiceStatus($id);
    } elseif (isset($_POST['excluir'])) {
        $id = (int) ($_POST['excluir'] ?? 0);
        $dashboardController->deleteServiceStatus($id);
    }

    header('Location: ../View/dashboard/dashboard.php');
    exit;
}

header('Location: ../View/dashboard/dashboard.php');
exit;
