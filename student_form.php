<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
    if ($_POST['username'] == 'admin' && $_POST['password'] == 'admin123') {
        $_SESSION['logged_in'] = true;
        header("Location: view_attendance.php");
        exit;
    } else {
        echo "<p style='color: red;'>Invalid login.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>QR Code Attendance System</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        #loginForm {
            display: none;
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            width: 300px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            padding: 20px;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group input.error-input {
            border-color: red;
        }
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .submit-btn:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
    </style>
    <script>
        function toggleLogin() {
            const form = document.getElementById("loginForm");
            form.style.display = (form.style.display === "none") ? "block" : "none";
        }

        function validateEmail(email) {
            const schoolDomain = '@panpacificu.edu.ph';
            return email.toLowerCase().endsWith(schoolDomain.toLowerCase());
        }

        function validateForm() {
            const email = document.getElementById('email').value;
            const emailError = document.getElementById('emailError');
            const submitBtn = document.getElementById('submitBtn');
            const emailInput = document.getElementById('email');
            
            if (!validateEmail(email)) {
                emailError.style.display = 'block';
                emailInput.classList.add('error-input');
                submitBtn.disabled = true;
                return false;
            } else {
                emailError.style.display = 'none';
                emailInput.classList.remove('error-input');
                submitBtn.disabled = false;
                return true;
            }
        }

        function onEmailInput() {
            validateForm();
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Student Attendance Form</h2>
        <form action="submit_attendance.php" method="POST" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Student ID:</label>
                <input type="text" name="student_id" required>
            </div>

            <div class="form-group">
                <label>Section:</label>
                <input type="text" name="section" required>
            </div>

            <div class="form-group">
                <label>School Email:</label>
                <input type="email" id="email" name="email" required oninput="onEmailInput()" placeholder="Enter your @panpacificu.edu.ph email">
                <div id="emailError" class="error">
                    Please use your school email address (@panpacificu.edu.ph)
                </div>
            </div>

            <input type="submit" id="submitBtn" value="Submit Attendance" class="submit-btn">
        </form>

        <hr>

        <button onclick="toggleLogin()">Instructor Login</button>

        <div id="loginForm">
            <form action="instructor_login.php" method="POST">
                <label>Username:</label>
                <input type="text" name="username" required><br><br>

                <label>Password:</label>
                <input type="password" name="password" required><br><br>

                <input type="submit" value="Login">
            </form>
        </div>
    </div>
</body>
</html>