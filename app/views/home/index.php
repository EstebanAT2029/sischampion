<?php
use App\Core\Auth;

$user = Auth::user();
?>
<div class="bg-white rounded-xl shadow p-5">
  <h2 class="text-lg font-bold">Dashboard</h2>
  <p class="text-gray-600 mt-1">Bienvenido, <?= htmlspecialchars($user['nombres']) ?>.</p>

  <div class="mt-4 text-sm text-gray-700">
    <div><b>Rol:</b> <?= htmlspecialchars($user['rol']) ?></div>
    <div class="mt-2"><b>Permisos cargados:</b></div>
    <pre class="bg-gray-100 p-3 rounded mt-2 overflow-auto text-xs"><?php print_r($_SESSION['permisos']); ?></pre>
  </div>
</div>