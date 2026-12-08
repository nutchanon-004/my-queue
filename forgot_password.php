<?php
session_start();
require 'include/condb.php'; // เชื่อมต่อฐานข้อมูล

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'include/autoload.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']); // ใช้ trim() เพื่อตัดช่องว่าง

    // ตรวจสอบว่าอีเมลมีในฐานข้อมูลหรือไม่
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // หากพบอีเมลในฐานข้อมูล
        $row = $result->fetch_assoc();
        $otp = rand(100000, 999999); // สร้างรหัส OTP แบบสุ่ม 6 หลัก

        // บันทึก OTP และวันหมดอายุในฐานข้อมูล
        $expiry = date("Y-m-d H:i:s", strtotime('+10 minutes')); // OTP มีอายุ 10 นาที
        $stmt = $conn->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE email = ?");
        $stmt->bind_param("iss", $otp, $expiry, $email);
        $stmt->execute();

        // ส่งอีเมลที่มีรหัส OTP
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // ตั้งค่า SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'your-email@gmail.com'; // อีเมลที่ใช้ส่ง
            $mail->Password = 'your-email-password'; // รหัสผ่านอีเมล
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            //Recipients
            $mail->setFrom('your-email@gmail.com', 'Your Website Name'); // ส่งจากอีเมลนี้
            $mail->addAddress($email); // เพิ่มผู้รับ

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'ลืมรหัสผ่าน - รหัส OTP ของคุณ';
            $mail->Body = 'รหัส OTP ของคุณคือ: ' . $otp . '<br>รหัสนี้จะหมดอายุใน 10 นาที';

            $mail->send();
            $success = "รหัส OTP ได้ถูกส่งไปยังอีเมลของคุณแล้ว";
            $_SESSION['otp_email'] = $email; // เก็บอีเมลเพื่อใช้ในการตรวจสอบ OTP ในขั้นตอนถัดไป
            header("Location: verify_otp.php"); // เปลี่ยนเส้นทางไปยังหน้าตรวจสอบ OTP
            exit();
        } catch (Exception $e) {
            $error = "ไม่สามารถส่งอีเมลได้ กรุณาลองอีกครั้ง. Error: {$mail->ErrorInfo}";
        }
    } else {
        // Debug: แสดงอีเมลที่ไม่พบในฐานข้อมูล
        $error = "ไม่พบอีเมลในระบบ: " . htmlspecialchars($email);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลืมรหัสผ่าน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .forgot-password-container {
            max-width: 400px;
            width: 100%;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .forgot-password-container h2 {
            margin-bottom: 20px;
            color: #333;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #6a11cb;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #4e0db4;
        }
        .form-control {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
        }
        .message {
            margin-top: 10px;
            font-size: 1rem;
        }
        .message.success {
            color: #28a745;
        }
        .message.error {
            color: #dc3545;
        }
    </style>
</head>
<body>
<div class="forgot-password-container">
    <h2>ลืมรหัสผ่าน</h2>
    <form method="POST" action="forgot_password.php">
        <div class="mb-3">
            <label for="email" class="form-label">อีเมล</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="กรอกอีเมลของคุณ" required>
        </div>
        <button type="submit" class="btn btn-primary">ส่งรหัส OTP</button>
        <a href="login.php" class="forgot-password">กลับเข้าสู่ระบบ</a>
        <?php if ($success): ?>
            <p class="message success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="message error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
