<?php
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }

// استعلام INSERT لإضافة مريض جديد
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $service = $_POST['service'];
    mysqli_query($conn, "INSERT INTO patients (name, age, service) VALUES ('$name', '$age', '$service')");
    header("Location: index.php");
}

// استعلام SELECT لجلب جميع المرضى
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY id DESC");
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>إدارة المرضى</title></head>
<body style="font-family: Arial; width: 80%; margin: 20px auto;">
    <h3>مرحباً، <?php echo $_SESSION['user']; ?> | <a href="logout.php">خروج</a></h3>
    
    <!-- نموذج الإضافة -->
    <form method="POST" style="background: #f4f4f4; padding: 15px; margin-bottom: 20px;">
        <input type="text" name="name" placeholder="اسم المريض" required>
        <input type="number" name="age" placeholder="العمر" required style="width: 70px;">
        <input type="text" name="service" placeholder="نوع الكشف (مثلاً: باطنية، مختبر)" required>
        <button type="submit" name="add">حفظ المريض</button>
    </form>

    <!-- جدول العرض -->
    <table border="1" width="100%" cellpadding="8" style="border-collapse: collapse; text-align: center;">
        <tr style="background: #ddd;">
            <th>الرقم</th><th>اسم المريض</th><th>العمر</th><th>الخدمة</th><th>الحالة</th><th>إجراءات</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($patients)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><?php echo $row['service']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">تعديل</a> | 
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('حذف السجل؟')">حذف</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>