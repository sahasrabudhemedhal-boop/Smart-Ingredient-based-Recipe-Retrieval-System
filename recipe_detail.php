<?php
session_start();
include "../config/db.php";

// Only logged-in visitors can access
if(!isset($_SESSION['username']) || $_SESSION['role'] != "user"){
    header("Location: visitor.php");
    exit();
}

// Check if recipe ID is provided
if (!isset($_GET['r_id'])) {
    echo "Recipe not found!";
    exit();
}

$r_id = $_GET['r_id'];

// Use pg_query_params for safety
$sql = "SELECT * FROM recipes WHERE r_id = $1";
$result = pg_query_params($conn, $sql, array($r_id));

if(!$result || pg_num_rows($result) == 0) {
    echo "Recipe not found!";
    exit();
}

$recipe = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($recipe['r_name']); ?></title>
</head>
<body>

<h2><?php echo htmlspecialchars($recipe['r_name']); ?></h2>

<p><strong>Ingredients:</strong><br>
<?php echo htmlspecialchars($recipe['ingredients']); ?>
</p>

<p><strong>Difficulty:</strong>
<?php echo htmlspecialchars($recipe['diff_lvl']); ?>
</p>

<p><strong>Cook Time:</strong>
<?php echo htmlspecialchars($recipe['cook_time']); ?> minutes
</p>

<p><strong>Calories:</strong>
<?php echo htmlspecialchars($recipe['cal']); ?> kcal
</p>

<p><strong>Preparation:</strong><br>
<?php 
// Convert literal \n to <br> for proper display
$prep = str_replace('\n', "<br>", htmlspecialchars($recipe['prep_method']));
echo $prep;
?>
</p>

<br>
<a href="javascript:history.back()">⬅ Back</a>

</body>
</html>