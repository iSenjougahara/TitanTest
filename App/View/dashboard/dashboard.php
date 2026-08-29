<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Controller/SessionController.php';
require_once __DIR__ . '/../../Repository/ServicoRepository.php';
require_once __DIR__ . '/../../Controller/DashboardController.php';

use App\Controller\SessionController;
use App\Repository\ServicoRepository;
use App\Controller\DashboardController;

SessionController::startSession();

if (SessionController::getSession('is_logged_in') !== true) {
    header('Location: ../login/login.php');
    exit;
}

$filters = [
    'inicio' => $_GET['inicio'] ?? '',
    'fim' => $_GET['fim'] ?? '',
    'descricao' => $_GET['descricao'] ?? '',
    'status' => $_GET['status'] ?? '',
    'user' => $_GET['user'] ?? '',
];

$servicoRepository = new ServicoRepository();
$services = $servicoRepository->listAll($filters);

$userId = (int) SessionController::getSession('user_id', 0);
$totalPrestado = $servicoRepository->totalPrestadoByUserId($userId);

$pendingCount = $servicoRepository->countPendingByUserId($userId);
$pendingServices = $servicoRepository->listPendingTop(5);
$lattestServices = $servicoRepository->listLatest(5);

$dashboardController = new DashboardController();
$userName = $dashboardController->getUserName($userId);
$currentDate = date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

    <div class="sidenav">
        <span class="userName">Logado Como: </span>
        <span class="userName"><?= htmlspecialchars((string) $userName, ENT_QUOTES, 'UTF-8'); ?></span>
        <hr>
        <span class="userName">Total R$: <?= number_format($totalPrestado, 2, ',', '.'); ?></span>
        <hr>
        <span class="userName">Pendências: <?= $pendingCount; ?></span>
        <hr>
        <span class="userName">Data Atual: <?= htmlspecialchars($currentDate, ENT_QUOTES, 'UTF-8'); ?></span>
        <hr>
        <a class="addService" href="../novo-servico/novo-servico.php">Cadastrar Serviço</a>
        <a class="logout" href="../../Bridge/logoutBridge.php">Logout</a>
    </div>

    <h1>Dashboard</h1>

    <div class="container">

        <div class="panel">
            <div class="list-card">
                <h3>Últimos serviços</h3>
                <?php if ($lattestServices): ?>
                    <ul class="pending-list">
                        <?php foreach ($lattestServices as $lattService): ?>
                            <li>
                                <?= $lattService['id_service'] ?> -
                                <?= htmlspecialchars((string) $lattService['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="empty">Nenhum serviço encontrado.</div>
                <?php endif; ?>
            </div>
            <div class="list-card">
                <h3>Serviços pendentes</h3>
                <?php if ($pendingServices): ?>
                    <ul class="pending-list">
                        <?php foreach ($pendingServices as $service): ?>
                            <li>
                                <?= $service['id_service'] ?> -
                                <?= htmlspecialchars((string) $service['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="empty">Nenhum serviço pendente.</div>
                <?php endif; ?>
            </div>
        </div>


        <div class="filters">
            <h3>Filtros</h3>
            <form id="filtersForm" method="get" action="dashboard.php">
                <div class="filter-grid">
                    <div class="field">
                        <label for="inicio">Período inicial</label>
                        <input type="date" id="inicio" name="inicio" value="<?= htmlspecialchars((string) $filters['inicio'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="field">
                        <label for="fim">Período final</label>
                        <input type="date" id="fim" name="fim" value="<?= htmlspecialchars((string) $filters['fim'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="field">
                        <label for="descricao">Descrição do serviço</label>
                        <input type="text" id="descricao" name="descricao" value="<?= htmlspecialchars((string) $filters['descricao'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Todos</option>
                            <option value="pendente" <?= ($filters['status'] === 'pendente') ? 'selected' : ''; ?>>Pendente</option>
                            <option value="finalizado" <?= ($filters['status'] === 'finalizado') ? 'selected' : ''; ?>>Finalizado</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="user">Usuário</label>
                        <input type="text" id="user" name="user" value="<?= htmlspecialchars((string) $filters['user'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="field">
                        <label class="invisible-label">xd </label>

                        <button class="btn btn-primary" type="submit">Aplicar filtros</button>
                    </div>
                    <div class="field">
                        <label class="invisible-label">xd</label>
                        <a class="limpar" href="dashboard.php">Limpar</a>
                    </div>
                </div>

            </form>
        </div>

        <div class="table-card">
            <h3>Serviços prestados</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Descrição</th>
                        <th>Status</th>
                        <th>Preço</th>
                        <th>Comissão</th>
                        <th>Nome usuário</th>
                        <th>Finalizado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($services): ?>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?= (int) $service['id_service']; ?></td>
                                <td><?= htmlspecialchars((string) $service['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php $status = $service['finished_at'] ? 'finalizado' : 'pendente'; ?>
                                    <span class="status <?= $status; ?>">
                                        <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>R$ <?= number_format((float) $service['price'], 3, ',', '.'); ?></td>
                                <td>R$ <?= number_format((float) $service['comission_user'], 3, ',', '.'); ?></td>
                                <td><?= htmlspecialchars((string) $service['user_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= $service['finished_at'] ? htmlspecialchars((string) $service['finished_at'], ENT_QUOTES, 'UTF-8') : '—'; ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="inline-btn edit" href="../alterar-servico/alterar-servico.php?id=<?= (int) $service['id_service']; ?>">Alterar</a>

                                        <form method="post" action="../../Bridge/dashboardBridge.php">
                                            <input type="hidden" name="excluir" value="<?= (int) $service['id_service']; ?>">
                                            <button type="submit" class="inline-btn delete js-confirm" data-action="excluir este serviço">Excluir</button>
                                        </form>
                                        <?php if (!$service['finished_at']): ?>
                                            <form method="post" action="../../Bridge/dashboardBridge.php">
                                                <input type="hidden" name="finalizar" value="<?= (int) $service['id_service']; ?>">
                                                <button type="submit" class="inline-btn finish js-confirm" data-action="finalizar este serviço">Finalizar</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty">Nenhum serviço encontrado para os filtros informados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    </div>

    <script src="dashboard.js"></script>
</body>

</html>