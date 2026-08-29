<?php

declare(strict_types=1);

namespace App\Controller;

require_once __DIR__ . '/SessionController.php';
require_once __DIR__ . '/../Repository/UserRepository.php';
require_once __DIR__ . '/../Repository/ServicoRepository.php';
require_once __DIR__ . '/../Service/MailService.php';

use App\Controller\SessionController;
use App\Repository\UserRepository;
use App\Repository\ServicoRepository;
use App\Service\MailService;

final class DashboardController
{
    public function filterDashboard(array $filters): array
    {
        $servicoRepository = new ServicoRepository();

        $filters = [
            'inicio' => $filters['inicio'] ?? '',
            'fim' => $filters['fim'] ?? '',
            'descricao' => $filters['descricao'] ?? '',
            'status' => $filters['status'] ?? '',
            'user' => $filters['user'] ?? '',
        ];
        $result = $servicoRepository->listAll($filters);

        return $result;
    }

    public function finalizeServiceStatus(int $id): bool
    {
        $servicoRepository = new ServicoRepository();
        $service = $servicoRepository->findByIdWithUser($id);

        if (!$service) {
            return false;
        }

        $price = (float) ($service['price'] ?? 0);
        if ($price < 0) {
            return false;
        }

        $commissionRate = $this->resolveCommissionRate($price);
        $commissionValue = round($price * $commissionRate, 3);

        $updated = $servicoRepository->finalizeByIdWithCommission($id, $commissionValue);
        if (!$updated) {
            return false;
        }

        $mailService = new MailService();
        $to = (string) ($service['user_email'] ?? '');
        $description = (string) ($service['description'] ?? '');
        $formattedPrice = number_format($price, 2, ',', '.');
        $formattedCommission = number_format($commissionValue, 2, ',', '.');

        $subject = 'Servico finalizado - TitanTest';
        $message = "Ola, {$service['user_name']}!\n\n";
        $message .= "Seu servico foi finalizado com sucesso.\n";
        $message .= "Servico: {$description}\n";
        $message .= "Valor: R$ {$formattedPrice}\n";
        $message .= "Comissao: R$ {$formattedCommission} ({$this->formatRatePercent($commissionRate)})\n";
        $message .= "Data de finalizacao: " . date('d/m/Y H:i:s') . "\n";

        $mailService->send($to, $subject, $message);

        return true;
    }

    public function deleteServiceStatus(int $id): bool
    {
        $servicoRepository = new ServicoRepository();
        return $servicoRepository->deleteById($id);
    }

    public function createService(array $data): bool
    {
        $userId = (int) SessionController::getSession('user_id', 0);

        if ($userId <= 0) {
            $userEmail = trim((string) SessionController::getSession('user_email', ''));
            if ($userEmail === '') {
                return false;
            }

            $userRepository = new UserRepository();
            $user = $userRepository->findByEmail($userEmail);

            if (!$user) {
                return false;
            }

            $userId = (int) ($user['id_user'] ?? 0);
        }

        if ($userId <= 0) {
            return false;
        }

        $data['user_id_user'] = $userId;

        $servicoRepository = new ServicoRepository();
        return $servicoRepository->create($data);
    }

    public function getServiceById(int $id): ?array
    {
        $servicoRepository = new ServicoRepository();
        return $servicoRepository->findById($id);
    }

    public function updateService(int $id, array $data): bool
    {
        $servicoRepository = new ServicoRepository();
        return $servicoRepository->update($id, $data);
    }

    public function getPendingServices(int $userId): int
    {
        $servicoRepository = new ServicoRepository();
        return $servicoRepository->countPendingByUserId($userId);
    }

    public function calculateTotalPrestado(int $userId): float
    {
        $totalPrestado = 0.0;
        $servicoRepository = new ServicoRepository();
        $totalPrestado = $servicoRepository->totalPrestadoByUserId($userId);
        return $totalPrestado;
    }

    public function getUserName(int $userId): ?string
    {
        $userRepository = new UserRepository();
        $user = $userRepository->findById($userId);
        return $user ? (string) ($user['name'] ?? '') : null;
    }

    private function resolveCommissionRate(float $price): float
    {
        if ($price > 10000) {
            return 0.20;
        }

        if ($price > 1000) {
            return 0.10;
        }

        return 0.05;
    }

    //converte a taxa de comissão em porcentagem para exibição no email
    private function formatRatePercent(float $rate): string
    {
        return number_format($rate * 100, 0, ',', '.') . '%';
    }
}
