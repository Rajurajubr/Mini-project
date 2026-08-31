<?php

if (session_status() === PHP_SESSION_NONE) {

    session_start();

}

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role'])
) {

    header("Location: ../login.php");

    exit;
}


function require_role($role)
{

    if ($_SESSION['role'] !== $role) {

        http_response_code(403);

        exit("Access denied.");

    }

}

?>