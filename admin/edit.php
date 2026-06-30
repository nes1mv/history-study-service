<?php

session_start();

require_once "../db.php";


if (!isset($_SESSION['user'])) {

    header("Location: ../authorization.php");
    exit();

}

$login = $_SESSION['user'];

$result = $conn->query("
    SELECT
        Users.*,
        Role.Role AS UserRole
    FROM Users

    JOIN Role
    ON Users.ID_Role = Role.ID_Role

    WHERE Login='$login'
");

$user = $result->fetch_assoc();

if ($user['UserRole'] != 'admin') {

    header("Location: ../title.php");
    exit();

}

$table = $_GET['table'];
$id = $_GET['id'];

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

$primaryKey = $primaryKeys[$table];

$columns = [];

$result = $conn->query("SHOW COLUMNS FROM `$table`");

while ($row = $result->fetch_assoc()) {

    if ($row['Field'] == $primaryKey) {
        continue;
    }

    $columns[] = $row;
}


$sql = "SELECT * FROM `$table` WHERE `$primaryKey` = '$id'";
$result = $conn->query($sql);

$data = $result->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $updates = [];

    foreach ($columns as $column) {

        $field = $column['Field'];

        $value = $conn->real_escape_string($_POST[$field]);

        $updates[] = "`$field`='$value'";
    }

    $sql = "
        UPDATE `$table`
        SET " . implode(",", $updates) . "
        WHERE `$primaryKey`='$id'
    ";

    if ($conn->query($sql)) {

        header("Location: table.php?table=$table");
        exit();

    } else {

        echo $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Редактирование</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="form-container">
    <div class="form-card">
        <h1>Редактирование <?= $table ?></h1>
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
                        ><?= htmlspecialchars($data[$field]) ?></textarea>
                    <?php else: ?>
                        <input
                            type="text"
                            name="<?= $field ?>"
                            value="<?= htmlspecialchars($data[$field]) ?>"
                        >
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="buttons">
                <button
                    class="save-btn"
                    type="submit"
                >
                    Сохранить изменения
                </button>
                <a
                    class="cancel-btn"
                    href="table.php?table=<?= $table ?>"
                >
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
</body>
</html>