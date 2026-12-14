<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Middleware\CorsMiddleware;
use Config\Database;
use Core\Response;
use Core\Router;

/*
 * URL base pública del proyecto.
 * Ejemplo: /3657_Quispe_Jesus_API_MVC/public
 * Se calcula a partir de la ubicación de index.php, así funciona
 * aunque la carpeta del proyecto se renombre.
 */
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

/*
 * Sesión de PHP: la usa el panel administrativo (login / logout).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $database = new Database();
    $db = $database->connect();
} catch (Throwable $e) {
    Response::error('Error interno de conexión a la base de datos', 500);
}

$router = new Router();

/*
 * Rutas de la interfaz web (vistas) y de la API REST.
 */
require_once __DIR__ . '/../routes/web.php';
require_once __DIR__ . '/../routes/api.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

/*
 * Quita la ruta base del proyecto para que el Router reciba
 * únicamente la ruta interna: /login, /admin, /api/productos, etc.
 */
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($basePath !== '' && str_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath));
}

if ($uri === '' || $uri === false) {
    $uri = '/';
}

if ($uri !== '/') {
    $uri = rtrim($uri, '/');
}

/*
 * CORS solo se aplica a las rutas de la API.
 */
if (str_starts_with($uri, '/api')) {
    CorsMiddleware::handle();
}

$router->dispatch($method, $uri);
