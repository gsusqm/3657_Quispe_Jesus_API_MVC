<?php

use App\Controllers\CategoriaController;
use App\Controllers\ProductoController;
use App\Controllers\ClienteController;
use App\Controllers\EstadoPedidoController;
use App\Controllers\PedidoController;
use App\Controllers\DetallePedidoController;
use Core\Response;

$categoriaController     = new CategoriaController($db);
$productoController      = new ProductoController($db);
$clienteController       = new ClienteController($db);
$estadoPedidoController  = new EstadoPedidoController($db);
$pedidoController        = new PedidoController($db);
$detallePedidoController = new DetallePedidoController($db);

// 0. INFORMACIÓN GENERAL DE LA API
$router->get('/api', function () {
    Response::success([
        'nombre'      => 'KronoPrint API',
        'version'     => '1.0.0',
        'descripcion' => 'API REST con arquitectura MVC para la gestión administrativa de KronoPrint',
        'base_url'    => '/api',
        'modulos'     => [
            'categorias'     => '/api/categorias',
            'productos'      => '/api/productos',
            'clientes'       => '/api/clientes',
            'estados_pedido' => '/api/estados-pedido',
            'pedidos'        => '/api/pedidos',
            'detalle_pedido' => '/api/detalle-pedidos'
        ],
        'documentacion' => 'docs/API.md'
    ], 'API KronoPrint disponible');
});

$router->get('/api/health', function () use ($db) {
    try {
        $db->query('SELECT 1');
        Response::success([
            'estado'      => 'ok',
            'base_datos'  => 'conectada',
            'php'         => PHP_VERSION,
            'fecha'       => date('c')
        ], 'Servicio operativo');
    } catch (Throwable $e) {
        Response::error('Base de datos no disponible', 500);
    }
});

// 1. CATEGORÍAS
$router->get('/api/categorias', [$categoriaController, 'index']);
$router->get('/api/categorias/{id}', [$categoriaController, 'show']);
$router->post('/api/categorias', [$categoriaController, 'store']);
$router->put('/api/categorias/{id}', [$categoriaController, 'update']);
$router->delete('/api/categorias/{id}', [$categoriaController, 'destroy']);

// 2. PRODUCTOS
$router->get('/api/productos', [$productoController, 'index']);
$router->get('/api/productos/{id}', [$productoController, 'show']);
$router->post('/api/productos', [$productoController, 'store']);
$router->put('/api/productos/{id}', [$productoController, 'update']);
$router->delete('/api/productos/{id}', [$productoController, 'destroy']);

// 3. CLIENTES
$router->get('/api/clientes', [$clienteController, 'index']);
$router->get('/api/clientes/{id}', [$clienteController, 'show']);
$router->post('/api/clientes', [$clienteController, 'store']);
$router->put('/api/clientes/{id}', [$clienteController, 'update']);
$router->delete('/api/clientes/{id}', [$clienteController, 'destroy']);

// 4. ESTADOS DE PEDIDO
$router->get('/api/estados-pedido', [$estadoPedidoController, 'index']);
$router->get('/api/estados-pedido/{id}', [$estadoPedidoController, 'show']);
$router->post('/api/estados-pedido', [$estadoPedidoController, 'store']);
$router->put('/api/estados-pedido/{id}', [$estadoPedidoController, 'update']);
$router->delete('/api/estados-pedido/{id}', [$estadoPedidoController, 'destroy']);

// 5. PEDIDOS
$router->get('/api/pedidos', [$pedidoController, 'index']);
$router->get('/api/pedidos/{id}', [$pedidoController, 'show']);
$router->post('/api/pedidos', [$pedidoController, 'store']);
$router->put('/api/pedidos/{id}', [$pedidoController, 'update']);
$router->delete('/api/pedidos/{id}', [$pedidoController, 'destroy']);

// 6. DETALLE DE PEDIDOS
$router->get('/api/detalle-pedidos', [$detallePedidoController, 'index']);
$router->get('/api/detalle-pedidos/{id}', [$detallePedidoController, 'show']);
$router->post('/api/detalle-pedidos', [$detallePedidoController, 'store']);
$router->put('/api/detalle-pedidos/{id}', [$detallePedidoController, 'update']);
$router->delete('/api/detalle-pedidos/{id}', [$detallePedidoController, 'destroy']);