<?php
session_start();
require 'db.php';

$user = null;

if (isset($_SESSION['user'])) {
    $login = $_SESSION['user'];
    $result = $conn->query("SELECT * FROM users WHERE login='$login'");
    $user = $result->fetch_assoc();
}

$maps = [
    [
        "title" => "Древний мир",
        "image" => "img/map1.png",
        "category" => "Карты Древнего мира"
    ],
    [
        "title" => "Древняя Греция",
        "image" => "img/map2.png",
        "category" => "Карты Древнего мира"
    ],
    [
        "title" => "Древний Египет",
        "image" => "img/map3.png",
        "category" => "Карты Древнего мира"
    ],
    [
        "title" => "Средние века",
        "image" => "img/map4.png",
        "category" => "Карты Средних веков"
    ],
    [
        "title" => "Крестовые походы",
        "image" => "img/map6.png",
        "category" => "Карты Средних веков"
    ],
    [
        "title" => "Карта Европы XVIII–XIX веков",
        "image" => "img/map7.png",
        "category" => "Карты Нового времени"
    ],
    [
        "title" => "Европа",
        "image" => "img/map5.png",
        "category" => "Карты Нового времени"
    ]
];

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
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
        <section class="maps">
            <h1>КАРТЫ</h1>
            <form method="GET">
                <input type="text" name="search" value="<?= $search ?>" placeholder="Введите для поиска.." class="answer-input">
            </form>
            <?php 
            $categories = [];
            foreach ($maps as $map) {
                if (
                    $search == "" ||
                    stripos($map["title"], $search) !== false
                    ) {
                        $categories[$map["category"]][] = $map;
                    }

            }
            ?>
            <?php if(count($categories) > 0): ?>
                <?php foreach($categories as $category => $items): ?>
                    <div class="img-block">
                        <div class="title">
                            <h3><?= $category ?></h3>
                        </div>
                        <div class="imgs">
                            <?php foreach($items as $map): ?>
                                <div class="card">
                                    <img src="<?= $map["image"] ?>">
                                    <p><?= $map["title"] ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php else: ?>
                    <h3 style="color:white;text-align:center;margin-top: 5vh;">Карта не найдена</h3>
                <?php endif; ?>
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