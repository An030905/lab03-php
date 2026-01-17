<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<h1>Xin chào, <?= $_SESSION['user'] ?></h1>
<p>Chào mừng bạn đến với trang quản trị Lab 3.</p>
<a href="logout.php" style="color:red;">Đăng xuất</a>