<?php
    require 'include/condb.php';

    // ดึงค่าจาก POST และทำการตรวจสอบข้อมูล
    $department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_STRING);
    $queueNumber = filter_input(INPUT_POST, 'queueNumber', FILTER_SANITIZE_STRING);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
    $desk = filter_input(INPUT_POST, 'desk', FILTER_SANITIZE_STRING);

    // ตรวจสอบว่ามีค่าที่จำเป็นครบถ้วนหรือไม่
    if (empty($queueNumber) || empty($status)) {
        echo json_encode([
            "status" => "error",
            "message" => "Missing parameters",
            "queueNumber" => $queueNumber,
            "status" => $status,
            "desk" => $desk,
            "department" => $department
        ]);
        exit;
    }

    // สร้างคำสั่ง SQL สำหรับอัปเดตข้อมูล
    $sql = "UPDATE patient_history SET status = ?";
    $types = "s";
    $params = [$status];

    if ($desk !== '') {
        $sql .= ", history_table = ?";
        $types .= "s";
        $params[] = $desk;
    }

    if ($department !== '') {
        $sql .= ", department = ?";
        $types .= "s";
        $params[] = $department;
    }

    $sql .= " WHERE queue_number = ?";
    $types .= "s";
    $params[] = $queueNumber;

    // เตรียมคำสั่ง SQL
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        echo json_encode([
            "status" => "error",
            "message" => "Error preparing statement"
        ]);
        exit;
    }

    // ผูกพารามิเตอร์
    $stmt->bind_param($types, ...$params);

    // รันคำสั่ง SQL
    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Status updated successfully"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Error executing statement"
        ]);
    }

    $stmt->close();
    $conn->close();
?>
