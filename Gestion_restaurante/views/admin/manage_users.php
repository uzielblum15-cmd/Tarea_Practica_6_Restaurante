<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../login.php"); exit(); }

include "../../config/db.php";

// Obtener roles
$roles = $conn->query("SELECT * FROM roles");

// Obtener usuarios
$users = $conn->query("
SELECT users.id, users.username, users.email, roles.name AS role_name
FROM users
JOIN roles ON users.role_id = roles.id
ORDER BY users.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Administrar Usuarios</title>

<style>
.list-item {
    margin-bottom: 15px;
    padding: 12px;
    background: #1e293b;
    border-radius: 8px;
    border-left: 4px solid #38bdf8;
}
.list-item strong {
    color: #38bdf8;
}
.delete-btn {
    background: #ef4444;
}
.delete-btn:hover {
    background: #dc2626;
}
</style>

</head>
<body>
<div class="container">

<h2>Crear Usuario</h2>

<form method="POST" action="../../controllers/admin_create_user.php">
    <input type="text" name="username" placeholder="Nombre de usuario" required>
    <input type="email" name="email" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>

    <label>Rol:</label>
    <select name="role_id" required>
        <?php while($r = $roles->fetch_assoc()): ?>
        <option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
        <?php endwhile; ?>
    </select>

    <button type="submit">Crear Usuario</button>
</form>

<br><br>
<h2>Usuarios Existentes</h2>

<?php while($u = $users->fetch_assoc()): ?>
<div class="list-item">
    <strong><?= $u['username'] ?></strong><br>
    Correo: <?= $u['email'] ?><br>
    Rol: <?= $u['role_name'] ?><br><br>

    <a href="edit_user.php?id=<?= $u['id'] ?>">
        <button>Editar</button>
    </a>

    <a href="../../controllers/admin_delete_user.php?id=<?= $u['id'] ?>"
       onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
        <button class="delete-btn">Eliminar</button>
    </a>
</div>
<?php endwhile; ?>

<a href="dashboard.php"><button>Volver</button></a>

</div>
</body>
</html>
