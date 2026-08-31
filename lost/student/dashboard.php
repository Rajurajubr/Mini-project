<?php

require_once "../auth/auth_check.php";

require_role("student");

require_once "../config/database.php";


$stmt = $pdo->query(
    "SELECT COUNT(*) AS total
     FROM notes"
);

$total_notes =
$stmt->fetch()["total"];


$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS total
     FROM messages
     WHERE student_id=?"
);

$stmt->execute([
    $_SESSION["user_id"]
]);

$total_messages =
$stmt->fetch()["total"];


$stmt = $pdo->query(
    "SELECT year, COUNT(*) AS total
     FROM notes
     GROUP BY year"
);

$chart_data =
$stmt->fetchAll();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Student Dashboard</title>

<link rel="stylesheet"
href="../css/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<h1>

Welcome,
<?= htmlspecialchars(
    $_SESSION["name"]
) ?>

</h1>


<div class="stats">

<div class="stat">

Available Notes

<strong>
<?= $total_notes ?>
</strong>

</div>


<div class="stat">

My Messages

<strong>
<?= $total_messages ?>
</strong>

</div>

</div>


<div class="grid2">

<div class="card">

<h2>
Notes by Year
</h2>

<canvas id="notesChart"></canvas>

</div>


<div class="card chatbot">

<h2>
🤖 Study Assistant
</h2>

<div id="chat">

<p>
Hello! Ask me about your notes.
</p>

</div>


<div class="chatrow">

<input
id="question"
placeholder="Ask about notes..."
>

<button
class="btn"
onclick="askBot()"
>

Send

</button>

</div>

</div>

</div>

</main>


<script>

const chartData =
<?= json_encode($chart_data) ?>;


new Chart(

document.getElementById(
    "notesChart"
),

{

type: "bar",

data: {

labels:
chartData.map(
    item => item.year
),

datasets: [{

label: "Notes",

data:
chartData.map(
    item => item.total
)

}]

}

}

);

</script>


<script src="../js/chatbot.js"></script>

</body>

</html>