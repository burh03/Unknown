<?php
include "configg.php";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the DELETE statement
    $stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $id); // "i" = integer

    if ($stmt->execute()) {
        // Optionally reset AUTO_INCREMENT
        $conn->query("ALTER TABLE attendance AUTO_INCREMENT = 1");

        header("Location: records_list.php");
        exit;
    } else {
        echo "Error deleting data: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid ID";
}

$conn->close();
?>
