<h2>Edit Student</h2>
<form method="post" action="<?php echo site_url('student/update/'.$student->id); ?>">
Name:<input name="name" value="<?= $student->name ?>"><br>
Email:<input name="email" value="<?= $student->email ?>"><br>
Phone:<input name="phone" value="<?= $student->phone ?>"><br>
<button>Update</button>
</form>
