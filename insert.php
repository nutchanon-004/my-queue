<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Insert</title>
    <style>
    .card h5 {
        text-align: center;
        font-size: 40px;
    }
    .card {
      /* Center the card horizontally */
      margin: 0 auto;
      max-width: 600px; /* Optional: Set a maximum width for the card */
    }
    </style>
</head>
<body>
    <div class="flex container mt-5">
        <div class="container">
            <div class="shadow rounded p-5 bg-body h-100">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <h1 class="mb-5">Insert Form</h1>
                        <form class="row gy-4" action="insertdata.php" method="POST">
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

                            <div class="col-md-3">
                                <label for="department" class="form-label">Department :</label>
                                <input type="text" class="form-control" id="department" name="department" placeholder="แผนก" required>
                            </div>
                            <div class="col-md-3">
                                <label for="queue_number" class="form-label">No. Queue :</label>
                                <input type="text" class="form-control" id="queue_number" name="queue_number" placeholder="เลขคิว" required>
                            </div>
                            <div class="col-md-3">
                                <label for="qn" class="form-label">QN :</label>
                                <input type="number" class="form-control" id="qn" name="qn" placeholder="QN" required>
                            </div>
                            <div class="col-md-3">
                                <label for="hn" class="form-label">HN :</label>
                                <input type="text" class="form-control" id="hn" name="hn" placeholder="HN" required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_card" class="form-label">Identification Number :</label>
                                <input type="text" class="form-control" id="id_card" name="id_card" placeholder="เลขประจำตัวประชาชน" required>
                            </div>
                            <div class="col-md-10">
                                <label for="full_name" class="form-label">Name :</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" placeholder="ชื่อ-สกุล" required>
                            </div>
                            
                            <br>
                            <div class="col-12">
                                <input type="submit" name="submit" class="btn btn-success" value="Save">
                                <a href="index.php" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>                                                  
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
