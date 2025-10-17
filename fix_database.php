<?php
include_once "db.php";

echo "<h2>Fixing Database Structure</h2>";

// Remove the date column from students table (it shouldn't be there)
echo "<h3>Removing unnecessary date column from students table...</h3>";
$removeDateColumn = "ALTER TABLE students DROP COLUMN date";
if ($conn->query($removeDateColumn) === TRUE) {
    echo "<p style='color: green;'>✓ Date column removed from students table</p>";
} else {
    echo "<p style='color: orange;'>Note: " . $conn->error . "</p>";
}

// Update existing student record with email
echo "<h3>Updating existing student with email...</h3>";
$updateEmail = "UPDATE students SET email = 'christian.fajarito@panpacificu.edu.ph' WHERE student_id = '1230178'";
if ($conn->query($updateEmail) === TRUE) {
    echo "<p style='color: green;'>✓ Student email updated</p>";
} else {
    echo "<p style='color: red;'>Error updating email: " . $conn->error . "</p>";
}

// Show updated structure
echo "<h3>Updated Students Table Structure:</h3>";
$result = $conn->query("DESCRIBE students");
if ($result) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Show updated student data
echo "<h3>Updated Student Data:</h3>";
$student = $conn->query("SELECT * FROM students WHERE student_id = '1230178'");
if ($student && $student->num_rows > 0) {
    $row = $student->fetch_assoc();
    echo "<p><strong>Student ID:</strong> " . $row['student_id'] . "</p>";
    echo "<p><strong>Name:</strong> " . $row['name'] . "</p>";
    echo "<p><strong>Section:</strong> " . $row['section'] . "</p>";
    echo "<p><strong>Email:</strong> " . ($row['email'] ? $row['email'] : '<span style="color:red;">NULL/EMPTY</span>') . "</p>";
}

$conn->close();
echo "<p><a href='view_attendance.php'>View Updated Attendance</a></p>";
?>
