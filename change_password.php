<?php
session_start();
include("db_connect.php");

// login check
if(!isset($_SESSION['id'])){
    header("Location: login.html");
    exit();
}

$id = $_SESSION['id'];
$msg = "";

// password change
if(isset($_POST['change'])){
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    $result = mysqli_query($conn, "SELECT password FROM users WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);

    if($row['password'] == $old){
        mysqli_query($conn, "UPDATE users SET password='$new' WHERE id='$id'");
        $msg = "Password changed successfully";
    } else {
        $msg = "Old password incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>

<link rel="stylesheet" href="sidebar2.css">   
<link rel="stylesheet" href="changepassword.css">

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

<h2><i class="fa fa-key"></i><u>Change Password</u></h2>

<?php if($msg != ""){ ?>
    <p style="color:green; font-weight:bold;">
        <?php echo $msg; ?>
    </p>
<?php } ?>

<form method="POST">

<label>Old Password:</label>
<input type="password" name="old_password" required><br><br>

<label>New Password:</label>
<input type="password" name="new_password" required><br><br>

<button type="submit" name="change">Change Password</button>

</form>

</div>

</div>

</body>
</html>