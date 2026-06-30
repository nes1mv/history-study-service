<?php

require_once "../db.php";

$table = $_GET['table'] ?? '';
$isView = isset($_GET['view']);

$primaryKeys = [
    "Articles" => "ID_Articles",
    "Categories" => "ID_Categories",
    "Era" => "ID_Era",
    "Events" => "ID_Events",
    "Maps" => "ID_Maps",
    "Periods" => "ID_Periods",
    "Personalities" => "ID_Personalities",
    "Personal_account" => "ID_Personal_account",
    "Qestions" => "ID_Qestions",
    "Quizzes" => "ID_Quizzes",
    "Quiz_results" => "ID_Quiz_results",
    "Role" => "ID_Role",
    "Users" => "ID_Users"
];

$result = $conn->query("SELECT * FROM `$table`");

if (!$result) {
    die("Ошибка: " . $conn->error);
}

$columns = [];

while ($field = $result->fetch_field()) {
    $columns[] = $field->name;
}

$pk = $primaryKeys[$table] ?? null;

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($table) ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="admin">

    <div class="top-panel">
        <h1><?= htmlspecialchars($table) ?></h1>
    </div>

    <?php if(!$isView): ?>
        <a class="add-btn" href="add.php?table=<?= $table ?>">Добавить запись</a>
        <a class="back-btn" href="index.php">Назад</a>
    <?php endif; ?>

    <div class="table-container">

        <table>

            <thead>
            <tr>
                <?php foreach($columns as $column): ?>
                    <th><?= htmlspecialchars($column) ?></th>
                <?php endforeach; ?>

                <?php if(!$isView): ?>
                    <th>Действия</th>
                <?php endif; ?>
            </tr>
            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>

                    <?php foreach($columns as $column): ?>
                        <td>
                            <?php
                            $value = $row[$column];

                            if(strlen($value) > 100){
                                echo htmlspecialchars(substr($value, 0, 100)) . " ...";
                            } else {
                                echo htmlspecialchars($value);
                            }
                            ?>
                        </td>
                    <?php endforeach; ?>

                    <?php if(!$isView && $pk): ?>
                        <td class="actions">

                            <a class="edit-btn"
                               href="edit.php?table=<?= $table ?>&id=<?= $row[$pk] ?>">
                                Редактировать
                            </a>

                            <a class="delete-btn"
                               href="delete.php?table=<?= $table ?>&id=<?= $row[$pk] ?>"
                               onclick="return confirm('Удалить запись?')">
                                Удалить
                            </a>

                        </td>
                    <?php endif; ?>

                </tr>
            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>