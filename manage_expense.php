<?php
include("db_connect.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Expenses</title>

<link rel="stylesheet" href="sidebar2.css"> 
<link rel="stylesheet" href="manageexpense.css"> 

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

<!-- MAIN CONTENT -->
<div class="main">

<h2><i class="fa fa-list"></i> <u>All Expenses</u></h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Item</th>
<th>Category</th>
<th>Cost</th>
<th>Date</th>
<th>Notes</th>
<th>Action</th>
</tr>

<?php
$sql = "SELECT * FROM expenses";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['item']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['cost']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['notes']; ?></td>

<td>
<a href="edit_expense.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_expense.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>