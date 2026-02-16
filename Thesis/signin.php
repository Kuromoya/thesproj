<?php
// You can add login/signup logic here later
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>shAI Auth</title>

<style>

body{
    margin:0;
    font-family:Arial, sans-serif;
    background:linear-gradient(90deg,#f0e8ff,#f7e3e3);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* CARD */
.auth-card{
    background:white;
    padding:35px;
    border-radius:12px;
    width:350px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

/* LOGO */
.logo-box{
    width:60px;
    height:60px;
    background:linear-gradient(45deg,#5a63ff,#b845ff);
    border-radius:10px;
    margin:auto;
}

/* TITLE */
.auth-card h2{
    margin:10px 0 5px;
}

.auth-card p{
    color:#555;
    font-size:14px;
}

/* TOGGLE BUTTONS */
.toggle{
    margin:20px 0;
}

.toggle button{
    padding:10px 25px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

.signin{
    background:linear-gradient(45deg,#5a63ff,#b845ff);
    color:white;
}

.signup{
    background:#ddd;
}

/* INPUTS */
.form-group{
    text-align:left;
    margin-top:15px;
}

.form-group label{
    font-size:14px;
}

.form-group input{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    margin-top:5px;
}

/* BUTTON */
.submit-btn{
    width:100%;
    margin-top:20px;
    padding:12px;
    border:none;
    border-radius:8px;
    background:linear-gradient(45deg,#5a63ff,#b845ff);
    color:white;
    font-size:16px;
    cursor:pointer;
}

/* FOOTER */
.footer-text{
    margin-top:15px;
    font-size:14px;
}

.footer-text a{
    color:#5a63ff;
    text-decoration:none;
}

.terms{
    margin-top:25px;
    font-size:12px;
    color:#666;
}

</style>
</head>

<body>

<div class="auth-card">

    <div class="logo-box"></div>

    <h2>shAI</h2>
    <p>Practice and perfect your interview skills</p>

    <div class="toggle">
        <button class="signin">Sign in</button>
        <button class="signup">Sign up</button>
    </div>

    <form method="POST">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname">
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password">
        </div>

        <button class="submit-btn" name="create">
            👤 Create Account
        </button>

    </form>

    <div class="footer-text">
        Already have an account?
        <a href="#">Sign in</a>
    </div>

    <div class="terms">
        By continuing, you agree to our Terms of Service and Privacy Policy
    </div>

</div>

</body>
</html>
