<?php
include_once "db.php";

echo "<h2>Testing Email Data in Database</h2>";

// Check students table
echo "<h3>Students Table:</h3>";
$students = $conn->query("SELECT * FROM students");
if ($students && $students->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Student ID</th><th>Name</th><th>Section</th><th>Email</th></tr>";
    while($row = $students->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['student_id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['section'] . "</td>";
        echo "<td>" . ($row['email'] ? $row['email'] : '<span style="color:red;">NULL/EMPTY</span>') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No students found.</p>";
}

// Check attendance table with JOIN
echo "<h3>Attendance with Student Details (JOIN):</h3>";
$attendance = $conn->query("SELECT a.id, a.student_id, a.date, a.time, s.name, s.section, s.email 
                           FROM attendance a 
                           JOIN students s ON a.student_id = s.student_id");
if ($attendance && $attendance->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>ID</th><th>Student ID</th><th>Name</th><th>Section</th><th>Email</th><th>Date</th><th>Time</th></tr>";
    while($row = $attendance->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['student_id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['section'] . "</td>";
        echo "<td>" . ($row['email'] ? $row['email'] : '<span style="color:red;">NULL/EMPTY</span>') . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . $row['time'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No attendance records found.</p>";
}

$conn->close();
?>
