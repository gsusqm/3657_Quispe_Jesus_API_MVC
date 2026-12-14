<?php

namespace App\Controllers;

use App\Models\Usuario;
use PDO;

/**
 * Controlador de autenticación del panel administrativo.
 * Gestiona el formulario de login, la validación de credenciales
 * y el cierre de sesión.
 */
final class AuthController
{
    private Usuario $usuario;

    public function __construct(PDO $db)
    {
        $this->usuario = new Usuario($db);
    }

    /**
     * GET /login: muestra el formulario de inicio de sesión.
     */
    public function showLogin(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        // Token CSRF para proteger el formulario
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        require dirname(__DIR__) . '/Views/auth/login.php';
    }

    /**
     * POST /login: valida las credenciales y crea la sesión.
     */
    public function login(): void
    {
        $this->validateCsrf();

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');

        if (!$email || $password === '') {
            $this->fail('Introduce un correo y una contraseña válidos.');
        }

        $user = $this->usuario->findByEmail($email);

        // password_verify compara la contraseña con el hash almacenado
        if (
            !$user
            || !password_verify($password, $user['password_hash'])
            || $user['role'] !== 'Admin'
        ) {
            $this->fail('Las credenciales no son correctas.');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int) $user['id_usuario'],
            'name'  => $user['nombres'] . ' ' . $user['apellidos'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];

        header('Location: ' . BASE_URL . '/admin');
        exit;
    }

    /**
     * POST /logout: destruye la sesión y vuelve a la portada.
     */
    public function logout(): void
    {
        $this->validateCsrf();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        header('Location: ' . BASE_URL);
        exit;
    }

    /**
     * Guarda el error del login y regresa al formulario.
     */
    private function fail(string $message): never
    {
        $_SESSION['login_error'] = $message;
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    /**
     * Comprueba que la petición POST traiga el token CSRF de la sesión.
     */
    private function validateCsrf(): void
    {
        $sent = (string) ($_POST['csrf_token'] ?? '');
        $saved = (string) ($_SESSION['csrf_token'] ?? '');

        if ($saved === '' || !hash_equals($saved, $sent)) {
            http_response_code(419);
            exit('Solicitud no válida.');
        }
    }
}
