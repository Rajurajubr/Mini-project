<?php

session_start();

require_once "../config/database.php";


if (
    !isset($_SESSION["pending_teacher"])
) {

    header("Location: ../login.php");

    exit;
}


$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $otp = trim($_POST["otp"] ?? "");

    if (time() > $_SESSION["otp_expiry"]) {

        $error = "OTP has expired.";

    }

    elseif (
        !password_verify(
            $otp,
            $_SESSION["otp_hash"]
        )
    ) {

        $error = "Invalid OTP.";

    }

    else {

        $stmt = $pdo->prepare(
            "SELECT *
             FROM users
             WHERE id = ?
             AND role = 'teacher'"
        );

        $stmt->execute([
            $_SESSION["pending_teacher"]
        ]);

        $teacher = $stmt->fetch();


        session_regenerate_id(true);

        $_SESSION["user_id"] =
            $teacher["id"];

        $_SESSION["role"] =
            "teacher";

        $_SESSION["name"] =
            $teacher["name"];

        $_SESSION["user_code"] =
            $teacher["user_id"];


        unset(
            $_SESSION["pending_teacher"],
            $_SESSION["otp_hash"],
            $_SESSION["otp_expiry"],
            $_SESSION["dev_otp"]
        );


        header(
            "Location: ../teacher/dashboard.php"
        );

        exit;
    }

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Teacher OTP</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<div class="login-wrap">

<form class="card"
method="POST">

<h2>Teacher OTP Verification</h2>

<p>
Enter the 6-digit OTP.
</p>

<?php

if (isset($_SESSION["dev_otp"])):

?>

<div class="notice">

Development OTP:

<strong>
<?= htmlspecialchars($_SESSION["dev_otp"]) ?>
</strong>

</div>

<?php endif; ?>


<?php

if ($error):

?>

<p class="error">

<?= htmlspecialchars($error) ?>

</p>

<?php endif; ?>


<input
type="text"
name="otp"
maxlength="6"
placeholder="Enter OTP"
required
>


<button class="btn">

Verify OTP

</button>

</form>

</div>

</body>

</html>