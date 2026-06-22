<?php
include 'db.php';
$id=$_GET['id'];
$result=$conn->query("SELECT * FROM users WHERE id=$id");
$row=$result->fetch_assoc();

if(isset($_POST['update'])){
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];

$conn->query("UPDATE users SET name='$name',email='$email',phone='$phone' WHERE id=$id");
header("Location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2>Edit User</h2>
<form method="POST">
<input class="form-control mb-2" name="name" value="<?= $row['name'] ?>">
<input class="form-control mb-2" name="email" value="<?= $row['email'] ?>">
<input class="form-control mb-2" name="phone" value="<?= $row['phone'] ?>">
<button class="btn btn-primary" name="update">Update</button>
</form>
</div>
</body>
</html>
