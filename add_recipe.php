<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['username']) || $_SESSION['role'] != "admin"){
    header("Location: admin_login.php");
    exit();
}

if($_POST){
    $name = $_POST['r_name'];
    $ingredients = $_POST['ingredients'];
    $method = $_POST['prep_method'];
    $time = $_POST['cook_time'];

    $query = "INSERT INTO recipes (r_name, ingredients, prep_method, cook_time)
              VALUES ($1, $2, $3, $4)";
    $result = pg_query_params($conn, $query, [$name, $ingredients, $method, $time]);

    if($result){
        header("Location: view_recipes.php");
        exit();
    } else {
        $error = "Error adding recipe: " . pg_last_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Recipe</title>
</head>
<body>
<h2>Add New Recipe</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    Recipe Name:<br>
    <input type="text" name="r_name" required><br><br>

    Ingredients:<br>
    <input type="text" name="ingredients" required><br><br>

    Preparation Method:<br>
    <textarea name="prep_method" required></textarea><br><br>

    Cooking Time:<br>
    <input type="text" name="cook_time" required><br><br>

    <button type="submit">Add Recipe</button>
</form>

<br><a href="admin_dashboard.php">⬅ Back</a>
</body>
</html>