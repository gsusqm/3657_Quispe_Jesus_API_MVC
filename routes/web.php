<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ViewController;
use App\Middleware\AuthMiddleware;

/*
 * Rutas de la interfaz web (vistas).
 * Las rutas /api/* se registran en routes/api.php.
 */

$viewController = new ViewController();
$authController = new AuthController($db);

// Portada pública
$router->get('/', [$viewController, 'landing']);

// Autenticación (sesión)
$router->get('/login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);
$router->post('/logout', [$authController, 'logout']);

// Panel administrativo (protegido por sesión)
$router->get('/admin', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->dashboard();
});

// Módulo de productos: interfaz que consume la API REST
$router->get('/admin/productos', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->products();
});

// Módulo de categorías: interfaz que consume la API REST
$router->get('/admin/categorias', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->categories();
});

// Módulos con API implementada y vista en desarrollo
$router->get('/admin/clientes', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->underConstruction('Clientes');
});

$router->get('/admin/estados-pedido', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->underConstruction('Estados de pedido');
});

$router->get('/admin/pedidos', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->underConstruction('Pedidos');
});

$router->get('/admin/detalle-pedidos', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->underConstruction('Detalle de pedidos');
});
