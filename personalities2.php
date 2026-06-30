<?php
session_start();
require 'db.php';

$message = "";

if (isset($_POST['add_bookmark'])) {

    if (!isset($_SESSION['user'])) {
        die("Сначала войдите в аккаунт!");
    }

    $login = $conn->real_escape_string($_SESSION['user']);

    // Ищем пользователя
    $userResult = $conn->query("
        SELECT ID_Users
        FROM Users
        WHERE Login='$login'
        LIMIT 1
    ");

    if (!$userResult) {
        die($conn->error);
    }

    $user = $userResult->fetch_assoc();

    if (!$user) {
        die("Пользователь не найден");
    }

    $userId = (int)$user['ID_Users'];

    // Ищем личный кабинет
    $accountResult = $conn->query("
        SELECT *
        FROM Personal_account
        WHERE ID_Users=$userId
        LIMIT 1
    ");

    if (!$accountResult) {
        die($conn->error);
    }

    $account = $accountResult->fetch_assoc();

    if (!$account) {
        die("Личный кабинет не найден");
    }

    $bookmarks = $account['Bookmarks'] ?? "";

    $personName = "Колумб Христофор";
    $personLink = "personalities2.php";
    $person = $personName . "|" . $personLink;

    // Проверяем, нет ли уже такой закладки
    $bookmarkArray = [];

    if (!empty($bookmarks)) {
        $bookmarkArray = explode(';', $bookmarks);
    }

    if (!in_array($person, $bookmarkArray)) {

        $bookmarkArray[] = $person;

        $newBookmarks = implode(';', $bookmarkArray);

        $update = $conn->query("
            UPDATE Personal_account
            SET Bookmarks='$newBookmarks'
            WHERE ID_Users=$userId
        ");

        if (!$update) {
            die($conn->error);
        }

        $message = "Добавлено в закладки!";
    }
    else {
        $message = "Уже находится в закладках.";
    }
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
        <section class="persona">
            <h1>ЛИЧНОСТИ</h1>
            <div class="block-about-the-person">
                <div class="img">
                    <img src="img/personalities2.png">
                </div>
                <div class="opisanie">
                    <h3>Христофор Колумб</h3>
                    <p>1451–1506 гг.</p>
                    <p class="who">Христофор Колумб — знаменитый мореплаватель и путешественник, открывший для европейцев Новый Свет. Его экспедиции положили начало эпохе Великих географических открытий и навсегда изменили ход мировой истории.</p>
                    <form method="POST">
                        <button type="submit" name="add_bookmark" class="btn-light">Добавить в закладки</button>
                        <?php if(!empty($message)): ?>
                                <p><?= $message ?></p>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </section>

        <section class="block-opisanie1">
            <div class="ops">
                <h3>Путь через океан к неизвестным землям</h3>
                <p class="text">Колумб родился в Генуе в семье ткача. С юных лет он занимался мореплаванием и мечтал найти западный путь в Индию, полагая, что Земля имеет значительно меньшие размеры, чем считали учёные его времени.</p>
                <p class="text">Долгие годы он пытался убедить европейских монархов финансировать экспедицию. Лишь испанские короли Фердинанд и Изабелла согласились поддержать его проект.</p>
                <p class="text">В августе 1492 года Колумб отправился в плавание на трёх кораблях: «Санта-Мария», «Пинта» и «Нинья». 12 октября экспедиция достигла островов Карибского моря. Мореплаватель был уверен, что оказался у берегов Азии, и до конца жизни не знал, что открыл новый континент.</p>
                <p class="text">Всего Колумб совершил четыре путешествия через Атлантический океан, исследовав множество островов Центральной Америки. Он умер в 1506 году, так и не осознав истинного значения своего открытия.</p>
            </div>
        </section>

        <section class="block-opisanie2">
            <div class="ops">
                <h3>Главная идея: поиск новых путей и расширение границ мира</h3>
                <p class="text">Колумб верил, что смелость и знания способны открыть человеку новые горизонты. Его путешествия разрушили прежние представления о географии мира и стали началом активного взаимодействия между Европой и Америкой.</p>
                <p class="text">Однако последствия его открытий были неоднозначными: они способствовали развитию мировой торговли и науки, но одновременно привели к колонизации и тяжёлым испытаниям для коренных народов Америки.</p>
            </div>
        </section>

        <section class="block-opisanie3">
            <div class="ops">
                <h3>Главное достижение: открытие Америки</h3>
                <div class="o-dostijenii">
                    <p class="text">Хотя Колумб не был первым человеком, достигшим американских берегов, именно его экспедиции сделали Новый Свет известным Европе и положили начало новой исторической эпохе.</p>
                </div>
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