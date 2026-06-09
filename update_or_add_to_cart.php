<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    error_log("update_or_add_to_cart.php: User not logged in");
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if (!isset($data['product_id']) || !isset($data['quantity']) ||
    !is_numeric($data['product_id']) || !is_numeric($data['quantity']) ||
    $data['quantity'] <= 0) {
    error_log("update_or_add_to_cart.php: Invalid input");
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$product_id = intval($data['product_id']);
$quantity_to_add = intval($data['quantity']);
$user_id = $_SESSION['user_id'];
$action = isset($data['action']) ? $data['action'] : '';

// التحقق من وجود المنتج والمخزون الكافي (للعرض فقط، لا يتم التحديث هنا)
$check_stock_sql = "SELECT stock FROM products WHERE id = ?";
$check_stock_stmt = $conn->prepare($check_stock_sql);
$check_stock_stmt->bind_param("i", $product_id);
$check_stock_stmt->execute();
$check_stock_stmt->bind_result($stock);
$check_stock_stmt->fetch();
$check_stock_stmt->close();

// التحقق مما إذا كان المنتج موجودًا في سلة التسوق
$check_cart_sql = "SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?";
$check_cart_stmt = $conn->prepare($check_cart_sql);
$check_cart_stmt->bind_param("ii", $user_id, $product_id);
$check_cart_stmt->execute();
$check_cart_result = $check_cart_stmt->get_result();

$cart_operation = '';

if ($check_cart_result->num_rows > 0 && $action === 'add_more') {
    // المنتج موجود بالفعل ونريد إضافة المزيد
    $row = $check_cart_result->fetch_assoc();
    $current_quantity = $row['quantity'];
    $new_quantity = $current_quantity + $quantity_to_add;

    $update_cart_sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
    $update_cart_stmt = $conn->prepare($update_cart_sql);
    $update_cart_stmt->bind_param("iii", $new_quantity, $user_id, $product_id);
    if ($update_cart_stmt->execute()) {
        $cart_operation = 'updated';
    } else {
        error_log("update_or_add_to_cart.php: Error updating cart");
        echo json_encode(['success' => false, 'message' => 'Error updating cart']);
        $update_cart_stmt->close();
        $check_cart_stmt->close();
        $conn->close();
        exit;
    }
    $update_cart_stmt->close();
} else {
    // المنتج غير موجود أو لا نريد إضافة المزيد (قد يكون إضافة أول مرة أو تحديث بكمية جديدة من صفحة أخرى)
    if ($check_cart_result->num_rows > 0) {
        // تحديث الكمية إذا كان المنتج موجودًا ولم يتم تحديد 'add_more' (قد يكون تحديث من صفحة السلة)
        $update_cart_sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
        $update_cart_stmt = $conn->prepare($update_cart_sql);
        $update_cart_stmt->bind_param("iii", $quantity_to_add, $user_id, $product_id);
        if ($update_cart_stmt->execute()) {
            $cart_operation = 'updated';
        } else {
            error_log("update_or_add_to_cart.php: Error updating cart");
            echo json_encode(['success' => false, 'message' => 'Error updating cart']);
            $update_cart_stmt->close();
            $check_cart_stmt->close();
            $conn->close();
            exit;
        }
        $update_cart_stmt->close();
    } else {
        // إضافة المنتج إلى سلة التسوق إذا لم يكن موجودًا
        $insert_cart_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
        $insert_cart_stmt = $conn->prepare($insert_cart_sql);
        $insert_cart_stmt->bind_param("iii", $user_id, $product_id, $quantity_to_add);
        if ($insert_cart_stmt->execute()) {
            $cart_operation = 'added';
        } else {
            error_log("update_or_add_to_cart.php: Error adding to cart");
            echo json_encode(['success' => false, 'message' => 'Error adding to cart']);
            $insert_cart_stmt->close();
            $check_cart_stmt->close();
            $conn->close();
            exit;
        }
        $insert_cart_stmt->close();
    }
}
$check_cart_stmt->close();

// إزالة تحديث المخزون من هنا
echo json_encode(['success' => true, 'message' => 'Cart ' . $cart_operation]);

$conn->close();
?>