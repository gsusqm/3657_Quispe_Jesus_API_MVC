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
    $viewController->underConstruction(
        'Clientes',
        'Gestión de los clientes de la imprenta y su historial de compras.',
        ['GET /api/clientes', 'GET /api/clientes/{id}', 'POST /api/clientes', 'PUT /api/clientes/{id}', 'DELETE /api/clientes/{id}']
    );
});

$router->get('/admin/estados-pedido', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->underConstruction(
        'Estados de pedido',
        'Catálogo de estados por los que pasa un pedido, desde el pago hasta la entrega.',
        ['GET /api/estados-pedido', 'GET /api/estados-pedido/{id}', 'POST /api/estados-pedido', 'PUT /api/estados-pedido/{id}', 'DELETE /api/estados-pedido/{id}']
    );
});

$router->get('/admin/pedidos', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->underConstruction(
        'Pedidos',
        'Registro de pedidos con cliente, estado, fecha y total calculado.',
        ['GET /api/pedidos', 'GET /api/pedidos/{id}', 'POST /api/pedidos', 'PUT /api/pedidos/{id}', 'DELETE /api/pedidos/{id}']
    );
});

$router->get('/admin/detalle-pedidos', function () use ($viewController): void {
    AuthMiddleware::handle();
    $viewController->underConstruction(
        'Detalle de pedidos',
        'Líneas de cada pedido con producto, cantidad, precio y subtotal.',
        ['GET /api/detalle-pedidos', 'GET /api/detalle-pedidos/{id}', 'POST /api/detalle-pedidos', 'PUT /api/detalle-pedidos/{id}', 'DELETE /api/detalle-pedidos/{id}']
    );
});
