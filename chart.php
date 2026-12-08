<?php
session_start();
require 'include/condb.php';

// ตรวจสอบว่า session username และ role มีค่าอยู่หรือไม่
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'ผู้ดูแล') {
    echo "
    <html>
      <head>
        <style>
          body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
          }
          .error-container {
            background-color: #fff;
            border: 2px solid #ff0000;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
          }
          .error-container h1 {
            color: #ff0000;
            font-size: 24px;
            margin-bottom: 10px;
          }
          .error-container p {
            font-size: 18px;
            color: #333;
          }
          .error-container a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #ff0000;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
          }
          .error-container a:hover {
            background-color: #cc0000;
          }
        </style>
      </head>
      <body>
        <div class='error-container'>
          <h1>คุณไม่มีสิทธิ์เข้าถึงหน้านี้</h1>
          <p>กรุณาติดต่อผู้ดูแลระบบหากคุณเชื่อว่ามีข้อผิดพลาด</p>
          <a href='login.php'>กลับไปที่หน้าเข้าสู่ระบบ</a>
        </div>
      </body>
    </html>
    ";
    exit();
}

// เรียกข้อมูลจากฐานข้อมูล
$stmt = $conn->prepare("
    SELECT cq.*, ph.arrival_time 
    FROM completed_queue cq 
    JOIN patient_history ph ON cq.qn = ph.qn
");
$stmt->execute();
$result = $stmt->get_result();

$num = 1;
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <title>Completed Queues</title>
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Roboto', sans-serif;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #4a90e2;
            color: #ffffff;
            text-align: center;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 15px;
        }
        .table th, .table td {
            text-align: center;
        }
        .table thead th {
          background: linear-gradient(90deg, #9b59b6, #e91e63);
            color: #ffffff;
            font-weight: bold;
        }
        .table {
            table-layout: fixed;
            width: 100%;
        }
        .table th, .table td {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .form-control, .form-select, .btn {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .btn-warning {
            background-color: #ffcc00;
            border-color: #ffcc00;
            transition: background-color 0.3s;
        }
        .btn-warning:hover {
            background-color: #e6b800;
            border-color: #e6b800;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            transition: background-color 0.3s;
        }
        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            transition: background-color 0.3s;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .duration {
            font-weight: bold;
            color: #007bff;
        }
        .table th:nth-child(1), .table td:nth-child(1) { width: 5%; }
        .table th:nth-child(2), .table td:nth-child(2) { width: 8%; }
        .table th:nth-child(3), .table td:nth-child(3) { width: 30%; }
        .table th:nth-child(4), .table td:nth-child(4) { width: 15%; }
        .table th:nth-child(5), .table td:nth-child(5) { width: 15%; }
        .table th:nth-child(6), .table td:nth-child(6) { width: 15%; }
        .search-form {
            margin-bottom: 20px;
        }
        .search-form input {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<?php include "include/nav.php"; ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Completed Queues</h4>
        </div>
        <div class="card-body">
            <form action="search.php" method="POST" class="search-form">
                <div class="d-flex justify-content-between">
                    <input class="form-control me-2" type="search" placeholder="กรอก QN ที่ต้องการค้นหา" name="sqn" required>
                    <button class="btn btn-warning" type="submit">ค้นหา</button>
                </div>
            </form>

            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>QN</th>
                                        <th>ชื่อ-สกุล</th>
                                        <th>Arrival Time</th>
                                        <th>Completed</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>
                                <tbody id="CompletedqueueBody">
                                    <?php foreach ($result as $row) { 
                                        // คำนวณระยะเวลา
                                        $arrivalTime = new DateTime($row["arrival_time"]);
                                        $completedAt = new DateTime($row["completed_at"]);
                                        $interval = $arrivalTime->diff($completedAt);
                                        
                                        // แยกวันและเวลาจากการคำนวณ
                                        $days = $interval->format('%d'); // จำนวนวัน
                                        $time = $interval->format('%H:%I:%S'); // เวลาในรูปแบบ HH:MM:SS
                                        
                                        // สร้างผลลัพธ์ที่ต้องการ
                                        // $duration = $days . ' วัน ' . $time; 
                                        $duration = $time;

                                        // แสดงเฉพาะเวลาในคอลัมน์ Arrival Time และ Completed
                                        $arrivalTimeFormatted = $arrivalTime->format('H:i:s'); // แสดงเวลา
                                        $completedAtFormatted = $completedAt->format('H:i:s'); // แสดงเวลา
                                    ?>
                                        <tr>
                                            <td><?php echo $num++;?></td>
                                            <td><?php echo $row["qn"];?></td>
                                            <td><?php echo $row["full_name"];?></td>
                                            <td><?php echo $arrivalTimeFormatted;?></td>
                                            <td><?php echo $completedAtFormatted;?></td>
                                            <td class="duration"><?php echo $duration; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
