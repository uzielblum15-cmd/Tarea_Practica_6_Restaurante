<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$dishes = $conn->query("SELECT * FROM dishes");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Menú</title>
</head>
<body>
<div class="container">
    <h2>Menú del Restaurante</h2>

    <form method="POST" action="../../controllers/admin.php">
        <input type="text" name="name" placeholder="Nombre del plato" required>
        <input type="text" name="description" placeholder="Descripción">
        <input type="number" step="0.01" name="price" placeholder="Precio" required>
        <button type="submit">Agregar Plato</button>
    </form>

    <h3>Platos existentes</h3>

    <?php while($row = $dishes->fetch_assoc()): ?>
        <p>
        <strong><?= $row['name'] ?></strong> - $<?= $row['price'] ?><br>
        <?= $row['description'] ?>
        </p>
    <?php endwhile; ?>

    <a href="dashboard.php"><button>Volver</button></a>
</div>
</body>
</html>
