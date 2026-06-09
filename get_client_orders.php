<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    $client_id = $_SESSION['user_id'];
    $sql_orders = "SELECT id AS order_id, order_date, total_amount, order_status FROM orders WHERE user_id = ? ORDER BY order_date DESC";
    $stmt_orders = $conn->prepare($sql_orders);
    $stmt_orders->bind_param("i", $client_id);
    $stmt_orders->execute();
    $result_orders = $stmt_orders->get_result();

    $orders = array();
    while ($row_order = $result_orders->fetch_assoc()) {
        $orders[] = $row_order;
    }
    $stmt_orders->close();

    echo json_encode(['success' => true, 'orders' => $orders]);

} else {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
}

$conn->close();
?>