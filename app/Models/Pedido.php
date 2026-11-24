<?php

namespace App\Models;

use PDO;

class Pedido
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $sql = "
            SELECT p.id_pedido, p.id_cliente, c.nombre_completo AS cliente,
                   p.id_estado, e.nombre_estado AS estado, p.fecha_pedido, p.total
            FROM pedidos p
            INNER JOIN clientes c ON p.id_cliente = c.id_cliente
            INNER JOIN estados_pedido e ON p.id_estado = e.id_estado
            ORDER BY p.fecha_pedido DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "
            SELECT p.id_pedido, p.id_cliente, c.nombre_completo AS cliente,
                   p.id_estado, e.nombre_estado AS estado, p.fecha_pedido, p.total
            FROM pedidos p
            INNER JOIN clientes c ON p.id_cliente = c.id_cliente
            INNER JOIN estados_pedido e ON p.id_estado = e.id_estado
            WHERE p.id_pedido = :id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $data): int
    {
        $sql = "INSERT INTO pedidos (id_cliente, id_estado, total) VALUES (:id_cliente, :id_estado, :total)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_cliente' => $data['id_cliente'],
            ':id_estado' => $data['id_estado'],
            ':total' => $data['total'] ?? 0.00
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $data): bool
    {
        $sql = "UPDATE pedidos SET id_cliente = :id_cliente, id_estado = :id_estado WHERE id_pedido = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_cliente' => $data['id_cliente'],
            ':id_estado' => $data['id_estado'],
            ':id' => $id
        ]);
    }

    /**
     * Recalcula el total del pedido a partir de la suma de sus detalles.
     * Se invoca cada vez que se crea, actualiza o elimina un detalle.
     */
    public function recalcularTotal(int $idPedido): bool
    {
        $sql = "
            UPDATE pedidos p
            SET p.total = COALESCE(
                (SELECT SUM(d.subtotal) FROM detalle_pedidos d WHERE d.id_pedido = p.id_pedido),
                0
            )
            WHERE p.id_pedido = :id
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $idPedido]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM pedidos WHERE id_pedido = :id");
        return $stmt->execute([':id' => $id]);
    }
}