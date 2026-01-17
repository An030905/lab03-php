<?php
session_start();


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $_SESSION['cart'][] = $id; 
    header("Location: cart.php"); 
    exit();
}
?>
<h2>Sản phẩm hiện có:</h2>
<ul>
    <li>Sản phẩm #1 <a href="?add=1">Thêm vào giỏ</a></li>
    <li>Sản phẩm #2 <a href="?add=2">Thêm vào giỏ</a></li>
</ul>

<h2>Giỏ hàng của bạn (IDs):</h2>
<p><?= implode(", ", $_SESSION['cart']) ?></p>
<a href="logout.php">Xóa giỏ hàng (Đăng xuất)</a>