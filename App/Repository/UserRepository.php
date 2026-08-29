<?php

declare(strict_types=1);

namespace App\Repository;

require_once __DIR__ . '/../Database/Connection.php';

use App\Database\Connection;

final class UserRepository
{
    public function findById(int $id): ?array
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT id_user, name, email, password, ativo FROM `user` WHERE id_user = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('SELECT id_user, name, email, password, ativo FROM `user` WHERE LOWER(email) = LOWER(:email) LIMIT 1');
        $stmt->execute([':email' => trim($email)]);

        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $name, string $email, string $password): bool
    {
        $name = trim($name);
        $email = trim($email);
        $password = (string) $password;

        if ($name === '' || $email === '' || $password === '') {
            return false;
        }

        if ($this->findByEmail($email) !== null) {
            return false;
        }

        $pdo = Connection::get();
        $stmt = $pdo->prepare('INSERT INTO `user` (name, email, password, created_at, update_at, ativo) VALUES (:name, :email, :password, NOW(), NOW(), 1)');
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return $stmt->rowCount() > 0;
    }
}
