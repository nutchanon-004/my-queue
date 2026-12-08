<?php
session_start();
require 'include/condb.php';

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    // ดึงหมายเลขโต๊ะที่ผู้ใช้เลือก
    $sql = "SELECT desk_number FROM desks WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['desk' => $row['desk_number']]);
    } else {
        echo json_encode(['desk' => null]); // ไม่พบโต๊ะ
    }
} else {
    echo json_encode(['desk' => null]); // ไม่มีผู้ใช้ล็อกอิน
}
?>
