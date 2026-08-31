<?php

session_start();

if (isset($_SESSION['user_id'])) {

    if ($_SESSION['role'] === 'teacher') {
        header("Location: teacher/dashboard.php");
    } else {
        header("Location: student/dashboard.php");
    }

    exit;
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Student Teacher System</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="hero">

<div class="hero-card">

<h1>Student–Teacher Information System</h1>

<p>
Secure • Simple • Organized
</p>

<div class="feature-grid">

<div>🔐 Secure Login</div>

<div>📱 Teacher OTP</div>

<div>📚 Digital Notes</div>

<div>📄 PDF Storage</div>

<div>💬 Messaging</div>

<div>🤖 Study Assistant</div>

</div>

<a href="login.php" class="btn">
Login
</a>

</div>

</div>

</body>

</html>