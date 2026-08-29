<?php

declare(strict_types=1);

namespace App\Controller;

final class SessionController
{
	public static function startSession(): void
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}
	}

	public static function setUserSession(int $userId, string $userName, string $userEmail): void
	{
		self::setSession('user_id', $userId);
		self::setSession('user_name', $userName);
		self::setSession('user_email', $userEmail);
		self::setSession('is_logged_in', true);

        session_regenerate_id(true);

	}

	public static function setSession(string $key, mixed $value): void
	{
		$_SESSION[$key] = $value;
	}

	public static function getSession(string $key, mixed $default = null): mixed
	{
		return $_SESSION[$key] ?? $default;
	}

	public static function removeSession(string $key): void
	{
		unset($_SESSION[$key]);
	}

	public static function destroySession(): void
	{
		$_SESSION = [];
		session_destroy();
	}

	public static function setErrorMessage(string $message): void
	{
		self::setSession('errorMessage', $message);
	}

	public static function getErrorMessage(): ?string
	{
		return self::getSession('errorMessage');
	}

	public static function removeErrorMessage(): void
	{
		self::removeSession('errorMessage');
	}
}
