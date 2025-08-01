<?php
include "configg.php";

// Fetch all attendance records
$sql = "SELECT * FROM attendance ORDER BY date DESC, time_in DESC";
$result = $conn->query($sql);

// Count the number of records
$recordCount = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Attendance Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #a8e063, #faff00); /* Gradient background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 5rem;
            background: rgba(10, 50, 10, 0.9);
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(168, 224, 99, 0.6);
            animation: fadeIn 1s ease forwards;
            opacity: 0;
            transform: translateY(25px);
        }
        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 900;
            font-size: 2.2rem;
            letter-spacing: 0.1em;
            color: #d6e685;
            text-shadow: 0 0 8px #d6e685aa;
        }
        .btn-secondary {
            background-color: #faff00;
            color: #1b2000;
            border: none;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #a8e063;
            color: #243800;
        }
        .table {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            overflow: hidden;
        }
        th {
            background-color: #a8e063;
            color: #1b2000;
            animation: fadeIn 0.5s ease forwards;
        }
        td {
            color: #2c3e07;
        }
        .alert {
            text-align: center;
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Attendance Records</h2>
    <div class="d-flex justify-content-between mb-3">
        <div>
            <a href="create_attendance.php" class="btn btn-secondary">Back to Form</a>
            <a href="deleteall.php" class="btn btn-secondary">Delete All Records</a>
        </div>
        <a href="checker.php" class="btn btn-secondary">Weekly Attendance</a>
    </div>

    <?php if ($recordCount > 5): ?>
        <div class="alert alert-warning">Not enough space!</div>
        <script>
            function speakMessage() {
                var msg = new SpeechSynthesisUtterance("Not enough space!");
                window.speechSynthesis.speak(msg);
            }

            // Speak the message repeatedly until the number of IDs is below 4
            var checkSpace = setInterval(function() {
                if (<?= $recordCount ?> > 5) {
                    speakMessage();
                } else {
                    clearInterval(checkSpace); // Stop speaking when the condition is met
                }
            }, 3000); // Repeat every 3 seconds
        </script>
    <?php endif; ?>

    <?php if ($result && $recordCount > 0): ?>
       <table class="table table-striped">
  <thead>
    <tr>
      <th>Full Name</th>
      <th>ID Number</th>
      <th>Date</th>
      <th>Time In</th>
      <th>Time Out</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php
    include "configg.php";
    $result = $conn->query("SELECT * FROM attendance");
    while ($row = $result->fetch_assoc()):
    ?>
      <tr>
        <!-- Do NOT include <td><?= $row['id'] ?></td> -->
        <td><?= htmlspecialchars($row['full_name']) ?></td>
        <td><?= htmlspecialchars($row['id_number']) ?></td>
        <td><?= htmlspecialchars($row['date']) ?></td>
        <td><?= htmlspecialchars($row['time_in']) ?></td>
        <td><?= htmlspecialchars($row['time_out']) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

    <?php else: ?>
        <div class="alert alert-info">No attendance records found.</div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
