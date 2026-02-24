<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Crew Streamers</title>
    <link rel="stylesheet" href="css/styleDashboard.css">
</head>
<body>

<div class="header">
    <h1>Hola, <?= htmlspecialchars($usuario['username']) ?> 👋</h1>
    <p>
        <strong>Última visita:</strong> <?= htmlspecialchars($usuario['ultima_visita']) ?> | 
        <strong>Total visitas:</strong> <?= (int)$usuario['total_visitas'] ?>
    </p>
    <a href="index.php?action=logout" style="color: #e74c3c; font-weight: bold; text-decoration: none;">Cerrar sesión</a>
</div>

<h2 style="text-align: center; color: white;">Lista completa de Streamers (<?= count($streamers) ?>)</h2>

<?php foreach ($streamers as $s): ?>
    <div class="streamer-card <?= ($s['destacado'] == 1) ? 'destacado' : '' ?>">
        
        <?php 
            $ruta_final = !empty($s['avatar']) ? 'img/' . $s['avatar'] : 'img/default.png'; 
        ?>
        <img src="<?= htmlspecialchars($ruta_final) ?>" alt="Avatar" class="avatar">
        
        <div class="info">
            <h3><?= htmlspecialchars($s['username']) ?> 
                <?php if ($s['destacado'] == 1): ?>
                    <span class="badge">DESTACADO</span>
                <?php endif; ?>
            </h3>
            
            <p><strong>Nombre real:</strong> <?= htmlspecialchars($s['nombre_real']) ?></p>
            <p><strong>Followers:</strong> <?= number_format($s['followers'], 0, ',', '.') ?></p>

            <div class="tags-list" style="margin: 10px 0;">
                <?php 
                $db = Database::conectar(); 
                $mis_categorias = Streamer::getCategorias($db, $s['id']); 
                if (empty($mis_categorias)): ?>
                    <span style="font-size: 0.7rem; color: #666;">Sin categorías</span>
                <?php else: 
                    foreach ($mis_categorias as $cat): ?>
                        <span class="badge-tag" style="background: #4facfe; color: black; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; margin-right: 4px;">
                            <?= htmlspecialchars($cat['nombre']) ?>
                        </span>
                    <?php endforeach; 
                endif; ?>
            </div>

            <form method="POST" action="index.php?action=editar_categorias" style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 8px;">
                <input type="hidden" name="streamer_id" value="<?= $s['id'] ?>">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-bottom: 10px;">
                    <?php foreach ($todas_las_categorias as $categoria): 
                        $checked = in_array($categoria['id'], array_column($mis_categorias, 'id')) ? 'checked' : '';
                    ?>
                        <label style="font-size: 0.8rem; color: #ccc; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="categorias[]" value="<?= $categoria['id'] ?>" <?= $checked ?>>
                            <?= htmlspecialchars($categoria['nombre']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-update" style="background: #4facfe; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 0.7rem; flex: 1;">
                        Guardar
                    </button>
                    
                    <button type="submit" name="limpiar" value="1" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem;" onclick="return confirm('¿Quitar todas las categorías de este streamer?')">
                        Eliminar todas
                    </button>
                </div>
            </form>
        </div>

        <form method="POST" action="index.php?action=destacar">
            <input type="hidden" name="streamer_id" value="<?= (int)$s['id'] ?>">
            <button type="submit" class="btn-destacar" <?= ($s['destacado'] == 1) ? 'disabled' : '' ?>>
                <?= ($s['destacado'] == 1) ? 'Destacado' : 'Destacar' ?>
            </button>
        </form>
    </div>
<?php endforeach; ?>

</body>
</html>