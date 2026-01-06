<?php
session_start();
if (!isset($_SESSION['logged_in'])){
    header("Location: login.php");
    exit;
}
$theme = $_COOKIE['theme'] ?? 'light';
if ($theme === 'dark') {
    $bgColor = "#000";
    $textColor = "#fff";
} else {
    $bgColor = "#fff";
    $textColor = "#000";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
   

    <style>
body {
    background-color: <?php echo $bgColor; ?>;
    color: <?php echo $textColor; ?>;
}
</style>

</head>
<body>

<h2>Welcome to the Dashboard</h2>

<nav>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="register.php">Register New Student</a></li>
        <li><a href="preference.php">Change Theme</a></li>
    </ul>
</nav>
<a href="logout.php">Logout</a>

</body>
</html>
