<?php
session_start();
require "include/condb.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากการร้องขอ
    $queueId = $_POST['queue_id'];
    $status = $_POST['status'];

    if (isset($_POST['room_id'])) {
        $roomId = $_POST['room_id'];

        // อัปเดตสำหรับตาราง queueTableBody (เปลี่ยนสถานะและห้อง)
        $stmt = $conn->prepare("UPDATE queue_system SET status = ?, examination_room = ? WHERE queue_id = ?");
        $stmt->bind_param("sii", $status, $roomId, $queueId);
    } else {
        // อัปเดตสำหรับตาราง arrivedQueueTable (เปลี่ยนแค่สถานะ)
        $stmt = $conn->prepare("UPDATE queue_system SET status = ? WHERE queue_id = ?");
        $stmt->bind_param("si", $status, $queueId);
    }

    if ($stmt->execute()) {
        echo "Update successful";
    } else {
        echo "Update failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
