<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id  = $_SESSION["user_id"];
$course_id = $_GET["course_id"];

$sql = "INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $course_id);

if ($stmt->execute()) {
    echo "Bạn đã đăng ký khóa học thành công!";
} else {
    echo "Lỗi: " . $stmt->error;
}
?>
<br>
<a href="courses.php">Quay lại danh sách khóa học</a>
