<?php

require_once "../db.php";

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

$sql = "
    DELETE FROM `$table`
    WHERE `$primaryKey`='$id'
";

$conn->query($sql);

header("Location: table.php?table=$table");

exit();