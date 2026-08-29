<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Controller/SessionController.php';
require_once __DIR__ . '/../../Controller/DashboardController.php';

use App\Controller\DashboardController;
use App\Controller\SessionController;

SessionController::startSession();

if (SessionController::getSession('is_logged_in') !== true) {
    header('Location: ../login/login.php');
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$dashboardController = new DashboardController();
$service = $id > 0 ? $dashboardController->getServiceById($id) : null;

if (!$service) {
    header('Location: ../dashboard/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Serviço</title>
    <link rel="stylesheet" href="alterar-servico.css">
</head>

<body>
    <div class="container">
        <h2>Alterar Serviço</h2>
        <form id="edit-form" method="post" action="../../Bridge/alterarServicoBridge.php">
            <input type="hidden" name="id" value="<?= (int) $service['id_service']; ?>">

            <div class="field">
                <label for="description">Descrição</label>
                <input id="description" name="description" required value="<?= htmlspecialchars((string) $service['description'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="field">
                <label for="price">Preço</label>
                <input id="price" name="price" type="number" step="0.001" min="0" required value="<?= htmlspecialchars((string) $service['price'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="pendente" <?= ($service['finished_at'] === null) ? 'selected' : ''; ?>>Pendente</option>
                    <option value="finalizado" <?= ($service['finished_at'] !== null) ? 'selected' : ''; ?>>Finalizado</option>
                </select>
            </div>

            <div class="actions">
                <button class="btn btn-primary" type="submit">Salvar Alterações</button>
                <a class="btn btn-secondary" href="../dashboard/dashboard.php">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="alterar-servico.js"></script>
</body>

</html>