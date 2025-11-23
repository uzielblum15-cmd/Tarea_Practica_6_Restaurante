<?php
session_start();
include "../config/db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];

        switch ($user['role_id']) {
            case 1: header("Location: ../views/admin/dashboard.php"); break;
            case 2: header("Location: ../views/chef/orders.php"); break;
            case 3: header("Location: ../views/waiter/orders.php"); break;
            case 4: header("Location: ../views/client/menu.php"); break;
        }
        exit();
    }
}

$_SESSION['error'] = "Datos incorrectos.";
header("Location: ../views/login.php");
exit();
