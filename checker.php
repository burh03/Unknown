<?php
include "configg.php";

// Fetch all attendance records
$sql = "SELECT * FROM attendance ORDER BY date DESC, time_in DESC";
$result = $conn->query($sql);

// Count the number of records
$recordCount = $result->num_rows;

// Fetch unique full names
$fullNames = [];
if ($result && $recordCount > 0) {
    while ($row = $result->fetch_assoc()) {
        $fullNames[] = htmlspecialchars($row['full_name']);
    }
}
$uniqueFullNames = array_unique($fullNames);
$totalUniqueNames = count($uniqueFullNames);

// Calculate the total number of IDs
$totalIdCount = 0;
if ($result && $recordCount > 0) {
    $totalIdCount = $recordCount; // Total number of IDs is equal to the number of records
}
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
        .toggle-switch {
            position: absolute;
            top: 20px;
            right: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Weekly Attendance Records</h2>
    <div class="d-flex justify-content-between mb-3">
        <div>
            <a href="records_list.php" class="btn btn-secondary">Back to Attendance Record</a>
            <a href="deleteall.php" class="btn btn-secondary">Delete All Records</a>
        </div>
        <div>
            <a href="update.php" class="btn btn-secondary">Monthly Attendance</a>
            <button id="addAllIds" class="btn btn-secondary">Total Number of User</button>
        </div>
    </div>

    <!-- Toggle Switch for Voice Over -->
    <div class="toggle-switch">
        <label class="switch">
            <input type="checkbox" id="voiceToggle" checked>
            <span class="slider round"></span>
        </label>
        <span></span>
    </div>

    <div class="alert alert-info" id="totalIdAlert" style="display: none;">
        Total Number of User: <span id="totalIdCount"></span>
    </div>

    <?php if ($result && $recordCount > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                   
                    <th>Full Name</th>
                    <th>ID Number</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Status</th>
                    <th>Function</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Reset the result pointer to fetch data again
                $result->data_seek(0);
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <!-- Do NOT include <td><?= $row['id'] ?></td> -->
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['id_number']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['time_in']) ?></td>
                        <td><?= htmlspecialchars($row['time_out']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <a href="edit_book.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure to delete this record?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No attendance records found.</div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let voiceEnabled = true; // Voice over is enabled by default

    document.getElementById('addAllIds').addEventListener('click', function() {
        // Display the total number of IDs
        document.getElementById('totalIdCount').innerText = <?= $totalIdCount ?>;
        document.getElementById('totalIdAlert').style.display = 'block'; // Show the alert

        // Voice over for the total number of users
        if (voiceEnabled) {
            var msg = new SpeechSynthesisUtterance("The total number of users is " + <?= $totalIdCount ?>);
            window.speechSynthesis.speak(msg);
        }
    });

    // Toggle voice over on/off
    document.getElementById('voiceToggle').addEventListener('change', function() {
        voiceEnabled = this.checked; // Update the voiceEnabled state
    });
</script>

<style>
    /* Toggle Switch Styles */
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color:rgb(152, 187, 216);
        
    }

    input:checked + .slider:before {
        transform: translateX(26px);
    }
</style>
</body>
</html>
