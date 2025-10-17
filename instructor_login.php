<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['username'] == 'admin' && $_POST['password'] == 'admin123') {
        $_SESSION['logged_in'] = true;
        header("Location: view_attendance.php");
        exit;
    } else {
        echo "Invalid login.";
    }
}
?>
<form method="post">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <input type="submit" value="Login">
</form>

    <form action="logout.php" method="POST">
        <button type="submit" class="button" style="background-color: #dc3545;">Logout</button>
    </form>
</div>
