<?php
session_start();
require 'db.php';
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST["login"]);
    $password = trim($_POST["password"]);
    if (empty($login) || empty($password)) {
        $message = "Заполните все поля!";
    } else {
        $result = $conn->query("
            SELECT * FROM Users
            WHERE Login='$login'
        ");
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (
                password_verify($password, $user["Password"]) ||
                $password == $user["Password"]
            ) {
                $_SESSION["user"] = $user["Login"];
                header("Location: title.php");
                exit();
            } else {
                $message = "Неверный пароль!";
            }
        } else {
            $message = "Пользователь не найден!";
        }
    }
}
$user = null;
if (isset($_SESSION['user'])) {
    $sessionLogin = $_SESSION['user'];
    $result = $conn->query("
        SELECT * FROM Users
        WHERE Login='$sessionLogin'
    ");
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
        <form class="entrance" method="POST">
            <h1>ВХОД</h1>
            <?php if($message): ?>
                <p class="error"><?= $message ?></p>
            <?php endif; ?>
            <input type="text" name="login" placeholder="Логин:" required>
            <input type="tel" name="phone" placeholder="Номер телефона:"required>
            <input type="password"name="password" placeholder="Пароль:" required>
            <button type="submit" class="btn-light">Войти</button>
            <p>Еще не зарегистрированы?</p>
            <button type="submit" class="btn-light"><a href="registration.php">Зарегистрироваться</a></button>
        </form>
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