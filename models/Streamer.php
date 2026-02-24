<?php
class Streamer
{
    public static function getAll(PDO $pdo)
    {
        $stmt = $pdo->query("SELECT * FROM streamers ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public static function cambiarDestacado(PDO $db, int $streamerId)
    {
        $db->query("UPDATE streamers SET destacado = 0");
        $stmt = $db->prepare("UPDATE streamers SET destacado = 1 WHERE id = ?");
        $stmt->execute([$streamerId]);
    }

    // --- NUEVAS MEJORAS PARA EL EXAMEN (CRUD M:N) ---

    /**
     * Obtiene las categorías asociadas a un streamer específico
     */
    public static function getCategorias(PDO $db, int $streamerId)
    {
        $stmt = $db->prepare("SELECT c.id, c.nombre FROM categorias c 
                              JOIN streamer_categorias sc ON c.id = sc.categoria_id 
                              WHERE sc.streamer_id = ?");
        $stmt->execute([$streamerId]);
        return $stmt->fetchAll();
    }

    /**
     * Actualiza las categorías de un streamer (Relación M:N)
     * Borra las que tenía y asigna las nuevas en una sola transacción
     */
    public static function actualizarCategorias(PDO $db, int $streamerId, array $categoriasIds)
    {
        try {
            $db->beginTransaction();

            // 1. Eliminamos las categorías antiguas del streamer en la tabla intermedia
            $stmt = $db->prepare("DELETE FROM streamer_categorias WHERE streamer_id = ?");
            $stmt->execute([$streamerId]);

            // 2. Insertamos las nuevas categorías seleccionadas
            if (!empty($categoriasIds)) {
                $stmt = $db->prepare("INSERT INTO streamer_categorias (streamer_id, categoria_id) VALUES (?, ?)");
                foreach ($categoriasIds as $catId) {
                    $stmt->execute([$streamerId, $catId]);
                }
            }

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }
}
