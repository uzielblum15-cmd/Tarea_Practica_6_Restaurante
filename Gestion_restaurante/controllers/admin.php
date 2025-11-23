<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../views/login.php"); exit(); }

include "../config/db.php";

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

$conn->query("INSERT INTO dishes (name, description, price) VALUES ('$name', '$description', '$price')");

header("Location: ../views/admin/menu.php");
exit();
