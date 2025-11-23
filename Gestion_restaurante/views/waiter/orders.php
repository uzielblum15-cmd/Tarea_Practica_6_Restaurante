<?php
session_start();
if ($_SESSION['role_id'] != 3) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$orders = $conn->query("
SELECT orders.id, dishes.name, users.username, orders.quantity, orders.status
FROM orders
JOIN dishes ON dishes.id = orders.dish_id
JOIN users ON users.id = orders.user_id
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Pedidos del Camarero</title>
</head>
<body>
<div class="container">
    <h2>Pedidos</h2>

    <?php while ($row = $orders->fetch_assoc()): ?>
    <p>
        Cliente: <strong><?= $row['username'] ?></strong><br>
        Plato: <?= $row['name'] ?> — x<?= $row['quantity'] ?><br>
        Estado: <?= $row['status'] ?><br>

        <?php if ($row['status'] == "Ready to serve"): ?>
        <form action="../../controllers/waiter.php" method="POST">
            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
            <input type="hidden" name="status" value="Served">
            <button type="submit">Marcar Servido</button>
        </form>
        <?php endif; ?>
    </p>
    <?php endwhile; ?>

    <a href="new_order.php"><button>Crear Pedido</button></a>
    <br><br>
    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
