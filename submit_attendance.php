<?php
include_once "db.php";

// Get form data
$name       = $_POST['name'];
$student_id = $_POST['student_id'];
$section    = $_POST['section'];
$email      = $_POST['email'];

// Server-side email validation
function validateSchoolEmail($email) {
    $schoolDomain = '@panpacificu.edu.ph';
    return strtolower(substr($email, -strlen($schoolDomain))) === strtolower($schoolDomain);
}

// Check if email is valid
if (!validateSchoolEmail($email)) {
    echo "<h2 style='color: red;'>Error: Invalid Email!</h2>";
    echo "<p>Please use your school email address (@panpacificu.edu.ph)</p>";
    echo "<a href='student_form.php' style='color: blue;'>Go Back</a>";
    exit;
}

// Check if student already exists, if not, insert them
$checkStudent = "SELECT * FROM students WHERE student_id = '$student_id'";
$studentResult = $conn->query($checkStudent);

if ($studentResult->num_rows == 0) {
    // Insert new student
    $insertStudent = "INSERT INTO students (student_id, name, section, email) 
                     VALUES ('$student_id', '$name', '$section', '$email')";
    if (!$conn->query($insertStudent)) {
        echo "<p style='color: red;'>Error inserting student: " . $conn->error . "</p>";
        echo "<a href='student_form.php' style='color: blue;'>Go Back</a>";
        exit;
    }
} else {
    // Update existing student's email if it's different
    $existingStudent = $studentResult->fetch_assoc();
    if ($existingStudent['email'] != $email) {
        $updateStudent = "UPDATE students SET email = '$email' WHERE student_id = '$student_id'";
        if (!$conn->query($updateStudent)) {
            echo "<p style='color: red;'>Error updating student email: " . $conn->error . "</p>";
            echo "<a href='student_form.php' style='color: blue;'>Go Back</a>";
            exit;
        }
    }
}

// Set Philippine timezone
date_default_timezone_set('Asia/Manila');

// Get current date and time in Philippine time
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');

$insertAttendance = "INSERT INTO attendance (student_id, date, time) 
                    VALUES ('$student_id', '$currentDate', '$currentTime')";

if ($conn->query($insertAttendance) === TRUE) {
    echo "<h2 style='color: green;'>✓ Email verified successfully!</h2>";
    echo "<p>You are now marked as present for today.</p>";
} else {
    echo "<h2 style='color: red;'>Error recording attendance!</h2>";
    echo "<p>Error: " . $conn->error . "</p>";
    echo "<a href='student_form.php' style='color: blue;'>Go Back</a>";
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Submitted</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 50px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
            display: inline-block;
        }
        h2 {
            color: green;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Attendance Submitted Successfully!</h2>
        <p>Thank you for submitting your attendance.</p>
        <a href="student_form.php" class="btn">Back to Form</a>
    </div>
</body>
</html>