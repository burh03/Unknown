    <?php
    include "configg.php";

    $success = "";
    $error = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = $_POST['full_name'];
        $id_number = $_POST['id_number'];
        $date = $_POST['date'];
        $time_in = $_POST['time_in'];
        $time_out = $_POST['time_out'];
        $status = $_POST['status'];

        if ($full_name && $id_number && $date && $time_in && $time_out && $status) {
            $stmt = $conn->prepare("INSERT INTO attendance (full_name, id_number, date, time_in, time_out, status)
                                    VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$full_name, $id_number, $date, $time_in, $time_out, $status])) {
                // Change success message to the value of Full Name
                $success = "$full_name's attendance recorded successfully!";
                // Prepare the voice message
                echo "<script>
                        var msg = new SpeechSynthesisUtterance('$full_name, your attendance has been recorded successfully!');
                        window.speechSynthesis.speak(msg);
                    </script>";
            } else {
                $error = "Failed to record attendance.";
            }
        } else {
            $error = "All fields are required.";
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Create Attendance</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            label {
                color: rgba(10, 1, 1, 0.9); /* Darker color for labels */
                font-weight: 600;
            }
            .form-control, .form-select {
                background: rgba(10, 50, 10, 0.9);
                border: 1px solid #a8e063;
                color: #2c3e07;
                font-weight: 600;
                transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
                border-radius: 8px;
            }
            .form-control:focus, .form-select:focus {
                background: rgba(249, 249, 244, 0.59);
                border-color: #faff00;
                color: rgba(10, 15, 1, 0.94);
                box-shadow: 0 0 12px rgb(245, 246, 236);
                outline: none;
            }
            .btn-primary {
                background-color: #a8e063;
                border: none;
                border-radius: 10px;
                color: rgba(10, 15, 1, 0.94);
                font-weight: 700;
                letter-spacing: 0.1em;
                cursor: pointer;
                transition: background-color 0.3s ease, box-shadow 0.3s ease;
            }
            .btn-primary:hover {
                background-color: #faff00;
                color: #1b2000;
                box-shadow: 0 0 25px #faff00cc;
            }
            .alert {
                margin-bottom: 1rem;
                text-align: center;
                font-weight: 700;
            }
        </style>
    </head>
    <body>
    <div class="container">
        <h2>Record Attendance</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>ID Number</label>
                <input type="text" name="id_number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Time In</label>
                <input type="time" name="time_in" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Time Out</label>
                <input type="time" name="time_out" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Type of User</label>
                <select name="status" class="form-select" required>
                    <option value="">-- --</option>
                    <option value="Present">Faculty</option>
                    <option value="Absent">Student</option>
                    <option value="Late">Visitor</option>
                
                </select>
            </div>
            <button class="btn btn-primary">Submit</button>
            <a href="records_list.php" class="btn btn-secondary">View Records</a>
            <a href="logout2.php" class="btn btn-danger">Logout</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
