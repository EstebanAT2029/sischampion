<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class UserModel
{
  private PDO $db;

  public function __construct()
  {
    $this->db = Database::pdo();
  }

  public function findByEmail(string $email): ?array
  {
    $sql = "SELECT u.id, u.nombres, u.email, u.password, u.estado,
                   r.id AS rol_id, r.nombre AS rol_nombre
            FROM usuarios u
            INNER JOIN roles r ON r.id = u.id_rol
            WHERE u.email = :email
            LIMIT 1";
    $st = $this->db->prepare($sql);
    $st->execute(['email' => $email]);
    $row = $st->fetch();
    return $row ?: null;
  }

  public function getPermisosPorRol(int $rolId): array
  {
    $sql = "SELECT m.slug,
                   rmp.puede_ver, rmp.puede_crear, rmp.puede_editar,
                   rmp.puede_eliminar, rmp.puede_registrar
            FROM rol_modulo_permisos rmp
            INNER JOIN modulos m ON m.id = rmp.id_modulo
            WHERE rmp.id_rol = :rol
              AND m.estado = 1";
    $st = $this->db->prepare($sql);
    $st->execute(['rol' => $rolId]);

    $permisos = [];
    while ($r = $st->fetch()) {
      $permisos[$r['slug']] = [
        'puede_ver' => (int)$r['puede_ver'],
        'puede_crear' => (int)$r['puede_crear'],
        'puede_editar' => (int)$r['puede_editar'],
        'puede_eliminar' => (int)$r['puede_eliminar'],
        'puede_registrar' => (int)$r['puede_registrar'],
      ];
    }
    return $permisos;
  }

  public function getMenuPorRol(int $rolId): array
  {
    $sql = "SELECT m.id, m.nombre, m.slug, m.icono, m.orden
            FROM rol_modulo_permisos rmp
            INNER JOIN modulos m ON m.id = rmp.id_modulo
            WHERE rmp.id_rol = :rol
              AND m.estado = 1
              AND rmp.puede_ver = 1
            ORDER BY m.orden ASC";
    $st = $this->db->prepare($sql);
    $st->execute(['rol' => $rolId]);
    return $st->fetchAll() ?: [];
  }
}