<?php
// interview-history.php

// Uncomment when using login system
// session_start();
// if(!isset($_SESSION['user_id'])){
//     header("Location: login.php");
//     exit();
// }

// ===== SAMPLE DATA (Replace with database later) =====
$totalInterviews = 0;
$averageScore = 0;
$bestScore = 0;

// Example: If you later connect to DB, calculate values here.
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interview History</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:linear-gradient(to bottom, #dbe3f1, #cfd8e6);
    min-height:100vh;
    padding:40px;
}

/* Back Link */
.back-link{
    text-decoration:none;
    color:#000;
    font-weight:500;
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-bottom:30px;
}

/* Title */
h1{
    font-size:40px;
    margin-bottom:8px;
}

.subtitle{
    color:#333;
    margin-bottom:40px;
}

/* Stats Cards */
.stats-container{
    display:flex;
    gap:25px;
    flex-wrap:wrap;
    margin-bottom:40px;
}

.stat-card{
    flex:1;
    min-width:250px;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.15);
    display:flex;
    align-items:center;
    gap:15px;
    transition:0.3s ease;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-icon{
    width:55px;
    height:55px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    color:white;
}

.blue{ background:#5f75e6; }
.green{ background:#59c36a; }
.purple{ background:#b58ac9; }

.stat-info h3{
    font-size:14px;
    font-weight:500;
    color:#555;
}

.stat-info h2{
    font-size:28px;
    margin-top:5px;
}

/* Evaluation Box */
.evaluation-box{
    background:white;
    border-radius:12px;
    padding:30px;
    box-shadow:0 6px 18px rgba(0,0,0,0.15);
    min-height:300px;
}

.evaluation-box h3{
    margin-bottom:25px;
}

.empty-state{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#555;
    height:200px;
}

.empty-state i{
    font-size:60px;
    margin-bottom:15px;
    color:#bbb;
}

.empty-state h4{
    font-size:18px;
    margin-bottom:5px;
}

@media(max-width:768px){
    .stats-container{
        flex-direction:column;
    }
}
</style>
</head>

<body>

<a href="dashboard.php" class="back-link">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

<h1>Interview History</h1>
<p class="subtitle">Track your progress and review past evaluations</p>

<!-- Stats Section -->
<div class="stats-container">

    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa fa-file-alt"></i>
        </div>
        <div class="stat-info">
            <h3>Total Interviews</h3>
            <h2><?php echo $totalInterviews; ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3>Average Score</h3>
            <h2><?php echo $averageScore; ?>%</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fa fa-award"></i>
        </div>
        <div class="stat-info">
            <h3>Best Score</h3>
            <h2><?php echo $bestScore; ?>%</h2>
        </div>
    </div>

</div>

<!-- Evaluation List -->
<div class="evaluation-box">
    <h3>All Evaluations</h3>

    <?php if($totalInterviews == 0): ?>
        <div class="empty-state">
            <i class="fa fa-file-circle-xmark"></i>
            <h4>No Interviews Yet</h4>
            <p>Start your first interview to see your evaluations here</p>
        </div>
    <?php else: ?>
        <!-- Future: Display interviews table here -->
        <table width="100%" border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Score</th>
                <th>Action</th>
            </tr>
            <!-- Loop data here later -->
        </table>
    <?php endif; ?>

</div>

</body>
</html>
