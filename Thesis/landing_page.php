<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>shAI</title>

<style>

body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f5f5f9;
    scroll-behavior:smooth;
}

/* ===== HEADER FROM FIRST PROMPT ===== */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
    background:white;
    border-bottom:2px solid #e6e6e6;
    position:sticky;
    top:0;
    z-index:100;
}

.logo{
    font-weight:bold;
    font-size:22px;
    color:#5b5be0;
}

/* UPDATED SIGN IN BUTTON */
.signin-btn{
    background:linear-gradient(45deg,#6a5af9,#b845ff);
    color:white;
    padding:8px 18px;
    border-radius:20px;
    text-decoration:none;
    display:inline-block;
    cursor:pointer;
}

/* ===== HERO ===== */
.hero{
    text-align:center;
    padding:90px 20px;
}

.badge{
    background:#e9e7ff;
    color:#5b5be0;
    padding:8px 18px;
    border-radius:20px;
    display:inline-block;
}

.hero h1{
    font-size:48px;
}

.highlight{
    color:#6a5af9;
}

.hero p{
    max-width:600px;
    margin:auto;
    color:#555;
}

.buttons{
    margin-top:30px;
}

.btn-primary{
    background:linear-gradient(45deg,#6a5af9,#b845ff);
    color:white;
    padding:12px 28px;
    border:none;
    border-radius:8px;
    margin-right:10px;
    cursor:pointer;
}

.btn-secondary{
    padding:12px 28px;
    border-radius:8px;
    border:1px solid #ccc;
    background:white;
}

/* ===== STATS ===== */
.stats{
    display:flex;
    justify-content:center;
    gap:80px;
    margin-top:60px;
}

/* ===== GENERAL SECTION ===== */
.section{
    padding:80px 40px;
    text-align:center;
}

/* ===== CARDS ===== */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-top:40px;
}

.card{
    padding:25px;
    border-radius:15px;
    text-align:left;
}

.blue{background:#dbe4ff;}
.red{background:#f7dede;}
.green{background:#dff5e3;}

/* ===== HOW IT WORKS ===== */
.steps{
    background:#dcdcf7;
}

.step-container{
    display:flex;
    justify-content:center;
    gap:100px;
    margin-top:40px;
}

.circle{
    width:60px;
    height:60px;
    border-radius:50%;
    background:linear-gradient(45deg,#6a5af9,#b845ff);
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    font-size:22px;
}

/* ===== CONFIDENCE ===== */
.confidence{
    display:flex;
    flex-wrap:wrap;
    justify-content:space-between;
    align-items:center;
}

.confidence-text{
    max-width:500px;
}

.performance-box{
    background:linear-gradient(45deg,#6a5af9,#b845ff);
    padding:20px;
    border-radius:10px;
    color:white;
}

/* ===== CTA ===== */
.cta{
    background:linear-gradient(45deg,#4c60ff,#a836ff);
    color:white;
}

.cta button{
    margin-top:20px;
    padding:15px 30px;
    border:none;
    border-radius:10px;
    font-size:18px;
    cursor:pointer;
}

</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="navbar">
    <div class="logo">shAI</div>

    <!-- REDIRECTS TO SIGNIN PAGE -->
    <a href="signin.php" class="signin-btn">Sign in</a>
</div>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="badge">✨ AI-Powered interview practice</div>

    <h1>
        MASTER YOUR NEXT <br>
        <span class="highlight">JOB INTERVIEW</span>
    </h1>

    <p>
        Practice with our AI interviewer and get real-time feedback.
        Build confidence and land your dream job.
    </p>

    <div class="buttons">
    <button class="btn-primary" onclick="window.location.href='login.php'">
        Get Started →
    </button>
    <button class="btn-secondary">Watch demo</button>
</div>


    <div class="stats">
        <div><h2>10k+</h2>Interviews conducted</div>
        <div><h2>95%</h2>Success Rate</div>
        <div><h2>9.9/10</h2>User Rating</div>
    </div>
</section>

<!-- ===== WHY CHOOSE ===== -->
<section class="section">
    <h2>Why Choose shAI?</h2>

    <div class="cards">
        <div class="card blue"><h3>Real time AI interviews</h3></div>
        <div class="card red"><h3>Detailed Analytics</h3></div>
        <div class="card green"><h3>Track Your Progress</h3></div>
        <div class="card red"><h3>Multiple Job Roles</h3></div>
        <div class="card green"><h3>Expert Feedback</h3></div>
        <div class="card blue"><h3>Unlimited Practice</h3></div>
    </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="section steps">
    <h2>How It Works</h2>

    <div class="step-container">
        <div>
            <div class="circle">1</div>
            <h3>Choose Your Role</h3>
        </div>

        <div>
            <div class="circle">2</div>
            <h3>Practice Interview</h3>
        </div>

        <div>
            <div class="circle">3</div>
            <h3>Get Feedback</h3>
        </div>
    </div>
</section>

<!-- ===== CONFIDENCE ===== -->
<section class="section confidence">
    <div class="confidence-text">
        <h2>Build Confidence Before Your Real Interview</h2>
        <ul>
            <li>✔ Realistic Interview Scenarios</li>
            <li>✔ Immediate Feedback</li>
            <li>✔ Performance Tracking</li>
            <li>✔ Flexible Practice Schedule</li>
        </ul>
    </div>

    <div class="performance-box">
        <h3>Your Performance</h3>
        <p>Overall Score: 87%</p>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="section cta">
    <h2>Ready to Ace Your Next Interview?</h2>
    <button>Start Practicing Now →</button>
</section>

</body>
</html>
