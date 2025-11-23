<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/style.css">
    <title>Login</title>
</head>
<body>
<div class="container">
    <h2>Iniciar Sesión</h2>

    <form action="../controllers/auth.php" method="POST">
        <input type="email" name="email" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <?php if(isset($_SESSION["error"])): ?>
        <p style="color:red;"><?= $_SESSION["error"]; unset($_SESSION["error"]); ?></p>
    <?php endif; ?>
</div>
</body>
</html>
