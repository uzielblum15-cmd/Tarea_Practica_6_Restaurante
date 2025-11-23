<?php
session_start();
if ($_SESSION['role_id'] != 2) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$orders = $conn->query("
SELECT orders.id, dishes.name, orders.quantity, orders.status
FROM orders
JOIN dishes ON orders.dish_id = dishes.id
WHERE orders.status != 'Served'
");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Pedidos del Chef</title>
</head>
<body>
<div class="container">
    <h2>Pedidos de Cocina</h2>

    <?php while($row = $orders->fetch_assoc()): ?>
        <p>
            <strong><?= $row['name'] ?></strong> (x<?= $row['quantity'] ?>)<br>
            Estado: <?= $row['status'] ?><br>
            <form method="POST" action="../../controllers/chef.php">
                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                <select name="status">
                    <option>Preparing</option>
                    <option>Ready to serve</option>
                </select>
                <button type="submit">Actualizar</button>
            </form>
        </p>
    <?php endwhile; ?>

    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
