<?php

require_once '../lb02/db_connect.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $password]);
        echo "<p style='color:green;'>Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a></p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Lỗi: Email đã tồn tại hoặc lỗi kết nối.</p>";
    }
}
?>
<form method="POST">
    <h2>Đăng ký tài khoản</h2>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br><br>
    <button type="submit">Đăng ký</button>
</form>