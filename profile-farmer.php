<?php
session_start();
include 'db_connection.php';

// تحقق من أن المزارع مسجل دخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // إذا لم يكن مسجل دخول، توجيه إلى صفحة تسجيل الدخول
    exit();
}

// استرجاع بيانات المزارع من قاعدة البيانات
$conn = connectDB();
$user_id = $_SESSION['user_id']; // استرجاع معرف المستخدم من الجلسة

// استعلام SQL لجلب بيانات المزارع
$query = "SELECT * FROM users WHERE id = ? AND user_type = 'farmer'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// التحقق من وجود البيانات
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("Farmer not found.");
}

$stmt->close();
$conn->close();
?>

<?php
session_start();
include 'db_connection.php';

// تحقق من أن المزارع مسجل دخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // إذا لم يكن مسجل دخول، توجيه إلى صفحة تسجيل الدخول
    exit();
}

// استرجاع بيانات المزارع من قاعدة البيانات
$conn = connectDB();
$user_id = $_SESSION['user_id']; // استرجاع معرف المستخدم من الجلسة

// استعلام SQL لجلب بيانات المزارع
$query = "SELECT * FROM users WHERE id = ? AND user_type = 'farmer'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// التحقق من وجود البيانات
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("Farmer not found.");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account</title>
    <link rel="stylesheet" href="css/client+farmer.css">
</head>
<body class="client-page">

    <header class="main-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="images/logo.png" alt="AgriZone Logo" class="logo">
            </div>
            <nav class="main-nav">
                <ul>
                    <a href="farmer.html">Home</a>
                    <a href="order-history-farmer.html">Order History</a>
                    <a href="system-farmer.html">System</a>
                    <a href="add-product.html">Add product</a>
                    <a href="tracking-farmer.html">Orders information</a>
                </ul>
            </nav>
        </div>
    </header>

    <div class="reviews-page">
        <div class="card">
            <div class="profile__photo">
                <img src="images/user.png" alt="Farmer's Photo">
            </div>
            <h2><?php echo htmlspecialchars($user['username']); ?></h2>
            <h3><?php echo htmlspecialchars($user['role']); ?></h3>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($user['farm_location']); ?></p>
            <p><i class="far fa-building"></i> <?php echo htmlspecialchars($user['farm_name']); ?></p>
            <p><i class="far fa-envelope"></i> <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>"><?php echo htmlspecialchars($user['email']); ?></a></p>
            <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><i class="fas fa-address-card"></i> <?php echo htmlspecialchars($user['farm_address']); ?></p>
            <p><i class="fas fa-birthday-cake"></i> <?php echo htmlspecialchars($user['birth_date']); ?></p>
            <p><i class="fas fa-id-card"></i> <?php echo htmlspecialchars($user['id_number']); ?></p>
            <a href="edit-profile-farmer.php" class="button">Edit Profile</a>
        </div>
    </div>

    <script src="main.js"></script>
</body>
</html>
