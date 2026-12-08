<?php
  session_start();
  require "include/condb.php";

  // ตรวจสอบว่า session username และ role มีค่าอยู่หรือไม่
  if (!isset($_SESSION['username']) || $_SESSION['role'] != 'หน้าห้องตรวจ' && $_SESSION['role'] != 'ผู้ดูแล') {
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

  // ดึงข้อมูลสำหรับตารางรอเรียก
  $sqlWaiting = "SELECT * FROM queue_system WHERE status = 'รอเรียก'";
  $resultWaiting = mysqli_query($conn, $sqlWaiting);

  // ดึงข้อมูลสำหรับตารางกำลังตรวจ
  $sqlArrived = "SELECT * FROM queue_system WHERE status = 'กำลังตรวจ'";
  $resultArrived = mysqli_query($conn, $sqlArrived);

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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="script_fr.js"></script>

  <title>QM for Room</title>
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
      background-color: #007bff;
      color: #ffffff;
    }
    .table td, .table th {
      text-align: center;
    }
    .table thead th {
      background-color: #343a40;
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
    .table th:nth-child(1), .table td:nth-child(1) { width: 5%; }
    .table th:nth-child(2), .table td:nth-child(2) { width: 8%; }
    .table th:nth-child(3), .table td:nth-child(3) { width: 8%; }
    .table th:nth-child(4), .table td:nth-child(4) { width: 8%; }
    .table th:nth-child(5), .table td:nth-child(5) { width: 8%; }
    .table th:nth-child(6), .table td:nth-child(6) { width: 8%; }
    .table th:nth-child(7), .table td:nth-child(7) { width: 20%; }
    .table th:nth-child(8), .table td:nth-child(8) { width: 15%; }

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
      color: green;
    }
    .status-calling {
      color: red;
    }
    .btn-group {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }
    .btn-check:checked + .btn-outline-primary,
    .btn-outline-primary.active {
      background-color: #007bff;
      color: #ffffff;
    }
    .hidden {
      display: none !important;
    }
    #roomButtons {
    display: flex;
    flex-wrap: wrap;
    gap: 20px; /* ช่องว่างระหว่างปุ่ม */
    justify-content: center; /* จัดกลางปุ่ม */
    margin-top: 30px; /* ช่องว่างด้านบน */
    }

    .room-btn {
        background-color: #ff6f61; /* สีพื้นหลังปุ่ม */
        color: #ffffff; /* สีตัวอักษร */
        border: none; /* ไม่มีเส้นขอบ */
        border-radius: 20px; /* มุมโค้งมนเพิ่มขึ้น */
        padding: 10px 30px ; /* ช่องว่างภายในปุ่มเพิ่มขึ้น */
        font-size: 16px; /* ขนาดตัวอักษรเพิ่มขึ้น */
        cursor: pointer; /* เปลี่ยนเป็นมือชี้เมื่อวางเมาส์ */
        transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s; /* เอฟเฟกต์การเปลี่ยนสีพื้นหลัง, การขยายขนาด และเงา */
        outline: none; /* ลบเส้นขอบเมื่อเลือกปุ่ม */
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); /* เงาปุ่มเพิ่มขึ้น */
    }

    .room-btn:hover {
        background-color: #ff3d34; /* สีพื้นหลังเมื่อวางเมาส์ */
        transform: scale(1.05); /* ขยายขนาดปุ่มเล็กน้อยเมื่อวางเมาส์ */
    }

    .room-btn:active {
        background-color: #e02a22; /* สีพื้นหลังเมื่อกดปุ่ม */
        transform: scale(0.95); /* ย่อขนาดปุ่มเล็กน้อยเมื่อกด */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* เงาปุ่มเมื่อกด */
    }
  </style>
</head>
<body>
<?php include "include/nav.php"; ?>
  <div class="container mt-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title text-center">Examination Room Queue Management</h5>
      </div>
      <div class="card-body">
        <form action="search.php" method="POST" class="mb-3">
          <div class="d-flex justify-content-between">
            <input class="form-control me-2" type="search" placeholder="กรอก QN ที่ต้องการค้นหา" name="sqn" required>
            <button class="btn btn-info" type="submit">ค้นหา</button>
          </div>
        </form>

        <div id="roomButtons" class="btn-group">
          <button class="room-btn" data-room="1">Room 1</button>
          <button class="room-btn" data-room="2">Room 2</button>
          <button class="room-btn" data-room="3">Room 3</button>
          <button class="room-btn" data-room="4">Room 4</button>
          <button class="room-btn" data-room="5">Room 5</button>
          <button class="room-btn" data-room="6">Room 6</button>
        </div>

        <div class="row mt-3">
          <div class="col-md-8">
            <div class="card mb-4">
              <div class="card-header">
                <h6 class="mb-0">Queues Waiting to be Called</h6>
              </div>
              <div class="card-body">
                <table class="table table-hover table-bordered" id="queueTableBody">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Urgency</th>
                      <th>Lab</th>
                      <th>Xray</th>
                      <th>เลขคิว</th>
                      <th>QN</th>
                      <th>ชื่อ-สกุล</th>
                      <th>สถานะ</th>
                    </tr>
                  </thead>
                  <tbody id="queueBodyRoom">
                    <?php foreach ($resultWaiting as $row) { ?>
                      <tr data-id="<?php echo htmlspecialchars($row['queue_id']); ?>">
                        <td><?php echo $num++;?></td>
                        <td><?php echo htmlspecialchars($row["urgency_level"]); ?></td>
                        <td><?php echo htmlspecialchars($row["lab"]); ?></td>
                        <td><?php echo htmlspecialchars($row["xray"]); ?></td>
                        <td><?php echo htmlspecialchars($row["department"]) . htmlspecialchars($row["queue_number"]); ?></td>
                        <td><?php echo htmlspecialchars($row["qn"]); ?></td>
                        <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                        <td class="queue-status status-waiting">
                          <?php echo htmlspecialchars($row["status"]); ?>
                          <div class="btn-group">
                            <button class="btn btn-success check-btn hidden">
                              <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-danger cross-btn hidden">
                              <i class="fas fa-times"></i>
                            </button>
                            <button class="btn btn-warning speaker-btn hidden">
                              <i class="fas fa-bullhorn"></i>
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

          <div class="col-md-4">
            <div class="card mb-4">
              <div class="card-header">
                <h6 class="mb-0">Queues That Have Arrived</h6>
              </div>
              <div class="card-body">
                <table class="table table-hover table-bordered" id="arrivedQueueTable">
                  <thead>
                    <tr>
                      <th>เลขคิว</th>
                      <th>ชื่อ-สกุล</th>
                      <th>สถานะ</th>
                    </tr>
                  </thead>
                  <tbody id="arrivedQueueBody">
                    <?php foreach ($resultArrived as $row) { ?>
                      <tr data-id="<?php echo htmlspecialchars($row['queue_id']); ?>">
                        <td><?php echo htmlspecialchars($row["department"]) . htmlspecialchars($row["queue_number"]); ?></td>
                        <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                        <td class="queue-status status-calling">
                          <?php echo htmlspecialchars($row["status"]); ?>
                        </td>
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
<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.min.js"></script>
</body>
</html>
