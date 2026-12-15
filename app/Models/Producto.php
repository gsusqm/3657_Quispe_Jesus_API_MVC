<?php

namespace App\Models;

use PDO;

class Producto
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $sql = "
            SELECT p.id_producto, p.id_categoria, c.nombre AS categoria, p.nombre, p.descripcion, p.precio, p.stock, p.estado
            FROM productos p
            INNER JOIN categorias c ON p.id_categoria = c.id_categoria
            WHERE p.estado = 1
            ORDER BY p.id_producto
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "
            SELECT p.id_producto, p.id_categoria, c.nombre AS categoria, p.nombre, p.descripcion, p.precio, p.stock, p.estado
            FROM productos p
            INNER JOIN categorias c ON p.id_categoria = c.id_categoria
            WHERE p.id_producto = :id AND p.estado = 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $data): int
    {
        $sql = "INSERT INTO productos (id_categoria, nombre, descripcion, precio, stock) VALUES (:id_categoria, :nombre, :descripcion, :precio, :stock)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_categoria' => $data['id_categoria'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':precio' => $data['precio'],
            ':stock' => $data['stock'] ?? 0
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $data): bool
    {
        $sql = "UPDATE productos SET id_categoria = :id_categoria, nombre = :nombre, descripcion = :descripcion, precio = :precio, stock = :stock WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_categoria' => $data['id_categoria'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':precio' => $data['precio'],
            ':stock' => $data['stock'] ?? 0,
            ':id' => $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        // Baja lógica: el producto deja de listarse pero se conserva
        // para no romper las referencias en detalle_pedidos.
        $stmt = $this->db->prepare("UPDATE productos SET estado = 0 WHERE id_producto = :id");
        return $stmt->execute([':id' => $id]);
    }
}