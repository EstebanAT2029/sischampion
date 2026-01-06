<?php
$config = require __DIR__ . '/../../config/config.php';
$base = $config['app']['base_path'] ?? '';
$user = $_SESSION['user'] ?? null;
$menu = $_SESSION['menu'] ?? [];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SISFUT</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <header class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a class="font-bold" href="<?= $base ?>/">SISFUT</a>

      <?php if ($user): ?>
        <div class="flex items-center gap-3">
          <span class="text-sm text-gray-600">
            <?= htmlspecialchars($user['nombres']) ?> (<?= htmlspecialchars($user['rol']) ?>)
          </span>
          <a class="text-sm text-red-600 hover:underline" href="<?= $base ?>/logout">Salir</a>
        </div>
      <?php endif; ?>
    </div>
  </header>

  <?php if ($user): ?>
    <nav class="bg-white">
      <div class="max-w-6xl mx-auto px-4 py-2 flex gap-3 flex-wrap">
        <?php foreach ($menu as $item): ?>
          <a class="text-sm px-3 py-1 rounded bg-gray-100 hover:bg-gray-200"
             href="<?= $base ?>/<?= htmlspecialchars($item['slug']) ?>">
            <?= htmlspecialchars($item['nombre']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </nav>
  <?php endif; ?>

  <main class="max-w-6xl mx-auto p-4">