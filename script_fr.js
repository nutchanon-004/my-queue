$(document).ready(function() {
    console.log("Document is ready");

    var latestRoom = '';
    var selectedRow = null;

    $('#queueTableBody').on('click', 'tr', function() {
        var $row = $(this);

        $('#queueTableBody').find('tr').each(function() {
            var $currentRow = $(this);
            if ($currentRow.is($row)) {
                $currentRow.find('td:last').html(`
                    <button class="btn-accept">✔️</button>
                    <button class="btn-decline">❌</button>
                    <button class="btn-sound">🔊</button> <!-- เพิ่มปุ่มลำโพง -->
                `);
            } else {
                $currentRow.find('td:last').empty();
                $currentRow.find('.queue-status').text('รอเรียก');
            }
        });

        selectedRow = $row;
    });

    $('#roomButtons').on('click', '.room-btn', function() {
        latestRoom = $(this).data('room');
        console.log("Room changed to: " + latestRoom);

        if (latestRoom && selectedRow) {
            var queueId = selectedRow.data('id');
            $.ajax({
                url: 'qscreen_fr.php',
                method: 'POST',
                data: { queue_id: queueId, room_id: latestRoom, status: 'กำลังตรวจ' },
                success: function(response) {
                    console.log("Room changed successfully");
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("Error: " + textStatus + " - " + errorThrown);
                }
            });
        }
    });

    $('#queueTableBody').on('click', '.btn-accept', function() {
        if (!latestRoom) {
            alert('กรุณาเลือกห้องก่อนยืนยัน');
            return;
        }

        if (!selectedRow) {
            alert('กรุณาเลือกแถวก่อน');
            return;
        }

        var $row = selectedRow;
        var queueId = $row.data('id');
        var queueNumber = $row.find('td:nth-child(5)').text();
        var fullName = $row.find('td:nth-child(7)').text();

        var newRow = '<tr>' +
                      '<td>' + queueNumber + '</td>' +
                      '<td>' + fullName + '</td>' +
                      '<td class="queue-status status-calling">กำลังตรวจ</td>' +
                     '</tr>';

        $('#arrivedQueueBody').append(newRow);

        $row.remove();

        selectedRow = null;
        latestRoom = '';
    });

    $('#queueTableBody').on('click', '.btn-decline', function() {
        var $row = $(this).closest('tr');
        var queueId = $row.data('id');
        var num = $row.find('td:nth-child(1)').text();
        var urgency = $row.find('td:nth-child(2)').text();
        var lab = $row.find('td:nth-child(3)').text();
        var xray = $row.find('td:nth-child(4)').text();
        var queueNumber = $row.find('td:nth-child(5)').text();
        var qn = $row.find('td:nth-child(6)').text();
        var fullName = $row.find('td:nth-child(7)').text();

        console.log("Decline button clicked");

    var $row = $(this).closest('tr');
    var queueId = $row.data('id');
    var roomId = '0';
    var status = 'รอเรียก';

    console.log("Sending data: ", { queue_id: queueId, room_id: roomId, status: status });

        $.ajax({
            url: 'update_status_fr.php',
            method: 'POST',
            data: { queue_id: queueId, room_id: '', status: 'รอเรียก' },
            success: function(response) {
                console.log("Update successful");

                var newRow = '<tr data-id="' + queueId + '">' +
                              '<td>' + num + '</td>' +
                              '<td>' + urgency + '</td>' +
                              '<td>' + lab + '</td>' +
                              '<td>' + xray + '</td>' +
                              '<td>' + queueNumber + '</td>' +
                              '<td>' + qn + '</td>' +
                              '<td>' + fullName + '</td>' +
                              '<td class="queue-status status-waiting">รอเรียก</td>' +
                             '</tr>';

                $row.remove();

                $('#queueTableBody').append(newRow);

                selectedRow = null;
                latestRoom = '';
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error: " + textStatus + " - " + errorThrown);
            }
        });
    });

});


// ตารางarrivedQueueTable
$(document).ready(function() {
    var selectedRow = null;
    var previousStatus = '';
    var selectedRoom = ''; // ตัวแปรเก็บข้อมูลโต๊ะ

    // เมื่อคลิกที่แถวในตาราง
    $('#arrivedQueueTable').on('click', 'tr', function() {
        var $row = $(this);

        // เก็บสถานะก่อนหน้า
        previousStatus = $row.find('.queue-status').text().trim();
        console.log("Previous Status: " + previousStatus);

        // ปรับปรุงแถวที่เลือก
        $('#arrivedQueueTable').find('tr').each(function() {
            var $currentRow = $(this);
            if ($currentRow.is($row)) {
                $currentRow.find('td:last').html(`
                    <button class="btn-accept">✔️</button>
                    <button class="btn-decline">❌</button>
                `);
            } else {
                $currentRow.find('td:last').empty();
                if (previousStatus !== 'กำลังตรวจ') {
                    $currentRow.find('.queue-status').text('กำลังตรวจ');
                }
            }
        });

        selectedRow = $row;
        console.log("Selected Row: ", selectedRow);
    });

   // เมื่อคลิกปุ่ม "✔️" (ถูก) ใน arrivedQueueTable
$('#arrivedQueueTable').on('click', '.btn-accept', function() {
    if (!selectedRow) {
        alert('กรุณาเลือกแถวก่อน');
        return;
    }

    var $row = selectedRow;
    var queueId = $row.data('id');

    $.ajax({
        url: 'update_status_fr.php',
        method: 'POST',
        data: { 
            queue_id: queueId, 
            status: 'เสร็จสิ้น'
            // ไม่ส่ง room_id
        },
        success: function(response) {
            console.log("Update successful");

            // อัปเดตแถวให้เป็น "เสร็จสิ้น"
            $row.find('.queue-status').text('เสร็จสิ้น');

            // ลบแถวออกจากตาราง
            $row.remove();
            selectedRow = null;
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("Error: " + textStatus + " - " + errorThrown);
        }
    });
});

// เมื่อคลิกปุ่ม "❌" (ผิด)
$('#arrivedQueueTable').on('click', '.btn-decline', function() {
    var $clickedRow = $(this).closest('tr');  // แถวที่คลิกปุ่ม "❌"

    // ตรวจสอบว่ามีการเลือกแถวและแถวที่คลิกคือแถวที่ถูกเลือกหรือไม่
    if (!selectedRow || $clickedRow[0] !== selectedRow[0]) {
        alert('กรุณาเลือกแถวที่ถูกต้อง');
        return;
    }

    var queueId = $clickedRow.data('id');

    $.ajax({
        url: 'update_status_fr.php',
        method: 'POST',
        data: { 
            queue_id: queueId, 
            status: 'กำลังตรวจ'
        },
        success: function(response) {
            console.log("Update successful:", response);

            // อัปเดตสถานะแถวเป็น "กำลังตรวจ"
            $clickedRow.find('.queue-status').text('กำลังตรวจ');

            // ลบปุ่มการดำเนินการเฉพาะในแถวที่คลิก
            $clickedRow.find('.btn-decline').remove();
            $clickedRow.find('.btn-accept').remove();

            // ยกเลิกการเลือกแถว
            selectedRow = null;
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("Error: " + textStatus + " - " + errorThrown);
        }
    });
});

});

// เพิ่มข้อมูลใหม่
$(document).ready(function() {
    let lastSyncTime = '';
    let existingData = {};
    let selectedRowId = null; // เก็บ ID ของแถวที่ถูกเลือก
    let iconTimeout; // ตัวแปรสำหรับ setTimeout

    $('#queueTableBody').on('click', 'tr', function() {
        var $row = $(this);
        selectedRowId = $row.data('id'); // เก็บ ID ของแถวที่ถูกเลือก

        // แสดงไอคอนเฉพาะแถวที่ถูกเลือก
        $('#queueTableBody').find('tr').each(function() {
            var $currentRow = $(this);
            if ($currentRow.data('id') === selectedRowId) {
                $currentRow.find('td:last').html(`
                    <button class="btn-accept">✔️</button>
                    <button class="btn-decline">❌</button>
                    <button class="btn-sound">🔊</button>
                `);
            } else {
                $currentRow.find('td:last').empty();
                $currentRow.find('.queue-status').text('รอเรียก');
            }
        });

        // ล้าง setTimeout เดิมถ้ามี
        if (iconTimeout) {
            clearTimeout(iconTimeout);
        }

        // ตั้งค่า setTimeout ใหม่เพื่อให้ไอคอนยังคงอยู่หลังจาก 10 วินาที
        iconTimeout = setTimeout(function() {
            // ตรวจสอบว่ามีแถวที่ถูกเลือกและไม่มีกิจกรรมใด ๆ
            if (selectedRowId) {
                // แสดงไอคอนต่อไป ไม่ทำอะไรเพิ่มเติม
            }
        }, 10000); // 10 วินาที
    });

    function fetchNewDataFr() {
        $.ajax({
            url: 'fetch_data_fr.php',
            method: 'POST',
            data: { lastSyncTime: lastSyncTime },
            dataType: 'json',
            success: function(response) {
                if (response && response.newData && response.newData.length > 0) {
                    updateExistingData(response.newData);
                    updateQueueTable(response.newData);
                    lastSyncTime = response.lastSyncTime; // Update lastSyncTime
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
            existingData[key] = true;
        });
    }

    function updateQueueTable(newData) {
        newData.forEach(function(data) {
            const key = `${data.department}-${data.queue_number}`;

            // ค้นหาแถวที่มีอยู่ในตาราง
            let rowIndex = -1;
            $('#queueTableBody tr').each(function(index, row) {
                if ($(row).find('td:eq(4)').text() === `${data.department}${data.queue_number}`) {
                    rowIndex = index;
                    return false; // ออกจาก loop
                }
            });

            if (rowIndex >= 0) {
                // อัปเดตแถวที่มีอยู่แล้ว
                let row = $('#queueTableBody tr').eq(rowIndex);
                if (selectedRowId && row.data('id') === selectedRowId) {
                    // ถ้าเป็นแถวที่ถูกเลือก ให้คงสถานะปุ่มเอาไว้
                    row.find('.queue-status').text(data.status);
                } else {
                    row.find('td:eq(1)').text(data.urgency_level || '');
                    row.find('td:eq(2)').text(data.lab || '');
                    row.find('td:eq(3)').text(data.xray || '');
                    row.find('td:eq(4)').text(`${data.department}${data.queue_number}`);
                    row.find('td:eq(5)').text(data.qn || '');
                    row.find('td:eq(6)').text(data.full_name || '');
                    let statusClass = data.status === "กำลังตรวจ" ? 'status-calling' : 'status-waiting';
                    row.find('.queue-status').attr('class', `queue-status ${statusClass}`).text(data.status);
                    row.find('td:last').empty();
                }
            } else {
                // เพิ่มแถวใหม่
                let statusClass = data.status === "กำลังตรวจ" ? 'status-calling' : 'status-waiting';
                let newRow = `
                    <tr data-id="${data.queue_id}">
                        <td>${$('#queueTableBody tr').length + 1}</td>
                        <td>${data.urgency_level || ''}</td>
                        <td>${data.lab || ''}</td>
                        <td>${data.xray || ''}</td>
                        <td>${data.department}${data.queue_number}</td>
                        <td>${data.qn || ''}</td>
                        <td>${data.full_name || ''}</td>
                        <td class="queue-status ${statusClass}">${data.status}</td>
                        <td></td>
                    </tr>`;
                $('#queueTableBody').append(newRow);
                existingData[key] = true; // เก็บข้อมูลใหม่เป็นที่มีอยู่
            }
        });
    }

    setInterval(fetchNewDataFr, 10000);
});





