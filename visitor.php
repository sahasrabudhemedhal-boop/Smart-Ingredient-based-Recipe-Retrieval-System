<?php
session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];

    $_SESSION['username'] = $username;
    $_SESSION['role'] = "user";

    header("Location: /recipe_finder/pages/user_dashboard.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Login</title>
</head>
<body>

<h2>Visitor Login</h2>

<form method="POST">

Username:<br>
<input type="text" name="username" required><br><br>

Password:<br>
<input type="password" name="password" required><br><br>

<input type="submit" name="login" value="Login">

</form>

</body>
</html>