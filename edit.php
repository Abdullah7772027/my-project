<?php
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM patients WHERE id=$id");
$row = mysqli_fetch_assoc($res);

// استعلام UPDATE لتحديث البيانات
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $service = $_POST['service'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE patients SET name='$name', age='$age', service='$service', status='$status' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>تعديل بيانات مريض</title></head>
<body style="font-family: Arial; width: 50%; margin: 50px auto;">
    <h3>تعديل بيانات المريض</h3>
    <form method="POST">
        الاسم: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
        العمر: <input type="number" name="age" value="<?php echo $row['age']; ?>" required><br><br>
        الخدمة: <input type="text" name="service" value="<?php echo $row['service']; ?>" required><br><br>
        الحالة: 
        <select name="status">
            <option value="في الانتظار" <?php if($row['status']=='في الانتظار') echo 'selected'; ?>>في الانتظار</option>
            <option value="تم الكشف" <?php if($row['status']=='تم الكشف') echo 'selected'; ?>>تم الكشف</option>
        </select><br><br>
        <button type="submit" name="update">حفظ التعديلات</button>
        <a href="index.php">إلغاء</a>
    </form>
</body>
</html>