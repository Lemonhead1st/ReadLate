<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['full_name']; ?>!</h2>
    <a href="logout.php">Logout</a>
</body>
</html>

<?php
session_start();
session_destroy();
header("Location: login.html");
exit();
?>