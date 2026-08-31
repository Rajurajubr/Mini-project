<?php

session_start();

require_once "../config/database.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../login.php");

    exit;
}


$role = $_POST["role"] ?? "";

$user_id = trim($_POST["user_id"] ?? "");

$password = $_POST["password"] ?? "";


if (
    !in_array($role, ["teacher", "student"]) ||
    empty($user_id) ||
    empty($password)
) {

    header(
        "Location: ../login.php?error=Invalid login information"
    );

    exit;
}


$stmt = $pdo->prepare(
    "SELECT * FROM users
     WHERE user_id = ?
     AND role = ?
     AND status = 'active'
     LIMIT 1"
);

$stmt->execute([
    $user_id,
    $role
]);

$user = $stmt->fetch();


if (
    !$user ||
    !password_verify(
        $password,
        $user["password"]
    )
) {

    header(
        "Location: ../login.php?error=Invalid ID or password"
    );

    exit;
}


/*
Teacher requires OTP
*/

if ($role === "teacher") {

    $otp = str_pad(
        random_int(0, 999999),
        6,
        "0",
        STR_PAD_LEFT
    );

    $_SESSION["pending_teacher"] =
        $user["id"];

    $_SESSION["otp_hash"] =
        password_hash(
            $otp,
            PASSWORD_DEFAULT
        );

    $_SESSION["otp_expiry"] =
        time() + 300;

    $_SESSION["dev_otp"] = $otp;

    header(
        "Location: otp_verify.php"
    );

    exit;
}


/*
Student login
*/

session_regenerate_id(true);

$_SESSION["user_id"] =
    $user["id"];

$_SESSION["role"] =
    "student";

$_SESSION["name"] =
    $user["name"];

$_SESSION["user_code"] =
    $user["user_id"];


header(
    "Location: ../student/dashboard.php"
);

exit;

?>