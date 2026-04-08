<?php
session_start();
include("db_connect.php");

if(isset($_POST['username'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE username='$username' 
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $row['username'];
        $_SESSION['id'] = $row['id'];
        $_SESSION['profile_pic'] = $row['profile_pic'];
        $_SESSION['email'] = $row['email'];

        header("Location: dashboard.php");
        exit();

    } else {
        
        echo "<script>alert('Invalid Username or Password'); window.location='login.html';</script>";
    }
}
?>