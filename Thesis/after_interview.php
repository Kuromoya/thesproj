<?php
$data = json_decode(file_get_contents("report_data.json"), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interview Evaluation Report</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<style>
    body {
    font-family: Arial, sans-serif;
    background: #eef2ff;
}

.container {
    width: 650px;
    margin: 30px auto;
}

.back {
    display: inline-block;
    margin-bottom: 10px;
    text-decoration: none;
    color: #333;
}

.header {
    display: flex;
    gap: 15px;
    background: linear-gradient(90deg, #3b82f6, #9333ea);
    color: #fff;
    padding: 20px;
    border-radius: 12px;
}

.header .icon {
    font-size: 32px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    margin-top: 15px;
    box-shadow: 0 5px 12px rgba(0,0,0,0.08);
}

.center {
    text-align: center;
}

.circle {
    width: 140px;
    height: 140px;
    margin: 15px auto;
    border-radius: 50%;
    border: 10px solid #9333ea;
    display: flex;
    flex-direction: column;
    justify-content: center;
    font-size: 28px;
    color: #22c55e;
}

.circle small {
    font-size: 14px;
    color: #555;
}

.badge {
    background: #86efac;
    color: #166534;
    padding: 6px 18px;
    border-radius: 20px;
    font-size: 14px;
}

.grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.progress-card {
    border: 1px solid #ddd;
    padding: 12px;
    border-radius: 10px;
}

.label {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.progress {
    height: 10px;
    background: #e5e7eb;
    border-radius: 6px;
    overflow: hidden;
    margin-top: 6px;
}

.progress div {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #9333ea);
}

.feedback {
    padding: 15px;
    border-radius: 10px;
    margin-top: 10px;
}

.feedback.positive {
    background: #dcfce7;
    border-left: 5px solid #22c55e;
}

.feedback.improvement {
    background: #bae6fd;
    border-left: 5px solid #2563eb;
}

.home-btn {
    display: block;
    width: fit-content;
    margin: 25px auto;
    padding: 12px 24px;
    background: linear-gradient(90deg, #3b82f6, #9333ea);
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
}

</style>

<div class="container">
    <a class="back" href="#">← Back to Dashboard</a>

    <!-- Header -->
    <div class="header">
        <div class="icon">🏅</div>
        <div>
            <h1>Interview Evaluation Report</h1>
            <p><?= $data["position"] ?></p>
            <small>📅 <?= $data["date"] ?> &nbsp;&nbsp; ✔ <?= $data["questions"] ?> Questions answered</small>
        </div>
    </div>

    <!-- Overall Performance -->
    <div class="card center">
        <h2>Overall Performance</h2>

        <div class="circle" data-score="<?= $data["overall_score"] ?>">
            <span><?= $data["overall_score"] ?></span>
            <small>out of 100</small>
        </div>

        <span class="badge"><?= $data["rating"] ?></span>
    </div>

    <!-- Score Breakdown -->
    <div class="card">
        <h3>Score Breakdown</h3>
        <p><?= $data["summary"] ?></p>
    </div>

    <!-- Skills Assessment -->
    <div class="card">
        <h3>Skills Assessment</h3>
        <p><?= $data["skills_summary"] ?></p>
    </div>

    <!-- Detailed Assessment -->
    <div class="card">
        <h3>Detailed Assessment</h3>

        <div class="grid">
            <?php foreach ($data["details"] as $skill => $value): ?>
            <div class="progress-card">
                <div class="label">
                    <?= ucfirst($skill) ?>
                    <span><?= $value ?>%</span>
                </div>
                <div class="progress">
                    <div style="width:<?= $value ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- AI Feedback -->
    <div class="card">
        <h3>AI Feedback</h3>

        <div class="feedback positive">
            <strong>Strengths</strong>
            <ul>
                <?php foreach ($data["strengths"] as $item): ?>
                    <li><?= $item ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="feedback improvement">
            <strong>Areas for Improvement</strong>
            <ul>
                <?php foreach ($data["improvements"] as $item): ?>
                    <li><?= $item ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <a href="#" class="home-btn">🏠 Return to Home</a>
</div>

<script src="assets/script.js"></script>
</body>
</html>
