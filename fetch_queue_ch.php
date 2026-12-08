<?php
session_start();
require "include/condb.php";

// ตรวจสอบว่าเซสชันมีข้อมูลที่คาดหวังอยู่หรือไม่
if (!isset($_SESSION['queue_channel']) || !is_array($_SESSION['queue_channel'])) {
  $_SESSION['queue_channel'] = [];
}

// Create an array of channels
$channels = ['7_1', '7_2', '7_3', '7_4', '7_5'];

// Create a variable to hold the HTML output
$output = '';

// Generate HTML for each channel
foreach ($channels as $channelNumber) {
    // Get queue data from session
    $queue = isset($_SESSION['queue_channel'][$channelNumber]) ? $_SESSION['queue_channel'][$channelNumber] : ['queueNumber' => '', 'fullName' => '', 'department' => ''];

    // Build the row HTML
    $department = htmlspecialchars($queue['department']);
    $queueNumber = htmlspecialchars($queue['queueNumber']);
    $fullName = htmlspecialchars($queue['fullName']);
    $output .= "<tr>
                <td>" . htmlspecialchars($channelNumber) . "</td>
                <td>" . $department . ' ' . $queueNumber . "</td>
                <td>" . $fullName . "</td>
              </tr>";
}

// Output the HTML
echo $output;
?>
