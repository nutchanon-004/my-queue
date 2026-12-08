<?php
session_start();

// // ทำลายเซสชัน
// session_unset();
// session_destroy();

require 'include/condb.php';

date_default_timezone_set('Asia/Bangkok'); // เปลี่ยนเป็น timezone ที่ต้องการ

// ตรวจสอบว่าผู้ใช้ล็อกอินอยู่หรือไม่
if (isset($_SESSION['username'])) {
    // อัปเดตเวลาออกในฐานข้อมูล
    $logoutTime = date('Y-m-d H:i:s'); // เวลาปัจจุบัน
    $stmt = $conn->prepare("UPDATE users SET last_logout = ? WHERE username = ?");
    $stmt->bind_param("ss", $logoutTime, $_SESSION['username']);
    $stmt->execute();

    // อัปเดตตาราง desks เพื่อเปลี่ยน username เป็น NULL
    $stmt = $conn->prepare("UPDATE desks SET username = NULL WHERE username = ?");
    $stmt->bind_param("s", $_SESSION['username']);
    $stmt->execute();

    // ล้าง session
    session_unset();
    session_destroy();

    // เปลี่ยนเส้นทางไปยังหน้า login
    header("Location: login.php");
    exit();
} else {
    // ถ้าผู้ใช้ไม่ได้ล็อกอินอยู่ ให้เปลี่ยนเส้นทางไปยังหน้า login
    header("Location: login.php");
    exit();
}

// ส่งผู้ใช้ไปที่หน้า login
header('Location: login.php');
exit();
?>