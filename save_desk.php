<?php
session_start();
require 'include/condb.php';

if (isset($_POST['desk']) && isset($_SESSION['username'])) {
    $desk = $_POST['desk'];
    $username = $_SESSION['username'];

    // ตรวจสอบว่าโต๊ะนี้ว่างอยู่หรือไม่
    $sql_check = "SELECT * FROM desks WHERE desk_number = ? AND username IS NULL";
    $stmt = $conn->prepare($sql_check);
    $stmt->bind_param("i", $desk);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // เริ่ม transaction
        $conn->begin_transaction();

        try {
            // อัปเดตข้อมูลในตาราง desks
            $sql_update_desk = "UPDATE desks SET username = ? WHERE desk_number = ?";
            $stmt = $conn->prepare($sql_update_desk);
            $stmt->bind_param("si", $username, $desk);
            if (!$stmt->execute()) {
                throw new Exception("เกิดข้อผิดพลาดในการบันทึกโต๊ะ");
            }

            // อัปเดตข้อมูลโต๊ะในตาราง users
            $sql_update_user = "UPDATE users SET desk_number = ? WHERE username = ?";
            $stmt = $conn->prepare($sql_update_user);
            $stmt->bind_param("is", $desk, $username);
            if (!$stmt->execute()) {
                throw new Exception("เกิดข้อผิดพลาดในการอัปเดตผู้ใช้");
            }

            // ถ้าทุกอย่างผ่านไปได้ด้วยดี ให้ commit transaction
            $conn->commit();
            echo "บันทึกโต๊ะสำเร็จ";
        } catch (Exception $e) {
            // ถ้าเกิดข้อผิดพลาด ให้ rollback transaction
            $conn->rollback();
            echo $e->getMessage();
        }
    } else {
        echo "โต๊ะนี้ถูกเลือกแล้ว";
    }
}
?>
