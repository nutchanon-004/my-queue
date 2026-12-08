<?php
  require 'include/condb.php';
  session_start();

  // Generate CSRF Token
  if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }

  // Process form submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Check CSRF Token
      if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
          die('Invalid CSRF Token');
      }

      // Sanitize and Validate input data
      $department = trim($_POST['department']);
      $queueNumber = trim($_POST['queue_number']);
      $qn = filter_var($_POST['qn'], FILTER_VALIDATE_INT);
      $hn = trim($_POST['hn']);
      $idCard = trim($_POST['id_card']);
      $fullName = trim($_POST['full_name']);

      // Check for valid data
      if (!$department || !$queueNumber || !$qn || !$hn || !$idCard || !$fullName) {
          die('Please fill in all required fields.');
      }

      // Insert data into database using Prepared Statements
      $sql = "INSERT INTO patient_history (department, queue_number, qn, hn, id_card, full_name) 
              VALUES (?, ?, ?, ?, ?, ?)";
      $stmt = $conn->prepare($sql);

      if ($stmt === false) {
          die('Prepare failed: ' . htmlspecialchars($conn->error));
      }

      $stmt->bind_param("ssssss", $department, $queueNumber, $qn, $hn, $idCard, $fullName);

      if ($stmt->execute()) {
          header("Location: index.php");
          exit;
      } else {
          echo 'Error: ' . htmlspecialchars($stmt->error);
      }

      $stmt->close();
  }

  // Close database connection
  $conn->close();
?>
