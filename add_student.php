<?php
include 'db.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn,
    "INSERT INTO students(name,email,course)
    VALUES('$name','$email','$course')");
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Student Name" required>

<br><br>

<input type="email" name="email" placeholder="Email">

<br><br>

<input type="text" name="course" placeholder="Course">

<br><br>

<button type="submit" name="submit">
Add Student
</button>

</form>