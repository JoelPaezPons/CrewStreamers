<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Usuarios.php';

class UsuarioController {

    public function login() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../views/loginView.php';
            return;
        }

        $username = trim($_POST['username'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            $_SESSION['error'] = "Usuario inválido (3-20 caracteres, letras, números o _)";
            require __DIR__ . '/../views/loginView.php';
            return;
        }

        $pdo = Database::conectar();
        $usuario = Usuarios::buscarPorUsername($pdo, $username);

        if (!$usuario) {
            Usuarios::crear($pdo, $username);
            $usuario = Usuarios::buscarPorUsername($pdo, $username);
        } else {
            Usuarios::actualizarVisita($pdo, $usuario['id']);
            $usuario = Usuarios::buscarPorUsername($pdo, $username);
        }

        $_SESSION['usuario'] = $usuario;
        header("Location: index.php?action=dashboard");
        exit;
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
