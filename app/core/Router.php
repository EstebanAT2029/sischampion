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
      $uri = $_SERVER['REQUEST_URI'] ?? '/';

      // Quitar query string
      $path = parse_url($uri, PHP_URL_PATH) ?? '/';

      $config = require __DIR__ . '/../config/config.php';
      $basePath = $config['app']['base_path'] ?? '';

      // Quitar base_path del inicio
      if ($basePath && strpos($path, $basePath) === 0) {
          $path = substr($path, strlen($basePath));
      }

      // Normalizar
      $path = '/' . trim($path, '/');
      if ($path === '//') {
          $path = '/';
      }

      $handler = $this->routes[$method][$path] ?? null;

      if (!$handler) {
          http_response_code(404);
          exit('404 - Ruta no encontrada');
      }

      [$controller, $action] = explode('@', $handler);
      $controllerClass = 'App\\Controllers\\' . $controller;

      $obj = new $controllerClass();
      $obj->$action();
  }

  private function normalize(string $path): string
  {
    $path = '/' . trim($path, '/');
    return $path === '' ? '/' : $path;
  }
}