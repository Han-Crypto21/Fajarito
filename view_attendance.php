<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: student_form.php");
    exit;
}

include_once "db.php";

// Get all attendance records with student information
$sql = "SELECT a.id, a.student_id, a.date, a.time, s.name, s.section, s.email 
        FROM attendance a 
        JOIN students s ON a.student_id = s.student_id 
        ORDER BY a.date DESC, a.time DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f4f4f4; 
            padding: 30px; 
            margin: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .top-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            background: #007bff;
            color: white;
            padding: 20px 30px;
        }
        .logout-button { 
            background-color: #dc3545; 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 5px; 
            cursor: pointer;
            font-size: 14px;
        }
        .logout-button:hover {
            background-color: #c82333;
        }
        h2 { 
            text-align: center; 
            color: #333;
            margin: 30px 0;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: white;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 12px; 
            text-align: left; 
        }
        th { 
            background-color: #007bff; 
            color: white; 
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tr:hover {
            background-color: #e9ecef;
        }
        .date-header {
            background-color: #6c757d;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .no-records {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }
        .stats {
            background: #e9ecef;
            padding: 20px 30px;
            border-bottom: 1px solid #ddd;
        }
        .stats p {
            margin: 5px 0;
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <strong>Logged in as: Instructor</strong>
            <form action="logout.php" method="POST">
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>

        <div class="stats">
            <?php
            if ($result && $result->num_rows > 0) {
                $totalRecords = $result->num_rows;
                $uniqueStudents = $conn->query("SELECT COUNT(DISTINCT student_id) as count FROM attendance")->fetch_assoc()['count'];
                $todayRecords = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE DATE(date) = CURDATE()")->fetch_assoc()['count'];
                
                echo "<p><strong>Total Attendance Records:</strong> $totalRecords</p>";
                echo "<p><strong>Unique Students:</strong> $uniqueStudents</p>";
                echo "<p><strong>Today's Attendance:</strong> $todayRecords</p>";
            }
            ?>
        </div>

        <h2>Student Attendance Records</h2>
        
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Section</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
                <?php 
                $currentDate = '';
                while($row = $result->fetch_assoc()): 
                    $date = $row['date'];
                    if ($date != $currentDate) {
                        echo "<tr class='date-header'><td colspan='6'>" . date('l, F j, Y', strtotime($date)) . "</td></tr>";
                        $currentDate = $date;
                    }
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['student_id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['section']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= date('M j, Y', strtotime($row['date'])) ?></td>
                        <td><?= date('g:i A', strtotime($row['time'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="no-records">
                <h3>No attendance records found.</h3>
                <p>Students haven't submitted any attendance yet.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>