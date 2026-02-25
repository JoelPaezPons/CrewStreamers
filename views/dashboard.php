<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Crew Streamers</title>
    <link rel="stylesheet" href="css/styleDashboard.css">
    <?php
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['errores'])): ?>
        <div style="background: #e74c3c; color: white; padding: 15px; border-radius: 8px; margin: 20px auto; max-width: 600px;">
            <h4 style="margin: 0 0 10px 0;">⚠️ Se han encontrado errores:</h4>
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($_SESSION['errores'] as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['errores']); // Limpiamos los errores tras mostrarlos 
        ?>
    <?php endif; ?>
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

    <div style="text-align: center; margin: 20px 0;">
        <button onclick="abrirCrear()" class="btn-update" style="background: #2ecc71; padding: 10px 20px; font-size: 1rem; cursor:pointer; border:none; border-radius:5px; color:white;">
            ➕ Añadir Nuevo Streamer
        </button>
    </div>

    <h2 style="text-align: center; color: white;">Lista completa de Streamers (<?= count($streamers) ?>)</h2>

    <div class="streamers-container">
        <?php foreach ($streamers as $s): ?>
            <?php
            $db = Database::conectar();
            $mis_cats = Streamer::getCategorias($db, $s['id']);
            $ruta_final = !empty($s['avatar']) ? 'img/' . $s['avatar'] : 'img/default.png';
            ?>

            <div class="streamer-card <?= ($s['destacado'] == 1) ? 'destacado' : '' ?>">
                <img src="<?= htmlspecialchars($ruta_final) ?>" alt="Avatar" class="avatar">

                <div class="info">
                    <h3><?= htmlspecialchars($s['username']) ?>
                        <?php if ($s['destacado'] == 1): ?>
                            <span class="badge">DESTACADO</span>
                        <?php endif; ?>
                    </h3>

                    <p><strong>Nombre real:</strong> <?= htmlspecialchars($s['nombre_real']) ?></p>
                    <p><strong>Followers:</strong> <?= number_format($s['followers'], 0, ',', '.') ?></p>

                    <div class="tags" style="margin-top: 10px;">
                        <?php if (empty($mis_cats)): ?>
                            <span style="font-size: 0.7rem; color: #666;">Sin categorías</span>
                        <?php else: ?>
                            <?php foreach ($mis_cats as $cat): ?>
                                <span class="badge-tag" style="background: #4facfe; color: black; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; margin-right: 4px;">
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="actions" style="display: flex; flex-direction: column; gap: 8px; padding: 10px;">
                    <form method="POST" action="index.php?action=destacar">
                        <input type="hidden" name="streamer_id" value="<?= $s['id'] ?>">
                        <button type="submit" class="btn-destacar" style="width:100%" <?= ($s['destacado'] == 1) ? 'disabled' : '' ?>>
                            <?= ($s['destacado'] == 1) ? '⭐ Destacado' : 'Destacar' ?>
                        </button>
                    </form>

                    <button onclick='abrirEditar(<?= json_encode($s) ?>, <?= json_encode(array_column($mis_cats, "id")) ?>)'
                        class="btn-update" style="background: #f1c40f; color: black; border:none; padding:8px; border-radius:4px; cursor:pointer; font-weight:bold;">
                        Editar Datos
                    </button>

                    <form method="POST" action="index.php?action=eliminar" onsubmit="return confirm('¿Seguro que quieres eliminar a este streamer?')">
                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <button type="submit" style="background: #e74c3c; color:white; border:none; padding:8px; border-radius:4px; cursor:pointer; width:100%; font-weight:bold;">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="modal-form" style="display:none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #1a1a1a; padding: 25px; border: 2px solid #4facfe; border-radius: 15px; z-index: 1000; width: 90%; max-width: 400px; color: white; box-shadow: 0 0 20px rgba(0,0,0,0.8);">
        <h2 id="modal-titulo" style="margin-top:0; color:#4facfe;">Añadir Streamer</h2>

        <form method="POST" action="index.php?action=guardar_streamer">
            <input type="hidden" name="id" id="form-id">

            <label style="font-size:0.8rem;">Username:</label>
            <input type="text" name="username" id="form-username"  style="width: 100%; margin-bottom: 10px; padding:8px; background:#333; color:white; border:1px solid #444;">

            <label style="font-size:0.8rem;">Nombre Real:</label>
            <input type="text" name="nombre_real" id="form-nombre" style="width: 100%; margin-bottom: 10px; padding:8px; background:#333; color:white; border:1px solid #444;">

            <label style="font-size:0.8rem;">Followers:</label>
            <input type="number" name="followers" id="form-followers" style="width: 100%; margin-bottom: 10px; padding:8px; background:#333; color:white; border:1px solid #444;">

            <label style="font-size:0.8rem;">Nombre Imagen (ej: ibai.png):</label>
            <input type="text" name="avatar" id="form-avatar" style="width: 100%; margin-bottom: 10px; padding:8px; background:#333; color:white; border:1px solid #444;">

            <p style="margin-bottom:5px; font-size:0.9rem; border-bottom:1px solid #444;">Categorías:</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-bottom: 20px; max-height: 100px; overflow-y: auto;">
                <?php foreach ($todas_las_categorias as $cat): ?>
                    <label style="font-size:0.8rem; cursor:pointer;">
                        <input type="checkbox" name="categorias[]" value="<?= $cat['id'] ?>" class="check-cat">
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn-update" style="width: 100%; background:#2ecc71; color:white; border:none; padding:10px; border-radius:5px; font-weight:bold; cursor:pointer;">Guardar Cambios</button>
            <button type="button" onclick="document.getElementById('modal-form').style.display='none'" style="width: 100%; margin-top: 8px; background: #555; color:white; border:none; padding:8px; border-radius:5px; cursor:pointer;">Cancelar</button>
        </form>
    </div>

    <div id="overlay" onclick="document.getElementById('modal-form').style.display='none'" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:99;"></div>

    <script>
        function abrirEditar(streamer, misCategoriasIds) {
            document.getElementById('modal-form').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('modal-titulo').innerText = 'Editar Streamer';

            document.getElementById('form-id').value = streamer.id;
            document.getElementById('form-username').value = streamer.username;
            document.getElementById('form-nombre').value = streamer.nombre_real;
            document.getElementById('form-followers').value = streamer.followers;
            document.getElementById('form-avatar').value = streamer.avatar || '';

            // Limpiar y marcar checkboxes
            const checks = document.querySelectorAll('.check-cat');
            checks.forEach(c => {
                c.checked = misCategoriasIds.includes(parseInt(c.value));
            });
        }

        function abrirCrear() {
            document.getElementById('modal-form').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('modal-titulo').innerText = 'Añadir Nuevo Streamer';

            // Limpiar campos
            document.getElementById('form-id').value = '';
            document.getElementById('form-username').value = '';
            document.getElementById('form-nombre').value = '';
            document.getElementById('form-followers').value = '';
            document.getElementById('form-avatar').value = '';

            // Desmarcar checkboxes
            const checks = document.querySelectorAll('.check-cat');
            checks.forEach(c => c.checked = false);
        }
    </script>
</body>

</html>