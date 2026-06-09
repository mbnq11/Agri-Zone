<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    error_log("delete_from_cart.php: User not logged in");
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
    error_log("delete_from_cart.php: Invalid product ID");
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

$product_id = intval($_POST['product_id']);
$user_id = $_SESSION['user_id'];

// التحقق من وجود المنتج في سلة التسوق
$check_cart_sql = "SELECT product_id FROM cart WHERE user_id = ? AND product_id = ?";
$check_cart_stmt = $conn->prepare($check_cart_sql);
$check_cart_stmt->bind_param("ii", $user_id, $product_id);
$check_cart_stmt->execute();
$check_cart_result = $check_cart_stmt->get_result();

if ($check_cart_result->num_rows === 0) {
    error_log("delete_from_cart.php: Product not found in cart");
    echo json_encode(['success' => false, 'message' => 'Product not found in cart']);
    $conn->close();
    exit;
}

// حذف المنتج من سلة التسوق
$remove_from_cart_sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
$remove_from_cart_stmt = $conn->prepare($remove_from_cart_sql);
$remove_from_cart_stmt->bind_param("ii", $user_id, $product_id);

if ($remove_from_cart_stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Product removed from cart']);
} else {
    error_log("delete_from_cart.php: Error removing product from cart: " . $remove_from_cart_stmt->error);
    echo json_encode(['success' => false, 'message' => 'Error removing product from cart: ' . $remove_from_cart_stmt->error]);
}

$remove_from_cart_stmt->close();
$conn->close();
?>