<?php
session_start();
require 'include/condb.php';

// ตรวจสอบว่า session username และ role มีค่าอยู่หรือไม่
if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'จุดซักประวัติ' && $_SESSION['role'] != 'ผู้ดูแล')) {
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

// ตรวจสอบว่าได้เลือกโต๊ะหรือยัง
$deskNumber = isset($_GET['desk']) ? intval($_GET['desk']) : 0;

// สำหรับผู้ดูแลระบบไม่ต้องเลือกโต๊ะ
if ($deskNumber == 0 && $_SESSION['role'] == 'จุดซักประวัติ') {
    echo "
    <script>
      alert('กรุณาเลือกโต๊ะก่อน');
      window.location.href = 'select_desk.php'; // ส่งผู้ใช้ไปเลือกโต๊ะ
    </script>";
    exit();
}

// กำหนดค่าเริ่มต้นให้กับ query
$query = "SELECT * FROM patient_history WHERE status = 'รอเรียก'";

// เพิ่มเงื่อนไขตามหมายเลขโต๊ะ หากผู้ใช้ไม่ใช่ผู้ดูแลระบบ
if ($_SESSION['role'] == 'จุดซักประวัติ') {
    if ($deskNumber >= 1 && $deskNumber <= 3) {
        // โต๊ะ 1-3 แสดงเฉพาะแผนก A
        $query .= " AND department = 'A'";
    } elseif ($deskNumber >= 4 && $deskNumber <= 5) {
        // โต๊ะ 4-5 แสดงแผนก AA หรือ AS
        $query .= " AND (department = 'AA' OR department = 'AS')";
    } elseif ($deskNumber == 6) {
        // โต๊ะ 6 แสดงทุกแผนกยกเว้นแผนก A
        $query .= " AND department != 'A'";
    }
}

// ดึงข้อมูลจากฐานข้อมูลตาม query ที่สร้างขึ้น
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

$patients = [];
while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}

$num = 1;
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=K2D:wght@400;700&display=swap">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="script.js"></script>


  <title>QM for History</title>
  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Roboto', sans-serif;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
    }
    .card-header {
      background-color: #007bff;
      color: #ffffff;
    }
    .table td, .table th {
      text-align: center;
      vertical-align: middle;
    }
    .table thead th {
      background-color: #B71C1C;
      color: #ffffff;
      font-family: 'K2D', sans-serif;
      border-top: none;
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
    .table th:nth-child(2), .table td:nth-child(2) { width: 5%; }
    .table th:nth-child(3), .table td:nth-child(3) { width: 5%; }
    .table th:nth-child(4), .table td:nth-child(4) { width: 8%; }
    .table th:nth-child(5), .table td:nth-child(5) { width: 10%; }
    .table th:nth-child(6), .table td:nth-child(6) { width: 20%; }
    .table th:nth-child(7), .table td:nth-child(7) { width: 10%; }
    .table th:nth-child(8), .table td:nth-child(8) { width: 15%; }
    .form-control {
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .form-select {
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .btn {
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
    .form-control {
      margin-bottom: 10px;
    }
    .btn {
      margin-right: 10px;
    }
    .btn:hover {
      opacity: 0.9;
    }
    .hidden {
      display: none;
    }
    .queue-status {
      position: relative;
    }
    .queue-status .check-btn,
    .queue-status .cross-btn {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: none;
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
  </style>
</head>
<body>
<?php include "include/nav.php"; ?>
  <div class="container mt-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title text-center">Queue Management</h5>
      </div>
      <div class="card-body">
        <form action="search.php" method="POST" class="mb-3">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
          <div class="d-flex justify-content-between">
            <input class="form-control me-2" type="search" placeholder="กรอก QN ที่ต้องการค้นหา" name="sqn" required>
            <button class="btn btn-info me-2 h-50" type="submit">ค้นหา</button>
            <a href="insert.php" class="btn btn-success me-2 h-50">Insert</a>
          </div>
          <?php if ($_SESSION['role'] == 'ผู้ดูแล') : ?>
            <div class="mt-3">
              <select class="form-select" name="deskdeskNumber" id="specificDeskDropdown" required>
                  <option value="">เลือกโต๊ะ</option>
                  <option value="1">โต๊ะ 1</option>
                  <option value="2">โต๊ะ 2</option>
                  <option value="3">โต๊ะ 3</option>
                  <option value="4">โต๊ะ 4</option>
                  <option value="5">โต๊ะ 5</option>
                  <option value="6">โต๊ะ 6</option>
              </select>
          </div>
          <?php endif; ?>
        </form>
        <table class="table table-bordered table-hover" id="queueTableBody">
          <thead class="table-dark">
            <tr>
              <th>ลำดับ</th>
              <th>เลขคิว</th>
              <th>QN</th>
              <th>HN</th>
              <th>เลขประจำตัวประชาชน</th>
              <th>ชื่อ-สกุล</th>
              <th>สถานะ</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="queueBody">
            <?php foreach ($result as $row) { ?>
            <tr>
              <td><?php echo htmlspecialchars($num++); ?></td>
              <td><?php echo htmlspecialchars($row["department"] . $row["queue_number"]); ?></td>
              <td><?php echo htmlspecialchars($row["qn"]); ?></td>
              <td><?php echo htmlspecialchars($row["hn"]); ?></td>
              <td><?php echo htmlspecialchars($row["id_card"]); ?></td>
              <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
              <td class="queue-status <?php echo ($row["status"] == "กำลังตรวจ") ? 'status-calling' : 'status-waiting'; ?>">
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
                    <button type="button" class="btn btn-primary call-queue-btn"
                        data-department="<?php echo htmlspecialchars($row['department']); ?>"
                        data-queue_number="<?php echo htmlspecialchars($row['queue_number']); ?>"
                        data-qn="<?php echo htmlspecialchars($row['qn']); ?>"
                        data-hn="<?php echo htmlspecialchars($row['hn']); ?>"
                        data-id_card="<?php echo htmlspecialchars($row['id_card']); ?>"
                        data-full_name="<?php echo htmlspecialchars($row['full_name']); ?>">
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
<!-- <script>
$(document).ready(function() {
    let lastSyncTime = '';
    let existingData = {};

    function fetchNewData() {
        $.ajax({
            url: 'fetch_new_data.php',
            method: 'POST',
            data: { lastSyncTime: lastSyncTime },
            dataType: 'json',
            success: function(response) {
                console.log("Received response:", response);
                if (response && response.newData && response.newData.length > 0) {
                    console.log("New data received:", response.newData);
                    updateExistingData(response.newData); // Ensure to call this to update existing data
                    updateQueueTable(response.newData); // Ensure to call this to update the table
                    lastSyncTime = response.lastSyncTime; // Update lastSyncTime
                } else {
                    console.log("No new data received.");
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", status, error);
            }
        });
    }

    function updateExistingData(newData) {
        newData.forEach(function(data) {
            const key = `${data.department}-${data.queue_number}`;
            console.log("Updating existingData with key:", key);
            existingData[key] = true; // Update existingData with new data
        });
        console.log("Updated existingData:", existingData);
    }

    function updateQueueTable(newData) {
        newData.forEach(function(data) {
            const key = `${data.department}-${data.queue_number}`;
            console.log("Processing key:", key);

            // Check if the data is new and not already in the table
            let rowIndex = -1;
            $('#queueBody tr').each(function(index, row) {
                if ($(row).find('td:eq(1)').text() === `${data.department}${data.queue_number}`) {
                    rowIndex = index;
                    return false; // Exit loop
                }
            });

            if (rowIndex >= 0) {
                // Update existing row
                console.log("Updating existing row for key:", key);
                let row = $('#queueBody tr').eq(rowIndex);
                row.find('td:eq(2)').text(data.qn);
                row.find('td:eq(3)').text(data.hn);
                row.find('td:eq(4)').text(data.id_card);
                row.find('td:eq(5)').text(data.full_name);
                row.find('td:eq(6)').text(data.status);

                let statusClass = data.status === "กำลังตรวจ" ? 'status-calling' : 'status-waiting';
                row.find('.queue-status').attr('class', `queue-status ${statusClass}`).text(data.status);

                console.log("Updated existing row HTML:", row.html());
            } else {
                // Add new row
                console.log("Adding new row for key:", key);

                let statusClass = data.status === "กำลังตรวจ" ? 'status-calling' : 'status-waiting';
                let newRow = `
                    <tr>
                        <td>${$('#queueBody tr').length + 1}</td>
                        <td>${data.department}${data.queue_number}</td>
                        <td>${data.qn}</td>
                        <td>${data.hn}</td>
                        <td>${data.id_card}</td>
                        <td>${data.full_name}</td>
                        <td class="queue-status ${statusClass}">${data.status}</td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-success check-btn hidden"
                                    data-department="${data.department}"
                                    data-queue_number="${data.queue_number}">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                                <button type="button" class="btn btn-danger cross-btn hidden"
                                    data-department="${data.department}"
                                    data-queue_number="${data.queue_number}">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                                <button type="button" class="btn btn-primary call-queue-btn"
                                    data-department="${data.department}"
                                    data-queue_number="${data.queue_number}"
                                    data-qn="${data.qn}"
                                    data-hn="${data.hn}"
                                    data-id_card="${data.id_card}"
                                    data-full_name="${data.full_name}">
                                    เรียกคิว
                                </button>
                            </div>
                        </td>
                    </tr>`;

                console.log("Generated new row HTML:", newRow);
                $('#queueBody').append(newRow);
                console.log("HTML after appending new row:", $('#queueBody').html());
                existingData[key] = true; // Mark as existing data
            }
        });
    }

    setInterval(fetchNewData, 6000);
});
</script> -->
<div id="queueDisplay"></div>
</body>
</html>
