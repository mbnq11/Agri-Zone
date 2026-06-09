<?php
include 'db_connection.php';

header("Content-Type: application/json");

$conn = connectDB();

// استعلام لجلب جميع المنتجات مع اسم المزارع
$sql = "SELECT products.id, products.name, products.price, products.image, users.username 
        FROM products 
        JOIN users ON products.farmer_id = users.id
        WHERE users.user_type = 'farmer'";

$result = mysqli_query($conn, $sql);

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);

$conn->close();
?>
