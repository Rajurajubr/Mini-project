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

<title>Login</title>

<link rel="stylesheet"
href="css/style.css">

</head>

<body>

<div class="login-wrap">

<form class="card"
method="POST"
action="auth/login_process.php">

<h2>System Login</h2>

<label>Account Type</label>

<select name="role" required>

<option value="student">
Student
</option>

<option value="teacher">
Teacher
</option>

</select>

<label>ID</label>

<input
type="text"
name="user_id"
placeholder="Enter ID"
required
>

<label>Password</label>

<input
type="password"
name="password"
placeholder="Enter Password"
required
>

<button class="btn"
type="submit">

Login

</button>

<?php

if (isset($_GET['error'])) {

echo "<p class='error'>"
.
htmlspecialchars($_GET['error'])
.
"</p>";

}

?>

</form>

</div>

</body>

</html>