<?php
session_start();
include 'db_connection.php';

// التحقق مما إذا كان المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in.");
}

$farmer_id = $_SESSION['user_id']; // الحصول على ID المزارع المسجل

$name = trim($_POST['name']);
$description = trim($_POST['description']);
$price = trim($_POST['price']);
$stock = trim($_POST['stock']);

// التحقق من رفع الصورة
if (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
    die("Error uploading image.");
}

// حفظ الصورة في مجلد uploads
$uploadDir = "uploads/";
$imageName = time() . "_" . basename($_FILES["image"]["name"]);
$imagePath = $uploadDir . $imageName;
move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath);

// الاتصال بقاعدة البيانات
$conn = connectDB();

// إدخال المنتج مع farmer_id
$sql = "INSERT INTO products (name, description, price, stock, image, farmer_id) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdisi", $name, $description, $price, $stock, $imagePath, $farmer_id);

if ($stmt->execute()) {
    echo "Product added successfully!";
    header("Location: farmer.html");
    exit();
} else {
    die("Error: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>
