<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Controller/SessionController.php';
// require_once __DIR__ . '/../../Controller/LoginController.php';

// use App\Controller\LoginController;
use App\Controller\SessionController;

SessionController::startSession();

$message = '';
$messageColor = 'red';

if (SessionController::getErrorMessage() !== null) {
    $message = (string) SessionController::getErrorMessage();
    $messageColor = 'red';
    SessionController::removeErrorMessage();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="login-box">
        <h2>Sistema de Controle de Serviços</h2>

        <form id="login-form" method="post" action="../../Bridge/loginBridge.php">
            <input type="email" id="email" name="email" placeholder="Email" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <div class="button-container">
                <button type="submit">Login</button>
                <p class="register-link">
                    <a href="../register/register.php">Criar conta</a>
                </p>
            </div>
        </form>
        <p id="message" style="color: <?= htmlspecialchars($messageColor, ENT_QUOTES, 'UTF-8'); ?>;">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    </div>
    </div>

    <script src="login.js"></script>

</body>

</html>