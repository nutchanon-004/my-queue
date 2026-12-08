<?php
    require 'include/condb.php';

    // เรียกใช้ข้อมูลจาก POST และทำการตรวจสอบข้อมูล
    $department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_STRING);
    $queueNumber = filter_input(INPUT_POST, 'queueNumber', FILTER_SANITIZE_STRING);
    $desk = filter_input(INPUT_POST, 'desk', FILTER_SANITIZE_STRING);

    if ($department && $queueNumber && $desk) {
        // เตรียมคำสั่ง SQL ด้วย Prepared Statements
        $sql = "UPDATE patient_history 
                SET history_table = ?, status = ? 
                WHERE department = ? AND queue_number = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die('Prepare failed: ' . htmlspecialchars($conn->error));
        }

        // กำหนดค่าพารามิเตอร์
        $status = "กำลังตรวจโต๊ะ $desk";
        $stmt->bind_param('ssss', $desk, $status, $department, $queueNumber);

        // ดำเนินการคำสั่ง SQL
        if ($stmt->execute()) {
            echo "Queue updated successfully";
        } else {
            echo "Error updating queue: " . htmlspecialchars($stmt->error);
        }

        $stmt->close();
    } else {
        echo "Missing parameters";
    }

    // ปิดการเชื่อมต่อฐานข้อมูล
    $conn->close();
?>
