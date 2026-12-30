<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "clinic_db");
if (!$conn) { die("فشل الاتصال بقاعدة البيانات"); }
?>