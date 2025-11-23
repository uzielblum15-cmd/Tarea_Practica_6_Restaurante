<?php
session_start();
if ($_SESSION['role_id'] != 4) { header("Location: ../login.php"); exit(); }

include "../../config/db.php";
$dishes = $conn->query("SELECT * FROM dishes");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Menú Cliente</title>
</head>
<body>
<div class="container">
<h2>Menú</h2>

<?php while($row = $dishes->fetch_assoc()): ?>
<form method="POST" action="../../controllers/client.php">
    <p>
        <strong><?= $row['name'] ?></strong> - $<?= $row['price'] ?><br>
        <?= $row['description'] ?>
    </p>
    <input type="hidden" name="dish_id" value="<?= $row['id'] ?>">
    <input type="number" name="quantity" min="1" value="1">
    <button type="submit">Pedir</button>
</form>
<br>
<?php endwhile; ?>

<a href="../../logout.php"><button>Cerrar sesión</button></a>
<a href="my_orders.php"><button>Mis pedidos</button></a>
<br><br>
</div>
</body>
</html>
