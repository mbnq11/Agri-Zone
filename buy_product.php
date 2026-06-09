<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

$data = json_decode(file_get_contents("php://input"), true);
$product_id = intval($data['product_id']);
$quantity = intval($data['quantity']);

// التحقق من وجود المنتج والمخزون الكافي
$check = $conn->prepare("SELECT stock FROM products WHERE id = ?");
$check->bind_param("i", $product_id);
$check->execute();
$check->bind_result($stock);
$check->fetch();
$check->close();

if ($stock < $quantity) {
    echo json_encode(["success" => false, "message" => "Insufficient stock"]);
    exit;
}

// تحديث المخزون
$update = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
$update->bind_param("ii", $quantity, $product_id);
$update->execute();

if ($update->affected_rows > 0) {
    echo json_encode(["success" => true]);
    // في المستقبل: سجل الطلب في جدول الطلبات هنا
} else {
    echo json_encode(["success" => false, "message" => "Failed to update stock"]);
}
$update->close();
$conn->close();
?>
