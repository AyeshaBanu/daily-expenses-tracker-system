<?php
include("db_connect.php");

if(isset($_POST['username']) && isset($_POST['password'])){
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "UPDATE users SET password='$password' WHERE username='$username'";

    if(mysqli_query($conn, $sql)){
        
        //  Direct redirect
        header("Location: login.html");
        exit();

    } else {
        echo "Error updating password";
    }
}
?>