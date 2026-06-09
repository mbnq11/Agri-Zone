<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

$product_id = intval($_POST['product_id']);
$user_id = $_SESSION['user_id'];

// استرجاع كمية المنتج المحذوف من سلة التسوق
$get_quantity_sql = "SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?";
$get_quantity_stmt = $conn->prepare($get_quantity_sql);
$get_quantity_stmt->bind_param("ii", $user_id, $product_id);
$get_quantity_stmt->execute();
$get_quantity_stmt->bind_result($quantity_to_return);
$get_quantity_stmt->fetch();
$get_quantity_stmt->close();

if ($quantity_to_return === null) {
    echo json_encode(['success' => false, 'message' => 'Product not found in cart']);
    $conn->close();
    exit;
}

// حذف المنتج من سلة التسوق (لا تحديث للمخزون هنا)
$remove_from_cart_sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
$remove_from_cart_stmt = $conn->prepare($remove_from_cart_sql);
$remove_from_cart_stmt->bind_param("ii", $user_id, $product_id);

if ($remove_from_cart_stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Product removed from cart']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error removing product from cart: ' . $remove_from_cart_stmt->error]);
}

$remove_from_cart_stmt->close();
$conn->close();
?>