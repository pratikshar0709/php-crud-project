<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>CRUD Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<h2 class="mb-4">PHP CRUD Project</h2>
<a href="create.php" class="btn btn-primary mb-3">Add User</a>
<table class="table table-bordered table-striped">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
</tr>
<?php
$result = $conn->query("SELECT * FROM users");
while($row = $result->fetch_assoc()){
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['phone'] ?></td>
<td>
<a class="btn btn-warning btn-sm" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
<a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
