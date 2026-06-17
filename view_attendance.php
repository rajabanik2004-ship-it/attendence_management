<?php
include 'db.php';

$result = mysqli_query($conn,"
SELECT students.name, attendance.attendance_date, attendance.status
FROM attendance
JOIN students
ON attendance.student_id = students.student_id
");
?>

<h2>Attendance Records</h2>

<table border="1" cellpadding="10">

<tr>
<th>Student Name</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['attendance_date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>