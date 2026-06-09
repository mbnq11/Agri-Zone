<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

$order_id = $_GET['order_id'];

$order_sql = "SELECT * FROM orders WHERE order_id = ?";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();
$order = $order_result->fetch_assoc();
$order_stmt->close();

$items_sql = "SELECT order_items.*, products.name, products.price FROM order_items JOIN products ON order_items.product_id = products.id WHERE order_id = ?";
$items_stmt = $conn->prepare($items_sql);
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$items = $items_result->fetch_all(MYSQLI_ASSOC);
$items_stmt->close();

echo json_encode(['order' => $order, 'items' => $items]);
?>