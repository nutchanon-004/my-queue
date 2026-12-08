$(document).ready(function() {
    console.log("Document is ready");

// ฟังก์ชันกรองข้อมูลตามหมายเลขโต๊ะ
function filterTableByDesk(deskNumber) {
    console.log("Filtering table for desk number:", deskNumber); // แสดงโต๊ะที่เลือกใน console

    // ตรวจสอบว่ามีค่า deskNumber หรือไม่
    if (!deskNumber) {
        console.log("No desk selected. Cannot filter table.");
        return;
    }

    $('#queueBody tr').each(function() {
        // ดึงค่า data-department จากปุ่มในแถว (สมมติว่ามีปุ่มที่มี data-department)
        var department = $(this).find('[data-department]').first().data('department');
        console.log("Department:", department);

        var shouldShow = false;

        // กำหนดเงื่อนไขการกรองตามหมายเลขโต๊ะที่เลือก
        if (deskNumber >= 1 && deskNumber <= 3) {
            // โต๊ะ 1-3 แสดงแผนก A
            shouldShow = department === 'A';
        } else if (deskNumber >= 4 && deskNumber <= 5) {
            // โต๊ะ 4-5 แสดงแผนก AA, AS
            shouldShow = department === 'AA' || department === 'AS';
        } else if (deskNumber === 6) {
            // โต๊ะ 6 แสดงทุกแผนกยกเว้นแผนก A
            shouldShow = department !== 'A';
        }

        console.log("Should show row:", shouldShow);
        // แสดงหรือซ่อนแถวตามผลลัพธ์ของการกรอง
        $(this).toggle(shouldShow);
    });
}

// เมื่อเลือกโต๊ะจาก modal และบันทึกสำเร็จ เรียกใช้ฟังก์ชันนี้
document.addEventListener('DOMContentLoaded', function () {
    const saveDeskButton = document.querySelector('#saveDesk'); // ตรวจสอบ ID ปุ่ม

    if (saveDeskButton) {
        saveDeskButton.addEventListener('click', function () {
            const selectedDesk = document.querySelector('#deskDropdowns').value;
            if (selectedDesk) {
                fetch('save_desk.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        desk: selectedDesk
                    })
                }).then(response => response.text())
                  .then(data => {
                      console.log(data);
                      // เมื่อบันทึกโต๊ะเสร็จแล้ว ให้เรียก filterTableByDesk เพื่อกรองข้อมูลตามโต๊ะที่เลือก
                      filterTableByDesk(parseInt(selectedDesk, 10));
                  }).catch(error => {
                      console.error('There was a problem with the fetch operation:', error);
                  });
            } else {
                alert('กรุณาเลือกโต๊ะ');
            }
        });
    } else {
        console.error('Save Desk button not found');
    }
});


    let savedDesk; // สร้างตัวแปร global สำหรับเก็บค่า desk

    // ฟังก์ชัน callQueue ที่รวมทุกอย่างเข้าด้วยกัน
    window.callQueue = function(button) {
        if (!savedDesk) {
            alert('กรุณาเลือกโต๊ะก่อนเรียกคิว');
            return;
        }
    
        var department = button.getAttribute('data-department');
        var queueNumber = button.getAttribute('data-queue_number');
        var fullName = button.getAttribute('data-full_name');
    
        console.log('Department:', department);
        console.log('Queue Number:', queueNumber);
        console.log('Full Name:', fullName);
        console.log('Desk:', savedDesk); // ใช้ savedDesk แทน desk ที่ดึงจาก dropdown
    
        if (!department || !queueNumber || !fullName) {
            console.error('Department, queueNumber, or fullName is not defined.');
            return;
        }
    
        console.log({ department: department, queueNumber: queueNumber, fullName: fullName, desk: savedDesk });
    
        // ส่งคำขอ AJAX ไปที่ qscreen.php
        $.ajax({
            url: 'qscreen.php',
            type: 'POST',
            data: {
                department: department,
                queueNumber: queueNumber,
                fullName: fullName,
                desk: savedDesk // ใช้ savedDesk แทน desk
            },
            success: function(response) {
                console.log("Queue called successfully on qscreen:", response);
    
                var row = button.closest('tr');
                var statusCell = row.querySelector('.queue-status');
                statusCell.innerText = 'กำลังตรวจโต๊ะ ' + savedDesk; // ใช้ savedDesk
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
                desk: savedDesk // ใช้ savedDesk แทน desk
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
    
    // เรียกค่าโต๊ะที่บันทึกในเซสชันเมื่อโหลดหน้า
    fetch('get_saved_desk.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
            username: sessionStorage.getItem('username')
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log("Fetched data:", data);
    
        if (data.desk) {
            savedDesk = data.desk; // เก็บค่า desk ลงในตัวแปร global
            document.getElementById('deskDropdown').value = savedDesk; // แสดงค่าใน dropdown
            console.log("Loaded saved desk:", savedDesk);
            filterTableByDesk(parseInt(savedDesk, 10));
        } else {
            console.log("No saved desk found for this user.");
        }
    })
    .catch(error => {
        console.error("Error fetching saved desk:", error);
    });
    
    window.handleCheck = function(button) {
    var row = button.closest('tr');
    var department = button.getAttribute('data-department');
    var queueNumber = button.getAttribute('data-queue_number');
    var desk = savedDesk;

    console.log("Desk:", desk); // ตรวจสอบค่าโต๊ะก่อนส่ง

    $.ajax({
        url: 'update_status.php',
        type: 'POST',
        data: {
            department: department,
            queueNumber: queueNumber,
            status: 'เสร็จสิ้น',
            desk: desk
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
                                    <i class="fa-solid fa-bell"></i>เรียกคิว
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

    setInterval(fetchNewData, 5000);
});

$deskNumber = isset($_GET['desk']) ? intval($_GET['desk']) : 0;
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
                    updateExistingData(response.newData);
                    updateQueueTable(response.newData);
                    lastSyncTime = response.lastSyncTime;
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

    // เมื่อมีการเปลี่ยนแปลงใน dropdown โต๊ะ
    $('#deskDropdowns').on('change', function() { // เปลี่ยน ID ที่นี่
        var deskNumber = parseInt($(this).val(), 10);
        console.log("Desk number selected:", deskNumber);
        filterTableByDesk(deskNumber);
    });

    function updateQueueTable(newData) {
        console.log("Updating queue table with new data:", newData);

        newData.forEach(function(data) {
            const key = `${data.department}-${data.queue_number}`;
            console.log("Processing key:", key);

            let shouldShow = false;
            const deskNumber = parseInt($('#deskDropdowns').val(), 10); // เปลี่ยน ID ที่นี่

            // ตรวจสอบว่าควรแสดงข้อมูลนี้หรือไม่ตามหมายเลขโต๊ะที่เลือก
            if (deskNumber >= 1 && deskNumber <= 3) {
                shouldShow = data.department.startsWith('A');
            } else if (deskNumber >= 4 && deskNumber <= 5) {
                shouldShow = data.department.startsWith('AA') || data.department.startsWith('AS');
            } else if (deskNumber === 6) {
                shouldShow = !data.department.startsWith('A');
            }

            console.log("Should add/show row:", shouldShow);

            if (!shouldShow) {
                return; // ข้ามข้อมูลนี้ถ้าไม่ควรแสดง
            }

            // Check if the data is new and not already in the table
            let rowIndex = -1;
            $('#queueBody tr').each(function(index, row) {
                if ($(row).find('td:eq(1)').text() === `${data.department}${data.queue_number}`) {
                    rowIndex = index;
                    return false; // Exit loop
                }
            });

            console.log("Row index for existing data:", rowIndex);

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
                // Add new row to the end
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
                                    <i class="fa-solid fa-bell"></i>เรียกคิว
                                </button>
                            </div>
                        </td>
                    </tr>`;

                console.log("Generated new row HTML:", newRow);
                $('#queueBody').append(newRow);
                console.log("HTML after appending new row:", $('#queueBody').html());
            }
        });
    }

    setInterval(fetchNewData, 10000);
});
