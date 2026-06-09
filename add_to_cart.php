<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if (!isset($data['product_id']) || !isset($data['quantity']) ||
    !is_numeric($data['product_id']) || !is_numeric($data['quantity']) ||
    $data['quantity'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$product_id = intval($data['product_id']);
$quantity = intval($data['quantity']);
$user_id = $_SESSION['user_id'];

// التحقق من وجود المنتج والمخزون الكافي (يمكنك تأجيل هذا التحقق إلى مرحلة الشراء)
$check_stock_sql = "SELECT stock FROM products WHERE id = ?";
$check_stock_stmt = $conn->prepare($check_stock_sql);
$check_stock_stmt->bind_param("i", $product_id);
$check_stock_stmt->execute();
$check_stock_stmt->bind_result($stock);
$check_stock_stmt->fetch();
$check_stock_stmt->close();

if ($stock < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
    exit;
}

// إضافة المنتج إلى سلة التسوق (أو تحديث الكمية إذا كان موجودًا)
$check_cart_sql = "SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?";
$check_cart_stmt = $conn->prepare($check_cart_sql);
$check_cart_stmt->bind_param("ii", $user_id, $product_id);
$check_cart_stmt->execute();
$check_cart_result = $check_cart_stmt->get_result();

if ($check_cart_result->num_rows > 0) {
    $row = $check_cart_result->fetch_assoc();
    $new_quantity = $row['quantity'] + $quantity;
    $update_cart_sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
    $update_cart_stmt = $conn->prepare($update_cart_sql);
    $update_cart_stmt->bind_param("iii", $new_quantity, $user_id, $product_id);
    if ($update_cart_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product added to cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating cart']);
    }
    $update_cart_stmt->close();
} else {
    $insert_cart_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
    $insert_cart_stmt = $conn->prepare($insert_cart_sql);
    $insert_cart_stmt->bind_param("iii", $user_id, $product_id, $quantity);
    if ($insert_cart_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product added to cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding to cart']);
    }
    $insert_cart_stmt->close();
}
$check_cart_stmt->close();
$conn->close();
?>