<?php
include 'db.php';
if (isset($_SESSION['user']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    // استعلام DELETE لحذف السجل
    mysqli_query($conn, "DELETE FROM patients WHERE id=$id");
}
header("Location: index.php");
?>