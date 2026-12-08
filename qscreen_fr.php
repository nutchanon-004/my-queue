<?php
session_start();
require "include/condb.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากการร้องขอ
    $queueId = $_POST['queue_id'];
    $roomId = $_POST['room_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE queue_system SET status = ?, examination_room = ? WHERE queue_id = ?");
    $stmt->bind_param("sii", $status, $roomId, $queueId);

    if ($stmt->execute()) {
        echo "Update successful";
    } else {
        echo "Update failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QS for Room</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: "Montserrat", sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        h1 {
            font-size: 3em;
            text-align: center;
            margin-top: 20px;
            color: #4CAF50;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            height: calc(90vh - 100px); /* Adjust based on header/footer size */
            overflow: auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-size: 2.5em;
        }
        td {
            font-size: 2em;
        }
        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tbody tr:hover {
            background-color: #ddd;
        }
        .status-calling {
            color: orange;
        }
        .status-finished {
            color: green;
        }
        .status-missed {
            color: red;
        }
        .queue-item {
            background-color: #9b59b6;
            color: white;
            border-radius: 5px;
            padding: 4px 10px;
            margin: 5px; /* Space between items */
            font-size: 1em;
            display: inline-block;
            white-space: nowrap; /* Prevent line breaks */
        }
    </style>
</head>
<body>
    <h1>Queue System Monitor</h1>
    <table id="monitorTable">
        <thead>
            <tr>
                <th>Room</th>
                <th>Examination Room Waiting Line</th>
            </tr>
        </thead>
        <tbody id="monitorTableBody">
            <?php
                require "include/condb.php";

                // Create an array of rooms
                $rooms = [1, 2, 3, 4, 5, 6];
                $data = [];

                // Fetch updated queue information
                $result = $conn->query("SELECT queue_number, full_name, department, status, examination_room FROM queue_system");

                // Fill data array with fetched results
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $room = $row['examination_room'];
                        if (!isset($data[$room])) {
                            $data[$room] = [];
                        }
                        // Combine the queue number with department and full name
                        $data[$room][] = htmlspecialchars($row['department']) . ' ' . htmlspecialchars($row['queue_number']);
                    }
                }

                // Generate the table rows
                foreach ($rooms as $room) {
                    echo "<tr>";
                    echo "<td>{$room}</td>";
                    echo "<td>";
                    if (isset($data[$room])) {
                        foreach ($data[$room] as $item) {
                            echo "<div class='queue-item'>{$item}</div>"; // Display each queue entry
                        }
                    } else {
                        echo " "; // Display a message if no data is available for the room
                    }
                    echo "</td>";
                    echo "</tr>";
                }

                $conn->close();
            ?>
        </tbody>
    </table>
    <script>
    function fetchQueueData() {
        $.ajax({
            url: 'fetch_room.php', 
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                updateTable(data);
            },
            error: function() {
                console.error("Failed to fetch data.");
            }
        });
    }

    function updateTable(data) {
        const tableBody = $('#monitorTableBody');
        tableBody.empty();  // Clear the table before updating

        const rooms = [1, 2, 3, 4, 5, 6];

        rooms.forEach(function(room) {
            const row = $('<tr></tr>');
            const roomCell = $('<td></td>').text(room);
            const queueCell = $('<td></td>');

            if (data[room]) {
                data[room].forEach(function(item) {
                    const queueItem = $('<div></div>').addClass('queue-item').text(item);
                    queueCell.append(queueItem);
                });
            } else {
                queueCell.text(' ');
            }

            row.append(roomCell).append(queueCell);
            tableBody.append(row);
        });
    }

    // Fetch new data every 2 seconds
    setInterval(fetchQueueData, 2000);

    // Initial data fetch
    $(document).ready(function() {
        fetchQueueData();
    });
</script>

</body>
</html>
