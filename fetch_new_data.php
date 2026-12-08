<?php
require 'include/condb.php';

// fetch_new_data.php
header('Content-Type: application/json');

$lastSyncTime = isset($_POST['lastSyncTime']) ? $_POST['lastSyncTime'] : null; 
$deskNumber = isset($_POST['deskNumber']) ? intval($_POST['deskNumber']) : 0; 

$newData = [];

// Prepare the SQL query based on desk number
if ($deskNumber >= 1 && $deskNumber <= 3) {
    $departmentCondition = "department = 'A'";
} elseif ($deskNumber >= 4 && $deskNumber <= 5) {
    $departmentCondition = "(department = 'AA' OR department = 'AS')";
} elseif ($deskNumber == 6) {
    $departmentCondition = "department != 'A'";
} else {
    // If the desk number is invalid, return an empty response
    echo json_encode(['newData' => []]);
    exit;
}

// SQL query to fetch new data
$query = "SELECT * FROM your_queue_table WHERE last_updated > '$lastSyncTime' AND $departmentCondition ORDER BY last_updated DESC";

$result = $conn->query($query);

$newData = [];
while ($row = $result->fetch_assoc()) {
    $newData[] = $row;
}

// Send response back to the client
$response = [
    'newData' => $newData,
    'lastSyncTime' => date('Y-m-d H:i:s') // Update last sync time
];

echo json_encode($response);
?>