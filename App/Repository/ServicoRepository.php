<?php

declare(strict_types=1);

namespace App\Repository;

require_once __DIR__ . '/../Database/Connection.php';

use App\Database\Connection;

final class ServicoRepository
{

    //filtro
    public function listAll(array $filters = []): array
    {
        $pdo = Connection::get();

        $sql = 'SELECT s.id_service, s.description, s.price, s.created_at, s.update_at, s.finished_at,
                       s.comission_user, s.user_id_user, u.name AS user_name
                FROM service s
                INNER JOIN `user` u ON u.id_user = s.user_id_user
                WHERE 1 = 1';

        $params = [];

        if (!empty($filters['inicio'])) {
            $sql .= ' AND DATE(s.created_at) >= :inicio';
            $params[':inicio'] = $filters['inicio'];
        }

        if (!empty($filters['fim'])) {
            $sql .= ' AND DATE(s.created_at) <= :fim';
            $params[':fim'] = $filters['fim'];
        }

        if (!empty($filters['descricao'])) {
            $sql .= ' AND s.description LIKE :descricao';
            $params[':descricao'] = '%' . $filters['descricao'] . '%';
        }

        if (!empty($filters['status'])) {
            if (strtolower((string) $filters['status']) === 'finalizado') {
                $sql .= ' AND s.finished_at IS NOT NULL';
            }

            if (strtolower((string) $filters['status']) === 'pendente') {
                $sql .= ' AND s.finished_at IS NULL';
            }
        }

        if (!empty($filters['user'])) {
            $sql .= ' AND u.name LIKE :user';
            $params[':user'] = '%' . $filters['user'] . '%';
        }

        $sql .= ' ORDER BY s.id_service DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function listPendingTop(int $limit = 5): array
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT id_service, description, price FROM service WHERE finished_at IS NULL ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function listLatest(int $limit = 5): array
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT id_service, description, price, finished_at FROM service ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countPendingByUserId(int $userId): int
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM service s WHERE s.finished_at IS NULL AND s.user_id_user = :userId');
        $stmt->execute([
            ':userId' => $userId,
        ]);

        $result = $stmt->fetch();
        return (int) ($result['total'] ?? 0);
    }

    public function updateById(int $id, string $status): bool
    {
        $pdo = Connection::get();
        if ($status === 'finalizado') {
            $stmt = $pdo->prepare('UPDATE service SET finished_at = NOW(), update_at = NOW() WHERE id_service = :id');
            $stmt->execute([':id' => $id]);
            return $stmt->rowCount() > 0;
        }

        $stmt = $pdo->prepare('UPDATE service SET finished_at = NULL, update_at = NOW() WHERE id_service = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function finalizeByIdWithCommission(int $id, float $commission): bool
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('UPDATE service SET finished_at = NOW(), comission_user = :comission_user, update_at = NOW() WHERE id_service = :id');
        $stmt->execute([
            ':comission_user' => $commission,
            ':id' => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function deleteById(int $id): bool
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('DELETE FROM service WHERE id_service = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function create(array $data): bool
    {
        $pdo = Connection::get();

        $description = trim((string) ($data['description'] ?? ''));
        $price = (float) ($data['price'] ?? 0);
        $comissionUser = (float) ($data['comission_user'] ?? 0);
        $userId = (int) ($data['user_id_user'] ?? 0);
        $status = strtolower(trim((string) ($data['status'] ?? 'pendente')));

        if ($description === '' || $price < 0 || $comissionUser < 0 || $userId <= 0) {
            return false;
        }

        $finishedAt = $status === 'finalizado' ? date('Y-m-d H:i:s') : null;

        $stmt = $pdo->prepare('INSERT INTO service (description, price, created_at, update_at, finished_at, comission_user, user_id_user)
                                 VALUES (:description, :price, NOW(), NOW(), :finished_at, :comission_user, :user_id_user)');
        $stmt->execute([
            ':description' => $description,
            ':price' => $price,
            ':finished_at' => $finishedAt,
            ':comission_user' => $comissionUser,
            ':user_id_user' => $userId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function findById(int $id): ?array
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT s.id_service, s.description, s.price, s.created_at, s.update_at, s.finished_at, s.comission_user, s.user_id_user
                               FROM service s
                               WHERE s.id_service = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $service = $stmt->fetch();
        return $service ?: null;
    }

    public function findByIdWithUser(int $id): ?array
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT s.id_service, s.description, s.price, s.created_at, s.update_at, s.finished_at, s.comission_user, s.user_id_user,
                                      u.name AS user_name, u.email AS user_email
                               FROM service s
                               INNER JOIN `user` u ON u.id_user = s.user_id_user
                               WHERE s.id_service = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $service = $stmt->fetch();
        return $service ?: null;
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Connection::get();

        $description = trim((string) ($data['description'] ?? ''));
        $status = strtolower(trim((string) ($data['status'] ?? 'pendente')));
        $price = (float) ($data['price'] ?? 0);
        $comissionUser = (float) ($data['comission_user'] ?? 0);

        if ($description === '' || $price < 0 || $comissionUser < 0) {
            return false;
        }

        $finishedAt = $status === 'finalizado' ? date('Y-m-d H:i:s') : null;

        $stmt = $pdo->prepare('UPDATE service SET description = :description, price = :price, comission_user = :comission_user, finished_at = :finished_at, update_at = NOW()
                                 WHERE id_service = :id');
        $stmt->execute([
            ':description' => $description,
            ':price' => $price,
            ':comission_user' => $comissionUser,
            ':finished_at' => $finishedAt,
            ':id' => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function totalPrestadoByUserId(int $userId): float
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT SUM(price) AS total 
                               FROM service s
                               WHERE s.user_id_user = :userId');
        $stmt->execute([':userId' => $userId]);

        $result = $stmt->fetch();
        return (float) ($result['total'] ?? 0);
    }
}
