<?php
session_start();
require 'db.php';
$era = $_GET['era'] ?? null;
$user = null;
if (isset($_SESSION['user'])) {
    $login = $_SESSION['user'];
    $result = $conn->query("SELECT * FROM users WHERE login='$login'");
    $user = $result->fetch_assoc();
}

$sql = "
SELECT
    p.ID_Personalities,
    p.Surname,
    p.Name,
    p.Patronymic,
    p.Biography,
    p.Image,
    p.Page,
    e.Title AS EraTitle
FROM Personalities p
LEFT JOIN Era e ON e.ID_Era = p.ID_Era
";

if ($era) {
    $stmt = $conn->prepare($sql . " WHERE p.ID_Era = ?");
    $stmt->bind_param("i", $era);

    if (!$stmt->execute()) {
        die("SQL error: " . $stmt->error);
    }

    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);

    if (!$result) {
        die("SQL error: " . $conn->error);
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
        <section class="personalities">
            <h1>ЛИЧНОСТИ</h1>
            <div class="nav">
                <div class="navigations">
                    <button type="submit" class="btn-light"><a href="?era=1">Эпоха Возрождения</a></button>
                    <button type="submit" class="btn-light"><a href="?era=2">Эпоха открытий</a></button>
                    <button type="submit" class="btn-light"><a href="?era=3">Эпоха Просвещения</a></button>
                    <button type="submit" class="btn-light"><a href="?era=4">Индустриальная эпоха</a></button>
                </div>
                <div class="navigations">
                    <button type="submit" class="btn-light"><a href="?era=5">Информационная эпоха</a></button>
                    <button type="submit" class="btn-light"><a href="?era=6">Космическая эпоха</a></button>
                    <button type="submit" class="btn-light"><a href="?era=7">Эпоха мировых войн</a></button>
                </div>
            </div>
            <div class="line">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="period">
                        <img src="<?= $row['Image'] ?>">
                        <div class="card">
                            <h3>
                                <a href="<?= $row['Page'] ?>">
                                    <?= $row['Surname'] ?>
                                    <?= $row['Name'] ?>
                                    <?= $row['Patronymic'] ?>
                                </a>
                            </h3>
                            <p><?= $row['EraTitle'] ?></p>
                            <p class="description"><?= $row['Biography'] ?></p>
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