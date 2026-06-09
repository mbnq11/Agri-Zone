<?php
session_start();
include 'db_connection.php';

// التحقق من أن الطلب جاء عبر POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من وجود البيانات قبل استخدامها
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $user_type = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';

    // التحقق من أن جميع الحقول ممتلئة
    if (empty($username) || empty($password) || empty($user_type)) {
        die("Error: All fields are required.");
    }

    // الاتصال بقاعدة البيانات
    $conn = connectDB();

    // البحث عن المستخدم في قاعدة البيانات
    $query = "SELECT id, username, password, user_type FROM users WHERE username = ? AND user_type = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $user_type);
    $stmt->execute();
    $stmt->store_result();

    // التحقق من المستخدم  موجودًا
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $db_username, $hashed_password, $db_user_type);
        $stmt->fetch();

        // التحقق من كلمة المرور
        if (password_verify($password, $hashed_password)) {
            // تسجيل دخول المستخدم
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $db_username;
            $_SESSION['user_type'] = $db_user_type;

            // توجيه المستخدم  على حسب نوع الحساب
            if ($db_user_type == "farmer") {
                header("Location: farmer.html");
            } else {
                header("Location: client.html");
            }
            exit();
        } else {
            die("Error: Incorrect password.");
        }
    } else {
        die("Error: User not found.");
    }

    // إغلاق الاتصال
    $stmt->close();
    $conn->close();
} else {
    die("Error: Invalid request.");
}
?>
