<?php

namespace App\Models;

use PDO;

/**
 * Usuarios del panel administrativo.
 * Solo se utiliza para validar el inicio de sesión.
 */
class Usuario
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Busca un usuario activo por correo electrónico.
     * Devuelve el hash de la contraseña y el rol para validar el login.
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT id_usuario, nombres, apellidos, email, password_hash, rol AS role
                FROM usuarios
                WHERE email = :email AND estado = 1
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
}
