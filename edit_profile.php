<?php

session_start();
require 'db.php';

if (!isset($_SESSION["user"])) {
    header("Location: authorization.php");
    exit();
}

$login = $_SESSION["user"];

$result = $conn->query("
    SELECT * FROM Users
    WHERE Login='$login'
");

$user = $result->fetch_assoc();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $birth = $_POST["birth"];

    $avatarPath = $user["Avatar"];
    if (isset($_FILES["avatar"]) && $_FILES["avatar"]["error"] == 0) {

        $fileName = time() . "_" . $_FILES["avatar"]["name"];

        $target = "uploads/" . $fileName;

        move_uploaded_file(
            $_FILES["avatar"]["tmp_name"],
            $target
        );

        $avatarPath = $target;
    }

    $sql = "
        UPDATE Users
        SET
            Phone_number='$phone',
            Email='$email',
            Date_of_birth='$birth',
            Avatar='$avatarPath'
        WHERE Login='$login'
    ";

    if ($conn->query($sql)) {

        header("Location: personal account.php");

        exit();
    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактирование профиля</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <main>
        <form class="entrance" method="POST" enctype="multipart/form-data">
            <h1>РЕДАКТИРОВАНИЕ</h1>
            <input type="file" name="avatar" accept="image/*">
            <input type="tel" name="phone" value="<?= $user['Phone_number'] ?>">
            <input type="email" name="email" value="<?= $user['Email'] ?>">
            <input type="date" name="birth" value="<?= $user['Date_of_birth'] ?>">
            <button class="btn-light" type="submit">Сохранить</button>
        </form>
    </main>
</body>
</html>