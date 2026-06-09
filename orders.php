<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // أو أي صفحة تسجيل دخول أخرى
    exit;
}
include 'db_connection.php';
$conn = connectDB();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
</head>
<body>
    <h1>My Orders</h1>
    <ul>
        <?php
        $user_id = $_SESSION['user_id'];
        $orders_sql = "SELECT order_id FROM orders WHERE user_id = ?";
        $orders_stmt = $conn->prepare($orders_sql);
        $orders_stmt->bind_param("i", $user_id);
        $orders_stmt->execute();
        $orders_result = $orders_stmt->get_result();
        while ($order = $orders_result->fetch_assoc()) {
            echo "<li><a href='order_details.php?order_id={$order['order_id']}'>Order {$order['order_id']}</a></li>";
        }
        $orders_stmt->close();
        ?>
    </ul>
</body>
</html>