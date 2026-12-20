<?php
include "db.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    mysqli_query($conn, "INSERT INTO users (username,password,role)
                         VALUES ('$username','$password','$role')");
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>إدارة المستخدمين</title></head>
<body>
<h2>إدارة المستخدمين</h2>
<form method="post">
    اسم المستخدم: <input type="text" name="username" required><br><br>
    كلمة السر: <input type="password" name="password" required><br><br>
    نوع الحساب:
    <select name="role">
        <option value="admin">admin</option>
        <option value="enduser">enduser</option>
    </select><br><br>
    <button type="submit">حفظ</button>
</form>
</body>
</html>