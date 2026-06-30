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
        <section class="periods">
            <h1>ПЕРИОДЫ</h1>
            <div class="line-one">
                <div class="period">
                    <img src="img/period1.png">
                    <div class="card">
                        <h3>Первобытность</h3>
                        <p>~ 2,5 млн лет до н.э. по ~ IV–III тысячелетия до н.э.</p>
                        <p class="description">Первобытность (или первобытное общество) — самый древний период истории человечества, который начался с появления первых людей и закончился возникновением первых государств и письменности.</p>
                        <a href="primitiveness.php" class="btn-light">Читать далее</a>
                    </div>
                </div>
                <div class="period">
                    <img src="img/period2.png">
                    <div class="card">
                        <h3>Древний мир</h3>
                        <p>~ IV тыс. до н.э. - V век н.э.</p>
                        <p class="description">Древний мир — исторический период, начавшийся с появления первых государств, письменности и крупных цивилизаций. В это время возникли первые города, развивались наука, культура, религия и торговля.</p>
                        <a href="antiquity.php" class="btn-light">Читать далее</a>
                    </div>
                </div>
                <div class="period">
                    <img src="img/period3.png">
                    <div class="card">
                        <h3>Средние века</h3>
                        <p>V - XV века</p>
                        <p class="description">Средние века — исторический период, начавшийся после падения Западной Римской империи и завершившийся началом эпохи Возрождения и Великих географических открытий.</p>
                        <a href="404.php" class="btn-light">Читать далее</a>
                    </div>
                </div>
            </div>
            <div class="line-two">
                <div class="period">
                    <img src="img/period4.png">
                    <div class="card">
                        <h3>Новое время</h3>
                        <p>XV - начало XX века</p>
                        <p class="description">Новое время — исторический период, начавшийся после окончания Средневековья. Эпоха характеризуется развитием науки, культуры, торговли и техники, а также формированием современных государств.</p>
                        <a href="404.php" class="btn-light">Читать далее</a>
                    </div>
                </div>
                <div class="period">
                    <img src="img/period5.png">
                    <div class="card">
                        <h3>Новейшее время</h3>
                        <p>XX века — настоящее время</p>
                        <p class="description">Новейшее время — современный исторический период, начавшийся в начале XX века после Первой мировой войны. Этот этап истории характеризуется быстрым развитием науки, технологий, промышленности.</p>
                        <a href="404.php" class="btn-light">Читать далее</a>
                    </div>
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