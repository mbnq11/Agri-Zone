<?php
session_start();
include 'db_connect.php'; // Your database connection file

// Check if the user is a farmer (you need to implement proper user type checking)
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'farmer') {
    header("Location: index.php"); // Or another page if not a farmer
    exit;
}

// Query to fetch all orders (you might want to filter based on the farmer's products)
$sql = "SELECT o.*, u.username AS client_name
        FROM orders o
        JOIN users u ON o.user_id = u.id
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
$orders = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$conn->close();

// You can include your farmer page HTML header here
?>

<!DOCTYPE html>
<html>
<head>
    <title>Client Orders</title>
    <link rel="stylesheet" href="css/client+farmer.css">
</head>
<body class="client-page"> <header>
        <img src="logo_farmer.png" alt="Farmer Logo"> <h1>Client Orders</h1>
    </header>
    <main>
        <?php if (empty($orders)): ?>
            <p>No client orders yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Client Name</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Total Amount</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo $order['order_id']; ?></td>
                            <td><?php echo $order['client_name']; ?></td>
                            <td><?php echo $order['order_date']; ?></td>
                            <td><?php echo $order['order_status']; ?></td>
                            <td><?php echo $order['total_amount']; ?></td>
                            <td><a href="farmer_order_details.php?order_id=<?php echo $order['order_id']; ?>">View Details</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <footer>
        </footer>
</body>
</html>