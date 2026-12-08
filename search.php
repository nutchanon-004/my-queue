<?php
  session_start();
  require "include/condb.php"; // เชื่อมต่อฐานข้อมูล

  $qn = $_POST['sqn'] ?? '';
  $searchQuery = $_POST['sqn'] ?? ''; // Get the search query

  // ใช้ Prepared Statements
  $sql = "SELECT * FROM patient_history WHERE qn LIKE ?";
  $stmt = $conn->prepare($sql);
  $searchTerm = "%$qn%";
  $stmt->bind_param("s", $searchTerm);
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
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=K2D:wght@400;700&display=swap">
  <title>Queue</title>
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Roboto', sans-serif;
    }
    .card {
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .table td, .table th {
      text-align: center;
    }
    .table thead th {
      background-color: #D6575E;
      color: #ffffff;
      font-family: 'K2D', sans-serif;
    }
    /* Styles for the table */
    .table {
      table-layout: fixed; /* ทำให้คอลัมมีขนาดที่คงที่ */
      width: 100%; /* ใช้ความกว้างทั้งหมด */
    }

    .table th, .table td {
      overflow: hidden; /* ซ่อนข้อความที่ยาวเกินไป */
      text-overflow: ellipsis; /* เพิ่ม ... สำหรับข้อความที่ยาวเกินไป */
      white-space: nowrap; /* ไม่ให้ข้อความแยกบรรทัด */
    }

    /* Styles for individual columns */
    .table th:nth-child(1), .table td:nth-child(1) { width: 5%; } /* เลือกคอลัมน์ลำดับ */
    .table th:nth-child(2), .table td:nth-child(2) { width: 10%; } /* เลือกคอลัมน์เลขคิว */
    .table th:nth-child(3), .table td:nth-child(3) { width: 5%; } /* เลือกคอลัมน์ QN */
    .table th:nth-child(4), .table td:nth-child(4) { width: 10%; } /* เลือกคอลัมน์ HN */
    .table th:nth-child(5), .table td:nth-child(5) { width: 15%; } /* เลือกคอลัมน์เลขประจำตัวประชาชน */
    .table th:nth-child(6), .table td:nth-child(6) { width: 20%; } /* เลือกคอลัมน์ชื่อ-สกุล */
    .table th:nth-child(7), .table td:nth-child(7) { width: 15%; } /* เลือกคอลัมน์สถานะ */
    .table th:nth-child(8), .table td:nth-child(8) { width: 20%; } /* เลือกคอลัมน์ Action */

    /* Style for form elements */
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
        <h5 class="card-title">Queue Management</h5>
      </div>
      <div class="card-body">
        <form action="search.php" method="POST">
          <div class="d-flex justify-content-center my-3">
            <input class="form-control me-2 h-50 w-50" type="search" placeholder="กรอกเลขคิวหรือQNที่ต้องการค้น" name="sqn" required>
            <button class="btn btn-info me-2 h-50" type="submit">ค้นหา</button>
            <a href="insert.php" class="btn btn-success me-2 h-50">Insert</a>
          </div>
        </form>
        <div class="d-flex justify-content-center my-3">
          <select class="form-select" id="deskDropdown" name="desk">
              <option value="" disabled selected>เลือกโต๊ะ</option>
              <option value="1">โต๊ะ 1</option>
              <option value="2">โต๊ะ 2</option>
              <option value="3">โต๊ะ 3</option>
              <option value="4">โต๊ะ 4</option>
              <option value="5">โต๊ะ 5</option>
              <option value="6">โต๊ะ 6</option>
          </select>
        </div>
        <?php if ($result->num_rows > 0) { ?>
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
          <tbody>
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
        <?php } else { ?>
          <div class="alert alert-warning" role="alert">
            ไม่พบข้อมูลที่ค้นหา
          </div>
        <?php } ?>
        <div id="queueDisplay" class="hidden"></div>
      </div>
    </div>
  </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
      console.log("Document is ready");

      // ฟังก์ชัน callQueue ที่รวมทุกอย่างเข้าด้วยกัน
      window.callQueue = function(button) {
          var desk = document.getElementById('deskDropdown').value;

          if (!desk) {
              alert('กรุณาเลือกโต๊ะก่อนเรียกคิว');
              return;
          }

          var department = button.getAttribute('data-department');
          var queueNumber = button.getAttribute('data-queue_number');
          var fullName = button.getAttribute('data-full_name');

          console.log('Department:', department);
          console.log('Queue Number:', queueNumber);
          console.log('Full Name:', fullName);
          console.log('Desk:', desk);

          if (!department || !queueNumber || !fullName) {
              console.error('Department, queueNumber, or fullName is not defined.');
              return;
          }

          console.log({ department: department, queueNumber: queueNumber, fullName: fullName, desk: desk });

          // ส่งคำขอ AJAX ไปที่ qscreen.php
          $.ajax({
              url: 'qscreen.php',
              type: 'POST',
              data: {
                  department: department,
                  queueNumber: queueNumber,
                  fullName: fullName,
                  desk: desk
              },
              success: function(response) {
                  console.log("Queue called successfully on qscreen:", response);

                  var row = button.closest('tr');
                  var statusCell = row.querySelector('.queue-status');
                  statusCell.innerText = 'กำลังตรวจโต๊ะ ' + desk;
                  statusCell.classList.remove('status-waiting');
                  statusCell.classList.add('status-calling');

                  // Show the check and cross buttons
                  $(row).find('.check-btn, .cross-btn').removeClass('hidden');
              },
              error: function(xhr, status, error) {
                  console.error("Error calling queue on qscreen:", error);
                  alert("Error calling queue on qscreen.");
              }
          });

          // ส่งคำขอ AJAX ไปที่ update_queue.php
          $.ajax({
              url: 'update_queue.php',
              type: 'POST',
              data: {
                  department: department,
                  queueNumber: queueNumber,
                  fullName: fullName,
                  desk: desk
              },
              success: function(response) {
                  console.log("Queue called successfully:", response);
              },
              error: function(xhr, status, error) {
                  console.error("Error calling queue:", error);
                  alert("Error calling queue.");
              }
          });
      };

      window.handleCheck = function(button) {
          var row = button.closest('tr');
          var department = button.getAttribute('data-department');
          var queueNumber = button.getAttribute('data-queue_number');

          $.ajax({
              url: 'update_status.php',
              type: 'POST',
              data: {
                  department: department,
                  queueNumber: queueNumber,
                  status: 'เสร็จสิ้น'
              },
              success: function(response) {
                  console.log("Status updated successfully:", response);

                  var statusCell = row.querySelector('.queue-status');
                  statusCell.innerText = 'เสร็จสิ้น';
                  statusCell.classList.remove('status-calling');
                  statusCell.classList.add('status-done');

                  // Hide check and cross buttons
                  $(row).find('.check-btn, .cross-btn').addClass('hidden');

                  // Remove the row from the table
                  row.remove();
              },
              error: function(xhr, status, error) {
                  console.error("Error updating status:", error);
                  alert("Error updating status.");
              }
          });
      };

      window.handleCross = function(button) {
          var row = button.closest('tr');
          var department = button.getAttribute('data-department');
          var queueNumber = button.getAttribute('data-queue_number');
          
          $.ajax({
              url: 'update_status.php',
              type: 'POST',
              data: {
                  department: department,
                  queueNumber: queueNumber,
                  status: 'รอเรียก',
                  desk: '0'
              },
              success: function(response) {
                  console.log("Status updated successfully:", response);
          
                  var statusCell = row.querySelector('.queue-status');
                  statusCell.innerText = 'รอเรียก';
                  statusCell.classList.remove('status-calling');
                  statusCell.classList.add('status-waiting');
          
                  // Hide check and cross buttons
                  $(row).find('.check-btn, .cross-btn').addClass('hidden');
          
                  // Move the row to the bottom of the tbody
                  var tbody = document.querySelector('#queueBody');
                  if (tbody) {
                      tbody.appendChild(row); // Move the row to the end of tbody
                      console.log("Row moved to the end of the table body.");
                  } else {
                      console.error("Error: Table body (tbody) not found.");
                  }
              },
              error: function(xhr, status, error) {
                  console.error("Error updating status:", error);
                  alert("Error updating status.");
              }
          });
      };    
      
      // Bind callQueue to call-queue-btn click event
      $('.call-queue-btn').on('click', function() {
          callQueue(this);
      });

      // Bind handleCheck and handleCross to their respective buttons
      $(document).on('click', '.check-btn', function() {
          handleCheck(this);
      });

      $(document).on('click', '.cross-btn', function() {
          handleCross(this);
      });
  });
</script>
</body>
</html>


