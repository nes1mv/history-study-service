<?php

require_once "../db.php";
$table = $_GET['table'];
$columns = [];
$result = $conn->query("SHOW COLUMNS FROM `$table`");

while ($row = $result->fetch_assoc()) {

    if (
        $row['Extra'] == 'auto_increment'
    ) {
        continue;
    }

    $columns[] = $row;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fields = [];
    $values = [];

    foreach ($columns as $column) {

        $name = $column['Field'];

        $fields[] = "`$name`";

        $value = $conn->real_escape_string($_POST[$name]);

        $values[] = "'$value'";
    }

    $sql = "
        INSERT INTO `$table`
        (" . implode(',', $fields) . ")
        VALUES
        (" . implode(',', $values) . ")
    ";

    if ($conn->query($sql)) {

        header("Location: table.php?table=$table");
        exit();
    }
    else {

        echo $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Добавление записи</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="form-container">
    <div class="form-card">
        <h1>Добавление в <?= $table ?></h1>
        <form method="POST">
            <?php foreach ($columns as $column):
                $field = $column['Field'];
            ?>
                <div class="form-group">
                    <label>
                        <?= $field ?>
                    </label>
                    <?php
                    $fieldLower = strtolower($field);

                    if (
                        strpos($fieldLower, 'description') !== false ||
                        strpos($fieldLower, 'content') !== false ||
                        strpos($fieldLower, 'biography') !== false
                    ):
                    ?>
                        <textarea
                            name="<?= $field ?>"
                        ></textarea>
                    <?php else: ?>
                        <input type="text" name="<?= $field ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="buttons">
                <button class="save-btn" type="submit">Сохранить
                </button>
                <a class="cancel-btn"href="table.php?table=<?= $table ?>">Отмена
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>