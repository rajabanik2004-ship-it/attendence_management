<?php
include 'db.php';

if(isset($_POST['submit'])){

    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    mysqli_query($conn,"INSERT INTO attendance(student_id, attendance_date, status)
    VALUES('$student_id','$date','$status')");

    echo "Attendance Marked Successfully!";
}
?>

<h2>Mark Attendance</h2>

<form method="POST">

<select name="student_id" required>
<option value="">Select Student</option>

<?php
$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)){
?>
<option value="<?php echo $row['student_id']; ?>">
<?php echo $row['name']; ?>
</option>
<?php } ?>

</select>

<br><br>

<input type="date" name="date" required>

<br><br>

<select name="status">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>

<br><br>

<button type="submit" name="submit">
Save Attendance
</button>

</form>