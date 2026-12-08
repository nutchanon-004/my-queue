<?php
session_start();
require 'include/condb.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $otp = $_POST['otp'];
    $email = $_SESSION['otp_email']; // รับอีเมลจากเซสชัน

    // ตรวจสอบ OTP
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND otp = ? AND otp_expiry > NOW()");
    $stmt->bind_param("si", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // OTP ถูกต้อง, ให้ผู้ใช้รีเซ็ตรหัสผ่าน
        $_SESSION['reset_email'] = $email;
        header("Location: reset_password.php"); // เปลี่ยนเส้นทางไปที่หน้ารีเซ็ตรหัสผ่าน
        exit();
    } else {
        $error = "รหัส OTP ไม่ถูกต้องหรือหมดอายุ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยืนยัน OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="forgot-password-container">
    <h2>ยืนยันรหัส OTP</h2>
    <form method="POST" action="verify_otp.php">
        <div class="mb-3">
            <label for="otp" class="form-label">รหัส OTP</label>
            <input type="text" class="form-control" id="otp" name="otp" placeholder="กรอกรหัส OTP" required>
        </div>
        <button type="submit" class="btn btn-primary">ยืนยัน OTP</button>
        <?php if ($error): ?>
            <p class="message error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
    </form>
</div>
</body>
</html>
