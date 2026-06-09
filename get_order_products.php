<?php
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $sql_products = "SELECT p.name, p.image, oi.quantity
                     FROM order_items oi
                     JOIN products p ON oi.product_id = p.id
                     WHERE oi.order_id = ?";
    $stmt_products = $conn->prepare($sql_products);
    $stmt_products->bind_param("i", $order_id);
    $stmt_products->execute();
    $result_products = $stmt_products->get_result();
    $products = $result_products->fetch_all(MYSQLI_ASSOC);
    $stmt_products->close();

    echo json_encode(['success' => true, 'products' => $products]);
} else {
    echo json_encode(['success' => false, 'message' => 'Order ID not provided.']);
}

$conn->close();
?>