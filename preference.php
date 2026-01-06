<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $theme = $_POST['theme'];

    setcookie('theme', $theme, time() + 86400 * 30);

    header("Location: dashboard.php");
    exit;
}


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Preference</title>


</head>
<body>
    <form method="POST">
    <label>Select Theme:</label><br>

    <select name="theme">
        <option value="light">Light Mode</option>
        <option value="dark">Dark Mode</option>
    </select>
    <br>
    <button type="submit">Save Preference</button>
</form>


</body>
</html>
