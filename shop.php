<?php
include "db.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "enduser") {
    header("Location: login.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>منتجات المحل</title></head>
<body>
<h2>واجهة عرض منتجات المحل</h2>
<a href="logout.php">تسجيل خروج</a>
<table border="1" cellpadding="8">
    <tr>
        <th>اسم المنتج</th>
        <th>سعر المنتج</th>
        <th>كوبون الخصم</th>
        <th>المبلغ المتبقي</th>
        <th>صورة المنتج</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($res)) { ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td><?php echo $row['coupon']; ?></td>
        <td><?php echo $row['remaining']; ?></td>
        <td><img src="uploads/<?php echo $row['image']; ?>" width="60"></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>