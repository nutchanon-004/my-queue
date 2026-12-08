<?php
session_start();
require 'include/condb.php';

date_default_timezone_set('Asia/Bangkok'); // เปลี่ยนเป็น timezone ที่ต้องการ

// กำหนดค่าเริ่มต้นให้กับตัวแปร $error
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ตรวจสอบชื่อผู้ใช้ในฐานข้อมูล
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // ตรวจสอบรหัสผ่าน
        if (password_verify($password, $row['password_hash'])) {
            // เก็บข้อมูลใน session
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; // เก็บ role ใน session
            // $_SESSION['desk'] = $row['desk']; // เก็บ desk ใน session

            // อัปเดตเวลาเข้าในฐานข้อมูล
            $loginTime = date('Y-m-d H:i:s'); // เวลาปัจจุบัน
            $stmt = $conn->prepare("UPDATE users SET last_login = ? WHERE username = ?");
            $stmt->bind_param("ss", $loginTime, $username);
            $stmt->execute();

            // ตรวจสอบ role และเปลี่ยนเส้นทางไปยังหน้าที่เหมาะสม
            if ($_SESSION['role'] == 'จุดซักประวัติ') {
                header("Location: select_desk.php"); // หน้า index สำหรับจุดซักประวัติ
            } elseif ($_SESSION['role'] == 'หน้าห้องตรวจ') {
                header("Location: index_fr.php"); // หน้า index_fr สำหรับจุดหน้าห้องตรวจ
            } elseif ($_SESSION['role'] == 'จุดรับยา') {
                header("Location: pharmacy.php"); // หน้า pharmacy สำหรับจุดรับยา
            } elseif ($_SESSION['role'] == 'ผู้ดูแล') {
                header("Location: index.php"); // หน้า admin สำหรับผู้ดูแลระบบ
            } else {
                $error = "คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
            }
            exit();
        } else {
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $error = "ไม่พบผู้ใช้";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>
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
        .login-container {
            max-width: 400px;
            width: 100%;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .login-container h2 {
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
        .btn-secondary {
            background-color: #6c757d;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #565e64;
        }
        .password-container {
            position: relative;
            margin-bottom: 20px;
        }
        .password-container input {
            padding-right: 40px;
        }
        .password-container button {
            position: absolute;
            right: 10px;
            top: 65%;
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
        input.form-control {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
        }
        .forgot-password {
            display: block;
            margin-top: 10px;
            font-size: 0.9rem;
            color: #6a11cb;
            text-decoration: none;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
        .register-link {
            color: #6a11cb;
        }
        .register-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="login-container">
    <h2>เข้าสู่ระบบ</h2>
    <form method="POST" action="login.php">
        <div class="mb-3">
            <!-- <label for="username" class="form-label">ชื่อผู้ใช้</label> -->
            <input type="text" class="form-control" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" required>
        </div>
        <div class="password-container">
            <!-- <label for="password" class="form-label">รหัสผ่าน</label> -->
            <input type="password" class="form-control" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
            <button type="button" id="togglePassword">
                <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
            </button>
        </div>
        <button type="submit" class="btn btn-primary">เข้าสู่ระบบ</button>
        <a href="forgot_password.php" class="forgot-password">ลืมรหัสผ่าน?</a>
        <div class="mt-3">
            <p>ยังไม่มีบัญชี? <a href="register.php" class="register-link">ลงทะเบียนใหม่</a></p>
        </div>
    </form>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="errorModalLabel">เกิดข้อผิดพลาด</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 2rem;"></i>
                <p class="mt-3"><?php echo htmlspecialchars($error); ?></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>

<script>

   // JavaScript เพื่อสลับระหว่างการแสดงผลและการซ่อนรหัสผ่าน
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

    // เปิด Modal เมื่อมีข้อผิดพลาด
    <?php if ($error): ?>
        var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
        errorModal.show();
    <?php endif; ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
