<?php
    session_start();
    require "include/condb.php";

    // Initialize variables
    $department = isset($_POST['department']) ? htmlspecialchars($_POST['department']) : '';
    $queueNumber = isset($_POST['queueNumber']) ? htmlspecialchars($_POST['queueNumber']) : '';
    $fullName = isset($_POST['fullName']) ? htmlspecialchars($_POST['fullName']) : '';
    $desk = isset($_POST['desk']) ? htmlspecialchars($_POST['desk']) : '';

    // Create an array of desks
    $desks = [1, 2, 3, 4, 5, 6];

    // Initialize the queue data in session if not set
    if (!isset($_SESSION['queue_data'])) {
        $_SESSION['queue_data'] = array_fill(1, 6, ['queueNumber' => '', 'fullName' => '', 'department' => '']);
    }

    // Update session data if there is new input
    if ($queueNumber && $fullName && $desk) {
        $_SESSION['queue_data'][$desk] = ['queueNumber' => $queueNumber, 'fullName' => $fullName, 'department' => $department];
        $sql = "UPDATE patient_history SET status='กำลังตรวจ', history_table='$desk' WHERE department='$department' AND queue_number='$queueNumber' AND full_name='$fullName'";
        if (!mysqli_query($conn, $sql)) {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=K2D:wght@400;700&display=swap">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Montserrat', sans-serif;
        }
        h1 {
            font-size: 2.5em;
            text-align: center;
            color: #2F4F4F;
        }
        .card {
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            height: calc(100vh - 100px); /* Adjust based on header/footer size */
            overflow: auto;
        }
        .table {
            width: 100%;
            margin: 0;
            height: calc(80vh - 50px); /* Adjust based on header/footer size */
            overflow: auto;
        }
        .table td, .table th {
            text-align: center;
            font-size: 2rem; /* Adjust font size for table headers */
        }
        .table thead th {
            background-color: #825E94;
            color: #ffffff;
            font-family: 'K2D', sans-serif;
            font-size: 2.5rem; /* Adjust font size for table headers */
        }
        .form-control {
            margin-bottom: 10px;
        }
        .container-fluid {
            padding: 0 15px;
        }
        .card-body {
            padding: 1.5rem;
        }
    </style>
    <title>QS for History</title>
</head>
<body>
    <div class="container">
        <div class="card mt-5">
            <div class="card-body">
                <h1 class="card-title">Queue Details</h1>
                <table class="table table-bordered" id="queueDisplay">
                    <thead>
                        <tr>
                            <th>โต๊ะ</th>
                            <th>เลขคิว</th>
                            <th>ชื่อ-สกุล</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($desks as $deskNumber) {
                            // Check if session data exists for the given desk number
                            $queue = isset($_SESSION['queue_data'][$deskNumber]) ? $_SESSION['queue_data'][$deskNumber] : ['queueNumber' => '', 'fullName' => '', 'department' => ''];

                            // Check if each key exists in the array
                            $department = isset($queue['department']) ? htmlspecialchars($queue['department']) : '';
                            $queueNumber = isset($queue['queueNumber']) ? htmlspecialchars($queue['queueNumber']) : '';
                            $fullName = isset($queue['fullName']) ? htmlspecialchars($queue['fullName']) : '';

                            echo "<tr>
                                    <td>" . htmlspecialchars($deskNumber) . "</td>
                                    <td>" . $department . ' ' . $queueNumber . "</td>
                                    <td>" . $fullName . "</td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function fetchQueueData() {
                $.ajax({
                    url: 'fetch_queue.php',
                    method: 'GET',
                    success: function(data) {
                        $('#queueDisplay tbody').html(data);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching queue data:", error);
                    }
                });
            }

            // Fetch data every 2 seconds
            setInterval(fetchQueueData, 2000);

            // Initial fetch
            fetchQueueData();
        });
    </script>
</body>
</html>
