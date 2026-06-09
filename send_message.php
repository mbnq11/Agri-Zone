<?php
session_start();
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if (isset($_POST['farmer_id']) && isset($_POST['subject']) && isset($_POST['message'])) {
    $client_id = $_SESSION['user_id'];
    $farmer_id = intval($_POST['farmer_id']);
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $timestamp = date('Y-m-d H:i:s');

    // تحتاج إلى إنشاء جدول باسم 'messages' (أو ما شابه)
    // مع أعمدة مثل client_id، farmer_id، subject، message، timestamp
    $sql = "INSERT INTO messages (client_id, farmer_id, subject, message, timestamp) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisss", $client_id, $farmer_id, $subject, $message, $timestamp);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error sending message: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
}

$conn->close();
?>