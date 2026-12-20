<?php
include "db.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"];
$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $coupon = $_POST["coupon"];
    $remaining = $_POST["remaining"];

    $image = $row["image"];
    if ($_FILES["image"]["name"] != "") {
        $image = $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
    }

    mysqli_query($conn, "UPDATE products SET
        name='$name', price='$price', coupon='$coupon',
        remaining='$remaining', image='$image'
        WHERE id=$id");
    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>تعديل منتج</title></head>
<body>
<h2>تعديل منتج</h2>
<form method="post" enctype="multipart/form-data">
    اسم المنتج: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
    سعر المنتج: <input type="number" name="price" value="<?php echo $row['price']; ?>"><br><br>
    كوبون الخصم: <input type="number" name="coupon" value="<?php echo $row['coupon']; ?>"><br><br>
    المبلغ المتبقي: <input type="number" name="remaining" value="<?php echo $row['remaining']; ?>"><br><br>
    صورة المنتج: <input type="file" name="image"><br><br>
    <button type="submit">تحديث</button>
</form>
</body>
</html>
