<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Junior Software Engineer</title>


    <style>
    body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to bottom, #eaf6f6, #fbeaea);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.card {
    background: #ffffff;
    width: 360px;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    text-align: center;
}

h1 {
    color: #000000;
    margin-bottom: 10px;
}

.name {
    font-weight: bold;
}

.bio {
    font-style: italic;
    color: #555;
    margin-bottom: 20px;
}

.skills {
    text-align: left;
    margin-bottom: 20px;
}

.skills ul {
    padding-left: 20px;
}

button {
    background: #1e90ff;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 5px;
    cursor: pointer;
    margin-bottom: 20px;
}

button:hover {
    background: #187bcd;
}

.system-info {
    border-top: 1px solid #8b8585;
    padding-top: 15px;
    font-size: 14px;
    text-align: center;
}

.system-info h3 {
    text-align: center;
}


</style>
</head>
<body>

<div class="card">
    <h1>Junior Software Engineer</h1>

    <p class="name">Name: Jewel V. Coranez</p>

    <p class="bio">"Ready to learn PHP and MySQL this semester!"</p>

    <div class="skills">
        <h3>Current Tech Stack:</h3>
        <ul>
            <li>HTML5 & CSS3</li>
            <li>JavaScript (Basics)</li>
            <li>XAMPP Environment</li>
        </ul>
    </div>

    <button id="initBtn">Initialize System</button>

    <!-- SYSTEM INFO (SERVER-GENERATED) -->
    <div class="system-info">
        <h3>Server Information</h3>
        <p><strong>Server Date:</strong> <?php echo date('l, F j, Y'); ?></p>
        <p><strong>Server Time:</strong> <?php echo date('g:i A'); ?></p>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
    </div>
</div>

<script>
    document.getElementById("initBtn").addEventListener("click", function () {
    alert("Welcome to the team! System Initialized ");
});
</script>

</body>
</html>