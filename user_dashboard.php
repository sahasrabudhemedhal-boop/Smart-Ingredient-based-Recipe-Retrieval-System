<?php
session_start();

if(!isset($_SESSION['username']) || $_SESSION['role'] != "user"){
    header("Location: visitor.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<a href="ingredient.php">Enter Ingredients</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>