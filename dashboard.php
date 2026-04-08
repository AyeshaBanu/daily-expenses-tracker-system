
<?php
session_start();
include("db_connect.php");


$total=0; $today=0; $month=0; $year=0;
$q1="SELECT SUM(cost) AS total FROM expenses";
$r1=mysqli_query($conn,$q1);

if(!$r1){
    die("Error: ".mysqli_error($conn));
}

$row1=mysqli_fetch_assoc($r1);
$total=$row1['total'] ?? 0;

$q2="SELECT SUM(cost) AS today FROM expenses WHERE DATE(date)=CURDATE()";
$r2=mysqli_query($conn,$q2);

if(!$r2){
    die("Error: ".mysqli_error($conn));
}

$row2=mysqli_fetch_assoc($r2);
$today=$row2['today'] ?? 0;

$q3="SELECT SUM(cost) AS month FROM expenses 
WHERE MONTH(date)=MONTH(CURDATE()) AND YEAR(date)=YEAR(CURDATE())";
$r3=mysqli_query($conn,$q3);

if(!$r3){
    die("Error: ".mysqli_error($conn));
}

$row3=mysqli_fetch_assoc($r3);
$month=$row3['month'] ?? 0;

$q4="SELECT SUM(cost) AS year FROM expenses WHERE YEAR(date)=YEAR(CURDATE())";
$r4=mysqli_query($conn,$q4);

if(!$r4){
    die("Error: ".mysqli_error($conn));
}

$row4=mysqli_fetch_assoc($r4);
$year=$row4['year'] ?? 0;

/* CATEGORY */
$cat_result=mysqli_query($conn,"
SELECT category, SUM(cost) AS total 
FROM expenses 
GROUP BY category 
ORDER BY category
");

$categories=[];
$amounts=[];

while($r=mysqli_fetch_assoc($cat_result)){
    $categories[]=$r['category'];
    $amounts[]=$r['total'];
}

/* BUDGET */
$budget=5000;
$percentage=($month/$budget)*100;

$color="#4caf50";
$msg="✅ Safe";
if($percentage>=80 && $percentage<95){
    $color="#ff9800";
    $msg="⚠️ Warning!";
}
else if($percentage>=95){
    $color="#c40d00";
    $msg="⚠️ Exceeded!";
}

/* EXTRA */
$avg=($month>0)?($month/date("d")):0;
$saving=$budget-$month;

$top_res=mysqli_query($conn,"
SELECT category,SUM(cost) total FROM expenses 
GROUP BY category ORDER BY total DESC LIMIT 1");

if(!$top_res){
    die("Error: ".mysqli_error($conn));
}

$top=mysqli_fetch_assoc($top_res);


/* MONTHLY */
$m_res=mysqli_query($conn,"SELECT MONTH(date)m,SUM(cost)total FROM expenses 
WHERE YEAR(date)=YEAR(CURDATE()) GROUP BY m ORDER BY m");
$months=[]; $totals=[];
while($r=mysqli_fetch_assoc($m_res)){
    $months[]=date("M",mktime(0,0,0,$r['m'],1));
    $totals[]=$r['total'];
}

/* YEARLY */
$y_res=mysqli_query($conn,"SELECT YEAR(date)y,SUM(cost)total FROM expenses GROUP BY y");
$years=[]; $year_totals=[];
while($r=mysqli_fetch_assoc($y_res)){
    $years[]=$r['y'];
    $year_totals[]=$r['total'];
}

/* WEEKLY */
$w_res=mysqli_query($conn,"SELECT WEEK(date)w,SUM(cost)total FROM expenses 
WHERE YEAR(date)=YEAR(CURDATE()) GROUP BY w");
$weeks=[]; $week_totals=[];
while($r=mysqli_fetch_assoc($w_res)){
    $weeks[]="Week ".$r['w'];
    $week_totals[]=$r['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<!--  SIDEBAR  -->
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

<div class="topbar">
<button class="menu-btn" onclick="toggleSidebar()">☰</button>
<h1>📊 Dashboard</h1>
<button class="dark-btn" onclick="toggleDarkMode()">🌙</button>
</div>

<h2>👋 Welcome, <?php echo $_SESSION['username']; ?></h2>

<div class="cards-container">

<div class="card">
<h3><i class="fa fa-wallet"></i> Total Expense</h3>
<p>₹ <?php echo $total;?></p>
<small>All-time spending</small>
</div>


<!-- cards -->
<div class="card">
<h3><i class="fa fa-calendar-day"></i> Today Expense</h3>
<p>₹ <?php echo $today;?></p>
<small>Today's total spending</small>
</div>

<div class="card">
<h3><i class="fa fa-calendar-alt"></i> Monthly Expense</h3>
<p>₹ <?php echo $month;?></p>
<small>This month's spending</small>
</div>

<div class="card">
<h3><i class="fa fa-chart-line"></i> Yearly Expense</h3>
<p>₹ <?php echo $year;?></p>
<small>Total for this year</small>
</div>

<div class="card">
<h3><i class="fa fa-calculator"></i> Daily Average</h3>
<p>₹ <?php echo round($avg);?></p>
<small>Average per day</small>
</div>

<div class="card">
<h3><i class="fa fa-piggy-bank"></i> Savings</h3>
<p>₹ <?php echo $saving;?></p>
<small>Remaining budget</small>
</div>

<div class="card">
<h3><i class="fa fa-trophy"></i> Top Category</h3>
<p><?php 
if($top){
    echo $top['category'];
    } else {
        echo "No Top Category";
        }?></p>
<small>Highest spending category</small>
</div>

</div>

<div class="alert-box card">
<h3><i class="fa fa-wallet"></i> <u>Budget</u></h3>
<p><?php echo round($percentage);?>%</p>
<p><?php echo $msg;?></p>
<div class="progress-bar">
<div class="progress" style="width:<?php echo $percentage;?>%;background:<?php echo $color;?>"></div>
</div>
</div>


<!--  RECENT + PIE BACK -->

<div class="dashboard-bottom">

<div class="recent-expenses">
<h3><i class="fa fa-clock"></i> <u>Recent Expenses</u></h3>
<table>
<tr><th>Date</th><th>Item</th><th>Amount</th></tr>
<?php
$res=mysqli_query($conn,"SELECT date,item,cost FROM expenses ORDER BY date DESC LIMIT 5");
while($r=mysqli_fetch_assoc($res)){
echo "<tr><td>{$r['date']}</td><td>{$r['item']}</td><td>₹{$r['cost']}</td></tr>";
}
?>
</table>
</div>

<div class="chart-box1">
<h3><i class="fa fa-layer-group"></i> <u>Category Chart</u></h3>
<canvas id="pieChart"></canvas>
</div>

</div>

<!-- LINE CHART -->
<div class="chart-box2">
<h3><i class="fa fa-signal"></i> <u>Trend</u></h3>

<button onclick="showWeekly()">Weekly</button>
<button onclick="showMonthly()">Monthly</button>
<button onclick="showYearly()">Yearly</button>


<canvas id="lineChart"></canvas>
</div>

</div>

<script>

/* ================= PIE CHART ================= */
new Chart(document.getElementById('pieChart'),{
    type:'pie',
    data:{
        labels:<?php echo json_encode($categories);?>,
        datasets:[{
            data:<?php echo json_encode($amounts);?>,

            /* COLORS */
            backgroundColor:[
                '#2563eb',
                '#10b981',
                '#f59e0b',
                '#ef4444',
                '#6366f1',
                '#14b8a6'
            ]
        }]
    },

    
    options:{
        plugins:{
            legend:{
                labels:{
                    color:'#000000',   //  text color
                    font:{
                        size:12
                        
                    },
                    padding:7
                }
            },
            tooltip:{
                callbacks:{
                    label:function(context){
                        return context.label + ": ₹" + context.raw;
                    }
                }
            }
        }
    }
});


/* ================= LINE CHART ================= */
let chart=new Chart(document.getElementById('lineChart'),{
    type:'line',
    data:{
        labels:<?php echo json_encode($months);?>,
        datasets:[{
            label:'Expenses₹',
            data:<?php echo json_encode($totals);?>,
            borderColor:'#2563eb',
            backgroundColor:'rgba(37,99,235,0.1)',
            tension:0.4
        }]
    },


    options:{
        plugins:{
            legend:{
                labels:{
                    color:'#1e293b',
                    font:{
                        size:14
                    }
                }
            }
        },
        scales:{
            x:{
                ticks:{
                    color:'#000000',   // x-axis text color
                    font:{
                        size:13     //  size
                    }
                }
            },
            y:{
                ticks:{
                    color:'#000',   //  y-axis text color
                    font:{
                        size:13
                    }
                }
            }
        }
    }
});



/* ================= FILTER BUTTONS ================= */
function showWeekly(){
    chart.data.labels=<?php echo json_encode($weeks);?>;
    chart.data.datasets[0].data=<?php echo json_encode($week_totals);?>;
    chart.update();
}

function showMonthly(){
    chart.data.labels=<?php echo json_encode($months);?>;
    chart.data.datasets[0].data=<?php echo json_encode($totals);?>;
    chart.update();
}

function showYearly(){
    chart.data.labels=<?php echo json_encode($years);?>;
    chart.data.datasets[0].data=<?php echo json_encode($year_totals);?>;
    chart.update();
}


/* ================= DARK MODE ================= */
function toggleDarkMode(){
    document.body.classList.toggle("dark-mode");
}


/* ================= SIDEBAR ================= */
function toggleSidebar(){
    document.querySelector(".sidebar").classList.toggle("active");
}
</script>

</body>
</html>