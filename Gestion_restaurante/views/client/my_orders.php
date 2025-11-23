<?php
session_start();
if ($_SESSION['role_id'] != 4) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$user_id = $_SESSION['user_id'];

$orders = $conn->query("
SELECT orders.id, dishes.name, orders.quantity, orders.status
FROM orders
JOIN dishes ON dishes.id = orders.dish_id
WHERE orders.user_id = '$user_id'
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Mis pedidos</title>
</head>
<body>
<div class="container">
    <h2>Historial de Pedidos</h2>

    <?php while ($row = $orders->fetch_assoc()): ?>
    <p>
        <strong><?= $row['name'] ?></strong>  
        (x<?= $row['quantity'] ?>)<br>
        Estado: <?= $row['status'] ?><br>
    </p>
    <?php endwhile; ?>

    <a href="menu.php"><button>Volver al menú</button></a>
    <br><br>
    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
