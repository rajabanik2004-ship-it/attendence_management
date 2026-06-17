<?php
include 'db.php';

$query = mysqli_query($conn,"
SELECT s.name,
COUNT(a.attendance_id) as total,
SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) as present_days
FROM students s
LEFT JOIN attendance a ON s.student_id=a.student_id
GROUP BY s.student_id
");

echo "<h2>Attendance Report</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Name</th><th>Percentage</th></tr>";

while($row=mysqli_fetch_assoc($query))
{
    $percentage = ($row['total'] > 0)
        ? round(($row['present_days']/$row['total'])*100,2)
        : 0;

    echo "<tr>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$percentage."%</td>";
    echo "</tr>";
}

echo "</table>";
?>