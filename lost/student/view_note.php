<?php

require_once "../auth/auth_check.php";

require_role("student");

require_once "../config/database.php";


$id =
(int)($_GET["id"] ?? 0);


$stmt = $pdo->prepare(
    "SELECT *
     FROM notes
     WHERE id=?"
);

$stmt->execute([$id]);

$note =
$stmt->fetch();


if (!$note) {

    http_response_code(404);

    exit("Note not found.");

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>
<?= htmlspecialchars(
    $note["title"]
) ?>
</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<div class="card">

<h2>

<?= htmlspecialchars(
    $note["title"]
) ?>

</h2>


<p>

<?= htmlspecialchars(
    $note["description"]
) ?>

</p>


<p>

<?= htmlspecialchars(
    $note["year"]
) ?>

•

<?= htmlspecialchars(
    $note["semester"]
) ?>

•

<?= htmlspecialchars(
    $note["subject"]
) ?>

</p>


<a
class="btn"
target="_blank"
href="../<?= htmlspecialchars(
    $note["file_path"]
) ?>"
>

Open / Download

</a>

</div>

</main>

</body>

</html>