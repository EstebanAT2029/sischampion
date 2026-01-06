<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
  private array $routes = ['GET' => [], 'POST' => []];

  public function get(string $path, string $handler): void
  {
    $this->routes['GET'][$this->normalize($path)] = $handler;
  }

  public function post(string $path, string $handler): void
  {
    $this->routes['POST'][$this->normalize($path)] = $handler;
  }

  public function dispatch(): void
  {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    $config = require __DIR__ . '/../config/config.php';
    $base = $config['app']['base_path'] ?? '';
    if ($base && str_starts_with($path, $base)) {
      $path = substr($path, strlen($base));
      if ($path === '') $path = '/';
    }

    $path = $this->normalize($path);
    $handler = $this->routes[$method][$path] ?? null;

    if (!$handler) {
      http_response_code(404);
      exit('404 - Ruta no encontrada');
    }

    [$controller, $action] = explode('@', $handler);
    $controllerClass = 'App\\Controllers\\' . $controller;

    if (!class_exists($controllerClass)) {
      http_response_code(500);
      exit('Controlador no existe');
    }

    $obj = new $controllerClass();
    if (!method_exists($obj, $action)) {
      http_response_code(500);
      exit('Acción no existe');
    }

    $obj->$action();
  }

  private function normalize(string $path): string
  {
    $path = '/' . trim($path, '/');
    return $path === '' ? '/' : $path;
  }
}