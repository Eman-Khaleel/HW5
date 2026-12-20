<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE name='$user' AND password='$pass'");
    $row = mysqli_fetch_assoc($res);

    if ($row) {
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];

        if ($row["role"] == "admin") {
            header("Location: dashboard.php");
        } else {
            header("Location: shop.php");
        }
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة السر خطأ";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>تسجيل الدخول</title></head>
<body>
<h2>تسجيل الدخول</h2>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    اسم المستخدم: <input type="text" name="username" required><br><br>
    كلمة السر: <input type="password" name="password" required><br><br>
    <button type="submit">دخول</button>
</form>
</body>
</html>
