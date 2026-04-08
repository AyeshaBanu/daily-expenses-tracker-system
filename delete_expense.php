<!-- Ye file database se expense delete karne ke liye use hoti hai.

Manage Expenses page par jab user Delete click karta hai,
to expense ka ID is page ko bheja jata hai.

PHP us ID ke basis par database se expense delete karta hai
aur phir user ko wapas manage_expense.php page par redirect kar deta hai. -->



<?php

include("db_connect.php");

$id = $_GET['id'];

$sql = "DELETE FROM expenses WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: manage_expense.php");

?>