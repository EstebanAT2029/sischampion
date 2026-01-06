<?php
$config = require __DIR__ . '/../../config/config.php';
$base = $config['app']['base_path'] ?? '';
?>
<div class="min-h-[70vh] flex items-center justify-center">
  <div class="w-full max-w-md bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-bold mb-1">Iniciar sesión</h1>
    <p class="text-sm text-gray-600 mb-4">Accede al sistema de campeonato</p>

    <?php if (!empty($error)): ?>
      <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= $base ?>/login" class="space-y-3">
      <div>
        <label class="text-sm font-medium">Email</label>
        <input name="email" type="email" class="w-full border rounded px-3 py-2"
               placeholder="admin@demo.com" required>
      </div>

      <div>
        <label class="text-sm font-medium">Contraseña</label>
        <input name="password" type="password" class="w-full border rounded px-3 py-2"
               placeholder="********" required>
      </div>

      <button class="w-full bg-black text-white rounded py-2 font-semibold hover:opacity-90">
        Entrar
      </button>
    </form>
  </div>
</div>