<?php

declare(strict_types=1);

namespace App\Core;

final class Env
{

//classe pra leitura da .env
    public static function load(string $path): array
    {
        $data = [];

        if (!is_file($path)) {
            return $data;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            [$key, $value] = array_pad(explode('=', $trimmed, 2), 2, '');
            $data[trim($key)] = trim($value);
        }

        return $data;
    }
}
