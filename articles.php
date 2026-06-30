<?php
session_start();
require 'db.php';
$cat = $_GET['cat'] ?? null;
$user = null;
if (isset($_SESSION['user'])) {
    $login = $_SESSION['user'];
    $result = $conn->query("SELECT * FROM users WHERE login='$login'");
    $user = $result->fetch_assoc();
}

$sql = "
SELECT 
    a.ID_Articles,
    a.Title,
    a.Short_description,
    a.Image,
    c.Name_Category AS CategoryTitle
FROM Articles a
LEFT JOIN Categories c ON a.ID_Categories = c.ID_Categories
";

$category = $_GET['cat'] ?? null;

if ($category) {
    $sql .= " WHERE a.ID_Categories = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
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
        <section class="articles">
            <h1>СТАТЬИ</h1>
            <div class="nav">
                <div class="navigations">
                    <button type="submit" class="btn-light"><a href="?cat=1">Войны</a></button>
                    <button type="submit" class="btn-light"><a href="?cat=2">Цивилизации</a></button>
                    <button type="submit" class="btn-light"><a href="?cat=3">Революции</a></button>
                    <button type="submit" class="btn-light"><a href="?cat=4">Культура и искусство</a></button>
                </div>
            </div>
            <div class="line">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="cards">
                        <img src="<?= $row['Image'] ?>">
                        <div class="card">
                            <h3><?= $row['Title'] ?></h3>
                            <p><?= $row['CategoryTitle'] ?></p>
                            <p class="description"><?= $row['Short_description'] ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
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