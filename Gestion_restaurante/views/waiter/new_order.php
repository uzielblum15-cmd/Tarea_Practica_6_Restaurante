<?php
session_start();
if ($_SESSION['role_id'] != 3) { header("Location: ../login.php"); exit(); }

include "../../config/db.php";
$clients = $conn->query("SELECT * FROM users WHERE role_id = 4");
$dishes = $conn->query("SELECT * FROM dishes");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Nuevo Pedido</title>
</head>
<body>
<div class="container">
<h2>Crear Pedido</h2>

<form method="POST" action="../../controllers/waiter_create.php">

<label>Cliente:</label>
<select name="user_id">
<?php while($c = $clients->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>"><?= $c['username'] ?></option>
<?php endwhile; ?>
</select>

<label>Plato:</label>
<select name="dish_id">
<?php while($d = $dishes->fetch_assoc()): ?>
<option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
<?php endwhile; ?>
</select>

<input type="number" name="quantity" min="1" value="1">

<button type="submit">Crear Pedido</button>
</form>

<a href="orders.php"><button>Volver</button></a>
</div>
</body>
</html>
