<?php
session_start();
require 'include/condb.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// ให้ทั้ง "จุดซักประวัติ" และ "ผู้ดูแลระบบ" สามารถเข้าถึงหน้านี้ได้
$showDeskModal = ($_SESSION['role'] == 'จุดซักประวัติ' || $_SESSION['role'] == 'ผู้ดูแล');

// ดึงข้อมูลโต๊ะที่ว่างอยู่จากฐานข้อมูล
$availableDesks = [];
$sql = "SELECT desk_number FROM desks WHERE username IS NULL";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $availableDesks[] = $row['desk_number'];
}

// สำหรับการตรวจสอบการทำงาน (สามารถลบออกได้)
echo '<pre>';
// print_r($availableDesks);
echo '</pre>';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เลือกโต๊ะ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <style>
        body {
            background-color: #f0f2f5;
        }
        .modal-content {
            border-radius: 1rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .modal-header {
            background-color: #7B68EE;
            color: white;
            border-bottom: none;
        }
        .modal-footer {
            border-top: none;
            padding: 1rem;
        }
        .btn-primary {
            background-color: #28a745;
            border: none;
            border-radius: 0.3rem;
        }
        .btn-primary:hover {
            background-color: #218838;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
            border-radius: 0.3rem;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .form-select {
            border-radius: 0.3rem;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1);
        }
        .form-select:focus {
            border-color: #007bff;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1), 0 0 0 0.2rem rgba(38, 143, 255, 0.25);
        }
    </style>
</head>
<body>
<!-- Bootstrap Modal สำหรับเลือกโต๊ะ -->
<div class="modal fade" id="deskModal" tabindex="-1" aria-labelledby="deskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deskModalLabel">เลือกโต๊ะ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="deskForm">
                    <div class="mb-3">
                        <label for="deskDropdowns" class="form-label">เลือกโต๊ะ</label>
                        <select name="desk" class="form-select" id="deskDropdowns">
                            <option value="" disabled selected>เลือกโต๊ะ</option>
                            <?php foreach ($availableDesks as $desk): ?>
                                <option value="<?php echo $desk; ?>">โต๊ะ <?php echo $desk; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
                <button type="button" class="btn btn-primary" id="saveDesk">บันทึก</button>
            </div>
        </div>
    </div>
</div>

<script>
    // JavaScript เพื่อเปิด Modal สำหรับการเลือกโต๊ะ ถ้า role เป็น 'จุดซักประวัติ'
    document.addEventListener('DOMContentLoaded', function () {
        <?php if ($showDeskModal): ?>
            var deskModal = new bootstrap.Modal(document.getElementById('deskModal'));
            deskModal.show();
        <?php endif; ?>
    });

    // การจัดการปุ่มบันทึกใน Modal
    document.querySelector('#saveDesk').addEventListener('click', function () {
        const selectedDesk = document.querySelector('#deskDropdowns').value; // ใช้ ID ที่ถูกต้อง
        if (selectedDesk) {
            fetch('save_desk.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    desk: selectedDesk
                })
            }).then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok ' + response.statusText);
                }
                return response.text();
            }).then(data => {
                console.log(data);
                window.location.href = `index.php?desk=${selectedDesk}`; 
            }).catch(error => {
                console.error('There was a problem with the fetch operation:', error);
            });
        } else {
            alert('กรุณาเลือกโต๊ะ');
        }
    });
</script>
</body>
</html>
