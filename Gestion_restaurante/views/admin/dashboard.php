<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Admin</title>
</head>
<body>

<div class="container">
    <h2>Panel del Administrador</h2>

    <a href="menu.php"><button>Gestionar Menú</button></a>
    <a href="manage_users.php"><button>Administrar Usuarios</button></a>
    <br><br>

    <br><br>
    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>

</body>
</html>
