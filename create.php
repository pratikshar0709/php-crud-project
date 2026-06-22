<?php
include 'db.php';
if(isset($_POST['submit'])){
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];

$conn->query("INSERT INTO users(name,email,phone) VALUES('$name','$email','$phone')");
header("Location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2>Add User</h2>
<form method="POST">
<input class="form-control mb-2" name="name" placeholder="Name">
<input class="form-control mb-2" name="email" placeholder="Email">
<input class="form-control mb-2" name="phone" placeholder="Phone">
<button class="btn btn-success" name="submit">Save</button>
</form>
</div>
</body>
</html>
