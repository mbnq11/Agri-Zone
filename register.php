<?php
session_start();
include 'db_connection.php';

// التأكد من أن الطلب جاء من النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $user_type = trim($_POST['user_type']);

    // التحقق من أن جميع الحقول غير فارغة
    if (empty($username) || empty($email) || empty($password) || empty($user_type)) {
        die("Error: All fields are required.");
    }

    // التحقق من صحة البريد الإلكتروني
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format.");
    }

    // التحقق من اسم المستخدم (يقبل فقط الأحرف والأرقام والشرطات السفلية)
    if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        die("Error: Invalid username. Use only letters, numbers, and underscores.");
    }

    // تشفير كلمة المرور
    $hashed_password = password_hash($password, PASSWORD_BCRYPT, ["cost" => 12]);

    // الاتصال بقاعدة البيانات
    $conn = connectDB();

    // التحقق مما إذا كان البريد الإلكتروني أو اسم المستخدم موجودين بالفعل
    $checkQuery = "SELECT id FROM users WHERE email = ? OR username = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Error: Username or Email already exists.");
    }

    // إدخال المستخدم في قاعدة البيانات
    $insertQuery = "INSERT INTO users (username, email, password, user_type) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("ssss", $username, $email, $hashed_password, $user_type);

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['username'] = $username;
        $_SESSION['user_type'] = $user_type;

        // إعادة توجيه المستخدم بناءً على نوع الحساب
        if ($user_type === "farmer") {
            header("Location: farmer.html");
        } else {
            header("Location: client.html");
        }
        exit();
    } else {
        die("Error: " . $stmt->error);
    }

    // إغلاق الاتصال
    $stmt->close();
    $conn->close();
} else {
    die("Error: Invalid request.");
}
?>
