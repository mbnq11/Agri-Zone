<?php
session_start();
include 'db_connection.php';

$conn = connectDB();

// التأكد من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    die(json_encode(["success" => false, "message" => "User not logged in"]));
}

// التحقق من إرسال البيانات
$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['id'], $data['name'], $data['price'], $data['stock'])) {
    die(json_encode(["success" => false, "message" => "Missing parameters"]));
}

$product_id = $data['id'];
$name = trim($data['name']);
$price = floatval($data['price']);
$stock = intval($data['stock']);
$farmer_id = $_SESSION['user_id'];

// تحديث بيانات المنتج
$sql = "UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ? AND farmer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sdiii", $name, $price, $stock, $product_id, $farmer_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to update product"]);
}

$stmt->close();
$conn->close();
?>
