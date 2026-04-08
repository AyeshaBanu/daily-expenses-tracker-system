<?php
session_start();
include("db_connect.php");

// login check
if(!isset($_SESSION['id'])){
    echo "Session not found";
    exit();
}

$id = $_SESSION['id'];
$message = "";


if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET username='$name', email='$email' WHERE id='$id'");

    $_SESSION['username'] = $name;

    $message = "Your profile has been updated successfully";
}

// fetch user
$sql = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<link rel="stylesheet" href="sidebar2.css">  
<link rel="stylesheet" href="profile.css">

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

<h2><i class="fa fa-user"></i><u>Profile</u></h2>

<?php if($message != ""){ ?>
    <p style="color:green; font-weight:bold;">
        <?php echo $message; ?>
    </p>
<?php } ?>

<form method="POST">

<label>Name:</label>
<input type="text" name="name" value="<?php echo $row['username'] ?? ''; ?>"><br><br>

<label>Email:</label>
<input type="email" name="email" value="<?php echo $row['email'] ?? ''; ?>"><br><br>

<button type="submit" name="update">Update</button>

</form>

</div>

</div>

</body>
</html>