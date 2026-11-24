<?php

namespace App\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use Core\Request;
use Core\Response;
use PDO;
use PDOException;
use Throwable;

class PedidoController
{
    private Pedido $pedido;
    private DetallePedido $detalle;

    public function __construct(PDO $db)
    {
        $this->pedido = new Pedido($db);
        $this->detalle = new DetallePedido($db);
    }

    public function index(): void
    {
        try {
            Response::success($this->pedido->obtenerTodos(), 'Pedidos obtenidos correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al listar pedidos', 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $pedido = $this->pedido->obtenerPorId($id);
            if (!$pedido) {
                Response::error('Pedido no encontrado', 404);
            }

            $pedido['detalles'] = $this->detalle->obtenerPorPedido($id);
            Response::success($pedido, 'Pedido obtenido correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al consultar pedido', 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::body();

            if (empty($data['id_cliente']) || empty($data['id_estado'])) {
                Response::error('id_cliente e id_estado son obligatorios', 400);
            }

            if (isset($data['total']) && (!is_numeric($data['total']) || (float) $data['total'] < 0)) {
                Response::error('El total debe ser un número mayor o igual a 0', 400);
            }

            $id = $this->pedido->crear($data);
            Response::success(['id_pedido' => $id], 'Pedido registrado correctamente', 201);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('El cliente o el estado indicado no existen', 400);
            }
            Response::error('Error de base de datos al registrar pedido', 500);
        }
    }

    public function update(int $id): void
    {
        try {
            if (!$this->pedido->obtenerPorId($id)) {
                Response::error('Pedido no encontrado', 404);
            }

            $data = Request::body();

            if (empty($data['id_cliente']) || empty($data['id_estado'])) {
                Response::error('id_cliente e id_estado son obligatorios', 400);
            }

            $this->pedido->actualizar($id, $data);
            $this->pedido->recalcularTotal($id);
            Response::success(null, 'Pedido actualizado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('El cliente o el estado indicado no existen', 400);
            }
            Response::error('Error de base de datos al actualizar pedido', 500);
        }
    }

    public function destroy(int $id): void
    {
        try {
            if (!$this->pedido->obtenerPorId($id)) {
                Response::error('Pedido no encontrado', 404);
            }

            $this->pedido->eliminar($id);
            Response::success(null, 'Pedido eliminado correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al eliminar pedido', 500);
        }
    }
}