<?php

namespace App\Controllers;

use App\Models\DetallePedido;
use App\Models\Pedido;
use Core\Request;
use Core\Response;
use PDO;
use PDOException;
use Throwable;

class DetallePedidoController
{
    private DetallePedido $detalle;
    private Pedido $pedido;

    public function __construct(PDO $db)
    {
        $this->detalle = new DetallePedido($db);
        $this->pedido = new Pedido($db);
    }

    public function index(): void
    {
        try {
            Response::success($this->detalle->obtenerTodos(), 'Detalles de pedido obtenidos correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al listar detalles de pedido', 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $detalle = $this->detalle->obtenerPorId($id);
            if (!$detalle) {
                Response::error('Detalle de pedido no encontrado', 404);
            }
            Response::success($detalle, 'Detalle de pedido obtenido correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al consultar detalle de pedido', 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::body();

            if (empty($data['id_pedido']) || empty($data['id_producto']) || !isset($data['cantidad']) || !isset($data['precio_unitario'])) {
                Response::error('id_pedido, id_producto, cantidad y precio_unitario son obligatorios', 400);
            }

            if (!is_numeric($data['cantidad']) || (int) $data['cantidad'] <= 0) {
                Response::error('La cantidad debe ser un número mayor a 0', 400);
            }

            if (!is_numeric($data['precio_unitario']) || (float) $data['precio_unitario'] < 0) {
                Response::error('El precio_unitario debe ser un número mayor o igual a 0', 400);
            }

            $id = $this->detalle->crear($data);
            $this->pedido->recalcularTotal((int) $data['id_pedido']);
            Response::success(['id_detalle' => $id], 'Detalle de pedido registrado correctamente', 201);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('El pedido o el producto indicado no existen', 400);
            }
            Response::error('Error de base de datos al registrar detalle de pedido', 500);
        }
    }

    public function update(int $id): void
    {
        try {
            $actual = $this->detalle->obtenerPorId($id);
            if (!$actual) {
                Response::error('Detalle de pedido no encontrado', 404);
            }

            $data = Request::body();

            if (empty($data['id_pedido']) || empty($data['id_producto']) || !isset($data['cantidad']) || !isset($data['precio_unitario'])) {
                Response::error('id_pedido, id_producto, cantidad y precio_unitario son obligatorios', 400);
            }

            if (!is_numeric($data['cantidad']) || (int) $data['cantidad'] <= 0) {
                Response::error('La cantidad debe ser un número mayor a 0', 400);
            }

            if (!is_numeric($data['precio_unitario']) || (float) $data['precio_unitario'] < 0) {
                Response::error('El precio_unitario debe ser un número mayor o igual a 0', 400);
            }

            $this->detalle->actualizar($id, $data);
            $this->pedido->recalcularTotal((int) $actual['id_pedido']);
            if ((int) $actual['id_pedido'] !== (int) $data['id_pedido']) {
                $this->pedido->recalcularTotal((int) $data['id_pedido']);
            }
            Response::success(null, 'Detalle de pedido actualizado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('El pedido o el producto indicado no existen', 400);
            }
            Response::error('Error de base de datos al actualizar detalle de pedido', 500);
        }
    }

    public function destroy(int $id): void
    {
        try {
            $detalle = $this->detalle->obtenerPorId($id);
            if (!$detalle) {
                Response::error('Detalle de pedido no encontrado', 404);
            }

            $this->detalle->eliminar($id);
            $this->pedido->recalcularTotal((int) $detalle['id_pedido']);
            Response::success(null, 'Detalle de pedido eliminado correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al eliminar detalle de pedido', 500);
        }
    }
}