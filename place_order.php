<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $conn->begin_transaction();

    // جلب عناصر سلة التسوق الخاصة بالمستخدم
    $cart_items_sql = "SELECT cart.product_id, cart.quantity, products.stock, products.name, products.price
                        FROM cart
                        JOIN products ON cart.product_id = products.id
                        WHERE cart.user_id = ?";
    $cart_items_stmt = $conn->prepare($cart_items_sql);
    $cart_items_stmt->bind_param("i", $user_id);
    $cart_items_stmt->execute();
    $cart_items_result = $cart_items_stmt->get_result();
    $cart_items = $cart_items_result->fetch_all(MYSQLI_ASSOC);
    $cart_items_stmt->close();

    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Your cart is empty']);
        exit;
    }

    $order_successful = true;
    $out_of_stock_products = [];

    // التحقق من المخزون قبل الشراء
    foreach ($cart_items as $item) {
        if ($item['stock'] < $item['quantity']) {
            $order_successful = false;
            $out_of_stock_products[] = ['id' => $item['product_id'], 'name' => $item['name']];
        }
    }

    if (!$order_successful) {
        echo json_encode(['success' => false, 'message' => 'Some products are out of stock', 'out_of_stock' => $out_of_stock_products]);
        exit;
    }

    // إنشاء سجل الطلب
    $total_price = 0;
    foreach ($cart_items as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }

    $order_date = date('Y-m-d H:i:s');

    // الحصول على بيانات الطلب من المستخدم (مثال)
    $payment_method = $_POST['payment_method'] ?? 'Credit Card';
    $shipping_address = $_POST['shipping_address'] ?? '123 Main St, City';
    $shipping_city = $_POST['shipping_city'] ?? 'City';
    $shipping_postal_code = $_POST['shipping_postal_code'] ?? '12345';
    $shipping_phone = $_POST['shipping_phone'] ?? '123-456-7890';
    $delivery_date = $_POST['delivery_date'] ?? date('Y-m-d', strtotime('+7 days'));
    $tracking_number = $_POST['tracking_number'] ?? 'TN123456789';
    $notes = $_POST['notes'] ?? 'Please deliver during business hours.';

    $order_sql = "INSERT INTO orders (user_id, order_date, total_amount, payment_method, shipping_address, shipping_city, shipping_postal_code, shipping_phone, delivery_date, tracking_number, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("isdssssssss", $user_id, $order_date, $total_price, $payment_method, $shipping_address, $shipping_city, $shipping_postal_code, $shipping_phone, $delivery_date, $tracking_number, $notes);

    if (!$order_stmt->execute()) {
        throw new Exception('Error creating order: ' . $order_stmt->error);
    }

    $order_id = $conn->insert_id;
    $order_stmt->close();

    // خصم المخزون وإضافة عناصر الطلب
    foreach ($cart_items as $item) {
        // فحص المخزون قبل الخصم
        $check_stock_sql = "SELECT stock FROM products WHERE id = ?";
        $check_stock_stmt = $conn->prepare($check_stock_sql);
        $check_stock_stmt->bind_param("i", $item['product_id']);
        $check_stock_stmt->execute();
        $check_stock_result = $check_stock_stmt->get_result();
        $product = $check_stock_result->fetch_assoc();
        $check_stock_stmt->close();

        if ($product['stock'] < $item['quantity']) {
            throw new Exception('Insufficient stock for product: ' . $item['name']);
        }

        // خصم من المخزون
        $update_stock_sql = "UPDATE products SET stock = stock - ? WHERE id = ?";
        $update_stock_stmt = $conn->prepare($update_stock_sql);
        $update_stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
        if (!$update_stock_stmt->execute()) {
            throw new Exception('Error updating stock: ' . $update_stock_stmt->error);
        }
        $update_stock_stmt->close();

        // إضافة عنصر الطلب
        $order_item_sql = "INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)";
        $order_item_stmt = $conn->prepare($order_item_sql);
        $order_item_stmt->bind_param("iii", $order_id, $item['product_id'], $item['quantity']);
        if (!$order_item_stmt->execute()) {
            throw new Exception('Error adding order item: ' . $order_item_stmt->error);
        }
        $order_item_stmt->close();
    }

    // مسح سلة التسوق
    $clear_cart_sql = "DELETE FROM cart WHERE user_id = ?";
    $clear_cart_stmt = $conn->prepare($clear_cart_sql);
    $clear_cart_stmt->bind_param("i", $user_id);
    if (!$clear_cart_stmt->execute()) {
        throw new Exception('Error clearing cart: ' . $clear_cart_stmt->error);
    }
    $clear_cart_stmt->close();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Order placed successfully']);

} catch (Exception $e) {
    $conn->rollback();
    error_log($e->getMessage()); // سجل الخطأ
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>