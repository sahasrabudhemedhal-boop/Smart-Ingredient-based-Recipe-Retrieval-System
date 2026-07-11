<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['username']) || $_SESSION['role'] != "admin"){
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

if($_POST){
    $name = $_POST['r_name'];
    $ingredients = $_POST['ingredients'];
    $method = $_POST['prep_method'];
    $time = $_POST['cook_time'];

    $query = "UPDATE recipes 
              SET r_name=$1, ingredients=$2, prep_method=$3, cook_time=$4
              WHERE r_id=$5";

    $result = pg_query_params($conn, $query, [$name, $ingredients, $method, $time, $id]);

    if($result){
        header("Location: view_recipes.php");
        exit();
    } else {
        $error = "Error updating recipe: " . pg_last_error($conn);
    }
}

// Fetch recipe to populate form
$res = pg_query_params($conn, "SELECT * FROM recipes WHERE r_id=$1", [$id]);
$row = pg_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Recipe</title>
</head>
<body>
<h2>Edit Recipe</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    Recipe Name:<br>
    <input type="text" name="r_name" value="<?php echo htmlspecialchars($row['r_name']); ?>" required><br><br>

    Ingredients:<br>
    <input type="text" name="ingredients" value="<?php echo htmlspecialchars($row['ingredients']); ?>" required><br><br>

    Preparation Method:<br>
    <textarea name="prep_method" required><?php echo htmlspecialchars($row['prep_method']); ?></textarea><br><br>

    Cooking Time:<br>
    <input type="text" name="cook_time" value="<?php echo htmlspecialchars($row['cook_time']); ?>" required><br><br>

    <button type="submit">Update Recipe</button>
</form>

<br><a href="view_recipes.php">⬅ Back</a>
</body>
</html>