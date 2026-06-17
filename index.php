<!DOCTYPE html>
<html>
<head>
    <title>Attendance Management System</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            text-align:center;
            padding-top:50px;
        }

        .container{
            width:500px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            color:#333;
        }

        .btn{
            display:block;
            width:80%;
            margin:15px auto;
            padding:12px;
            background:#007bff;
            color:white;
            text-decoration:none;
            border-radius:5px;
            font-size:18px;
        }

        .btn:hover{
            background:#0056b3;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Attendance Management System</h1>

    <a class="btn" href="add_student.php">Add Student</a>

    <a class="btn" href="mark_attendance.php">Mark Attendance</a>

    <a class="btn" href="view_attendance.php">View Attendance</a>

    <a class="btn" href="attendance_report.php">Attendance Report</a>

</div>

</body>
</html>