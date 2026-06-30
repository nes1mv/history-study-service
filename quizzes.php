<?php
session_start();
require 'db.php';

$user = null;

if (isset($_SESSION['user'])) {
    $login = $_SESSION['user'];
    $result = $conn->query("SELECT * FROM users WHERE login='$login'");
    $user = $result->fetch_assoc();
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
        <section class="quizzes">
            <h1>ВИКТОРИНЫ</h1>
            <div class="card">
                <form class="quizz-one">
                    <img src="img/quizzes1.png">
                    <h3>Викторина по эпохам</h3>
                    <p class="description">Думаешь, ты хорошо разбираешься в истории?  10 вопросов — и ты узнаешь свой реальный уровень. Проверь себя!</p>
                    <button type="submit" class="btn-light"><a href="quiz1.php">Пройти</a></button>
                </form>
                <form class="quizz-two">
                    <img src="img/quizzes2.png">
                    <h3>Викторина по Личностям</h3>
                    <p class="description">Думаешь, ты хорошо разбираешься в истории?  10 вопросов — и ты узнаешь свой реальный уровень. Проверь себя!</p>
                    <button type="submit" class="btn-light"><a href="quiz2.php">Пройти</a></button>
                </form>
                <form class="quizz-three">
                    <img src="img/quizzes1.png">
                    <h3>Викторина по Отечественной войне</h3>
                    <p class="description">Думаешь, ты хорошо разбираешься в истории?  10 вопросов — и ты узнаешь свой реальный уровень. Проверь себя!</p>
                    <button type="submit" class="btn-light"><a href="quiz3.php">Пройти</a></button>
                </form>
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