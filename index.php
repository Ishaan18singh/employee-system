<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'id';

$query = "SELECT * FROM employees 
          WHERE name LIKE '%$search%' OR employee_id LIKE '%$search%' 
          ORDER BY $sort ASC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">

<?php include 'navbar.php'; ?>

<h2>Employee List</h2>

<div class="mb-3">
    <a href="add.php" class="btn btn-success">Add Employee</a>
    <a href="export.php" class="btn btn-secondary">Export CSV</a>
</div>

<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= $search ?>">
</form>

<table class="table table-bordered table-striped">
<tr>
    <th><a href="?sort=name">Name</a></th>
    <th><a href="?sort=department">Department</a></th>
    <th><a href="?sort=salary">Salary</a></th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['department'] ?></td>
    <td><?= $row['salary'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>