<?php

require_once "../db.php";

$tables = [
    "Articles",
    "Categories",
    "Era",
    "Events",
    "Maps",
    "Periods",
    "Personalities",
    "Personal_account",
    "Qestions",
    "Quizzes",
    "Quiz_results",
    "Role",
    "Users"
];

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
    <title>Административная панель</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="admin">
    <h1>АДМИНИСТРАТИВАНАЯ ПАНЕЛЬ</h1>
    <a class="backk-btn" href="../title.php">Назад</a>
    <div class="section">
        <h2>Таблицы базы данных</h2>
        <div class="cards">
            <?php foreach($tables as $table): ?>
                <a class="card" href="table.php?table=<?=$table?>">
                    <?=$table?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="section">
        <h2>Представления</h2>
        <div class="cards">
            <?php foreach($views as $view): ?>
                <a class="card view-card" href="table.php?table=<?=$view?>&view=1">
                    <?=$view?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</body>
</html>