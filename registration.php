<?php
session_start();
require 'db.php';
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $conn->real_escape_string(trim($_POST["login"]));
    $phone = $conn->real_escape_string(trim($_POST["phone"]));
    $email = $conn->real_escape_string(trim($_POST["email"]));
    $password = trim($_POST["password"]);
    if (empty($login) || empty($phone) || empty($email) || empty($password)) {
        $message = "Заполните все поля!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Некорректный email!";
    }
    else {
        $check = $conn->query("
            SELECT ID_Users
            FROM Users
            WHERE Login='$login'
            OR Email='$email'
            LIMIT 1
        ");
        if (!$check) {
            die($conn->error);
        }
        if ($check->num_rows > 0) {
            $message = "Пользователь уже существует!";
        }
        else {
            $hashPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
            $sql = "
            INSERT INTO Users
            (ID_Role, Login, Phone_number, Email, Password)
            VALUES(
                2,
                '$login',
                '$phone',
                '$email',
                '$hashPassword'
            )
            ";
            if ($conn->query($sql)) {

                $userId = $conn->insert_id;

                $res = $conn->query("
                    INSERT INTO Personal_account (ID_Users, Bookmarks)
                    VALUES ($userId, '')
                ");

                if (!$res) {
                    die("Personal_account error: " . $conn->error);
                }

                if (!$res) {
                    die("Ошибка Personal_account: " . $conn->error);
                }

                header("Location: authorization.php");
                exit();
            }
            else {

                $message = $conn->error;
            }
        }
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
        <form class="entrance" method="POST">
            <h1>РЕГИСТРАЦИЯ</h1>
            <?php if($message): ?>
                <p class="error"><?= $message ?></p>
            <?php endif; ?>
            <input type="text" name="login" placeholder="Логин:" required>
            <input type="tel" name="phone" placeholder="Номер телефона:"required>
            <input type="email" name="email" placeholder="Почта:"required>
            <input type="password"name="password" placeholder="Пароль:" required>
            <button type="submit" class="btn-light">Зарегистрироваться</button>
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