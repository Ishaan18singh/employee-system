<?php
include 'config.php';
header("Content-Type: application/json");

$result = $conn->query("SELECT * FROM employees");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>