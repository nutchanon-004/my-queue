<?php
require 'include/condb.php'; // เชื่อมต่อกับฐานข้อมูล

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $email = $_POST['email'];
    $role = $_POST['role']; // เพิ่มการรับค่าจุดที่กำหนด

// ตรวจสอบว่ารหัสผ่านและการยืนยันรหัสผ่านตรงกัน
if ($password != $confirmPassword) {
    $error = "รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน";
} 
// ตรวจสอบความยาวและความซับซ้อนของรหัสผ่าน
elseif (strlen($password) < 8 || 
          !preg_match('/[A-Z]/', $password) || 
          !preg_match('/[a-z]/', $password) || 
          !preg_match('/\d/', $password) || 
          !preg_match('/[\W_]/', $password)) {
    $error = "รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร และประกอบด้วยตัวพิมพ์ใหญ่ ตัวพิมพ์เล็ก ตัวเลข และอักขระพิเศษ";
} 
else {
    // ตรวจสอบว่าชื่อผู้ใช้มีอยู่แล้วหรือไม่
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "ชื่อผู้ใช้นี้ถูกใช้งานแล้ว";
    } else {
        // เข้ารหัสรหัสผ่านก่อนบันทึก
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // บันทึกข้อมูลผู้ใช้ใหม่ลงในฐานข้อมูล รวมทั้งสิทธิ์ที่กำหนด
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash, email, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $hashedPassword, $email, $role);
        if ($stmt->execute()) {
            // ถ้าลงทะเบียนสำเร็จ ให้ส่งค่า success ไปที่ login.php
            header("Location: login.php?success=1");
            exit();
        } else {
            $error = "เกิดข้อผิดพลาด: " . $stmt->error;
        }
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนผู้ใช้ใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #00c6ff, #0072ff);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-container {
            max-width: 450px;
            width: 100%;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            border: 1px solid #ddd;
        }
        .register-container h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #333;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .alert {
            border-radius: 8px;
            margin-top: 10px;
            padding: 10px;
            font-size: 14px;
        }
        .password-container {
            position: relative;
        }
        .password-container input {
            padding-right: 50px;
        }
        .password-container button {
            position: absolute;
            right: 10px;
            top: 70%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #333;
            font-size: 1.2rem;
            cursor: pointer;
        }
        .form-label {
            font-size: 1rem;
            font-weight: bold;
            color: #333;
        }
        .form-control {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.25);
        }
        .btn-link {
            color: #007bff;
            font-size: 16px;
        }
        .btn-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="register-container">
    <h2>ลงทะเบียนผู้ใช้ใหม่</h2>
    <form method="POST" action="register.php">
        <div class="mb-3">
            <label for="username" class="form-label">ชื่อผู้ใช้</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="User name" required>
        </div>
        <div class="mb-3 password-container">
            <label for="password" class="form-label">รหัสผ่าน</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            <button type="button" id="togglePassword">
                <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
            </button>
        </div>
        <div class="mb-3 password-container">
            <label for="confirmPassword" class="form-label">ยืนยันรหัสผ่าน</label>
            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required>
            <button type="button" id="toggleConfirmPassword">
                <i class="bi bi-eye-slash" id="toggleConfirmPasswordIcon"></i>
            </button>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">อีเมล</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="กรอกอีเมลของคุณ" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">สิทธิ์ในการใช้งาน</label>
            <select class="form-control" id="role" name="role" required>
                <option value="">เลือกจุดที่ต้องการ</option>
                <option value="จุดซักประวัติ">จุดซักประวัติ</option>
                <option value="หน้าห้องตรวจ">หน้าห้องตรวจ</option>
                <option value="จุดรับยา">จุดรับยา</option>
                <option value="ผู้ดูแล">ผู้ดูแล</option>
            </select>
        </div>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">ลงทะเบียน</button>
        <a href="login.php" class="btn btn-link w-100 mt-3">กลับไปหน้าล็อกอิน</a>
    </form>
</div>

<script>
    // สลับการแสดงผลและซ่อนรหัสผ่านของฟิลด์ password
    document.querySelector('#togglePassword').addEventListener('click', function () {
        const passwordField = document.querySelector('#password');
        const icon = document.querySelector('#togglePasswordIcon');

        if (passwordField.getAttribute('type') === 'password') {
            passwordField.setAttribute('type', 'text');
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            passwordField.setAttribute('type', 'password');
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    });

    // สลับการแสดงผลและซ่อนรหัสผ่านของฟิลด์ confirmPassword
    document.querySelector('#toggleConfirmPassword').addEventListener('click', function () {
        const confirmPasswordField = document.querySelector('#confirmPassword');
        const icon = document.querySelector('#toggleConfirmPasswordIcon');

        if (confirmPasswordField.getAttribute('type') === 'password') {
            confirmPasswordField.setAttribute('type', 'text');
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            confirmPasswordField.setAttribute('type', 'password');
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    });
</script>
</body>
</html>


