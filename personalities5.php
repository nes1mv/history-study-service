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

    $personName = "Уинстон Черчилль";
    $personLink = "personalities5.php";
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
                    <img src="img/personalities5.png">
                </div>
                <div class="opisanie">
                    <h3>Уинстон Черчилль</h3>
                    <p>1874–1965 гг.</p>
                    <p class="who">Уинстон Черчилль — британский государственный деятель, премьер-министр Великобритании и один из главных лидеров антигитлеровской коалиции во время Второй мировой войны.</p>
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
                <h3>Политик, писатель и лидер военного времени</h3>
                <p class="text">Черчилль родился в аристократической семье и получил образование в военной академии Сандхерст. Молодые годы он провёл как офицер и военный корреспондент, участвуя в различных военных кампаниях Британской империи.</p>
                <p class="text">Политическую карьеру он начал в конце XIX века и занимал множество государственных постов. Однако его звёздный час наступил в 1940 году, когда Великобритания оказалась практически один на один с нацистской Германией.</p>
                <p class="text">Своими знаменитымі речами Черчилль вдохновлял британцев продолжать борьбу даже в самые тяжёлые моменты войны. Он стал символом стойкости и национального единства.</p>
                <p class="text">После войны он вновь возглавлял правительство страны, а в 1953 году получил Нобелевскую премию по литературе за исторические труды и ораторское мастерство.</p>
            </div>
        </section>

        <section class="block-opisanie2">
            <div class="ops">
                <h3>Главные идеи: свобода и сопротивление тирании</h3>
                <p class="text">Черчилль считал защиту свободы и демократии главной задачей государства. Он выступал против тоталитарных режимов и предупреждал об опасности нацизма ещё до начала Второй мировой войны.</p>
                <p class="text">После войны именно он одним из первых заявил о существовании «железного занавеса», разделившего Европу на два противоборствующих лагеря.</p>
            </div>
        </section>

        <section class="block-opisanie3">
            <div class="ops">
                <h3>Главные труды и достижения</h3>
                <div class="o-dostijenii">
                    <h4>«Вторая мировая война»</h4>
                    <p class="text">Подробное описание событий войны глазами одного из её главных участников и лидеров.</p>
                </div>
                <div class="o-dostijenii">
                    <h4>«История англоязычных народов»</h4>
                    <p class="text">Масштабный исторический труд, посвящённый развитию Великобритании и других англоязычных стран.</p>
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