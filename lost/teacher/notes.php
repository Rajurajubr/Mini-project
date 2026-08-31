<?php

require_once "../auth/auth_check.php";

require_role("teacher");

require_once "../config/database.php";


$stmt = $pdo->prepare(
    "SELECT *
     FROM notes
     WHERE teacher_id=?
     ORDER BY created_at DESC"
);

$stmt->execute([
    $_SESSION["user_id"]
]);

$notes =
$stmt->fetchAll();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Teacher Notes</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<div class="card">

<h2>
Uploaded Notes
</h2>

<table>

<tr>

<th>
Title
</th>

<th>
Year
</th>

<th>
Semester
</th>

<th>
Subject
</th>

<th>
Date
</th>

</tr>

<?php foreach ($notes as $note): ?>

<tr>

<td>
<?= htmlspecialchars($note["title"]) ?>
</td>

<td>
<?= htmlspecialchars($note["year"]) ?>
</td>

<td>
<?= htmlspecialchars($note["semester"]) ?>
</td>

<td>
<?= htmlspecialchars($note["subject"]) ?>
</td>

<td>
<?= htmlspecialchars($note["created_at"]) ?>
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</main>

</body>

</html>