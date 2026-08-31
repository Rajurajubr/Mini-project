<?php

require_once "../auth/auth_check.php";

require_role("teacher");

require_once "../config/database.php";


if (
    $_SERVER["REQUEST_METHOD"] === "POST"
) {

    $message_id =
        (int)$_POST["message_id"];

    $reply =
        trim($_POST["reply"]);


    $stmt = $pdo->prepare(
        "UPDATE messages
         SET reply=?,
             status='replied',
             replied_at=NOW()
         WHERE id=?
         AND teacher_id=?"
    );


    $stmt->execute([

        $reply,
        $message_id,
        $_SESSION["user_id"]

    ]);

}


$stmt = $pdo->prepare(
    "SELECT
        m.*,
        u.name AS student_name,
        u.user_id AS student_code
     FROM messages m
     JOIN users u
       ON u.id=m.student_id
     WHERE m.teacher_id=?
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

<title>Messages</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<div class="card">

<h2>
Student Messages
</h2>


<?php foreach ($messages as $message): ?>

<div class="message">

<b>

<?= htmlspecialchars(
    $message["student_name"]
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


<form method="POST">

<input
type="hidden"
name="message_id"
value="<?= $message["id"] ?>"
>

<textarea
name="reply"
placeholder="Write reply"
required
></textarea>

<br>

<button class="btn">
Reply
</button>

</form>

</div>

<?php endforeach; ?>


</div>

</main>

</body>

</html>