<?php

require_once "../auth/auth_check.php";

require_role("student");

require_once "../config/database.php";


$stmt = $pdo->prepare(
    "SELECT *
     FROM users
     WHERE id=?"
);

$stmt->execute([
    $_SESSION["user_id"]
]);

$user =
$stmt->fetch();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Student Profile</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<div class="card">

<h2>
Student Profile
</h2>

<p>

<b>
Student ID:
</b>

<?= htmlspecialchars(
    $user["user_id"]
) ?>

</p>

<p>

<b>
Name:
</b>

<?= htmlspecialchars(
    $user["name"]
) ?>

</p>

<p>

<b>
Email:
</b>

<?= htmlspecialchars(
    $user["email"]
) ?>

</p>

<p>

<b>
Phone:
</b>

<?= htmlspecialchars(
    $user["phone"]
) ?>

</p>

</div>

</main>

</body>

</html>