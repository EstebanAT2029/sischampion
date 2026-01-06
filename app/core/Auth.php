<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
  public static function check(): bool
  {
    return !empty($_SESSION['user']);
  }

  public static function user(): ?array
  {
    return $_SESSION['user'] ?? null;
  }

  public static function permisos(): array
  {
    return $_SESSION['permisos'] ?? [];
  }

  public static function puede(string $slugModulo, string $accion): bool
  {
    // accion esperada: puede_ver | puede_crear | puede_editar | puede_eliminar | puede_registrar
    return (bool)($_SESSION['permisos'][$slugModulo][$accion] ?? false);
  }

  public static function requireLogin(): void
  {
    if (!self::check()) {
      $config = require __DIR__ . '/../config/config.php';
      $base = $config['app']['base_path'] ?? '';
      header('Location: ' . $base . '/login');
      exit;
    }
  }

  public static function logout(): void
  {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
      );
    }
    session_destroy();
  }
}