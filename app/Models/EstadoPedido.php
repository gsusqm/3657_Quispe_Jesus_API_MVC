<?php

namespace App\Models;

use PDO;

class EstadoPedido
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $stmt = $this->db->prepare("SELECT id_estado, nombre_estado FROM estados_pedido ORDER BY id_estado");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT id_estado, nombre_estado FROM estados_pedido WHERE id_estado = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO estados_pedido (nombre_estado) VALUES (:nombre_estado)");
        $stmt->execute([':nombre_estado' => $data['nombre_estado']]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE estados_pedido SET nombre_estado = :nombre_estado WHERE id_estado = :id");
        return $stmt->execute([
            ':nombre_estado' => $data['nombre_estado'],
            ':id' => $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM estados_pedido WHERE id_estado = :id");
        return $stmt->execute([':id' => $id]);
    }
}