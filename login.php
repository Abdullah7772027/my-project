<?php
include 'db.php';
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];
    // استعلام SELECT للتحقق من المستخدم
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($res) > 0) {
        $_SESSION['user'] = $u;
        header("Location: index.php");
        exit();
    } else {
        $error = "بيانات الدخول غير صحيحة!";
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>دخول العيادة</title></head>
<body style="font-family: Arial; text-align: center; margin-top: 50px;">
    <h2>نظام عيادة الحوبان الطبية</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم" required><br><br>
        <input type="password" name="password" placeholder="كلمة المرور" required><br><br>
        <button type="submit" name="login">تسجيل الدخول</button>
    </form>
</body>
</html>