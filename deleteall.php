<?php
include "configg.php";

$sql = "DELETE FROM attendance";
$conn->query($sql);

$sql = "ALTER TABLE attendance AUTO_INCREMENT = 1";
$conn->query($sql);

header("Location: records_list.php");
exit();
?>