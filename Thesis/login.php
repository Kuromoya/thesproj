<?php
// Basic login handler (example only)
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Example validation (replace with database later)
    if (!empty($email) && !empty($password)) {
        $message = "Login submitted!";
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>shAI Login</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to bottom right, #f4f4f4, #f0dede);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Card */
.container {
    width: 320px;
    background: #f5f5f5;
    border-radius: 10px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
}

/* Logo */
.logo {
    width: 60px;
    height: 60px;
    margin: auto;
    border-radius: 10px;
    background: linear-gradient(to bottom right, #4a6cf7, #9b2df5);
}

/* Title */
h2 {
    margin: 10px 0 5px;
}

.subtitle {
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
}

/* Toggle buttons */
.toggle {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.toggle button {
    flex: 1;
    padding: 8px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.active {
    background: linear-gradient(to right, #4a6cf7, #9b2df5);
    color: white;
}

.inactive {
    background: #ddd;
}

/* Inputs */
input {
    width: 100%;
    padding: 8px;
    margin: 5px 0 15px;
    border-radius: 6px;
    border: 1px solid #aaa;
}

/* Submit Button */
.submit-btn {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    background: linear-gradient(to right, #4a6cf7, #9b2df5);
}

/* Links */
.link {
    margin-top: 15px;
    font-size: 14px;
}

.link a {
    color: #4a6cf7;
    text-decoration: none;
}

/* Footer */
.footer {
    position: absolute;
    bottom: 20px;
    font-size: 12px;
    color: #555;
}
</style>

</head>

<body>

<div class="container">

    <div class="logo"></div>

    <h2>shAI</h2>
    <div class="subtitle">Practice and perfect your interview skills</div>

    <div class="toggle">
        <button class="active">Sign in</button>
        <button class="inactive">Sign up</button>
    </div>

    <?php if($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="homepage.php">
        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="submit-btn" type="submit">Sign in</button>
</form>


    <div class="link">
        Don't have an account? <a href="#">Sign up</a>
    </div>

</div>

<div class="footer">
    By continuing, you agree to our Terms of Service and Privacy Policy
</div>

</body>
</html>
