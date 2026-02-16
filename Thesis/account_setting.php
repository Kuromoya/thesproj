<?php
$file = "account_settings.json";
$data = file_exists($file)
    ? json_decode(file_get_contents($file), true)
    : [
        "name" => "Justine Kyle Gupo",
        "email" => "justinekylegupo@gmail.com",
        "email_notifications" => true,
        "show_transcript" => true,
        "tips" => true
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Settings</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<style>
    body {
    font-family: Arial, sans-serif;
    background: #eef2ff;
}

.container {
    width: 500px;
    margin: 40px auto;
}

.back {
    text-decoration: none;
    color: #333;
}

h1 {
    margin-bottom: 5px;
}

.subtitle {
    color: #555;
    margin-bottom: 20px;
}

.card {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.card h2 {
    font-size: 16px;
    margin-bottom: 10px;
}

label {
    display: block;
    margin-top: 10px;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
}

button {
    margin-top: 15px;
    padding: 10px;
    width: 100%;
    border: none;
    border-radius: 8px;
    background: #7c3aed;
    color: #fff;
    cursor: pointer;
}

button:hover {
    background: #6d28d9;
}

.action-box {
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 8px;
    cursor: pointer;
}

.checkbox {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
}

.danger {
    background: #dc2626;
}

.danger:hover {
    background: #b91c1c;
}

.status {
    text-align: center;
    font-size: 13px;
    color: green;
}
</style>

<div class="container">
    <a href="#" class="back">← Back to Dashboard</a>
    <h1>Account Settings</h1>
    <p class="subtitle">Manage your account preferences and security</p>

    <!-- Profile Information -->
    <div class="card">
        <h2>👤 Profile Information</h2>

        <label>Full Name</label>
        <input type="text" id="name" value="<?= htmlspecialchars($data["name"]) ?>">

        <label>Email Address</label>
        <input type="email" id="email" value="<?= htmlspecialchars($data["email"]) ?>">

        <button onclick="saveProfile()">Save Changes</button>
        <p class="status" id="profileStatus"></p>
    </div>

    <!-- Security -->
    <div class="card">
        <h2>🔒 Security</h2>

        <div class="action-box">Change Password<br><small>Update your password regularly</small></div>
        <div class="action-box">Two-Factor Authentication<br><small>Add an extra layer of security</small></div>
    </div>

    <!-- Notification -->
    <div class="card">
        <h2>🔔 Notification</h2>

        <label class="checkbox">
            <span>Email Notifications</span>
            <input type="checkbox" id="email_notifications" <?= $data["email_notifications"]?"checked":"" ?>>
        </label>

        <label class="checkbox">
            <span>Show Transcript</span>
            <input type="checkbox" id="show_transcript" <?= $data["show_transcript"]?"checked":"" ?>>
        </label>

        <label class="checkbox">
            <span>Tips</span>
            <input type="checkbox" id="tips" <?= $data["tips"]?"checked":"" ?>>
        </label>

        <button onclick="saveNotifications()">Save Notifications</button>
        <p class="status" id="notifStatus"></p>
    </div>

    <!-- Privacy -->
    <div class="card">
        <h2>🛡 Privacy and Data</h2>

        <div class="action-box">Download my Data<br><small>Get a copy of all your interview data</small></div>
        <div class="action-box">Privacy and Policy<br><small>Review how we handle your data</small></div>

        <button class="danger" onclick="deleteAccount()">Delete Account</button>
    </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>