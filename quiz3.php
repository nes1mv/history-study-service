<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: authorization.php");
    exit();
}

$quizId = 3;
$message = "";

$login = $_SESSION['user'];

$result = $conn->query("
    SELECT *
    FROM Users
    WHERE Login='$login'
");

$user = $result->fetch_assoc();

if (!$user) {
    die("Пользователь не найден");
}

$accountResult = $conn->query("
    SELECT *
    FROM Personal_account
    WHERE ID_Users = {$user['ID_Users']}
");

$account = $accountResult->fetch_assoc();

if (!$account) {
    die("Личный кабинет пользователя не найден");
}

/* ---------------- ВОПРОСЫ ---------------- */

$questionsResult = $conn->query("
    SELECT *
    FROM Qestions
    WHERE ID_Quizzes = $quizId
    ORDER BY ID_Qestions
");

$questions = [];

while ($row = $questionsResult->fetch_assoc()) {
    $questions[] = $row;
}

if (count($questions) == 0) {
    die("Вопросы для викторины не найдены");
}

/* ---------------- ИНИЦИАЛИЗАЦИЯ ---------------- */

if (!isset($_SESSION['quiz_3_index'])) {
    $_SESSION['quiz_3_index'] = 0;
    $_SESSION['quiz_3_score'] = 0;
}

$currentIndex = $_SESSION['quiz_3_index'];

/* ---------------- КОНЕЦ ВИКТОРИНЫ ---------------- */

if ($currentIndex >= count($questions)) {

    $score = $_SESSION['quiz_3_score'];

    $check = $conn->query("
        SELECT *
        FROM Quiz_results
        WHERE ID_Personal_account = {$account['ID_Personal_account']}
        AND ID_Quizzes = $quizId
    ");

    if ($check->num_rows > 0) {

        $conn->query("
            UPDATE Quiz_results
            SET
                Score = $score,
                Pass_Date = NOW()
            WHERE
                ID_Personal_account = {$account['ID_Personal_account']}
                AND ID_Quizzes = $quizId
        ");

    } else {

        $conn->query("
            INSERT INTO Quiz_results
            (
                ID_Personal_account,
                ID_Quizzes,
                Score,
                Pass_Date
            )
            VALUES
            (
                {$account['ID_Personal_account']},
                $quizId,
                $score,
                NOW()
            )
        ");
    }

    $_SESSION['last_quiz_score'] = $score;
    $_SESSION['last_quiz_total'] = count($questions);

    unset($_SESSION['quiz_3_index']);
    unset($_SESSION['quiz_3_score']);

    header("Location: quiz_result.php");
    exit();
}

/* ---------------- ТЕКУЩИЙ ВОПРОС ---------------- */

$currentQuestion = $questions[$currentIndex];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $answer = mb_strtolower(trim($_POST["answer"]));

    $correctAnswer =
        mb_strtolower(trim($currentQuestion["Correct_answer"]));

    if ($answer == $correctAnswer) {

        $_SESSION['quiz_3_score']++;

        $message = "Правильно!";

    } else {

        $message =
            "Неправильно! Правильный ответ: "
            . $currentQuestion["Correct_answer"];
    }

    $_SESSION['quiz_3_index']++;

    header("Refresh:2");
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width" initial-scale="1.0">
        <link rel="stylesheet" href="css/style.css">
        <title>chronika</title>
</head>

<body>
    <header>
        <div class="logo">
            <img src="img/logo.png">
        </div>
        <nav class="pages">
            <ul>
                <li><a href="title.php">Главная</a></li>
                <li><a href="periods.php">Периоды</a></li>
                <li><a href="personalities.php">Личности</a></li>
                <li><a href="quizzes.php">Викторины</a></li>
                <li><a href="maps.php">Карты</a></li>
            </ul>
        </nav>
        <div class="heder-right">
            <li><a href="personal account.php">Личный кабинет</a></li>
            <div class="buttons">
                <button type="submit" class="btn-light"><a href="authorization.php">Войти</a></button>
                <button type="submit" class="btn-light"><a href="registration.php">Зарегистрироваться</a></button>
            </div>
        </div>
    </header>

    <main>
        <section class="quiz-page">
            <h3>ВИКТОРИНЫ</h3>
            <div class="quiz-card">
                <h4>Викторина по Отечественной Войне</h4>
                <p class="question"><?= htmlspecialchars($currentQuestion["Qestions"]) ?></p>
                <form method="POST">
                    <input type="text" name="answer" placeholder="Введи ответ:" class="answer-input" required>
                    <div class="buttons">
                        <button type="submit" class="btn-light">Проверить</button>
                        <a href="reset_quiz3.php" class="btn-dark">Заново</a>
                    </div>
                </form>
                <?php if($message): ?>
                    <p style="color:white; margin-top:20px;"><?= $message ?></p>
                <?php endif; ?>
                <p class="attempts">Вопрос <?= $currentIndex + 1 ?> из <?= count($questions) ?></p>
                <button class="btn-light back-btn"><a href="quizzes.php">К викторинам</a></button>
            </div>
        </section>
    </main>

        <footer>
        <section class="footer">
            <div class="logo">
                <h3>CHRONIKA</h3>
                <img src="img/logo podval.png">
                <p>Сервис для изучения истории, исторических эпох,<br> событий и выдающихся личностей.</p>
            </div>
            <div class="our-social-networks">
                <h3>Наши социальные<br> сети:</h3>
                <p>Подписка позволяет вам узнавать о<br> сервисе и новых обновлениях до того, как<br> они появятся на сайте. Там также<br> проводятся конкурсы и тому подобное.</p>
                <img src="img/Telegram (1).png">
                <img src="img/Instagram (1).png">
                <img src="img/Twitter Circled (1).png">
            </div>
            <div class="contacts">
            <h3>Контакты:</h3>
                <p class="nomber">+7 (980) 547-93-37</p>
                <p class="nomber">+7 (969) 289-90-80</p>
                <p class="nomber">+7 (961) 662-61-96</p>
                <p class="mail">nesprow@gmail.com</p>
                <p class="address">82/2 Leninsky Prospekt, Moscow</p>
            </div>
            <div class="help">
            <h3>Помощь:</h3>
                <p class="sslka">Пользовательское соглашение</p>
                <p class="sslka">Политика конфиденциальности</p>
                <p class="sslka">Правила</p>
                <p class="sslka">Обратная связь</p>
            </div>
        </section>
    </footer>
</body>
</html>