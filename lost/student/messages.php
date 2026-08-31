<?php

require_once "../auth/auth_check.php";

require_role("student");

require_once "../config/database.php";


$stmt = $pdo->prepare(
    "SELECT
        m.*,
        u.name AS teacher_name
     FROM messages m
     JOIN users u
       ON u.id=m.teacher_id
     WHERE m.student_id=?
     ORDER BY m.created_at DESC"
);

$stmt->execute([
    $_SESSION["user_id"]
]);

$messages =
$stmt->fetchAll();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>My Messages</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<div class="card">

<h2>
My Messages
</h2>


<?php foreach ($messages as $message): ?>

<div class="message">

<b>

Teacher:

<?= htmlspecialchars(
    $message["teacher_name"]
) ?>

</b>


<p>

<b>
<?= htmlspecialchars(
    $message["subject"]
) ?>
</b>

<br>

<?= nl2br(
    htmlspecialchars(
        $message["message"]
    )
) ?>

</p>


<?php if ($message["reply"]): ?>

<div class="reply">

<b>
Teacher Reply:
</b>

<br>

<?= nl2br(
    htmlspecialchars(
        $message["reply"]
    )
) ?>

</div>

<?php endif; ?>

</div>

<?php endforeach; ?>


<?php if (!$messages): ?>

<p>
No messages yet.
</p>

<?php endif; ?>

</div>

</main>

</body>

</html>