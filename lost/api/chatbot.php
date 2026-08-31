<?php

require_once "../auth/auth_check.php";

require_role("student");

require_once "../config/database.php";


header(
    "Content-Type: application/json"
);


$question =
strtolower(
    trim(
        $_GET["q"] ?? ""
    )
);


if ($question === "") {

    echo json_encode([

        "answer" =>
        "Ask me about your notes, subjects, years or semesters."

    ]);

    exit;
}


/*
Greeting
*/

if (
    preg_match(
        "/hello|hi|hey/",
        $question
    )
) {

    echo json_encode([

        "answer" =>
        "Hello! I can help you find your study materials."

    ]);

    exit;
}


$where = [];

$params = [];


/*
Year detection
*/

if (
    preg_match(
        "/1st|first/",
        $question
    )
) {

    $where[] = "year=?";

    $params[] =
        "1st Year";

}

elseif (
    preg_match(
        "/2nd|second/",
        $question
    )
) {

    $where[] = "year=?";

    $params[] =
        "2nd Year";

}

elseif (
    preg_match(
        "/3rd|third/",
        $question
    )
) {

    $where[] = "year=?";

    $params[] =
        "3rd Year";

}

elseif (
    preg_match(
        "/4th|fourth/",
        $question
    )
) {

    $where[] = "year=?";

    $params[] =
        "4th Year";

}


/*
Semester detection
*/

if (
    preg_match(
        "/semester\s*([1-8])/",
        $question,
        $match
    )
) {

    $where[] = "semester=?";

    $params[] =
        "Semester " .
        $match[1];

}


/*
Subject detection
*/

$subjects = [

    "programming",
    "database",
    "mathematics",
    "computer networks",
    "data structures"

];


foreach ($subjects as $subject) {

    if (
        strpos(
            $question,
            $subject
        ) !== false
    ) {

        $where[] =
            "subject LIKE ?";

        $params[] =
            "%" .
            $subject .
            "%";

        break;
    }

}


/*
Find notes
*/

$sql =
    "SELECT title,year,semester,subject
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
    " ORDER BY created_at DESC
      LIMIT 10";


$stmt =
    $pdo->prepare($sql);

$stmt->execute($params);

$notes =
$stmt->fetchAll();


if (!$notes) {

    echo json_encode([

        "answer" =>
        "Sorry, I could not find matching notes."

    ]);

    exit;
}


$answer =
    "I found these materials: ";


foreach ($notes as $note) {

    $answer .=

        $note["title"]
        .
        " ("
        .
        $note["year"]
        .
        " / "
        .
        $note["semester"]
        .
        " / "
        .
        $note["subject"]
        .
        "), ";

}


echo json_encode([

    "answer" =>
    rtrim(
        $answer,
        ", "
    )

]);

?>