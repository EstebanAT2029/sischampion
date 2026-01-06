<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../app/core/Autoload.php';

use App\Core\Router;

$router = new Router();

// Rutas
$router->get('/', 'HomeController@index');
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

$router->dispatch();
