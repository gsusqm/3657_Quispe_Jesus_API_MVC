<?php

namespace App\Controllers;

use App\Models\Categoria;
use Core\Request;
use Core\Response;
use PDO;
use PDOException;
use Throwable;

class CategoriaController
{
    private Categoria $categoria;

    public function __construct(PDO $db)
    {
        $this->categoria = new Categoria($db);
    }

    public function index(): void
    {
        try {
            Response::success($this->categoria->obtenerTodos(), 'Categorías obtenidas correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al listar categorías', 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $categoria = $this->categoria->obtenerPorId($id);
            if (!$categoria) {
                Response::error('Categoría no encontrada', 404);
            }
            Response::success($categoria, 'Categoría obtenida correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al consultar la categoría', 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::body();

            if (empty(trim($data['nombre'] ?? ''))) {
                Response::error('El campo nombre es obligatorio', 400);
            }

            $id = $this->categoria->crear($data);
            Response::success(['id_categoria' => $id], 'Categoría registrada correctamente', 201);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('Ya existe una categoría con ese nombre', 400);
            }
            Response::error('Error de base de datos al registrar categoría', 500);
        }
    }

    public function update(int $id): void
    {
        try {
            if (!$this->categoria->obtenerPorId($id)) {
                Response::error('Categoría no encontrada', 404);
            }

            $data = Request::body();
            if (empty(trim($data['nombre'] ?? ''))) {
                Response::error('El campo nombre es obligatorio', 400);
            }

            $this->categoria->actualizar($id, $data);
            Response::success(null, 'Categoría actualizada correctamente');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('Ya existe otra categoría con ese nombre', 400);
            }
            Response::error('Error de base de datos al actualizar categoría', 500);
        }
    }

    public function destroy(int $id): void
    {
        try {
            if (!$this->categoria->obtenerPorId($id)) {
                Response::error('Categoría no encontrada', 404);
            }

            $this->categoria->eliminar($id);
            Response::success(null, 'Categoría desactivada correctamente');
        } catch (Throwable $e) {
            Response::error('Error interno al eliminar categoría', 500);
        }
    }
}