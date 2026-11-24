<?php

namespace App\Models;

use PDO;

class Cliente
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $stmt = $this->db->prepare("SELECT id_cliente, nombre_completo, telefono, correo, fecha_registro FROM clientes ORDER BY id_cliente");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT id_cliente, nombre_completo, telefono, correo, fecha_registro FROM clientes WHERE id_cliente = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $data): int
    {
        $sql = "INSERT INTO clientes (nombre_completo, telefono, correo) VALUES (:nombre_completo, :telefono, :correo)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre_completo' => $data['nombre_completo'],
            ':telefono' => $data['telefono'] ?? null,
            ':correo' => $data['correo']
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $data): bool
    {
        $sql = "UPDATE clientes SET nombre_completo = :nombre_completo, telefono = :telefono, correo = :correo WHERE id_cliente = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_completo' => $data['nombre_completo'],
            ':telefono' => $data['telefono'] ?? null,
            ':correo' => $data['correo'],
            ':id' => $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM clientes WHERE id_cliente = :id");
        return $stmt->execute([':id' => $id]);
    }
}