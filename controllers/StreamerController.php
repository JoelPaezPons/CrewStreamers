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
            $usuarioId = $_SESSION['usuario']['id']; 
            $pdo = Database::conectar(); // Usamos conectar()

            Streamer::cambiarDestacado($pdo, $usuarioId, $streamerId);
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
}