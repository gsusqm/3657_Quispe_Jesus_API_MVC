<?php

namespace App\Controllers;

use App\Models\EstadoPedido;
use Core\Request;
use Core\Response;
use PDO;
use PDOException;
use Throwable;

class EstadoPedidoController
{
    private EstadoPedido $estadoPedido;

    public function __construct(PDO $db)
    {
        $this->estadoPedido = new EstadoPedido($db);
    }

    public function index(): void
    {
        try {
            Response::success($this->estadoPedido->obtenerTodos(), 'Estados de pedido obtenidos correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al listar estados de pedido', 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $estado = $this->estadoPedido->obtenerPorId($id);
            if (!$estado) {
                Response::error('Estado de pedido no encontrado', 404);
            }
            Response::success($estado, 'Estado de pedido obtenido correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al consultar estado de pedido', 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::body();

            if (empty(trim($data['nombre_estado'] ?? ''))) {
                Response::error('El campo nombre_estado es obligatorio', 400);
            }

            $id = $this->estadoPedido->crear($data);
            Response::success(['id_estado' => $id], 'Estado de pedido registrado correctamente', 201);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('Ya existe un estado con ese nombre', 400);
            }
            Response::error('Error de base de datos al registrar estado de pedido', 500);
        }
    }

    public function update(int $id): void
    {
        try {
            if (!$this->estadoPedido->obtenerPorId($id)) {
                Response::error('Estado de pedido no encontrado', 404);
            }

            $data = Request::body();
            if (empty(trim($data['nombre_estado'] ?? ''))) {
                Response::error('El campo nombre_estado es obligatorio', 400);
            }

            $this->estadoPedido->actualizar($id, $data);
            Response::success(null, 'Estado de pedido actualizado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('Ya existe otro estado con ese nombre', 400);
            }
            Response::error('Error de base de datos al actualizar estado de pedido', 500);
        }
    }

    public function destroy(int $id): void
    {
        try {
            if (!$this->estadoPedido->obtenerPorId($id)) {
                Response::error('Estado de pedido no encontrado', 404);
            }

            $this->estadoPedido->eliminar($id);
            Response::success(null, 'Estado de pedido eliminado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('No se puede eliminar el estado porque está asignado a uno o más pedidos', 400);
            }
            Response::error('Error de base de datos al eliminar estado de pedido', 500);
        }
    }
}