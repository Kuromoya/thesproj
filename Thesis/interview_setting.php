<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interview Settings</title>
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

select, input[type=range] {
    width: 100%;
}

.range-value {
    text-align: center;
    font-size: 13px;
    margin-top: 5px;
}

.checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}

button {
    width: 100%;
    padding: 12px;
    background: #4f46e5;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #4338ca;
}

#status {
    text-align: center;
    margin-top: 10px;
    color: green;
}
</style>

<div class="container">
    <a href="#" class="back">← Back to Dashboard</a>
    <h1>Interview Settings</h1>
    <p class="subtitle">Customize your interview experience</p>

    <form id="settingsForm">
        <!-- Interview Configuration -->
        <div class="card">
            <h2>⚙ Interview Configuration</h2>

            <label>Difficulty Level</label>
            <select name="difficulty">
                <option <?= $settings["difficulty"]=="Easy"?"selected":"" ?>>Easy</option>
                <option <?= $settings["difficulty"]=="Medium"?"selected":"" ?>>Medium</option>
                <option <?= $settings["difficulty"]=="Hard"?"selected":"" ?>>Hard</option>
            </select>

            <label>Interview Duration (minutes)</label>
            <input type="range" name="duration" min="5" max="60"
                   value="<?= $settings["duration"] ?>"
                   oninput="durationValue.innerText=this.value">
            <div class="range-value"><span id="durationValue"><?= $settings["duration"] ?></span> Minutes</div>

            <label>Feedback Type</label>
            <select name="feedback">
                <option>Basic</option>
                <option <?= $settings["feedback"]=="Detailed"?"selected":"" ?>>Detailed</option>
            </select>
        </div>

        <!-- Audio -->
        <div class="card">
            <h2>🔊 Audio Settings</h2>
            <label>Volume</label>
            <input type="range" name="volume" min="0" max="100"
                   value="<?= $settings["volume"] ?>"
                   oninput="volumeValue.innerText=this.value">
            <div class="range-value"><span id="volumeValue"><?= $settings["volume"] ?></span>%</div>
        </div>

        <!-- Video -->
        <div class="card">
            <h2>📹 Video Settings</h2>
            <label>Camera Quality</label>
            <select name="camera">
                <option>SD</option>
                <option <?= $settings["camera"]=="HD 720p"?"selected":"" ?>>HD 720p</option>
                <option>Full HD 1080p</option>
            </select>
        </div>

        <!-- Display -->
        <div class="card">
            <h2>🖥 Display Settings</h2>

            <label class="checkbox">
                <input type="checkbox" name="show_timer" <?= $settings["show_timer"]?"checked":"" ?>>
                Show Timer
            </label>

            <label class="checkbox">
                <input type="checkbox" name="show_transcript" <?= $settings["show_transcript"]?"checked":"" ?>>
                Show Transcript
            </label>
        </div>

        <button type="submit">Save Settings</button>
        <p id="status"></p>
    </form>
</div>

<script src="assets/script.js"></script>
</body>
</html>