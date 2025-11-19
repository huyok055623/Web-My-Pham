<?php
// FILE: db_connect.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sanpham_";

// Tạo kết nối (MySQLi)
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if($conn->connect_error) {
    // Ngắt toàn bộ script nếu kết nối thất bại
    die("Lỗi kết nối database: " . $conn->connect_error);
}
// >>> KHÔNG IN GÌ CẢ NẾU KẾT NỐI THÀNH CÔNG <<<

// Thiết lập bộ mã (quan trọng cho tiếng Việt)
$conn->set_charset("utf8mb4");
?>