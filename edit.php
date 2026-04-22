<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");

include 'config.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM employees WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $conn->query("UPDATE employees SET 
    department='$_POST[department]',
    salary='$_POST[salary]',
    email='$_POST[email]',
    phone='$_POST[phone]'
    WHERE id=$id");

    header("Location: index.php");
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container">
<?php include 'navbar.php'; ?>

<h2>Edit Employee</h2>

<form method="POST">
<input value="<?= $data['name'] ?>" class="form-control mb-2" disabled>
<input name="department" value="<?= $data['department'] ?>" class="form-control mb-2">
<input name="salary" value="<?= $data['salary'] ?>" class="form-control mb-2">
<input name="email" value="<?= $data['email'] ?>" class="form-control mb-2">
<input name="phone" value="<?= $data['phone'] ?>" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>
</form>
</div>