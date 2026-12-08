<?php
require "include/condb.php";

// ดึงข้อมูลคิวที่สถานะไม่เป็น "เสร็จสิ้น"
$query = "SELECT queue_number, full_name, department, status, examination_room 
          FROM queue_system 
          WHERE status != 'เสร็จสิ้น'";
$result = $conn->query($query);

$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $room = $row['examination_room'];
        if (!isset($data[$room])) {
            $data[$room] = [];
        }
        $data[$room][] = htmlspecialchars($row['department']) . ' ' . htmlspecialchars($row['queue_number']);
    }
}

echo json_encode($data);

$conn->close();
?>
