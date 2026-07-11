<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['username']) || $_SESSION['role'] != "admin"){
    header("Location: admin_login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $result = pg_query_params($conn, "DELETE FROM recipes WHERE r_id=$1", [$id]);

    if($result){
        header("Location: view_recipes.php");
        exit();
    } else {
        echo "Error deleting recipe: " . pg_last_error($conn);
    }
}
?>