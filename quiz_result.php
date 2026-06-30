<?php
session_start();

if (
    !isset($_SESSION['last_quiz_score']) ||
    !isset($_SESSION['last_quiz_total'])
) {
    header("Location: quizzes.php");
    exit();
}

$score = $_SESSION['last_quiz_score'];
$totalQuestions = $_SESSION['last_quiz_total'];

unset($_SESSION['last_quiz_score']);
unset($_SESSION['last_quiz_total']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/history/css/style.css">
    <title>Результат викторины</title>
</head>

<body>
    <section class="quiz-result-page">
        <div class="result-card">
            <h1 class="result-title">Викторина завершена!</h1>
            <p class="result-score">Ваш результат: <span><?= $score ?></span> из <?= $totalQuestions ?></p>
            <a href="quizzes.php" class="btn-light result-btn">Вернуться к викторинам</a>
        </div>
    </section>
</body>
</html>