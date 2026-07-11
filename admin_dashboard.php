<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != "admin"){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>

<ul>
    <li><a href="view_recipes.php">Manage Recipes</a></li>
    <li><a href="add_recipe.php">Add Recipe</a></li>
    <li><a href="logout.php">Logout</a></ul>
</body>
</html>