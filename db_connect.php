<!-- db_connect.php database se connection karta hai, aur register.php aur login.php us connection ka use karke database me data store ya check karta hai -->

<?php
$conn = mysqli_connect("localhost","root","","expense_tracker");

if(!$conn){
    die("Connection failed");
}
?>