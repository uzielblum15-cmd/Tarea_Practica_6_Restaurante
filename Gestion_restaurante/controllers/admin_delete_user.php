<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../views/login.php"); exit(); }

include "../config/db.php";

$id = $_GET['id'];

// El administrador no puede eliminarse a sí mismo
if ($id == $_SESSION['user_id']) {
    die("❌ No puedes eliminar tu propia cuenta.");
}

// Eliminar usuario
$conn->query("DELETE FROM users WHERE id = '$id'");

header("Location: ../views/admin/manage_users.php");
exit();
