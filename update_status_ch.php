<?php
require 'include/condb.php';

// ดึงค่าจาก POST และทำการตรวจสอบข้อมูล
$department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_STRING);
$queueNumber = filter_input(INPUT_POST, 'queueNumber', FILTER_SANITIZE_STRING);
$status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
$channel = filter_input(INPUT_POST, 'channel', FILTER_SANITIZE_STRING);

// ตรวจสอบว่ามีค่าที่จำเป็นครบถ้วนหรือไม่
if (empty($queueNumber) || empty($status)) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing parameters",
        "queueNumber" => $queueNumber,
        "status" => $status,
        "channel" => $channel,
        "department" => $department
    ]);
    exit;
}

// สร้างคำสั่ง SQL สำหรับอัปเดตข้อมูล
$sql = "UPDATE pharmacy_queue SET status = ?, channel = ? WHERE queue_number = ?";

// เตรียมคำสั่ง SQL
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode([
        "status" => "error",
        "message" => "Error preparing statement: " . $conn->error
    ]);
    exit;
}

// ผูกพารามิเตอร์ (เปลี่ยนที่นี่ถ้าจำเป็น)
$stmt->bind_param("sss", $status, $channel, $queueNumber);

// รันคำสั่ง SQL
if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Status updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Error executing statement: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();

?>
