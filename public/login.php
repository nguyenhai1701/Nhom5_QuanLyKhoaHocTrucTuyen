<?php
session_start();

// include config đúng theo cấu trúc: khmt1701/config/db.php
// __DIR__ là thư mục chứa file này (public)
include __DIR__ . '/../config/db.php';

$error = "";

// kiểm tra kết nối
if (!isset($conn) || !$conn) {
    $error = "Lỗi: không kết nối được database. Kiểm tra file config/db.php.";
} else {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = "Vui lòng nhập email và mật khẩu.";
        } else {
            // chuẩn bị truy vấn an toàn
            $sql = "SELECT id, email, password FROM users WHERE email = ? LIMIT 1";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                // hiển thị lỗi SQL (dễ debug)
                $error = "Lỗi SQL: " . $conn->error;
            } else {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $user = $result->fetch_assoc();

                    // nếu password được hash (đúng là password_hash) dùng password_verify
                    if (password_verify($password, $user['password'])) {
                        // đăng nhập thành công
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['email'] = $user['email'];
                        $stmt->close();
                        // chuyển tới trang khóa học
                        header("Location: courses.php");
                        exit;
                    } else {
                        $error = "Sai email hoặc mật khẩu.";
                    }
                } else {
                    $error = "Tài khoản không tồn tại.";
                }
                // đóng statement nếu tồn tại
                if ($stmt) $stmt->close();
            }
        }
    }
}

// đóng kết nối nếu có
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đăng nhập</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f6f7fb}
    .card { max-width:420px; margin:auto; }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">
  <div class="card shadow p-4">
    <h4 class="text-center mb-3">🔐 Đăng nhập</h4>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
    </form>

    <div class="text-center mt-3">
      <small>Chưa có tài khoản? <a href="register.php">Đăng ký</a></small>
    </div>
  </div>
</body>
</html>
