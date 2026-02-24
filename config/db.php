<?php
class Database {
    public static function conectar(): PDO {
        try {
            $dsn = "mysql:host=localhost;dbname=streamers;charset=utf8mb4";
            return new PDO($dsn, "root", "", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    public function editarCategorias() 
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Al ser estático, lo llamas así directamente:
        require_once __DIR__ . '/../config/db.php'; 
        $db = Database::conectar(); 

        $streamerId = isset($_POST['streamer_id']) ? (int)$_POST['streamer_id'] : 0;
        $categoriasIds = isset($_POST['categorias']) ? $_POST['categorias'] : [];

        if ($streamerId > 0) {
            // Llamamos al modelo
            Streamer::actualizarCategorias($db, $streamerId, $categoriasIds);
        }

        header("Location: index.php?action=dashboard");
        exit;
    }
}
}