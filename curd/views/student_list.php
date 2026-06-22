<h2>Student List</h2>
<a href="<?php echo site_url('student/create'); ?>">Add</a>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr>
<?php foreach($students as $s): ?>
<tr>
<td><?= $s->id ?></td>
<td><?= $s->name ?></td>
<td><?= $s->email ?></td>
<td><?= $s->phone ?></td>
<td>
<a href="<?= site_url('student/edit/'.$s->id) ?>">Edit</a>
<a href="<?= site_url('student/delete/'.$s->id) ?>">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
