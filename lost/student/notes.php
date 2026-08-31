<?php

require_once "../auth/auth_check.php";

require_role("student");

require_once "../config/database.php";


$where = [];

$params = [];


if (!empty($_GET["year"])) {

    $where[] = "year=?";

    $params[] =
        $_GET["year"];

}


if (!empty($_GET["semester"])) {

    $where[] = "semester=?";

    $params[] =
        $_GET["semester"];

}


if (!empty($_GET["q"])) {

    $where[] =
        "(title LIKE ?
        OR subject LIKE ?
        OR description LIKE ?)";

    $search =
        "%" . $_GET["q"] . "%";

    $params[] = $search;
    $params[] = $search;
    $params[] = $search;

}


$sql =
    "SELECT *
     FROM notes";


if ($where) {

    $sql .=
        " WHERE " .
        implode(
            " AND ",
            $where
        );

}


$sql .=
    " ORDER BY created_at DESC";


$stmt =
    $pdo->prepare($sql);

$stmt->execute($params);

$notes =
$stmt->fetchAll();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Study Notes</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<div class="card">

<h2>
Study Materials
</h2>


<form class="filters"
method="GET">

<input
type="text"
name="q"
placeholder="Search notes..."
value="<?= htmlspecialchars(
    $_GET["q"] ?? ""
) ?>"
>


<select name="year">

<option value="">
All Years
</option>

<option>1st Year</option>
<option>2nd Year</option>
<option>3rd Year</option>
<option>4th Year</option>

</select>


<select name="semester">

<option value="">
All Semesters
</option>

<?php

for ($i=1; $i<=8; $i++)

echo
"<option>
Semester $i
</option>";

?>

</select>


<button class="btn">
Search
</button>

</form>


<div class="notes">

<?php foreach ($notes as $note): ?>

<div class="note">

<h3>

<?= htmlspecialchars(
    $note["title"]
) ?>

</h3>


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


<p>

<?= htmlspecialchars(
    $note["description"]
) ?>

</p>


<a
class="btn"
href="view_note.php?id=<?= $note["id"] ?>"
>

View

</a>

</div>

<?php endforeach; ?>


<?php

if (!$notes):

?>

<p>
No notes found.
</p>

<?php endif; ?>

</div>

</div>

</main>

</body>

</html>