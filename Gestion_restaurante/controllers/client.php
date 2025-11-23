<?php
session_start();
if ($_SESSION['role_id'] != 4) { header("Location: ../views/login.php"); exit(); }

include "../config/db.php";

$user_id = $_SESSION['user_id'];
$dish_id = $_POST['dish_id'];
$quantity = $_POST['quantity'];

$conn->query("INSERT INTO orders (user_id, dish_id, quantity) VALUES 
('$user_id', '$dish_id', '$quantity')");

header("Location: ../views/client/menu.php");
exit();
