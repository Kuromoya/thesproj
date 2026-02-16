<?php
// interview-history.php

// ===== SAMPLE DATA (Replace with Database Later) =====
$interviews = [
    [
        "category" => "IT",
        "date" => "01/27/2026",
        "questions" => 5,
        "score" => 86,
        "communication" => 80,
        "confidence" => 93,
        "relevance" => 87,
        "clarity" => 76
    ]
];

// ===== CALCULATIONS =====
$totalInterviews = count($interviews);

$averageScore = 0;
$bestScore = 0;
$scores = [];

if($totalInterviews > 0){
    $sum = 0;
    foreach($interviews as $i){
        $sum += $i['score'];
        $scores[] = $i['score'];
        if($i['score'] > $bestScore){
            $bestScore = $i['score'];
        }
    }
    $averageScore = round($sum / $totalInterviews);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interview History</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:linear-gradient(to bottom, #dbe3f1, #cfd8e6);
    padding:40px;
}

.back-link{
    text-decoration:none;
    color:#000;
    font-weight:500;
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-bottom:30px;
}

h1{
    font-size:38px;
}

.subtitle{
    margin-bottom:40px;
    color:#333;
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
    color:#555;
}

.stat-info h2{
    font-size:28px;
    margin-top:5px;
}

/* Boxes */
.box{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.15);
    margin-bottom:30px;
}

.box h3{
    margin-bottom:20px;
}

/* Evaluation Card */
.eval-card{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f8f8f8;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.eval-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.eval-icon{
    width:50px;
    height:50px;
    background:#77b5d9;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:20px;
}

.eval-details small{
    color:#555;
}

.eval-score{
    text-align:right;
}

.eval-score h2{
    font-size:26px;
}

.eval-score small{
    font-size:12px;
    color:#444;
    display:block;
}

@media(max-width:768px){
    .stats-container{
        flex-direction:column;
    }

    .eval-card{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .eval-score{
        text-align:left;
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

<!-- Stats -->
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-file-alt"></i></div>
        <div class="stat-info">
            <h3>Total Interviews</h3>
            <h2><?php echo $totalInterviews; ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-chart-line"></i></div>
        <div class="stat-info">
            <h3>Average Score</h3>
            <h2><?php echo $averageScore; ?>%</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-award"></i></div>
        <div class="stat-info">
            <h3>Best Score</h3>
            <h2><?php echo $bestScore; ?>%</h2>
        </div>
    </div>
</div>

<!-- Performance Chart -->
<div class="box">
    <h3>Performance Trend</h3>
    <canvas id="performanceChart"></canvas>
</div>

<!-- Evaluations -->
<div class="box">
    <h3>All Evaluations</h3>

    <?php foreach($interviews as $i): ?>
        <div class="eval-card">
            <div class="eval-left">
                <div class="eval-icon">
                    <i class="fa fa-laptop-code"></i>
                </div>
                <div class="eval-details">
                    <strong><?php echo $i['category']; ?></strong><br>
                    <small><?php echo $i['date']; ?> | <?php echo $i['questions']; ?> Questions</small>
                </div>
            </div>

            <div class="eval-score">
                <h2><?php echo $i['score']; ?>%</h2>
                <small>comm: <?php echo $i['communication']; ?>% &nbsp; conf: <?php echo $i['confidence']; ?>%</small>
                <small>rele: <?php echo $i['relevance']; ?>% &nbsp; clar: <?php echo $i['clarity']; ?>%</small>
            </div>
        </div>
        <br>
    <?php endforeach; ?>

</div>

<script>
const ctx = document.getElementById('performanceChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_map(function($k){ return "Interview " . ($k+1); }, array_keys($scores))); ?>,
        datasets: [{
            label: 'Score (%)',
            data: <?php echo json_encode($scores); ?>,
            borderColor: '#5f75e6',
            backgroundColor: 'rgba(95,117,230,0.2)',
            tension: 0.3,
            fill: true,
            pointRadius: 5
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});
</script>

</body>
</html>
