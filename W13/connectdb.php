<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "w13"; // ชื่อ Database ตามในรูปของคุณครัช

$conn = new mysqli($host, $user, $pass, $db);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// ตั้งค่าภาษาไทยให้แสดงผลถูกต้อง
mysqli_set_charset($conn, "utf8"); 
?>