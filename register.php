<?php
include("db_connect.php");

if(isset($_POST['username'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $profile_pic = "avatar.webp";

    // Password match check
    if($password != $confirm){
        echo "Passwords do not match";
        exit();
    }

    // Insert query
    $sql = "INSERT INTO users(username,email,password,profile_pic)
            VALUES('$username','$email','$password','$profile_pic')";

    mysqli_query($conn,$sql);

  
    echo "<script>alert('Registered Successfully'); window.location='login.html';</script>";
    exit();
}
?>