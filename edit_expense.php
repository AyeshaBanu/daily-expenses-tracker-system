<?php
include("db_connect.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM expenses WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$date = $_POST['date'];
$item = $_POST['item'];
$cost = $_POST['cost'];
$notes = $_POST['notes'];

if($_POST['category'] == "Other"){
    $category = $_POST['other_category'];
} else {
    $category = $_POST['category'];
}

$sql = "UPDATE expenses SET 
item='$item',
category='$category',
cost='$cost',
date='$date',
notes='$notes'
WHERE id=$id";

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
<title>Edit Expense</title>
<link rel="stylesheet" href="sidebar2.css">
<link rel="stylesheet" href="editexpense.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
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


<div class="container">

<h2><i class="fa fa-edit"></i> <u>Edit Expense</u></h2>

<form method="POST">

<label>Date:</label>
<input type="date" name="date" value="<?php echo $row['date']; ?>" required><br><br>

<label>Category:</label>
<select name="category" id="category" onchange="checkCategory()" required>
    <option value="">Select Category</option>

    <?php
    $categories = ["Food","Bills","Education","Travel","Shopping","Health","Entertainment"];
    foreach($categories as $cat){
        if($row['category'] == $cat){
            echo "<option value='$cat' selected>$cat</option>";
        } else {
            echo "<option value='$cat'>$cat</option>";
        }
    }

    if(!in_array($row['category'], $categories)){
        echo "<option value='Other' selected>Other</option>";
    } else {
        echo "<option value='Other'>Other</option>";
    }
    ?>
</select>

<input type="text" name="other_category" id="otherCategory"
placeholder="Enter your category"
value="<?php 
if(!in_array($row['category'], $categories)) {
    echo $row['category'];
}
?>"
style="display: <?php 
echo (!in_array($row['category'], $categories)) ? 'block' : 'none'; 
?>;"><br><br>

<label>Item:</label>
<input type="text" name="item" value="<?php echo $row['item']; ?>" required><br><br>

<label>Cost:</label>
<input type="number" name="cost" value="<?php echo $row['cost']; ?>" required><br><br>

<label>Notes:</label>
<input type="text" name="notes" value="<?php echo $row['notes']; ?>"><br><br><br>

<button name="update">
    <i class="fa fa-edit"></i> Update Expense
</button>

</form>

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