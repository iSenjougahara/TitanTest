<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Controller/SessionController.php';

use App\Controller\SessionController;

SessionController::startSession();

if (SessionController::getSession('is_logged_in') !== true) {
    header('Location: ../login/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Serviço</title>
    <link rel="stylesheet" href="novo-servico.css">
</head>

<body>
    <div class="container">
        <h2>Adicionar Novo Serviço</h2>
        <form id="service-form" method="post" action="../../Bridge/novoServicoBridge.php">
            <div class="field">
                <label for="description">Descrição</label>
                <input id="description" name="description" type="text" required>
            </div>

            <div class="field">
                <label for="price">Preço</label>
                <input id="price" name="price" type="number" step="0.001" min="0" required>
            </div>

            <div class="actions">
                <button class="btn btn-primary" type="submit">Salvar Serviço</button>
                <a class="btn btn-secondary" href="../dashboard/dashboard.php">Voltar</a>
            </div>
        </form>
    </div>

    <script src="novo-servico.js"></script>
</body>

</html>