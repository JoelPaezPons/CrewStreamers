<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Streamer.php';

class StreamerController
{
    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit;
        }

        $usuario = $_SESSION['usuario'];
        $pdo = Database::conectar(); // Usamos conectar()

        $streamers = Streamer::getAll($pdo);

        // --- MEJORA: Obtenemos todas las categorías para los desplegables de la vista ---
        $stmt = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC");
        $todas_las_categorias = $stmt->fetchAll();

        require __DIR__ . '/../views/dashboard.php';
    }

    public function destacar()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit;
        }

        if (isset($_POST['streamer_id'])) {
            $streamerId = (int)$_POST['streamer_id'];
            $pdo = Database::conectar();

            // Llamamos al modelo pasando SOLO el ID del streamer que queremos destacar
            Streamer::cambiarDestacado($pdo, $streamerId);
        }

        header("Location: index.php?action=dashboard");
        exit;
    }

    public function editarCategorias()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::conectar();
            $streamerId = (int)$_POST['streamer_id'];

            // Si se pulsó el botón de eliminar todas, enviamos array vacío al modelo
            if (isset($_POST['limpiar'])) {
                $categoriasIds = [];
            } else {
                $categoriasIds = $_POST['categorias'] ?? [];
            }

            if ($streamerId > 0) {
                Streamer::actualizarCategorias($db, $streamerId, $categoriasIds);
            }

            header("Location: index.php?action=dashboard");
            exit;
        }
    }

    public function procesarFormulario()
    {
        $db = Database::conectar();
        $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
        $categorias = $_POST['categorias'] ?? [];

        $datos = [
            'username' => $_POST['username'],
            'nombre_real' => $_POST['nombre_real'],
            'followers' => (int)$_POST['followers'],
            'avatar' => !empty($_POST['avatar']) ? $_POST['avatar'] : 'default.png'
        ];

        if ($id) {
            // EDITAR
            Streamer::editar($db, $id, $datos);
            Streamer::actualizarCategorias($db, $id, $categorias);
        } else {
            // CREAR
            $nuevoId = Streamer::crear($db, $datos);
            Streamer::actualizarCategorias($db, $nuevoId, $categorias);
        }
        header("Location: index.php?action=dashboard");
    }

    public function eliminar()
    {
        if (isset($_POST['id'])) {
            Streamer::eliminar(Database::conectar(), (int)$_POST['id']);
        }
        header("Location: index.php?action=dashboard");
    }
    public function guardar()
    {
        $db = Database::conectar();
        $id = isset($_POST['id']) && !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $categorias = $_POST['categorias'] ?? [];

        // --- VALIDACIONES PHP ---
        $errores = [];

        $username = trim($_POST['username'] ?? '');
        $nombre_real = trim($_POST['nombre_real'] ?? '');
        $followers = $_POST['followers'] ?? '';

        if (empty($username)) $errores[] = "El username es obligatorio.";
        if (empty($nombre_real)) $errores[] = "El nombre real es obligatorio.";
        if (!is_numeric($followers) || (int)$followers < 0) $errores[] = "Los seguidores deben ser un número positivo.";

        // Validación de imagen (solo si se sube una nueva)
        $nombreImagen = $_POST['avatar_actual'] ?: 'default.png';
        if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
            $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($_FILES['avatar_file']['type'], $permitidos)) {
                $errores[] = "Formato de imagen no permitido (solo JPG, PNG, WEBP).";
            } else {
                $rutaDestino = __DIR__ . '/../img/';
                $extension = pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION);
                $nombreImagen = time() . "_" . $username . "." . $extension;
                move_uploaded_file($_FILES['avatar_file']['tmp_name'], $rutaDestino . $nombreImagen);
            }
        }

        // Si hay errores, los guardamos en la sesión y volvemos al dashboard
        if (!empty($errores)) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['errores'] = $errores;
            header("Location: index.php?action=dashboard");
            exit;
        }

        // Si llegamos aquí, los datos son válidos
        $datos = [
            'username' => $username,
            'nombre_real' => $nombre_real,
            'followers' => (int)$followers,
            'avatar' => $nombreImagen
        ];

        if ($id) {
            Streamer::editar($db, $id, $datos);
            Streamer::actualizarCategorias($db, $id, $categorias);
        } else {
            $nuevoId = Streamer::crear($db, $datos);
            Streamer::actualizarCategorias($db, $nuevoId, $categorias);
        }
       
        header("Location: index.php?action=dashboard");
    }
    
}
