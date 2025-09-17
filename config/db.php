<?php
$host = "localhost";
$user = "root";
$pass = "duydeptrai001"; // hoặc mật khẩu XAMPP của bạn
$db   = "online_course";     // <-- sửa thành tên database đang chứa bảng users,courses

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
