<?php

namespace App\Controllers;

use App\Models\Producto;
use Core\Request;
use Core\Response;
use PDO;
use PDOException;
use Throwable;

class ProductoController
{
    private Producto $producto;

    public function __construct(PDO $db)
    {
        $this->producto = new Producto($db);
    }

    public function index(): void
    {
        try {
            Response::success($this->producto->obtenerTodos(), 'Productos obtenidos correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al listar productos', 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $producto = $this->producto->obtenerPorId($id);
            if (!$producto) {
                Response::error('Producto no encontrado', 404);
            }
            Response::success($producto, 'Producto obtenido correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al consultar producto', 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::body();

            if (empty($data['id_categoria']) || empty(trim($data['nombre'] ?? '')) || !isset($data['precio'])) {
                Response::error('id_categoria, nombre y precio son obligatorios', 400);
            }

            if (!is_numeric($data['precio']) || (float) $data['precio'] < 0) {
                Response::error('El precio debe ser un número mayor o igual a 0', 400);
            }

            if (isset($data['stock']) && (!is_numeric($data['stock']) || (int) $data['stock'] < 0)) {
                Response::error('El stock debe ser un número entero mayor o igual a 0', 400);
            }

            $id = $this->producto->crear($data);
            Response::success(['id_producto' => $id], 'Producto registrado correctamente', 201);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('La categoría indicada no existe', 400);
            }
            Response::error('Error de base de datos al registrar producto', 500);
        }
    }

    public function update(int $id): void
    {
        try {
            if (!$this->producto->obtenerPorId($id)) {
                Response::error('Producto no encontrado', 404);
            }

            $data = Request::body();

            if (empty($data['id_categoria']) || empty(trim($data['nombre'] ?? '')) || !isset($data['precio'])) {
                Response::error('id_categoria, nombre y precio son obligatorios', 400);
            }

            if (!is_numeric($data['precio']) || (float) $data['precio'] < 0) {
                Response::error('El precio debe ser un número mayor o igual a 0', 400);
            }

            if (isset($data['stock']) && (!is_numeric($data['stock']) || (int) $data['stock'] < 0)) {
                Response::error('El stock debe ser un número entero mayor o igual a 0', 400);
            }

            $this->producto->actualizar($id, $data);
            Response::success(null, 'Producto actualizado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('La categoría indicada no existe', 400);
            }
            Response::error('Error de base de datos al actualizar producto', 500);
        }
    }

    public function destroy(int $id): void
    {
        try {
            if (!$this->producto->obtenerPorId($id)) {
                Response::error('Producto no encontrado', 404);
            }

            $this->producto->eliminar($id);
            Response::success(null, 'Producto eliminado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('No se puede eliminar el producto porque está asociado a uno o más pedidos', 400);
            }
            Response::error('Error de base de datos al eliminar producto', 500);
        }
    }
}