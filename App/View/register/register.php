<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Controller/SessionController.php';

use App\Controller\SessionController;

SessionController::startSession();

$message = '';
if (SessionController::getErrorMessage() !== null) {
    $message = (string) SessionController::getErrorMessage();
    SessionController::removeErrorMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="register.css">
</head>

<body>
    <div class="register-box">
        <h2>Register</h2>
        <form method="post" action="../../Bridge/registerBridge.php">
            <input type="text" name="name" placeholder="Nome" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="button-container">
                <button type="submit">Create account</button>
                <p class="back">
                    <a href="../login/login.php">Back to login</a>
                </p>
            </div>
            <p id="message" style="color: red;">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        </form>
    </div>
    <script src="register.js"></script>
</body>

</html>