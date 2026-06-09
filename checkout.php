<?php
session_start();
include 'db_connection.php';

$conn = connectDB();
$data = json_decode(file_get_contents("php://input"), true);
$client_id = $_SESSION['user_id'] ?? 0;

if (!$client_id || empty($data)) {
    echo json_encode(["success" => false, "message" => "Invalid session or data"]);
    exit;
}

foreach ($data as $item) {
    $id = $item['id'];
    $qty = $item['quantity'];

    // خصم من المخزون
    $update = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
    $update->bind_param("iii", $qty, $id, $qty);
    $update->execute();

    if ($update->affected_rows === 0) {
        echo json_encode(["success" => false, "message" => "Insufficient stock for product ID: $id"]);
        exit;
    }

    // إضافة الطلب (يمكنك تحسينها لاحقًا بجدول طلبات)
}

echo json_encode(["success" => true]);
$conn->close();
