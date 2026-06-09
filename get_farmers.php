<?php
// قم بتضمين ملف اتصال قاعدة البيانات الخاص بك هنا
include 'db_connection.php';
$conn = connectDB();

header('Content-Type: application/json');

$sql = "SELECT id, username, email FROM users WHERE user_type = 'farmer'";
$result = $conn->query($sql);

$farmers = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $farmers[] = $row;
    }
    echo json_encode(['success' => true, 'farmers' => $farmers]);
} else {
    echo json_encode(['success' => true, 'farmers' => []]);
}

$conn->close();
?>