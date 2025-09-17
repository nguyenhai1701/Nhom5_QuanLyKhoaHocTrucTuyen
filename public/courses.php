<?php
session_start();
include("../config/db.php");

// Kiểm tra đăng nhập (nếu muốn bảo vệ trang này)
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Xử lý thêm khóa học mới
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["course_name"])) {
    $name = trim($_POST["course_name"]);
    $desc = trim($_POST["description"]);

    if (!empty($name)) {
        $sql = "INSERT INTO courses (course_name, description) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $name, $desc);
        $stmt->execute();
        $stmt->close();
    }
}

// Lấy danh sách khóa học
$sql = "SELECT * FROM courses ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Lỗi SQL: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Danh sách khóa học</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📚 Danh sách khóa học</h2>
    <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
  </div>

  <!-- Form thêm môn học -->
  <div class="card shadow p-4 mb-4">
    <h5>➕ Thêm khóa học mới</h5>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Tên môn học</label>
        <input type="text" name="course_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-success">Thêm</button>
    </form>
  </div>

  <!-- Danh sách khóa học -->
  <div class="card shadow p-4">
    <h5>📖 Các môn học</h5>
    <table class="table table-striped mt-3">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Tên môn học</th>
          <th>Mô tả</th>
          <th>Ngày tạo</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i = 1;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>".$i++."</td>
                    <td>".htmlspecialchars($row['course_name'])."</td>
                    <td>".htmlspecialchars($row['description'])."</td>
                    <td>".$row['created_at']."</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center text-muted'>Chưa có khóa học nào</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
