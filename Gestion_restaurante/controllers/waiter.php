<?php
session_start();
if ($_SESSION['role_id'] != 3) { header("Location: ../views/login.php"); exit(); }

include "../config/db.php";

$order_id = $_POST['order_id'];
$status = $_POST['status'];

$conn->query("UPDATE orders SET status='$status' WHERE id='$order_id'");

header("Location: ../views/waiter/orders.php");
exit();
