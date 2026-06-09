<?php
include 'db_connection.php';
$conn = connectDB();

header("Content-Type: application/json");

$sql = "SELECT products.id, products.name, products.price, products.image, products.stock, users.username
        FROM products
        JOIN users ON products.farmer_id = users.id
        WHERE users.user_type = 'farmer' AND products.stock > 0";

$result = mysqli_query($conn, $sql);
$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);
$conn->close();
?>