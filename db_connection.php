<?php
function connectDB() {
    $servername = "127.0.0.1";
    $username = "root";  
    $password = "";      
    $dbname = "users";  

    // إنشاء الاتصال
    $conn = new mysqli($servername, $username, $password, $dbname);

    // فحص الاتصال
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
    $conn = new mysqli($servername, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully";  //   للتحقق من الاتصال
}

}
?>
