<?php
include "db.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: products.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>المنتجات</title></head>
<body>
<h2>واجهة المنتجات</h2>
<a href="dashboard.php">رجوع للوحة التحكم</a>
<div style="display:flex; flex-wrap:wrap;">
<?php while ($row = mysqli_fetch_assoc($res)) { ?>
    <div style="border:1px solid #000; padding:10px; margin:5px; width:200px;">
        <img src="uploads/<?php echo $row['image']; ?>" width="150"><br>
        <?php echo $row['name']; ?><br>
        <?php echo $row['name']; ?><br>
        <?php echo $row['name']; ?><br>
        <?php echo $row['name']; ?><br>
        <a href="edit_product.php?id=<?php echo $row['id']; ?>">تعديل</a>
        <a href="products.php?delete=<?php echo $row['id']; ?>">حذف</a>
    </div>
<?php } ?>
</div>
</body>
</html>