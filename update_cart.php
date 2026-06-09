<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if (!isset($_POST['product_id']) || !isset($_POST['quantity_to_add']) ||
    !is_numeric($_POST['product_id']) || !is_numeric($_POST['quantity_to_add']) ||
    $_POST['quantity_to_add'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$product_id = intval($_POST['product_id']);
$quantity_to_add = intval($_POST['quantity_to_add']);
$user_id = $_SESSION['user_id'];

// التحقق من المخزون المتاح
$check_stock_sql = "SELECT stock FROM products WHERE id = ?";
$check_stock_stmt = $conn->prepare($check_stock_sql);
$check_stock_stmt->bind_param("i", $product_id);
$check_stock_stmt->execute();
$check_stock_stmt->bind_result($stock);
$check_stock_stmt->fetch();
$check_stock_stmt->close();

// استرجاع الكمية الحالية في سلة التسوق
$get_current_quantity_sql = "SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?";
$get_current_quantity_stmt = $conn->prepare($get_current_quantity_sql);
$get_current_quantity_stmt->bind_param("ii", $user_id, $product_id);
$get_current_quantity_stmt->execute();
$get_current_quantity_stmt->bind_result($current_quantity);
$get_current_quantity_stmt->fetch();
$get_current_quantity_stmt->close();

$new_quantity = $current_quantity + $quantity_to_add;

if ($stock < $new_quantity) {
    echo json_encode(['success' => false, 'message' => 'Insufficient stock. Available: ' . $stock]);
    $conn->close();
    exit;
}

// تحديث كمية المنتج في سلة التسوق
$update_cart_sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
$update_cart_stmt = $conn->prepare($update_cart_sql);
$update_cart_stmt->bind_param("iii", $new_quantity, $user_id, $product_id);

if ($update_cart_stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Cart updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating cart: ' . $update_cart_stmt->error]);
}

$update_cart_stmt->close();
$conn->close();
?>