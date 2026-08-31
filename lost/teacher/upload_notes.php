<?php

require_once "../auth/auth_check.php";

require_role("teacher");

require_once "../config/database.php";


$error = "";

$success = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $year =
        $_POST["year"];

    $semester =
        $_POST["semester"];

    $subject =
        trim($_POST["subject"]);

    $title =
        trim($_POST["title"]);

    $description =
        trim($_POST["description"]);


    if (
        !isset($_FILES["file"]) ||
        $_FILES["file"]["error"] !== UPLOAD_ERR_OK
    ) {

        $error =
            "Please select a file.";

    }

    else {

        $file =
            $_FILES["file"];


        $allowed = [

            "pdf" =>
            "application/pdf",

            "doc" =>
            "application/msword",

            "docx" =>
            "application/vnd.openxmlformats-officedocument.wordprocessingml.document",

            "ppt" =>
            "application/vnd.ms-powerpoint",

            "pptx" =>
            "application/vnd.openxmlformats-officedocument.presentationml.presentation",

            "txt" =>
            "text/plain",

            "jpg" =>
            "image/jpeg",

            "jpeg" =>
            "image/jpeg",

            "png" =>
            "image/png"

        ];


        $extension =
            strtolower(
                pathinfo(
                    $file["name"],
                    PATHINFO_EXTENSION
                )
            );


        $mime =
            (new finfo(
                FILEINFO_MIME_TYPE
            ))->file(
                $file["tmp_name"]
            );


        if (
            !isset(
                $allowed[$extension]
            ) ||
            $mime !==
            $allowed[$extension]
        ) {

            $error =
                "Invalid file type.";

        }

        elseif (
            $file["size"] >
            10 * 1024 * 1024
        ) {

            $error =
                "Maximum file size is 10 MB.";

        }

        elseif (
            $title === "" ||
            $subject === ""
        ) {

            $error =
                "Title and subject are required.";

        }

        else {

            $directory =
                "../uploads/notes/";


            if (
                !is_dir($directory)
            ) {

                mkdir(
                    $directory,
                    0750,
                    true
                );

            }


            $new_name =
                bin2hex(
                    random_bytes(16)
                )
                .
                "."
                .
                $extension;


            $destination =
                $directory .
                $new_name;


            if (
                move_uploaded_file(
                    $file["tmp_name"],
                    $destination
                )
            ) {

                $path =
                    "uploads/notes/" .
                    $new_name;


                $stmt = $pdo->prepare(
                    "INSERT INTO notes
                    (
                        teacher_id,
                        title,
                        description,
                        year,
                        semester,
                        subject,
                        file_name,
                        file_path,
                        file_type,
                        file_size
                    )
                    VALUES
                    (?,?,?,?,?,?,?,?,?,?)"
                );


                $stmt->execute([

                    $_SESSION["user_id"],
                    $title,
                    $description,
                    $year,
                    $semester,
                    $subject,
                    $file["name"],
                    $path,
                    $mime,
                    $file["size"]

                ]);


                $success =
                    "Notes uploaded successfully.";

            }

            else {

                $error =
                    "File upload failed.";

            }

        }

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Upload Notes</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include "nav.php"; ?>

<main class="main">

<form
class="card"
method="POST"
enctype="multipart/form-data"
>

<h2>
Upload Study Material
</h2>


<?php

if ($error):

?>

<p class="error">
<?= htmlspecialchars($error) ?>
</p>

<?php endif; ?>


<?php

if ($success):

?>

<p class="success">
<?= htmlspecialchars($success) ?>
</p>

<?php endif; ?>


<label>
Year
</label>

<select name="year">

<option>1st Year</option>

<option>2nd Year</option>

<option>3rd Year</option>

<option>4th Year</option>

</select>


<label>
Semester
</label>

<select name="semester">

<?php

for (
    $i=1;
    $i<=8;
    $i++
):

?>

<option>
Semester <?= $i ?>
</option>

<?php endfor; ?>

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
Note Title
</label>

<input
type="text"
name="title"
required
>


<label>
Description
</label>

<textarea
name="description"
></textarea>


<label>
Select File
</label>

<input
type="file"
name="file"
required
>


<br><br>

<button
class="btn"
type="submit"
>

Upload

</button>

</form>

</main>

</body>

</html>