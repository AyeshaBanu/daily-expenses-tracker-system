<?php
session_start();
include("db_connect.php");

if(isset($_POST['submit'])){

$date = $_POST['date'];
$item = $_POST['item'];
$cost = $_POST['cost'];
$notes = $_POST['notes'];

if($_POST['category'] == "Other"){
    $category = $_POST['other_category'];
} else {
    $category = $_POST['category'];
}

$sql = "INSERT INTO expenses(item, category, cost, date, notes)
VALUES('$item','$category','$cost','$date','$notes')";

if(mysqli_query($conn,$sql)){
    header("Location: manage_expense.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Expense</title>

<link rel="stylesheet" href="sidebar2.css">  
<link rel="stylesheet" href="addexpense.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<?php include("sidebar1.php"); ?>

<h2>Expenses</h2>
<a href="dashboard.php"><i class="fa fa-home"></i>Dashboard</a>
<a href="add_expense.php"><i class="fa fa-plus-circle"></i>Add Expense</a>
<a href="manage_expense.php"><i class="fa fa-list"></i>Manage Expense</a>

<h2>Reports</h2>
<a href="daywise_expense.php"><i class="fa fa-calendar-day"></i>Daywise Report</a>
<a href="monthwise_expense.php"><i class="fa fa-calendar-alt"></i>Monthly Report</a>
<a href="yearwise_expense.php"><i class="fa fa-chart-line"></i>Yearwise Report</a>

<h2>Account</h2>
<a href="profile.php"><i class="fa fa-user"></i>Profile</a>
<a href="change_password.php"><i class="fa fa-key"></i>Change Password</a>
<a href="logout.php"><i class="fa fa-sign-out-alt"></i>Logout</a>

</div>

<!-- MAIN -->
<div class="main">

<div class="container">
<h2><i class="fa fa-plus-circle"></i> <u>Add Expense</u></h2>

<form method="POST">

<label>Date:</label>
<input type="date" name="date" required><br>

<label>Category:</label>
<select name="category" id="category" onchange="checkCategory()" required>
    <option value="">Select Category</option>
    <option value="Food">Food</option>
    <option value="Bills">Bills</option>
    <option value="Education">Education</option>
    <option value="Travel">Travel</option>
    <option value="Shopping">Shopping</option>
    <option value="Health">Health</option>
    <option value="Entertainment">Entertainment</option>
    <option value="Other">Other</option>
</select><br>

<input type="text" name="other_category" id="otherCategory"
placeholder="Enter your category"
style="display:none;">

<label>Item:</label>
<input type="text" name="item" required><br>

<label>Cost:</label>
<input type="number" name="cost" required><br>

<label>Notes:</label>
<input type="text" name="notes"><br><br>

<button type="submit" name="submit">
    <i class="fa fa-plus"></i> Add Expense
</button>

</form>
</div>

</div>

<script>
function checkCategory(){
    let cat = document.getElementById("category").value;
    let other = document.getElementById("otherCategory");

    if(cat === "Other"){
        other.style.display = "block";
        other.required = true;
    } else {
        other.style.display = "none";
        other.required = false;
    }
}
</script>

</body>
</html>