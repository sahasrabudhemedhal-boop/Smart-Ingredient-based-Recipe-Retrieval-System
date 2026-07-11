<?php
session_start();
include "../config/db.php";

/* SESSION CHECK */
if(!isset($_SESSION['username']) || $_SESSION['role'] != "user"){
    header("Location: visitor.php");
    exit();
}

if (!isset($_POST['ingredients']) || empty($_POST['ingredients'])) {
    echo "No ingredients entered!";
    exit();
}

$input = strtolower(trim($_POST['ingredients']));
$ingredient_array = explode(",", $input);

$clean_ingredients = [];
foreach ($ingredient_array as $ing) {
    $clean_ingredients[] = trim($ing);
}

// Build WHERE clause for ingredients search
$conditions = [];
$params = [];
foreach ($clean_ingredients as $i => $ingredient) {
    $conditions[] = "LOWER(r.ingredients) LIKE $" . ($i+1);
    $params[] = '%' . strtolower($ingredient) . '%';
}

$whereClause = implode(" OR ", $conditions);

/* ---------------- FILTERS ---------------- */
$filterConditions = [];
$paramIndex = count($params) + 1;

if(isset($_GET['difficulty']) && $_GET['difficulty'] != ""){
    $filterConditions[] = "r.diff_lvl = $" . $paramIndex;
    $params[] = $_GET['difficulty'];
    $paramIndex++;
}

if(isset($_GET['type']) && $_GET['type'] != ""){
    $filterConditions[] = "c.type = $" . $paramIndex;
    $params[] = $_GET['type'];
    $paramIndex++;
}

if(isset($_GET['time']) && $_GET['time'] != ""){
    $filterConditions[] = "r.cook_time <= $" . $paramIndex;
    $params[] = $_GET['time'];
    $paramIndex++;
}

$filterSQL = "";
if(!empty($filterConditions)){
    $filterSQL = " AND " . implode(" AND ", $filterConditions);
}

/* ------------- FINAL QUERY -------------- */
$sql = "SELECT r.*, c.category, c.type 
        FROM recipes r
        LEFT JOIN recipe_category rc ON r.r_id = rc.r_id
        LEFT JOIN category c ON rc.cat_id = c.cat_id
        WHERE ($whereClause) $filterSQL";

$result = pg_query_params($conn, $sql, $params);

if(!$result){
    die("Error executing query: " . pg_last_error($conn));
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Matching Recipes</title>
<style>
body{
    font-family: Arial;
    background:#f4f4f4;
}
.container{
    display:flex;
}
.recipes{
    width:75%;
    padding:20px;
}
.filters{
    width:25%;
    background:white;
    padding:20px;
    border-left:1px solid #ddd;
}
.recipe-card{
    display:flex;
    background:white;
    margin-bottom:20px;
    padding:15px;
    border-radius:8px;
    box-shadow:0px 2px 5px rgba(0,0,0,0.1);
}
.recipe-image{
    width:150px;
    height:120px;
    margin-right:15px;
}
.recipe-image img{
    width:100%;
    height:100%;
    object-fit:cover;
}
</style>
</head>
<body>

<h2 style="margin-left:20px;">Matching Recipes</h2>

<div class="container">

<div class="recipes">

<?php
if(pg_num_rows($result) > 0) {
    while ($row = pg_fetch_assoc($result)) {
?>
<div class="recipe-card">

<div class="recipe-image">
<img src="../images/<?php echo htmlspecialchars($row['image']); ?>.jpg"
onerror="this.src='../images/default.jpg';">
</div>

<div>
<h3>
<a href="recipe_detail.php?r_id=<?php echo $row['r_id']; ?>">
<?php echo htmlspecialchars($row['r_name']); ?>
</a>
</h3>

<p><b>Difficulty:</b> <?php echo $row['diff_lvl']; ?></p>
<p><b>Cook Time:</b> <?php echo $row['cook_time']; ?> mins</p>
<p><b>Type:</b> <?php echo $row['type']; ?></p>
</div>

</div>
<?php
    }
} else {
    echo "<p>No recipes found for given ingredients.</p>";
}
?>

<br>
<a href="ingredient.php">⬅ Back</a>

</div>

<div class="filters">

<h3>Filter Recipes</h3>

<form method="GET">

<label>Difficulty</label><br>
<select name="difficulty">
<option value="">All</option>
<option value="Easy">Easy</option>
<option value="Medium">Medium</option>
<option value="Hard">Hard</option>
</select>

<br><br>

<label>Type</label><br>
<select name="type">
<option value="">All</option>
<option value="Veg">Veg</option>
<option value="Non-Veg">Non-Veg</option>
</select>

<br><br>

<label>Cook Time</label><br>
<select name="time">
<option value="">Any</option>
<option value="20">20</option>
<option value="30">30</option>
<option value="45">45</option>
<option value="60">60</option>
</select>

<br><br>

<input type="hidden" name="ingredients" value="<?php echo htmlspecialchars($input); ?>">

<button type="submit">Apply Filters</button>

</form>

</div>

</div>

</body>
</html>