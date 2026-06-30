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
        <section class="block-one">
            <div class="content">
                <div class="description">
                    <h1>CHRONIKA</h1>
                    <p>Добро пожаловать в «Хронику» — современный веб-сервис для изучения истории, который объединяет образовательные материалы, исторические личности, интерактивные карты и викторины в одной удобной платформе.</p>
                </div>
                <img src="img/img1.png">
            </div>
        </section>

        <section class="block-twos">
            <div class="chronicle">
                <h2>ХРОНИКА СОБЫТИЙ</h2>
                <div class="data">
                    <img src="img/Forward1.png">
                    <p> 26 мая</p>
                    <img src="img/Forward2.png">
                </div>
            </div>
            <div class="events">
                <div class="card-one">
                    <div class="img">
                        <img src="img/title1.png">
                    </div>
                    <div class="description">
                        <p class="year">1829 г.</p>
                        <h3>Русские моряки одержали<br> победу в сражении у Босфора</h3>
                        <p>26 мая 1829 года в ходе Русско-турецкой войны<br> (1828–1829) российский корабль «Меркурий»<br> одержал победу над двумя турецкими<br> линейными кораблями в районе Босфорского<br> пролива.</p>
                        <button type="submit" class="btn-light"><a href="404.php">Читать далее</a></button>
                    </div>
                </div>
                <div class="card-two">
                    <div class="description">
                        <p class="year">1948 г.</p>
                        <h3>Временное правительство<br> Израиля издало «Указ о создании<br> Армии обороны»</h3>
                        <p>В середине мая 1948 года на политической карте<br> мира появилось Государство Израиль, которое<br> тут же вступило в вооруженный конфликт с<br> крупными арабскими государствами, доказывая<br> свое право на существование.</p>
                        <button type="submit" class="btn-light"><a href="404.php">Читать далее</a></button>
                    </div>
                    <div class="img">
                        <img src="img/title2.png">
                    </div>
                </div>
            </div>
        </section>

        <section class="block-threes">
            <div class="news-title">
                <h2>ИСТОРИЧЕСКИЕ НОВОСТИ</h2>
            </div>
            <div class="news" id="news-container"></div>
        </section>
        <script src="js/news.js"></script>

        <section class="block-four">
            <img class="background-img" src="img/title5.png" alt="Статьи">
            <div class="content">
                <h3>СТАТЬИ</h3>
                <p class="description-top">Изучайте исторические события, выдающихся личностей, древние цивилизации и важнейшие эпохи мировой истории. В разделе представлены тематические статьи, позволяющие глубже познакомиться с ключевыми событиями прошлого, их причинами и влиянием на развитие человечества.</p>
                <p class="description-bottom">Выберите интересующую категорию и откройте для себя новые факты, исторические материалы и увлекательные истории разных времён и народов.</p>
                <button class="btn-light"><a href="articles.php">Перейти к статьям</a></button>
            </div>
            <div class="categories">
                <div class="category-card">
                    <img src="img/Ellipse1.png">
                    <div class="text">
                        <h4>Войны</h4>
                        <p>Статьи о крупнейших военных конфликтах и сражениях.</p>
                    </div>
                </div>
                <div class="category-card">
                    <img src="img/Ellipse2.png">
                    <div class="text">
                        <h4>Цивилизации</h4>
                        <p>Информация о древних государствах и народах.</p>
                    </div>
                </div>
                <div class="category-card">
                    <img src="img/Ellipse3.png">
                    <div class="text">
                        <h4>Революции</h4>
                        <p>Статьи о революциях и политических изменениях.</p>
                    </div>
                </div>
                <div class="category-card">
                    <img src="img/Ellipse4.png">
                    <div class="text">
                        <h4>Культура и искусство</h4>
                        <p>Материалы об архитектуре, живописи, литературе и культуре разных эпох.</p>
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