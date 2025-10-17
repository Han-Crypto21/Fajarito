<?php
include_once "db.php";

echo "<h2>Checking Database Table Structure</h2>";

// Check students table structure
echo "<h3>Students Table Structure:</h3>";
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
} else {
    echo "<p>Error: " . $conn->error . "</p>";
}

// Check if email column exists
echo "<h3>Checking for Email Column:</h3>";
$emailExists = false;
$result = $conn->query("DESCRIBE students");
if ($result) {
    while($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'email') {
            $emailExists = true;
            echo "<p style='color: green;'>✓ Email column exists in students table</p>";
            echo "<p>Type: " . $row['Type'] . "</p>";
            echo "<p>Null: " . $row['Null'] . "</p>";
            break;
        }
    }
    if (!$emailExists) {
        echo "<p style='color: red;'>✗ Email column does NOT exist in students table!</p>";
    }
}

$conn->close();
?>
