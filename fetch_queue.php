<?php
  session_start();
  require 'include/condb.php';

  // ตรวจสอบว่าเซสชันมีข้อมูลที่คาดหวังอยู่หรือไม่
  if (!isset($_SESSION['queue_data']) || !is_array($_SESSION['queue_data'])) {
      $_SESSION['queue_data'] = [];
  }

  // สร้างอาร์เรย์ของโต๊ะ
  $desks = [1, 2, 3, 4, 5, 6];
  $output = '';

  // ลูปผ่านโต๊ะและสร้างแถวตาราง
  foreach ($desks as $deskNumber) {
      // ตรวจสอบข้อมูลคิวจากเซสชัน
      $queue = isset($_SESSION['queue_data'][$deskNumber]) ? $_SESSION['queue_data'][$deskNumber] : ['department' => '', 'queueNumber' => '', 'fullName' => ''];
      $department = isset($queue['department']) ? htmlspecialchars($queue['department'], ENT_QUOTES, 'UTF-8') : '';
      $queueNumber = isset($queue['queueNumber']) ? htmlspecialchars($queue['queueNumber'], ENT_QUOTES, 'UTF-8') : '';
      $fullName = isset($queue['fullName']) ? htmlspecialchars($queue['fullName'], ENT_QUOTES, 'UTF-8') : '';
      
      // สร้างแถวตาราง
      $output .= "<tr>
                    <td>" . htmlspecialchars($deskNumber, ENT_QUOTES, 'UTF-8') . "</td>
                    <td>" . $department . ' ' . $queueNumber . "</td>
                    <td>" . $fullName . "</td>
                  </tr>";
  }

  echo $output;
?>
