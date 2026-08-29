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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../View/dashboard/dashboard.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    header('Location: ../View/dashboard/dashboard.php');
    exit;
}

$controller = new DashboardController();
$success = $controller->updateService($id, [
    'description' => $_POST['description'] ?? '',
    'status' => $_POST['status'] ?? 'pendente',
    'price' => $_POST['price'] ?? 0,
    'comission_user' => $_POST['comission_user'] ?? 0,
]);

header('Location: ../View/dashboard/dashboard.php' . ($success ? '' : '?error=1'));
exit;
