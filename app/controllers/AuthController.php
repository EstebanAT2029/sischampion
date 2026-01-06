<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;

final class AuthController extends Controller
{
  public function showLogin(): void
  {
    if (!empty($_SESSION['user'])) {
      $this->redirect('/');
    }
    $this->view('auth/login', ['error' => null]);
  }

  public function login(): void
  {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
      $this->view('auth/login', ['error' => 'Completa email y contraseña.']);
      return;
    }

    $userModel = new UserModel();
    $user = $userModel->findByEmail($email);

    if (!$user || (int)$user['estado'] !== 1) {
      $this->view('auth/login', ['error' => 'Credenciales inválidas.']);
      return;
    }

    if (!password_verify($pass, $user['password'])) {
      $this->view('auth/login', ['error' => 'Credenciales inválidas.']);
      return;
    }

    // Cargar permisos y menú en sesión
    $permisos = $userModel->getPermisosPorRol((int)$user['rol_id']);
    $menu = $userModel->getMenuPorRol((int)$user['rol_id']);

    // Regenerar ID de sesión por seguridad
    session_regenerate_id(true);

    $_SESSION['user'] = [
      'id' => (int)$user['id'],
      'nombres' => $user['nombres'],
      'email' => $user['email'],
      'rol_id' => (int)$user['rol_id'],
      'rol' => $user['rol_nombre'],
    ];
    $_SESSION['permisos'] = $permisos;
    $_SESSION['menu'] = $menu;

    $this->redirect('/');
  }

  public function logout(): void
  {
    \App\Core\Auth::logout();
    $this->redirect('/login');
  }
}