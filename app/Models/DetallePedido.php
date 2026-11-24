<?php

namespace App\Models;

use PDO;

class DetallePedido
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $sql = "
            SELECT d.id_detalle, d.id_pedido, d.id_producto, p.nombre AS producto,
                   d.cantidad, d.precio_unitario, d.subtotal
            FROM detalle_pedidos d
            INNER JOIN productos p ON d.id_producto = p.id_producto
            ORDER BY d.id_detalle
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "
            SELECT d.id_detalle, d.id_pedido, d.id_producto, p.nombre AS producto,
                   d.cantidad, d.precio_unitario, d.subtotal
            FROM detalle_pedidos d
            INNER JOIN productos p ON d.id_producto = p.id_producto
            WHERE d.id_detalle = :id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function obtenerPorPedido(int $idPedido): array
    {
        $sql = "
            SELECT d.id_detalle, d.id_producto, p.nombre AS producto,
                   d.cantidad, d.precio_unitario, d.subtotal
            FROM detalle_pedidos d
            INNER JOIN productos p ON d.id_producto = p.id_producto
            WHERE d.id_pedido = :id_pedido
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_pedido' => $idPedido]);
        return $stmt->fetchAll();
    }

    public function crear(array $data): int
    {
        $sql = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario) VALUES (:id_pedido, :id_producto, :cantidad, :precio_unitario)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_pedido' => $data['id_pedido'],
            ':id_producto' => $data['id_producto'],
            ':cantidad' => $data['cantidad'],
            ':precio_unitario' => $data['precio_unitario']
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $data): bool
    {
        $sql = "UPDATE detalle_pedidos SET id_pedido = :id_pedido, id_producto = :id_producto, cantidad = :cantidad, precio_unitario = :precio_unitario WHERE id_detalle = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_pedido' => $data['id_pedido'],
            ':id_producto' => $data['id_producto'],
            ':cantidad' => $data['cantidad'],
            ':precio_unitario' => $data['precio_unitario'],
            ':id' => $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM detalle_pedidos WHERE id_detalle = :id");
        return $stmt->execute([':id' => $id]);
    }
}