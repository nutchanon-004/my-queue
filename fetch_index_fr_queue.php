<?php
session_start();
require "include/condb.php";

// กำหนดให้ส่งเป็น JSON
header('Content-Type: application/json');

// ตรวจสอบว่ามีการส่ง last_update_time มาหรือไม่
if (isset($_GET['last_update_time'])) {
    $lastUpdateTime = $_GET['last_update_time'];

    // เตรียมและดำเนินการคำสั่ง SQL
    $stmt = $conn->prepare("SELECT * FROM queue_system WHERE update_time > ? AND status = 'รอเรียก'");
    $stmt->bind_param('s', $lastUpdateTime);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    // แปลงข้อมูลเป็น JSON และตรวจสอบข้อผิดพลาด
    $jsonData = json_encode($data);
    if ($jsonData === false) {
        echo json_last_error_msg(); // แสดงข้อผิดพลาด JSON
    } else {
        echo $jsonData; // ส่งข้อมูล JSON กลับไปยัง client
    }

    echo json_encode($data);
    $stmt->close();
}

$conn->close();
?>
