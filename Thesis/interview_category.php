<?php
// interview-category.php
// Optional: protect page (uncomment if using login sessions)
// session_start();
// if(!isset($_SESSION['user_id'])){
//     header("Location: login.php");
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Choose Interview Category</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    background: linear-gradient(to bottom, #dbe3f1, #cfd8e6);
    min-height:100vh;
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
    text-align:center;
    font-size:42px;
    margin-bottom:10px;
}

.subtitle{
    text-align:center;
    font-size:20px;
    color:#333;
    margin-bottom:50px;
}

.card-container{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    margin-bottom:40px;
}

.card{
    width:320px;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    background:white;
    transition:0.3s ease;
}

.card:hover{
    transform:translateY(-8px);
}

.card-header{
    padding:25px;
    color:white;
}

.card-header i{
    font-size:28px;
    margin-bottom:15px;
}

.card-header h3{
    font-size:22px;
    margin-bottom:8px;
}

.card-body{
    padding:20px;
    background:#f7f7f7;
}

.card-body ul{
    margin-left:18px;
    margin-bottom:20px;
}

.card-body li{
    margin-bottom:8px;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    background:#23216f;
    color:white;
    transition:0.3s ease;
}

.btn:hover{
    background:#18165c;
}

/* Specific Colors */
.it{
    background:linear-gradient(to right, #5f75e6, #4a5ed9);
}
.customer{
    background:linear-gradient(to right, #00ff2a, #27c94f);
}
.office{
    background:linear-gradient(to right, #4a5ed9, #9a3be1);
}

/* Info Box */
.info-box{
    background:#f2f2f2;
    padding:25px;
    border-radius:10px;
    max-width:1000px;
    margin:0 auto;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.info-box h3{
    margin-bottom:15px;
}

.info-box ul{
    margin-left:20px;
}

.info-box li{
    margin-bottom:10px;
}
</style>
</head>

<body>

<a href="dashboard.php" class="back-link">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

<h1>Choose Your Interview Category</h1>
<p class="subtitle">Select the job role you'd like to practice for</p>

<div class="card-container">

    <!-- IT Position -->
    <div class="card">
        <div class="card-header it">
            <i class="fa fa-code"></i>
            <h3>IT Position</h3>
            <p>Software development, system administration, and technical roles</p>
        </div>
        <div class="card-body">
            <strong>Sample Questions</strong>
            <ul>
                <li>Tell me about your programming experience</li>
                <li>How do you handle debugging issues?</li>
                <li>What programming languages are you familiar with?</li>
            </ul>
            <button class="btn" onclick="startInterview('it')">Start Interview</button>
        </div>
    </div>

    <!-- Customer Service -->
    <div class="card">
        <div class="card-header customer">
            <i class="fa fa-headset"></i>
            <h3>Customer Service</h3>
            <p>Customer support, client relations, and service roles</p>
        </div>
        <div class="card-body">
            <strong>Sample Questions</strong>
            <ul>
                <li>How do you handle a difficult customer?</li>
                <li>Describe a time you went above and beyond.</li>
                <li>How do you prioritize multiple customers?</li>
            </ul>
            <button class="btn" onclick="startInterview('customer')">Start Interview</button>
        </div>
    </div>

    <!-- Office Admin -->
    <div class="card">
        <div class="card-header office">
            <i class="fa fa-file-alt"></i>
            <h3>Office Administration</h3>
            <p>Administrative, organizational, and office management roles</p>
        </div>
        <div class="card-body">
            <strong>Sample Questions</strong>
            <ul>
                <li>How do you organize and prioritize tasks?</li>
                <li>What software are you proficient with?</li>
                <li>How do you handle confidential information?</li>
            </ul>
            <button class="btn" onclick="startInterview('office')">Start Interview</button>
        </div>
    </div>

</div>

<div class="info-box">
    <h3>Before you begin:</h3>
    <ul>
        <li>✔ Make sure you're in a quiet environment with good lighting</li>
        <li>✔ Allow camera and microphone access when prompted</li>
        <li>✔ The interview will take approximately 10-15 minutes</li>
    </ul>
</div>

<script>
function startInterview(category){
    // Redirect to interview page with selected category
    window.location.href = "interview.php?category=" + category;
}
</script>

</body>
</html>
