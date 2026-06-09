<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$order_id = $_GET['order_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="css/orders.css" />
</head>
<body class="client-page">
    <header class="main-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="images/logo.png" alt="AgriZone Logo" class="logo">
            </div>
            <nav class="main-nav">
                <ul>
                    <a href="client.html">Home</a>
                    <a href="cart.html">Cart&Orders</a>
                    <a href="messages-client.html">Contact Farmers</a>
                    <a href="my_account.html">My Account</a>
                    <a href="about-2.html">About</a>
                    <a href="logout.php" id="logout">Logout</a>
                </ul>
            </nav>
        </div>
    </header>

    <div class="order-details">
        <h2>Order Details</h2>
        <div id="order-details-content">
            <p>Loading order details...</p>
        </div>
        <button id="back-button">Back to My Orders</button>
    </div>

    <script>
        fetch('get_order_details.php?order_id=<?php echo $order_id; ?>')
            .then(response => response.json())
            .then(data => {
                let orderDetailsDiv = document.getElementById('order-details-content');
                orderDetailsDiv.innerHTML = `
                    <p>Order ID: ${data.order.order_id}</p>
                    <p>Order Date: ${data.order.order_date}</p>
                    <p>Total Amount: ${data.order.total_amount}</p>
                    <p>Payment Method: ${data.order.payment_method}</p>
                    <p>Shipping Address: ${data.order.shipping_address}</p>
                    <p>Shipping City: ${data.order.shipping_city}</p>
                    <p>Shipping Postal Code: ${data.order.shipping_postal_code}</p>
                    <p>Shipping Phone: ${data.order.shipping_phone}</p>
                    <p>Delivery Date: ${data.order.delivery_date}</p>
                    <p>Tracking Number: ${data.order.tracking_number}</p>
                    <p>Notes: ${data.order.notes}</p>
                    <h2>Order Items:</h2>
                    <ul>
                        ${data.items.map(item => `<li>${item.name} - Quantity: ${item.quantity} - Price: ${item.price}</li>`).join('')}
                    </ul>
                `;
            });

        document.getElementById('back-button').addEventListener('click', function() {
            window.location.href = 'orders-client.html';
        });
    </script>
</body>
</html>