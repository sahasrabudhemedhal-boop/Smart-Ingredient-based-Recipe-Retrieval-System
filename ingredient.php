<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "user"){
    header("Location: visitor.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enter Ingredients</title>
</head>
<body>

<h2>Enter Ingredients</h2>

<form method="POST" action="recipe_result.php">
    <input type="text" name="ingredients"
           placeholder="Enter ingredients"
           style="width:300px" required>
    <br><br>
    <input type="submit" name="find" value="Find Recipes">
</form>

<br>
<a href="logout.php">Logout</a>

</body>
</html>