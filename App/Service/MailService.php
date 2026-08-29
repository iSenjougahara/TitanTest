<?php

declare(strict_types=1);

namespace App\Service;

final class MailService
{
    public function send(string $to, string $subject, string $message): bool
    {
        $to = trim($to);
        if ($to === '') {
            return false;
        }

        $from = 'no-reply@titantest.local';

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/plain; charset=UTF-8',
            'From: TitanTest <' . $from . '>',
            'Reply-To: ' . $from,
            'X-Mailer: PHP/' . phpversion(),
        ];

        return mail($to, $subject, $message, implode("\r\n", $headers));
    }
}
