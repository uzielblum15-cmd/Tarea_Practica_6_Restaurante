<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../login.php"); exit(); }

include "../../config/db.php";

$id = $_GET['id'];

// Obtener datos del usuario
$user = $conn->query("SELECT * FROM users WHERE id = '$id'")->fetch_assoc();

// Obtener roles
$roles = $conn->query("SELECT * FROM roles");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Editar Usuario</title>
</head>
<body>
<div class="container">
<h2>Editar Usuario</h2>

<form method="POST" action="../../controllers/admin_update_user.php">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <input type="text" name="username" value="<?= $user['username'] ?>" required>
    <input type="email" name="email" value="<?= $user['email'] ?>" required>

    <label>Rol:</label>
    <select name="role_id">
        <?php while($r = $roles->fetch_assoc()): ?>
        <option value="<?= $r['id'] ?>" 
            <?= $user['role_id'] == $r['id'] ? "selected" : "" ?>>
            <?= $r['name'] ?>
        </option>
        <?php endwhile; ?>
    </select>

    <label>Nueva contraseña (opcional):</label>
    <input type="password" name="password" placeholder="Dejar vacío si no cambia">

    <button type="submit">Guardar Cambios</button>
</form>

<a href="manage_users.php"><button>Volver</button></a>

</div>
</body>
</html>
