<?php
session_start();
include 'db_connection.php';

$conn = connectDB();

// التأكد من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    die(json_encode(["success" => false, "message" => "User not logged in"]));
}

// التحقق من إرسال معرف المنتج
if (!isset($_GET['id'])) {
    die(json_encode(["success" => false, "message" => "Product ID is missing"]));
}

$product_id = $_GET['id'];
$farmer_id = $_SESSION['user_id'];

// التحقق من أن المنتج يخص المزارع الذي يحاول حذفه
$sql = "DELETE FROM products WHERE id = ? AND farmer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $product_id, $farmer_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to delete product"]);
}

$stmt->close();
$conn->close();
?>
