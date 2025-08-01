<?php
session_start();
include "configg.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM userss WHERE username = ?");
    $stmt->bind_param("s", $username);  // 's' for string
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: create_attendance.php");
        exit();
    } else {
        $error = "Invalid credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login - Notre Dame of Katiku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body, html {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #a8e063, #faff00);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }
  .login-container {
    background: rgba(10, 50, 10, 0.9);
    padding: 2.5rem 3rem;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(168, 224, 99, 0.6);
    width: 100%;
    max-width: 380px;
    color: #f0f7cc;
    animation: fadeSlideIn 1s ease forwards;
    opacity: 0;
    transform: translateY(25px);
  }
  @keyframes fadeSlideIn {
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
    font-weight: 700;
    letter-spacing: 0.05em;
    color: #d6e685dd;
  }
  .form-control {
    background: rgba(168, 224, 99, 0.2);
    border: 1px solid #a8e063;
    color: #2c3e07;
    font-weight: 600;
    box-shadow: none;
    border-radius: 8px;
  }
  .form-control::placeholder {
    color: #accd3bdd;
    font-style: italic;
  }
  .form-control:focus {
    background: #cbe86d;
    border-color: #faff00;
    color: #1f2d04;
    box-shadow: 0 0 12px #faff0080;
    outline: none;
  }
  .btn-login {
    width: 100%;
    padding: 0.75rem;
    background-color: #a8e063;
    border: none;
    border-radius: 10px;
    color: #243800;
    font-weight: 700;
    letter-spacing: 0.1em;
    font-size: 1.05rem;
    cursor: pointer;
    box-shadow: 0 6px 20px #d6e685bb;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    text-transform: uppercase;
  }
  .btn-login:hover, .btn-login:focus {
    background-color: #faff00;
    color: #1b2000;
    box-shadow: 0 0 25px #faff00cc;
    outline: none;
  }
  .alert {
    background-color: #faff0044;
    border: 1px solid #d6e685aa;
    color: #3e4a01;
    font-weight: 700;
    text-align: center;
    padding: 0.6rem;
    border-radius: 6px;
    margin-bottom: 1rem;
  }

  .btn-back {
    position: absolute;
    top: 15px;
    left: 10px;
    z-index: 10;
    font-size: 0.9rem;
    
  }
</style>
</head>
<body>

  <!-- Back Button -->
  <a href="ndki.html" class="btn btn-black btn-sm btn-back">Back</a>

  <div class="login-container" role="main" aria-label="Login Form">
    <h2>Login</h2>
    <?php if (isset($error)): ?>
      <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" class="form-control" placeholder="Enter username" required autofocus />
      </div>
      <div class="mb-3">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="form-control" placeholder="Enter password" required />
      </div>
      <button type="submit" class="btn-login">Log In</button>
    </form>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
