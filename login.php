<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Query admin users (case-insensitive)
    $sql = 'SELECT * FROM "user" 
            WHERE username ILIKE $1 
            AND password = $2 
            AND user_type ILIKE $3';

    $result = pg_query_params($conn, $sql, array($username, $password, 'admin'));

    if(pg_num_rows($result) == 1){
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "admin";

        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Admin Credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <input type="submit" name="login" value="Login">
</form>

</body>
</html>