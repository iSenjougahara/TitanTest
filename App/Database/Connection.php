<?php

declare(strict_types=1);

namespace App\Database;

use PDO;
use PDOException;
use App\Core\Env;

require_once __DIR__ . '/../Core/Env.php';

final class Connection
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function get(): PDO
    {
        if (self::$instance === null) {
            $env = Env::load(dirname(__DIR__, 2) . '/.env');

            $host = $env['DB_HOST'] ?? '127.0.0.1';
            $name = $env['DB_NAME'] ?? '';
            $user = $env['DB_USER'] ?? 'root';
            $pass = $env['DB_PASS'] ?? '';
            $port = $env['PORT']    ?? '3306';

            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

            try {
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                throw new PDOException('Database connection failed: ' . $e->getMessage());
            }
        }

        return self::$instance;
    }

}
