<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../views/login.php"); exit(); }

include "../config/db.php";

$id = $_POST['id'];
$username = $_POST['username'];
$email = $_POST['email'];
$role_id = $_POST['role_id'];

// Si la contraseña viene vacía, no se actualiza
if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE users 
                  SET username='$username', email='$email', password='$password', role_id='$role_id' 
                  WHERE id='$id'");
} else {
    $conn->query("UPDATE users 
                  SET username='$username', email='$email', role_id='$role_id' 
                  WHERE id='$id'");
}

header("Location: ../views/admin/manage_users.php");
exit();
