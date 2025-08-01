<?php
include "configg.php";

// $sql = "CREATE TABLE userss (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     username VARCHAR(50) UNIQUE NOT NULL,
//     password VARCHAR(255) NOT NULL
// )";


$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($username) || empty($password)) {
    die("Username and password cannot be empty.");
}


$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO userss (id, username, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $id, $username, $hashed_password);

if ($stmt->execute()) {
   header("location:login_page.php");

} else {
    echo "Error: " . $stmt->error;
}









// $sql= "CREATE TABLE attendance (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     full_name VARCHAR(100) NOT NULL,
//     id_number VARCHAR(50) NOT NULL,
//     date DATE NOT NULL,
//     time_in TIME NOT NULL,
//     time_out TIME NOT NULL,
//     status ENUM('Present', 'Absent', 'Late', 'Excused') NOT NULL,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// )";
// if ($conn->query($sql) === TRUE) {
//    echo "tama";
//   } else {
//     echo "Error inserting data: " . $conn->error;
//   }
?>