<?php
session_start(); // بدء الجلسة لتخزين بيانات المستخدم

// معلومات الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$database = "users";

$conn = mysqli_connect($servername, $username, $password, $database);

// التحقق من الاتصال
if (!$conn) {
    die("❌ فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// استقبال بيانات تسجيل الدخول
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $userType = mysqli_real_escape_string($conn, $_POST['userType']);

    // التحقق مما إذا كان المستخدم موجودًا في قاعدة البيانات
    $sql = "SELECT * FROM users WHERE username = ? AND user_type = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $userType);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // التحقق من كلمة المرور
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            $_SESSION['user_type'] = $userType;

            // توجيه المستخدم بناءً على نوع الحساب
            if ($userType == "farmer") {
                header("Location: farmer.html");
            } else {
                header("Location: client.html");
            }
            exit();
        } else {
            echo "❌ كلمة المرور غير صحيحة.";
        }
    } else {
        echo "❌ الحساب غير موجود. الرجاء التسجيل أولًا.";
    }

    mysqli_stmt_close($stmt);
}

// إغلاق الاتصال بقاعدة البيانات
mysqli_close($conn);
?>
