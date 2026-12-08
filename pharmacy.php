<?php
  session_start();
  require 'include/condb.php';

  // ตรวจสอบว่า session username และ role มีค่าอยู่หรือไม่
  if (!isset($_SESSION['username']) || $_SESSION['role'] != 'จุดรับยา' && $_SESSION['role'] != 'ผู้ดูแล') {
    echo "
    <html>
      <head>
        <style>
          body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
          }
          .error-container {
            background-color: #ffcccb;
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
  $stmt = $conn->prepare("SELECT * FROM pharmacy_queue WHERE status = 'รอรับยา'"); // แก้ไข SQL ให้ตรงกับตารางของคุณ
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
  <script src="script_pharmacy.js"></script>

  <title>QM for Pharmacy</title>
  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Roboto', sans-serif;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .card-header {
      background-color: #DB7093;
      color: #ffffff;
    }
    .table td, .table th {
      text-align: center;
    }
    .table thead th {
      background-color: #339933;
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
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .btn-info {
      background-color: #17a2b8;
      border-color: #17a2b8;
    }
    .btn-info:hover {
      background-color: #138496;
      border-color: #117a8b;
      color: #ffffff;
    }
    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
    }
    .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }
    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }
    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #004085;
    }
    .btn-success .fa-check {
      color: green;
    }
    .btn-danger .fa-times {
      color: red;
    }
    .hidden {
      display: none;
    }
    .queue-status {
      position: relative;
    }
    .queue-status .check-btn,
    .queue-status .cross-btn,
    .queue-status .speaker-btn {
      border: none;
      background: none;
      padding: 5px;
      font-size: 1rem;
    }
    .queue-status .cross-btn {
      right: 40px;
    }
    .status-waiting {
      color: #007bff;
      padding: 5px;
      border-radius: 5px;
      font-weight: bold;
    }
    .status-calling {
      color: red;
      padding: 5px;
      border-radius: 5px;
      font-weight: bold;
    }
    .btn-group {
      display: flex;
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
      padding: 0px 10px; /* ปรับขนาดปุ่ม */
      width: auto; /* ปรับขนาดปุ่มให้แคบลง */
      min-width: 60px; /* กำหนดความกว้างขั้นต่ำของปุ่ม */
    }
    .btn-check:checked + .btn-outline-primary,
    .btn-outline-primary.active {
      background-color: #007bff;
      color: #ffffff;
    }
    .hidden {
      display: none !important;
    }
    #channelButtons {
        display: flex;
        flex-direction: column; /* จัดปุ่มในแนวตั้ง */
        gap: 10px; /* ช่องว่างระหว่างปุ่ม */
        align-items: flex-end; /* จัดปุ่มไปทางขวา */
    }

    .channel-btn {
        background-color: #ff6f61;
        color: #ffffff;
        border: none;
        border-radius: 20px;
        padding: 10px 30px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
        outline: none;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        width: 100%; /* ปรับให้ปุ่มขยายเต็มความกว้าง */
    }

    .channel-btn:hover {
        background-color: #ff3d34; /* สีพื้นหลังเมื่อวางเมาส์ */
        transform: scale(1.05); /* ขยายขนาดปุ่มเล็กน้อยเมื่อวางเมาส์ */
    }

    .channel-btn:active {
        background-color: #e02a22; /* สีพื้นหลังเมื่อกดปุ่ม */
        transform: scale(0.95); /* ย่อขนาดปุ่มเล็กน้อยเมื่อกด */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* เงาปุ่มเมื่อกด */
    }
    .card.channel-card {
      max-width: 200px; /* ปรับขนาดของการ์ดให้พอดีกับปุ่ม */
      margin: auto; /* จัดการ์ดให้อยู่ตรงกลาง */
    }
    .table th:nth-child(1), .table td:nth-child(1) { width: 5%; }
    .table th:nth-child(2), .table td:nth-child(2) { width: 8%; }
    .table th:nth-child(3), .table td:nth-child(3) { width: 8%; }
    .table th:nth-child(4), .table td:nth-child(4) { width: 40%; }
    .table th:nth-child(5), .table td:nth-child(5) { width: 10%; }
    .table th:nth-child(5), .table td:nth-child(6) { width: 20%; }
  </style>
</head>
<body>
<?php include "include/nav.php"; ?>
<div class="container mt-4">
  <div class="card">
    <div class="card-header">
      <h4 class="card-title text-center">Manage Pharmacy Queues</h4>
    </div>
    <div class="card-body">
      <form action="search.php" method="POST" class="mb-3">
        <div class="d-flex justify-content-between">
          <input class="form-control me-2" type="search" placeholder="กรอก QN ที่ต้องการค้นหา" name="sqn" required>
          <button class="btn btn-warning" type="submit">ค้นหา</button>
        </div>
      </form>

      <div class="row">
        <div class="col-md-10">
          <div class="card">
            <div class="card-body">
              <table class="table table-hover table-bordered" id="PharmacyTableBody">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>เลขคิว</th>
                    <th>QN</th>
                    <th>ชื่อ-สกุล</th>
                    <th>สถานะ</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody id="PharmacyqueueBody">
                  <?php foreach ($result as $row) { ?>
                    <tr data-id="<?php echo htmlspecialchars($row['queue_id']); ?>">
                      <td><?php echo $num++;?></td>
                      <td><?php echo htmlspecialchars($row["department"]) . htmlspecialchars($row["queue_number"]); ?></td>
                      <td><?php echo htmlspecialchars($row["qn"]); ?></td>
                      <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                      <td class="queue-status 
                          <?php echo htmlspecialchars($row["status"]) === 'รอรับยา' ? 'status-waiting' : 'status-calling'; ?>">
                        <?php echo htmlspecialchars($row["status"]); ?>
                      </td>
                      <td>
                        <div class="btn-group">
                            <!-- ปุ่มถูก -->
                            <button type="button" class="btn btn-success check-btn hidden"
                                data-department="<?php echo htmlspecialchars($row['department']); ?>"
                                data-queue_number="<?php echo htmlspecialchars($row['queue_number']); ?>">
                                <i class="fa-solid fa-check"></i>
                            </button>
                            <!-- ปุ่มผิด -->
                            <button type="button" class="btn btn-danger cross-btn hidden"
                                data-department="<?php echo htmlspecialchars($row['department']); ?>"
                                data-queue_number="<?php echo htmlspecialchars($row['queue_number']); ?>">
                                <i class="fa-solid fa-xmark"></i>
                            </button>

                            <!-- ปุ่มเรียกคิว -->
                            <button type="button" class="btn btn-info" id="call-queue-btn"
                                data-department="<?php echo htmlspecialchars($row['department']); ?>"
                                data-queue_number="<?php echo htmlspecialchars($row['queue_number']); ?>"
                                data-full_name="<?php echo htmlspecialchars($row['full_name']); ?>"
                                onclick="callQueue(this)"> <!-- เรียกใช้ฟังก์ชัน callQueue -->
                                <i class="fa-solid fa-bell"></i> เรียกคิว
                            </button>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-2">
          <div class="card">
              <div class="card-body">
                  <div id="channelbuttons" class="d-flex flex-wrap">
                      <button class="btn btn-primary channel-btn"  data-channel="7_1">ช่อง 7_1</button>
                      <button class="btn btn-primary channel-btn mt-2"  data-channel="7_2">ช่อง 7_2</button>
                      <button class="btn btn-primary channel-btn mt-2"  data-channel="7_3">ช่อง 7_3</button>
                      <button class="btn btn-primary channel-btn mt-2"  data-channel="7_4">ช่อง 7_4</button>
                      <button class="btn btn-primary channel-btn mt-2"  data-channel="7_5">ช่อง 7_5</button>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
