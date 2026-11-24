<?php

namespace App\Controllers;

use App\Models\Cliente;
use Core\Request;
use Core\Response;
use PDO;
use PDOException;
use Throwable;

class ClienteController
{
    private Cliente $cliente;

    public function __construct(PDO $db)
    {
        $this->cliente = new Cliente($db);
    }

    public function index(): void
    {
        try {
            Response::success($this->cliente->obtenerTodos(), 'Clientes obtenidos correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al listar clientes', 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $cliente = $this->cliente->obtenerPorId($id);
            if (!$cliente) {
                Response::error('Cliente no encontrado', 404);
            }
            Response::success($cliente, 'Cliente obtenido correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al consultar cliente', 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::body();

            if (empty(trim($data['nombre_completo'] ?? '')) || empty(trim($data['correo'] ?? ''))) {
                Response::error('nombre_completo y correo son obligatorios', 400);
            }

            if (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
                Response::error('El formato del correo electrónico no es válido', 400);
            }

            $id = $this->cliente->crear($data);
            Response::success(['id_cliente' => $id], 'Cliente registrado correctamente', 201);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('El correo electrónico ya está registrado', 400);
            }
            Response::error('Error de base de datos al registrar cliente', 500);
        }
    }

    public function update(int $id): void
    {
        try {
            if (!$this->cliente->obtenerPorId($id)) {
                Response::error('Cliente no encontrado', 404);
            }

            $data = Request::body();

            if (empty(trim($data['nombre_completo'] ?? '')) || empty(trim($data['correo'] ?? ''))) {
                Response::error('nombre_completo y correo son obligatorios', 400);
            }

            if (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
                Response::error('El formato del correo electrónico no es válido', 400);
            }

            $this->cliente->actualizar($id, $data);
            Response::success(null, 'Cliente actualizado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('El correo electrónico ya pertenece a otro cliente', 400);
            }
            Response::error('Error de base de datos al actualizar cliente', 500);
        }
    }

    public function destroy(int $id): void
    {
        try {
            if (!$this->cliente->obtenerPorId($id)) {
                Response::error('Cliente no encontrado', 404);
            }

            $this->cliente->eliminar($id);
            Response::success(null, 'Cliente eliminado correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('No se puede eliminar el cliente porque tiene pedidos registrados', 400);
            }
            Response::error('Error de base de datos al eliminar cliente', 500);
        }
    }
}