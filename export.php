<?php
include 'config.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=employees.csv');

$output = fopen("php://output", "w");

fputcsv($output, ['ID','Name','Department','Salary']);

$result = $conn->query("SELECT * FROM employees");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>