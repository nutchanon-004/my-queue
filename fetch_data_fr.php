<?php
session_start();
require "include/condb.php";

header('Content-Type: application/json');

// ดึงข้อมูลสำหรับตารางรอเรียก
$sqlWaiting = "SELECT * FROM queue_system WHERE status = 'รอเรียก'";
$resultWaiting = mysqli_query($conn, $sqlWaiting);

$waitingRows = [];
while ($row = mysqli_fetch_assoc($resultWaiting)) {
    $waitingRows[] = $row;
}

// ดึงข้อมูลสำหรับตารางกำลังตรวจ
$sqlArrived = "SELECT * FROM queue_system WHERE status = 'กำลังตรวจ'";
$resultArrived = mysqli_query($conn, $sqlArrived);

$arrivedRows = [];
while ($row = mysqli_fetch_assoc($resultArrived)) {
    $arrivedRows[] = $row;
}

// ส่งข้อมูลเป็น JSON
echo json_encode([
    'waiting' => $waitingRows,
    'arrived' => $arrivedRows
]);
?>
