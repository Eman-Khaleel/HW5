<?php
include "db.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $coupon = $_POST["coupon"];
    $remaining = $_POST["remaining"];

    // رفع الصورة
    $image = $_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);

    mysqli_query($conn, "INSERT INTO products (name,price,coupon,remaining,image)
                         VALUES ('$name','$price','$coupon','$remaining','$image')");
    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>إضافة منتج</title></head>
<body>
<h2>إضافة منتج</h2>
<form method="post" enctype="multipart/form-data">
    اسم المنتج: <input type="text" name="name" required><br><br>
    سعر المنتج: <input type="number" name="price" required><br><br>
    كوبون الخصم: <input type="number" name="coupon" required><br><br>
    المبلغ المتبقي: <input type="number" name="remaining" required><br><br>
    صورة المنتج: <input type="file" name="image" required><br><br>
    <button type="submit">حفظ</button>
</form>
</body>
</html>
