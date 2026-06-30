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

    $personName = "Да Винчи Леонардо ди сер Пьеро";
    $personLink = "personalities1.php";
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
                    <img src="img/personalities1.png">
                </div>
                <div class="opisanie">
                    <h3>Да Винчи Леонардо ди сер Пьеро</h3>
                    <p>1452–1519 гг.</p>
                    <p class="who">Леонардо да Винчи — один из величайших гениев в истории человечества, символ эпохи Возрождения. Художник, инженер, изобретатель, анатом, архитектор, музыкант и философ, он стремился постичь законы природы и соединить искусство с наукой.</p>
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
                <h3>Жизнь в поисках знаний и совершенства</h3>
                <p class="text">Леонардо родился в 1452 году в небольшом городке Винчи недалеко от Флоренции. Он был внебрачным сыном нотариуса Пьеро да Винчи и крестьянки Катерины. Несмотря на это, отец дал ему хорошее образование и отправил учиться в мастерскую знаменитого художника Андреа дель Верроккьо.</p>
                <p class="text">Уже в молодости Леонардо поражал современников своими талантами. Он изучал живопись, механику, математику и анатомию. Позже работал при дворе миланского герцога Лодовико Сфорца, где создавал не только картины, но и проекты военных машин, мостов и гидротехнических сооружений.</p>
                <p class="text">После падения Милана он путешествовал по Италии, служил у разных правителей, а последние годы жизни провёл во Франции по приглашению короля Франциска I. Там, в замке Кло-Люсе, Леонардо умер в 1519 году.</p>
            </div>
        </section>

        <section class="block-opisanie2">
            <div class="ops">
                <h3>Главные идеи: человек и природа как единое целое</h3>
                <p class="text">Леонардо считал, что истинное знание рождается из наблюдения и опыта. Он внимательно изучал устройство человеческого тела, движение воды, полёт птиц и законы перспективы. Для него искусство и наука были неразрывно связаны между собой.</p>
                <p class="text">Он оставил тысячи страниц записей и чертежей, многие из которых значительно опередили своё время. Среди его проектов были летательные аппараты, подводные лодки, танки и различные механизмы, которые стали возможными лишь спустя столетия.</p>
            </div>
        </section>

        <section class="block-opisanie3">
            <div class="ops">
                <h3>Главные произведения: «Мона Лиза» и «Тайная вечеря»</h3>
                <div class="o-dostijenii">
                    <h4>«Мона Лиза»</h4>
                    <p class="text">Самая известная картина в мире, прославившаяся загадочной улыбкой героини и необычайным мастерством художника. Леонардо использовал технику сфумато, создавая плавные переходы света и тени.</p>
                </div>
                <div class="o-dostijenii">
                    <h4>«Тайная вечеря»</h4>
                    <p class="text">Монументальная фреска в монастыре Санта-Мария-делле-Грацие в Милане. Художник сумел передать драматический момент, когда Христос сообщает ученикам о предательстве одного из них.</p>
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