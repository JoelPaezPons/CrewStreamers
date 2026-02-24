<?php
class Usuarios {

    public static function buscarPorUsername(PDO $pdo, string $username) {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch() ?: false;
    }

    public static function crear(PDO $pdo, string $username) {
        $stmt = $pdo->prepare("INSERT INTO usuarios (username, ultima_visita, total_visitas) VALUES (?, NOW(), 1)");
        $stmt->execute([$username]);
    }

    public static function actualizarVisita(PDO $pdo, int $id) {
        $stmt = $pdo->prepare("UPDATE usuarios SET ultima_visita = NOW(), total_visitas = total_visitas + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }
}


?>