<?php
include("db_connect.php");

$sql = "SELECT MONTH(date) AS month, SUM(cost) AS total 
        FROM expenses 
        GROUP BY MONTH(date)";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Monthly Expense Report</title>

<link rel="stylesheet" href="sidebar2.css">
<link rel="stylesheet" href="monthwise.css">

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

<h2><i class="fa fa-calendar-alt"></i> <u>Monthly Expense Report</u></h2>

<table border="1" cellpadding="10">

<tr>
<th>Month</th>
<th>Total Expense</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['month']; ?></td>
<td>₹<?php echo $row['total']; ?></td>
</tr>

<?php } ?>

</table>
</div>
</body>
</html>