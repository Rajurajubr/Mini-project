<?php

require_once "../auth/auth_check.php";

require_role("student");

require_once "../config/database.php";


$error = "";

$success = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $teacher_id =
        (int)$_POST["teacher_id"];

    $subject =
        trim($_POST["subject"]);

    $message =
        trim($_POST["message"]);


    $stmt = $pdo->prepare(
        "SELECT id
         FROM users
         WHERE id=?
         AND role='teacher'
         AND status='active'"
    );

    $stmt->execute([
        $teacher_id
    ]);


    if (!$stmt->fetch()) {

        $error =
            "Invalid teacher.";

    }

    elseif (
        empty($subject) ||
        empty($message)
    ) {

        $error =
            "Please fill all fields.";

    }

    else {

        $stmt = $pdo->prepare(
            "INSERT INTO messages
             (
                student_id,
                teacher_id,
                subject,
                message
             )
             VALUES
             (?,?,?,?)"
        );


        $stmt->execute([

            $_SESSION["user_id"],
            $teacher_id,
            $subject,
            $message

        ]);


        $success =
            "Message sent successfully.";

    }

}


$teachers =
$pdo->query(
    "SELECT id,user_id,name
     FROM users
     WHERE role='teacher'
     AND status='active'
     ORDER BY name"
)->fetchAll();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Contact Teacher</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<form
class="card"
method="POST"
>

<h2>
Contact Teacher
</h2>


<?php if ($error): ?>

<p class="error">

<?= htmlspecialchars($error) ?>

</p>

<?php endif; ?>


<?php if ($success): ?>

<p class="success">

<?= htmlspecialchars($success) ?>

</p>

<?php endif; ?>


<label>
Teacher
</label>

<select
name="teacher_id"
required
>

<?php foreach ($teachers as $teacher): ?>

<option
value="<?= $teacher["id"] ?>"
>

<?= htmlspecialchars(
    $teacher["name"]
) ?>

(
<?= htmlspecialchars(
    $teacher["user_id"]
) ?>
)

</option>

<?php endforeach; ?>

</select>


<label>
Subject
</label>

<input
type="text"
name="subject"
required
>


<label>
Message
</label>

<textarea
name="message"
required
></textarea>


<button class="btn">

Send Message

</button>

</form>

</main>

</body>

</html>