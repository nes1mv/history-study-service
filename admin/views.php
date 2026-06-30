<?php

session_start();
require_once "../db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../authorization.php");
    exit();
}

$login = $_SESSION['user'];

$res = $conn->query("
    SELECT Users.*, Role.Role AS UserRole
    FROM Users
    JOIN Role ON Users.ID_Role = Role.ID_Role
    WHERE Login='$login'
");

$user = $res->fetch_assoc();

if (!$user || $user['UserRole'] != 'Администратор') {
    header("Location: ../title.php");
    exit();
}

$views = [
    "articles_by_category",
    "events_by_period",
    "maps_by_location",
    "personalities_by_era",
    "quizzes_list"
];

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Представления</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="admin">

    <div class="top-panel">
        <h1>Представления (VIEW)</h1>
        <a class="back-btn" href="index.php">← Назад</a>
    </div>

    <div class="cards">

        <?php foreach ($views as $view): ?>

            <a class="card view-card"
               href="table.php?table=<?= $view ?>&view=1">

                <?= $view ?>

            </a>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>