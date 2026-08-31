<?php

require_once "../auth/auth_check.php";

require_role("teacher");

require_once "../config/database.php";


$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS total
     FROM notes
     WHERE teacher_id = ?"
);

$stmt->execute([
    $_SESSION["user_id"]
]);

$total_notes =
$stmt->fetch()["total"];


$stmt = $pdo->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role='student'"
);

$total_students =
$stmt->fetch()["total"];


$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS total
     FROM messages
     WHERE teacher_id=?
     AND status='new'"
);

$stmt->execute([
    $_SESSION["user_id"]
]);

$total_messages =
$stmt->fetch()["total"];

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Teacher Dashboard</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<h1>

Welcome,
<?= htmlspecialchars($_SESSION["name"]) ?>

</h1>


<div class="stats">

<div class="stat">

Students

<strong>
<?= $total_students ?>
</strong>

</div>


<div class="stat">

My Notes

<strong>
<?= $total_notes ?>
</strong>

</div>


<div class="stat">

New Messages

<strong>
<?= $total_messages ?>
</strong>

</div>

</div>


<div class="card">

<h2>
Teacher Actions
</h2>

<a
class="btn"
href="upload_notes.php"
>

Upload Notes

</a>

<a
class="btn secondary"
href="notes.php"
>

View Notes

</a>

<a
class="btn secondary"
href="messages.php"
>

Messages

</a>

</div>

</main>

</body>

</html>