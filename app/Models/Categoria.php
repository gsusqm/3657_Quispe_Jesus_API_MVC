<?php

namespace App\Models;

use PDO;

class Categoria
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $stmt = $this->db->prepare("SELECT id_categoria, nombre, descripcion, estado FROM categorias WHERE estado = 1 ORDER BY id_categoria");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT id_categoria, nombre, descripcion, estado FROM categorias WHERE id_categoria = :id AND estado = 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre, descripcion, estado) VALUES (:nombre, :descripcion, 1)");
        $stmt->execute([
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id_categoria = :id");
        return $stmt->execute([
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':id' => $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE categorias SET estado = 0 WHERE id_categoria = :id");
        return $stmt->execute([':id' => $id]);
    }
}