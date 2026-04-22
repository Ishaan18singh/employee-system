<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");

include 'config.php';

if (isset($_POST['submit'])) {
    if ($_POST['salary'] <= 0) {
        $error = "Salary must be positive";
    } else {
        $conn->query("INSERT INTO employees 
        (employee_id,name,department,designation,salary,email,phone,joining_date)
        VALUES 
        ('$_POST[employee_id]','$_POST[name]','$_POST[department]',
        '$_POST[designation]','$_POST[salary]','$_POST[email]',
        '$_POST[phone]','$_POST[joining_date]')");

        header("Location: index.php");
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container">
<?php include 'navbar.php'; ?>

<h2>Add Employee</h2>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">
<input name="employee_id" class="form-control mb-2" placeholder="Employee ID" required>
<input name="name" class="form-control mb-2" placeholder="Name" required>
<input name="department" class="form-control mb-2" placeholder="Department">
<input name="designation" class="form-control mb-2" placeholder="Designation">
<input name="salary" class="form-control mb-2" placeholder="Salary">
<input name="email" class="form-control mb-2" placeholder="Email">
<input name="phone" class="form-control mb-2" placeholder="Phone">
<input type="date" name="joining_date" class="form-control mb-2">

<button name="submit" class="btn btn-success">Add</button>
</form>
</div>