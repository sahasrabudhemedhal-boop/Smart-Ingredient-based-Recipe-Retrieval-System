<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['username']) || $_SESSION['role'] != "admin"){
    header("Location: admin_login.php");
    exit();
}

$result = pg_query($conn, "SELECT * FROM recipes ORDER BY r_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Recipes</title>
</head>
<body>
<h2>All Recipes</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Ingredients</th>
        <th>Prep Method</th>
        <th>Cooking Time</th>
        <th>Actions</th>
    </tr>

    <?php while($row = pg_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['r_id']; ?></td>
        <td><?php echo htmlspecialchars($row['r_name']); ?></td>
        <td><?php echo htmlspecialchars($row['ingredients']); ?></td>
        <td><?php echo htmlspecialchars($row['prep_method']); ?></td>
        <td><?php echo htmlspecialchars($row['cook_time']); ?></td>
        <td>
            <a href="edit_recipe.php?id=<?php echo $row['r_id']; ?>">Edit</a> |
            <a href="delete_recipe.php?id=<?php echo $row['r_id']; ?>" 
               onclick="return confirm('Are you sure you want to delete this recipe?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<br><a href="admin_dashboard.php">⬅ Back</a>
</body>
</html>