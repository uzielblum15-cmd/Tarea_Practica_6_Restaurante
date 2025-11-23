<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../views/login.php"); exit(); }

include "../config/db.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role_id = $_POST['role_id'];

// Validar correo duplicado
$check = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($check->num_rows > 0) {
    $_SESSION['error'] = "El correo ya existe.";
    header("Location: ../views/admin/manage_users.php");
    exit();
}

$conn->query("INSERT INTO users (username, email, password, role_id)
VALUES ('$username', '$email', '$password', '$role_id')");

header("Location: ../views/admin/manage_users.php");
exit();
