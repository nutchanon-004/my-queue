$(document).ready(function() {
    console.log("Document is ready");

    // ฟังก์ชัน callQueue ที่รวมทุกอย่างเข้าด้วยกัน
// ฟังก์ชัน callQueue ที่รวมทุกอย่างเข้าด้วยกัน
window.callQueue = function(button) {
    var channel = $('#channelbuttons .btn.active').data('channel'); // ดึงค่าช่องที่เลือกจาก data-attribute

    if (!channel) {
        alert('กรุณาเลือกช่องก่อนเรียกคิว');
        return;
    }

    var department = button.getAttribute('data-department');
    var queueNumber = button.getAttribute('data-queue_number');
    var fullName = button.getAttribute('data-full_name');

    console.log('Department:', department);
    console.log('Queue Number:', queueNumber);
    console.log('Full Name:', fullName);
    console.log('Channel:', channel);

    if (!department || !queueNumber || !fullName) {
        console.error('Department, queueNumber, or fullName is not defined.');
        return;
    }

    console.log({ department: department, queueNumber: queueNumber, fullName: fullName, channel: channel });

    // ส่งคำขอ AJAX ไปที่ qscreen_ch.php
    $.ajax({
        url: 'qscreen_ch.php',
        type: 'POST',
        data: {
            department: department,
            queueNumber: queueNumber,
            fullName: fullName,
            channel: channel
        },
        success: function(response) {
            console.log("Queue called successfully on qscreen:", response);

            var row = button.closest('tr');
            var statusCell = row.querySelector('.queue-status');
            statusCell.innerText = 'รับยา ' + channel;
            statusCell.classList.remove('status-waiting');
            statusCell.classList.add('status-calling');

            // แสดงปุ่มเช็คและครอส
            $(row).find('.check-btn, .cross-btn').removeClass('hidden');
        },
        error: function(xhr, status, error) {
            console.error("Error calling queue on qscreen:", error);
            alert("Error calling queue on qscreen.");
        }
    });
}

// ฟังก์ชันเพื่อเปลี่ยนสถานะปุ่มที่ถูกคลิกเป็น active
$('#channelbuttons .btn').on('click', function() {
    $('#channelbuttons .btn').removeClass('active');
    $(this).addClass('active');
});


    // ฟังก์ชัน handleCheck สำหรับจัดการปุ่ม Check
    window.handleCheck = function(button) {
        var row = button.closest('tr');
        var department = button.getAttribute('data-department');
        var queueNumber = button.getAttribute('data-queue_number');
        var channel = $('#channelbuttons .btn.active').text(); // ดึงค่าช่องที่เลือก

        if (!channel) {
            console.error('Channel is not selected.');
            alert('กรุณาเลือกช่องก่อนทำการตรวจสอบ');
            return;
        }

        console.log("Channel:", channel); // ตรวจสอบค่าช่องก่อนส่ง

        $.ajax({
            url: 'update_status_ch.php',
            type: 'POST',
            data: {
                department: department,
                queueNumber: queueNumber,
                status: 'เสร็จสิ้น',
                channel: channel 
            },
            success: function(response) {
                console.log("Status updated successfully:", response);

                var statusCell = row.querySelector('.queue-status');
                statusCell.innerText = 'เสร็จสิ้น';
                statusCell.classList.remove('status-calling');
                statusCell.classList.add('status-done');

                // ซ่อนปุ่ม Check และ Cross
                $(row).find('.check-btn, .cross-btn').addClass('hidden');

                // ลบแถวออกจากตาราง
                row.remove();
            },
            error: function(xhr, status, error) {
                console.error("Error updating status:", error);
                alert("Error updating status.");
            }
        });
    };

    // ฟังก์ชัน handleCross สำหรับจัดการปุ่ม Cross
    window.handleCross = function(button) {
        var row = button.closest('tr');
        var department = button.getAttribute('data-department');
        var queueNumber = button.getAttribute('data-queue_number');
        
        console.log("Sending data:", {
            department: department,
            queueNumber: queueNumber,
            status: 'รอรับยา',
            channel: '0'
        });
    
        $.ajax({
            url: 'update_status_ch.php',
            type: 'POST',
            data: {
                department: department,
                queueNumber: queueNumber,
                status: 'รอรับยา',
                channel: '0'
            },
            success: function(response) {
                console.log("Status updated successfully:", response);
        
                var statusCell = row.querySelector('.queue-status');
                statusCell.innerText = 'รอรับยา';
                statusCell.classList.remove('status-calling');
                statusCell.classList.add('status-waiting');
        
                // ซ่อนปุ่ม Check และ Cross
                $(row).find('.check-btn, .cross-btn').addClass('hidden');
        
                // ย้ายแถวไปที่ท้ายตาราง
                var tbody = document.querySelector('#PharmacyqueueBody');
                if (tbody) {
                    tbody.appendChild(row); // ย้ายแถวไปที่ท้ายของ tbody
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
    
    // ปรับสถานะปุ่มช่องทางให้สามารถเลือกได้
    $('#channelbuttons').on('click', '.channel-btn', function() {
        $('#channelbuttons .btn').removeClass('active'); // ลบการเลือกจากปุ่มอื่นๆ
        $(this).addClass('active'); // เพิ่มการเลือกให้กับปุ่มที่คลิก
    });
    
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
