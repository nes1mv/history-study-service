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

    $personName = "Гагарин Юрий Алексеевич";
    $personLink = "personalities6.php";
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
                    <img src="img/personalities6.png">
                </div>
                <div class="opisanie">
                    <h3>Юрий Гагарин</h3>
                    <p>1934–1968 гг.</p>
                    <p class="who">Юрий Гагарин — первый человек в истории, совершивший полёт в космос. Его имя стало символом научного прогресса, мужества и начала космической эры человечества.</p>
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
                <h3>От сельского мальчика до покорителя космоса</h3>
                <p class="text">Гагарин родился в деревне Клушино Смоленской области в семье рабочих. Детство пришлось на годы Великой Отечественной войны, когда его родное село было оккупировано немецкими войсками.</p>
                <p class="text">После окончания школы он поступил в авиационное училище и стал военным лётчиком. В конце 1950-х годов был отобран в первый отряд советских космонавтов.</p>
                <p class="text">12 апреля 1961 года Гагарин на корабле «Восток-1» совершил первый в истории орбитальный полёт вокруг Земли. Полёт продолжался всего 108 минут, но навсегда изменил представления человечества о возможностях науки и техники.</p>
                <p class="text">После возвращения Гагарин стал всемирно известным человеком и символом мирного освоения космоса. В 1968 году он трагически погиб во время тренировочного полёта.</p>
            </div>
        </section>

        <section class="block-opisanie2">
            <div class="ops">
                <h3>Главные идеи: покорение космоса во имя человечества</h3>
                <p class="text">Гагарин олицетворял веру в научный прогресс и стремление человека к познанию неизведанного. Его знаменитая улыбка и слова «Поехали!» стали символом новой эпохи в истории цивилизации.</p>
                <p class="text">Первый полёт человека в космос открыл путь для дальнейших исследований Вселенной и международного сотрудничества в космической сфере.</p>
            </div>
        </section>

        <section class="block-opisanie3">
            <div class="ops">
                <h3>Главное достижение: первый полёт человека в космос</h3>
                <div class="o-dostijenii">
                    <p class="text">12 апреля 1961 года Юрий Гагарин стал первым человеком, совершившим орбитальный полёт вокруг Земли, положив начало пилотируемой космонавтике.</p>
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