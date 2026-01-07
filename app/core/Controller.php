<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
  protected function view(string $view, array $data = []): void
  {
    extract($data);
    require __DIR__ . '/../views/partials/header.php';
    require __DIR__ . '/../views/' . $view . '.php';
    require __DIR__ . '/../views/partials/footer.php';
  }

  protected function redirect(string $path): void
  {
    $config = require __DIR__ . '/../config/config.php';
    $base = $config['app']['base_path'] ?? '';
    header('Location: ' . $base . $path);
    exit;
  }
}