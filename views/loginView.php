<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Crew Streamers</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-container">
    <h1>🎮 Crew Streamers</h1>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="error-msg">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form method="POST" action="index.php?action=login">
        <div class="form-group">
            <label for="username">Nombre de Usuario</label>
            <input 
                type="text" 
                id="username"
                name="username" 
                placeholder="Ej: Ibai_Oficial"
                required 
                pattern="[A-Za-z0-9_]{3,20}" 
                title="3-20 caracteres. Letras, números o _"
            >
        </div>
        <button type="submit">Entrar al Crew</button>
    </form>
</div>

</body>
</html>