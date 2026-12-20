<?php
include "db.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>لوحة التحكم</title></head>
<body>
<h2>لوحة التحكم</h2>
<a href="add_product.php">إضافة منتج</a><br><br>
<a href="users.php">إدارة المستخدمين</a><br><br>
<a href="products.php">عرض المنتجات</a><br><br>
<a href="logout.php">تسجيل خروج</a>
</body>
</html>
